@php
    $footerSettings = $footerSettings ?? \App\Models\FooterSetting::current();
    $footerSocialLinks = $footerSocialLinks ?? collect();

    $footerQuote = $footerSettings->quote ?: 'Perfectly in Sync';
    $footerPhoneDisplay = '+20 122 880 6554';
    $footerPhoneTel = '+201228806554';
    $footerWhatsappDisplay = '+20 122 267 4461';
    $footerWhatsappLink = '201222674461';
    $footerEmail = 'info@dentallink.co';

    $termsUrl = route('terms');
    $privacyUrl = $termsUrl.'#privacy';

    $productLinks = [
        ['label' => __('Products'), 'url' => route('products.index')],
        ['label' => __('Brands'), 'url' => route('partners.index')],
        ['label' => __('Offers'), 'url' => route('offers.index')],
        ['label' => __('Events'), 'url' => route('events.index')],
        ['label' => __('Branches'), 'url' => route('branches.index')],
    ];

    $paymentMethods = [
        ['label' => 'Visa', 'src' => asset('images/payments/visa.jpg')],
        ['label' => 'Mastercard', 'src' => asset('images/payments/mastercard.svg')],
        ['label' => 'InstaPay', 'src' => asset('images/payments/instapay.jpg')],
        ['label' => 'Vodafone Cash', 'src' => asset('images/payments/wallet.png')],
    ];

    $socialFallbacks = collect([
        (object) ['label' => 'Facebook', 'url' => 'https://www.facebook.com/profile.php?id=100063981372870', 'platform' => 'facebook'],
        (object) ['label' => 'Instagram', 'url' => 'https://www.instagram.com/dental_liink/', 'platform' => 'instagram'],
    ]);

    $socialItems = $footerSocialLinks
        ->filter(fn ($link) => in_array($link->platform, ['facebook', 'instagram'], true))
        ->values();

    if ($socialItems->isEmpty()) {
        $socialItems = $socialFallbacks;
    }
@endphp

<footer class="dl-footer">
    <div class="dl-footer__inner">
        <div class="dl-footer__main">
            <div class="dl-footer__brand">
                <a href="{{ route('home') }}" class="dl-footer__logo-link">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="dl-footer__logo">
                </a>
                <p class="dl-footer__quote">{{ $footerQuote }}.</p>
                <a href="{{ route('products.index') }}" class="dl-footer__cta">
                    <span>{{ __('Browse Products') }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <nav class="dl-footer__nav" aria-label="{{ __('Products') }}">
                <h3 class="dl-footer__heading">{{ __('Products') }}</h3>
                <ul class="dl-footer__links">
                    @foreach ($productLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}">
                                <span>{{ $link['label'] }}</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="dl-footer__aside">
                <div class="dl-footer__block">
                    <h3 class="dl-footer__heading">{{ __('Contact') }}</h3>
                    <div class="dl-footer__contact" role="list">
                        <a href="tel:{{ $footerPhoneTel }}" class="dl-footer__contact-btn" role="listitem" aria-label="{{ __('Phone') }}: {{ $footerPhoneDisplay }}" title="{{ $footerPhoneDisplay }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M7 3h4l1.5 4-2.5 1.5a12 12 0 0 0 5.5 5.5L17.5 11.5 21.5 13v4a2 2 0 0 1-2.2 2A17 17 0 0 1 5 7.2 2 2 0 0 1 7 3z"/></svg>
                        </a>
                        <a href="https://wa.me/{{ $footerWhatsappLink }}" class="dl-footer__contact-btn" role="listitem" aria-label="WhatsApp: {{ $footerWhatsappDisplay }}" title="{{ $footerWhatsappDisplay }}" target="_blank" rel="noopener noreferrer">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                        </a>
                        <a href="mailto:{{ $footerEmail }}" class="dl-footer__contact-btn" role="listitem" aria-label="{{ __('Email') }}: {{ $footerEmail }}" title="{{ $footerEmail }}">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                        </a>
                        @foreach ($socialItems as $link)
                            @php
                                $socialUrl = method_exists($link, 'resolvedUrl') ? $link->resolvedUrl() : ($link->url ?? '#');
                            @endphp
                            <a href="{{ $socialUrl }}" class="dl-footer__contact-btn" role="listitem" aria-label="{{ $link->label }}" title="{{ $link->label }}" target="_blank" rel="noopener noreferrer">
                                @include('store.partials.footer-social-icon', ['platform' => $link->platform ?? 'facebook'])
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="dl-footer__block">
                    <h3 class="dl-footer__heading">{{ __('We Accept') }}</h3>
                    <div class="dl-footer__pay-card" aria-label="{{ __('Payment methods') }}">
                        @foreach ($paymentMethods as $method)
                            <span class="dl-footer__pay" title="{{ $method['label'] }}">
                                <img src="{{ $method['src'] }}" alt="{{ $method['label'] }}" loading="lazy">
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="dl-footer__newsletter" id="newsletter">
            <div class="dl-footer__newsletter-copy">
                <p class="dl-footer__newsletter-eyebrow">{{ __('Newsletter') }}</p>
                <h3>{{ __('Stay Updated') }}</h3>
                <p>{{ __('Receive product launches, exclusive offers and events.') }}</p>
            </div>
            <div class="dl-footer__newsletter-panel">
                <form
                    class="dl-footer__newsletter-form"
                    action="{{ route('newsletter.store') }}"
                    method="post"
                    data-newsletter-form
                >
                    @csrf
                    <label class="sr-only" for="dl-footer-email">{{ __('Enter your email address') }}</label>
                    <div class="dl-footer__newsletter-field">
                        <span class="dl-footer__newsletter-icon" aria-hidden="true">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/></svg>
                        </span>
                        <input
                            id="dl-footer-email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="{{ __('Enter your email address') }}"
                            required
                            autocomplete="email"
                            @if (session('newsletter_status')) disabled @endif
                        >
                    </div>
                    <button type="submit" @if (session('newsletter_status')) disabled @endif>{{ __('Subscribe') }}</button>
                </form>
                <p class="dl-footer__newsletter-status{{ session('newsletter_status') ? ' is-visible' : '' }}" data-newsletter-status role="status" @if (! session('newsletter_status')) hidden @endif>
                    {{ session('newsletter_status') }}
                </p>
                <p class="dl-footer__newsletter-error{{ $errors->has('email') ? ' is-visible' : '' }}" data-newsletter-error role="alert" @if (! $errors->has('email')) hidden @endif>
                    {{ $errors->first('email') }}
                </p>
            </div>
        </div>

        <div class="dl-footer__bottom">
            <p class="dl-footer__copy">© {{ date('Y') }} Dental Link</p>
            <div class="dl-footer__legal">
                <a href="{{ $privacyUrl }}">{{ __('Privacy Policy') }}</a>
                <a href="{{ $termsUrl }}">{{ __('Terms') }}</a>
                <a href="{{ $termsUrl }}">{{ __('Cookies') }}</a>
            </div>
        </div>
    </div>
</footer>
