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
            <div class="flex items-center justify-between px-4 py-3 md:block md:px-6 md:py-5">
                <div>
                    <a href="{{ route('bakery.order.create') }}" class="text-base font-semibold tracking-tight text-stone-900 md:text-lg">
                        Custom Bakery Booking
                    </a>
                    <p class="mt-1 hidden text-xs font-medium uppercase tracking-widest text-stone-400 md:block">Booking system</p>
                </div>
                <div class="flex items-center gap-3 md:hidden">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('dashboard') }}" class="text-sm font-medium text-stone-600">Admin bookings</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm font-medium text-stone-600">Log out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600">Admin login</a>
                    @endauth
                </div>
            </div>

            <nav aria-label="Booking navigation" class="flex gap-2 overflow-x-auto px-3 pb-2 md:flex-col md:px-3 md:py-4">
                <a href="#booking-form" aria-current="page"
                   class="whitespace-nowrap rounded-lg bg-stone-100 px-3 py-2 text-sm font-semibold text-stone-900">
                    New booking
                </a>
                <a href="#pickup-time"
                   class="whitespace-nowrap rounded-lg px-3 py-2 text-sm font-medium text-stone-600 hover:bg-stone-50 hover:text-stone-900">
                    Pickup times
                </a>
            </nav>

            <div class="hidden border-t border-stone-200 px-6 py-3 md:mt-auto md:block md:p-4">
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
    <main id="booking-form" class="mx-auto max-w-5xl px-4 py-7 md:px-8 md:py-10">
        <div class="mb-7 rounded-2xl bg-stone-900 px-6 py-8 text-white md:px-9 md:py-10">
            <p class="text-xs font-medium uppercase tracking-widest text-stone-300">Handcrafted cakes made to order</p>
            <h1 class="mt-3 max-w-2xl text-3xl font-semibold tracking-tight md:text-4xl">Make every celebration sweeter</h1>
            <p class="mt-3 max-w-xl text-sm leading-6 text-stone-200">Choose a cake, personalize the details, and reserve a pickup time in just a few steps.</p>
            <a href="#cake-gallery-title" class="mt-5 inline-flex rounded-lg bg-white px-4 py-2.5 text-sm font-semibold text-stone-900 transition hover:bg-stone-100">
                Explore cakes
            </a>
        </div>

        @php
            $cakeImages = [
                'Classic Chocolate Cake' => 'images/cakes/classic-chocolate.svg',
                'Strawberry Cheesecake' => 'images/cakes/strawberry-cheesecake.svg',
                'Vanilla Buttercream' => 'images/cakes/vanilla-buttercream.svg',
                'Chocolate Drip Cake' => 'images/cakes/chocolate-drip.svg',
            ];
        @endphp

        <section aria-labelledby="cake-gallery-title" class="mb-8">
            <div class="mb-3">
                <h2 id="cake-gallery-title" class="text-lg font-semibold text-stone-900">Choose your cake</h2>
                <p class="mt-1 text-sm text-stone-600">Select a cake to add it to your booking.</p>
            </div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach($cakes as $cake)
                    @php
                        $cakeImage = $cakeImages[$cake->cake_flavor] ?? 'images/cakes/classic-chocolate.svg';
                    @endphp
                    <button
                        type="button"
                        data-cake-choice="{{ $cake->cake_product_id }}"
                        aria-pressed="{{ old('cake_product_id') == $cake->cake_product_id ? 'true' : 'false' }}"
                        class="overflow-hidden rounded-xl border border-stone-200 bg-white text-left transition hover:border-stone-400 focus:outline-none focus:ring-2 focus:ring-stone-500">
                        <img
                            src="{{ asset($cakeImage) }}"
                            alt="{{ $cake->cake_flavor }}"
                            class="aspect-[3/2] w-full object-cover"
                            loading="lazy">
                        <span class="block p-3">
                            <span class="block text-sm font-semibold text-stone-900">{{ $cake->cake_flavor }}</span>
                            <span class="mt-1 block text-xs text-stone-600">
                                {{ $cake->cake_size }} · ₱{{ number_format($cake->base_price, 2) }}
                            </span>
                        </span>
                    </button>
                @endforeach
            </div>
        </section>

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
                            Available pickup date and time
                        </label>

                        <input
                            type="datetime-local"
                            id="pickup-time"
                            name="pickup_datetime"
                            value="{{ old('pickup_datetime') }}"
                            min="{{ $pickupSlots[0]['value'] ?? '' }}"
                            max="{{ ! empty($pickupSlots) ? $pickupSlots[count($pickupSlots) - 1]['value'] : '' }}"
                            step="3600"
                            required
                            @if (count($pickupSlots) === 0) disabled @endif
                            class="w-full rounded-md border border-stone-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-2 text-xs text-stone-500">Pick an available hourly slot from 9:00 AM to 4:00 PM, Monday to Saturday.</p>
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
                            value="{{ old('total_deposit') }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full rounded-md border border-stone-300 px-3 py-2.5 text-sm outline-none focus:border-stone-700 focus:ring-2 focus:ring-stone-200">
                        <p class="mt-1.5 text-xs text-stone-500">
                            The minimum deposit is 50% of the total and is calculated automatically. You may pay more, up to the full total.
                        </p>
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


        </div>
    </div>

    <script>
        const cake = document.getElementById('cake');
        const addon = document.getElementById('addon');
        const deposit = document.getElementById('deposit');
        const cakeChoices = document.querySelectorAll('[data-cake-choice]');
        let depositWasManuallyChanged = deposit.value !== '';
        const money = new Intl.NumberFormat('en-PH', {
            style: 'currency',
            currency: 'PHP',
        });

        function updateCakeChoices() {
            cakeChoices.forEach((choice) => {
                const selected = choice.dataset.cakeChoice === cake.value;

                choice.setAttribute('aria-pressed', String(selected));
                choice.classList.toggle('ring-2', selected);
                choice.classList.toggle('ring-stone-700', selected);
            });
        }

        function calculateTotal() {
            const selectedCake = cake.options[cake.selectedIndex];
            const base = Number(selectedCake.dataset.price || 0);
            const extra = Math.max(Number(addon.value) || 0, 0);
            const total = base + extra;
            const minimum = Math.ceil(Math.round(total * 100) / 2) / 100;

            if (!depositWasManuallyChanged && total > 0) {
                deposit.value = minimum.toFixed(2);
            }

            const payment = Math.max(Number(deposit.value) || 0, 0);
            deposit.min = minimum.toFixed(2);
            deposit.max = total.toFixed(2);

            document.getElementById('basePrice').textContent = money.format(base);
            document.getElementById('addonPrice').textContent = money.format(extra);
            document.getElementById('totalPrice').textContent = money.format(total);
            document.getElementById('minimumDeposit').textContent = money.format(minimum);
            document.getElementById('depositAmount').textContent = money.format(payment);
            document.getElementById('balanceDue').textContent = money.format(Math.max(total - payment, 0));
            updateCakeChoices();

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
        deposit.addEventListener('input', () => {
            depositWasManuallyChanged = true;
            calculateTotal();
        });
        cakeChoices.forEach((choice) => {
            choice.addEventListener('click', () => {
                cake.value = choice.dataset.cakeChoice;
                cake.dispatchEvent(new Event('change', { bubbles: true }));
                document.getElementById('cake').scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });
        calculateTotal();
    </script>
</body>
</html>
