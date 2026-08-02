<x-layout title="Reservation Calendar" subtitle="Interactive booking grid and Gantt schedule for Noble Chalets">
    <div class="space-y-6">
        <!-- Controls & Filter Toolbar -->
        <div class="bg-white rounded-xl p-4 border border-[#E2E8F0] subtle-shadow flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3 w-full sm:w-auto">
                <button class="px-3 py-1.5 bg-[#004ac6] text-white font-['Geist'] text-xs font-semibold rounded-lg">Month View</button>
                <button class="px-3 py-1.5 bg-[#f8f9ff] text-slate-600 hover:bg-[#e5eeff] font-['Geist'] text-xs font-semibold rounded-lg border border-[#E2E8F0]">Timeline (Gantt)</button>
                <button class="px-3 py-1.5 bg-[#f8f9ff] text-slate-600 hover:bg-[#e5eeff] font-['Geist'] text-xs font-semibold rounded-lg border border-[#E2E8F0]">List View</button>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                <span class="text-xs font-semibold text-slate-500 font-['Geist']">August 2026</span>
                <div class="flex items-center border border-[#E2E8F0] rounded-lg overflow-hidden bg-[#f8f9ff]">
                    <button class="p-1.5 text-slate-600 hover:bg-[#e5eeff]">←</button>
                    <button class="p-1.5 text-slate-600 hover:bg-[#e5eeff] border-l border-[#E2E8F0]">Today</button>
                    <button class="p-1.5 text-slate-600 hover:bg-[#e5eeff] border-l border-[#E2E8F0]">→</button>
                </div>
            </div>
        </div>

        <!-- Reservation Gantt Schedule Table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] flex items-center justify-between bg-[#f8f9ff]">
                <h3 class="font-['Geist'] font-bold text-sm text-[#0b1c30]">Alpine Chalets Timeline (Aug 01 - Aug 10)</h3>
                <span class="text-xs text-slate-500">18 Chalets • 100% Data Synced</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead class="bg-[#f8f9ff] text-slate-600 font-['Geist'] border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4 w-48 font-bold border-r border-[#E2E8F0] bg-white sticky left-0 z-10">Chalet Name</th>
                            <th class="py-3 px-2 text-center w-24">Aug 01 (Fri)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 02 (Sat)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 03 (Sun)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 04 (Mon)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 05 (Tue)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 06 (Wed)</th>
                            <th class="py-3 px-2 text-center w-24">Aug 07 (Thu)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        <!-- Row 1 -->
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[#0b1c30] border-r border-[#E2E8F0] bg-white sticky left-0 z-10">
                                Matterhorn Suite 101
                            </td>
                            <td colspan="4" class="p-1">
                                <div class="bg-[#2563eb] text-white p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs flex items-center justify-between">
                                    <span>Lord Sterling (Checked In)</span>
                                    <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">CHF 29.4k</span>
                                </div>
                            </td>
                            <td colspan="3" class="p-1">
                                <div class="bg-[#10B981] text-white p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs flex items-center justify-between">
                                    <span>Sir Jonathan Vance</span>
                                    <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">Confirmed</span>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[#0b1c30] border-r border-[#E2E8F0] bg-white sticky left-0 z-10">
                                Verbier Chalet 102
                            </td>
                            <td colspan="6" class="p-1">
                                <div class="bg-[#004ac6] text-white p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs flex items-center justify-between">
                                    <span>Dr. Elena Rostova & Family</span>
                                    <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">VIP Guest</span>
                                </div>
                            </td>
                            <td class="p-1 text-center text-slate-400 font-medium">Available</td>
                        </tr>

                        <!-- Row 3 -->
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[#0b1c30] border-r border-[#E2E8F0] bg-white sticky left-0 z-10">
                                St. Moritz Penthouse 201
                            </td>
                            <td colspan="2" class="p-1">
                                <div class="bg-[#F59E0B] text-slate-900 p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs">
                                    Deep Housekeeping Cleaning
                                </div>
                            </td>
                            <td colspan="5" class="p-1">
                                <div class="bg-[#2563eb] text-white p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs flex items-center justify-between">
                                    <span>Marcus & Sophie Vance</span>
                                    <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">CHF 52.2k</span>
                                </div>
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr>
                            <td class="py-3 px-4 font-semibold text-[#0b1c30] border-r border-[#E2E8F0] bg-white sticky left-0 z-10">
                                Eiger Alpine Lodge 202
                            </td>
                            <td colspan="7" class="p-1">
                                <div class="bg-[#004ac6] text-white p-2 rounded-lg font-['Geist'] text-xs font-semibold shadow-xs flex items-center justify-between">
                                    <span>Global Tech Summit Delegation</span>
                                    <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">Block Booking</span>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
