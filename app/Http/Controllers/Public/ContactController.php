<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreContactRequest;
use App\Services\Public\LandingPageService;
use App\Services\Public\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __construct(
        private LandingPageService $pages,
        private LeadService $leads,
    ) {}

    public function show(Request $request): View
    {
        return view('public.contact.show', [
            ...$this->pages->contact(
                $request->query('intent'),
                $request->query('industry'),
            ),
            'validationMessages' => [],
            'submitted' => [],
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $this->leads->storeFromContact($request->safe()->only([
            'name',
            'email',
            'company',
            'phone_country',
            'phone',
            'intent',
            'summary',
        ]));

        return redirect()
            ->route('public.contact.show')
            ->with('contact_sent', true);
    }
}
