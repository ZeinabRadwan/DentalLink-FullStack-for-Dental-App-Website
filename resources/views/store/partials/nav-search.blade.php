@php
    $searchId = $searchId ?? 'store-nav-search-input';
@endphp
<form action="{{ route('products.index') }}" method="GET" class="store-nav-search" role="search">
    <label for="{{ $searchId }}" class="sr-only">{{ __('Search') }}</label>
    <span class="store-nav-search__icon" aria-hidden="true">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <path d="m21 21-4.35-4.35"/>
        </svg>
    </span>
    <input
        id="{{ $searchId }}"
        type="search"
        name="search"
        value="{{ request('search') }}"
        class="store-nav-search__input"
        placeholder="{{ __('Search') }}…"
        autocomplete="off"
    >
</form>
