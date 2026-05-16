<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="antialiased min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow">
        <h1 class="text-xl font-bold text-slate-800 mb-4">Sign in</h1>
        @if ($errors->any())
            <ul class="mb-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    <span class="ml-2 text-sm text-slate-600">Remember me</span>
                </label>
            </div>
            <button type="submit" class="w-full bg-slate-800 text-white py-2 px-4 rounded hover:bg-slate-700">Login</button>
        </form>
        <p class="mt-4 text-center text-sm text-slate-600">
            <a href="{{ route('register') }}" class="text-slate-800 underline">Create an account</a>
            &nbsp;·&nbsp;
            <a href="{{ url('/admin') }}" class="text-slate-500">Admin</a>
        </p>
    </div>
</body>
</html>
