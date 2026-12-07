<?php

namespace Tests\Feature;

use App\Models\CakeProduct;
use App\Models\BakeryOrder;
use App\Models\User;
use App\Services\PickupSlotService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\AdminUserSeeder;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        CakeProduct::create([
            'cake_flavor' => 'Vanilla',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Bakery Booking System')
            ->assertSee('Custom Bakery Booking')
            ->assertSee('Admin login')
            ->assertSee('Booking navigation')
            ->assertSee('Pickup times')
            ->assertSee('Available pickup date and time')
            ->assertSee('type="datetime-local"', false)
            ->assertDontSee('<select id="pickup-time"', false)
            ->assertSee('Vanilla')
            ->assertSee('8 inches');
    }

    public function test_the_dashboard_returns_database_backed_metrics(): void
    {
        $response = $this->actingAs($this->makeAdmin())->get('/dashboard');

        $response->assertOk()
            ->assertDontSee('Administration')
            ->assertSee('Bookings')
            ->assertSee('All bookings')
            ->assertSee('Public booking page')
            ->assertSee('No bookings have been placed yet.')
            ->assertSee('No upcoming pickups are scheduled.');
    }

    public function test_guests_are_redirected_to_login_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_authentication_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Admin login');
        $this->get('/register')->assertNotFound();
        $this->get('/forgot-password')->assertOk()->assertSee('Reset your password');
        $this->get('/reset-password/test-token?email=owner%40example.com')
            ->assertOk()
            ->assertSee('Choose a new password');
    }

    public function test_only_admins_can_access_the_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/dashboard')
            ->assertForbidden();

        $this->actingAs($this->makeAdmin())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Bookings')
            ->assertSee('Public booking page');
    }

    public function test_admins_can_log_in(): void
    {
        $admin = $this->makeAdmin();

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_account_is_created_from_configured_credentials(): void
    {
        config([
            'admin.name' => 'admin',
            'admin.email' => 'admin@example.test',
            'admin.password' => 'secure-admin-test-password',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::query()->where('email', 'admin@example.test')->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('secure-admin-test-password', $admin->password));
    }

    public function test_regular_users_cannot_log_in_as_admin(): void
    {
        $user = User::factory()->create();

        $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/login')
            ->assertSessionHasErrors(['email']);

        $response = $this->get('/login');

        $response->assertDontSee('Please fix the following');
    }

    public function test_bakery_order_requires_a_valid_request(): void
    {
        $response = $this->post('/order', [
            'customer_name' => '',
            'contact_phone' => 'invalid',
            'cake_product_id' => '',
            'pickup_datetime' => '',
            'total_deposit' => '',
        ]);

        $response->assertSessionHasErrors([
            'customer_name',
            'contact_phone',
            'cake_product_id',
            'pickup_datetime',
            'total_deposit',
        ]);
    }

    public function test_bakery_order_accepts_a_valid_request(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Chocolate Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $response = $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'custom_inscription' => 'Happy Birthday',
            'add_on_decorations' => 'Flowers',
            'add_on_price' => 100,
            'total_deposit' => 550,
            'pickup_datetime' => $this->availablePickupSlot(),
        ]);

        $response->assertRedirect(route('bakery.order.create'))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('bakery_orders', [
            'user_id' => null,
            'customer_id' => 1,
            'cake_product_id' => $cake->cake_product_id,
        ]);
    }

    public function test_admin_can_view_public_bookings(): void
    {
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $this->actingAs($this->makeAdmin())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Test Vanilla Cake');
    }

    public function test_pickup_slots_follow_store_hours_and_skip_sundays(): void
    {
        Carbon::setTestNow('2026-11-23 08:30:00');

        try {
            $slots = app(PickupSlotService::class)->availableSlots();

            $this->assertCount(216, $slots);
            $this->assertSame('2026-11-23T09:00', $slots[0]['value']);

            foreach ($slots as $slot) {
                $pickup = Carbon::createFromFormat('!Y-m-d\TH:i', $slot['value']);
                $this->assertFalse($pickup->isSunday());
                $this->assertGreaterThanOrEqual(9, $pickup->hour);
                $this->assertLessThan(17, $pickup->hour);
                $this->assertLessThanOrEqual(
                    Carbon::parse('2026-12-23')->toDateString(),
                    $pickup->toDateString()
                );
            }
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_booking_slots_are_unique_and_cancellation_releases_the_slot(): void
    {
        $admin = $this->makeAdmin();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);
        $slot = $this->availablePickupSlot();

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $slot,
        ])->assertRedirect(route('bakery.order.create'));

        $this->assertNotContains($slot, array_column(app(PickupSlotService::class)->availableSlots(), 'value'));

        $booking = BakeryOrder::query()->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bakery_orders', [
            'order_id' => $booking->order_id,
            'order_status' => 'cancelled',
        ]);
        $this->assertDatabaseMissing('pickup_slot_reservations', [
            'order_id' => $booking->order_id,
        ]);
        $this->assertContains($slot, array_column(app(PickupSlotService::class)->availableSlots(), 'value'));
    }

    public function test_only_admins_can_cancel_public_bookings(): void
    {
        $customer = User::factory()->create();
        $cake = CakeProduct::create([
            'cake_flavor' => 'Test Vanilla Cake',
            'cake_size' => '8 inches',
            'base_price' => 1000,
        ]);

        $this->post('/order', [
            'customer_name' => 'Test Customer',
            'contact_phone' => '09123456789',
            'cake_product_id' => $cake->cake_product_id,
            'add_on_price' => 0,
            'total_deposit' => 500,
            'pickup_datetime' => $this->availablePickupSlot(),
        ])->assertRedirect(route('bakery.order.create'));

        $booking = BakeryOrder::query()->firstOrFail();

        $this->actingAs($customer)
            ->patch(route('bookings.cancel', $booking))
            ->assertForbidden();

        $this->actingAs($this->makeAdmin())
            ->patch(route('bookings.cancel', $booking))
            ->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('bakery_orders', [
            'order_id' => $booking->order_id,
            'order_status' => 'cancelled',
        ]);
    }

    private function makeAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        return $admin;
    }

    private function availablePickupSlot(): string
    {
        return app(PickupSlotService::class)->availableSlots()[0]['value'];
    }
}
