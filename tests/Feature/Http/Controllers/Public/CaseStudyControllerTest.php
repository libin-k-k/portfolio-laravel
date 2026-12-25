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
        $response->assertSee('id="diagram"', false);
        $response->assertSee('id="plan"', false);
        $response->assertSee('id="schema"', false);
        $response->assertSee('id="api"', false);
        $response->assertSee('id="cycle"', false);
        $response->assertSee('id="failures"', false);
        $response->assertSee('id="security"', false);
        $response->assertSee('id="testing"', false);
        $response->assertSee('id="performance"', false);
        $response->assertSee('id="work"', false);
        $response->assertSee('Why I chose this stack for PayFlow', false);
        $response->assertSee('Why PayFlow uses this system architecture', false);
        $response->assertSee('PayFlow system architecture diagram', false);
        $response->assertSee('architecture-diagram', false);
        $response->assertSee('Only Laravel reads or writes merchants, orders, payments, refunds, ledger entries, settlements, and the outbox.', false);
        $response->assertSee('PayFlow service interaction diagram', false);
        $response->assertSee('PayFlow system architecture plan', false);
        $response->assertSee('PayFlow ledger schema and ER diagram', false);
        $response->assertSee('PayFlow API contracts with a sample payment', false);
        $response->assertSee('PayFlow payment working cycle', false);
        $response->assertSee('PayFlow timeout, retry, and duplicate event flows', false);
        $response->assertSee('PayFlow authentication and tenant isolation flow', false);
        $response->assertSee('PayFlow test counts and CI status', false);
        $response->assertSee('PayFlow performance notes without invented numbers', false);
        $response->assertSee('How PayFlow works on a real payment request', false);
        $response->assertSee('cycle-diagram', false);
        $response->assertSee('x-data="diagramZoom"', false);
        $response->assertDontSee('data-lenis-prevent>', false);
        $response->assertSee('POST /api/v1/merchant/payments', false);
        $response->assertSee('IDEMPOTENCY_CONFLICT', false);
        $response->assertSee('PROVIDER_CLEARING', false);
        $response->assertSee('84 tests, 523 assertions, all passed', false);
        $response->assertSee('PayFlow CI #27, commit d466b2c, success', false);
        $response->assertSee('A threshold is not a measurement.', false);
        $response->assertSee('https://github.com/libin-k-k/PayFlow/actions/runs/51835858068', false);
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
