<?php

namespace Tests\Feature;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StaffManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_a_staff_member(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/staff')->assertOk();
        $this->actingAs($admin)->get('/staff/create')->assertOk();

        $this->actingAs($admin)->post('/staff', [
            'name' => 'Test Housekeeper',
            'role' => 'Housekeeper',
            'department' => 'Housekeeping',
            'email' => 'test.housekeeper@example.com',
            'phone' => '+41 27 000 0010',
            'shift' => '06:00 – 14:00',
            'location' => 'Chalet 101',
            'rating' => 4,
            'status' => 'active',
        ])->assertRedirect(route('staff.index'));

        $member = Staff::where('email', 'test.housekeeper@example.com')->firstOrFail();
        $this->assertSame('TH', $member->initials);

        $this->actingAs($admin)->get(route('staff.edit', $member))->assertOk();

        $this->actingAs($admin)->put(route('staff.update', $member), [
            'name' => 'Senior Housekeeper',
            'role' => 'Lead Housekeeper',
            'department' => 'Housekeeping',
            'email' => 'test.housekeeper@example.com',
            'rating' => 5,
            'status' => 'on_task',
        ])->assertRedirect(route('staff.index'));

        $member->refresh();
        $this->assertSame('Senior Housekeeper', $member->name);
        $this->assertSame('on_task', $member->status);

        $this->actingAs($admin)->delete(route('staff.destroy', $member))
            ->assertRedirect(route('staff.index'));

        $this->assertDatabaseMissing('staff', ['id' => $member->id]);
    }

    public function test_staff_creation_validates_required_fields_and_unique_email(): void
    {
        $admin = User::factory()->admin()->create();
        Staff::create([
            'name' => 'Existing Member',
            'role' => 'Concierge',
            'department' => 'Front Desk',
            'email' => 'existing@example.com',
            'rating' => 5,
            'status' => 'active',
        ]);

        $this->actingAs($admin)->post('/staff', [])
            ->assertSessionHasErrors(['name', 'role', 'department', 'rating', 'status']);

        $this->actingAs($admin)->post('/staff', [
            'name' => 'Duplicate Member',
            'role' => 'Concierge',
            'department' => 'Front Desk',
            'email' => 'existing@example.com',
            'rating' => 5,
            'status' => 'active',
        ])->assertSessionHasErrors('email');
    }
}
