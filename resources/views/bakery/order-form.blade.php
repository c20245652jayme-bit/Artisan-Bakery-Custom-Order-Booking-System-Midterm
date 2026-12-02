<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Custom Bakery Booking System</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-stone-50 text-stone-800 antialiased">
    <div class="min-h-screen md:flex">
        <aside class="border-b border-stone-200 bg-white md:fixed md:inset-y-0 md:left-0 md:flex md:w-64 md:flex-col md:border-b-0 md:border-r">
            <div class="px-6 py-5">
                <a href="{{ route('bakery.order.create') }}" class="text-lg font-semibold tracking-tight text-stone-900">
                    Custom Bakery Booking
                </a>
                <p class="mt-1 text-xs font-medium uppercase tracking-widest text-stone-400">Booking system</p>
            </div>

            <nav aria-label="Booking navigation" class="flex gap-2 overflow-x-auto px-4 pb-4 md:flex-col md:px-3 md:py-4">
                <a href="#booking-form" aria-current="page"
                   class="whitespace-nowrap rounded-lg bg-stone-100 px-3 py-2.5 text-sm font-semibold text-stone-900">
                    New booking
                </a>
                <a href="#pickup-time"
                   class="whitespace-nowrap rounded-lg px-3 py-2.5 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900">
                    Pickup times
                </a>
            </nav>

            <div class="flex items-center justify-between border-t border-stone-200 px-6 py-3 md:mt-auto md:block md:p-4">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Admin bookings
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="md:mt-4">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                            Log out
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
                        Admin login
                    </a>
                @endauth
            </div>
        </aside>

        <div class="min-w-0 flex-1 md:ml-64">
    <main id="booking-form" class="mx-auto max-w-5xl px-6 py-10 md:px-8">
        <div class="mb-7">
            <p class="text-xs font-medium uppercase tracking-widest text-stone-500">Custom cake bookings</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-stone-900">Bakery Booking System</h1>
            <p class="mt-2 text-sm text-stone-600">Place a custom cake booking and choose an available pickup time.</p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

            <!-- ORDER FORM -->
            <section class="rounded-xl border border-stone-200 bg-white p-5 md:col-span-2 md:p-6">

                <form action="{{ route('bakery.order.store') }}" method="POST">

                    @csrf

                    <!-- SUCCESS MESSAGE -->
                    @if(session('success'))
                        <div class="mb-5 rounded-lg border border-stone-200 bg-stone-50 p-3 text-sm text-stone-800">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ERROR MESSAGES -->
                    @if($errors->any())
                        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                            <strong>Please check the following:</strong>

                            <ul class="ml-5 mt-2 list-disc">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- CUSTOMER INFORMATION -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Your details</h2>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-stone-700">
                                Customer Name
                            </label>

                            <input type="text"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="Enter your name"
                                required
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-stone-700">
                                Contact Number
                            </label>

                            <input type="text"
                                name="contact_phone"
                                value="{{ old('contact_phone') }}"
                                placeholder="09XXXXXXXXX"
                                required
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                    </div>

                    <hr class="my-6 border-stone-200">

                    <!-- CAKE DETAILS -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Cake</h2>

                    <div class="mb-5">
                        <label class="mb-1.5 block text-sm font-medium text-stone-700">
                            Cake and size
                        </label>

                        <select name="cake_product_id"
                            id="cake"
                            required
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">

                            <option value="">Choose a cake</option>

                            @foreach($cakes as $cake)
                                <option
                                    value="{{ $cake->cake_product_id }}"
                                    data-price="{{ $cake->base_price }}"
                                    {{ old('cake_product_id') == $cake->cake_product_id ? 'selected' : '' }}>

                                    {{ $cake->cake_flavor }}
                                    - {{ $cake->cake_size }}
                                    (₱{{ number_format($cake->base_price, 2) }})

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="mb-5">
                        <label class="mb-1.5 block text-sm font-medium text-stone-700">
                            Custom Inscription
                        </label>

                        <input type="text"
                            name="custom_inscription"
                            value="{{ old('custom_inscription') }}"
                            maxlength="100"
                            placeholder="Example: Happy Birthday!"
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-stone-700">
                                Decorations
                            </label>

                            <select name="add_on_decorations"
                                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">

                                <option value="">No decorations</option>

                                <option value="Flowers"
                                    {{ old('add_on_decorations') == 'Flowers' ? 'selected' : '' }}>
                                    Flowers
                                </option>

                                <option value="Chocolate Drip"
                                    {{ old('add_on_decorations') == 'Chocolate Drip' ? 'selected' : '' }}>
                                    Chocolate Drip
                                </option>

                                <option value="Fondant Design"
                                    {{ old('add_on_decorations') == 'Fondant Design' ? 'selected' : '' }}>
                                    Fondant Design
                                </option>

                                <option value="Birthday Topper"
                                    {{ old('add_on_decorations') == 'Birthday Topper' ? 'selected' : '' }}>
                                    Birthday Topper
                                </option>

                            </select>
                        </div>

                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-stone-700">
                                Add-on Price (₱)
                            </label>

                            <input type="number"
                                name="add_on_price"
                                id="addon"
                                value="{{ old('add_on_price', 0) }}"
                                min="0"
                                step="0.01"
                                class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        </div>

                    </div>

                    <!-- PICKUP -->
                    <div class="mt-5">
                        <label for="pickup-time" class="mb-1.5 block text-sm font-medium text-stone-700">
                            Available pickup time
                        </label>

                        <select
                            id="pickup-time"
                            name="pickup_datetime"
                            required
                            @if (count($pickupSlots) === 0) disabled @endif
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                            <option value="">Choose a pickup time</option>
                            @foreach ($pickupSlots as $slot)
                                <option value="{{ $slot['value'] }}" @selected(old('pickup_datetime') === $slot['value'])>
                                    {{ $slot['label'] }}
                                </option>
                            @endforeach
                        </select>
                        @if (count($pickupSlots) === 0)
                            <p class="mt-2 text-sm text-stone-500">No pickup times are currently available.</p>
                        @endif
                    </div>

                    <hr class="my-6 border-stone-200">

                    <!-- PAYMENT -->
                    <h2 class="mb-4 text-base font-semibold text-stone-900">Deposit</h2>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-stone-700">
                            Deposit amount (₱)
                        </label>

                        <input type="number"
                            name="total_deposit"
                            id="deposit"
                            value="{{ old('total_deposit', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit"
                        class="mt-6 w-full rounded-md bg-stone-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-stone-700">
                        Place booking
                    </button>

                </form>

            </section>

            <!-- ORDER SUMMARY -->
            <aside class="h-fit rounded-xl border border-stone-200 bg-white p-5 md:sticky md:top-6">

                <h2 class="mb-5 text-base font-semibold text-stone-900">Summary</h2>

                <div class="space-y-4 rounded-lg bg-stone-50 p-4">

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Base Price</span>
                        <strong id="basePrice">₱0.00</strong>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Add-on Price</span>
                        <strong id="addonPrice">₱0.00</strong>
                    </div>

                    <hr class="border-gray-200">

                    <div class="flex justify-between font-bold text-gray-900">
                        <span>Total Price</span>
                        <span id="totalPrice">₱0.00</span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Minimum 50% Deposit</span>
                        <strong id="minimumDeposit">₱0.00</strong>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Your Deposit</span>
                        <strong id="depositAmount">₱0.00</strong>
                    </div>

                    <hr class="border-gray-200">

                    <div class="rounded-md bg-white p-3">
                        <p class="text-sm font-medium text-stone-600">
                            Balance due
                        </p>

                        <p class="mt-1 text-2xl font-semibold tracking-tight text-stone-900"
                            id="balanceDue">
                            ₱0 
                        </p>
                    </div>

                    <div id="depositMessage"
                        class="rounded-md bg-white p-3 text-sm text-stone-600">

                        Select your order.

                    </div>

                </div>

            </aside>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="mt-8 border-t border-stone-200 py-5 text-center text-xs text-stone-500">
        <p>
            © {{ date('Y') }}
        </p>

    </footer>
        </div>
    </div>

    <script>
        const cake = document.getElementById('cake');
        const addon = document.getElementById('addon');
        const deposit = document.getElementById('deposit');
        const money = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        function calculateTotal() {
            const selectedCake = cake.options[cake.selectedIndex];
            const base = Number(selectedCake.dataset.price || 0);
            const extra = Math.max(Number(addon.value) || 0, 0);
            const payment = Math.max(Number(deposit.value) || 0, 0);
            const total = base + extra;
            const minimum = total * 0.5;

            document.getElementById('basePrice').textContent = money.format(base);
            document.getElementById('addonPrice').textContent = money.format(extra);
            document.getElementById('totalPrice').textContent = money.format(total);
            document.getElementById('minimumDeposit').textContent = money.format(minimum);
            document.getElementById('depositAmount').textContent = money.format(payment);
            document.getElementById('balanceDue').textContent = money.format(Math.max(total - payment, 0));

            const message = document.getElementById('depositMessage');
            message.className = 'text-sm p-3 rounded-lg';

            if (!cake.value) {
                message.textContent = 'Select a cake to calculate your order.';
                message.classList.add('bg-gray-100', 'text-gray-600');
            } else if (payment < minimum) {
                message.textContent = 'Your deposit must be at least 50% of the total price.';
                message.classList.add('bg-amber-100', 'text-amber-800');
            } else if (payment > total) {
                message.textContent = 'Your deposit cannot exceed the total price.';
                message.classList.add('bg-red-100', 'text-red-700');
            } else {
                message.textContent = 'Your deposit meets the minimum requirement.';
                message.classList.add('bg-green-100', 'text-green-700');
            }
        }

        cake.addEventListener('change', calculateTotal);
        addon.addEventListener('input', calculateTotal);
        deposit.addEventListener('input', calculateTotal);
        calculateTotal();
    </script>
</body>
</html>
