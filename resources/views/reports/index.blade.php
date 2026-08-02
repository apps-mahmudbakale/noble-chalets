<x-layout title="Reports & Intelligence" subtitle="Analytical insight, occupancy trends, channel manager distribution & RevPAR forecasting">
    <div class="space-y-6">

        {{-- KPI Summary Row --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">RevPAR (MTD)</p>
                <span class="font-['Geist'] text-3xl font-extrabold text-[#004ac6]">CHF 3,812</span>
                <p class="text-xs text-[#10B981] mt-1 font-semibold">↑ +14.3% vs last month</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Occupancy Rate</p>
                <span class="font-['Geist'] text-3xl font-extrabold text-[#0b1c30]">88.9%</span>
                <p class="text-xs text-[#10B981] mt-1 font-semibold">↑ +3.1% vs target</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">ADR (Avg Daily Rate)</p>
                <span class="font-['Geist'] text-3xl font-extrabold text-[#0b1c30]">CHF 4,290</span>
                <p class="text-xs text-slate-400 mt-1">+8.7% YOY</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Revenue (MTD)</p>
                <span class="font-['Geist'] text-3xl font-extrabold text-[#10B981]">CHF 412K</span>
                <p class="text-xs text-slate-400 mt-1">91% of Q3 target</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Occupancy Bar Chart (CSS visual) --}}
            <div class="lg:col-span-2 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Occupancy by Chalet (July 2026)</h3>
                        <p class="text-xs text-slate-400 mt-0.5">% of nights occupied vs total availability</p>
                    </div>
                    <span class="px-3 py-1 text-xs font-bold rounded-full bg-[#e5eeff] text-[#004ac6]">Live Data</span>
                </div>

                <div class="space-y-3">
                    @php
                    $chalets = [
                        ['name' => 'Grand Matterhorn Suite', 'pct' => 98, 'color' => '#004ac6'],
                        ['name' => 'Verbier Alpine Sanctuary', 'pct' => 94, 'color' => '#2563eb'],
                        ['name' => 'St. Moritz Royal Penthouse', 'pct' => 91, 'color' => '#2563eb'],
                        ['name' => 'Zermatt Peak Premium', 'pct' => 87, 'color' => '#0b1c30'],
                        ['name' => 'Davos Crystal Lodge', 'pct' => 82, 'color' => '#0b1c30'],
                        ['name' => 'Courchevel Summit Retreat', 'pct' => 79, 'color' => '#F59E0B'],
                        ['name' => 'Gstaad Heritage Chalet', 'pct' => 71, 'color' => '#F59E0B'],
                        ['name' => 'Engelberg Private Estate', 'pct' => 65, 'color' => '#EF4444'],
                    ];
                    @endphp

                    @foreach($chalets as $c)
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-600 w-48 shrink-0 truncate">{{ $c['name'] }}</span>
                        <div class="flex-1 bg-[#f8f9ff] rounded-full h-3 border border-[#E2E8F0]">
                            <div class="h-3 rounded-full transition-all" style="width: {{ $c['pct'] }}%; background-color: {{ $c['color'] }}; opacity: 0.85;"></div>
                        </div>
                        <span class="text-xs font-['Geist'] font-bold text-[#0b1c30] w-10 text-right">{{ $c['pct'] }}%</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Channel Distribution --}}
            <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30] mb-5">Booking Channel Mix</h3>

                <div class="space-y-4">
                    @php
                    $channels = [
                        ['name' => 'Direct (noblechalets.ch)', 'pct' => 82, 'rev' => 'CHF 338K', 'color' => '#004ac6'],
                        ['name' => 'Airbnb Luxe', 'pct' => 9, 'rev' => 'CHF 37K', 'color' => '#EF4444'],
                        ['name' => 'Marriott Bonvoy Homes', 'pct' => 6, 'rev' => 'CHF 25K', 'color' => '#F59E0B'],
                        ['name' => 'Corporate B2B', 'pct' => 3, 'rev' => 'CHF 12K', 'color' => '#10B981'],
                    ];
                    @endphp

                    @foreach($channels as $ch)
                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-slate-600 font-medium">{{ $ch['name'] }}</span>
                            <span class="font-['Geist'] font-bold text-[#0b1c30]">{{ $ch['pct'] }}%</span>
                        </div>
                        <div class="w-full bg-[#f8f9ff] rounded-full h-2 border border-[#E2E8F0]">
                            <div class="h-2 rounded-full" style="width: {{ $ch['pct'] }}%; background-color: {{ $ch['color'] }};"></div>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $ch['rev'] }} MTD revenue</p>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-4 border-t border-[#E2E8F0]">
                    <p class="text-xs font-bold text-[#10B981]">✓ Direct booking ratio at historic high</p>
                    <p class="text-[11px] text-slate-400 mt-1">Commission savings of CHF 41,200 vs OTA parity</p>
                </div>
            </div>
        </div>

        {{-- Monthly Revenue Table --}}
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex items-center justify-between">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Monthly Performance Summary — 2026</h3>
                <button class="px-3 py-1.5 border border-[#E2E8F0] text-xs font-semibold text-slate-600 rounded-lg hover:bg-[#f8f9ff] transition-colors">Export CSV</button>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Month</th>
                            <th class="py-3 px-4">Nights Sold</th>
                            <th class="py-3 px-4">Occupancy</th>
                            <th class="py-3 px-4">ADR</th>
                            <th class="py-3 px-4">RevPAR</th>
                            <th class="py-3 px-4">Total Revenue</th>
                            <th class="py-3 px-4">vs Budget</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @php
                        $months = [
                            ['month' => 'January', 'nights' => 486, 'occ' => '88%', 'adr' => 'CHF 4,620', 'revpar' => 'CHF 4,066', 'rev' => 'CHF 448K', 'vs' => '+4.2%', 'ok' => true],
                            ['month' => 'February', 'nights' => 504, 'occ' => '91%', 'adr' => 'CHF 5,100', 'revpar' => 'CHF 4,641', 'rev' => 'CHF 512K', 'vs' => '+9.8%', 'ok' => true],
                            ['month' => 'March', 'nights' => 432, 'occ' => '78%', 'adr' => 'CHF 4,200', 'revpar' => 'CHF 3,276', 'rev' => 'CHF 362K', 'vs' => '-2.1%', 'ok' => false],
                            ['month' => 'April', 'nights' => 378, 'occ' => '68%', 'adr' => 'CHF 3,400', 'revpar' => 'CHF 2,312', 'rev' => 'CHF 256K', 'vs' => '+1.4%', 'ok' => true],
                            ['month' => 'May', 'nights' => 396, 'occ' => '72%', 'adr' => 'CHF 3,650', 'revpar' => 'CHF 2,628', 'rev' => 'CHF 289K', 'vs' => '+5.6%', 'ok' => true],
                            ['month' => 'June', 'nights' => 450, 'occ' => '82%', 'adr' => 'CHF 4,100', 'revpar' => 'CHF 3,362', 'rev' => 'CHF 369K', 'vs' => '+7.2%', 'ok' => true],
                            ['month' => 'July (MTD)', 'nights' => 310, 'occ' => '89%', 'adr' => 'CHF 4,290', 'revpar' => 'CHF 3,818', 'rev' => 'CHF 412K', 'vs' => '+14.3%', 'ok' => true],
                        ];
                        @endphp

                        @foreach($months as $m)
                        <tr class="hover:bg-[#f8fafc] transition-colors">
                            <td class="py-3.5 px-4 font-semibold text-[#0b1c30]">{{ $m['month'] }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $m['nights'] }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $m['occ'] }}</td>
                            <td class="py-3.5 px-4 text-slate-600">{{ $m['adr'] }}</td>
                            <td class="py-3.5 px-4 font-['Geist'] font-semibold text-[#004ac6]">{{ $m['revpar'] }}</td>
                            <td class="py-3.5 px-4 font-['Geist'] font-bold text-[#0b1c30]">{{ $m['rev'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-xs {{ $m['ok'] ? 'text-[#10B981]' : 'text-[#EF4444]' }}">{{ $m['vs'] }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Quick Metrics Row --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <h4 class="font-['Geist'] text-sm font-bold text-[#0b1c30] mb-2">Direct Booking Ratio</h4>
                <span class="font-['Geist'] text-3xl font-bold text-[#004ac6]">82.4%</span>
                <p class="text-xs text-slate-400 mt-1">+6.2% vs OTA share (Airbnb Luxe, Marriott)</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <h4 class="font-['Geist'] text-sm font-bold text-[#0b1c30] mb-2">Repeat VIP Guest Rate</h4>
                <span class="font-['Geist'] text-3xl font-bold text-[#10B981]">64.1%</span>
                <p class="text-xs text-slate-400 mt-1">High brand loyalty across Matterhorn & Verbier</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <h4 class="font-['Geist'] text-sm font-bold text-[#0b1c30] mb-2">Pace Forecast (Q3/Q4)</h4>
                <span class="font-['Geist'] text-3xl font-bold text-[#F59E0B]">CHF 1.42M</span>
                <p class="text-xs text-slate-400 mt-1">91% of Winter 2026/27 target achieved</p>
            </div>
        </div>

    </div>
</x-layout>
