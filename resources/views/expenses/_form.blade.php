@php
    $categoryOptions = array_combine(\App\Models\Expense::CATEGORIES, \App\Models\Expense::CATEGORIES);
    $statusOptions = array_combine(\App\Models\Expense::STATUSES, array_map('ucfirst', \App\Models\Expense::STATUSES));
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <x-field name="title" label="Expense Title" :value="$expense->title ?? null" required />

    <x-select-field name="category" label="Category" :options="$categoryOptions" :value="$expense->category ?? 'Housekeeping'" required />

    <x-field name="amount" label="Amount" type="number" :value="$expense->amount ?? null" required step="0.01" min="0" />

    <x-field name="currency" label="Currency" :value="$expense->currency ?? 'NGN'" required />

    <x-field name="expense_date" label="Expense Date" type="date" :value="isset($expense) && $expense->expense_date ? $expense->expense_date->format('Y-m-d') : old('expense_date', date('Y-m-d'))" required />

    <x-field name="vendor" label="Vendor / Supplier" :value="$expense->vendor ?? null" />

    <x-select-field name="status" label="Payment Status" :options="$statusOptions" :value="$expense->status ?? 'paid'" required />

    <div class="md:col-span-2">
        <x-textarea-field name="notes" label="Notes" :value="$expense->notes ?? null" :rows="3" />
    </div>
</div>
