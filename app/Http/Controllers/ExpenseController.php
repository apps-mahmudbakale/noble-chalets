<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $expenses = Expense::query()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->input('category')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $all = Expense::all();
        $stats = [
            'count' => $all->count(),
            'total' => $all->sum('amount'),
            'paid' => $all->where('status', 'paid')->sum('amount'),
            'pending' => $all->where('status', 'pending')->sum('amount'),
            'overdue' => $all->where('status', 'overdue')->sum('amount'),
        ];

        return view('expenses.index', compact('expenses', 'stats'));
    }

    public function create(): View
    {
        return view('expenses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Expense::create($this->validatedData($request));

        return redirect()->route('expenses.index')->with('status', 'Expense recorded successfully.');
    }

    public function edit(Expense $expense): View
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validatedData($request));

        return redirect()->route('expenses.index')->with('status', 'Expense updated successfully.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('status', 'Expense deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:'.implode(',', Expense::CATEGORIES)],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'max:10'],
            'expense_date' => ['required', 'date'],
            'vendor' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:'.implode(',', Expense::STATUSES)],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
