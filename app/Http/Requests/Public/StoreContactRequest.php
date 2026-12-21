<?php

namespace App\Http\Requests\Public;

use App\Repositories\Public\CountryRepository;
use App\Services\Public\LandingPageService;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\Rule;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('intent') === 'employment') {
            $this->merge(['intent' => 'hiring']);
        }

        if (is_string($this->input('phone_country'))) {
            $this->merge(['phone_country' => strtoupper($this->input('phone_country'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'phone_country' => ['required', 'string', Rule::in(app(CountryRepository::class)->codes())],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9\s().-]+$/', function (string $attribute, mixed $value, \Closure $fail): void {
                $digits = preg_replace('/\D/', '', (string) $value) ?? '';

                if (strlen($digits) < 6 || strlen($digits) > 15) {
                    $fail('Enter a contact number with 6 to 15 digits.');
                }
            }],
            'email' => ['required', 'email', 'max:255'],
            'intent' => ['required', Rule::in(['hiring', 'freelance'])],
            'company' => ['nullable', 'string', 'max:160'],
            'summary' => ['required', 'string', 'min:20', 'max:4000'],
            'website' => ['nullable', 'prohibited'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $errors = new ViewErrorBag;
        $errors->put('default', $validator->errors());

        $page = app(LandingPageService::class)->contact(
            $this->input('intent'),
            null,
        );

        throw new HttpResponseException(
            response()->view('public.contact.show', [
                ...$page,
                'errors' => $errors,
                'validationMessages' => $validator->errors()->all(),
                'submitted' => $this->only([
                    'name',
                    'phone_country',
                    'phone',
                    'email',
                    'intent',
                    'company',
                    'summary',
                ]),
            ], 422),
        );
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter your full name.',
            'phone_country.required' => 'Choose the country code for your contact number.',
            'phone_country.in' => 'Choose a country code from the list.',
            'phone.required' => 'Enter your contact number.',
            'phone.regex' => 'Enter the contact number using digits only.',
            'email.required' => 'Enter your email address.',
            'email.email' => 'Enter a valid email address.',
            'intent.required' => 'Choose freelance or hiring.',
            'intent.in' => 'Choose freelance or hiring.',
            'summary.required' => 'Write your message.',
            'summary.min' => 'Add a little more detail, at least 20 characters.',
            'website.prohibited' => 'The enquiry could not be accepted.',
        ];
    }
}
