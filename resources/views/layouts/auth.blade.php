<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" @class(['is-rtl' => app()->getLocale() === 'ar'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|sora:500,600,700|ibm-plex-sans-arabic:400,500,600,700" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        :root {
            --auth-red: #A11D1F;
            --auth-red-dark: #7E1517;
            --auth-red-mid: #B11F23;
            --auth-red-deep: #891517;
            --auth-ink: #2B2B2B;
            --auth-muted: #6B7280;
            --auth-gray: #F5F7FA;
            --auth-font: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            --auth-display: 'Sora', ui-sans-serif, system-ui, sans-serif;
        }
        html.is-rtl {
            --auth-font: 'IBM Plex Sans Arabic', 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            --auth-display: 'IBM Plex Sans Arabic', 'Sora', ui-sans-serif, system-ui, sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: var(--auth-font);
            color: var(--auth-ink);
            background: #120607;
        }
        .auth-shell {
            position: relative;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr;
            overflow: hidden;
        }
        @media (min-width: 960px) {
            .auth-shell {
                grid-template-columns: 1.65fr 1fr;
            }
        }
        .auth-hero {
            position: relative;
            display: none;
            min-height: 100vh;
            overflow: hidden;
        }
        @media (min-width: 960px) {
            .auth-hero { display: block; }
        }
        .auth-hero__media {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(115deg, rgba(18, 6, 7, 0.62) 0%, rgba(126, 21, 23, 0.28) 45%, rgba(18, 6, 7, 0.7) 100%),
                url('{{ asset('bg.png') }}') center / cover no-repeat;
            transform: scale(1.04);
            animation: auth-kenburns 24s ease-in-out infinite alternate;
        }
        .auth-hero__glow {
            position: absolute;
            inset: auto -10% -20% 20%;
            height: 55%;
            background: radial-gradient(ellipse at center, rgba(177, 31, 35, 0.35), transparent 70%);
            pointer-events: none;
            filter: blur(20px);
        }
        @keyframes auth-kenburns {
            from { transform: scale(1.04) translate3d(0, 0, 0); }
            to { transform: scale(1.14) translate3d(-2%, -1.2%, 0); }
        }
        .auth-hero__content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            height: 100%;
            padding: 3.25rem;
            color: #fff;
        }
        .auth-hero__eyebrow {
            margin: 0 0 0.85rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
        }
        .auth-hero__title {
            margin: 0;
            max-width: 12ch;
            font-family: var(--auth-display);
            font-size: clamp(2.6rem, 4.4vw, 3.75rem);
            font-weight: 700;
            line-height: 1.05;
            letter-spacing: -0.045em;
            text-shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
        }
        .auth-hero__text {
            margin: 1.15rem 0 0;
            max-width: 28rem;
            font-size: 1.02rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.8);
        }
        .auth-hero__line {
            width: 3.5rem;
            height: 3px;
            margin: 1.5rem 0 0;
            border-radius: 9999px;
            background: linear-gradient(90deg, #B11F23, transparent);
        }
        .auth-panel {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.75rem 1.15rem 2.25rem;
            min-height: 100vh;
            background:
                radial-gradient(ellipse 90% 55% at 85% -10%, rgba(161, 29, 31, 0.35), transparent 55%),
                radial-gradient(ellipse 60% 40% at 10% 100%, rgba(126, 21, 23, 0.22), transparent 50%),
                linear-gradient(165deg, rgba(18, 6, 7, 0.58), rgba(18, 6, 7, 0.78)),
                url('{{ asset('bg.png') }}') center / cover no-repeat;
        }
        @media (min-width: 960px) {
            .auth-panel {
                background:
                    radial-gradient(ellipse 80% 50% at 100% 0%, rgba(161, 29, 31, 0.1), transparent 55%),
                    radial-gradient(ellipse 50% 35% at 0% 100%, rgba(161, 29, 31, 0.06), transparent 50%),
                    linear-gradient(180deg, #F7F8FA 0%, #EEF1F5 100%);
            }
        }
        .auth-ribbon {
            position: absolute;
            inset: auto -25% 16% -30%;
            height: 11rem;
            background: linear-gradient(90deg, transparent 5%, rgba(161, 29, 31, 0.22), rgba(126, 21, 23, 0.38), rgba(161, 29, 31, 0.18), transparent 95%);
            border-radius: 9999px;
            filter: blur(2px);
            transform: rotate(-9deg);
            pointer-events: none;
            opacity: 0.7;
            animation: auth-ribbon-drift 10s ease-in-out infinite alternate;
        }
        @keyframes auth-ribbon-drift {
            from { transform: rotate(-9deg) translateX(0); }
            to { transform: rotate(-7deg) translateX(2%); }
        }
        .auth-decor {
            position: absolute;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .auth-decor span {
            position: absolute;
            opacity: 0.08;
            color: #fff;
            font-size: 1.85rem;
            font-weight: 700;
            animation: auth-float 8s ease-in-out infinite;
        }
        @media (min-width: 960px) {
            .auth-decor span { color: var(--auth-red); opacity: 0.09; }
        }
        .auth-decor span:nth-child(1) { top: 10%; inset-inline-start: 8%; animation-delay: 0s; }
        .auth-decor span:nth-child(2) { top: 24%; inset-inline-end: 12%; font-size: 1.25rem; animation-delay: 1.2s; }
        .auth-decor span:nth-child(3) { bottom: 26%; inset-inline-start: 14%; font-size: 1.5rem; animation-delay: 2s; }
        .auth-decor span:nth-child(4) { bottom: 10%; inset-inline-end: 16%; animation-delay: 0.6s; }
        .auth-decor span:nth-child(5) { top: 48%; inset-inline-start: 6%; font-size: 1.1rem; opacity: 0.05; animation-delay: 1.8s; }
        @keyframes auth-float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .auth-card {
            position: relative;
            z-index: 1;
            width: min(440px, 100%);
            padding: 2.15rem 1.5rem 1.75rem;
            border-radius: 28px;
            background: linear-gradient(165deg, rgba(255, 255, 255, 0.94), rgba(255, 255, 255, 0.82));
            backdrop-filter: blur(28px) saturate(1.2);
            -webkit-backdrop-filter: blur(28px) saturate(1.2);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow:
                0 28px 60px rgba(0, 0, 0, 0.18),
                0 0 0 1px rgba(161, 29, 31, 0.04),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            animation: auth-card-in 0.75s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            inset-inline: 18%;
            height: 3px;
            border-radius: 0 0 9999px 9999px;
            background: linear-gradient(90deg, transparent, #B11F23, #891517, transparent);
            opacity: 0.85;
        }
        @media (min-width: 480px) {
            .auth-card { padding: 2.5rem 2.15rem 1.95rem; }
        }
        @keyframes auth-card-in {
            from { opacity: 0; transform: translateY(28px) scale(0.98); }
            to { opacity: 1; transform: none; }
        }
        .auth-brand {
            text-align: center;
            margin-bottom: 1.15rem;
            animation: auth-logo-in 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes auth-logo-in {
            from { opacity: 0; transform: scale(0.88) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }
        .auth-brand__logo {
            display: block;
            width: auto;
            height: 8.5rem;
            margin: 0 auto;
            object-fit: contain;
            filter: drop-shadow(0 16px 32px rgba(161, 29, 31, 0.28));
            transition: transform 0.35s ease;
        }
        .auth-brand__logo:hover {
            transform: scale(1.03);
        }
        @media (min-width: 480px) {
            .auth-brand__logo { height: 10rem; }
        }
        @media (min-width: 960px) {
            .auth-brand__logo { height: 10.75rem; }
        }
        .auth-heading {
            margin: 0.35rem 0 0.45rem;
            font-family: var(--auth-display);
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.035em;
            color: var(--auth-ink);
            text-align: center;
        }
        .auth-sub {
            margin: 0 0 1.65rem;
            text-align: center;
            font-size: 0.9rem;
            line-height: 1.6;
            color: var(--auth-muted);
        }
        .auth-errors {
            list-style: none;
            margin: 0 0 1rem;
            padding: 0.8rem 0.95rem;
            border-radius: 0.95rem;
            background: rgba(161, 29, 31, 0.08);
            border: 1px solid rgba(161, 29, 31, 0.12);
            color: var(--auth-red);
            font-size: 0.8125rem;
        }
        .auth-field { margin-bottom: 1rem; }
        .auth-label {
            display: block;
            margin-bottom: 0.45rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #4B5563;
        }
        .auth-input-wrap {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-height: 3.15rem;
            padding: 0 1rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #E2E5EA;
            box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02);
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .auth-input-wrap:focus-within {
            border-color: var(--auth-red);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(161, 29, 31, 0.12);
        }
        .auth-input-wrap svg {
            flex-shrink: 0;
            color: #9CA3AF;
            transition: color 0.2s ease;
        }
        .auth-input-wrap:focus-within svg { color: var(--auth-red); }
        .auth-input {
            flex: 1;
            min-width: 0;
            height: 3rem;
            border: none;
            outline: none;
            background: transparent;
            font: inherit;
            font-size: 0.95rem;
            color: var(--auth-ink);
        }
        .auth-input::placeholder { color: #A0A7B2; }
        .auth-row {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            margin: 0.15rem 0 1.35rem;
        }
        .auth-link {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--auth-red);
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .auth-link:hover { color: var(--auth-red-dark); }
        .auth-submit {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 3.25rem;
            border: none;
            border-radius: 1rem;
            font: inherit;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #fff;
            cursor: pointer;
            overflow: hidden;
            background: linear-gradient(180deg, #C02428 0%, #B11F23 40%, #891517 100%);
            box-shadow:
                0 16px 32px rgba(161, 29, 31, 0.38),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
            animation: auth-btn-glow 1.7s ease 0.85s 1 both;
        }
        .auth-submit::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg, transparent 35%, rgba(255, 255, 255, 0.22) 50%, transparent 65%);
            transform: translateX(-120%);
            transition: transform 0.55s ease;
        }
        .auth-submit:hover {
            transform: translateY(-2px);
            filter: brightness(1.04);
            box-shadow: 0 20px 38px rgba(161, 29, 31, 0.45);
        }
        .auth-submit:hover::after {
            transform: translateX(120%);
        }
        .auth-submit:active {
            transform: translateY(0);
        }
        @keyframes auth-btn-glow {
            0%, 100% { box-shadow: 0 16px 32px rgba(161, 29, 31, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.22); }
            50% { box-shadow: 0 20px 44px rgba(161, 29, 31, 0.58), inset 0 1px 0 rgba(255, 255, 255, 0.28); }
        }
        .auth-switch {
            margin: 1.35rem 0 0;
            text-align: center;
            font-size: 0.875rem;
            color: var(--auth-muted);
        }
        .auth-switch a {
            color: var(--auth-red);
            font-weight: 600;
            text-decoration: none;
        }
        .auth-switch a:hover { color: var(--auth-red-dark); }
        .auth-topbar {
            position: absolute;
            top: 1.1rem;
            inset-inline-start: 1.1rem;
            z-index: 3;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .auth-back {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.5rem 0.9rem;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(12px);
            transition: background 0.2s ease, transform 0.2s ease;
        }
        .auth-back:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-1px);
        }
        .auth-locale {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.22rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(12px);
        }
        .auth-locale a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.15rem;
            height: 1.7rem;
            padding: 0 0.5rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-decoration: none;
            color: rgba(255, 255, 255, 0.78);
            transition: background 0.15s ease, color 0.15s ease;
        }
        .auth-locale a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }
        .auth-locale a.is-active {
            color: #fff;
            background: linear-gradient(180deg, #B11F23, #891517);
            box-shadow: 0 4px 12px rgba(161, 29, 31, 0.35);
        }
        .auth-foot {
            margin: 1.4rem 0 0;
            text-align: center;
            font-size: 0.72rem;
            line-height: 1.55;
            color: #9CA3AF;
        }
        @media (min-width: 960px) {
            .auth-back {
                color: var(--auth-ink);
                background: rgba(255, 255, 255, 0.85);
                border-color: rgba(0, 0, 0, 0.06);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            }
            .auth-back:hover {
                background: #fff;
            }
            .auth-locale {
                background: rgba(255, 255, 255, 0.85);
                border-color: rgba(0, 0, 0, 0.06);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            }
            .auth-locale a {
                color: #6B7280;
            }
            .auth-locale a:hover {
                color: var(--auth-red);
                background: rgba(161, 29, 31, 0.06);
            }
            .auth-locale a.is-active {
                color: #fff;
                background: linear-gradient(180deg, #B11F23, #891517);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="auth-shell">
        <section class="auth-hero" aria-hidden="true">
            <div class="auth-hero__media"></div>
            <div class="auth-hero__glow"></div>
            <div class="auth-hero__content">
                <p class="auth-hero__eyebrow">{{ __('Official Dental Supply') }}</p>
                <h2 class="auth-hero__title">{{ __('Everything Your Clinic Needs In Perfect Sync') }}</h2>
                <div class="auth-hero__line"></div>
                <p class="auth-hero__text">{{ __('Trusted brands, reliable fulfillment, and a premium experience built for dental professionals.') }}</p>
            </div>
        </section>

        <section class="auth-panel">
            @php $currentLocale = app()->getLocale(); @endphp
            <div class="auth-topbar">
                <a href="{{ route('home') }}" class="auth-back">← {{ __('Home') }}</a>
                <div class="auth-locale" role="group" aria-label="{{ __('Language') }}">
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ $currentLocale === 'en' ? 'is-active' : '' }}" hreflang="en" lang="en">EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}" class="{{ $currentLocale === 'ar' ? 'is-active' : '' }}" hreflang="ar" lang="ar">AR</a>
                </div>
            </div>
            <div class="auth-ribbon" aria-hidden="true"></div>
            <div class="auth-decor" aria-hidden="true">
                <span>+</span><span>+</span><span>+</span><span>+</span><span>+</span>
            </div>

            <div class="auth-card">
                <div class="auth-brand">
                    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" class="auth-brand__logo">
                </div>

                @yield('content')

                <p class="auth-foot">
                    © {{ date('Y') }} {{ config('app.name') }}
                </p>
            </div>
        </section>
    </div>
    @stack('scripts')
</body>
</html>
