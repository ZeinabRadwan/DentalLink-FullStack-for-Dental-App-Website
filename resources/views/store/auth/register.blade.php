<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register | {{ config('app.name') }}</title>
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="antialiased min-h-screen flex items-center justify-center bg-slate-100">
    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow">
        <h1 class="text-xl font-bold text-slate-800 mb-4">Create an account</h1>
        @if ($errors->any())
            <ul class="mb-4 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Name</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Phone (optional)</label>
                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full rounded border border-slate-300 px-3 py-2">
            </div>
            <button type="submit" class="w-full bg-slate-800 text-white py-2 px-4 rounded hover:bg-slate-700">Register</button>
        </form>
        <p class="mt-4 text-center text-sm text-slate-600">
            Already have an account? <a href="{{ route('login') }}" class="text-slate-800 underline">Sign in</a>
        </p>
    </div>
</body>
</html>
