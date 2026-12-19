<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\ArchitectureService;
use Illuminate\View\View;

class ArchitectureController extends Controller
{
    public function __construct(private ArchitectureService $architectures) {}

    public function index(): View
    {
        return view('public.architectures.index', $this->architectures->index());
    }

    public function show(string $slug): View
    {
        $page = $this->architectures->show($slug);

        abort_if($page === null, 404);

        return view('public.architectures.show', $page);
    }
}
