<x-layout title="Executive Dashboard" subtitle="Real-time property metrics and occupancy status for Noble Chalets">
    <div class="space-y-6">
        <!-- Top Stats Row -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-5">
            <x-stat-card 
                title="Occupancy Rate" 
                :value="$stats['occupancy_rate'] . '%'" 
                :change="abs($stats['occupancy_change']) . '%'" 
                :positive="$stats['occupancy_change'] >= 0"
                :subtitle="$stats['occupied_count'] . ' of ' . $stats['total_suites'] . ' chalets occupied'" />

            <x-stat-card 
                title="Monthly Revenue" 
                :value="'₦ ' . number_format($stats['monthly_revenue'], 0)" 
                :change="abs($stats['revenue_change']) . '%'" 
                :positive="$stats['revenue_change'] >= 0"
                :subtitle="'Avg. ₦ ' . number_format($stats['adr'], 0) . ' / night (ADR)'" />

            <x-stat-card 
                title="Pending Check-Ins" 
                :value="$stats['pending_check_ins'] . ' ' . ($stats['pending_check_ins'] === 1 ? 'Guest' : 'Guests')" 
                subtitle="Expected arrival today" />

            <x-stat-card 
                title="Due Check-Outs" 
                :value="$stats['due_check_outs'] . ' ' . ($stats['due_check_outs'] === 1 ? 'Guest' : 'Guests')" 
                subtitle="Checkout date reached or overdue" />

            <x-stat-card 
                title="Room Status" 
                :value="$stats['ready_rooms'] . ' Ready'" 
                :subtitle="$stats['in_progress_rooms'] . ' in progress, ' . $stats['pending_clean_rooms'] . ' pending'" />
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
                            <p class="text-xs text-secondary font-medium">{{ $weeklyForecast[0]['date']->format('M d, Y') }} - {{ $weeklyForecast[6]['date']->format('M d, Y') }}</p>
                        </div>
                        <a href="/reservations" class="px-3 py-1.5 bg-primary/10 hover:bg-primary/20 text-primary font-['Geist'] text-xs font-semibold rounded-lg transition-all">
                            Open Calendar →
                        </a>
                    </div>

                    <!-- Visual Bar Graph -->
                    <div class="grid grid-cols-7 gap-3 items-end h-44 pt-4 border-b border-outline-variant/30 pb-4">
                        @foreach($weeklyForecast as $forecast)
                        <div class="flex flex-col items-center gap-2 h-full justify-end">
                            <div class="w-full {{ $forecast['occupancy'] >= 95 ? 'bg-primary' : 'bg-secondary' }} rounded-t-md" 
                                 style="height: {{ $forecast['occupancy'] }}%"
                                 title="{{ $forecast['day'] }}: {{ number_format($forecast['occupancy'], 1) }}%"></div>
                            <span class="text-[11px] font-semibold {{ $forecast['occupancy'] >= 95 ? 'text-primary font-bold' : 'text-secondary' }}">
                                {{ $forecast['day'] }}
                            </span>
                        </div>
                        @endforeach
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
                        <a href="/reservations" class="text-xs text-primary font-semibold hover:underline">View All ({{ $totalBookings }})</a>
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
                                @forelse($recentBookings as $booking)
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-3.5 px-4 font-semibold text-on-surface">{{ $booking->guest_name }}</td>
                                    <td class="py-3.5 px-4 text-secondary">{{ $booking->suite?->name ?? 'N/A' }}</td>
                                    <td class="py-3.5 px-4 text-secondary">{{ $booking->check_in->format('M d') }} - {{ $booking->check_out->format('M d') }}</td>
                                    <td class="py-3.5 px-4 font-['Geist'] font-bold text-on-surface">{{ $booking->formattedTotal() }}</td>
                                    <td class="py-3.5 px-4">
                                        @if($booking->status === 'confirmed')
                                            <x-badge type="success">Confirmed</x-badge>
                                        @elseif($booking->status === 'checked_in')
                                            <x-badge type="info">Checked In</x-badge>
                                        @elseif($booking->status === 'checked_out')
                                            <x-badge type="neutral">Checked Out</x-badge>
                                        @elseif($booking->status === 'pending')
                                            <x-badge type="warning">Pending</x-badge>
                                        @else
                                            <x-badge type="danger">Cancelled</x-badge>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="py-8 px-4 text-center text-secondary">No bookings yet.</td>
                                </tr>
                                @endforelse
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
                                    <span class="text-[11px] text-secondary">{{ $stats['ready_rooms'] }} chalets ready</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-success">{{ $stats['ready_rooms'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container border border-outline-variant/30">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-warning animate-pulse"></span>
                                <div>
                                    <span class="text-xs font-bold text-on-surface block">In Progress</span>
                                    <span class="text-[11px] text-secondary">{{ $stats['in_progress_rooms'] }} staff assigned</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-warning">{{ $stats['in_progress_rooms'] }}</span>
                        </div>

                        <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container border border-outline-variant/30">
                            <div class="flex items-center gap-3">
                                <span class="w-2.5 h-2.5 rounded-full bg-danger"></span>
                                <div>
                                    <span class="text-xs font-bold text-on-surface block">Pending Deep Clean</span>
                                    <span class="text-[11px] text-secondary">{{ $stats['pending_clean_rooms'] }} turnover suites</span>
                                </div>
                            </div>
                            <span class="font-['Geist'] font-bold text-sm text-danger">{{ $stats['pending_clean_rooms'] }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick PMS Shortcuts Card -->
                <div class="bg-navy-dark text-on-primary rounded-xl p-6 shadow-xl">
                    <h2 class="font-['Geist'] text-base font-bold mb-1 text-white">Express Actions</h2>
                    <p class="text-xs text-outline-variant mb-4">Direct commands for front desk staff</p>

                    <div class="space-y-2">
                        <a href="{{ route('reservations.create') }}" class="w-full flex items-center justify-between p-3 rounded-lg bg-primary text-white hover:brightness-110 text-xs font-semibold transition-all">
                            <span>New Booking</span>
                            <span>→</span>
                        </a>
                        <a href="{{ route('front-desk') }}" class="w-full flex items-center justify-between p-3 rounded-lg bg-primary/20 hover:bg-primary/30 text-xs font-semibold text-on-primary transition-all">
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
