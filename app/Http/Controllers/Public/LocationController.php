<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\LandingPageService;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(private LandingPageService $pages) {}

    public function show(string $location): View
    {
        $page = $this->pages->page('freelance-developer-'.$location);

        abort_if($page === null, 404);

        return view('public.pages.show', $page);
    }
}
