<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\PageService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private PageService $pages) {}

    public function __invoke(): View
    {
        return view('public.home', $this->pages->home());
    }
}
