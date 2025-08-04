<!doctype html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'AppFlame Test')</title>
    <meta name="description" content="Compare and shop top products">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen font-sans text-gray-800">
<header class="border-b bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center h-20">
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <div class="text-2xl font-bold text-pink-600">🔥</div>
            <div class="text-xl font-semibold">AppFlame Test</div>
        </a>
        <div class="ml-auto">
        </div>
    </div>
</header>

<main class="pt-2">
    @yield('content')
</main>

<footer class="mt-16 py-8 bg-white border-t">
    <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
        © {{ date('Y') }} AppFlame Test. All rights reserved.
    </div>
</footer>
</body>
</html>
