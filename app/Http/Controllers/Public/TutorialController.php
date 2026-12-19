<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\TutorialService;
use Illuminate\View\View;

class TutorialController extends Controller
{
    public function __construct(private TutorialService $tutorials) {}

    public function index(): View
    {
        return view('public.tutorials.index', $this->tutorials->index());
    }

    public function show(string $slug): View
    {
        $page = $this->tutorials->show($slug);

        abort_if($page === null, 404);

        return view('public.tutorials.show', $page);
    }
}
