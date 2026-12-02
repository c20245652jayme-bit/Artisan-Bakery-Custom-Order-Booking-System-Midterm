<?php

namespace App\Services;

use App\Models\BakeryOrder;
use App\Models\CakeProduct;
use App\Models\Customer;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BakeryOrderService
{
    public function __construct(private readonly PickupSlotService $pickupSlotService)
    {
    }

    public function createOrder(array $data): BakeryOrder
    {
        $paymentMethod = trim((string) ($data['payment_method'] ?? 'Cash'));

        $phone = preg_replace(
            '/[^0-9+]/',
            '',
            trim($data['contact_phone'])
        );

        if ($phone === '' || strlen($phone) > 20) {
            throw ValidationException::withMessages([
                'contact_phone' => 'Enter a valid phone number.',
            ]);
        }

        $cake = CakeProduct::findOrFail(
            $data['cake_product_id']
        );

        $basePrice = (float) $cake->base_price;
        $addOnPrice = (float) ($data['add_on_price'] ?? 0);
        $deposit = (float) $data['total_deposit'];

        $totalPrice = $basePrice + $addOnPrice;

        if ($deposit < $totalPrice * 0.50) {
            throw ValidationException::withMessages([
                'total_deposit' => 'Deposit must be at least 50%.',
            ]);
        }

        if ($deposit > $totalPrice) {
            throw ValidationException::withMessages([
                'total_deposit' => 'Deposit cannot exceed the total price.',
            ]);
        }

        $balance = round($totalPrice - $deposit, 2);
        $pickupDateTime = $data['pickup_datetime'];

        if (! $this->pickupSlotService->isAvailable($pickupDateTime)) {
            throw ValidationException::withMessages([
                'pickup_datetime' => 'That pickup time is no longer available. Choose another slot.',
            ]);
        }

        return DB::transaction(function () use (
            $data,
            $phone,
            $cake,
            $addOnPrice,
            $deposit,
            $balance,
            $paymentMethod,
            $pickupDateTime
        ) {
            try {
                DB::table('pickup_slot_reservations')->insert([
                    'pickup_datetime' => str_replace('T', ' ', $pickupDateTime).':00',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (QueryException $exception) {
                if (! in_array($exception->errorInfo[0] ?? null, ['23000', '23505'], true)) {
                    throw $exception;
                }

                throw ValidationException::withMessages([
                    'pickup_datetime' => 'That pickup time was just booked. Choose another slot.',
                ]);
            }

            $customer = Customer::create([
                'customer_name' => trim($data['customer_name']),
                'contact_phone' => $phone,
            ]);

            $order = BakeryOrder::create([
                'customer_id' => $customer->customer_id,
                'cake_product_id' => $cake->cake_product_id,
                'pickup_datetime' => str_replace('T', ' ', $pickupDateTime).':00',
            ]);

            DB::table('pickup_slot_reservations')
                ->where('pickup_datetime', str_replace('T', ' ', $pickupDateTime).':00')
                ->update(['order_id' => $order->order_id, 'updated_at' => now()]);

            $order->customization()->create([
                'custom_inscription' => trim(
                    strip_tags($data['custom_inscription'] ?? '')
                ) ?: null,
                'add_on_decorations' => trim(
                    strip_tags($data['add_on_decorations'] ?? '')
                ) ?: null,
                'add_on_price' => $addOnPrice,
            ]);

            $order->payment()->create([
                'payment_amount' => $deposit,
                'payment_date' => now()->toDateString(),
                'payment_method' => $paymentMethod,
                'total_deposit' => $deposit,
                'balance_due' => $balance,
            ]);

            return $order;
        });
    }

    public function cancelOrder(BakeryOrder $order): void
    {
        DB::transaction(function () use ($order) {
            $booking = BakeryOrder::query()
                ->whereKey($order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if (
                ! in_array($booking->order_status, ['pending', 'confirmed'], true)
                || $booking->pickup_datetime->isPast()
            ) {
                throw ValidationException::withMessages([
                    'booking' => 'This booking can no longer be cancelled.',
                ]);
            }

            $booking->update(['order_status' => 'cancelled']);

            DB::table('pickup_slot_reservations')
                ->where('order_id', $booking->order_id)
                ->delete();
        });
    }
}
