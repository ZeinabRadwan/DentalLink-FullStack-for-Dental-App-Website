@php
    $eyebrow = $eyebrow ?? null;
    $subtitle = $subtitle ?? null;
    $viewAllUrl = $viewAllUrl ?? null;
    $viewAllLabel = $viewAllLabel ?? 'View all';
@endphp
<header class="store-home-rail__header">
    <div class="store-home-rail__heading">
        @if ($eyebrow)
            <p class="store-home-rail__eyebrow">{{ $eyebrow }}</p>
        @endif
        <h2 class="store-home-rail__title" @if (!empty($headingId)) id="{{ $headingId }}" @endif>{{ $title }}</h2>
        @if ($subtitle)
            <p class="store-home-rail__subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($viewAllUrl)
        <a href="{{ $viewAllUrl }}" class="store-home-rail__link">{{ $viewAllLabel }}</a>
    @endif
</header>
