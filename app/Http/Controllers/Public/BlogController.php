<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Public\BlogService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(private BlogService $blog) {}

    public function index(): View
    {
        return view('public.blog.index', $this->blog->index());
    }

    public function show(string $slug): View
    {
        $page = $this->blog->show($slug);

        abort_if($page === null, 404);

        return view('public.blog.show', $page);
    }
}
