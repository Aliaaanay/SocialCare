@props([
    'title',
    'value',
    'subtext' => null,
    'icon' => 'activity',
    'color' => 'brand', // brand, emerald, blue, amber, rose, purple, indigo
    'href' => null,
    'badge' => null,
    'badgeColor' => 'emerald',
])

@php
    $colorConfig = match($color) {
        'emerald' => [
            'bg' => 'bg-emerald-50',
            'text' => 'text-emerald-600',
            'border' => 'hover:border-emerald-200',
        ],
        'blue' => [
            'bg' => 'bg-blue-50',
            'text' => 'text-blue-600',
            'border' => 'hover:border-blue-200',
        ],
        'amber' => [
            'bg' => 'bg-amber-50',
            'text' => 'text-amber-600',
            'border' => 'hover:border-amber-200',
        ],
        'rose' => [
            'bg' => 'bg-rose-50',
            'text' => 'text-rose-600',
            'border' => 'hover:border-rose-200',
        ],
        'purple' => [
            'bg' => 'bg-purple-50',
            'text' => 'text-purple-600',
            'border' => 'hover:border-purple-200',
        ],
        'indigo' => [
            'bg' => 'bg-indigo-50',
            'text' => 'text-indigo-600',
            'border' => 'hover:border-indigo-200',
        ],
        default => [
            'bg' => 'bg-brand-50',
            'text' => 'text-brand-600',
            'border' => 'hover:border-brand-200',
        ],
    };
@endphp

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl p-4 border border-slate-200/80 shadow-xs transition-all ' . $colorConfig['border'] . ($href ? ' cursor-pointer group' : '')]) }}>
    @if ($href)
        <a href="{{ $href }}" class="block">
    @endif

    <div class="flex items-center justify-between">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider truncate mr-2">{{ $title }}</span>
        <div class="w-9 h-9 rounded-xl {{ $colorConfig['bg'] }} {{ $colorConfig['text'] }} flex items-center justify-center shrink-0">
            <x-icon :name="$icon" class="w-4 h-4" />
        </div>
    </div>

    <div class="mt-2.5">
        <div class="text-lg font-black text-slate-900 tracking-tight truncate" title="{{ $value }}">
            {{ $value }}
        </div>

        @if ($subtext || $badge)
            <div class="mt-1 flex items-center space-x-1.5 text-[11px] text-slate-500 font-medium">
                @if ($badge)
                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold bg-{{ $badgeColor }}-50 text-{{ $badgeColor }}-700 border border-{{ $badgeColor }}-200">
                        {{ $badge }}
                    </span>
                @endif
                @if ($subtext)
                    <span class="truncate">{{ $subtext }}</span>
                @endif
            </div>
        @endif
    </div>

    @if ($href)
        </a>
    @endif
</div>
