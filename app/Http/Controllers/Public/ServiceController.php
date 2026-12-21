<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\LandingPageService;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __construct(private LandingPageService $pages) {}

    public function index(): View
    {
        $page = $this->pages->page('services');

        abort_if($page === null, 404);

        return view('public.pages.services', $page);
    }

    public function show(string $slug): View
    {
        abort_unless(in_array($slug, ['laravel', 'nestjs', 'full-stack', 'flutter'], true), 404);

        $page = $this->pages->page($slug);

        abort_if($page === null, 404);

        return view('public.pages.show', $page);
    }
}
