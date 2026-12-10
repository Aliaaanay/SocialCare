@props([
    'variant' => 'neutral',
    'dot' => false,
    'size' => 'md',
    'icon' => null,
])

@php
    $baseClasses = 'inline-flex items-center font-medium border';

    $sizeClasses = match($size) {
        'sm' => 'px-2 py-0.5 text-[11px] rounded-md gap-1',
        default => 'px-2.5 py-1 text-xs rounded-lg gap-1.5',
    };

    $variantClasses = match($variant) {
        'success' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'warning' => 'bg-amber-50 text-amber-700 border-amber-200',
        'danger' => 'bg-rose-50 text-rose-700 border-rose-200',
        'info' => 'bg-sky-50 text-sky-700 border-sky-200',
        'purple' => 'bg-purple-50 text-purple-700 border-purple-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $dotColor = match($variant) {
        'success' => 'bg-emerald-500',
        'warning' => 'bg-amber-500',
        'danger' => 'bg-rose-500',
        'info' => 'bg-sky-500',
        'purple' => 'bg-purple-500',
        default => 'bg-slate-400',
    };

    $classes = "{$baseClasses} {$sizeClasses} {$variantClasses}";
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if ($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }} shrink-0"></span>
    @endif
    @if ($icon)
        <x-icon :name="$icon" class="w-3.5 h-3.5 shrink-0" />
    @endif
    <span>{{ $slot }}</span>
</span>

