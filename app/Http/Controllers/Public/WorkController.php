<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\LandingPageService;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function __construct(private LandingPageService $pages) {}

    public function __invoke(): View
    {
        $page = $this->pages->page('work');

        abort_if($page === null, 404);

        return view('public.pages.work', $page);
    }
}
