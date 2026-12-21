<?php

namespace Tests\Feature\Http\Controllers\Public;

use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ContactControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Http::fake([
            'ipwho.is/*' => Http::response(['success' => true, 'country_code' => 'IN']),
        ]);
    }

    public function test_contact_page_shows_the_new_fields_and_defaults_to_hiring(): void
    {
        $response = $this->get('/contact');

        $response->assertOk();
        $response->assertSee('Full name', false);
        $response->assertSee('Contact number', false);
        $response->assertSee('name="phone_country"', false);
        $response->assertSee('name="phone"', false);
        $response->assertSee('name="email"', false);
        $response->assertSee('Freelance or hiring', false);
        $response->assertSee('Company name', false);
        $response->assertSee('name="summary"', false);
        $response->assertSee('custom-dropdown', false);
        $response->assertSee('<option value="hiring" selected>Hiring</option>', false);
        $response->assertDontSee('name="industry"', false);
        $response->assertDontSee('name="stack_preference"', false);
        $response->assertSee('action="'.route('public.contact.store').'"', false);
        $response->assertSee('name="_token"', false);
    }

    public function test_freelance_link_preselects_freelance(): void
    {
        $this->get('/contact?intent=freelance')
            ->assertOk()
            ->assertSee('<option value="freelance" selected>Freelance</option>', false);
    }

    public function test_country_code_defaults_to_the_country_from_the_visitor_ip(): void
    {
        Http::swap(new Factory);
        Http::fake([
            'ipwho.is/1.1.1.1*' => Http::response(['success' => true, 'country_code' => 'AU']),
        ]);

        $this->withServerVariables(['REMOTE_ADDR' => '1.1.1.1'])
            ->get('/contact')
            ->assertOk()
            ->assertSee('<option value="AU" selected>', false);

        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'ipwho.is/1.1.1.1'));
    }

    public function test_country_header_selects_the_default_country_code(): void
    {
        $this->withHeader('CF-IPCountry', 'DE')
            ->get('/contact')
            ->assertOk()
            ->assertSee('<option value="DE" selected>', false);

        Http::assertNothingSent();
    }

    public function test_hiring_enquiry_is_stored_with_the_contact_number(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Hiring Manager',
            'phone_country' => 'DE',
            'phone' => '151 23456789',
            'email' => 'hiring@example.com',
            'intent' => 'hiring',
            'summary' => 'We are hiring a senior backend engineer for a Laravel SaaS product.',
        ]);

        $response->assertRedirect(route('public.contact.show'));
        $response->assertSessionHas('contact_sent', true);

        $this->assertDatabaseHas('leads', [
            'name' => 'Hiring Manager',
            'email' => 'hiring@example.com',
            'company' => null,
            'phone_country' => 'DE',
            'phone' => '151 23456789',
            'country' => 'Germany',
            'intent' => 'employment',
            'status' => 'qualified',
            'source_url' => '/contact',
        ]);

        $this->get('/contact')->assertSee('Your enquiry is saved.', false);
    }

    public function test_freelance_enquiry_is_stored(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'Alex Buyer',
            'phone_country' => 'AU',
            'phone' => '412 345 678',
            'email' => 'alex@example.com',
            'company' => 'Example Travel',
            'intent' => 'freelance',
            'summary' => 'Our booking hold stays open after the customer cancels.',
        ])->assertRedirect(route('public.contact.show'));

        $this->assertDatabaseHas('leads', [
            'name' => 'Alex Buyer',
            'email' => 'alex@example.com',
            'company' => 'Example Travel',
            'phone_country' => 'AU',
            'phone' => '412 345 678',
            'country' => 'Australia',
            'intent' => 'freelance',
            'source_url' => '/contact',
        ]);
    }

    public function test_invalid_email_phone_and_short_message_are_rejected_and_keep_input(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => 'Alex Buyer',
            'phone_country' => 'GB',
            'phone' => '12',
            'email' => 'not-an-email',
            'intent' => 'hiring',
            'summary' => 'Too short',
        ]);

        $response->assertStatus(422);
        $response->assertSee('The enquiry was not saved.', false);
        $response->assertSee('Enter a valid email address.', false);
        $response->assertSee('Enter a contact number with 6 to 15 digits.', false);
        $response->assertSee('Add a little more detail, at least 20 characters.', false);
        $response->assertSee('value="not-an-email"', false);
        $response->assertSee('value="12"', false);
        $response->assertSee('<option value="GB" selected>', false);
        $this->assertSame(0, Lead::query()->count());
    }

    public function test_unknown_country_code_is_rejected(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'Alex Buyer',
            'phone_country' => 'ZZ',
            'phone' => '412345678',
            'email' => 'alex@example.com',
            'intent' => 'hiring',
            'summary' => 'We are hiring a senior backend engineer for a Laravel product.',
        ])->assertStatus(422)
            ->assertSee('Choose a country code from the list.', false);

        $this->assertSame(0, Lead::query()->count());
    }

    public function test_honeypot_submission_is_not_stored(): void
    {
        $this->from('/contact')->post('/contact', [
            'name' => 'Bot',
            'phone_country' => 'AU',
            'phone' => '412345678',
            'email' => 'bot@example.com',
            'intent' => 'hiring',
            'summary' => 'This submission fills the hidden website field.',
            'website' => 'https://spam.example',
        ])->assertStatus(422)
            ->assertSee('The enquiry could not be accepted.', false);

        $this->assertSame(0, Lead::query()->count());
        $this->assertFalse(session()->has('contact_sent'));
    }
}
