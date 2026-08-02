@props([
    'title',
    'value',
    'change' => null,
    'positive' => true,
    'subtitle' => null,
    'icon' => null
])

<div class="bg-white rounded-xl p-5 border border-[#E2E8F0] subtle-shadow relative overflow-hidden transition-all hover:border-[#cbdbf5]">
    <div class="flex items-center justify-between mb-2">
        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 font-['Geist']">{{ $title }}</span>
        @if($icon)
            <div class="w-8 h-8 rounded-lg bg-[#eff4ff] text-[#004ac6] flex items-center justify-center">
                {!! $icon !!}
            </div>
        @endif
    </div>

    <div class="flex items-baseline gap-2 mb-1">
        <span class="font-['Geist'] text-2xl sm:text-3xl font-bold text-[#0b1c30] tracking-tight">{{ $value }}</span>
        @if($change)
            <span class="inline-flex items-center text-xs font-bold px-2 py-0.5 rounded-full {{ $positive ? 'bg-[#10B981]/10 text-[#10B981]' : 'bg-[#EF4444]/10 text-[#EF4444]' }}">
                {{ $positive ? '↑' : '↓' }} {{ $change }}
            </span>
        @endif
    </div>

    @if($subtitle)
        <p class="text-xs text-slate-400 font-medium">{{ $subtitle }}</p>
    @endif
</div>
