<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <x-field name="name"  label="Full Name"  :value="$user->name  ?? null" required />
    <x-field name="email" label="Email Address" type="email" :value="$user->email ?? null" required />
    <x-field name="password" label="{{ isset($user) && $user->exists ? 'New Password' : 'Password' }}"
             type="password" :required="!isset($user) || !$user->exists"
             help="{{ isset($user) && $user->exists ? 'Leave blank to keep current password' : '' }}" />
    <x-field name="password_confirmation" label="Confirm Password" type="password"
             :required="!isset($user) || !$user->exists" />

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-2">
            Role <span class="text-danger">*</span>
        </label>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
            @foreach($roles as $role)
            @php $checked = isset($user) && $user->hasRole($role->name); @endphp
            <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition-all
                          {{ $checked ? 'border-primary bg-primary/5' : 'border-[#E2E8F0] bg-white hover:border-primary/40' }}">
                <input type="radio" name="role" value="{{ $role->name }}"
                       @checked(old('role', $checked ? $role->name : '') === $role->name)
                       class="text-primary focus:ring-primary"
                       onchange="this.closest('.grid').querySelectorAll('label').forEach(el => el.classList.remove('border-primary','bg-primary/5'))
                                ;this.closest('label').classList.add('border-primary','bg-primary/5')">
                <div>
                    <span class="text-sm font-semibold text-on-surface capitalize">{{ $role->name }}</span>
                    <span class="block text-[11px] text-secondary">
                        {{ $role->permissions->count() }} {{ Str::plural('permission', $role->permissions->count()) }}
                    </span>
                </div>
            </label>
            @endforeach
        </div>
        @error('role')
            <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>
