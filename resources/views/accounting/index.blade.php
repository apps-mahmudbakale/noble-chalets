<x-layout title="Accounting & Finance" subtitle="Financial ledgers, chalet invoicing, ADR metrics and payouts">
    <div class="space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <x-stat-card title="Gross Monthly Revenue" value="CHF 482,000" change="18.2%" :positive="true" />
            <x-stat-card title="Average Daily Rate (ADR)" value="CHF 4,120" change="5.4%" :positive="true" />
            <x-stat-card title="RevPAR" value="CHF 3,880" change="8.1%" :positive="true" />
            <x-stat-card title="Pending Invoices" value="CHF 34,200" subtitle="2 Corporate ledger accounts" />
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
            <h3 class="font-['Geist'] text-lg font-bold text-[#0b1c30] mb-4">Financial Ledger & Invoices</h3>
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-y border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4">Invoice #</th>
                        <th class="py-3 px-4">Guest / Account</th>
                        <th class="py-3 px-4">Stay Dates</th>
                        <th class="py-3 px-4">Payment Method</th>
                        <th class="py-3 px-4">Total Amount</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    <tr>
                        <td class="py-3.5 px-4 font-mono text-[#004ac6] font-bold">#INV-2026-0881</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0b1c30]">Lord Alexander Sterling</td>
                        <td class="py-3.5 px-4 text-slate-500">Jul 28 - Aug 04</td>
                        <td class="py-3.5 px-4 text-slate-600">Amex Centurion (*9012)</td>
                        <td class="py-3.5 px-4 font-['Geist'] font-bold text-[#0b1c30]">CHF 29,400</td>
                        <td class="py-3.5 px-4"><x-badge type="success">Settled</x-badge></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-mono text-[#004ac6] font-bold">#INV-2026-0882</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0b1c30]">Dr. Elena Rostova</td>
                        <td class="py-3.5 px-4 text-slate-500">Jul 30 - Aug 06</td>
                        <td class="py-3.5 px-4 text-slate-600">Wire Transfer (UBS CH)</td>
                        <td class="py-3.5 px-4 font-['Geist'] font-bold text-[#0b1c30]">CHF 24,500</td>
                        <td class="py-3.5 px-4"><x-badge type="info">Verified</x-badge></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
