<x-layout title="Reservations" subtitle="Guest booking requests received from the website">
    @php
        $stats = $stats ?? ['total' => 0, 'pending' => 0, 'confirmed' => 0, 'revenue' => 0];
    @endphp

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card title="Total Bookings" :value="$stats['total']" />
        <x-stat-card title="Pending" :value="$stats['pending']" />
        <x-stat-card title="Confirmed" :value="$stats['confirmed']" />
        <x-stat-card title="Confirmed Revenue" :value="\App\Models\Suite::money($stats['revenue'])" />
    </div>

    <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
        <div class="p-4 border-b border-[#E2E8F0] bg-[#f8f9ff] flex items-center justify-between">
            <h3 class="font-semibold text-sm text-[#0b1c30]">All Reservations</h3>
            <a href="{{ route('reservations.create') }}" class="px-3 py-1.5 bg-primary text-white text-xs font-semibold rounded-lg hover:brightness-110 transition-all">
                + New Booking
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#f8f9ff] text-slate-600 border-b border-[#E2E8F0]">
                    <tr>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Guest</th>
                        <th class="py-3 px-4">Suite</th>
                        <th class="py-3 px-4">Dates</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="py-3 px-4 font-mono text-xs">{{ $booking->reference }}</td>
                            <td class="py-3 px-4">{{ $booking->guest_name }}<div class="text-xs text-slate-500">{{ $booking->guest_email }}</div></td>
                            <td class="py-3 px-4">{{ $booking->suite?->name ?? '—' }}</td>
                            <td class="py-3 px-4">{{ $booking->check_in?->format('d M Y') }} → {{ $booking->check_out?->format('d M Y') }}<div class="text-xs text-slate-500">{{ $booking->nights }} night(s) · {{ $booking->guests }} guest(s)</div></td>
                            <td class="py-3 px-4 font-semibold">{{ $booking->formattedTotal() }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : ($booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ ucfirst($booking->status) }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <form method="POST" action="{{ route('reservations.update', $booking) }}" class="inline-flex gap-1">
                                    @csrf @method('PUT')
                                    <select name="status" class="text-xs border rounded px-2 py-1">
                                        @foreach (\App\Models\Booking::STATUSES as $status)
                                            <option value="{{ $status }}" @selected($booking->status === $status)>{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="text-xs bg-primary text-white px-2 py-1 rounded">Save</button>
                                </form>
                                <form method="POST" action="{{ route('reservations.destroy', $booking) }}" class="inline" onsubmit="return confirm('Delete this booking?')">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-600 px-2">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-10 text-center text-slate-500">No bookings yet. New guest bookings will appear here.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
