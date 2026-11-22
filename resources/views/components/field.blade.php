@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false, 'help' => null])

<div>
    <label for="{{ $name }}" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
        {{ $label }} @if($required)<span class="text-danger">*</span>@endif
    </label>
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        @required($required)
        {{ $attributes->merge(['class' => 'w-full px-3 py-2.5 text-sm bg-white border border-[#E2E8F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6] transition-all']) }}
    >
    @error($name)
        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
    @enderror
    @if($help)
        <p class="mt-1 text-[11px] text-slate-400">{{ $help }}</p>
    @endif
</div>
