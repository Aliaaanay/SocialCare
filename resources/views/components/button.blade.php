@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'iconRight' => null,
    'href' => null,
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:pointer-events-none active:scale-[0.98] select-none';

    $sizeClasses = match($size) {
        'xs' => 'px-2.5 py-1 text-xs rounded-lg gap-1.5',
        'sm' => 'px-3 py-1.5 text-xs rounded-xl gap-1.5',
        'lg' => 'px-6 py-3 text-base font-semibold rounded-2xl gap-2.5',
        default => 'px-4 py-2.5 text-sm rounded-xl gap-2',
    };

    $variantClasses = match($variant) {
        'secondary' => 'bg-slate-100 text-slate-700 hover:bg-slate-200 active:bg-slate-300 focus:ring-slate-400',
        'danger' => 'bg-rose-600 text-white hover:bg-rose-700 active:bg-rose-800 shadow-sm shadow-rose-500/20 focus:ring-rose-500',
        'warning' => 'bg-amber-500 text-white hover:bg-amber-600 active:bg-amber-700 shadow-sm focus:ring-amber-500',
        'outline' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 active:bg-slate-100 focus:ring-brand-500 shadow-xs',
        'ghost' => 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 active:bg-slate-200 focus:ring-slate-300',
        default => 'bg-brand-600 text-white hover:bg-brand-700 active:bg-brand-800 shadow-sm shadow-brand-500/20 focus:ring-brand-500',
    };

    $classes = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" class="w-4 h-4 shrink-0" />
        @endif
        <span>{{ $slot }}</span>
        @if ($iconRight)
            <x-icon :name="$iconRight" class="w-4 h-4 shrink-0" />
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)
            <x-icon :name="$icon" class="w-4 h-4 shrink-0" />
        @endif
        <span>{{ $slot }}</span>
        @if ($iconRight)
            <x-icon :name="$iconRight" class="w-4 h-4 shrink-0" />
        @endif
    </button>
@endif

