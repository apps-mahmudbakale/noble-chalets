<x-layout title="Users" subtitle="Manage system accounts and their roles">
    <div class="space-y-6">

        @if(session('status'))
            <div class="px-4 py-3 rounded-lg bg-success/10 border border-success/30 text-sm font-medium text-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex items-center justify-between">
            <p class="text-sm text-secondary">{{ $users->count() }} {{ Str::plural('user', $users->count()) }}</p>
            <a href="{{ route('users.create') }}"
               class="px-4 py-2 bg-primary text-white text-sm font-semibold rounded-lg hover:brightness-110 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add User
            </a>
        </div>

        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 subtle-shadow overflow-hidden">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface-container text-secondary text-xs uppercase font-semibold border-b border-outline-variant/30">
                    <tr>
                        <th class="py-3 px-5">Name</th>
                        <th class="py-3 px-5">Email</th>
                        <th class="py-3 px-5">Role</th>
                        <th class="py-3 px-5">Created</th>
                        <th class="py-3 px-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/30">
                    @forelse($users as $user)
                    <tr class="hover:bg-surface-container-low transition-colors">
                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <span class="font-semibold text-on-surface">{{ $user->name }}</span>
                                @if($user->id === auth()->id())
                                    <span class="text-[10px] font-semibold px-1.5 py-0.5 rounded bg-primary/10 text-primary">You</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-5 text-secondary">{{ $user->email }}</td>
                        <td class="py-3.5 px-5">
                            @forelse($user->roles as $role)
                                <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full
                                    {{ $role->name === 'admin' ? 'bg-primary/10 text-primary' : 'bg-surface-container text-secondary border border-outline-variant/30' }}">
                                    {{ $role->name }}
                                </span>
                            @empty
                                <span class="text-xs text-secondary italic">No role</span>
                            @endforelse
                        </td>
                        <td class="py-3.5 px-5 text-secondary text-xs">{{ $user->created_at->format('d M Y') }}</td>
                        <td class="py-3.5 px-5 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('users.edit', $user) }}"
                                   class="px-3 py-1.5 text-xs font-semibold text-primary border border-primary/30 rounded-lg hover:bg-primary/5 transition-colors">
                                    Edit
                                </a>
                                @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                      onsubmit="return confirm('Delete {{ addslashes($user->name) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold text-danger border border-danger/30 rounded-lg hover:bg-danger/5 transition-colors">
                                        Delete
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-secondary text-sm">No users yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layout>
