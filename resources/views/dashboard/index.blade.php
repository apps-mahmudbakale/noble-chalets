<x-layout title="Executive Dashboard" subtitle="Real-time property metrics and occupancy status for Noble Chalets">
    <div class="space-y-6">
        <!-- Top Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <x-stat-card 
                title="Occupancy Rate" 
                value="94.2%" 
                change="4.8%" 
                :positive="true"
                subtitle="17 of 18 chalets occupied" />

            <x-stat-card 
                title="Monthly Revenue (ADR)" 
                value="₦ 148,500" 
                change="12.4%" 
                :positive="true"
                subtitle="Avg. ₦ 4,320 / chalet / night" />

            <x-stat-card 
                title="Pending Check-Ins" 
                value="6 Guests" 
                subtitle="Expected arrival by 18:00" />

            <x-stat-card 
                title="Active Maintenance" 
                value="2 Tickets" 
                change="1" 
                :positive="false"
                subtitle="Spa heating & Wi-Fi router" />
        </div>

        <!-- Main Dashboard Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left 8 Cols: Occupancy Overview & Quick Reservation Feed -->
            <div class="lg:col-span-8 space-y-6">
                <!-- Occupancy Chart / Calendar Preview Card -->
                <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/30 subtle-shadow">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="font-['Geist'] text-lg font-bold text-on-surface">Weekly Occupancy Forecast</h2>
                            <p class="text-xs text-secondary font-medium">Jul 30, 2026 - Aug 06, 2026</p>
                        </div>
                        <a href="/reservations" class="px-3 py-1.5 bg-primary/10 hover:bg-primary/20 text-primary font-['Geist'] text-xs font-semibold rounded-lg transition-all">
                            Open Calendar →
                        </a>
                    </div>

                    <!-- Visual Bar Graph Mockup -->
                    <div class="grid grid-cols-7 gap-3 items-end h-44 pt-4 border-b border-outline-variant/30 pb-4">
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-secondary rounded-t-md h-[90%]" title="Thu: 90%"></div>
                            <span class="text-[11px] font-semibold text-secondary">Thu</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-secondary rounded-t-md h-[95%]" title="Fri: 95%"></div>
                            <span class="text-[11px] font-semibold text-secondary">Fri</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-primary rounded-t-md h-[100%]" title="Sat: 100%"></div>
                            <span class="text-[11px] font-semibold text-primary font-bold">Sat</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-primary rounded-t-md h-[100%]" title="Sun: 100%"></div>
                            <span class="text-[11px] font-semibold text-primary font-bold">Sun</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-secondary rounded-t-md h-[85%]" title="Mon: 85%"></div>
                            <span class="text-[11px] font-semibold text-secondary">Mon</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-secondary rounded-t-md h-[88%]" title="Tue: 88%"></div>
                            <span class="text-[11px] font-semibold text-secondary">Tue</span>
                        </div>
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full bg-secondary rounded-t-md h-[92%]" title="Wed: 92%"></div>
                            <span class="text-[11px] font-semibold text-secondary">Wed</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-4 text-xs font-medium text-secondary">
                        <span class="flex items-center gap-2"><span class="w-3 h-3 bg-primary rounded-sm"></span> Peak Weekend Occupancy (100%)</span>
                        <span class="flex items-center gap-2"><span class="w-3 h-3 bg-secondary rounded-sm"></span> Mid-Week High (90%+)</span>
                    </div>
                </div>

                <!-- Recent Reservations Table Card -->
                <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/30 subtle-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-['Geist'] text-lg font-bold text-on-surface">Recent Reservation Activity</h2>
                        <a href="/reservations" class="text-xs text-primary font-semibold hover:underline">View All (24)</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-surface-container text-secondary uppercase font-['Geist'] border-y border-outline-variant/30">
                                <tr>
                                    <th class="py-3 px-4">Guest</th>
                                    <th class="py-3 px-4">Chalet / Room</th>
                                    <th class="py-3 px-4">Dates</th>
                                    <th class="py-3 px-4">Total Price</th>
                                    <th class="py-3 px-4">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/30">
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-3.5 px-4 font-semibold text-on-surface">Lord Alexander Sterling</td>
                                    <td class="py-3.5 px-4 text-secondary">Grand Matterhorn Suite</td>
                                    <td class="py-3.5 px-4 text-secondary">Jul 28 - Aug 04</td>
                                    <td class="py-3.5 px-4 font-['Geist'] font-bold text-on-surface">₦ 29,400</td>
                                    <td class="py-3.5 px-4">
                                        <x-badge type="success">Checked In</x-badge>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-3.5 px-4 font-semibold text-on-surface">Dr. Elena Rostova</td>
                                    <td class="py-3.5 px-4 text-secondary">Verbier Alpine Sanctuary</td>
                                    <td class="py-3.5 px-4 text-secondary">Jul 30 - Aug 06</td>
                                    <td class="py-3.5 px-4 font-['Geist'] font-bold text-on-surface">₦ 24,500</td>
                                    <td class="py-3.5 px-4">
                                        <x-badge type="info">Arrival Today</x-badge>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-3.5 px-4 font-semibold text-on-surface">Marcus & Sophie Vance</td>
                                    <td class="py-3.5 px-4 text-secondary">St. Moritz Royal Penthouse</td>
                                    <td class="py-3.5 px-4 text-secondary">Aug 01 - Aug 10</td>
                                    <td class="py-3.5 px-4 font-['Geist'] font-bold text-on-surface">₦ 52,200</td>
                                    <td class="py-3.5 px-4">
                                        <x-badge type="warning">Deposit Paid</x-badge>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right 4 Cols: Quick Actions & Live Housekeeping Status -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Housekeeping Quick Overview Card -->
                <div class="bg-surface-container-lowest rounded-xl p-6 border border-outline-variant/30 subtle-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="font-['Geist'] text-base font-bold text-on-surface">Room Readiness</h2>
                        <a href="{{ route('rooms.index') }}" class="text-xs text-primary font-semibold hover:underline">Manage</a>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container border border-outline-variant/30">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-success"></span>
                                <div>
                                    <span class="text-xs font-bold text-on-surface block">Clean & Inspected</span>
                                    <span class="text-[11px] text-secondary">12 Chalets ready</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-success">12</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container border border-outline-variant/30">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-warning animate-pulse"></span>
                                <div>
                                    <span class="text-xs font-bold text-on-surface block">In Progress</span>
                                    <span class="text-[11px] text-secondary">4 Staff assigned</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-warning">4</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container border border-outline-variant/30">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-danger"></span>
                                <div>
                                    <span class="text-xs font-bold text-on-surface block">Pending Deep Clean</span>
                                    <span class="text-[11px] text-secondary">2 Turnover suites</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-danger">2</span>
                        </div>
                    </div>
                </div>

                <!-- Quick PMS Shortcuts Card -->
                <div class="bg-navy-dark text-on-primary rounded-xl p-6 shadow-xl">
                    <h2 class="font-['Geist'] text-base font-bold mb-1 text-white">Express Actions</h2>
                    <p class="text-xs text-outline-variant mb-4">Direct commands for front desk staff</p>

                    <div class="space-y-2">
                        <a href="/reservations" class="w-full flex items-center justify-between p-3 rounded-lg bg-primary/20 hover:bg-primary/30 text-xs font-semibold text-on-primary transition-all">
                            <span>Check-In Guest</span>
                            <span>→</span>
                        </a>
                        <a href="/rooms" class="w-full flex items-center justify-between p-3 rounded-lg bg-primary/20 hover:bg-primary/30 text-xs font-semibold text-on-primary transition-all">
                            <span>Update Room Status</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('staff.index') }}" class="w-full flex items-center justify-between p-3 rounded-lg bg-primary/20 hover:bg-primary/30 text-xs font-semibold text-on-primary transition-all">
                            <span>Manage Staff Roster</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
