@extends('public.layouts.app')

@section('content')
    <x-public::navbar :navigation="$navigation" />

    @php
        $phoneHref = preg_replace('/\s+/', '', $profile['phone']);
        $selectedCountry = old('phone_country', $submitted['phone_country'] ?? $form['country']);
        $selectedIntent = old('intent', $submitted['intent'] ?? $form['intent']);

        if ($selectedIntent === 'employment') {
            $selectedIntent = 'hiring';
        }

        if (! array_key_exists($selectedIntent, $form['intents'])) {
            $selectedIntent = 'hiring';
        }
    @endphp

    <main id="main" class="blog-page landing-page contact-page">
        <div class="section-shell">
            <x-public::breadcrumbs :items="$breadcrumbs" />

            <header class="contact-page-hero" data-animate="fade">
                <p class="section-eyebrow">{{ $page['eyebrow'] }}</p>
                <h1 class="contact-page-title">{{ $page['heading'] }}</h1>
                <p class="contact-page-lead">{{ $page['intro'] }}</p>
            </header>

            <div class="contact-layout">
                <aside class="contact-details" aria-label="Direct contact details">
                    <div class="contact-detail-intro">
                        <h2 class="contact-detail-heading">Prefer to write directly?</h2>
                        <p class="contact-detail-copy">
                            Send the form, or reach me by email or phone. I read every message myself and reply to the address you leave.
                        </p>
                    </div>

                    <ul class="contact-detail-list">
                        <li>
                            <a class="contact-detail-link" href="mailto:{{ $profile['email'] }}">
                                <span class="contact-detail-icon" aria-hidden="true">
                                    <x-public::icon name="mail" />
                                </span>
                                <span class="contact-detail-text">
                                    <span class="contact-detail-label">Email</span>
                                    <span class="contact-detail-value">{{ $profile['email'] }}</span>
                                </span>
                            </a>
                        </li>
                        <li>
                            <a class="contact-detail-link" href="tel:{{ $phoneHref }}">
                                <span class="contact-detail-icon" aria-hidden="true">
                                    <x-public::icon name="phone" />
                                </span>
                                <span class="contact-detail-text">
                                    <span class="contact-detail-label">Phone</span>
                                    <span class="contact-detail-value">{{ $profile['phone'] }}</span>
                                </span>
                            </a>
                        </li>
                    </ul>

                    <dl class="contact-facts">
                        <div class="contact-fact">
                            <dt>Based in</dt>
                            <dd>{{ $profile['location'] }}</dd>
                        </div>
                        <div class="contact-fact">
                            <dt>Native place</dt>
                            <dd>Kanyakumari, with local work connected to Thiruvananthapuram</dd>
                        </div>
                        <div class="contact-fact">
                            <dt>Languages</dt>
                            <dd>Tamil, Malayalam, and English</dd>
                        </div>
                        <div class="contact-fact">
                            <dt>Freelance work</dt>
                            <dd>Websites, full stack applications, and Flutter mobile apps, handled with a separate freelance team</dd>
                        </div>
                    </dl>

                    <p class="contact-detail-copy">
                        <a class="blog-inline-link" href="/about">Read about Libin K K</a>
                    </p>
                </aside>

                <section class="contact-form-panel" aria-labelledby="contact-form-heading">
                    <div class="contact-form-heading">
                        <p class="section-eyebrow">Enquiry form</p>
                        <h2 id="contact-form-heading" class="blog-h2">Tell me about the role or the project</h2>
                    </div>

                    @if ($form['sent'])
                        <p class="contact-status contact-status-success" role="status">
                            Your enquiry is saved. I will reply to the email address you entered.
                        </p>
                    @endif

                    @if ($validationMessages !== [])
                        <div class="contact-status contact-status-error" role="alert">
                            <p>The enquiry was not saved. Check the fields below.</p>
                            <ul>
                                @foreach ($validationMessages as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="contact-form" method="post" action="{{ route('public.contact.store') }}" novalidate>
                        @csrf

                        <div class="contact-field contact-honeypot" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="contact-form-grid">
                            <div class="contact-field">
                                <label for="name">Full name</label>
                                <input id="name" class="contact-input" type="text" name="name" value="{{ old('name', $submitted['name'] ?? '') }}" autocomplete="name" required maxlength="120" placeholder="Your full name" @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                                @error('name')
                                    <p id="name-error" class="contact-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label for="email">Email</label>
                                <input id="email" class="contact-input" type="email" name="email" value="{{ old('email', $submitted['email'] ?? '') }}" autocomplete="email" required maxlength="255" placeholder="you@company.com" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                                @error('email')
                                    <p id="email-error" class="contact-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="contact-field">
                            <label for="phone" id="phone-label">Contact number</label>
                            <div class="contact-phone @if ($errors->has('phone') || $errors->has('phone_country')) contact-phone-invalid @endif">
                                <x-public::dropdown
                                    name="phone_country"
                                    id="phone_country"
                                    :options="$form['countries']"
                                    :selected="$selectedCountry"
                                    :searchable="true"
                                    :compact="true"
                                    labelledby="phone-label"
                                    search-label="Search country or calling code"
                                    :invalid="$errors->has('phone_country')"
                                    :describedby="$errors->has('phone_country') ? 'phone-country-error' : null"
                                />
                                <input id="phone" class="contact-input contact-phone-input" type="tel" name="phone" value="{{ old('phone', $submitted['phone'] ?? '') }}" autocomplete="tel-national" inputmode="tel" required maxlength="32" placeholder="Contact number" @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror>
                            </div>
                            @error('phone_country')
                                <p id="phone-country-error" class="contact-error">{{ $message }}</p>
                            @enderror
                            @error('phone')
                                <p id="phone-error" class="contact-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="contact-form-grid">
                            <div class="contact-field">
                                <span class="contact-field-label" id="intent-label">Freelance or hiring</span>
                                <x-public::dropdown
                                    name="intent"
                                    id="intent"
                                    :options="$form['intents']"
                                    :selected="$selectedIntent"
                                    labelledby="intent-label"
                                    :invalid="$errors->has('intent')"
                                    :describedby="$errors->has('intent') ? 'intent-error' : null"
                                />
                                @error('intent')
                                    <p id="intent-error" class="contact-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="contact-field">
                                <label for="company">Company name <span class="contact-optional">(optional)</span></label>
                                <input id="company" class="contact-input" type="text" name="company" value="{{ old('company', $submitted['company'] ?? '') }}" autocomplete="organization" maxlength="160" placeholder="Company or organisation" @error('company') aria-invalid="true" aria-describedby="company-error" @enderror>
                                @error('company')
                                    <p id="company-error" class="contact-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="contact-field">
                            <label for="summary">Message</label>
                            <textarea id="summary" class="contact-input contact-textarea" name="summary" rows="6" required minlength="20" maxlength="4000" placeholder="Share the role, the project, and anything I should know before I reply." @error('summary') aria-invalid="true" aria-describedby="summary-error" @enderror>{{ old('summary', $submitted['summary'] ?? '') }}</textarea>
                            @error('summary')
                                <p id="summary-error" class="contact-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="contact-form-actions">
                            <button class="btn btn-accent contact-submit" type="submit">
                                Send message
                                <x-public::icon name="arrow-right" class="icon-inline" />
                            </button>
                            <p class="contact-form-note">Your details are used only to reply to this enquiry.</p>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <x-public::contact-strip :profile="$profile" />
@endsection
