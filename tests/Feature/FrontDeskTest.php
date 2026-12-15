<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Suite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontDeskTest extends TestCase
{
    use RefreshDatabase;

    private function suite(): Suite
    {
        return Suite::create([
            'name' => 'Front Desk Suite',
            'slug' => 'front-desk-suite',
            'price_per_night' => 100000,
            'currency' => 'NGN',
            'image_url' => 'https://example.com/suite.jpg',
            'features' => [],
            'bedrooms' => 1,
            'max_guests' => 2,
            'is_available' => true,
            'sort_order' => 1,
        ]);
    }

    private function booking(Suite $suite, string $status, string $checkIn, string $checkOut, string $name = 'Ada Okafor'): Booking
    {
        return Booking::create([
            'reference' => 'NC-'.strtoupper(substr(md5($name.$checkIn), 0, 8)),
            'suite_id' => $suite->id,
            'guest_name' => $name,
            'guest_email' => 'guest@example.com',
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests' => 1,
            'total_amount' => 200000,
            'currency' => 'NGN',
            'status' => $status,
        ]);
    }

    public function test_front_desk_shows_confirmed_arrivals_and_due_checkouts(): void
    {
        $suite = $this->suite();
        $arrival = $this->booking($suite, 'confirmed', now()->toDateString(), now()->addDays(2)->toDateString(), 'Arriving Ada');
        $dueOut = $this->booking($suite, 'checked_in', now()->subDay()->toDateString(), now()->toDateString(), 'Leaving Lena');

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('front-desk'))
            ->assertOk()
            ->assertSee('Front Desk')
            ->assertSee('Arriving Ada')
            ->assertSee('Leaving Lena')
            ->assertSee('Check In')
            ->assertSee('Check Out');

        $this->assertTrue($arrival->fresh()->status === 'confirmed');
        $this->assertTrue($dueOut->fresh()->status === 'checked_in');
    }

    public function test_admin_can_check_in_a_confirmed_booking(): void
    {
        $booking = $this->booking($this->suite(), 'confirmed', now()->toDateString(), now()->addDays(2)->toDateString());

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reservations.check-in', $booking))
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame('checked_in', $booking->status);
        $this->assertNotNull($booking->checked_in_at);
        $this->assertNull($booking->checked_out_at);
    }

    public function test_admin_can_check_out_a_checked_in_booking(): void
    {
        $booking = $this->booking($this->suite(), 'checked_in', now()->subDay()->toDateString(), now()->toDateString());

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reservations.check-out', $booking))
            ->assertRedirect();

        $booking->refresh();
        $this->assertSame('checked_out', $booking->status);
        $this->assertNotNull($booking->checked_out_at);
    }

    public function test_pending_booking_cannot_be_checked_in(): void
    {
        $booking = $this->booking($this->suite(), 'pending', now()->toDateString(), now()->addDays(2)->toDateString());

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reservations.check-in', $booking))
            ->assertRedirect()
            ->assertSessionHas('error', 'Only confirmed bookings can be checked in.');

        $this->assertSame('pending', $booking->fresh()->status);
    }
}
