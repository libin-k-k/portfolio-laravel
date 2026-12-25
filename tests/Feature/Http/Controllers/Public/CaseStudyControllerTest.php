<?php

namespace Tests\Feature\Http\Controllers\Public;

use Tests\TestCase;

class CaseStudyControllerTest extends TestCase
{
    public function test_payflow_case_study_renders_architecture_stack_and_cycle(): void
    {
        $response = $this->get('/work/payflow');

        $response->assertOk();
        $response->assertSee('PayFlow Payment Gateway Architecture | Libin K K', false);
        $response->assertSee('PayFlow payment gateway architecture', false);
        $response->assertSee('PayFlow payment gateway architecture case study', false);
        $response->assertSee('https://www.libinkk.in/work/payflow', false);
        $response->assertSee('TechArticle', false);
        $response->assertSee('HowTo', false);
        $response->assertSee('BreadcrumbList', false);
        $response->assertSee('id="problem"', false);
        $response->assertSee('id="stack"', false);
        $response->assertSee('id="architecture"', false);
        $response->assertSee('id="plan"', false);
        $response->assertSee('id="cycle"', false);
        $response->assertSee('id="work"', false);
        $response->assertSee('Why I chose this stack for PayFlow', false);
        $response->assertSee('Why PayFlow uses this system architecture', false);
        $response->assertSee('PayFlow system architecture plan', false);
        $response->assertSee('PayFlow payment working cycle', false);
        $response->assertSee('How PayFlow works on a real payment request', false);
        $response->assertSee('cycle-diagram', false);
        $response->assertSee('It does not collect, hold, or transfer real money', false);
        $response->assertSee('https://github.com/libin-k-k/PayFlow', false);
        $response->assertSee('x-data="tutorialToc"', false);
        $response->assertSee('index, follow', false);
        $response->assertSee('href="/work"', false);
        $this->assertSame(1, substr_count($response->getContent(), '<h1'));
        $response->assertDontSee('—', false);
        $response->assertDontSee('–', false);
        $response->assertDontSee('<style', false);
        $response->assertDontSee('onclick=', false);
        $response->assertDontSee('leverage', false);
        $response->assertDontSee('seamless', false);
        $response->assertDontSee('robust', false);
    }

    public function test_unknown_case_study_slug_is_not_found(): void
    {
        $this->get('/work/not-a-project')->assertNotFound();
    }

    public function test_home_and_work_pages_link_to_the_payflow_case_study(): void
    {
        $this->get('/')->assertSee('href="/work/payflow"', false);
        $this->get('/work')->assertSee('href="/work/payflow"', false);
        $this->get('/sitemap.xml')->assertSee('https://www.libinkk.in/work/payflow', false);
    }
}
