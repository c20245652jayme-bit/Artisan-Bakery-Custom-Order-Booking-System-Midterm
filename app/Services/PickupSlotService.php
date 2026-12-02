<?php

namespace App\Services;

use App\Models\BakeryOrder;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PickupSlotService
{
    private const BOOKING_WINDOW_DAYS = 30;

    public function availableSlots(): array
    {
        $start = now()->startOfDay();
        $end = $start->copy()->addDays(self::BOOKING_WINDOW_DAYS)->endOfDay();

        $bookedSlots = BakeryOrder::query()
            ->where('order_status', '!=', 'cancelled')
            ->whereBetween('pickup_datetime', [$start, $end])
            ->get(['pickup_datetime'])
            ->map(fn (BakeryOrder $order) => $order->pickup_datetime->format('Y-m-d H:00'));

        $reservedSlots = DB::table('pickup_slot_reservations')
            ->whereBetween('pickup_datetime', [$start, $end])
            ->pluck('pickup_datetime')
            ->map(fn (string $pickup) => Carbon::parse($pickup)->format('Y-m-d H:00'));

        $unavailable = $bookedSlots->merge($reservedSlots)->flip();
        $slots = [];

        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            if ($day->isSunday()) {
                continue;
            }

            for ($hour = 9; $hour < 17; $hour++) {
                $slot = $day->copy()->setTime($hour, 0);
                $key = $slot->format('Y-m-d H:00');

                if ($slot->lte(now()) || $unavailable->has($key)) {
                    continue;
                }

                $slots[] = [
                    'value' => $slot->format('Y-m-d\TH:i'),
                    'label' => $slot->format('D, M j \a\t g:i A'),
                ];
            }
        }

        return $slots;
    }

    public function isAvailable(string $value): bool
    {
        $slot = Carbon::createFromFormat('!Y-m-d\TH:i', $value);

        if (
            $slot->format('Y-m-d\TH:i') !== $value
            || $slot->isSunday()
            || $slot->minute !== 0
            || $slot->hour < 9
            || $slot->hour >= 17
            || $slot->lte(now())
            || $slot->gt(now()->copy()->addDays(self::BOOKING_WINDOW_DAYS)->endOfDay())
        ) {
            return false;
        }

        $slotStart = $slot->toDateTimeString();
        $slotEnd = $slot->copy()->addHour()->toDateTimeString();

        return ! BakeryOrder::query()
            ->where('order_status', '!=', 'cancelled')
            ->where('pickup_datetime', '>=', $slotStart)
            ->where('pickup_datetime', '<', $slotEnd)
            ->exists()
            && ! DB::table('pickup_slot_reservations')
                ->where('pickup_datetime', $slotStart)
                ->exists();
    }
}
