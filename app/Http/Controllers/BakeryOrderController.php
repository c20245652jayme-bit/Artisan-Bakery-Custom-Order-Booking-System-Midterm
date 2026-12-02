<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBakeryOrderRequest;
use App\Models\BakeryOrder;
use App\Models\CakeProduct;
use App\Services\BakeryOrderService;
use App\Services\PickupSlotService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BakeryOrderController extends Controller
{
    public function __construct(
        private readonly BakeryOrderService $bakeryOrderService,
        private readonly PickupSlotService $pickupSlotService
    ) {
    }

    public function create(): View
    {
        $cakes = CakeProduct::query()
            ->orderBy('cake_flavor')
            ->orderBy('cake_size')
            ->get();

        return view('bakery.order-form', [
            'cakes' => $cakes,
            'pickupSlots' => $this->pickupSlotService->availableSlots(),
        ]);
    }

    public function store(StoreBakeryOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->bakeryOrderService->createOrder($data);

        return redirect()
            ->route('bakery.order.create')
            ->with('success', 'Your booking request has been received.');
    }

    public function cancel(Request $request, BakeryOrder $bakeryOrder): RedirectResponse
    {
        $this->bakeryOrderService->cancelOrder($bakeryOrder);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your booking has been cancelled.');
    }
}
