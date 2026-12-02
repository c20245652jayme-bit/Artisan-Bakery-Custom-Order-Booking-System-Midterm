<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Custom Bakery Booking</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
    @livewireStyles
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('bakery.order.create') }}" class="font-bold text-gray-900">
                Custom Bakery Booking
            </a>
            <a href="{{ route('bakery.order.create') }}" class="text-sm text-gray-600 hover:text-gray-900">
                Back to booking page
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-md px-6 py-12">
        <section class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700" role="status">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </section>
    </main>

    @livewireScripts
    @fluxScripts
</body>
</html>
