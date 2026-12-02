<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin bookings</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen md:flex">

        <aside class="border-b border-gray-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
            <div class="px-6 py-5">
                <a href="{{ route('bakery.order.create') }}" class="text-lg font-semibold tracking-tight text-gray-900">
                    Custom Bakery Booking
                </a>
                <p class="mt-1 text-xs font-medium uppercase tracking-widest text-gray-400">Admin panel</p>
            </div>

            <nav aria-label="Main navigation" class="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-3 md:py-4">
                <a href="{{ route('dashboard') }}" aria-current="page"
                   class="whitespace-nowrap rounded-lg bg-gray-100 px-3 py-2.5 text-sm font-semibold text-gray-900">
                    Bookings
                </a>
                <a href="{{ route('bakery.order.create') }}"
                   class="whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    Public booking page
                </a>
            </nav>

            <div class="hidden border-t border-gray-200 p-4 md:mt-auto md:block">
                <p class="truncate text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                <p class="mt-1 text-xs text-gray-500">Administrator</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Log out
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-between border-t border-gray-200 px-6 py-3 md:hidden">
                <span class="truncate text-sm font-medium text-gray-700">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="min-w-0 flex-1 md:ml-64">
            <header class="border-b border-gray-200 bg-white">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                    <div>
                        <p class="text-xs uppercase tracking-widest text-gray-400">Administration</p>
                        <h1 class="mt-1 text-2xl font-bold text-gray-900">Bookings</h1>
                    </div>
                    <a href="{{ route('bakery.order.create') }}"
                       class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-gray-700">
                        Open booking page
                    </a>
                </div>
            </header>

        <main class="mx-auto max-w-7xl px-6 py-8">
            @if (session('success'))
                <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4 text-sm text-gray-700" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->has('booking'))
                <div class="mb-5 rounded-lg border border-gray-200 bg-white p-4 text-sm text-gray-700" role="alert">
                    {{ $errors->first('booking') }}
                </div>
            @endif

            <!-- BOOKINGS -->
            <section>

                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <div class="mb-6">
                        <h3 class="mt-2 text-xl font-bold text-gray-900">
                            All bookings
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-200 text-xs uppercase tracking-wider text-gray-400">
                                    <th class="pb-3 font-semibold">Customer</th>
                                    <th class="pb-3 font-semibold">Cake</th>
                                    <th class="pb-3 font-semibold">Contact</th>
                                    <th class="pb-3 font-semibold">Pickup</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 text-right font-semibold">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($bookings as $booking)
                                    <tr class="border-b border-gray-100 text-sm text-gray-600 last:border-none">
                                        <td class="py-4 font-semibold text-gray-800">{{ $booking->customer->customer_name }}</td>
                                        <td class="py-4 font-semibold text-gray-800">
                                            {{ $booking->cakeProduct->cake_flavor }} - {{ $booking->cakeProduct->cake_size }}
                                        </td>
                                        <td class="py-4">{{ $booking->customer->contact_phone }}</td>
                                        <td class="py-4">{{ $booking->pickup_datetime->format('M j, Y g:i A') }}</td>
                                        <td class="py-4">
                                            @php
                                                $statusClass = match($booking->order_status) {
                                                    'confirmed' => 'bg-gray-200 text-gray-800',
                                                    'pending' => 'bg-gray-100 text-gray-600',
                                                    'in_progress' => 'bg-gray-300 text-gray-800',
                                                    'cancelled' => 'bg-gray-100 text-gray-500',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };
                                            @endphp
                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                                {{ ucwords(str_replace('_', ' ', $booking->order_status)) }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right">
                                            @if (in_array($booking->order_status, ['pending', 'confirmed'], true) && $booking->pickup_datetime->isFuture())
                                                <form method="POST" action="{{ route('bookings.cancel', $booking) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-sm font-medium text-gray-600 underline underline-offset-2 hover:text-gray-900">
                                                        Cancel
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-sm text-gray-500">No bookings have been placed yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $bookings->links() }}
                    </div>
                </div>

            </section>

            <!-- UPCOMING PICKUPS -->
            <section class="mt-6">

                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                        Schedule
                    </p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">
                        Upcoming Pickups
                    </h3>

                    <div class="mt-6 space-y-4">
                        @forelse ($upcomingPickups as $pickup)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-200 text-lg">
                                        
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $pickup['customer'] }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $pickup['cake'] }} · {{ $pickup['date'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold text-gray-800">
                                        {{ $pickup['time'] }}
                                    </p>
                                    <span class="text-xs text-gray-500">
                                        {{ $pickup['type'] }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No upcoming pickups are scheduled.</p>
                        @endforelse
                    </div>
                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-10 border-t border-gray-200 py-6 text-center text-sm text-gray-400">
                © {{ date('Y') }}
            </footer>

        </main>
        </div>
    </div>
</body>
</html>
