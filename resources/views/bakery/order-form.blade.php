<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arabelle's Bakery | Custom Order</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- HEADER -->
    <header class="bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-6 py-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                    Arabelle's Bakery
                </h1>
                <p class="text-gray-500 text-sm mt-1">
                    Custom Cake Booking System
                </p>
            </div>

            <span class="hidden md:block bg-gray-100 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium">
                Bakery Operations
            </span>
        </div>
    </header>

    <!-- HERO -->
    <section class="bg-white border-b border-gray-200 py-10">
        <div class="max-w-6xl mx-auto px-6">
            <p class="text-gray-400 text-sm font-semibold tracking-widest uppercase">
                Welcome to our bakery
            </p>

            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">
                Create Your Custom Cake
            </h2>

            <p class="mt-3 text-gray-500">
                Customize your cake and make every celebration special.
            </p>
        </div>
    </section>

    <!-- MAIN -->
    <main class="max-w-6xl mx-auto p-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">

            <!-- ORDER FORM -->
            <section class="md:col-span-2 bg-white rounded-xl border border-gray-200 p-6 md:p-8">

                <form action="{{ route('bakery.order.store') }}" method="POST">

                    @csrf

                    <!-- SUCCESS MESSAGE -->
                    @if(session('success'))
                        <div class="bg-gray-100 text-gray-800 border border-gray-200 p-4 rounded-lg mb-5">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- ERROR MESSAGES -->
                    @if($errors->any())
                        <div class="bg-gray-100 text-gray-700 border border-gray-300 p-4 rounded-lg mb-5">
                            <strong>Please fix the following errors:</strong>

                            <ul class="list-disc ml-5 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- CUSTOMER INFORMATION -->
                    <div class="mb-6">
                        <h3 class="text-xl font-bold text-gray-900">
                            Customer Information
                        </h3>

                        <p class="text-gray-400 text-sm mt-1">
                            Please enter your personal information.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block font-semibold mb-2 text-gray-700">
                                Customer Name
                            </label>

                            <input type="text"
                                name="customer_name"
                                value="{{ old('customer_name') }}"
                                placeholder="Enter your name"
                                required
                                class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700 focus:ring-1 focus:ring-gray-700">
                        </div>

                        <div>
                            <label class="block font-semibold mb-2 text-gray-700">
                                Contact Number
                            </label>

                            <input type="text"
                                name="contact_phone"
                                value="{{ old('contact_phone') }}"
                                placeholder="09XXXXXXXXX"
                                required
                                class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700 focus:ring-1 focus:ring-gray-700">
                        </div>

                    </div>

                    <hr class="my-7 border-gray-200">

                    <!-- CAKE DETAILS -->
                    <h3 class="text-xl font-bold text-gray-900 mb-2">
                        Cake Details
                    </h3>

                    <p class="text-gray-400 text-sm mb-5">
                        Choose your favorite cake and customize it.
                    </p>

                    <div class="mb-5">
                        <label class="block font-semibold mb-2 text-gray-700">
                            Select Cake Product
                        </label>

                        <select name="cake_product_id"
                            id="cake"
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700 focus:ring-1 focus:ring-gray-700">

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
                        <label class="block font-semibold mb-2 text-gray-700">
                            Custom Inscription
                        </label>

                        <input type="text"
                            name="custom_inscription"
                            value="{{ old('custom_inscription') }}"
                            maxlength="100"
                            placeholder="Example: Happy Birthday!"
                            class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700 focus:ring-1 focus:ring-gray-700">
                    </div>

                    <div class="grid md:grid-cols-2 gap-5">

                        <div>
                            <label class="block font-semibold mb-2 text-gray-700">
                                Decorations
                            </label>

                            <select name="add_on_decorations"
                                class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700">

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
                            <label class="block font-semibold mb-2 text-gray-700">
                                Add-on Price (₱)
                            </label>

                            <input type="number"
                                name="add_on_price"
                                id="addon"
                                value="{{ old('add_on_price', 0) }}"
                                min="0"
                                step="0.01"
                                class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700">
                        </div>

                    </div>

                    <!-- PICKUP -->
                    <div class="mt-5">
                        <label class="block font-semibold mb-2 text-gray-700">
                            Pickup Date and Time
                        </label>

                        <input type="datetime-local"
                            name="pickup_datetime"
                            value="{{ old('pickup_datetime') }}"
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700">
                    </div>

                    <hr class="my-7 border-gray-200">

                    <!-- PAYMENT -->
                    <h3 class="text-xl font-bold text-gray-900 mb-5">
                        Payment Information
                    </h3>

                    <div>
                        <label class="block font-semibold mb-2 text-gray-700">
                            Total Deposit (₱)
                        </label>

                        <input type="number"
                            name="total_deposit"
                            id="deposit"
                            value="{{ old('total_deposit', 0) }}"
                            min="0"
                            step="0.01"
                            required
                            class="w-full border border-gray-300 rounded-lg p-3 outline-none focus:border-gray-700">
                    </div>

                    <!-- SUBMIT BUTTON -->
                    <button type="submit"
                        class="w-full mt-7 bg-gray-900 hover:bg-gray-700 text-white font-semibold p-4 rounded-lg transition">

                        Place Custom Order

                    </button>

                </form>

            </section>

            <!-- ORDER SUMMARY -->
            <aside class="bg-white rounded-xl border border-gray-200 p-6 h-fit">

                <div class="mb-6">
                    <h3 class="text-xl font-bold text-gray-900">
                        Order Summary
                    </h3>

                    <p class="text-sm text-gray-400 mt-1">
                        Your order details and payment breakdown.
                    </p>
                </div>

                <div class="bg-gray-50 border border-gray-200 rounded-lg p-5 space-y-5">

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

                    <div class="bg-gray-200 rounded-lg p-4">
                        <p class="text-sm text-gray-600 font-semibold">
                            Remaining Balance
                        </p>

                        <h2 class="text-3xl font-bold text-gray-900 mt-1"
                            id="balanceDue">
                            ₱0.00
                        </h2>
                    </div>

                    <div id="depositMessage"
                        class="bg-gray-100 text-gray-600 text-sm p-3 rounded-lg">

                        Select a cake to calculate your order.

                    </div>

                </div>

                <p class="text-center text-gray-400 text-sm mt-5">
                    Thank you for choosing Arabelle's Bakery!
                </p>

            </aside>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 text-center p-7 mt-12">

        <h3 class="text-lg font-bold text-gray-900">
            Arabelle's Bakery
        </h3>

        <p class="text-sm text-gray-500 mt-2">
            Freshly Baked With Love!
        </p>

        <p class="text-xs text-gray-400 mt-3">
            © {{ date('Y') }} Arabelle's Bakery. All Rights Reserved.
        </p>

    </footer>

    <!-- CALCULATION -->
    <script>

        const cake = document.getElementById('cake');
        const addon = document.getElementById('addon');
        const deposit = document.getElementById('deposit');

        function calculateTotal() {

            const selectedCake = cake.options[cake.selectedIndex];

            const base = Number(selectedCake.dataset.price || 0);
            const extra = Number(addon.value || 0);
            const payment = Number(deposit.value || 0);

            const total = base + extra;
            const minimum = total * 0.50;

            const balance = total - payment;

            document.getElementById('basePrice').textContent =
                '