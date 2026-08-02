<x-layout title="Maintenance Management" subtitle="Property equipment tickets, HVAC, spa heating & repair logs">
    <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <x-stat-card title="Open Maintenance Tickets" value="2 Tickets" subtitle="1 High priority" />
            <x-stat-card title="Avg. Repair Resolution Time" value="1.8 Hours" subtitle="Last 30 days" />
            <x-stat-card title="Preventative Inspections" value="100% Passed" subtitle="Boilers & Helipad lights" />
        </div>

        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="font-['Geist'] font-bold text-sm text-[#0b1c30]">Active Maintenance Log</h3>
                <button class="px-3 py-1.5 bg-[#004ac6] text-white font-['Geist'] text-xs font-semibold rounded-lg">+ New Issue Ticket</button>
            </div>

            <table class="w-full text-left text-xs">
                <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4">Ticket ID</th>
                        <th class="py-3 px-4">Chalet / Facility</th>
                        <th class="py-3 px-4">Issue Description</th>
                        <th class="py-3 px-4">Technician</th>
                        <th class="py-3 px-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    <tr>
                        <td class="py-3.5 px-4 font-mono font-bold text-[#004ac6]">#MNT-8042</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0b1c30]">Penthouse 201 Spa</td>
                        <td class="py-3.5 px-4 text-slate-600">Infinity Pool Water Heating Thermostat Calibration</td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">Stefan Keller (HVAC Lead)</td>
                        <td class="py-3.5 px-4"><x-badge type="warning">In Progress</x-badge></td>
                    </tr>
                    <tr>
                        <td class="py-3.5 px-4 font-mono font-bold text-[#004ac6]">#MNT-8039</td>
                        <td class="py-3.5 px-4 font-semibold text-[#0b1c30]">Chalet 104 Cinema</td>
                        <td class="py-3.5 px-4 text-slate-600">4K Projector Lamp Replacement</td>
                        <td class="py-3.5 px-4 font-medium text-slate-700">David Miller</td>
                        <td class="py-3.5 px-4"><x-badge type="success">Resolved Today</x-badge></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
