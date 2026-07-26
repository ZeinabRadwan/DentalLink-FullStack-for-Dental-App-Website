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
        /* Premium professional navbar */
        .store-navbar-shell,
        .dl-nav {
            position: sticky;
            top: 0;
            z-index: 80;
            width: 100%;
            pointer-events: none;
            font-family: var(--store-font);
            overflow: visible;
        }
        .dl-nav__bar {
            pointer-events: auto;
            position: relative;
            z-index: 1;
            width: 100%;
            overflow: visible;
            background: rgba(255, 255, 255, 0.72);
            border-bottom: 1px solid transparent;
            backdrop-filter: blur(18px) saturate(1.5);
            -webkit-backdrop-filter: blur(18px) saturate(1.5);
            transition:
                background 0.35s var(--store-ease),
                border-color 0.35s var(--store-ease),
                box-shadow 0.35s var(--store-ease);
        }
        .dl-nav.is-scrolled .dl-nav__bar,
        .store-navbar.is-scrolled,
        .dl-nav__bar.is-scrolled {
            background: rgba(255, 255, 255, 0.94);
            border-bottom-color: rgba(236, 236, 236, 0.95);
            box-shadow: 0 10px 40px rgba(30, 30, 30, 0.06);
        }
        .dl-nav__inner {
            position: relative;
            z-index: 2;
            width: min(1180px, calc(100% - 1.25rem));
            margin: 0 auto;
            min-height: 4.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding-block: 0.55rem;
            padding-inline-start: 6.75rem;
            overflow: visible;
        }
        @media (min-width: 768px) {
            .dl-nav__inner {
                width: min(1180px, calc(100% - 2rem));
                min-height: 5.25rem;
                padding-inline-start: 8.25rem;
            }
        }
        @media (min-width: 1024px) {
            .dl-nav__inner {
                min-height: 5.5rem;
                padding-inline-start: 9.5rem;
            }
        }
        .dl-nav__brand {
            position: absolute;
            inset-inline-start: 0;
            top: 50%;
            transform: translateY(-50%);
            z-index: 6;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            line-height: 0;
            flex-shrink: 0;
            pointer-events: auto;
            filter: drop-shadow(0 10px 22px rgba(30, 30, 30, 0.14));
        }
        .dl-nav__brand img {
            display: block;
            height: 5.75rem;
            width: auto;
            max-width: none;
            object-fit: contain;
        }
        @media (min-width: 768px) {
            .dl-nav__brand img {
                height: 6.75rem;
            }
        }
        @media (min-width: 1024px) {
            .dl-nav__brand img {
                height: 7.5rem;
            }
        }
        .dl-nav__menu-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            margin-inline-end: auto;
            border: 1px solid rgba(30, 30, 30, 0.08);
            border-radius: 0.85rem;
            background: rgba(247, 248, 250, 0.95);
            color: #1E1E1E;
            cursor: pointer;
            flex-shrink: 0;
            position: relative;
            z-index: 3;
            box-shadow: 0 4px 14px rgba(30, 30, 30, 0.06);
            transition: background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }
        .dl-nav__menu-btn:hover,
        .dl-nav__menu-btn[aria-expanded="true"] {
            color: #C8102E;
            border-color: rgba(200, 16, 46, 0.2);
            background: rgba(200, 16, 46, 0.06);
        }
        @media (min-width: 1024px) {
            .dl-nav__menu-btn { display: none; }
        }
        .dl-nav__links--desktop {
            display: none;
            align-items: center;
            justify-content: center;
            flex: 1;
            min-width: 0;
        }
        @media (min-width: 1024px) {
            .dl-nav__links--desktop { display: flex; }
        }
        .dl-nav__track {
            display: inline-flex;
            align-items: center;
            gap: 0.15rem;
            padding: 0.2rem;
            border-radius: 9999px;
            background: rgba(247, 248, 250, 0.85);
            border: 1px solid rgba(236, 236, 236, 0.95);
        }
        .store-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 0.95rem;
            color: #4B5563;
            font-size: 0.8125rem;
            font-weight: 500;
            letter-spacing: 0.01em;
            text-decoration: none;
            border-radius: 9999px;
            border: none;
            background: transparent;
            white-space: nowrap;
            transition: color 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }
        .store-nav-link:hover,
        .store-nav-link:focus-visible {
            color: #C8102E;
            background: rgba(255, 255, 255, 0.95);
            text-decoration: none;
        }
        .store-nav-link.is-active {
            color: #fff;
            font-weight: 600;
            background: #C8102E;
            box-shadow: 0 8px 20px rgba(200, 16, 46, 0.28);
        }
        .store-nav-link.is-active:hover,
        .store-nav-link.is-active:focus-visible {
            color: #fff;
            background: #9E0C24;
        }
        .dl-nav__right {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.45rem;
            flex-shrink: 0;
        }
        @media (min-width: 768px) {
            .dl-nav__right { gap: 0.65rem; }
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
            width: 11.5rem;
            height: 2.45rem;
            padding: 0 0.85rem 0 0.75rem;
            border-radius: 9999px;
            background: #F7F8FA;
            border: 1px solid #ECECEC;
            transition: width 0.3s var(--store-ease), border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }
        @media (min-width: 1100px) {
            .store-nav-search { width: 13.5rem; }
        }
        .store-nav-search:focus-within {
            width: 16rem;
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
            padding: 0.18rem;
            border-radius: 9999px;
            background: #F7F8FA;
            border: 1px solid #ECECEC;
            flex-shrink: 0;
        }
        .store-locale-toggle__btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2rem;
            height: 1.75rem;
            padding: 0 0.5rem;
            border-radius: 9999px;
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #6B7280;
            text-decoration: none;
            transition: background 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
        }
        .store-locale-toggle__btn:hover { color: #1E1E1E; }
        .store-locale-toggle__btn.is-active {
            background: #C8102E;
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
        .store-nav-auth-links { display: none; }
        @media (min-width: 640px) {
            .store-nav-auth-links { display: inline-flex; gap: 0.35rem; }
        }
        .store-nav-cta {
            display: inline-flex;
            align-items: center;
            background: #C8102E;
            color: #fff;
            font-size: 0.8125rem;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            text-decoration: none;
            box-shadow: 0 8px 18px rgba(200, 16, 46, 0.25);
            transition: transform 0.2s ease, background 0.2s ease, box-shadow 0.2s ease;
        }
        .store-nav-cta:hover {
            color: #fff;
            background: #9E0C24;
            transform: translateY(-1px);
            text-decoration: none;
        }
        .store-nav-icon-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.45rem;
            height: 2.45rem;
            color: #1E1E1E;
            border-radius: 0.85rem;
            background: transparent;
            border: 1px solid transparent;
            text-decoration: none;
            transition: color 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .store-nav-icon-btn:hover,
        .store-nav-icon-btn:focus-visible {
            color: #C8102E;
            background: rgba(200, 16, 46, 0.06);
            border-color: rgba(200, 16, 46, 0.12);
            text-decoration: none;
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
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid #ECECEC;
            border-radius: 1rem;
            box-shadow: 0 18px 48px rgba(30, 30, 30, 0.12);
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
            height: 2.45rem;
            padding: 0 0.55rem 0 0.2rem;
            border: 1px solid transparent;
            border-radius: 9999px;
            background: transparent;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }
        .store-nav-dropdown-wrap.is-open .store-nav-account,
        .store-nav-account:hover,
        .store-nav-account:focus-visible {
            background: rgba(200, 16, 46, 0.06);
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
            border-radius: 9999px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #E11D3F 0%, #C8102E 100%);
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
            background: rgba(20, 20, 20, 0.42);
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
            width: min(20.5rem, 88vw);
            height: 100vh;
            height: 100dvh;
            padding: 1.1rem 1rem 1.5rem;
            background: #FFFFFF;
            border-inline-end: 1px solid #ECECEC;
            box-shadow: 24px 0 64px rgba(30, 30, 30, 0.12);
            transform: translateX(-105%);
            transition: transform 0.32s var(--store-ease);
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
            margin-bottom: 1.25rem;
        }
        .dl-nav__drawer-title {
            margin: 0;
            font-family: var(--store-display);
            font-size: 1rem;
            font-weight: 600;
            color: #1E1E1E;
        }
        .dl-nav__drawer-close {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.35rem;
            height: 2.35rem;
            border: 1px solid #ECECEC;
            border-radius: 0.8rem;
            background: #F7F8FA;
            color: #1E1E1E;
            cursor: pointer;
        }
        .dl-nav__drawer-links {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            margin: 0 0 1.25rem;
        }
        .dl-nav__drawer-links .store-nav-link {
            justify-content: flex-start;
            width: 100%;
            padding: 0.85rem 1rem;
            border-radius: 0.9rem;
            font-size: 0.9375rem;
        }
        .dl-nav__drawer-search {
            margin-bottom: 1.25rem;
        }
        .dl-nav__drawer-search .store-nav-search {
            width: 100%;
        }
        .dl-nav__drawer-search .store-nav-search:focus-within {
            width: 100%;
        }
        .dl-nav__drawer-auth {
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }
        .dl-nav__drawer-auth .store-nav-link,
        .dl-nav__drawer-auth .store-nav-cta {
            justify-content: center;
            width: 100%;
            text-align: center;
        }
        @media (min-width: 1024px) {
            .dl-nav__drawer,
            .dl-nav__backdrop { display: none !important; }
        }

        /* Footer — aligned with navbar glass system */
        .store-footer-shell {
            width: 100%;
            max-width: 100%;
            margin: 2rem 0 0;
            padding: 0;
        }
        .store-footer-panel {
            position: relative;
            overflow: hidden;
            border-radius: 0;
            background: #F7F8FA;
            border-top: 1px solid #ECECEC;
            box-shadow: none;
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }
        .store-footer-panel__shine {
            position: absolute;
            inset: 0 0 auto 0;
            width: 100%;
            height: 38%;
            border-radius: 0;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.5), transparent);
            pointer-events: none;
            z-index: 0;
        }
        .store-footer-inner {
            position: relative;
            z-index: 1;
            width: 100%;
            margin: 0 auto;
            padding: 2rem 1.25rem 1.5rem;
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
        }
        @media (min-width: 640px) {
            .store-footer-inner {
                padding: 2.25rem 1.5rem 1.75rem;
            }
        }
        @media (min-width: 1024px) {
            .store-footer-inner {
                grid-template-columns: minmax(180px, 220px) 1fr;
                gap: 2rem 2.5rem;
                align-items: start;
                padding: 2.5rem 2rem 1.75rem;
            }
        }
        .store-footer-brand {
            text-align: center;
        }
        @media (min-width: 1024px) {
            .store-footer-brand {
                text-align: left;
            }
        }
        .store-footer-logo-link {
            display: inline-block;
            margin-bottom: 0.75rem;
        }
        .store-footer-logo {
            height: 3.5rem;
            width: auto;
            filter: drop-shadow(0 4px 12px rgba(153, 0, 17, 0.1));
        }
        @media (min-width: 640px) {
            .store-footer-logo {
                height: 4rem;
            }
        }
        .store-footer-tagline {
            font-size: 0.8125rem;
            font-weight: 500;
            line-height: 1.5;
            color: #6b7280;
            max-width: 14rem;
            margin: 0 auto;
        }
        .store-footer-quote {
            margin: 0.35rem auto 0;
            max-width: 16rem;
            font-family: var(--store-display);
            font-size: 1.05rem;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: #1E1E1E;
            line-height: 1.35;
        }
        @media (min-width: 1024px) {
            .store-footer-tagline {
                margin: 0;
            }
            .store-footer-quote {
                margin-left: 0;
                margin-right: 0;
            }
        }
        .store-footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
        }
        @media (min-width: 640px) {
            .store-footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .store-footer-grid {
                grid-template-columns: repeat(5, 1fr);
                gap: 1.25rem;
            }
        }
        .store-footer-heading {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #4A4D4E;
            margin: 0 0 0.75rem;
        }
        .store-footer-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .store-footer-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.8125rem;
            line-height: 1.5;
            color: #4A4D4E;
            margin-bottom: 0.4375rem;
        }
        .store-footer-list li:last-child {
            margin-bottom: 0;
        }
        .store-footer-icon {
            flex-shrink: 0;
            margin-top: 0.15rem;
            color: #6b7280;
        }
        .store-footer-list a {
            color: #4A4D4E;
            text-decoration: none;
            border-radius: 9999px;
            transition: color 0.25s var(--store-ease), background 0.25s var(--store-ease);
        }
        .store-footer-list a:hover {
            color: var(--store-brand);
        }
        .store-footer-links a {
            display: inline-flex;
            padding: 0.2rem 0.5rem;
            margin: -0.2rem -0.5rem;
        }
        .store-footer-links a:hover {
            background: rgba(153, 0, 17, 0.08);
        }
        .store-footer-highlight {
            color: var(--store-brand) !important;
            font-weight: 600;
        }
        .store-footer-highlight:hover {
            color: var(--store-brand-dark) !important;
        }
        .store-footer-network-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 0.75rem;
            max-width: 18rem;
        }
        .store-footer-network-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
            text-decoration: none;
            padding: 0.25rem;
            border-radius: 9999px;
            background: transparent;
            transition: transform 0.25s var(--store-ease);
        }
        .store-footer-network-item:hover {
            transform: translateY(-1px);
        }
        .store-footer-network-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            color: #1A1A1A;
            background: transparent;
            border: none;
            border-radius: 9999px;
            transition:
                color 0.25s var(--store-ease),
                background 0.25s var(--store-ease);
        }
        .store-footer-network-item:hover .store-footer-network-icon {
            color: var(--store-brand);
            background: rgba(153, 0, 17, 0.08);
        }
        .store-footer-network-label {
            font-size: 0.625rem;
            font-weight: 500;
            letter-spacing: 0.02em;
            color: #6b7280;
            text-align: center;
            line-height: 1.2;
            max-width: 4.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .store-footer-network-item:hover .store-footer-network-label {
            color: var(--store-brand);
        }
        .store-footer-newsletter-form {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            padding: 0.125rem;
            border-radius: 9999px;
            background: transparent;
            transition: box-shadow 0.25s var(--store-ease), background 0.25s var(--store-ease);
        }
        @media (min-width: 480px) {
            .store-footer-newsletter-form {
                flex-direction: row;
                align-items: stretch;
            }
        }
        .store-footer-newsletter-form:focus-within {
            box-shadow: 0 0 0 3px var(--store-hover-ring);
            background: rgba(153, 0, 17, 0.04);
        }
        .store-footer-input {
            flex: 1;
            min-width: 0;
            height: 2.5rem;
            padding: 0 0.875rem;
            font-size: 0.8125rem;
            font-weight: 500;
            font-family: inherit;
            color: #1A1A1A;
            background: transparent;
            border: none;
            border-radius: 9999px;
            outline: none;
        }
        .store-footer-input::placeholder {
            color: #9ca3af;
        }
        .store-footer-subscribe {
            flex-shrink: 0;
            height: 2.5rem;
            padding: 0 1.125rem;
            font-size: 0.8125rem;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            background: linear-gradient(180deg, #b80015 0%, #990011 45%, #7a000e 100%);
            border: none;
            border-radius: 9999px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(153, 0, 17, 0.28);
            transition: filter 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }
        .store-footer-subscribe:hover {
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(153, 0, 17, 0.35);
        }
        .store-footer-bottom {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.625rem;
            padding: 0.875rem 1.25rem 1.125rem;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            background: transparent;
        }
        @media (min-width: 768px) {
            .store-footer-bottom {
                flex-direction: row;
                justify-content: space-between;
            }
        }
        .store-footer-copyright,
        .store-footer-legal {
            font-size: 0.75rem;
            font-weight: 500;
            color: #6b7280;
            margin: 0;
        }
        .store-footer-legal a {
            color: #4A4D4E;
            text-decoration: none;
            padding: 0.2rem 0.4rem;
            border-radius: 9999px;
            transition: color 0.25s var(--store-ease), background 0.25s var(--store-ease);
        }
        .store-footer-legal a:hover {
            color: var(--store-brand);
            background: rgba(153, 0, 17, 0.08);
        }
        .store-footer-divider {
            margin: 0 0.25rem;
            color: #d1d5db;
        }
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
        .store-cart-layout { display: grid; grid-template-columns: 1fr; gap: 1.5rem; align-items: start; }
        @media (min-width: 900px) {
            .store-cart-layout { grid-template-columns: 1fr minmax(280px, 320px); }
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
            .store-checkout-layout { grid-template-columns: 1fr minmax(300px, 360px); }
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
                <a href="{{ route('home') }}" class="dl-nav__brand">
                    <img src="{{ ($headerSettings ?? null)?->logoUrl() ?? asset('images/logo.png') }}" alt="{{ config('app.name') }}">
                </a>

                <button type="button" class="dl-nav__menu-btn" data-nav-toggle aria-expanded="false" aria-controls="dl-nav-drawer" aria-label="{{ __('Menu') }}">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/>
                    </svg>
                </button>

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

                <div class="dl-nav__right">
                    @if(($headerSettings?->show_search ?? true))
                        <div class="dl-nav__search-wrap">
                            @include('store.partials.nav-search')
                        </div>
                    @endif

                    @php $currentLocale = app()->getLocale(); @endphp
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
                <p class="dl-nav__drawer-title">{{ config('app.name') }}</p>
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

    <main class="mx-auto px-4 sm:px-6 py-6">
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
