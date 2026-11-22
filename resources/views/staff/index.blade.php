<x-layout title="Staff Roster & Schedule" subtitle="Employee records, department assignments and duty status">
    <div class="space-y-6">
        <!-- Stats Bar -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Staff</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#004ac6]">{{ $stats['total'] }}</span>
                <p class="text-xs text-slate-400 mt-1">Across all departments</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-[#10B981] uppercase tracking-wider mb-1">On Duty</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#10B981]">{{ $stats['on_duty'] }}</span>
                <p class="text-xs text-slate-400 mt-1">Active or on task</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-[#F59E0B] uppercase tracking-wider mb-1">On Task</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-[#F59E0B]">{{ $stats['on_task'] }}</span>
                <p class="text-xs text-slate-400 mt-1">Assigned to a job</p>
            </div>
            <div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow">
                <p class="text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Off Shift</p>
                <span class="font-['Geist'] text-2xl font-extrabold text-slate-700">{{ $stats['off_shift'] }}</span>
                <p class="text-xs text-slate-400 mt-1">Not on duty</p>
            </div>
        </div>

        <!-- Staff Directory -->
        <div class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow overflow-hidden">
            <div class="p-5 border-b border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30]">Staff Directory</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Manage employee details and shifts</p>
                </div>
                <a href="{{ route('staff.create') }}" class="px-3.5 py-2 bg-[#004ac6] text-white text-xs font-['Geist'] font-semibold rounded-lg hover:bg-[#2563eb] transition-colors text-center">
                    + Add Staff
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-[#f8f9ff] text-slate-500 font-['Geist'] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="py-3 px-4">Staff Member</th>
                            <th class="py-3 px-4">Role & Department</th>
                            <th class="py-3 px-4">Shift</th>
                            <th class="py-3 px-4">Location</th>
                            <th class="py-3 px-4">Performance</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse($staff as $member)
                            <tr class="hover:bg-[#f8fafc] transition-colors">
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#0A2540] text-white font-['Geist'] font-bold text-xs flex items-center justify-center">{{ $member->initials }}</div>
                                        <div>
                                            <p class="font-semibold text-[#0b1c30]">{{ $member->name }}</p>
                                            <p class="text-[11px] text-slate-500">{{ $member->email ?? 'No email on file' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="text-slate-600">{{ $member->role }}</p>
                                    <p class="text-[11px] text-[#004ac6]">{{ $member->department }}</p>
                                </td>
                                <td class="py-3.5 px-4 font-['Geist'] font-semibold text-[#0b1c30]">{{ $member->shift ?? '—' }}</td>
                                <td class="py-3.5 px-4 text-[#004ac6] font-medium">{{ $member->location ?? '—' }}</td>
                                <td class="py-3.5 px-4 text-[#F59E0B] tracking-wide text-sm whitespace-nowrap">
                                    {{ str_repeat('★', $member->rating) }}<span class="text-slate-300">{{ str_repeat('☆', 5 - $member->rating) }}</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <x-badge :type="$member->status === 'active' ? 'success' : ($member->status === 'on_task' ? 'warning' : 'neutral')">
                                        {{ ucfirst(str_replace('_', ' ', $member->status)) }}
                                    </x-badge>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('staff.edit', $member) }}" class="px-2.5 py-1 rounded-lg bg-[#eff4ff] text-[#004ac6] font-semibold hover:bg-[#dbe1ff]">Edit</a>
                                        <form method="POST" action="{{ route('staff.destroy', $member) }}" onsubmit="return confirm('Remove {{ addslashes($member->name) }} from the roster?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#fef2f2] text-[#b91c1c] font-semibold hover:bg-[#fee2e2]">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 px-4 text-center text-slate-500">
                                    No staff members yet. <a href="{{ route('staff.create') }}" class="text-[#004ac6] font-semibold hover:underline">Add the first team member</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Department coverage -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6">
                <h3 class="font-['Geist'] text-base font-bold text-[#0b1c30] mb-1">Shift Coverage by Department</h3>
                <p class="text-xs text-slate-500 mb-5">Based on the current roster</p>
                <div class="space-y-3">
                    @forelse($departments as $department => $counts)
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-slate-600">{{ $department }}</span>
                                <span class="font-bold text-[#004ac6]">{{ $counts['on_duty'] }}/{{ $counts['total'] }}</span>
                            </div>
                            <div class="w-full bg-slate-100 rounded-full h-1.5">
                                <div class="h-1.5 rounded-full bg-[#004ac6]" style="width: {{ $counts['total'] ? round($counts['on_duty'] / $counts['total'] * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">No department data available.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-[#0A2540] rounded-xl p-6 text-white">
                <h3 class="font-['Geist'] text-sm font-bold mb-1">Duty Status</h3>
                <p class="text-xs text-slate-400 mb-5">Current roster breakdown</p>
                <div class="space-y-3 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300">Active</span>
                        <span class="font-bold text-[#10B981]">{{ $staff->where('status', 'active')->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300">On task</span>
                        <span class="font-bold text-[#F59E0B]">{{ $stats['on_task'] }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-300">Off shift</span>
                        <span class="font-bold text-slate-200">{{ $stats['off_shift'] }}</span>
                    </div>
                    <div class="pt-3 border-t border-white/10 flex items-center justify-between">
                        <span class="text-slate-300">Average rating</span>
                        <span class="font-bold text-white">{{ $staff->count() ? number_format($staff->avg('rating'), 1) : '—' }} / 5</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
