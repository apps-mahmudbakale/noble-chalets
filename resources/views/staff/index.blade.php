<x-layout title="Staff Roster & Schedule" subtitle="Employee shifts, department assignments, duty status & performance metrics">
    <div class="space-y-6">

        {{-- Stats Bar --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">On Duty Today</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#004ac6]">22 Staff</span>
                <p class="text-xs text-slate-400 mt-1">All departments active</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-[#10B981] uppercase tracking-wider mb-1">Housekeeping</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#10B981]">8 On Shift</span>
                <p class="text-xs text-slate-400 mt-1">6 chalets assigned</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-[#F59E0B] uppercase tracking-wider mb-1">Chefs & Butlers</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#F59E0B]">6 On Shift</span>
                <p class="text-xs text-slate-400 mt-1">Dinner service at 19:00</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Maintenance & Ski</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-slate-700">8 On Shift</span>
                <p class="text-xs text-slate-400 mt-1">2 open tickets active</p>
            </div>
        </div>

        {{-- Staff Directory Table --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Today's Active Roster</h3>
                <div class="flex items-center gap-3">
                    <select class="px-3 py-2 text-xs border border-[#E2E8F0] rounded-lg focus:outline-none bg-[#f8f9ff] text-slate-600">
                        <option>All Departments</option>
                        <option>Housekeeping</option>
                        <option>Culinary</option>
                        <option>Maintenance</option>
                        <option>Front Desk</option>
                    </select>
                    <button class="px-3 py-2 bg-[#004ac6] text-white text-xs font-['Geist'] font-semibold rounded-lg hover:bg-[#2563eb]">+ Add Staff</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Staff Member</th>
                            <th class="py-3 px-4">Role & Department</th>
                            <th class="py-3 px-4">Current Shift</th>
                            <th class="py-3 px-4">Assigned Location</th>
                            <th class="py-3 px-4">Performance</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @php
                        $staff = [
                            ['initials' => 'MB', 'name' => 'Mahmud Bakale', 'role' => 'General Manager', 'dept' => 'Executive', 'shift' => '08:00 – 18:00', 'loc' => 'Resort HQ', 'rating' => '★★★★★', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'JL', 'name' => 'Chef Jean-Pierre Laurent', 'role' => 'Head Executive Chef', 'dept' => 'Culinary', 'shift' => '12:00 – 22:00', 'loc' => 'Matterhorn Kitchen', 'rating' => '★★★★★', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'SK', 'name' => 'Stefan Keller', 'role' => 'HVAC & Facilities Lead', 'dept' => 'Maintenance', 'shift' => '07:00 – 15:00', 'loc' => 'Penthouse 201 Spa', 'rating' => '★★★★☆', 'status' => 'On Task', 'stype' => 'warning'],
                            ['initials' => 'AC', 'name' => 'Amélie Chavet', 'role' => 'Head Concierge', 'dept' => 'Front Desk', 'shift' => '08:00 – 18:00', 'loc' => 'Main Lobby', 'rating' => '★★★★★', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'OM', 'name' => 'Olga Marchetti', 'role' => 'Senior Housekeeper', 'dept' => 'Housekeeping', 'shift' => '06:00 – 14:00', 'loc' => 'Chalets 101-106', 'rating' => '★★★★☆', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'DM', 'name' => 'David Miller', 'role' => 'AV & Systems Tech', 'dept' => 'Maintenance', 'shift' => '09:00 – 17:00', 'loc' => 'Chalet 104 Cinema', 'rating' => '★★★☆☆', 'status' => 'On Task', 'stype' => 'warning'],
                            ['initials' => 'FW', 'name' => 'Felix Wagner', 'role' => 'Ski Guide & Instructor', 'dept' => 'Activities', 'shift' => '07:30 – 16:00', 'loc' => 'Zermatt Slopes', 'rating' => '★★★★★', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'CN', 'name' => 'Charlotte Noir', 'role' => 'Spa & Wellness Manager', 'dept' => 'Wellness', 'shift' => '10:00 – 20:00', 'loc' => 'Verbier Spa Suite', 'rating' => '★★★★★', 'status' => 'Active', 'stype' => 'success'],
                            ['initials' => 'RB', 'name' => 'Roberto Bianchi', 'role' => 'Night Security', 'dept' => 'Security', 'shift' => '22:00 – 06:00', 'loc' => 'All Chalets', 'rating' => '★★★★☆', 'status' => 'Off Shift', 'stype' => 'neutral'],
                        ];
                        $stMap = ['success' => 'bg-[#d1fae5] text-[#065f46]', 'warning' => 'bg-[#fef3c7] text-[#92400e]', 'neutral' => 'bg-slate-100 text-slate-500'];
                        @endphp

                        @foreach($staff as $s)
                        <tr class="hover:bg-[#f8fafc] transition-colors">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#0A2540] text-white font-['Geist'] font-bold text-xs flex items-center justify-center">{{ $s['initials'] }}</div>
                                    <div>
                                        <p class="font-semibold text-[#0b1c30]">{{ $s['name'] }}</p>
                                        <p class="text-[11px] text-[#004ac6]">{{ $s['dept'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $s['role'] }}</td>
                            <td class="py-3.5 px-4 font-['Geist'] font-semibold text-[#0b1c30]">{{ $s['shift'] }}</td>
                            <td class="py-3.5 px-4 text-[#004ac6] font-medium">{{ $s['loc'] }}</td>
                            <td class="py-3.5 px-4 text-[#F59E0B] tracking-wide text-sm">{{ $s['rating'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $stMap[$s['stype']] }}">{{ $s['status'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Department Summary + Schedule Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-[#0A2540] rounded-xl p-6 text-white">
                <h3 class="font-['Geist'] text-sm font-bold mb-1">Shift Coverage Overview</h3>
                <p class="text-xs text-slate-400 mb-5">Today — July 30, 2026</p>
                <div class="space-y-3">
                    @php
                    $depts = [
                        ['name' => 'Housekeeping', 'on' => 8, 'total' => 10, 'color' => '#10B981'],
                        ['name' => 'Culinary & Food', 'on' => 6, 'total' => 7, 'color' => '#F59E0B'],
                        ['name' => 'Maintenance', 'on' => 4, 'total' => 5, 'color' => '#2563eb'],
                        ['name' => 'Concierge & FD', 'on' => 3, 'total' => 4, 'color' => '#39b8fd'],
                        ['name' => 'Security', 'on' => 1, 'total' => 3, 'color' => '#EF4444'],
                    ];
                    @endphp
                    @foreach($depts as $d)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-slate-300">{{ $d['name'] }}</span>
                            <span class="font-bold" style="color: {{ $d['color'] }}">{{ $d['on'] }}/{{ $d['total'] }}</span>
                        </div>
                        <div class="w-full bg-[#153860] rounded-full h-1.5">
                            <div class="h-1.5 rounded-full" style="width: {{ round($d['on']/$d['total']*100) }}%; background-color: {{ $d['color'] }};"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="md:col-span-2 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30] mb-4">Upcoming Events & Special Coverage</h3>
                <div class="space-y-3">
                    @php
                    $events = [
                        ['date' => 'Today 19:00', 'label' => 'Private 7-course dinner — Grand Matterhorn Suite', 'dept' => 'Culinary', 'color' => 'bg-[#fef3c7] text-[#92400e]'],
                        ['date' => 'Today 20:30', 'label' => 'Helipad arrival transfer — Sheikh Al-Khatib (Gstaad)', 'dept' => 'Security', 'color' => 'bg-[#e5eeff] text-[#004ac6]'],
                        ['date' => 'Aug 1 06:30', 'label' => 'Deep clean turnover — Verbier Alpine Sanctuary', 'dept' => 'Housekeeping', 'color' => 'bg-[#d1fae5] text-[#065f46]'],
                        ['date' => 'Aug 2 09:00', 'label' => 'HVAC quarterly inspection — all chalets', 'dept' => 'Maintenance', 'color' => 'bg-slate-100 text-slate-600'],
                        ['date' => 'Aug 4 14:00', 'label' => 'VIP check-out — Lord Sterling (Grand Matterhorn)', 'dept' => 'Concierge', 'color' => 'bg-[#e5eeff] text-[#004ac6]'],
                    ];
                    @endphp
                    @foreach($events as $e)
                    <div class="flex items-start gap-3 p-3 rounded-lg border border-[#E2E8F0] hover:border-[#004ac6] transition-colors">
                        <div class="text-right shrink-0 w-24">
                            <span class="text-[11px] font-bold text-[#004ac6] font-['Geist']">{{ $e['date'] }}</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs font-semibold text-[#0b1c30]">{{ $e['label'] }}</p>
                        </div>
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded-full shrink-0 {{ $e['color'] }}">{{ $e['dept'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</x-layout>
