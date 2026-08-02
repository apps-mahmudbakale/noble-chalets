@props([
    'type' => 'info' // success, warning, danger, info, neutral
])

@php
$classes = match($type) {
    'success' => 'bg-[#10B981]/10 text-[#10B981] border-[#10B981]/20',
    'warning' => 'bg-[#F59E0B]/10 text-[#F59E0B] border-[#F59E0B]/20',
    'danger' => 'bg-[#EF4444]/10 text-[#EF4444] border-[#EF4444]/20',
    'info' => 'bg-[#2563eb]/10 text-[#004ac6] border-[#2563eb]/20',
    'neutral' => 'bg-slate-100 text-slate-600 border-slate-200',
    default => 'bg-[#2563eb]/10 text-[#004ac6] border-[#2563eb]/20',
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold font-['Geist'] border $classes"]) }}>
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $slot }}
</span>
