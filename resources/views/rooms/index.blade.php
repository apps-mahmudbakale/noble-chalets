<x-layout title="Room & Suite Management" subtitle="Manage chalet and apartment inventory, pricing and availability">
    <div class="space-y-6">
        <!-- Inventory summary -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-slate-500 uppercase block font-['Geist'] mb-1">Total Rooms</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#0b1c30]">{{ $suites->count() }}</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#10B981] uppercase block font-['Geist'] mb-1">Available</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#10B981]">{{ $suites->where('is_available', true)->count() }}</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#EF4444] uppercase block font-['Geist'] mb-1">Unavailable</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#EF4444]">{{ $suites->where('is_available', false)->count() }}</span>
            </div>
            <div class="p-4 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow">
                <span class="text-xs font-semibold text-[#004ac6] uppercase block font-['Geist'] mb-1">Average Rate</span>
                <span class="font-['Geist'] text-2xl font-bold text-[#004ac6]">{{ $suites->count() ? number_format($suites->avg('price_per_night'), 0) : 0 }}</span>
            </div>
        </div>

        <!-- Inventory table -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Room Inventory</h3>
                    <p class="text-xs text-slate-500 mt-0.5">These rooms are also shown on the guest portal.</p>
                </div>
                <a href="{{ route('rooms.create') }}" class="px-3.5 py-2 bg-[#004ac6] text-white text-xs font-['Geist'] font-semibold rounded-lg hover:bg-[#2563eb] transition-colors">
                    + Add Room
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Room</th>
                            <th class="py-3 px-4">Rate / Night</th>
                            <th class="py-3 px-4">Capacity</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse($suites as $room)
                            <tr class="hover:bg-[#f8fafc] transition-colors">
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $room->image_url }}" alt="" class="w-14 h-12 rounded-lg object-cover bg-slate-100">
                                        <div>
                                            <p class="font-semibold text-[#0b1c30]">{{ $room->name }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $room->tagline ?? 'No tagline' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3 px-4 font-['Geist'] font-bold text-[#004ac6]">
                                    {{ \App\Models\Suite::money($room->price_per_night, $room->currency) }}
                                </td>
                                <td class="py-3 px-4 text-slate-600">
                                    {{ $room->bedrooms }} bed · {{ $room->max_guests }} guests
                                </td>
                                <td class="py-3 px-4">
                                    <x-badge :type="$room->is_available ? 'success' : 'neutral'">
                                        {{ $room->is_available ? 'Available' : 'Unavailable' }}
                                    </x-badge>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('suite.show', $room) }}" target="_blank" class="px-2.5 py-1 rounded-lg border border-[#E2E8F0] text-slate-600 font-semibold hover:border-[#004ac6] hover:text-[#004ac6]">View</a>
                                        <a href="{{ route('rooms.edit', $room) }}" class="px-2.5 py-1 rounded-lg bg-[#eff4ff] text-[#004ac6] font-semibold hover:bg-[#dbe1ff]">Edit</a>
                                        <form method="POST" action="{{ route('rooms.destroy', $room) }}" onsubmit="return confirm('Delete {{ addslashes($room->name) }}? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#fef2f2] text-[#b91c1c] font-semibold hover:bg-[#fee2e2]">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 px-4 text-center text-slate-500">
                                    No rooms yet. <a href="{{ route('rooms.create') }}" class="text-[#004ac6] font-semibold hover:underline">Add the first room</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout>
