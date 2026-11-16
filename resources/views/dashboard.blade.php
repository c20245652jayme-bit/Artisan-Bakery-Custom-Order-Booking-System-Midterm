<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bakery Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">
    <div class="min-h-screen">

        <!-- HEADER -->
        <header class="bg-white border-b border-gray-200">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                <div>
                    <p class="text-xs uppercase tracking-widest text-gray-400">
                        Bakery Operations
                    </p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900">
                        Arabelle's Dashboard
                    </h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('bakery.order.create') }}"
                       class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700 transition">
                        + New Order
                    </a>

                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-gray-200 text-gray-700 font-bold">
                        A
                    </div>
                </div>
            </div>
        </header>

        <!-- MAIN CONTENT -->
        <main class="mx-auto max-w-7xl px-6 py-8">

            <!-- OVERVIEW -->
            <section class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-gray-400">
                        Overview
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-gray-900">
                        Good afternoon, Arabelle
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Here's what's happening in your bakery today.
                    </p>
                </div>

                <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3">
                    <div class="rounded-lg bg-gray-100 p-2">📅</div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-gray-400">
                            This week
                        </p>
                        <p class="text-sm font-bold text-gray-800">
                            24 cakes booked
                        </p>
                    </div>
                </div>
            </section>

            <!-- STATISTICS -->
            <section class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <div class="mb-4 flex items-start justify-between">
                            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-xl">
                                {{ $stat['icon'] }}
                            </div>

                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                {{ $stat['trend'] === 'up' ? 'Up' : ($stat['trend'] === 'neutral' ? 'Stable' : 'Down') }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        <h3 class="mt-2 text-3xl font-bold text-gray-900">
                            {{ $stat['value'] }}
                        </h3>
                        <p class="mt-2 text-sm text-gray-400">
                            {{ $stat['change'] }}
                        </p>
                    </div>
                @endforeach
            </section>

            <!-- RECENT ORDERS AND TOP CAKES -->
            <section class="mt-8 grid gap-6 xl:grid-cols-[1.6fr_0.9fr]">

                <!-- RECENT ORDERS -->
                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <div class="mb-6">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                            Recent Activity
                        </p>
                        <h3 class="mt-2 text-xl font-bold text-gray-900">
                            Recent Orders
                        </h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left">
                            <thead>
                                <tr class="border-b border-gray-200 text-xs uppercase tracking-wider text-gray-400">
                                    <th class="pb-3 font-semibold">Customer</th>
                                    <th class="pb-3 font-semibold">Cake</th>
                                    <th class="pb-3 font-semibold">Pickup</th>
                                    <th class="pb-3 font-semibold">Status</th>
                                    <th class="pb-3 text-right font-semibold">Amount</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($recentOrders as $order)
                                    <tr class="border-b border-gray-100 text-sm text-gray-600 last:border-none">
                                        <td class="py-4 font-semibold text-gray-800">
                                            {{ $order['customer'] }}
                                        </td>
                                        <td class="py-4">{{ $order['cake'] }}</td>
                                        <td class="py-4">{{ $order['pickup'] }}</td>
                                        <td class="py-4">
                                            @php
                                                $statusClass = match($order['status']) {
                                                    'Confirmed' => 'bg-gray-200 text-gray-800',
                                                    'Pending' => 'bg-gray-100 text-gray-600',
                                                    'In Progress' => 'bg-gray-300 text-gray-800',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };
                                            @endphp

                                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                                {{ $order['status'] }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right font-bold text-gray-900">
                                            {{ $order['amount'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TOP CAKES -->
                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                        Best Sellers
                    </p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">
                        Top Cakes
                    </h3>

                    <div class="mt-6 space-y-6">
                        @foreach ($bestSellers as $seller)
                            <div>
                                <div class="mb-2 flex items-center justify-between text-sm">
                                    <span class="font-semibold text-gray-700">
                                        {{ $seller['name'] }}
                                    </span>
                                    <span class="text-gray-500">
                                        {{ $seller['share'] }}
                                    </span>
                                </div>

                                <div class="h-2 overflow-hidden rounded-full bg-gray-100">
                                    <div class="h-full rounded-full bg-gray-700"
                                         style="width: {{ $seller['sales'] * 2.2 }}%">
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- MONTHLY SALES -->
            <section class="mt-6 rounded-xl border border-gray-200 bg-white p-6">
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                    This Month
                </p>
                <h3 class="mt-2 text-3xl font-bold text-gray-900">
                    ₱76,890
                </h3>
                <p class="mt-2 text-sm text-gray-500">
                    Projected bakery sales are trending 15.2% above last month.
                </p>
            </section>

            <!-- UPCOMING PICKUPS AND QUICK ACTIONS -->
            <section class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">

                <!-- UPCOMING PICKUPS -->
                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                        Schedule
                    </p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">
                        Upcoming Pickups
                    </h3>

                    <div class="mt-6 space-y-4">
                        @foreach ($upcomingPickups as $pickup)
                            <div class="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-200 text-lg">
                                        🧁
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $pickup['customer'] }}
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            {{ $pickup['cake'] }}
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
                        @endforeach
                    </div>
                </div>

                <!-- QUICK ACTIONS -->
                <div class="rounded-xl border border-gray-200 bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">
                        Quick Actions
                    </p>
                    <h3 class="mt-2 text-xl font-bold text-gray-900">
                        Need a quick task?
                    </h3>

                    <div class="mt-6 space-y-3">
                        <button class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-left text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                            📋 Review custom cake orders →
                        </button>

                        <button class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-left text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                            📦 Check inventory →
                        </button>

                        <button class="w-full rounded-lg border border-gray-200 bg-gray-50 px-4 py-3 text-left text-sm font-semibold text-gray-700 hover:bg-gray-100 transition">
                            💬 Reply to customer messages →
                        </button>
                    </div>
                </div>

            </section>

            <!-- FOOTER -->
            <footer class="mt-10 border-t border-gray-200 py-6 text-center text-sm text-gray-400">
                © {{ date('Y') }} Arabelle's Bakery. All rights reserved.
            </footer>

        </main>
    </div>
</body>
</html>
