<x-layout title="Roles & Permissions" subtitle="Define what each role can do across the PMS">
    <div class="space-y-8">

        @if(session('status'))
            <div class="px-4 py-3 rounded-lg bg-success/10 border border-success/30 text-sm font-medium text-success">
                {{ session('status') }}
            </div>
        @endif

        {{-- ── Roles + their permissions ───────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 subtle-shadow overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-outline-variant/30">
                <div>
                    <h2 class="font-['Geist'] text-base font-bold text-on-surface">Roles</h2>
                    <p class="text-xs text-secondary">Click a role to edit its permissions inline.</p>
                </div>
            </div>

            <div class="divide-y divide-outline-variant/30">
                @forelse($roles as $role)
                <details class="group">
                    <summary class="flex items-center justify-between px-6 py-4 cursor-pointer hover:bg-surface-container-low transition-colors list-none">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center font-bold text-xs uppercase">
                                {{ substr($role->name, 0, 2) }}
                            </span>
                            <div>
                                <span class="text-sm font-semibold text-on-surface capitalize">{{ $role->name }}</span>
                                <span class="block text-xs text-secondary">
                                    {{ $role->permissions->count() }} {{ Str::plural('permission', $role->permissions->count()) }} assigned
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            @if(!in_array($role->name, ['admin', 'staff']))
                            <form method="POST" action="{{ route('roles.destroy', $role) }}"
                                  onsubmit="return confirm('Delete role {{ addslashes($role->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="text-xs text-danger border border-danger/30 px-2.5 py-1 rounded-lg hover:bg-danger/5 transition-colors">
                                    Delete
                                </button>
                            </form>
                            @endif
                            <svg class="w-4 h-4 text-secondary transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </summary>

                    <div class="px-6 pb-5 pt-2 bg-surface-container/40">
                        <form method="POST" action="{{ route('roles.update', $role) }}">
                            @csrf @method('PUT')
                            <p class="text-xs font-semibold text-secondary uppercase tracking-wider mb-3">Assign Permissions</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-2 mb-4">
                                @foreach($permissions as $permission)
                                <label class="flex items-center gap-2 text-xs text-on-surface cursor-pointer
                                              px-3 py-2 rounded-lg border border-outline-variant/30 hover:border-primary/40 transition-colors
                                              has-[:checked]:border-primary has-[:checked]:bg-primary/5">
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                                           @checked($role->hasPermissionTo($permission->name))
                                           class="text-primary focus:ring-primary rounded">
                                    {{ $permission->name }}
                                </label>
                                @endforeach
                            </div>
                            @if($permissions->isEmpty())
                                <p class="text-xs text-secondary italic mb-4">No permissions defined yet — add some below.</p>
                            @endif
                            <button type="submit"
                                    class="px-4 py-2 bg-primary text-white text-xs font-semibold rounded-lg hover:brightness-110 transition-all">
                                Save Permissions
                            </button>
                        </form>
                    </div>
                </details>
                @empty
                <p class="px-6 py-8 text-sm text-secondary text-center">No roles yet.</p>
                @endforelse
            </div>
        </div>

        {{-- ── Create new role ─────────────────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 subtle-shadow p-6">
            <h2 class="font-['Geist'] text-base font-bold text-on-surface mb-4">Create Role</h2>
            <form method="POST" action="{{ route('roles.store') }}" class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <x-field name="name" label="Role Name" :value="null" required help="e.g. receptionist, housekeeper, accountant" />
                </div>
                <button type="submit"
                        class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:brightness-110 transition-all shrink-0">
                    Create
                </button>
            </form>
            @error('name') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
        </div>

        {{-- ── Permissions ─────────────────────────────────────────────── --}}
        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 subtle-shadow p-6">
            <h2 class="font-['Geist'] text-base font-bold text-on-surface mb-1">Permissions</h2>
            <p class="text-xs text-secondary mb-4">Granular actions that can be granted to any role.</p>

            {{-- Existing permissions --}}
            <div class="flex flex-wrap gap-2 mb-5">
                @forelse($permissions as $permission)
                <div class="flex items-center gap-1.5 text-xs font-medium px-3 py-1.5 rounded-full
                            bg-surface-container border border-outline-variant/30 text-on-surface">
                    {{ $permission->name }}
                    <form method="POST" action="{{ route('permissions.destroy', $permission) }}"
                          onsubmit="return confirm('Delete permission: {{ addslashes($permission->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-secondary hover:text-danger transition-colors ml-1" title="Delete">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                </div>
                @empty
                <p class="text-sm text-secondary italic">No permissions yet.</p>
                @endforelse
            </div>

            {{-- Create permission --}}
            <form method="POST" action="{{ route('permissions.store') }}" class="flex items-end gap-3">
                @csrf
                <div class="flex-1">
                    <x-field name="name" label="Permission Name" :value="null" required
                             help="Use dot notation, e.g. bookings.create, rooms.edit, reports.view" />
                </div>
                <button type="submit"
                        class="px-5 py-2.5 bg-primary text-white text-sm font-semibold rounded-lg hover:brightness-110 transition-all shrink-0">
                    Add
                </button>
            </form>
        </div>
    </div>
</x-layout>
