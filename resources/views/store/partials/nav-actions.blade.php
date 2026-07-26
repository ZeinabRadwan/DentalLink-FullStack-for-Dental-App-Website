@php
    $cartTotal = $cartCount ?? 0;
    $wishlistTotal = $wishlistCount ?? 0;
@endphp
<a href="{{ auth()->check() ? route('account.wishlist') : route('login') }}" class="store-nav-icon-btn" aria-label="Wishlist, {{ $wishlistTotal }} items">
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
    </svg>
    <span id="store-wishlist-badge" class="store-nav-cart-badge store-count-badge {{ $wishlistTotal === 0 ? 'is-zero' : '' }}">{{ $wishlistTotal > 99 ? '99+' : $wishlistTotal }}</span>
</a>
@auth
    @php
        $user = auth()->user();
        $initials = collect(explode(' ', trim($user->name ?? 'U')))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
        $avatarUrl = $user->avatar
            ? (str_starts_with($user->avatar, 'http') ? $user->avatar : asset($user->avatar))
            : null;
    @endphp
    <a href="{{ route('cart.index') }}" class="store-nav-icon-btn" aria-label="Cart, {{ $cartTotal }} items">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <span class="store-nav-cart-badge store-count-badge {{ $cartTotal === 0 ? 'is-zero' : '' }}">{{ $cartTotal > 99 ? '99+' : $cartTotal }}</span>
    </a>
    <div class="store-nav-dropdown-wrap" data-store-dropdown>
        <button type="button" class="store-nav-account" data-store-dropdown-trigger aria-haspopup="true" aria-expanded="false" aria-label="Account menu for {{ $user->name }}">
            <span class="store-nav-avatar">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="">
                @else
                    {{ $initials ?: 'U' }}
                @endif
            </span>
            <span class="store-nav-account-meta hidden sm:block">
                <span class="store-nav-account-name">{{ $user->name }}</span>
            </span>
            <svg class="store-nav-account-chevron hidden sm:block" xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M6 9l6 6 6-6"/>
            </svg>
        </button>
        <div class="store-nav-dropdown-menu" data-store-dropdown-menu role="menu">
            <div class="store-nav-dropdown-panel py-1">
                <div class="store-nav-dropdown-header">
                    <span class="store-nav-avatar">
                        @if ($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="">
                        @else
                            {{ $initials ?: 'U' }}
                        @endif
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="store-nav-account-name text-sm">{{ $user->name }}</p>
                        <p class="store-nav-dropdown-email">{{ $user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('account.profile') }}" class="block px-4 py-2 text-sm" role="menuitem">{{ __('Profile') }}</a>
                <a href="{{ route('account.orders') }}" class="block px-4 py-2 text-sm" role="menuitem">{{ __('Orders') }}</a>
                <a href="{{ route('account.reviews') }}" class="block px-4 py-2 text-sm" role="menuitem">{{ __('Reviews') }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="store-nav-dropdown-logout">
                    @csrf
                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm" role="menuitem">{{ __('Logout') }}</button>
                </form>
            </div>
        </div>
    </div>
@else
    <a href="{{ route('cart.index') }}" class="store-nav-icon-btn" aria-label="Cart, {{ $cartTotal }} items">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <span class="store-nav-cart-badge store-count-badge {{ $cartTotal === 0 ? 'is-zero' : '' }}">{{ $cartTotal > 99 ? '99+' : $cartTotal }}</span>
    </a>
@endauth
