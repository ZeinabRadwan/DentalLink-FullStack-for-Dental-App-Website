@extends('store.layouts.app')

@section('content')
<x-account-shell
    :title="__('Reviews')"
    :subtitle="__('Feedback you have shared on products and brands.')"
    aria-labelledby="dl-reviews-heading"
>
    <div class="dl-account__panel-head">
        <h2 id="dl-reviews-heading">{{ __('My reviews') }}</h2>
        <p>{{ __('Reviews you submitted for products.') }}</p>
    </div>

    <ul class="dl-account__list">
        @forelse ($reviews as $r)
            <li class="dl-account__list-item dl-account__list-item--stack">
                <div class="dl-account__list-main">
                    <p class="dl-account__list-title">{{ $r->reviewable->name ?? __('Product') }}</p>
                    <p class="dl-account__list-meta">
                        <span class="dl-account__rating">★ {{ $r->rating }}</span>
                        <span>{{ $r->created_at->format('M j, Y') }}</span>
                    </p>
                </div>
                @if ($r->title)
                    <p class="dl-account__review-title">{{ $r->title }}</p>
                @endif
                @if ($r->body)
                    <p class="dl-account__review-body">{{ $r->body }}</p>
                @endif
                <p class="dl-account__list-meta">
                    {{ __('Status') }}: {{ $r->is_approved ? __('Approved') : __('Pending') }}
                </p>
            </li>
        @empty
            <li class="dl-account__empty">{{ __('No reviews yet.') }}</li>
        @endforelse
    </ul>

    @if ($reviews->hasPages())
        <div class="dl-account__pager">{{ $reviews->links() }}</div>
    @endif
</x-account-shell>
@endsection
