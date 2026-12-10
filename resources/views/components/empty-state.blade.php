@props([
    'icon' => 'inbox',
    'title' => 'Belum Ada Data',
    'description' => 'Data operasional untuk bagian ini belum tersedia di database.',
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center p-8 sm:p-12 bg-white rounded-2xl border border-dashed border-slate-200']) }}>
    <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
        <x-icon :name="$icon" class="w-7 h-7 text-slate-400" />
    </div>

    <h3 class="text-base font-semibold text-slate-900 mb-1">
        {{ $title }}
    </h3>

    <p class="text-xs sm:text-sm text-slate-500 max-w-sm mb-6 leading-relaxed">
        {{ $description }}
    </p>

    @if ($slot->isNotEmpty())
        <div class="flex items-center space-x-3">
            {{ $slot }}
        </div>
    @endif
</div>

