@php
    $accountNav = [
        ['label' => __('Profile'), 'route' => 'account.profile', 'match' => 'account.profile'],
        ['label' => __('Orders'), 'route' => 'account.orders', 'match' => 'account.orders*'],
        ['label' => __('Wishlist'), 'route' => 'account.wishlist', 'match' => 'account.wishlist'],
        ['label' => __('Reviews'), 'route' => 'account.reviews', 'match' => 'account.reviews'],
    ];
@endphp

<nav class="dl-account__nav" aria-label="{{ __('Account') }}">
    @foreach ($accountNav as $item)
        <a
            href="{{ route($item['route']) }}"
            class="dl-account__nav-link{{ request()->routeIs($item['match']) ? ' is-active' : '' }}"
            @if (request()->routeIs($item['match'])) aria-current="page" @endif
        >
            <span>{{ $item['label'] }}</span>
            <span aria-hidden="true">→</span>
        </a>
    @endforeach
</nav>
