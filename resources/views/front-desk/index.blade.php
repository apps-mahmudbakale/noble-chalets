<x-layout title="Front Desk" subtitle="Check in confirmed arrivals and monitor guests due to check out">
    @php
        $today = today();
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card title="Ready to Check In" :value="$stats['arrivals']" :subtitle="'Confirmed arrivals due by '.$today->format('d M Y')" />
        <x-stat-card title="In-House Guests" :value="$stats['in_house']" subtitle="Currently checked in" />
        <x-stat-card title="Due for Check-Out" :value="$stats['due_check_out']" :subtitle="'Due by '.$today->format('d M Y')" />
        <x-stat-card title="Upcoming Arrivals" :value="$stats['upcoming_arrivals']" subtitle="Next confirmed bookings" />
    </div>

    <div class="space-y-6">
        <!-- Arrivals -->
        <section class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] bg-[#f8f9ff] flex items-center justify-between">
                <div>
                    <h3 class="font-semibold text-sm text-[#0b1c30]">Ready to Check In</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Confirmed bookings arriving today or already due.</p>
                </div>
                <a href="{{ route('reservations') }}" class="text-xs text-primary font-semibold hover:underline">All reservations →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#f8f9ff] text-slate-600 border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Guest</th>
                            <th class="py-3 px-4">Suite</th>
                            <th class="py-3 px-4">Stay</th>
                            <th class="py-3 px-4">Booking</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($arrivals as $booking)
                            <tr class="hover:bg-[#f8fafc] transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-semibold text-[#0b1c30]">{{ $booking->guest_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $booking->guest_email }}</p>
                                    @if($booking->guest_phone)
                                        <p class="text-xs text-slate-400">{{ $booking->guest_phone }}</p>
                                    @endif
                                </td>
                                <td class="py-3 px-4">{{ $booking->suite?->name ?? '—' }}</td>
                                <td class="py-3 px-4">
                                    <p>{{ $booking->check_in->format('d M Y') }} → {{ $booking->check_out->format('d M Y') }}</p>
                                    <p class="text-xs text-slate-500">{{ $booking->nights }} night(s) · {{ $booking->guests }} guest(s)</p>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-mono text-xs">{{ $booking->reference }}</p>
                                    @if($booking->check_in->lt($today))
                                        <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700">Arrival overdue</span>
                                    @else
                                        <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-100 text-blue-700">Arriving today</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('reservations.check-in', $booking) }}">
                                        @csrf
                                        <button class="px-3 py-1.5 bg-primary text-white text-xs font-semibold rounded-lg hover:brightness-110 transition-all">
                                            Check In
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">No confirmed arrivals are due right now.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Due Check-Outs -->
        <section class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-4 border-b border-[#E2E8F0] bg-[#fff7ed]">
                <h3 class="font-semibold text-sm text-[#0b1c30]">Due for Check-Out</h3>
                <p class="text-xs text-slate-500 mt-0.5">Checked-in guests whose checkout date is today or overdue.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#fff7ed] text-slate-600 border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Guest</th>
                            <th class="py-3 px-4">Suite</th>
                            <th class="py-3 px-4">Check-In</th>
                            <th class="py-3 px-4">Check-Out Due</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($dueCheckOuts as $booking)
                            <tr class="hover:bg-[#f8fafc] transition-colors">
                                <td class="py-3 px-4">
                                    <p class="font-semibold text-[#0b1c30]">{{ $booking->guest_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $booking->guest_email }}</p>
                                </td>
                                <td class="py-3 px-4">{{ $booking->suite?->name ?? '—' }}</td>
                                <td class="py-3 px-4">
                                    <p>{{ $booking->check_in->format('d M Y') }}</p>
                                    <p class="text-xs text-slate-500">{{ $booking->checked_in_at?->format('d M Y, g:i A') ?? '—' }}</p>
                                </td>
                                <td class="py-3 px-4">
                                    <p class="font-semibold">{{ $booking->check_out->format('d M Y') }}</p>
                                    @if($booking->check_out->lt($today))
                                        <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-red-100 text-red-700">Overdue</span>
                                    @else
                                        <span class="inline-flex mt-1 px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-100 text-amber-700">Due today</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('reservations.check-out', $booking) }}">
                                        @csrf
                                        <button class="px-3 py-1.5 bg-primary text-white text-xs font-semibold rounded-lg hover:brightness-110 transition-all">
                                            Check Out
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-500">No guests are due to check out.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- In-House -->
            <section class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
                <div class="p-4 border-b border-[#E2E8F0]">
                    <h3 class="font-semibold text-sm text-[#0b1c30]">Currently In-House</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Checked-in guests still within their stay.</p>
                </div>
                <div class="divide-y divide-[#E2E8F0]">
                    @forelse ($inHouse as $booking)
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-[#0b1c30] truncate">{{ $booking->guest_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->suite?->name ?? '—' }} · until {{ $booking->check_out->format('d M Y') }}</p>
                            </div>
                            <form method="POST" action="{{ route('reservations.check-out', $booking) }}" class="flex-shrink-0">
                                @csrf
                                <button class="px-2.5 py-1.5 border border-[#E2E8F0] text-xs font-semibold rounded-lg hover:bg-[#f8fafc] transition-all">
                                    Check Out
                                </button>
                            </form>
                        </div>
                    @empty
                        <p class="p-6 text-center text-sm text-slate-500">No guests currently in-house.</p>
                    @endforelse
                </div>
            </section>

            <!-- Upcoming arrivals -->
            <section class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
                <div class="p-4 border-b border-[#E2E8F0]">
                    <h3 class="font-semibold text-sm text-[#0b1c30]">Upcoming Arrivals</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Confirmed bookings arriving after today.</p>
                </div>
                <div class="divide-y divide-[#E2E8F0]">
                    @forelse ($upcomingArrivals as $booking)
                        <div class="p-4 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-semibold text-sm text-[#0b1c30] truncate">{{ $booking->guest_name }}</p>
                                <p class="text-xs text-slate-500">{{ $booking->suite?->name ?? '—' }} · arrives {{ $booking->check_in->format('d M Y') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded text-[11px] font-semibold bg-green-100 text-green-700 flex-shrink-0">Confirmed</span>
                        </div>
                    @empty
                        <p class="p-6 text-center text-sm text-slate-500">No upcoming arrivals.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-layout>
