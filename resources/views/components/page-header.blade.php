@props([
    'title' => '',
    'subtitle' => '',
    'backRoute' => null,
    'backLabel' => 'Kembali',
    'theme' => 'carbon', // dark default
])

@php
    $themes = [
        // Semua tema diarahkan ke nuansa gelap netral
        'carbon' => [
            'bg' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-800/75',
            'border' => 'border-slate-700/60',
            'shadow' => 'shadow-slate-900/50',
            'icon' => 'from-slate-600 to-emerald-400',
        ],
        'ocean' => [
            'bg' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-800/75',
            'border' => 'border-slate-700/60',
            'shadow' => 'shadow-slate-900/50',
            'icon' => 'from-slate-600 to-emerald-400',
        ],
        'sunset' => [
            'bg' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-800/75',
            'border' => 'border-slate-700/60',
            'shadow' => 'shadow-slate-900/50',
            'icon' => 'from-slate-600 to-emerald-400',
        ],
        'forest' => [
            'bg' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-800/75',
            'border' => 'border-slate-700/60',
            'shadow' => 'shadow-slate-900/50',
            'icon' => 'from-slate-600 to-emerald-400',
        ],
        'violet' => [
            'bg' => 'bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-slate-800/75',
            'border' => 'border-slate-700/60',
            'shadow' => 'shadow-slate-900/50',
            'icon' => 'from-slate-600 to-emerald-400',
        ],
    ];

    $variant = $themes[$theme] ?? $themes['carbon'];
@endphp

<div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
    <div
        class="flex flex-1 items-center justify-between gap-4 rounded-2xl border {{ $variant['border'] }} {{ $variant['bg'] }} px-6 py-5 shadow-xl {{ $variant['shadow'] }}">
        <div class="flex items-center gap-3">
            <span
                class="inline-flex h-11 w-11 items-center justify-center rounded-xl bg-linear-to-br {{ $variant['icon'] }} text-white">
                <i class="fa-solid fa-layer-group"></i>
            </span>
            <div>
                <h3 class="text-xl font-semibold text-rose-50 leading-tight">{{ $title }}</h3>
                @if ($subtitle)
                    <p class="text-xs text-rose-200/80">{{ $subtitle }}</p>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($backRoute)
                <a href="{{ $backRoute }}"
                    class="inline-flex items-center gap-2 rounded-lg border {{ $variant['border'] }} bg-white/5 px-3 py-2 text-xs font-semibold text-rose-100 transition hover:border-white/50 hover:text-white">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    {{ $backLabel }}
                </a>
            @endif
            {{ $actions ?? '' }}
        </div>
    </div>
</div>
