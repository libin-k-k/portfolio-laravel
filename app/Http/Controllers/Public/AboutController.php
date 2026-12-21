<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\LandingPageService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(private LandingPageService $pages) {}

    public function __invoke(): View
    {
        $page = $this->pages->page('about');

        abort_if($page === null, 404);

        return view('public.pages.about', $page);
    }
}
