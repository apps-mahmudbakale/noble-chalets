<x-layout title="Edit User" subtitle="Update {{ $user->name }}">
    <div class="max-w-3xl">
        <form method="POST" action="{{ route('users.update', $user) }}"
              class="bg-white rounded-xl border border-[#E2E8F0] subtle-shadow p-6 space-y-6">
            @csrf
            @method('PUT')
            @include('users._form')

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#E2E8F0]">
                <a href="{{ route('users.index') }}"
                   class="px-4 py-2.5 text-sm font-semibold text-slate-600 rounded-lg border border-[#E2E8F0] hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#004ac6] text-white text-sm font-semibold rounded-lg hover:bg-[#2563eb] transition-colors">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</x-layout>
