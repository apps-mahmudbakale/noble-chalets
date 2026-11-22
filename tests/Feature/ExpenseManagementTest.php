<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExpenseManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_delete_an_expense(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/expenses')->assertOk();
        $this->actingAs($admin)->get('/expenses/create')->assertOk();

        $this->actingAs($admin)->post('/expenses', [
            'title' => 'New fireplace installation',
            'category' => 'Maintenance',
            'amount' => 2500,
            'currency' => 'NGN',
            'expense_date' => '2026-11-20',
            'vendor' => 'Alpine Works',
            'status' => 'pending',
            'notes' => 'Chalet 102',
        ])->assertRedirect(route('expenses.index'));

        $expense = Expense::where('title', 'New fireplace installation')->firstOrFail();
        $this->assertEquals(2500, $expense->amount);
        $this->assertSame('pending', $expense->status);

        $this->actingAs($admin)->get(route('expenses.edit', $expense))->assertOk();

        $this->actingAs($admin)->put(route('expenses.update', $expense), [
            'title' => 'Fireplace installation',
            'category' => 'Maintenance',
            'amount' => 2750,
            'currency' => 'NGN',
            'expense_date' => '2026-11-21',
            'status' => 'paid',
        ])->assertRedirect(route('expenses.index'));

        $expense->refresh();
        $this->assertSame('Fireplace installation', $expense->title);
        $this->assertEquals(2750, $expense->amount);
        $this->assertSame('paid', $expense->status);

        $this->actingAs($admin)->delete(route('expenses.destroy', $expense))
            ->assertRedirect(route('expenses.index'));

        $this->assertDatabaseMissing('expenses', ['id' => $expense->id]);
    }

    public function test_expense_index_can_be_filtered(): void
    {
        $admin = User::factory()->admin()->create();

        Expense::create([
            'title' => 'Paid item', 'category' => 'Utilities', 'amount' => 100,
            'currency' => 'NGN', 'expense_date' => '2026-11-01', 'status' => 'paid',
        ]);
        Expense::create([
            'title' => 'Overdue item', 'category' => 'Marketing', 'amount' => 200,
            'currency' => 'NGN', 'expense_date' => '2026-11-02', 'status' => 'overdue',
        ]);

        $this->actingAs($admin)->get('/expenses?status=overdue')
            ->assertOk()
            ->assertSee('Overdue item')
            ->assertDontSee('Paid item');
    }

    public function test_expense_creation_validates_required_fields(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post('/expenses', [])
            ->assertSessionHasErrors(['title', 'category', 'amount', 'expense_date', 'status']);
    }
}
