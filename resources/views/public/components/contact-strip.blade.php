@props(['profile'])

@php
    $phoneHref = preg_replace('/\s+/', '', $profile['phone']);
    $year = now()->year;
@endphp

<footer id="contact" class="site-footer">
    <div class="site-footer-glow" aria-hidden="true"></div>

    <div class="section-shell site-footer-shell">
        <div class="site-footer-panel">
            <div class="site-footer-copy" data-animate="fade">
                <p class="section-eyebrow">Contact</p>
                <h2 class="site-footer-heading">Start with a clear problem statement</h2>
                <p class="site-footer-lead">
                    Based in {{ $profile['location'] }}. Remote work for employers and for clients in Australia and Europe.
                </p>
                <div class="site-footer-cta">
                    <x-public::button href="/contact" variant="accent">
                        Get in touch
                        <x-public::icon name="arrow-right" class="icon-inline" />
                    </x-public::button>
                    <a class="site-footer-secondary" href="tel:{{ $phoneHref }}">
                        Call {{ $profile['phone'] }}
                    </a>
                </div>
            </div>

            <ul class="site-footer-channels" data-animate="stagger">
                <li data-animate-item>
                    <a class="site-footer-channel" href="mailto:{{ $profile['email'] }}">
                        <span class="site-footer-channel-icon" aria-hidden="true">
                            <x-public::icon name="mail" />
                        </span>
                        <span class="site-footer-channel-text">
                            <span class="site-footer-channel-label">Email</span>
                            <span class="site-footer-channel-value">{{ $profile['email'] }}</span>
                        </span>
                    </a>
                </li>
                <li data-animate-item>
                    <a class="site-footer-channel" href="tel:{{ $phoneHref }}">
                        <span class="site-footer-channel-icon" aria-hidden="true">
                            <x-public::icon name="phone" />
                        </span>
                        <span class="site-footer-channel-text">
                            <span class="site-footer-channel-label">Phone</span>
                            <span class="site-footer-channel-value">{{ $profile['phone'] }}</span>
                        </span>
                    </a>
                </li>
                <li data-animate-item>
                    <a
                        class="site-footer-channel"
                        href="{{ $profile['github'] }}"
                        rel="noopener noreferrer"
                        target="_blank"
                    >
                        <span class="site-footer-channel-icon" aria-hidden="true">
                            <x-public::icon name="code-2" />
                        </span>
                        <span class="site-footer-channel-text">
                            <span class="site-footer-channel-label">GitHub</span>
                            <span class="site-footer-channel-value">Open source and package work</span>
                        </span>
                    </a>
                </li>
                <li data-animate-item>
                    <a
                        class="site-footer-channel"
                        href="{{ $profile['linkedin'] }}"
                        rel="noopener noreferrer"
                        target="_blank"
                    >
                        <span class="site-footer-channel-icon" aria-hidden="true">
                            <x-public::icon name="briefcase-business" />
                        </span>
                        <span class="site-footer-channel-text">
                            <span class="site-footer-channel-label">LinkedIn</span>
                            <span class="site-footer-channel-value">Roles and client introductions</span>
                        </span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="site-footer-meta">
            <p class="site-footer-brand">
                {{ $profile['name'] }}
                <a class="site-footer-blog" href="/about">About</a>
                <a class="site-footer-blog" href="/freelance-developer-in-kanyakumari">Freelance developer in Kanyakumari</a>
                <a class="site-footer-blog" href="/freelance-developer-in-thiruvananthapuram">Freelance developer in Thiruvananthapuram</a>
                <a class="site-footer-blog" href="/freelance-developer-in-kochi">Freelance developer in Kochi</a>
                <a class="site-footer-blog" href="/industries">Industries</a>
                <a class="site-footer-blog" href="/faq">FAQ</a>
                <a class="site-footer-blog" href="/contact">Contact</a>
                <a class="site-footer-blog" href="/work">Selected work</a>
                <a class="site-footer-blog" href="/blog">Backend notes</a>
                <a class="site-footer-blog" href="/architecture">Architecture</a>
                <a class="site-footer-blog" href="/tutorials">Package tutorials</a>
            </p>
            <p class="site-footer-note">
                <span>{{ $profile['location'] }}</span>
                <span class="site-footer-dot" aria-hidden="true"></span>
                <span>Remote AU and EU</span>
            </p>
            <p class="site-footer-copy-year">&copy; {{ $year }} {{ $profile['name'] }}</p>
        </div>
    </div>
</footer>
