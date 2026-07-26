<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" @class(['is-rtl' => app()->getLocale() === 'ar'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Shop' }} | {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|sora:500,600,700|ibm-plex-sans-arabic:400,500,600,700" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        :root {
            --store-radius-sm: 0.75rem;
            --store-radius-md: 1.25rem;
            --store-radius-lg: 1.5rem;
            --store-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --store-duration: 0.35s;
            --store-hover-lift: -4px;
            --store-hover-shadow: 0 18px 48px rgba(30, 30, 30, 0.08);
            --store-hover-ring: rgba(200, 16, 46, 0.12);
            --store-brand: #C8102E;
            --store-brand-dark: #9E0C24;
            --store-ink: #1E1E1E;
            --store-muted: #6B7280;
            --store-surface: #FFFFFF;
            --store-medical: #F7F8FA;
            --store-silver: #ECECEC;
            --store-nav-blur: blur(22px) saturate(1.75);
            --store-font: 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            --store-display: 'Sora', ui-sans-serif, system-ui, sans-serif;
        }
        html.is-rtl {
            --store-font: 'IBM Plex Sans Arabic', 'DM Sans', ui-sans-serif, system-ui, sans-serif;
            --store-display: 'IBM Plex Sans Arabic', 'Sora', ui-sans-serif, system-ui, sans-serif;
        }
        html.is-rtl body {
            font-family: var(--store-font);
        }
        .store-layout {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: #f1f3f6;
        }
        .store-layout--home {
            --store-home-bg: #ffffff;
            background-color: var(--store-medical);
            background-image:
                radial-gradient(ellipse 90% 60% at 50% -10%, rgba(200, 16, 46, 0.04), transparent 55%),
                radial-gradient(ellipse 50% 40% at 100% 20%, rgba(236, 236, 236, 0.7), transparent 50%),
                linear-gradient(180deg, #FFFFFF 0%, #F7F8FA 48%, #FFFFFF 100%);
            background-attachment: fixed;
        }
        .store-layout--home::before {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            opacity: 0.55;
            background:
                radial-gradient(circle at 18% 22%, rgba(153, 0, 17, 0.018) 0%, transparent 28%),
                radial-gradient(circle at 82% 38%, rgba(255, 220, 225, 0.12) 0%, transparent 32%),
                radial-gradient(circle at 42% 88%, rgba(153, 0, 17, 0.012) 0%, transparent 35%);
        }
        .store-layout--home > main {
            position: relative;
            z-index: 1;
        }
        .store-layout > main {
            flex: 1 0 auto;
            width: 100%;
            background: transparent;
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .store-footer {
            flex-shrink: 0;
            margin-top: auto;
            background: transparent;
        }
        /* Interactive cards */
        .store-card {
            border-radius: var(--store-radius-lg);
            transition:
                transform var(--store-duration) var(--store-ease),
                box-shadow var(--store-duration) var(--store-ease),
                border-color var(--store-duration) var(--store-ease);
        }
        .store-card:hover {
            transform: translateY(var(--store-hover-lift));
            box-shadow: var(--store-hover-shadow);
        }
        .store-card--bordered:hover {
            border-color: rgba(153, 0, 17, 0.25);
        }
        /* Count / badge pills — always visible */
        .store-count-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 1.375rem;
            height: 1.375rem;
            padding: 0 0.35rem;
            font-size: 0.6875rem;
            font-weight: 700;
            line-height: 1;
            color: #fff;
            background: linear-gradient(180deg, #b80015 0%, #990011 100%);
            border-radius: 9999px;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 1px 4px rgba(153, 0, 17, 0.35);
        }
        .store-count-badge.is-zero {
            background: linear-gradient(180deg, #9ca3af 0%, #6b7280 100%);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
        }
        .store-count-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.5rem;
            padding: 0.2rem 0.55rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #4A4D4E;
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 9999px;
            transition: background var(--store-duration) var(--store-ease), color var(--store-duration) var(--store-ease);
        }
        .store-card:hover .store-count-pill {
            background: rgba(153, 0, 17, 0.08);
            color: #990011;
        }
        /* Modern floating navbar */
        .store-navbar-shell,
        .dl-nav {
            position: sticky;
            top: 0;
            z-index: 80;
            width: 100%;
            pointer-events: none;
            font-family: var(--store-font);
            overflow: visible;
            padding: 0.55rem 0.55rem 0;
        }
        @media (min-width: 768px) {
            .dl-nav { padding: 0.7rem 0.75rem 0; }
        }
        .dl-nav__bar {
            pointer-events: auto;
            position: relative;
            z-index: 1;
            width: 100%;
            margin: 0;
            overflow: visible;
            border-radius: 1.25rem;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.78));
            border: 1px solid rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(24px) saturate(1.7);
            -webkit-backdrop-filter: blur(24px) saturate(1.7);
            box-shadow:
                0 12px 40px rgba(30, 30, 30, 0.08),
                0 1px 0 rgba(255, 255, 255, 0.95) inset;
            transition:
                background 0.35s var(--store-ease),
                border-color 0.35s var(--store-ease),
                box-shadow 0.35s var(--store-ease),
                border-radius 0.35s var(--store-ease);
        }
        .dl-nav__bar::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            background: radial-gradient(ellipse 60% 120% at 0% 50%, rgba(200, 16, 46, 0.04), transparent 55%);
            opacity: 0.9;
        }
        .dl-nav__bar::after {
            content: '';
            position: absolute;
            left: 8%;
            right: 8%;
            bottom: 0;
            height: 2px;
            border-radius: 9999px;
            background: linear-gradient(90deg, transparent, rgba(200, 16, 46, 0.5), transparent);
            opacity: 0;
            transition: opacity 0.35s ease;
        }
        .dl-nav.is-scrolled .dl-nav__bar,
        .store-navbar.is-scrolled,
        .dl-nav__bar.is-scrolled {
            background: rgba(255, 255, 255, 0.96);
            border-color: rgba(236, 236, 236, 0.98);
            box-shadow:
                0 16px 48px rgba(30, 30, 30, 0.1),
                0 1px 0 rgba(255, 255, 255, 1) inset;
        }
        .dl-nav.is-scrolled .dl-nav__bar::after {
            opacity: 1;
        }
        .dl-nav__inner {
            position: relative;
            z-index: 2;
            width: 100%;
            min-height: 4.35rem;
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            align-items: center;
            gap: 0.55rem;
            padding: 0.45rem 0.85rem 0.45rem 0.7rem;
            overflow: visible;
        }
        @media (min-width: 768px) {
            .dl-nav__inner {
                min-height: 4.75rem;
                padding: 0.5rem 1.15rem 0.5rem 0.95rem;
                gap: 1rem;
            }
        }
        @media (min-width: 1024px) {
            .dl-nav__inner {
                min-height: 5rem;
                padding: 0.55rem 1.5rem 0.55rem 1.15rem;
            }
        }
        .dl-nav__left {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-width: 0;
            z-index: 3;
            grid-column: 1;
        }
        .dl-nav__center {
            display: none;
            align-items: center;
            justify-content: center;
            min-width: 0;
            grid-column: 2;
        }
        @media (min-width: 1024px) {
            .dl-nav__center { display: flex; }
        }
        .dl-nav__right {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.4rem;
            flex-shrink: 0;
            grid-column: 3;
            justify-self: end;
        }
        .dl-nav__brand {
            position: relative;
            z-index: 6;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            line-height: 0;
            flex-shrink: 0;
            pointer-events: auto;
            margin-block: -0.85rem;
            filter: drop-shadow(0 12px 24px rgba(161, 29, 31, 0.18));
            transition: transform 0.3s var(--store-ease);
        }
        .dl-nav__brand:hover {
            transform: translateY(-1px) scale(1.02);
        }
        .dl-nav__brand img {
            display: block;
            height: 4.85rem;
            width: auto;
            max-width: none;
            object-fit: contain;
        }
        @media (min-width: 768px) {
            .dl-nav__brand img { height: 5.75rem; }
        }
        @media (min-width: 1024px) {
            .dl-nav__brand {
                margin-block: -1.15rem;
            }
            .dl-nav__brand img { height: 6.5rem; }
        }
        .dl-nav__menu-btn {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.28rem;
            width: 2.55rem;
            height: 2.55rem;
            border: 1px solid rgba(30, 30, 30, 0.08);
            border-radius: 0.95rem;
            background: rgba(247, 248, 250, 0.95);
            color: #1E1E1E;
            cursor: pointer;
            flex-shrink: 0;
            position: relative;
            z-index: 3;
            transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        .dl-nav__menu-btn span {
            display: block;
            width: 1.05rem;
            height: 1.5px;
            border-radius: 9999px;
            background: currentColor;
            transition: transform 0.28s var(--store-ease), opacity 0.2s ease, width 0.2s ease;
        }
        .dl-nav__menu-btn:hover,
        .dl-nav__menu-btn[aria-expanded="true"] {
            color: #C8102E;
            border-color: rgba(200, 16, 46, 0.2);
            background: rgba(200, 16, 46, 0.06);
        }
        .dl-nav.is-open .dl-nav__menu-btn span:nth-child(1) {
            transform: translateY(0.34rem) rotate(45deg);
        }
        .dl-nav.is-open .dl-nav__menu-btn span:nth-child(2) {
            opacity: 0;
            width: 0;
        }
        .dl-nav.is-open .dl-nav__menu-btn span:nth-child(3) {
            transform: translateY(-0.34rem) rotate(-45deg);
        }
        @media (min-width: 1024px) {
            .dl-nav__menu-btn { display: none; }
        }
        .dl-nav__links--desktop {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 0;
        }
        .dl-nav__track {
            display: inline-flex;
            align-items: center;
            gap: 0.15rem;
            flex-wrap: nowrap;
        }
        .dl-nav__locale-desktop {
            display: none;
        }
        @media (min-width: 640px) {
            .dl-nav__locale-desktop { display: inline-flex; }
        }
        .store-nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 0.85rem;
            color: #4B5563;
            font-size: 0.8125rem;
            font-weight: 500;
            letter-spacing: 0.01em;
            text-decoration: none;
            border-radius: 0.7rem;
            border: none;
            background: transparent;
            white-space: nowrap;
            transition: color 0.22s ease, background 0.22s ease;
        }
        .store-nav-link::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0.28rem;
            width: 0;
            height: 2px;
            border-radius: 9999px;
            background: linear-gradient(90deg, #C8102E, #9E0C24);
            transform: translateX(-50%);
            transition: width 0.25s var(--store-ease);
        }
        .store-nav-link:hover,
        .store-nav-link:focus-visible {
            color: #C8102E;
            background: rgba(200, 16, 46, 0.05);
            text-decoration: none;
        }
        .store-nav-link:hover::after,
        .store-nav-link:focus-visible::after,
        .store-nav-link.is-active::after {
            width: 1.15rem;
        }
        .store-nav-link.is-active {
            color: #C8102E;
            font-weight: 600;
            background: rgba(200, 16, 46, 0.07);
        }
        .store-nav-link.is-active:hover,
        .store-nav-link.is-active:focus-visible {
            color: #9E0C24;
            background: rgba(200, 16, 46, 0.1);
        }
        @media (min-width: 768px) {
            .dl-nav__right { gap: 0.55rem; }
        }
        .dl-nav__search-wrap {
            display: none;
        }
        @media (min-width: 900px) {
            .dl-nav__search-wrap { display: block; }
        }
        .store-nav-search {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            width: 11rem;
            height: 2.5rem;
            padding: 0 0.9rem 0 0.8rem;
            border-radius: 0.95rem;
            background: rgba(247, 248, 250, 0.95);
            border: 1px solid rgba(236, 236, 236, 0.95);
            transition: width 0.3s var(--store-ease), border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        @media (min-width: 1100px) {
            .store-nav-search { width: 13rem; }
        }
        .store-nav-search:focus-within {
            width: 15.5rem;
            background: #fff;
            border-color: rgba(200, 16, 46, 0.28);
            box-shadow: 0 0 0 4px rgba(200, 16, 46, 0.08);
        }
        .store-nav-search__icon {
            flex-shrink: 0;
            display: inline-flex;
            color: #9CA3AF;
        }
        .store-nav-search:focus-within .store-nav-search__icon {
            color: #C8102E;
        }
        .store-nav-search__input {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: none;
            background: transparent;
            outline: none;
            font: inherit;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #1E1E1E;
        }
        .store-nav-search__input::placeholder { color: #9CA3AF; }
        .store-locale-toggle {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem;
            border-radius: 0.85rem;
            background: rgba(247, 248, 250, 0.95);
            border: 1px solid rgba(236, 236, 236, 0.95);
            flex-shrink: 0;
        }
        .store-locale-toggle__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 1.8rem;
            padding: 0 0.5rem;
            border-radius: 0.65rem;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #6B7280;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .store-locale-toggle__btn:hover { color: #1E1E1E; }
        .store-locale-toggle__btn.is-active {
            background: linear-gradient(180deg, #D31434 0%, #C8102E 100%);
            color: #fff;
            box-shadow: 0 6px 14px rgba(200, 16, 46, 0.25);
        }
        .store-nav-actions,
        .store-nav-auth-links,
        .store-nav-glass-group {
            display: inline-flex;
            align-items: center;
            gap: 0.2rem;
        }
        .store-nav-actions {
            padding: 0.15rem;
            border-radius: 0.95rem;
            background: rgba(247, 248, 250, 0.7);
            border: 1px solid rgba(236, 236, 236, 0.8);
        }
        .store-nav-auth-links { display: none; }
        @media (min-width: 640px) {
            .store-nav-auth-links { display: inline-flex; gap: 0.4rem; }
        }
        .store-nav-cta {
            display: inline-flex;
            align-items: center;
            background: linear-gradient(180deg, #D31434 0%, #C8102E 55%, #9E0C24 100%);
            color: #fff;
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.55rem 1.05rem;
            border-radius: 0.9rem;
            text-decoration: none;
            box-shadow:
                0 10px 22px rgba(200, 16, 46, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: transform 0.2s ease, filter 0.2s ease, box-shadow 0.2s ease;
        }
        .store-nav-cta:hover {
            color: #fff;
            filter: brightness(1.04);
            transform: translateY(-1px);
            text-decoration: none;
            box-shadow: 0 14px 28px rgba(200, 16, 46, 0.34);
        }
        .store-nav-icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.4rem;
            height: 2.4rem;
            color: #1E1E1E;
            border-radius: 0.75rem;
            background: transparent;
            border: 1px solid transparent;
            text-decoration: none;
            transition: color 0.2s ease, background 0.2s ease, transform 0.2s ease;
        }
        .store-nav-icon-btn:hover,
        .store-nav-icon-btn:focus-visible {
            color: #C8102E;
            background: #fff;
            text-decoration: none;
            transform: translateY(-1px);
        }
        .store-nav-cart-badge {
            position: absolute;
            top: -3px;
            inset-inline-end: -3px;
            pointer-events: none;
        }
        .store-nav-actions .store-count-badge {
            border: none;
            box-shadow: 0 2px 8px rgba(200, 16, 46, 0.3);
        }
        .store-nav-dropdown-wrap { position: relative; }
        .store-nav-dropdown-menu {
            display: none;
            position: absolute;
            inset-inline-end: 0;
            top: 100%;
            padding-top: 0.55rem;
            z-index: 90;
            min-width: 14rem;
        }
        .store-nav-dropdown-wrap:hover .store-nav-dropdown-menu,
        .store-nav-dropdown-wrap.is-open .store-nav-dropdown-menu,
        .store-nav-dropdown-wrap:focus-within .store-nav-dropdown-menu {
            display: block;
        }
        .store-nav-dropdown-panel {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid #ECECEC;
            border-radius: 1.1rem;
            box-shadow: 0 20px 48px rgba(30, 30, 30, 0.12);
            overflow: hidden;
            animation: store-nav-dropdown-in 0.22s var(--store-ease);
        }
        @keyframes store-nav-dropdown-in {
            from { opacity: 0; transform: translateY(-6px) scale(0.98); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .store-nav-dropdown-panel a,
        .store-nav-dropdown-panel button {
            color: #1E1E1E;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .store-nav-dropdown-panel a:hover,
        .store-nav-dropdown-panel button:hover {
            color: #C8102E;
            background: rgba(200, 16, 46, 0.06);
        }
        button.store-nav-account { font: inherit; color: inherit; }
        .store-nav-account {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            max-width: 10.5rem;
            height: 2.4rem;
            padding: 0 0.55rem 0 0.2rem;
            border: 1px solid transparent;
            border-radius: 0.8rem;
            background: transparent;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .store-nav-dropdown-wrap.is-open .store-nav-account,
        .store-nav-account:hover,
        .store-nav-account:focus-visible {
            background: #fff;
            border-color: rgba(200, 16, 46, 0.12);
        }
        .store-nav-account-meta { min-width: 0; line-height: 1; }
        .store-nav-account-name {
            display: block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #1E1E1E;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .store-nav-account-chevron {
            flex-shrink: 0;
            width: 0.875rem;
            height: 0.875rem;
            color: #9CA3AF;
            transition: transform 0.25s ease, color 0.25s ease;
        }
        .store-nav-dropdown-wrap.is-open .store-nav-account-chevron {
            transform: rotate(180deg);
            color: #C8102E;
        }
        .store-nav-avatar {
            flex-shrink: 0;
            width: 2rem;
            height: 2rem;
            border-radius: 0.7rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(145deg, #E11D3F 0%, #C8102E 100%);
            box-shadow: 0 2px 8px rgba(200, 16, 46, 0.22);
        }
        .store-nav-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .store-nav-dropdown-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            background: rgba(247, 248, 250, 0.9);
            border-bottom: 1px solid #ECECEC;
        }
        .store-nav-dropdown-header .store-nav-avatar {
            width: 2.5rem;
            height: 2.5rem;
            font-size: 0.875rem;
            border-radius: 0.8rem;
        }
        .store-nav-dropdown-email {
            font-size: 0.75rem;
            color: #6B7280;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .store-nav-dropdown-logout {
            margin-top: 0.25rem;
            padding-top: 0.25rem;
            border-top: 1px solid #ECECEC;
            background: transparent;
        }

        /* Mobile drawer */
        .dl-nav__backdrop {
            position: fixed;
            inset: 0;
            z-index: 85;
            background: rgba(18, 8, 9, 0.48);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.28s ease;
        }
        .dl-nav.is-open .dl-nav__backdrop {
            opacity: 1;
            pointer-events: auto;
        }
        .dl-nav__drawer {
            position: fixed;
            top: 0;
            inset-inline-start: 0;
            z-index: 90;
            width: min(21rem, 90vw);
            height: 100vh;
            height: 100dvh;
            padding: 1.15rem 1.05rem 1.6rem;
            background:
                radial-gradient(ellipse 80% 40% at 0% 0%, rgba(200, 16, 46, 0.08), transparent 55%),
                #FFFFFF;
            border-inline-end: 1px solid #ECECEC;
            box-shadow: 24px 0 64px rgba(30, 30, 30, 0.14);
            transform: translateX(-105%);
            transition: transform 0.34s var(--store-ease);
            overflow-y: auto;
            pointer-events: none;
        }
        html.is-rtl .dl-nav__drawer { transform: translateX(105%); }
        .dl-nav.is-open .dl-nav__drawer {
            transform: translateX(0);
            pointer-events: auto;
        }
        .dl-nav__drawer-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-bottom: 1.35rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #ECECEC;
        }
        .dl-nav__drawer-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: inherit;
            min-width: 0;
        }
        .dl-nav__drawer-brand img {
            height: 3.25rem;
            width: auto;
            object-fit: contain;
        }
        .dl-nav__drawer-title {
            margin: 0;
            font-family: var(--store-display);
            font-size: 0.95rem;
            font-weight: 600;
            color: #1E1E1E;
            letter-spacing: -0.02em;
        }
        .dl-nav__drawer-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.4rem;
            height: 2.4rem;
            border: 1px solid #ECECEC;
            border-radius: 0.85rem;
            background: #F7F8FA;
            color: #1E1E1E;
            cursor: pointer;
            transition: color 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .dl-nav__drawer-close:hover {
            color: #C8102E;
            border-color: rgba(200, 16, 46, 0.2);
            background: rgba(200, 16, 46, 0.06);
        }
        .dl-nav__drawer-links {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            margin: 0 0 1.35rem;
        }
        .dl-nav__drawer-links .store-nav-link {
            justify-content: flex-start;
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 0.95rem;
            font-size: 0.95rem;
        }
        .dl-nav__drawer-links .store-nav-link::after { display: none; }
        .dl-nav__drawer-links .store-nav-link.is-active {
            color: #fff;
            background: linear-gradient(135deg, #D31434, #9E0C24);
            box-shadow: 0 10px 24px rgba(200, 16, 46, 0.28);
        }
        .dl-nav__drawer-search {
            margin-bottom: 1.25rem;
        }
        .dl-nav__drawer-search .store-nav-search {
            width: 100%;
            height: 2.85rem;
            border-radius: 1rem;
        }
        .dl-nav__drawer-search .store-nav-search:focus-within {
            width: 100%;
        }
        .dl-nav__drawer-locale {
            display: flex;
            margin-bottom: 1.15rem;
        }
        .dl-nav__drawer-locale .store-locale-toggle {
            width: 100%;
            justify-content: center;
            padding: 0.3rem;
        }
        .dl-nav__drawer-locale .store-locale-toggle__btn {
            flex: 1;
            height: 2.15rem;
        }
        .dl-nav__drawer-auth {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
            margin-top: auto;
            padding-top: 0.5rem;
        }
        .dl-nav__drawer-auth .store-nav-link,
        .dl-nav__drawer-auth .store-nav-cta {
            justify-content: center;
            width: 100%;
            text-align: center;
            padding-block: 0.85rem;
        }
        .dl-nav__drawer-auth .store-nav-link::after { display: none; }
        @media (min-width: 1024px) {
            .dl-nav__drawer,
            .dl-nav__backdrop { display: none !important; }
        }

        /* Footer — premium hierarchy */
        .dl-footer {
            --ft-bg: #161010;
            --ft-panel: #1E1515;
            --ft-line: rgba(255, 255, 255, 0.1);
            --ft-text: #F4EFEF;
            --ft-muted: rgba(244, 239, 239, 0.62);
            --ft-red: #D64548;
            --ft-red-deep: #A11D1F;
            position: relative;
            width: 100%;
            margin-top: 4rem;
            overflow: hidden;
            color: var(--ft-text);
            background:
                radial-gradient(ellipse 70% 50% at 0% 0%, rgba(161, 29, 31, 0.28), transparent 55%),
                radial-gradient(ellipse 50% 40% at 100% 100%, rgba(161, 29, 31, 0.16), transparent 50%),
                var(--ft-bg);
            font-family: var(--store-font);
        }
        .dl-footer::before {
            content: '';
            position: absolute;
            inset-inline: 0;
            top: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(214, 69, 72, 0.75), transparent);
        }
        .dl-footer__inner {
            position: relative;
            z-index: 1;
            width: 100%;
            margin: 0;
            padding: 3rem 1.5rem 1.35rem;
        }
        @media (min-width: 768px) {
            .dl-footer__inner { padding: 3.5rem 2.5rem 1.5rem; }
        }
        @media (min-width: 1200px) {
            .dl-footer__inner { padding: 3.75rem 3.25rem 1.65rem; }
        }

        .dl-footer__main {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            padding-bottom: 2.25rem;
            border-bottom: 1px solid var(--ft-line);
        }
        @media (min-width: 760px) {
            .dl-footer__main {
                grid-template-columns: 1.2fr 0.8fr;
                gap: 2.5rem 2rem;
            }
            .dl-footer__brand { grid-column: 1 / -1; }
        }
        @media (min-width: 1080px) {
            .dl-footer__main {
                grid-template-columns: 1.35fr 0.7fr 1.1fr;
                gap: 2rem 3rem;
                align-items: start;
            }
            .dl-footer__brand { grid-column: auto; }
        }

        .dl-footer__brand { min-width: 0; }
        .dl-footer__logo-link {
            display: inline-flex;
            margin-bottom: 1.15rem;
            padding: 0.55rem 0.75rem;
            border-radius: 0.85rem;
            background: rgba(255, 255, 255, 0.94);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .dl-footer__logo-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.28);
        }
        .dl-footer__logo {
            display: block;
            height: 3.75rem;
            width: auto;
            object-fit: contain;
        }
        @media (min-width: 768px) {
            .dl-footer__logo { height: 4.25rem; }
        }
        .dl-footer__quote {
            margin: 0;
            font-family: var(--store-display);
            font-size: clamp(1.5rem, 2.4vw, 1.9rem);
            font-weight: 600;
            letter-spacing: -0.04em;
            line-height: 1.2;
            color: #fff;
        }
        .dl-footer__cta {
            display: inline-flex;
            align-items: center;
            gap: 0.55rem;
            margin-top: 1.5rem;
            padding: 0.7rem 1.15rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #fff;
            text-decoration: none;
            background: linear-gradient(135deg, var(--ft-red), var(--ft-red-deep));
            box-shadow: 0 10px 24px rgba(161, 29, 31, 0.35);
            transition: transform 0.2s ease, box-shadow 0.2s ease, gap 0.2s ease;
        }
        .dl-footer__cta:hover {
            gap: 0.75rem;
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(161, 29, 31, 0.42);
            color: #fff;
        }

        .dl-footer__heading {
            margin: 0 0 1rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.45);
        }
        .dl-footer__links {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.7rem;
        }
        .dl-footer__links a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            width: fit-content;
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            font-size: 0.98rem;
            font-weight: 500;
            transition: color 0.2s ease, gap 0.2s ease;
        }
        .dl-footer__links a span:last-child {
            opacity: 0.45;
            color: var(--ft-red);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .dl-footer__links a:hover {
            color: #fff;
            gap: 0.7rem;
        }
        .dl-footer__links a:hover span:last-child {
            opacity: 1;
            transform: translateX(2px);
        }
        html.is-rtl .dl-footer__links a:hover span:last-child {
            transform: translateX(-2px);
        }

        .dl-footer__aside {
            display: grid;
            gap: 1.75rem;
        }
        .dl-footer__contact {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .dl-footer__contact-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.6rem;
            height: 2.6rem;
            border-radius: 0.75rem;
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            text-decoration: none;
            transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease, color 0.2s ease;
        }
        .dl-footer__contact-btn:hover {
            color: #fff;
            background: var(--ft-red-deep);
            border-color: var(--ft-red);
            transform: translateY(-3px);
        }

        .dl-footer__pay-card {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.45rem;
        }
        .dl-footer__pay {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.35rem 0.45rem;
            border-radius: 0.55rem;
            background: rgba(255, 255, 255, 0.92);
            transition: transform 0.2s ease;
        }
        .dl-footer__pay img {
            display: block;
            width: auto;
            height: 1.35rem;
            max-width: 3.5rem;
            object-fit: contain;
        }
        .dl-footer__pay:hover { transform: translateY(-2px); }

        .dl-footer__newsletter {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: center;
            margin: 0;
            padding: 1.75rem 0;
            border-bottom: 1px solid var(--ft-line);
        }
        @media (min-width: 860px) {
            .dl-footer__newsletter {
                grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                gap: 2rem;
                padding: 2rem 0;
            }
        }
        .dl-footer__newsletter-eyebrow {
            margin: 0 0 0.4rem !important;
            font-size: 0.7rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--ft-red) !important;
        }
        .dl-footer__newsletter-copy h3 {
            margin: 0;
            font-family: var(--store-display);
            font-size: clamp(1.25rem, 2vw, 1.5rem);
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #fff;
        }
        .dl-footer__newsletter-copy p {
            margin: 0.45rem 0 0;
            font-size: 0.92rem;
            line-height: 1.6;
            color: var(--ft-muted);
        }
        .dl-footer__newsletter-panel { display: grid; gap: 0.55rem; }
        .dl-footer__newsletter-status,
        .dl-footer__newsletter-error {
            margin: 0;
            font-size: 0.85rem;
            font-weight: 600;
            line-height: 1.4;
        }
        .dl-footer__newsletter-status { color: #86efac; }
        .dl-footer__newsletter-error { color: #fca5a5; }
        .dl-footer__newsletter-status[hidden],
        .dl-footer__newsletter-error[hidden] { display: none !important; }
        .dl-footer__newsletter-form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            padding: 0.35rem;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        @media (min-width: 560px) {
            .dl-footer__newsletter-form {
                flex-direction: row;
                align-items: stretch;
            }
        }
        .dl-footer__newsletter-field {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 0;
            gap: 0.35rem;
            padding-inline-start: 0.85rem;
        }
        .dl-footer__newsletter-icon {
            display: inline-flex;
            color: rgba(255, 255, 255, 0.45);
            flex-shrink: 0;
        }
        .dl-footer__newsletter-form input {
            flex: 1;
            min-width: 0;
            height: 2.75rem;
            padding: 0 0.75rem 0 0.2rem;
            border: none;
            outline: none;
            background: transparent;
            font: inherit;
            font-size: 0.94rem;
            color: #fff;
        }
        .dl-footer__newsletter-form input::placeholder { color: rgba(255, 255, 255, 0.4); }
        .dl-footer__newsletter-form input:disabled { opacity: 0.65; cursor: default; }
        .dl-footer__newsletter-form button {
            flex-shrink: 0;
            height: 2.75rem;
            padding: 0 1.35rem;
            border: none;
            border-radius: 9999px;
            font: inherit;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, var(--ft-red), var(--ft-red-deep));
            transition: filter 0.2s ease, transform 0.2s ease, opacity 0.2s ease;
        }
        .dl-footer__newsletter-form button:hover:not(:disabled) {
            filter: brightness(1.08);
            transform: translateY(-1px);
        }
        .dl-footer__newsletter-form button:disabled {
            opacity: 0.7;
            cursor: default;
        }
        .dl-footer__newsletter-form.is-loading button {
            opacity: 0.8;
            pointer-events: none;
        }

        .dl-footer__bottom {
            display: grid;
            grid-template-columns: 1fr;
            gap: 0.85rem;
            align-items: center;
            justify-items: center;
            padding-top: 1.25rem;
            text-align: center;
        }
        @media (min-width: 900px) {
            .dl-footer__bottom {
                grid-template-columns: 1fr 1fr;
                justify-items: stretch;
                text-align: start;
            }
            .dl-footer__legal { justify-content: flex-end; }
        }
        .dl-footer__copy {
            margin: 0;
            font-size: 0.8125rem;
            color: var(--ft-muted);
        }
        .dl-footer__legal {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem 1.1rem;
            justify-content: center;
            align-items: center;
        }
        .dl-footer__legal a {
            font-size: 0.8125rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.55);
            text-decoration: none;
            transition: color 0.2s ease;
        }
        .dl-footer__legal a:hover { color: #fff; }

        .store-footer-shell,
        .store-footer-panel { display: contents; }
        /* Wishlist toggle */
        .store-wishlist-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.95);
            color: #1A1A1A;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition:
                color var(--store-duration) var(--store-ease),
                background var(--store-duration) var(--store-ease),
                border-color var(--store-duration) var(--store-ease),
                box-shadow var(--store-duration) var(--store-ease),
                transform var(--store-duration) var(--store-ease);
        }
        .store-wishlist-btn--sm {
            width: 2.25rem;
            height: 2.25rem;
            padding: 0;
        }
        .store-wishlist-btn--md,
        .store-wishlist-btn--lg {
            min-height: 2.5rem;
            padding: 0 1rem;
        }
        .store-wishlist-btn--lg {
            min-height: 2.75rem;
            padding: 0 1.125rem;
        }
        .store-wishlist-btn:hover,
        .store-wishlist-btn:focus-visible {
            color: #990011;
            border-color: rgba(153, 0, 17, 0.25);
            background: rgba(153, 0, 17, 0.06);
            box-shadow: 0 0 0 4px rgba(153, 0, 17, 0.08);
        }
        .store-wishlist-btn.is-active {
            color: #fff;
            background: linear-gradient(180deg, #b80015 0%, #990011 100%);
            border-color: transparent;
        }
        .store-wishlist-btn.is-active:hover,
        .store-wishlist-btn.is-active:focus-visible {
            color: #fff;
            filter: brightness(1.06);
            box-shadow: 0 4px 14px rgba(153, 0, 17, 0.35);
        }
        .store-wishlist-btn.is-loading {
            opacity: 0.7;
            pointer-events: none;
        }
        .store-wishlist-btn__icon {
            flex-shrink: 0;
        }
        .store-wishlist-btn__icon--filled {
            display: none;
        }
        .store-wishlist-btn.is-active .store-wishlist-btn__icon--outline {
            display: none;
        }
        .store-wishlist-btn.is-active .store-wishlist-btn__icon--filled {
            display: block;
        }
        .store-wishlist-btn__label {
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .store-product-card__media {
            position: relative;
        }
        .store-product-card__wishlist {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            z-index: 3;
        }
        /* —— Product commerce UI —— */
        .store-btn-cart {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 9999px;
            font-family: inherit;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            transition: filter 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        .store-btn-cart--primary {
            color: #fff;
            background: linear-gradient(180deg, #b80015 0%, #990011 45%, #7a000e 100%);
            border-color: rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 14px rgba(153, 0, 17, 0.28);
        }
        .store-btn-cart--primary:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(153, 0, 17, 0.38);
        }
        .store-btn-cart--block { width: 100%; }
        .store-btn-cart--lg {
            min-height: 3rem;
            padding: 0 1.5rem;
            font-size: 0.9375rem;
        }
        .store-wishlist-btn--secondary {
            width: 100%;
            border-color: rgba(153, 0, 17, 0.15);
            background: #fff;
        }
        .store-wishlist-btn--secondary.is-active {
            background: linear-gradient(180deg, #b80015 0%, #990011 100%);
        }
        .store-qty {
            display: inline-flex;
            align-items: stretch;
            border-radius: 9999px;
            background: #fff;
            border: 1px solid rgba(153, 0, 17, 0.12);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }
        .store-qty--sm { height: 2.25rem; }
        .store-qty--md { height: 2.5rem; }
        .store-qty--lg { height: 3rem; }
        .store-qty__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            padding: 0 0.75rem;
            border: none;
            background: rgba(153, 0, 17, 0.06);
            color: #1A1A1A;
            font-size: 1.125rem;
            font-weight: 600;
            line-height: 1;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .store-qty__btn:hover {
            background: rgba(153, 0, 17, 0.12);
            color: #990011;
        }
        .store-qty__input {
            width: 3rem;
            min-width: 2.5rem;
            padding: 0;
            border: none;
            border-left: 1px solid rgba(153, 0, 17, 0.08);
            border-right: 1px solid rgba(153, 0, 17, 0.08);
            background: transparent;
            text-align: center;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            color: #1A1A1A;
            -moz-appearance: textfield;
        }
        .store-qty__input::-webkit-outer-spin-button,
        .store-qty__input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .store-price { display: flex; flex-wrap: wrap; align-items: baseline; gap: 0.375rem 0.625rem; }
        .store-price--sm .store-price__current { font-size: 0.9375rem; }
        .store-price--lg .store-price__current { font-size: 1.5rem; font-weight: 700; }
        .store-price__compare {
            font-size: 0.875rem;
            color: #9ca3af;
            text-decoration: line-through;
        }
        .store-price--lg .store-price__compare { font-size: 1rem; }
        .store-price__current { font-weight: 600; color: #1A1A1A; }
        .store-price__current--sale { color: #990011; }
        .store-price__save {
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: #fff;
            background: linear-gradient(180deg, #c9a227, #a67c00);
            padding: 0.2rem 0.5rem;
            border-radius: 9999px;
        }
        .store-product-badges {
            position: absolute;
            top: 0.5rem;
            left: 0.5rem;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 0.375rem;
            max-width: calc(100% - 3.5rem);
        }
        .store-product-badge {
            display: inline-block;
            padding: 0.25rem 0.625rem;
            font-size: 0.625rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            border-radius: 9999px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }
        .store-product-badge--premium {
            color: #5c4a00;
            background: linear-gradient(135deg, #fceabb 0%, #f8d86a 45%, #e8b923 100%);
            border: 1px solid rgba(255, 255, 255, 0.55);
            box-shadow: 0 2px 10px rgba(201, 162, 39, 0.35);
        }
        .store-product-badge--accent {
            color: #1A1A1A;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }
        .store-product-badge--owned {
            color: #fff;
            background: linear-gradient(180deg, #4A4D4E, #1A1A1A);
        }
        .store-product-card {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
            border-color: rgba(0, 0, 0, 0.06);
        }
        .store-product-card--premium {
            position: relative;
            border: 1px solid transparent;
            background:
                linear-gradient(#fffef9, #ffffff) padding-box,
                linear-gradient(145deg, rgba(252, 234, 187, 0.9), rgba(232, 185, 35, 0.75), rgba(201, 162, 39, 0.5)) border-box;
            box-shadow:
                0 6px 28px rgba(201, 162, 39, 0.14),
                0 2px 8px rgba(201, 162, 39, 0.08),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        .store-product-card--premium::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            box-shadow: inset 0 0 24px rgba(252, 234, 187, 0.12);
        }
        .store-product-card--premium .store-product-card__media {
            background: linear-gradient(180deg, #fffdf5 0%, #f8f9fa 100%);
        }
        .store-product-card--premium .store-product-card__title-link:hover .store-product-card__title {
            color: #8a6d00;
        }
        .store-product-card--premium.store-card--bordered:hover {
            border-color: transparent;
            box-shadow:
                0 10px 36px rgba(201, 162, 39, 0.18),
                0 4px 12px rgba(201, 162, 39, 0.1),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        .store-product-card--owned {
            box-shadow: 0 0 0 2px rgba(153, 0, 17, 0.08);
        }
        .store-product-card__image-link {
            display: block;
            aspect-ratio: 1;
            background: #f8f9fa;
            overflow: hidden;
        }
        .store-product-card__image {
            display: block;
            width: 300px;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .store-product-card:hover .store-product-card__image { transform: scale(1.04); }
        .store-product-card__image-link--empty {
            display: flex; align-items: center; justify-content: center;
            color: #9ca3af; font-size: 0.875rem;
        }
        .store-product-card__body { display: flex; flex-direction: column; gap: 0.5rem; padding: 0.875rem 1rem 1rem; flex: 1; }
        .store-product-card__title-link { text-decoration: none; color: inherit; }
        .store-product-card__title {
            margin: 0; font-size: 0.9375rem; font-weight: 600; color: #1A1A1A;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .store-product-card__title-link:hover .store-product-card__title { color: #990011; }
        .store-product-card__rating {
            display: flex; flex-wrap: wrap; align-items: center; gap: 0.375rem;
            margin: 0; font-size: 0.75rem; color: #6b7280;
        }
        .store-product-card__actions { margin-top: auto; padding-top: 0.375rem; }
        .store-product-detail {
            display: grid; grid-template-columns: 1fr; gap: 2rem;
            padding: 1.25rem; border-radius: 1rem; background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.04);
        }
        @media (min-width: 768px) {
            .store-product-detail { grid-template-columns: 1fr 1fr; padding: 1.5rem; }
        }
        .store-product-detail--premium {
            border: 1px solid transparent;
            background:
                linear-gradient(145deg, #fffef9 0%, #ffffff 50%) padding-box,
                linear-gradient(145deg, rgba(252, 234, 187, 0.85), rgba(201, 162, 39, 0.45)) border-box;
            box-shadow:
                0 10px 40px rgba(201, 162, 39, 0.12),
                0 0 0 1px rgba(232, 185, 35, 0.08);
        }
        .store-product-gallery__stage {
            position: relative; aspect-ratio: 1; border-radius: 0.75rem;
            overflow: hidden; background: #f1f3f5;
        }
        .store-product-gallery__stage img { width: 100%; height: 100%; object-fit: cover; }
        .store-product-gallery__nav {
            position: absolute; top: 50%; transform: translateY(-50%);
            z-index: 2; width: 2.75rem; height: 2.75rem; border-radius: 9999px;
            border: none; background: rgba(255,255,255,0.95); color: #1A1A1A;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12); cursor: pointer;
        }
        .store-product-gallery__nav--prev { left: 0.5rem; }
        .store-product-gallery__nav--next { right: 0.5rem; }
        .store-product-gallery__counter {
            position: absolute; bottom: 0.75rem; left: 50%; transform: translateX(-50%);
            padding: 0.25rem 0.625rem; border-radius: 9999px;
            background: rgba(26,26,26,0.65); color: #fff; font-size: 0.75rem;
        }
        .store-product-gallery__thumbs { display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.75rem; }
        .store-product-gallery__thumb {
            width: 4rem; height: 4rem; padding: 0; border: 2px solid transparent;
            border-radius: 0.5rem; overflow: hidden; cursor: pointer; background: #fff;
        }
        .store-product-gallery__thumb.is-active { border-color: #990011; }
        .store-product-gallery__thumb img { width: 100%; height: 100%; object-fit: cover; }
        .store-product-detail__title { margin: 0 0 0.5rem; font-size: 1.75rem; font-weight: 700; color: #1A1A1A; }
        .store-product-detail__short { margin: 1rem 0 0; color: #4A4D4E; line-height: 1.6; }
        .store-product-actions {
            display: flex; flex-direction: column; gap: 0.75rem;
            margin-top: 1.5rem; padding: 1.25rem;
            border-radius: 1rem; background: rgba(153, 0, 17, 0.04);
            border: 1px solid rgba(153, 0, 17, 0.08);
        }
        .store-product-actions__cart { display: flex; flex-direction: column; gap: 0.75rem; }
        .store-product-actions__qty-label { font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; }
        .store-product-actions__login-hint { margin: 0; color: #6b7280; font-size: 0.875rem; }
        .store-product-detail__description { margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid rgba(0,0,0,0.06); }
        .store-product-detail__description h2 { margin: 0 0 0.75rem; font-size: 1.125rem; }
        .store-page-header__title { margin: 0; font-size: 1.75rem; font-weight: 700; color: #1A1A1A; }
        .store-page-header__subtitle { margin: 0.25rem 0 0; color: #6b7280; font-size: 0.875rem; }

        /* Account / Profile */
        .dl-account {
            --acc-red: #A11D1F;
            --acc-red-deep: #7E1517;
            --acc-ink: #1E1E1E;
            --acc-muted: #6B7280;
            --acc-line: #E6E8EC;
            --acc-bg: #F4F5F7;
            width: 100%;
            margin: 0;
            padding: 1.75rem 0 3rem;
        }
        @media (min-width: 768px) {
            .dl-account { padding: 2.25rem 0 3.5rem; }
        }
        .dl-account__hero {
            display: block;
            margin-bottom: 1.75rem;
            padding: 1.75rem 1.5rem;
            border-radius: 1.35rem;
            background:
                radial-gradient(ellipse 80% 120% at 100% 0%, rgba(161, 29, 31, 0.12), transparent 55%),
                linear-gradient(135deg, #FFFFFF 0%, #F8F8FA 100%);
            border: 1px solid var(--acc-line);
        }
        @media (min-width: 768px) {
            .dl-account__hero { padding: 2rem 2.1rem; }
        }
        .dl-account__eyebrow {
            margin: 0 0 0.4rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--acc-red);
        }
        .dl-account__title {
            margin: 0;
            font-family: var(--store-display);
            font-size: clamp(1.75rem, 3vw, 2.15rem);
            font-weight: 700;
            letter-spacing: -0.04em;
            color: var(--acc-ink);
        }
        .dl-account__subtitle {
            margin: 0.55rem 0 0;
            font-size: 0.95rem;
            line-height: 1.6;
            color: var(--acc-muted);
        }

        .dl-account__layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            align-items: stretch;
        }
        @media (min-width: 900px) {
            .dl-account__layout {
                grid-template-columns: 15.5rem minmax(0, 1fr);
                gap: 1.75rem;
            }
        }

        .dl-account__aside {
            display: flex;
            flex-direction: column;
            gap: 0.85rem;
            height: 100%;
            min-height: 100%;
            padding: 1rem;
            border-radius: 1.2rem;
            background: #fff;
            border: 1px solid var(--acc-line);
        }
        .dl-account__user-chip {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding-bottom: 0.85rem;
            border-bottom: 1px solid var(--acc-line);
        }
        .dl-account__user-chip-photo {
            flex-shrink: 0;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.75rem;
            object-fit: cover;
        }
        .dl-account__user-chip-copy {
            display: grid;
            gap: 0.1rem;
            min-width: 0;
        }
        .dl-account__user-chip-copy strong {
            font-size: 0.9rem;
            color: var(--acc-ink);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dl-account__user-chip-copy span {
            font-size: 0.78rem;
            color: var(--acc-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .dl-account__nav {
            display: grid;
            gap: 0.2rem;
        }
        .dl-account__nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.7rem 0.8rem;
            border-radius: 0.75rem;
            color: #374151;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            transition: background 0.2s ease, color 0.2s ease;
        }
        .dl-account__nav-link span:last-child {
            opacity: 0;
            color: var(--acc-red);
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .dl-account__nav-link:hover {
            background: #FDF3F3;
            color: var(--acc-red);
        }
        .dl-account__nav-link:hover span:last-child,
        .dl-account__nav-link.is-active span:last-child {
            opacity: 1;
        }
        .dl-account__nav-link.is-active {
            background: #FDF3F3;
            color: var(--acc-red);
            font-weight: 700;
        }
        .dl-account__logout {
            display: inline-flex;
            margin-top: auto;
            padding: 0.65rem 0.8rem;
            border-radius: 0.75rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--acc-muted);
            text-decoration: none;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .dl-account__logout:hover {
            color: var(--acc-red);
            background: #FDF3F3;
        }

        .dl-account__panel {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 100%;
            padding: 1.5rem 1.25rem 1.75rem;
            border-radius: 1.35rem;
            background: #fff;
            border: 1px solid var(--acc-line);
            box-shadow: 0 10px 30px rgba(30, 30, 30, 0.04);
        }
        @media (min-width: 768px) {
            .dl-account__panel { padding: 1.85rem 2rem 2rem; }
        }
        .dl-account__panel-head {
            margin-bottom: 1.5rem;
            padding-bottom: 1.15rem;
            border-bottom: 1px solid var(--acc-line);
        }
        .dl-account__panel-head h2 {
            margin: 0;
            font-family: var(--store-display);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--acc-ink);
        }
        .dl-account__panel-head p {
            margin: 0.4rem 0 0;
            font-size: 0.9rem;
            line-height: 1.55;
            color: var(--acc-muted);
        }

        .dl-account__alert {
            margin-bottom: 1.15rem;
            padding: 0.85rem 1rem;
            border-radius: 0.85rem;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .dl-account__alert--success {
            color: #166534;
            background: #ECFDF3;
            border: 1px solid #BBF7D0;
        }
        .dl-account__alert--error {
            color: #991B1B;
            background: #FEF2F2;
            border: 1px solid #FECACA;
        }
        .dl-account__alert ul {
            margin: 0;
            padding-inline-start: 1.1rem;
        }

        .dl-account__form {
            display: grid;
            gap: 1.15rem;
        }
        .dl-account__avatar-field {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 1rem 1.25rem;
            padding: 1rem;
            border-radius: 1rem;
            background: #FAFBFC;
            border: 1px solid var(--acc-line);
        }
        .dl-account__avatar-preview {
            flex-shrink: 0;
            width: 5.5rem;
            height: 5.5rem;
            border-radius: 1.1rem;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(145deg, #C43336, var(--acc-red-deep));
            color: #fff;
            font-family: var(--store-display);
            font-size: 1.35rem;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(161, 29, 31, 0.2);
        }
        .dl-account__avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .dl-account__avatar-meta {
            display: grid;
            gap: 0.25rem;
            min-width: 0;
        }
        .dl-account__avatar-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--acc-ink);
        }
        .dl-account__avatar-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.65rem 0.9rem;
            margin-top: 0.35rem;
        }
        .dl-account__avatar-upload {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.25rem;
            padding: 0 0.95rem;
            border-radius: 9999px;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: var(--acc-red);
            transition: filter 0.2s ease;
        }
        .dl-account__avatar-upload:hover { filter: brightness(1.06); }
        .dl-account__avatar-field input[type="file"] {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .dl-account__avatar-remove {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--acc-muted);
            cursor: pointer;
        }
        .dl-account__avatar-remove input {
            width: 0.95rem;
            height: 0.95rem;
            accent-color: var(--acc-red);
        }
        .dl-account__field {
            display: grid;
            gap: 0.4rem;
        }
        .dl-account__field label {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #4B5563;
        }
        .dl-account__field input {
            width: 100%;
            height: 2.9rem;
            padding: 0 0.95rem;
            border-radius: 0.85rem;
            border: 1px solid #D7DBE2;
            background: #FAFBFC;
            font: inherit;
            font-size: 0.95rem;
            color: var(--acc-ink);
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        .dl-account__field input:focus {
            background: #fff;
            border-color: rgba(161, 29, 31, 0.45);
            box-shadow: 0 0 0 4px rgba(161, 29, 31, 0.1);
        }
        .dl-account__field input:disabled {
            color: #9CA3AF;
            background: #F3F4F6;
            cursor: not-allowed;
        }
        .dl-account__hint {
            font-size: 0.78rem;
            color: var(--acc-muted);
        }
        .dl-account__actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem 1rem;
            margin-top: 0.35rem;
        }
        .dl-account__submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 2.85rem;
            padding: 0 1.4rem;
            border: none;
            border-radius: 9999px;
            font: inherit;
            font-size: 0.875rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #C43336, var(--acc-red-deep));
            box-shadow: 0 10px 22px rgba(161, 29, 31, 0.25);
            transition: transform 0.2s ease, filter 0.2s ease;
        }
        .dl-account__submit:hover {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }
        .dl-account__secondary {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--acc-muted);
            text-decoration: none;
        }
        .dl-account__secondary:hover { color: var(--acc-red); }

        .dl-account__list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 0.75rem;
        }
        .dl-account__list-item {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem 1rem;
            padding: 1rem 1.1rem;
            border-radius: 1rem;
            background: #FAFBFC;
            border: 1px solid var(--acc-line);
        }
        .dl-account__list-item--stack {
            flex-direction: column;
            align-items: stretch;
        }
        .dl-account__list-title {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: var(--acc-ink);
            text-decoration: none;
        }
        a.dl-account__list-title:hover { color: var(--acc-red); }
        .dl-account__list-meta {
            margin: 0.25rem 0 0;
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem 0.75rem;
            font-size: 0.82rem;
            color: var(--acc-muted);
        }
        .dl-account__list-side {
            display: grid;
            gap: 0.35rem;
            justify-items: end;
            text-align: end;
        }
        .dl-account__list-total {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--acc-ink);
        }
        .dl-account__badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.55rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--acc-red);
            background: #FDF3F3;
        }
        .dl-account__rating { color: #D97706; font-weight: 700; }
        .dl-account__review-title {
            margin: 0.15rem 0 0;
            font-weight: 700;
            color: var(--acc-ink);
        }
        .dl-account__review-body {
            margin: 0.2rem 0 0;
            font-size: 0.9rem;
            line-height: 1.55;
            color: #4B5563;
        }
        .dl-account__empty {
            margin: 0;
            padding: 1.25rem 0.25rem;
            color: var(--acc-muted);
            font-size: 0.95rem;
        }
        .dl-account__pager { margin-top: 1.25rem; }
        .dl-account__product-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }
        @media (min-width: 720px) {
            .dl-account__product-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 1100px) {
            .dl-account__product-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .dl-account__back {
            display: inline-flex;
            margin-bottom: 0.65rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--acc-muted);
            text-decoration: none;
        }
        .dl-account__back:hover { color: var(--acc-red); }
        .dl-account__table-wrap {
            overflow-x: auto;
            border-radius: 1rem;
            border: 1px solid var(--acc-line);
        }
        .dl-account__table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .dl-account__table th,
        .dl-account__table td {
            padding: 0.85rem 1rem;
            text-align: start;
        }
        .dl-account__table th {
            background: #FAFBFC;
            font-size: 0.75rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--acc-muted);
        }
        .dl-account__table td {
            border-top: 1px solid var(--acc-line);
            color: var(--acc-ink);
        }
        .dl-account__table th:not(:first-child),
        .dl-account__table td:not(:first-child) {
            text-align: end;
        }
        .dl-account__totals {
            margin-top: 1.15rem;
            display: grid;
            gap: 0.35rem;
            justify-items: end;
            font-size: 0.92rem;
            color: #4B5563;
        }
        .dl-account__totals-strong {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--acc-ink);
        }

        .store-cart-layout { display: grid; grid-template-columns: 1fr; gap: 1.5rem; align-items: start; }
        @media (min-width: 900px) {
            .store-cart-layout { grid-template-columns: 1fr minmax(0, 1fr); }
        }
        .store-cart-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 0.875rem; }
        .store-cart-item {
            display: grid; grid-template-columns: 5rem 1fr auto; gap: 1rem;
            padding: 1rem; border-radius: 1rem; background: #fff;
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
        }
        .store-cart-item--premium {
            border: 1px solid rgba(201, 162, 39, 0.35);
            background: linear-gradient(135deg, #fffef8 0%, #fff 55%);
            box-shadow: 0 4px 16px rgba(201, 162, 39, 0.08);
        }
        .store-cart-item__thumb {
            display: block; width: 5rem; height: 5rem; border-radius: 0.625rem;
            overflow: hidden; background: #f1f3f5;
        }
        .store-cart-item__thumb img { width: 100%; height: 100%; object-fit: cover; }
        .store-cart-item__name { font-weight: 600; color: #1A1A1A; text-decoration: none; }
        .store-cart-item__name:hover { color: #990011; }
        .store-cart-item__unit { margin: 0.25rem 0 0.5rem; font-size: 0.8125rem; color: #6b7280; }
        .store-cart-item__qty-form { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; }
        .store-cart-item__update {
            font-size: 0.75rem; font-weight: 600; color: #990011;
            background: none; border: none; cursor: pointer; text-decoration: underline;
        }
        .store-cart-item__aside { text-align: right; display: flex; flex-direction: column; gap: 0.5rem; align-items: flex-end; }
        .store-cart-item__line-total { margin: 0; font-weight: 700; color: #1A1A1A; white-space: nowrap; }
        .store-cart-item__remove { font-size: 0.75rem; color: #dc2626; background: none; border: none; cursor: pointer; }
        .store-cart-summary, .store-checkout-summary {
            padding: 1.25rem; border-radius: 1rem;
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(153, 0, 17, 0.08);
            box-shadow: 0 8px 32px rgba(153, 0, 17, 0.06);
            position: sticky; top: 5.5rem;
        }
        .store-cart-summary__title, .store-checkout-summary__title { margin: 0 0 1rem; font-size: 1.125rem; font-weight: 700; }
        .store-price-breakdown { margin: 0; }
        .store-price-breakdown__row {
            display: flex; justify-content: space-between; align-items: baseline; gap: 1rem;
            padding: 0.5rem 0; font-size: 0.875rem;
        }
        .store-price-breakdown__row dt { color: #6b7280; font-weight: 500; }
        .store-price-breakdown__row dd { margin: 0; font-weight: 600; color: #1A1A1A; }
        .store-price-breakdown__row--discount dd { color: #16a34a; }
        .store-price-breakdown__row--discount-total { border-top: 1px dashed rgba(22, 163, 74, 0.25); }
        .store-price-breakdown__row--total {
            margin-top: 0.5rem; padding-top: 0.75rem;
            border-top: 2px solid rgba(153, 0, 17, 0.12);
            font-size: 1rem;
        }
        .store-price-breakdown__row--total dt,
        .store-price-breakdown__row--total dd { font-weight: 700; color: #990011; }
        .store-cart-summary__note { margin: 0.75rem 0 1rem; font-size: 0.75rem; color: #9ca3af; }
        .store-cart-summary__continue { display: block; margin-top: 0.75rem; text-align: center; font-size: 0.8125rem; color: #6b7280; }
        .store-checkout-layout { display: grid; grid-template-columns: 1fr; gap: 1.5rem; align-items: start; }
        @media (min-width: 960px) {
            .store-checkout-layout { grid-template-columns: 1fr minmax(0, 1fr); }
        }
        .store-checkout-section {
            padding: 1.25rem; margin-bottom: 1rem; border-radius: 1rem;
            background: #fff; border: 1px solid rgba(0, 0, 0, 0.06);
        }
        .store-checkout-section__title { margin: 0 0 1rem; font-size: 1rem; font-weight: 700; }
        .store-checkout-grid { display: grid; gap: 0.75rem; margin-bottom: 0.75rem; }
        .store-checkout-grid--2 { grid-template-columns: 1fr 1fr; }
        .store-field {
            width: 100%; padding: 0.625rem 0.875rem; margin-bottom: 0.75rem;
            font-family: inherit; font-size: 0.875rem;
            border: 1px solid rgba(153, 0, 17, 0.12); border-radius: 0.5rem;
            outline: none; transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .store-field:focus { border-color: rgba(153, 0, 17, 0.35); box-shadow: 0 0 0 3px rgba(153, 0, 17, 0.1); }
        .store-field--textarea { resize: vertical; min-height: 4rem; }
        .store-field-label { display: block; margin-bottom: 0.375rem; font-size: 0.8125rem; font-weight: 600; color: #4A4D4E; }
        .store-checkout-form__submit { width: 100%; margin-top: 0.5rem; }
        .store-checkout-items { list-style: none; margin: 0 0 1rem; padding: 0 0 1rem; border-bottom: 1px solid rgba(0,0,0,0.06); }
        .store-checkout-items__row { display: flex; justify-content: space-between; gap: 0.75rem; padding: 0.375rem 0; font-size: 0.8125rem; }
        .store-checkout-items__name { color: #4A4D4E; flex: 1; min-width: 0; }
        .store-checkout-items__price { font-weight: 600; white-space: nowrap; }
        .store-checkout-summary__secure { margin: 1rem 0 0; font-size: 0.75rem; color: #9ca3af; line-height: 1.4; }
        .store-checkout-summary__coupon-msg { margin: 0.75rem 0 0; font-size: 0.8125rem; color: #16a34a; }
        .store-empty-state { padding: 2rem; text-align: center; color: #6b7280; }
        .store-btn-primary {
            background: linear-gradient(180deg, #b80015 0%, #990011 45%, #7a000e 100%);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: filter 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .store-btn-primary:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(153, 0, 17, 0.35);
        }
        .store-inline-link {
            color: #990011;
            font-weight: 600;
            text-decoration: none;
            border-radius: 0.25rem;
            transition: color 0.2s ease, background 0.2s ease;
        }
        .store-inline-link:hover {
            color: #7a000e;
            background: rgba(153, 0, 17, 0.08);
        }
    </style>
    @stack('styles')
</head>
<body
    class="store-layout antialiased {{ request()->routeIs('home') ? 'store-layout--home' : '' }}"
    style="font-family: var(--store-font); color: var(--store-ink);"
    data-wishlist-ids='@json($wishlistProductIds ?? [])'
    data-login-url="{{ route('login') }}"
    @auth data-wishlist-toggle-url="{{ route('wishlist.toggle') }}" @endauth
>
    <header class="dl-nav" id="store-navbar-shell" data-dl-nav>
        <div class="dl-nav__bar" data-dl-nav-bar>
            <div class="dl-nav__inner">
                <div class="dl-nav__left">
                    <button type="button" class="dl-nav__menu-btn" data-nav-toggle aria-expanded="false" aria-controls="dl-nav-drawer" aria-label="{{ __('Menu') }}">
                        <span></span><span></span><span></span>
                    </button>
                    <a href="{{ route('home') }}" class="dl-nav__brand">
                        <img src="{{ ($headerSettings ?? null)?->logoUrl() ?? asset('images/logo.png') }}" alt="{{ config('app.name') }}">
                    </a>
                </div>

                <div class="dl-nav__center">
                    <nav class="dl-nav__links dl-nav__links--desktop" aria-label="{{ __('Main navigation') }}">
                        <div class="dl-nav__track">
                            @forelse($headerNavLinks ?? [] as $navLink)
                                @php
                                    $navHref = is_object($navLink) && method_exists($navLink, 'resolvedUrl')
                                        ? $navLink->resolvedUrl()
                                        : ($navLink->resolvedUrl ?? '#');
                                    $navActive = is_object($navLink) && method_exists($navLink, 'isActiveRoute')
                                        ? $navLink->isActiveRoute()
                                        : (bool) ($navLink->isActiveRoute ?? false);
                                @endphp
                                <a href="{{ $navHref }}" class="store-nav-link {{ $navActive ? 'is-active' : '' }}">{{ __($navLink->label) }}</a>
                            @empty
                                <a href="{{ route('home') }}" class="store-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">{{ __('Home') }}</a>
                                <a href="{{ route('products.index') }}" class="store-nav-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}">{{ __('Products') }}</a>
                                <a href="{{ route('offers.index') }}" class="store-nav-link {{ request()->routeIs('offers.*') ? 'is-active' : '' }}">{{ __('Offers') }}</a>
                            @endforelse
                        </div>
                    </nav>
                </div>

                <div class="dl-nav__right">
                    @if(($headerSettings?->show_search ?? true))
                        <div class="dl-nav__search-wrap">
                            @include('store.partials.nav-search')
                        </div>
                    @endif

                    @php $currentLocale = app()->getLocale(); @endphp
                    <div class="store-locale-toggle dl-nav__locale-desktop" role="group" aria-label="{{ __('Language') }}">
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="store-locale-toggle__btn {{ $currentLocale === 'en' ? 'is-active' : '' }}"
                           hreflang="en" lang="en"
                           @if($currentLocale === 'en') aria-current="true" @endif>EN</a>
                        <a href="{{ route('locale.switch', 'ar') }}"
                           class="store-locale-toggle__btn {{ $currentLocale === 'ar' ? 'is-active' : '' }}"
                           hreflang="ar" lang="ar"
                           @if($currentLocale === 'ar') aria-current="true" @endif>AR</a>
                    </div>

                    <div class="store-nav-actions store-nav-glass-group">
                        @include('store.partials.nav-actions')
                    </div>

                    @guest
                        <div class="store-nav-auth-links store-nav-glass-group">
                            <a href="{{ route('login') }}" class="store-nav-link">{{ __('Login') }}</a>
                            <a href="{{ route('register') }}" class="store-nav-cta">{{ __('Register') }}</a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>

        <div class="dl-nav__backdrop" data-nav-backdrop></div>
        <aside class="dl-nav__drawer" id="dl-nav-drawer" data-nav-drawer aria-hidden="true">
            <div class="dl-nav__drawer-head">
                <a href="{{ route('home') }}" class="dl-nav__drawer-brand">
                    <img src="{{ ($headerSettings ?? null)?->logoUrl() ?? asset('images/logo.png') }}" alt="">
                    <p class="dl-nav__drawer-title">{{ config('app.name') }}</p>
                </a>
                <button type="button" class="dl-nav__drawer-close" data-nav-close aria-label="{{ __('Close') }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M6 6l12 12M18 6L6 18" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>

            @if(($headerSettings?->show_search ?? true))
                <div class="dl-nav__drawer-search">
                    @include('store.partials.nav-search', ['searchId' => 'store-nav-search-input-mobile'])
                </div>
            @endif

            <div class="dl-nav__drawer-locale">
                <div class="store-locale-toggle" role="group" aria-label="{{ __('Language') }}">
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="store-locale-toggle__btn {{ $currentLocale === 'en' ? 'is-active' : '' }}"
                       hreflang="en" lang="en"
                       @if($currentLocale === 'en') aria-current="true" @endif>EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}"
                       class="store-locale-toggle__btn {{ $currentLocale === 'ar' ? 'is-active' : '' }}"
                       hreflang="ar" lang="ar"
                       @if($currentLocale === 'ar') aria-current="true" @endif>AR</a>
                </div>
            </div>

            <nav class="dl-nav__drawer-links" aria-label="{{ __('Main navigation') }}">
                @forelse($headerNavLinks ?? [] as $navLink)
                    @php
                        $navHref = is_object($navLink) && method_exists($navLink, 'resolvedUrl')
                            ? $navLink->resolvedUrl()
                            : ($navLink->resolvedUrl ?? '#');
                        $navActive = is_object($navLink) && method_exists($navLink, 'isActiveRoute')
                            ? $navLink->isActiveRoute()
                            : (bool) ($navLink->isActiveRoute ?? false);
                    @endphp
                    <a href="{{ $navHref }}" class="store-nav-link {{ $navActive ? 'is-active' : '' }}">{{ __($navLink->label) }}</a>
                @empty
                    <a href="{{ route('home') }}" class="store-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}">{{ __('Home') }}</a>
                    <a href="{{ route('products.index') }}" class="store-nav-link {{ request()->routeIs('products.*') ? 'is-active' : '' }}">{{ __('Products') }}</a>
                    <a href="{{ route('offers.index') }}" class="store-nav-link {{ request()->routeIs('offers.*') ? 'is-active' : '' }}">{{ __('Offers') }}</a>
                @endforelse
            </nav>

            @guest
                <div class="dl-nav__drawer-auth">
                    <a href="{{ route('login') }}" class="store-nav-link">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="store-nav-cta">{{ __('Register') }}</a>
                </div>
            @endguest
        </aside>
    </header>

    <main class="px-4 sm:px-6 py-6">
        @if (session('status'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <ul class="mb-4 p-3 rounded bg-amber-50 text-amber-800 text-sm">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>

    @include('store.partials.footer')

    @include('store.partials.floating-info-fab')
    @stack('scripts')
    <script>
    (function () {
        var form = document.querySelector('[data-newsletter-form]');
        if (!form) return;

        var statusEl = document.querySelector('[data-newsletter-status]');
        var errorEl = document.querySelector('[data-newsletter-error]');
        var emailInput = form.querySelector('input[name="email"]');
        var submitBtn = form.querySelector('button[type="submit"]');
        var csrf = document.querySelector('meta[name="csrf-token"]');

        function showMessage(el, text) {
            if (!el) return;
            el.textContent = text || '';
            if (text) {
                el.hidden = false;
                el.classList.add('is-visible');
            } else {
                el.hidden = true;
                el.classList.remove('is-visible');
            }
        }

        form.addEventListener('submit', function (e) {
            e.preventDefault();
            showMessage(errorEl, '');
            showMessage(statusEl, '');

            var email = (emailInput && emailInput.value || '').trim();
            if (!email) {
                showMessage(errorEl, @json(__('Please enter your email address.')));
                return;
            }

            form.classList.add('is-loading');
            if (submitBtn) submitBtn.disabled = true;

            var body = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                },
                body: body,
                credentials: 'same-origin'
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, status: res.status, data: data };
                    }).catch(function () {
                        return { ok: res.ok, status: res.status, data: {} };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data && result.data.ok) {
                        showMessage(statusEl, result.data.message || @json(__('Thanks for subscribing! We will keep you updated.')));
                        if (emailInput) {
                            emailInput.value = '';
                            emailInput.disabled = true;
                        }
                        if (submitBtn) {
                            submitBtn.textContent = @json(__('Subscribed'));
                            submitBtn.disabled = true;
                        }
                        return;
                    }

                    var msg = (result.data && result.data.errors && result.data.errors.email && result.data.errors.email[0])
                        || (result.data && result.data.message)
                        || @json(__('Please enter a valid email address.'));
                    showMessage(errorEl, msg);
                    if (submitBtn) submitBtn.disabled = false;
                })
                .catch(function () {
                    showMessage(errorEl, @json(__('Please enter a valid email address.')));
                    if (submitBtn) submitBtn.disabled = false;
                })
                .finally(function () {
                    form.classList.remove('is-loading');
                });
        });
    })();
    </script>
    <script>
    (function () {
        document.querySelectorAll('[data-qty-stepper]').forEach(function (wrap) {
            var input = wrap.querySelector('[data-qty-input]');
            var minus = wrap.querySelector('[data-qty-minus]');
            var plus = wrap.querySelector('[data-qty-plus]');
            if (!input) return;
            var min = parseInt(input.getAttribute('min'), 10) || 1;
            var max = parseInt(input.getAttribute('max'), 10) || 99;
            function setVal(v) {
                var n = Math.min(max, Math.max(min, v));
                input.value = n;
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
            if (minus) minus.addEventListener('click', function () { setVal(parseInt(input.value, 10) - 1 || min); });
            if (plus) plus.addEventListener('click', function () { setVal(parseInt(input.value, 10) + 1 || min); });
            input.addEventListener('change', function () { setVal(parseInt(input.value, 10) || min); });
        });
    })();
    </script>
    <script>
    (function () {
        var nav = document.querySelector('[data-dl-nav]');
        var bar = document.querySelector('[data-dl-nav-bar]');
        if (nav && bar) {
            var onScroll = function () {
                var scrolled = window.scrollY > 8;
                nav.classList.toggle('is-scrolled', scrolled);
                bar.classList.toggle('is-scrolled', scrolled);
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        }

        if (nav) {
            var toggle = nav.querySelector('[data-nav-toggle]');
            var closeBtn = nav.querySelector('[data-nav-close]');
            var backdrop = nav.querySelector('[data-nav-backdrop]');
            var drawer = nav.querySelector('[data-nav-drawer]');

            function setOpen(open) {
                nav.classList.toggle('is-open', open);
                document.body.style.overflow = open ? 'hidden' : '';
                if (toggle) toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (drawer) drawer.setAttribute('aria-hidden', open ? 'false' : 'true');
            }

            if (toggle) toggle.addEventListener('click', function () {
                setOpen(!nav.classList.contains('is-open'));
            });
            if (closeBtn) closeBtn.addEventListener('click', function () { setOpen(false); });
            if (backdrop) backdrop.addEventListener('click', function () { setOpen(false); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) setOpen(false);
            });
        }

        document.querySelectorAll('[data-store-dropdown]').forEach(function (wrap) {
            var trigger = wrap.querySelector('[data-store-dropdown-trigger]');
            var menu = wrap.querySelector('[data-store-dropdown-menu]');
            if (!trigger || !menu) return;

            var closeTimer = null;

            function setOpen(open) {
                wrap.classList.toggle('is-open', open);
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            function openMenu() {
                clearTimeout(closeTimer);
                setOpen(true);
            }

            function scheduleClose() {
                clearTimeout(closeTimer);
                closeTimer = setTimeout(function () { setOpen(false); }, 200);
            }

            wrap.addEventListener('mouseenter', openMenu);
            wrap.addEventListener('mouseleave', scheduleClose);
            menu.addEventListener('mouseenter', openMenu);
            menu.addEventListener('mouseleave', scheduleClose);

            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                setOpen(!wrap.classList.contains('is-open'));
            });

            document.addEventListener('click', function (e) {
                if (!wrap.contains(e.target)) setOpen(false);
            });

            trigger.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setOpen(false);
            });
        });
    })();
    </script>
    <script>
    (function () {
        var body = document.body;
        var toggleUrl = body.getAttribute('data-wishlist-toggle-url');
        var loginUrl = body.getAttribute('data-login-url') || '/login';
        var ids = new Set();

        try {
            JSON.parse(body.getAttribute('data-wishlist-ids') || '[]').forEach(function (id) {
                ids.add(Number(id));
            });
        } catch (e) {}

        function updateBadge(count) {
            var badge = document.getElementById('store-wishlist-badge');
            if (!badge) return;
            badge.textContent = count > 99 ? '99+' : String(count);
            badge.classList.toggle('is-zero', count === 0);
            var wrap = badge.closest('a');
            if (wrap) {
                wrap.setAttribute('aria-label', 'Wishlist, ' + count + ' items');
            }
        }

        function setButtonState(btn, inWishlist) {
            btn.classList.toggle('is-active', inWishlist);
            btn.setAttribute('aria-pressed', inWishlist ? 'true' : 'false');
            btn.setAttribute('aria-label', inWishlist ? 'Remove from wishlist' : 'Add to wishlist');
            btn.setAttribute('title', inWishlist ? 'Remove from wishlist' : 'Add to wishlist');
            var label = btn.querySelector('[data-wishlist-label]');
            if (label) {
                label.textContent = inWishlist ? 'In wishlist' : 'Add to wishlist';
            }
        }

        function syncProductButtons(productId, inWishlist) {
            document.querySelectorAll('[data-wishlist-btn][data-product-id="' + productId + '"]').forEach(function (btn) {
                setButtonState(btn, inWishlist);
            });
        }

        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-wishlist-btn]');
            if (!btn) return;
            e.preventDefault();
            e.stopPropagation();

            var productId = Number(btn.getAttribute('data-product-id'));
            if (!productId) return;

            if (!toggleUrl) {
                window.location.href = loginUrl + (loginUrl.indexOf('?') === -1 ? '?' : '&') + 'redirect=' + encodeURIComponent(window.location.href);
                return;
            }

            btn.classList.add('is-loading');

            fetch(toggleUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ product_id: productId }),
                credentials: 'same-origin'
            })
                .then(function (res) {
                    if (res.status === 401 || res.status === 419) {
                        window.location.href = loginUrl;
                        return null;
                    }
                    return res.json().then(function (data) {
                        if (!res.ok) throw new Error(data.message || 'Request failed');
                        return data;
                    });
                })
                .then(function (data) {
                    if (!data) return;
                    var inWishlist = !!data.in_wishlist;
                    if (inWishlist) {
                        ids.add(productId);
                    } else {
                        ids.delete(productId);
                    }
                    syncProductButtons(productId, inWishlist);
                    if (typeof data.count === 'number') {
                        updateBadge(data.count);
                    }
                    body.setAttribute('data-wishlist-ids', JSON.stringify(Array.from(ids)));
                    if (!inWishlist) {
                        var card = btn.closest('.store-product-card');
                        if (card && window.location.pathname.indexOf('/account/wishlist') !== -1) {
                            card.style.transition = 'opacity 0.2s ease';
                            card.style.opacity = '0';
                            setTimeout(function () { card.remove(); }, 220);
                        }
                    }
                })
                .catch(function () {
                    /* silent — could add toast later */
                })
                .finally(function () {
                    btn.classList.remove('is-loading');
                });
        });

        document.querySelectorAll('[data-wishlist-btn]').forEach(function (btn) {
            var productId = Number(btn.getAttribute('data-product-id'));
            if (productId && ids.has(productId)) {
                setButtonState(btn, true);
            }
        });
    })();
    </script>
</body>
</html>
