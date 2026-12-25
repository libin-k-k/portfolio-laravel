<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\CaseStudyService;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function __construct(private CaseStudyService $caseStudies) {}

    public function show(string $slug): View
    {
        $page = $this->caseStudies->show($slug);

        abort_if($page === null, 404);

        return view('public.case-studies.show', $page);
    }
}
