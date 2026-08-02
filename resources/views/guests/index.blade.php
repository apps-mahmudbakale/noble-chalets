<x-layout title="Guest Directory" subtitle="VIP profiles, CRM history, preferences & loyalty tracking for Noble Chalets clientele">
    <div class="space-y-6">

        {{-- Summary Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow text-center">
                <span class="font-['Geist'] text-3xl font-extrabold text-[#004ac6]">248</span>
                <p class="text-xs text-slate-500 mt-1 font-medium">Total Guests (YTD)</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow text-center">
                <span class="font-['Geist'] text-3xl font-extrabold text-[#0b1c30]">64</span>
                <p class="text-xs text-slate-500 mt-1 font-medium">VIP / Repeat Guests</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow text-center">
                <span class="font-['Geist'] text-3xl font-extrabold text-[#10B981]">12</span>
                <p class="text-xs text-slate-500 mt-1 font-medium">Currently In-House</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow text-center">
                <span class="font-['Geist'] text-3xl font-extrabold text-[#F59E0B]">4.92</span>
                <p class="text-xs text-slate-500 mt-1 font-medium">Avg Guest Rating</p>
            </div>
        </div>

        {{-- Guest Directory Table --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center gap-4 justify-between">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">VIP Guest Profiles</h3>
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <input type="text" placeholder="Search guests..." class="pl-8 pr-4 py-2 text-xs border border-[#E2E8F0] rounded-lg focus:outline-none focus:border-[#004ac6] bg-[#f8f9ff] text-[#0b1c30] w-52">
                        <svg class="absolute left-2.5 top-2.5 w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <button class="px-3 py-2 bg-[#004ac6] text-white text-xs font-['Geist'] font-semibold rounded-lg hover:bg-[#2563eb] transition-colors">+ Add Guest</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Guest</th>
                            <th class="py-3 px-4">Nationality</th>
                            <th class="py-3 px-4">Preferred Chalet</th>
                            <th class="py-3 px-4">Total Stays</th>
                            <th class="py-3 px-4">Lifetime Spend</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @php
                        $guests = [
                            ['initials' => 'AS', 'name' => 'Lord Alexander Sterling', 'title' => 'Returning Guest', 'nat' => '🇬🇧 United Kingdom', 'chalet' => 'Grand Matterhorn Suite', 'stays' => 14, 'spend' => 'CHF 412,800', 'status' => 'In-House', 'stype' => 'success'],
                            ['initials' => 'ER', 'name' => 'Dr. Elena Rostova', 'title' => 'VIP Client', 'nat' => '🇷🇺 Russia', 'chalet' => 'Verbier Alpine Sanctuary', 'stays' => 9, 'spend' => 'CHF 220,500', 'status' => 'Arriving Today', 'stype' => 'info'],
                            ['initials' => 'MV', 'name' => 'Marcus & Sophie Vance', 'title' => 'Anniversary Stay', 'nat' => '🇺🇸 United States', 'chalet' => 'St. Moritz Royal Penthouse', 'stays' => 5, 'spend' => 'CHF 261,000', 'status' => 'Confirmed', 'stype' => 'warning'],
                            ['initials' => 'HK', 'name' => 'Sheikh Hassan Al-Khatib', 'title' => 'Diamond Member', 'nat' => '🇦🇪 UAE', 'chalet' => 'Gstaad Heritage Chalet', 'stays' => 22, 'spend' => 'CHF 1.2M', 'status' => 'In-House', 'stype' => 'success'],
                            ['initials' => 'LB', 'name' => 'Lena Brandt-Fischer', 'title' => 'Corporate Guest', 'nat' => '🇩🇪 Germany', 'chalet' => 'Zermatt Peak Premium', 'stays' => 3, 'spend' => 'CHF 84,300', 'status' => 'Checked Out', 'stype' => 'neutral'],
                            ['initials' => 'JM', 'name' => 'Jean-Pierre Moreau', 'title' => 'Returning Guest', 'nat' => '🇫🇷 France', 'chalet' => 'Courchevel Summit Retreat', 'stays' => 7, 'spend' => 'CHF 168,000', 'status' => 'Confirmed', 'stype' => 'warning'],
                        ];
                        $stypeMap = ['success' => 'bg-[#d1fae5] text-[#065f46]', 'info' => 'bg-[#e5eeff] text-[#004ac6]', 'warning' => 'bg-[#fef3c7] text-[#92400e]', 'neutral' => 'bg-slate-100 text-slate-600'];
                        @endphp

                        @foreach($guests as $g)
                        <tr class="hover:bg-[#f8fafc] transition-colors group">
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#004ac6] text-white font-['Geist'] font-bold text-xs flex items-center justify-center shrink-0">{{ $g['initials'] }}</div>
                                    <div>
                                        <p class="font-semibold text-[#0b1c30]">{{ $g['name'] }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $g['title'] }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $g['nat'] }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $g['chalet'] }}</td>
                            <td class="py-3.5 px-4 font-['Geist'] font-bold text-[#0b1c30]">{{ $g['stays'] }}</td>
                            <td class="py-3.5 px-4 font-['Geist'] font-bold text-[#004ac6]">{{ $g['spend'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ $stypeMap[$g['stype']] }}">{{ $g['status'] }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <button class="text-[11px] text-[#004ac6] font-semibold hover:underline opacity-0 group-hover:opacity-100 transition-opacity">View Profile →</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Guest Preferences & Amenities Section --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30] mb-4">Common VIP Preferences</h3>
                <ul class="space-y-3">
                    @php
                    $prefs = [
                        ['icon' => '🍾', 'label' => 'Vintage Champagne on arrival', 'pct' => '87%'],
                        ['icon' => '🚁', 'label' => 'Helicopter airport transfer', 'pct' => '63%'],
                        ['icon' => '🐕', 'label' => 'Pet-friendly accommodation', 'pct' => '41%'],
                        ['icon' => '🧑‍🍳', 'label' => 'Personal chef & tasting menus', 'pct' => '78%'],
                        ['icon' => '❄️', 'label' => 'Daily ski/snowboard equipment prep', 'pct' => '91%'],
                        ['icon' => '💆', 'label' => 'In-chalet spa & massage services', 'pct' => '74%'],
                    ];
                    @endphp
                    @foreach($prefs as $p)
                    <li class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-3">
                            <span class="text-base">{{ $p['icon'] }}</span>
                            <span class="text-slate-600">{{ $p['label'] }}</span>
                        </div>
                        <span class="font-['Geist'] font-bold text-[#004ac6]">{{ $p['pct'] }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="bg-[#0A2540] rounded-xl p-6 text-white">
                <h3 class="font-['Geist'] text-base font-bold mb-1">Top Spenders — YTD 2026</h3>
                <p class="text-xs text-slate-300 mb-5">Ranked by total lifetime value to Noble Chalets</p>
                <div class="space-y-4">
                    @php
                    $top = [
                        ['rank' => 1, 'name' => 'Sheikh Hassan Al-Khatib', 'spend' => 'CHF 1.2M', 'color' => 'text-[#F59E0B]'],
                        ['rank' => 2, 'name' => 'Lord Alexander Sterling', 'spend' => 'CHF 412K', 'color' => 'text-slate-300'],
                        ['rank' => 3, 'name' => 'Marcus & Sophie Vance', 'spend' => 'CHF 261K', 'color' => 'text-[#b45309]'],
                        ['rank' => 4, 'name' => 'Dr. Elena Rostova', 'spend' => 'CHF 220K', 'color' => 'text-slate-400'],
                        ['rank' => 5, 'name' => 'Jean-Pierre Moreau', 'spend' => 'CHF 168K', 'color' => 'text-slate-400'],
                    ];
                    @endphp
                    @foreach($top as $t)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="font-['Geist'] text-lg font-extrabold {{ $t['color'] }}">#{{ $t['rank'] }}</span>
                            <span class="text-sm text-white font-medium">{{ $t['name'] }}</span>
                        </div>
                        <span class="font-['Geist'] text-sm font-bold text-[#39b8fd]">{{ $t['spend'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layout>
