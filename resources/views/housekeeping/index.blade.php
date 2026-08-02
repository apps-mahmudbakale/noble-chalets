<x-layout title="Housekeeping Tasks" subtitle="Daily turnover schedules, room inspection & staff assignments">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white p-4 rounded-xl border border-[#E2E8F0] subtle-shadow">
            <div class="flex items-center gap-2">
                <span class="text-xs font-bold text-slate-700 font-['Geist'] uppercase">Filter Status:</span>
                <span class="px-2.5 py-1 rounded-full bg-[#004ac6] text-white text-xs font-semibold">All Tasks (8)</span>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold hover:bg-slate-200 cursor-pointer">Pending (3)</span>
                <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold hover:bg-slate-200 cursor-pointer">Completed (5)</span>
            </div>
            <button class="px-3.5 py-2 bg-[#2563eb] text-white text-xs font-bold font-['Geist'] rounded-lg shadow-xs">+ Assign Task</button>
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4">Room / Suite</th>
                        <th class="py-3 px-4">Task Type</th>
                        <th class="py-3 px-4">Assigned Housekeeper</th>
                        <th class="py-3 px-4">Priority</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    <tr>
                        <td class="py-3.5 px-4 font-bold text-[#0b1c30]">Chalet 102 (Verbier)</td>
                        <td class="py-3.5 px-4 text-slate-600">Full Turnover & Linen Change</td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">Anna Schneider</td>
                        <td class="py-3.5 px-4"><x-badge type="danger">High Priority</x-badge></td>
                        <td class="py-3.5 px-4"><x-badge type="warning">In Progress</x-badge></td>
                        <td class="py-3.5 px-4 text-right"><button class="px-2.5 py-1 bg-[#10B981] text-white rounded font-bold">Mark Done</button></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-bold text-[#0b1c30]">Penthouse 201 (St. Moritz)</td>
                        <td class="py-3.5 px-4 text-slate-600">Spa & Sauna Sterilization</td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">Lukas Weber</td>
                        <td class="py-3.5 px-4"><x-badge type="info">Medium</x-badge></td>
                        <td class="py-3.5 px-4"><x-badge type="warning">Pending</x-badge></td>
                        <td class="py-3.5 px-4 text-right"><button class="px-2.5 py-1 bg-[#2563eb] text-white rounded font-bold">Start</button></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-bold text-[#0b1c30]">Chalet 101 (Matterhorn)</td>
                        <td class="py-3.5 px-4 text-slate-600">Daily Refresh & Restock</td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">Marie Blanc</td>
                        <td class="py-3.5 px-4"><x-badge type="neutral">Standard</x-badge></td>
                        <td class="py-3.5 px-4"><x-badge type="success">Completed</x-badge></td>
                        <td class="py-3.5 px-4 text-right"><span class="text-slate-400 font-medium">Inspected</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
