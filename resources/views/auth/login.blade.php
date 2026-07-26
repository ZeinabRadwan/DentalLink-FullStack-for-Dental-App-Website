@extends('layouts.auth')

@section('title', __('Login'))

@section('content')
    <h1 class="auth-heading">{{ __('Welcome Back') }}</h1>
    <p class="auth-sub">{{ __('Sign in to manage your dental inventory, orders and suppliers.') }}</p>

    @if ($errors->any())
        <ul class="auth-errors">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="auth-field">
            <label for="email" class="auth-label">{{ __('Email Address') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6"/>
                </svg>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="auth-input" placeholder="name@clinic.com">
            </div>
        </div>

        <div class="auth-field">
            <label for="password" class="auth-label">{{ __('Password') }}</label>
            <div class="auth-input-wrap">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>
                </svg>
                <input type="password" name="password" id="password" required autocomplete="current-password" class="auth-input" placeholder="••••••••">
            </div>
        </div>

        <div class="auth-row">
            <a href="{{ route('home') }}" class="auth-link">{{ __('Forgot Password?') }}</a>
        </div>

        <button type="submit" class="auth-submit">{{ __('Login') }}</button>
    </form>

    <p class="auth-switch">
        {{ __('New to Dental Link?') }}
        <a href="{{ route('register') }}">{{ __('Create an account') }}</a>
    </p>
@endsection
