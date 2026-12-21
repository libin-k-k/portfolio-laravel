<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\LandingPageService;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(private LandingPageService $pages) {}

    public function show(string $role): View
    {
        abort_unless(in_array($role, ['senior-backend-engineer', 'senior-full-stack-engineer'], true), 404);

        $page = $this->pages->page($role);

        abort_if($page === null, 404);

        return view('public.pages.show', $page);
    }
}
