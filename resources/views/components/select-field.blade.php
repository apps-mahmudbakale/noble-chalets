@props(['label', 'name', 'options', 'value' => null, 'required' => false, 'help' => null])

<div>
    <label for="{{ $name }}" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">
        {{ $label }} @if($required)<span class="text-danger">*</span>@endif
    </label>
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        {{ $attributes->merge(['class' => 'w-full px-3 py-2.5 text-sm bg-white border border-[#E2E8F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6] transition-all']) }}
    >
        @foreach($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected(old($name, $value) == $optionValue)>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
    @enderror
    @if($help)
        <p class="mt-1 text-[11px] text-slate-400">{{ $help }}</p>
    @endif
</div>
