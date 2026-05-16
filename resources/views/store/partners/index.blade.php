@extends('store.layouts.app')

@section('content')
    <header class="store-page-header mb-8">
        <h1 class="store-page-header__title">Global partnerships</h1>
        <p class="store-page-header__subtitle">Organizations and brands we work with worldwide</p>
    </header>

    @if ($partners->isEmpty())
        <p class="text-slate-600">No partners to display yet.</p>
    @else
        <ul class="store-partners-all">
            @foreach ($partners as $partner)
                <li class="store-partners-all__item">
                    @if ($partner->url)
                        <a href="{{ $partner->url }}" class="store-partners-all__link" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="store-partners-all__logo" loading="lazy">
                            <span class="store-partners-all__name">{{ $partner->name }}</span>
                        </a>
                    @else
                        <div class="store-partners-all__link store-partners-all__link--static">
                            <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="store-partners-all__logo" loading="lazy">
                            <span class="store-partners-all__name">{{ $partner->name }}</span>
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
@endsection

@push('styles')
<style>
    .store-partners-all {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem 1.25rem;
    }
    @media (min-width: 640px) {
        .store-partners-all { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1024px) {
        .store-partners-all { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    .store-partners-all__item { min-width: 0; }
    .store-partners-all__link {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        min-height: 7rem;
        padding: 1.25rem 1rem;
        text-decoration: none;
        background: transparent;
        transition: opacity 0.2s ease;
    }
    .store-partners-all__link:hover { opacity: 0.85; }
    .store-partners-all__logo {
        max-width: 8rem;
        max-height: 3rem;
        width: auto;
        height: auto;
        object-fit: contain;
        opacity: 0.85;
    }
    .store-partners-all__name {
        font-size: 0.8125rem;
        font-weight: 600;
        color: #4A4D4E;
        text-align: center;
    }
</style>
@endpush
