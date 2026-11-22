<x-layout title="Expense Management" subtitle="Track property expenses, categories and payment status">
    <div class="space-y-6">
        <!-- Summary -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-slate-500 uppercase block font-['Geist'] mb-1">Total Recorded</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#0b1c30]">{{ number_format($stats['total'], 2) }}</span>
                <span class="text-[11px] text-slate-400">{{ $stats['count'] }} entries</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#10B981] uppercase block font-['Geist'] mb-1">Paid</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#10B981]">{{ number_format($stats['paid'], 2) }}</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#F59E0B] uppercase block font-['Geist'] mb-1">Pending</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#F59E0B]">{{ number_format($stats['pending'], 2) }}</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#EF4444] uppercase block font-['Geist'] mb-1">Overdue</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#EF4444]">{{ number_format($stats['overdue'], 2) }}</span>
            </div>
        </div>

        <!-- Expense ledger -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Expense Ledger</h3>
                    <p class="text-xs text-slate-500 mt-0.5">All amounts in NGN (₦)</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <form method="GET" action="{{ route('expenses.index') }}" class="flex items-center gap-2">
                        <select name="category" class="px-3 py-2 text-xs border border-[#E2E8F0] rounded-lg bg-[#f8f9ff] text-slate-600 focus:outline-none">
                            <option value="">All Categories</option>
                            @foreach(\App\Models\Expense::CATEGORIES as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                        <select name="status" class="px-3 py-2 text-xs border border-[#E2E8F0] rounded-lg bg-[#f8f9ff] text-slate-600 focus:outline-none">
                            <option value="">All Statuses</option>
                            @foreach(\App\Models\Expense::STATUSES as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="px-3 py-2 bg-[#eff4ff] text-[#004ac6] text-xs font-semibold rounded-lg hover:bg-[#dbe1ff]">Filter</button>
                        @if(request()->hasAny(['category', 'status']))
                            <a href="{{ route('expenses.index') }}" class="px-2 py-2 text-xs text-slate-500 hover:text-[#004ac6]">Clear</a>
                        @endif
                    </form>
                    <a href="{{ route('expenses.create') }}" class="px-3.5 py-2 bg-[#004ac6] text-white text-xs font-['Geist'] font-semibold rounded-lg hover:bg-[#2563eb] transition-colors text-center">
                        + Record Expense
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Date</th>
                            <th class="py-3 px-4">Expense</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Amount</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse($expenses as $expense)
                            <tr class="hover:bg-[#f8fafc] transition-colors">
                                <td class="py-3 px-4 text-slate-600 whitespace-nowrap">{{ $expense->expense_date->format('M d, Y') }}</td>
                                <td class="py-3 px-4">
                                    <p class="font-semibold text-[#0b1c30]">{{ $expense->title }}</p>
                                    <p class="text-[11px] text-slate-500">{{ $expense->vendor ?? '—' }}</p>
                                </td>
                                <td class="py-3 px-4 text-slate-600">{{ $expense->category }}</td>
                                <td class="py-3 px-4">
                                    <x-badge :type="match($expense->status) { 'paid' => 'success', 'pending' => 'warning', default => 'danger' }">
                                        {{ ucfirst($expense->status) }}
                                    </x-badge>
                                </td>
                                <td class="py-3 px-4 text-right font-['Geist'] font-bold text-[#0b1c30] whitespace-nowrap">
                                    {{ \App\Models\Suite::money($expense->amount, $expense->currency) }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('expenses.edit', $expense) }}" class="px-2.5 py-1 rounded-lg bg-[#eff4ff] text-[#004ac6] font-semibold hover:bg-[#dbe1ff]">Edit</a>
                                        <form method="POST" action="{{ route('expenses.destroy', $expense) }}" onsubmit="return confirm('Delete this expense? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#fef2f2] text-[#b91c1c] font-semibold hover:bg-[#fee2e2]">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 px-4 text-center text-slate-500">
                                    No expenses found. <a href="{{ route('expenses.create') }}" class="text-[#004ac6] font-semibold hover:underline">Record the first expense</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
