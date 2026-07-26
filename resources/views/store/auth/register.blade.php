@extends('layouts.auth')

@section('title', __('Register'))

@section('content')
    <h1 class="auth-heading">{{ __('Create an account') }}</h1>
    <p class="auth-sub">{{ __('Join Dental Link to order premium supplies and manage your clinic purchases.') }}</p>

    @if ($errors->any())
        <ul class="auth-errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="auth-field">
            <label for="name" class="auth-label">{{ __('Name') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="8" r="3.5"/><path d="M5.5 19a6.5 6.5 0 0 1 13 0"/>
                </svg>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="auth-input" placeholder="{{ __('Full name') }}">
            </div>
        </div>

        <div class="auth-field">
            <label for="email" class="auth-label">{{ __('Email Address') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/>
                </svg>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" class="auth-input" placeholder="name@clinic.com">
            </div>
        </div>

        <div class="auth-field">
            <label for="phone" class="auth-label">{{ __('Phone (optional)') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M7 3h4l1.5 4-2.5 1.5a12 12 0 0 0 5.5 5.5L17.5 11.5 21.5 13v4a2 2 0 0 1-2.2 2A17 17 0 0 1 5 7.2 2 2 0 0 1 7 3z"/>
                </svg>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" autocomplete="tel" class="auth-input" placeholder="{{ __('Phone number') }}">
            </div>
        </div>

        <div class="auth-field">
            <label for="password" class="auth-label">{{ __('Password') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                </svg>
                <input type="password" name="password" id="password" required autocomplete="new-password" class="auth-input" placeholder="••••••••">
            </div>
        </div>

        <div class="auth-field">
            <label for="password_confirmation" class="auth-label">{{ __('Confirm password') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                </svg>
                <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" class="auth-input" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="auth-submit" style="margin-top: 0.35rem;">{{ __('Register') }}</button>
    </form>

    <p class="auth-switch">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}">{{ __('Sign in') }}</a>
    </p>
@endsection
