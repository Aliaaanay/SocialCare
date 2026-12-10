@props([
    'title' => null,
    'subtitle' => null,
    'headerAction' => null,
    'footer' => null,
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden']) }}>
    @if ($title || isset($header) || $headerAction)
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                @if (isset($header))
                    {{ $header }}
                @else
                    <h3 class="text-base font-semibold text-slate-900 leading-tight">{{ $title }}</h3>
                    @if ($subtitle)
                        <p class="text-xs text-slate-500 mt-0.5">{{ $subtitle }}</p>
                    @endif
                @endif
            </div>

            @if ($headerAction || isset($action))
                <div class="flex items-center space-x-2 shrink-0">
                    {{ $headerAction ?? $action }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $padding }}">
        {{ $slot }}
    </div>

    @if ($footer || isset($footerSlot))
        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 text-xs text-slate-600">
            {{ $footer ?? $footerSlot }}
        </div>
    @endif
</div>

