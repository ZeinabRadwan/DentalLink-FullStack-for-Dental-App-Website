<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-dental-theme="balanced">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} | {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <style>
        /* DentalLink Glassy Design System */
        :root {
            --ruby: #C20E1A;
            --garnet: #7A0610;
            --silver: #BDBFC1;
            --steel: #4A4D4E;
            --crystal: #F8F9FA;
            --ice: #E3EBF3;
            --glass-bg: rgba(248, 249, 250, 0.75);
            --glass-border: rgba(227, 235, 243, 0.8);
            --glass-shadow: 0 8px 32px rgba(74, 77, 78, 0.08);
            --accent: #C20E1A;
            --accent-hover: #7A0610;
            --sidebar-bg: rgba(248, 249, 250, 0.85);
            --sidebar-border: rgba(227, 235, 243, 0.9);
        }
        [data-dental-theme="ruby"] {
            --glass-bg: rgba(255, 250, 250, 0.8);
            --glass-border: rgba(194, 14, 26, 0.12);
            --glass-shadow: 0 8px 32px rgba(194, 14, 26, 0.1);
            --accent: #C20E1A;
            --accent-hover: #7A0610;
            --sidebar-bg: rgba(255, 248, 248, 0.9);
            --sidebar-border: rgba(194, 14, 26, 0.15);
        }
        [data-dental-theme="ice"] {
            --glass-bg: rgba(227, 235, 243, 0.6);
            --glass-border: rgba(189, 191, 193, 0.5);
            --glass-shadow: 0 8px 32px rgba(74, 77, 78, 0.06);
            --accent: #4A4D4E;
            --accent-hover: #2d2f30;
            --sidebar-bg: rgba(243, 246, 250, 0.9);
            --sidebar-border: rgba(227, 235, 243, 0.95);
        }
        [data-dental-theme="balanced"] {
            --glass-bg: rgba(248, 249, 250, 0.78);
            --glass-border: rgba(227, 235, 243, 0.85);
            --glass-shadow: 0 8px 32px rgba(74, 77, 78, 0.08);
            --accent: #C20E1A;
            --accent-hover: #7A0610;
            --sidebar-bg: rgba(252, 251, 251, 0.88);
            --sidebar-border: rgba(227, 235, 243, 0.9);
        }

        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; background: var(--crystal); color: var(--steel); }
        .admin-wrap { min-height: 100vh; display: flex; }

        /* Sidebar glass */
        .admin-sidebar {
            width: 16rem;
            min-height: 100vh;
            background: var(--sidebar-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-right: 1px solid var(--sidebar-border);
            display: flex;
            flex-direction: column;
            padding: 1rem 0.75rem;
        }
        .admin-sidebar .logo-wrap {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            margin-bottom: 1rem;
        }
        .admin-sidebar .logo-wrap img { height: 2rem; width: auto; }
        .admin-sidebar .logo-wrap span { font-weight: 700; color: var(--steel); font-size: 1.05rem; }
        .admin-sidebar nav a {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.5rem 0.75rem;
            margin: 0.125rem 0.25rem;
            border-radius: 12px;
            color: var(--steel);
            text-decoration: none;
            font-size: 0.9rem;
            transition: background 0.2s, color 0.2s;
        }
        .admin-sidebar nav a:hover { background: var(--ice); color: var(--accent); }
        .admin-sidebar nav a.active {
            background: rgba(194, 14, 26, 0.1);
            color: var(--accent);
            font-weight: 600;
        }
        [data-dental-theme="ice"] .admin-sidebar nav a.active { background: var(--ice); color: var(--accent); }
        .admin-sidebar .nav-icon { width: 1.25rem; height: 1.25rem; text-align: center; font-size: 1rem; opacity: 0.9; }
        .admin-sidebar .nav-section { margin-top: 0.75rem; padding-top: 0.75rem; border-top: 1px solid var(--glass-border); }
        .admin-sidebar .nav-section-title { padding: 0.25rem 0.75rem; font-size: 0.7rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--silver); }
        .admin-sidebar .logout-wrap { margin-top: auto; padding-top: 1rem; border-top: 1px solid var(--glass-border); }
        .admin-sidebar .logout-wrap button {
            width: 100%;
            text-align: left;
            padding: 0.5rem 0.75rem;
            border-radius: 12px;
            color: var(--silver);
            font-size: 0.9rem;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .admin-sidebar .logout-wrap button:hover { background: var(--ice); color: var(--steel); }

        /* Top navbar */
        .admin-navbar {
            height: 3.5rem;
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .admin-navbar .page-title { font-weight: 600; color: var(--steel); font-size: 1.1rem; }
        .admin-navbar .user-meta { font-size: 0.85rem; color: var(--silver); }

        /* Main content */
        .admin-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .admin-content { flex: 1; padding: 1.5rem; }

        /* Glass card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--glass-border);
            border-radius: 20px;
            box-shadow: var(--glass-shadow);
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(194, 14, 26, 0.35); }
        [data-dental-theme="ice"] .btn-primary { background: linear-gradient(135deg, #4A4D4E 0%, #2d2f30 100%); }
        [data-dental-theme="ice"] .btn-primary:hover { box-shadow: 0 6px 20px rgba(74, 77, 78, 0.3); }
    </style>
</head>
<body class="antialiased">
    <div class="admin-wrap">
        <aside class="admin-sidebar">
            <div class="logo-wrap">
                <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}">
                <span>{{ config('app.name') }}</span>
            </div>
            <nav class="flex-1">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">&#x1F4CA;</span> Dashboard
                </a>
                <div class="nav-section">
                    <p class="nav-section-title">Catalog</p>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4C1;</span> Categories</a>
                    <a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F3AF;</span> Brands</a>
                    <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') && !request()->routeIs('admin.products.import.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4E6;</span> Products</a>
                    <a href="{{ route('admin.products.import.index') }}" class="{{ request()->routeIs('admin.products.import.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4E4;</span> Import</a>
                </div>
                <div class="nav-section">
                    <p class="nav-section-title">Sales</p>
                    <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4D1;</span> Orders</a>
                    <a href="{{ route('admin.finance.index') }}" class="{{ request()->routeIs('admin.finance.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4B0;</span> Finance</a>
                    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4C8;</span> Reports</a>
                    <a href="{{ route('admin.shipments.index') }}" class="{{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F69A;</span> Shipping</a>
                </div>
                <div class="nav-section">
                    <p class="nav-section-title">Marketing</p>
                    <a href="{{ route('admin.coupons.index') }}" class="{{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F9E7;</span> Coupons</a>
                    <a href="{{ route('admin.offers.index') }}" class="{{ request()->routeIs('admin.offers.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4E2;</span> Offers</a>
                </div>
                <div class="nav-section">
                    <p class="nav-section-title">Community</p>
                    <a href="{{ route('admin.wishlist.index') }}" class="{{ request()->routeIs('admin.wishlist.*') ? 'active' : '' }}"><span class="nav-icon">&#x2764;</span> Wishlist</a>
                    <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><span class="nav-icon">&#x2B50;</span> Reviews</a>
                </div>
                <div class="nav-section">
                    <p class="nav-section-title">Store front</p>
                    <a href="{{ route('admin.header.edit') }}" class="{{ request()->routeIs('admin.header.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4D1;</span> Header</a>
                    <a href="{{ route('admin.banners.index') }}" class="{{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F5BC;</span> Banners</a>
                    <a href="{{ route('admin.home-hero.edit') }}" class="{{ request()->routeIs('admin.home-hero.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F3E0;</span> Home hero</a>
                    <a href="{{ route('admin.partners.index') }}" class="{{ request()->routeIs('admin.partners.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F91D;</span> Partners</a>
                    <a href="{{ route('admin.home-why.edit') }}" class="{{ request()->routeIs('admin.home-why.*') ? 'active' : '' }}"><span class="nav-icon">&#x2B50;</span> Why Dental Link</a>
                    <a href="{{ route('admin.home-video.edit') }}" class="{{ request()->routeIs('admin.home-video.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F3AC;</span> Home video</a>
                    <a href="{{ route('admin.home-events.index') }}" class="{{ request()->routeIs('admin.home-events.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4C5;</span> Events</a>
                    <a href="{{ route('admin.home-testimonials.index') }}" class="{{ request()->routeIs('admin.home-testimonials.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4AC;</span> Home reviews</a>
                    <a href="{{ route('admin.branches.index') }}" class="{{ request()->routeIs('admin.branches.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F3E2;</span> Branches</a>
                    <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4DE;</span> Contacts</a>
                    <a href="{{ route('admin.footer.edit') }}" class="{{ request()->routeIs('admin.footer.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4CB;</span> Footer</a>
                </div>
                <div class="nav-section">
                    <p class="nav-section-title">Engagement</p>
                    <a href="{{ route('admin.notifications.index') }}" class="{{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F514;</span> Notifications</a>
                    <a href="{{ route('admin.support.index') }}" class="{{ request()->routeIs('admin.support.*') ? 'active' : '' }}"><span class="nav-icon">&#x1F4AC;</span> Support</a>
                </div>
            </nav>
            <div class="logout-wrap">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">&#x1F6AA; Logout</button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-navbar">
                <h1 class="page-title">{{ $title ?? 'Dashboard' }}</h1>
                <div class="user-meta">
                    @auth
                        <span>{{ auth()->user()->name }}</span>
                        <span class="ml-2 text-xs">({{ auth()->user()->getRoleNames()->implode(', ') ?: 'Admin' }})</span>
                    @endauth
                </div>
            </header>

            <main class="admin-content">
                @if (session('status'))
                    <div class="mb-4 p-3 rounded-2xl bg-green-100/80 text-green-800 border border-green-200/60 backdrop-blur">{{ session('status') }}</div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-3 rounded-2xl bg-red-100/80 text-red-800 border border-red-200/60 backdrop-blur">{{ session('error') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
