<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Senior Laravel backend engineer', false);
        $response->assertSee('Libin K K', false);
        $response->assertSee('https://www.libinkk.in', false);
        $response->assertSee('Discuss a project', false);
        $response->assertSee('Get in touch', false);
        $response->assertSee('4 years', false);
        $response->assertSee('Safix', false);
        $response->assertSee('PayFlow', false);
        $response->assertSee('href="/work/payflow"', false);
        $response->assertSee('TraceSync AI', false);
        $response->assertSee('TalkNest', false);
        $response->assertSee('libinkk/permission', false);
        $response->assertSee('libinkk1999@gmail.com', false);
        $response->assertSee('https://github.com/libin-k-k', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
        $response->assertDontSee('—', false);
    }
}
