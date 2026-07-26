@props([
    'title',
    'subtitle' => null,
])

@php
    $user = auth()->user();
    $avatarUrl = $user?->avatarUrl();
@endphp

<div class="dl-account">
    <div class="dl-account__hero">
        <div class="dl-account__hero-copy">
            <p class="dl-account__eyebrow">{{ __('My Account') }}</p>
            <h1 class="dl-account__title">{{ $title }}</h1>
            @if ($subtitle)
                <p class="dl-account__subtitle">{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    <div class="dl-account__layout">
        <aside class="dl-account__aside">
            <div class="dl-account__user-chip">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="" class="dl-account__user-chip-photo">
                @endif
                <div class="dl-account__user-chip-copy">
                    <strong>{{ $user->name }}</strong>
                    <span>{{ $user->email }}</span>
                </div>
            </div>
            @include('store.partials.account-nav')
            <a href="{{ route('logout') }}"
               class="dl-account__logout"
               onclick="event.preventDefault(); document.getElementById('dl-account-logout').submit();">
                {{ __('Logout') }}
            </a>
            <form id="dl-account-logout" action="{{ route('logout') }}" method="POST" hidden>
                @csrf
            </form>
        </aside>

        <section class="dl-account__panel" {{ $attributes }}>
            {{ $slot }}
        </section>
    </div>
</div>
