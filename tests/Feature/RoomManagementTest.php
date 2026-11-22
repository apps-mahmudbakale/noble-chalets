<?php

namespace Tests\Feature;

use App\Models\Suite;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_room(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/rooms')->assertOk();
        $this->actingAs($admin)->get('/rooms/create')->assertOk();

        $this->actingAs($admin)->post('/rooms', [
            'name' => 'Test Alpine Chalet',
            'slug' => 'test-alpine-chalet',
            'tagline' => 'FROM ₦150,000/NT',
            'price_per_night' => 100,
            'currency' => 'NGN',
            'image_url' => 'https://example.com/chalet.jpg',
            'description' => 'A cosy test chalet.',
            'features' => 'WiFi, Fireplace',
            'bedrooms' => 2,
            'max_guests' => 4,
            'is_available' => 1,
            'sort_order' => 9,
        ])->assertRedirect(route('rooms.index'));

        $room = Suite::where('slug', 'test-alpine-chalet')->firstOrFail();
        $this->assertCount(2, $room->features);
        $this->assertTrue($room->is_available);
        $this->assertEquals(100, $room->price_per_night);

        $this->actingAs($admin)->get(route('rooms.edit', $room))
            ->assertOk()
            ->assertSee('WiFi, Fireplace');

        $this->actingAs($admin)->put(route('rooms.update', $room), [
            'name' => 'Updated Alpine Chalet',
            'slug' => 'test-alpine-chalet',
            'price_per_night' => 150,
            'currency' => 'NGN',
            'image_url' => 'https://example.com/chalet.jpg',
            'bedrooms' => 3,
            'max_guests' => 6,
            'is_available' => 0,
            'sort_order' => 9,
        ])->assertRedirect(route('rooms.index'));

        $room->refresh();
        $this->assertSame('Updated Alpine Chalet', $room->name);
        $this->assertFalse($room->is_available);
        $this->assertEmpty($room->features);

        $this->actingAs($admin)->delete(route('rooms.destroy', $room))
            ->assertRedirect(route('rooms.index'));

        $this->assertDatabaseMissing('suites', ['id' => $room->id]);
    }

    public function test_room_creation_validates_required_fields(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/rooms', [])
            ->assertSessionHasErrors(['name', 'slug', 'price_per_night', 'image_url']);
    }
}
