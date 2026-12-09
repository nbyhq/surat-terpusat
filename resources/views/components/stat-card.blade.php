@props([
    'label',
    'value',
    'iconBackground' => 'bg-blue-50',
    'iconColor' => 'text-blue-600',
])

@php
    $theme = match ($iconColor) {
        'text-amber-600' => [
            'accent' => 'from-amber-400 via-orange-400 to-yellow-300',
            'wash' => 'from-amber-50/80 via-white to-white',
            'glow' => 'bg-amber-200/70',
            'dot' => 'bg-amber-500',
            'line' => 'from-amber-400 to-orange-300',
            'ring' => 'ring-amber-100',
        ],
        'text-emerald-600' => [
            'accent' => 'from-emerald-500 via-teal-400 to-green-300',
            'wash' => 'from-emerald-50/80 via-white to-white',
            'glow' => 'bg-emerald-200/70',
            'dot' => 'bg-emerald-500',
            'line' => 'from-emerald-500 to-teal-300',
            'ring' => 'ring-emerald-100',
        ],
        'text-indigo-600' => [
            'accent' => 'from-indigo-500 via-violet-400 to-blue-300',
            'wash' => 'from-indigo-50/80 via-white to-white',
            'glow' => 'bg-indigo-200/70',
            'dot' => 'bg-indigo-500',
            'line' => 'from-indigo-500 to-violet-300',
            'ring' => 'ring-indigo-100',
        ],
        'text-slate-500' => [
            'accent' => 'from-slate-400 via-slate-300 to-gray-200',
            'wash' => 'from-slate-50/90 via-white to-white',
            'glow' => 'bg-slate-200/80',
            'dot' => 'bg-slate-400',
            'line' => 'from-slate-400 to-slate-300',
            'ring' => 'ring-slate-200',
        ],
        default => [
            'accent' => 'from-blue-500 via-sky-400 to-cyan-300',
            'wash' => 'from-blue-50/80 via-white to-white',
            'glow' => 'bg-blue-200/70',
            'dot' => 'bg-blue-500',
            'line' => 'from-blue-500 to-cyan-300',
            'ring' => 'ring-blue-100',
        ],
    };
@endphp

<article class="group relative isolate flex min-h-[164px] flex-col items-center overflow-hidden rounded-2xl border border-slate-200/80 bg-white px-5 pb-5 pt-5 text-center shadow-[0_8px_26px_-20px_rgba(15,23,42,0.35)] transition-all duration-300 hover:-translate-y-1 hover:border-slate-300 hover:shadow-[0_18px_38px_-22px_rgba(15,23,42,0.28)]">
    {{-- Soft gradient surface and colored accent --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-br {{ $theme['wash'] }}"></div>
    <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r {{ $theme['accent'] }}"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -right-8 -top-9 h-28 w-28 rounded-full {{ $theme['glow'] }} opacity-60 blur-2xl transition-transform duration-500 group-hover:scale-125"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-12 -left-8 h-24 w-24 rounded-full {{ $theme['glow'] }} opacity-30 blur-2xl"></div>

    {{-- Label --}}
    <div class="relative flex min-h-[18px] items-center justify-center gap-2">
        <span aria-hidden="true" class="h-1.5 w-1.5 rounded-full {{ $theme['dot'] }} shadow-[0_0_0_3px_rgba(148,163,184,0.10)]"></span>
        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-slate-500">
            {{ $label }}
        </p>
    </div>

    {{-- Main statistic --}}
    <p class="relative mt-2 text-[2rem] font-bold leading-none tracking-[-0.045em] tabular-nums text-slate-900">
        {{ $value }}
    </p>

    <span aria-hidden="true" class="relative mt-3 h-[3px] w-9 rounded-full bg-gradient-to-r {{ $theme['line'] }} opacity-90"></span>

    {{-- Icon badge --}}
    <span aria-hidden="true" class="relative mt-3.5 flex h-11 w-11 items-center justify-center rounded-2xl {{ $iconBackground }} {{ $iconColor }} ring-4 ring-white/90 shadow-[0_7px_16px_-9px_rgba(15,23,42,0.45)] transition duration-300 group-hover:scale-105 group-hover:-rotate-3">
        {{ $slot }}
    </span>
</article>
