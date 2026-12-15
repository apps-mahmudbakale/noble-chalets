<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Suite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestBookingTest extends TestCase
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

    public function test_guest_can_submit_a_booking_and_admin_sees_it(): void
    {
        $suite = $this->suite();
        $checkIn = now()->addDays(3)->toDateString();
        $checkOut = now()->addDays(5)->toDateString();

        $response = $this->post(route('booking.store', $suite), [
            'guest_name' => 'Ada Okafor',
            'guest_email' => 'ada@example.com',
            'guest_phone' => '+234 800 123 4567',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 2,
            'special_requests' => 'Early check-in if possible.',
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('booking.confirmation', $booking));

        $this->assertDatabaseHas('bookings', [
            'reference' => $booking->reference,
            'suite_id' => $suite->id,
            'guest_email' => 'ada@example.com',
            'total_amount' => 900000,
            'currency' => 'NGN',
            'status' => 'pending',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('reservations'))
            ->assertOk()
            ->assertSee($booking->reference)
            ->assertSee('Ada Okafor')
            ->assertSee('₦ 900,000');
    }

    public function test_confirmation_page_shows_booking_details(): void
    {
        $suite = $this->suite();

        $this->post(route('booking.store', $suite), [
            'guest_name' => 'Chidi Eze',
            'guest_email' => 'chidi@example.com',
            'check_in' => now()->addDays(1)->toDateString(),
            'check_out' => now()->addDays(2)->toDateString(),
            'guests' => 1,
        ])->assertRedirect();

        $this->get(route('booking.confirmation', Booking::firstOrFail()))
            ->assertOk()
            ->assertSee('Reservation Request Received')
            ->assertSee('Chidi Eze')
            ->assertSee('₦ 450,000');
    }

    public function test_conflicting_dates_suggest_next_available_dates(): void
    {
        $suite = $this->suite();

        Booking::create([
            'reference' => 'NC-TEST01',
            'suite_id' => $suite->id,
            'guest_name' => 'Existing Guest',
            'guest_email' => 'existing@example.com',
            'check_in' => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(6)->toDateString(),
            'guests' => 1,
            'total_amount' => 0,
            'currency' => 'NGN',
            'status' => 'confirmed',
        ]);

        $response = $this->from(route('suite.show', $suite))
            ->post(route('booking.store', $suite), [
                'guest_name' => 'Ada Okafor',
                'guest_email' => 'ada@example.com',
                'check_in' => now()->addDays(4)->toDateString(),
                'check_out' => now()->addDays(6)->toDateString(),
                'guests' => 1,
            ]);

        $response->assertRedirect(route('suite.show', $suite));
        $response->assertSessionHasErrors('check_in');
        $response->assertSessionHas('booking_alternatives', function ($alternatives) {
            return count($alternatives) === 3
                && $alternatives[0]['check_in'] === now()->addDays(6)->toDateString()
                && $alternatives[0]['check_out'] === now()->addDays(8)->toDateString();
        });

        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_admin_can_update_and_delete_a_booking(): void
    {
        $suite = $this->suite();

        $this->post(route('booking.store', $suite), [
            'guest_name' => 'Zainab Bello',
            'guest_email' => 'zainab@example.com',
            'check_in' => now()->addDays(4)->toDateString(),
            'check_out' => now()->addDays(6)->toDateString(),
            'guests' => 1,
        ]);

        $booking = Booking::firstOrFail();
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('reservations.update', $booking), ['status' => 'confirmed'])
            ->assertRedirect();

        $this->assertSame('confirmed', $booking->fresh()->status);

        $this->actingAs($admin)
            ->delete(route('reservations.destroy', $booking))
            ->assertRedirect();

        $this->assertDatabaseMissing('bookings', ['id' => $booking->id]);
    }
}
