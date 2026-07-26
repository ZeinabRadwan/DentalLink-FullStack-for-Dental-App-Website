@extends('store.layouts.app')

@php
    $avatarUrl = $user->avatarUrl();
    $initials = collect(preg_split('/\s+/', trim($user->name ?? '')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('') ?: 'DL';
@endphp

@section('content')
<x-account-shell
    :title="__('Profile')"
    :subtitle="__('Manage your personal details used for orders and clinic communication.')"
    aria-labelledby="dl-profile-heading"
>
    <div class="dl-account__panel-head">
        <h2 id="dl-profile-heading">{{ __('Personal information') }}</h2>
        <p>{{ __('Update your photo, name and phone. Email is used for login and cannot be changed here.') }}</p>
    </div>

    @if (session('status'))
        <div class="dl-account__alert dl-account__alert--success" role="status">
            {{ __(session('status')) }}
        </div>
    @endif

    @if ($errors->any())
        <div class="dl-account__alert dl-account__alert--error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('account.profile.update') }}"
        method="POST"
        class="dl-account__form"
        enctype="multipart/form-data"
        data-avatar-form
    >
        @csrf
        @method('PUT')

        <div class="dl-account__avatar-field">
            <div class="dl-account__avatar-preview" data-avatar-preview>
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" data-avatar-image>
                @else
                    <span data-avatar-fallback>{{ $initials }}</span>
                @endif
            </div>
            <div class="dl-account__avatar-meta">
                <p class="dl-account__avatar-title">{{ __('Profile photo') }}</p>
                <p class="dl-account__hint">{{ __('JPG, PNG or WEBP up to 2 MB') }}</p>
                <div class="dl-account__avatar-actions">
                    <label class="dl-account__avatar-upload" for="profile-avatar">
                        {{ $avatarUrl ? __('Change photo') : __('Upload photo') }}
                    </label>
                    <input
                        id="profile-avatar"
                        type="file"
                        name="avatar"
                        accept="image/jpeg,image/png,image/webp"
                        data-avatar-input
                    >
                    @if ($avatarUrl)
                        <label class="dl-account__avatar-remove">
                            <input type="checkbox" name="remove_avatar" value="1">
                            {{ __('Remove') }}
                        </label>
                    @endif
                </div>
            </div>
        </div>

        <div class="dl-account__field">
            <label for="profile-name">{{ __('Name') }}</label>
            <input
                id="profile-name"
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                autocomplete="name"
                placeholder="{{ __('Your full name') }}"
            >
        </div>

        <div class="dl-account__field">
            <label for="profile-email">{{ __('Email') }}</label>
            <input
                id="profile-email"
                type="email"
                value="{{ $user->email }}"
                disabled
                autocomplete="email"
            >
            <span class="dl-account__hint">{{ __('Used for login and order updates') }}</span>
        </div>

        <div class="dl-account__field">
            <label for="profile-phone">{{ __('Phone') }}</label>
            <input
                id="profile-phone"
                type="tel"
                name="phone"
                value="{{ old('phone', $user->phone) }}"
                autocomplete="tel"
                placeholder="+20 …"
            >
        </div>

        <div class="dl-account__actions">
            <button type="submit" class="dl-account__submit">{{ __('Save changes') }}</button>
            <a href="{{ route('account.orders') }}" class="dl-account__secondary">{{ __('View orders') }}</a>
        </div>
    </form>
</x-account-shell>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.querySelector('[data-avatar-form]');
    if (!form) return;
    var input = form.querySelector('[data-avatar-input]');
    var preview = form.querySelector('[data-avatar-preview]');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        var file = input.files && input.files[0];
        if (!file) return;

        var reader = new FileReader();
        reader.onload = function (e) {
            var img = preview.querySelector('[data-avatar-image]');
            var fallback = preview.querySelector('[data-avatar-fallback]');
            if (!img) {
                img = document.createElement('img');
                img.setAttribute('data-avatar-image', '');
                img.alt = '';
                preview.innerHTML = '';
                preview.appendChild(img);
            }
            if (fallback) fallback.remove();
            img.src = e.target.result;
            var remove = form.querySelector('input[name="remove_avatar"]');
            if (remove) remove.checked = false;
        };
        reader.readAsDataURL(file);
    });
})();
</script>
@endpush
