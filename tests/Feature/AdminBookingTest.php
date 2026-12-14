<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Suite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBookingTest extends TestCase
{
    use RefreshDatabase;

    private function suite(): Suite
    {
        return Suite::create([
            'name' => 'Test Executive Suite',
            'slug' => 'test-executive-suite',
            'tagline' => 'FROM ₦450,000/NT',
            'price_per_night' => 450000,
            'currency' => 'NGN',
            'image_url' => 'https://example.com/suite.jpg',
            'description' => 'A test suite.',
            'features' => [],
            'bedrooms' => 1,
            'max_guests' => 2,
            'is_available' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_guests_cannot_open_the_new_booking_form(): void
    {
        $this->get(route('reservations.create'))->assertRedirect(route('login'));
    }

    public function test_admin_can_open_the_new_booking_form(): void
    {
        $suite = $this->suite();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('reservations.create'))
            ->assertOk()
            ->assertSee('New Booking')
            ->assertSee($suite->name);
    }

    public function test_admin_can_create_a_confirmed_booking(): void
    {
        $suite = $this->suite();
        $checkIn = now()->addDays(2)->toDateString();
        $checkOut = now()->addDays(4)->toDateString();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reservations.store'), [
                'suite_id' => $suite->id,
                'guest_name' => 'Grace Mensah',
                'guest_email' => 'grace@example.com',
                'guest_phone' => '+233 800 000 000',
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guests' => 2,
                'special_requests' => 'Quiet floor please.',
                'status' => 'confirmed',
            ])
            ->assertRedirect(route('reservations'))
            ->assertSessionHas('status', 'Booking created successfully.');

        $booking = Booking::firstOrFail();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'suite_id' => $suite->id,
            'guest_email' => 'grace@example.com',
            'total_amount' => 900000,
            'currency' => 'NGN',
            'status' => 'confirmed',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('reservations'))
            ->assertSee('Grace Mensah')
            ->assertSee($booking->reference);
    }

    public function test_admin_booking_rejects_overlapping_dates(): void
    {
        $suite = $this->suite();
        $checkIn = now()->addDays(3)->toDateString();
        $checkOut = now()->addDays(5)->toDateString();

        Booking::create([
            'reference' => 'NC-TEST001',
            'suite_id' => $suite->id,
            'guest_name' => 'Existing Guest',
            'guest_email' => 'existing@example.com',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 1,
            'total_amount' => 900000,
            'currency' => 'NGN',
            'status' => 'confirmed',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reservations.store'), [
                'suite_id' => $suite->id,
                'guest_name' => 'Another Guest',
                'guest_email' => 'another@example.com',
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'guests' => 1,
                'status' => 'confirmed',
            ])
            ->assertSessionHasErrors('check_in');

        $this->assertSame(1, Booking::count());
    }
}
