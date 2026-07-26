@php
    $footerSettings = $footerSettings ?? \App\Models\FooterSetting::current();
    $footerSupportLinks = $footerSupportLinks ?? collect();
    $footerExploreLinks = $footerExploreLinks ?? collect();
    $footerSocialLinks = $footerSocialLinks ?? collect();
@endphp

<footer class="store-footer">
    <div class="store-footer-shell">
        <div class="store-footer-panel">
            <span class="store-footer-panel__shine" aria-hidden="true"></span>
            <div class="store-footer-inner">
                <div class="store-footer-brand">
                    <a href="{{ route('home') }}" class="store-footer-logo-link">
                        <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="store-footer-logo">
                    </a>
                    @if ($footerSettings->quote)
                        <p class="store-footer-quote">“{{ $footerSettings->quote }}”</p>
                    @endif
                    @if ($footerSettings->tagline)
                        <p class="store-footer-tagline">{{ $footerSettings->tagline }}</p>
                    @endif
                </div>

                <div class="store-footer-grid">
                    <div class="store-footer-col">
                        <h3 class="store-footer-heading">{{ __('Contact Information') }}</h3>
                        <ul class="store-footer-list">
                            @if ($footerSettings->phone)
                                <li>
                                    <span class="store-footer-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    </span>
                                    <a href="tel:{{ preg_replace('/\s+/', '', $footerSettings->phone) }}">{{ $footerSettings->phone }}</a>
                                </li>
                            @endif
                            @if ($footerSettings->email)
                                <li>
                                    <span class="store-footer-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                                    </span>
                                    <a href="mailto:{{ $footerSettings->email }}">{{ $footerSettings->email }}</a>
                                </li>
                            @endif
                            @if ($footerSettings->address)
                                <li>
                                    <span class="store-footer-icon" aria-hidden="true">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    </span>
                                    <span>{{ $footerSettings->address }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    @if ($footerSupportLinks->isNotEmpty())
                        <div class="store-footer-col">
                            <h3 class="store-footer-heading">{{ __('Customer Support') }}</h3>
                            <ul class="store-footer-list store-footer-links">
                                @foreach ($footerSupportLinks as $link)
                                    <li>
                                        <a href="{{ $link->resolvedUrl() }}" @class(['store-footer-highlight' => $link->is_highlight])>{{ $link->label }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($footerExploreLinks->isNotEmpty())
                        <div class="store-footer-col">
                            <h3 class="store-footer-heading">{{ __('Explore') }}</h3>
                            <ul class="store-footer-list store-footer-links">
                                @foreach ($footerExploreLinks as $link)
                                    <li><a href="{{ $link->resolvedUrl() }}">{{ $link->label }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if ($footerSocialLinks->isNotEmpty())
                        <div class="store-footer-col">
                            <h3 class="store-footer-heading">{{ __('Network') }}</h3>
                            <div class="store-footer-network-grid">
                                @foreach ($footerSocialLinks as $link)
                                    <a href="{{ $link->resolvedUrl() }}" class="store-footer-network-item" aria-label="{{ $link->label }}" target="_blank" rel="noopener">
                                        <span class="store-footer-network-icon">
                                            @include('store.partials.footer-social-icon', ['platform' => $link->platform])
                                        </span>
                                        <span class="store-footer-network-label">{{ $link->label }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($footerSettings->newsletter_enabled)
                        <div class="store-footer-col store-footer-newsletter">
                            <h3 class="store-footer-heading">{{ __('Newsletter Sign-up') }}</h3>
                            <form class="store-footer-newsletter-form" action="#" method="post" onsubmit="event.preventDefault();">
                                @csrf
                                <input type="email" name="email" placeholder="{{ $footerSettings->newsletter_placeholder }}" aria-label="Email address" required class="store-footer-input">
                                <button type="submit" class="store-footer-subscribe">{{ $footerSettings->subscribe_button_text }}</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>

            <div class="store-footer-bottom">
                <p class="store-footer-copyright">{{ $footerSettings->copyrightLine() }}</p>
                <div class="store-footer-legal">
                    @if ($footerSettings->terms_url)
                        <a href="{{ str_starts_with($footerSettings->terms_url, 'http') || str_starts_with($footerSettings->terms_url, '#') ? $footerSettings->terms_url : url($footerSettings->terms_url) }}">{{ __('Terms & Conditions') }}</a>
                    @endif
                    @if ($footerSettings->terms_url && $footerSettings->privacy_url)
                        <span class="store-footer-divider" aria-hidden="true">·</span>
                    @endif
                    @if ($footerSettings->privacy_url)
                        <a href="{{ str_starts_with($footerSettings->privacy_url, 'http') || str_starts_with($footerSettings->privacy_url, '#') ? $footerSettings->privacy_url : url($footerSettings->privacy_url) }}">{{ __('Privacy Policy') }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</footer>
