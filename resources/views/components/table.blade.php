@props([
    'pagination' => null,
])

<div class="w-full bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table {{ $attributes->merge(['class' => 'w-full text-left border-collapse text-sm text-slate-700']) }}>
            @if (isset($header))
                <thead class="bg-slate-50/80 border-b border-slate-200/80 text-xs font-semibold text-slate-500 uppercase tracking-wider select-none">
                    {{ $header }}
                </thead>
            @endif

            <tbody class="divide-y divide-slate-100">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if ($pagination || isset($footer))
        <div class="px-6 py-3.5 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
            {{ $pagination ?? $footer }}
        </div>
    @endif
</div>

