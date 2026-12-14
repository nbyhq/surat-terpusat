@props(['items'])

@php
    $tones = [
        'blue' => ['bg' => 'bg-blue-50', 'color' => 'text-blue-600'],
        'amber' => ['bg' => 'bg-amber-50', 'color' => 'text-amber-600'],
        'emerald' => ['bg' => 'bg-emerald-50', 'color' => 'text-emerald-600'],
        'indigo' => ['bg' => 'bg-indigo-50', 'color' => 'text-indigo-600'],
        'slate' => ['bg' => 'bg-slate-100', 'color' => 'text-slate-500'],
    ];
@endphp

<section class="st-metric-grid" aria-label="Ringkasan statistik">
    @foreach ($items as $item)
        @php
            $tone = $tones[$item['tone'] ?? 'blue'] ?? $tones['blue'];
        @endphp

        <article class="st-metric-card">
            <span class="st-metric-card__icon {{ $tone['bg'] }} {{ $tone['color'] }}" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    @switch($item['icon'])
                        @case('mail')
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                            @break
                        @case('clock')
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                            @break
                        @case('package')
                            <path d="m21 8-9-5-9 5v8l9 5 9-5V8Z"/>
                            <path d="m3.3 7.8 8.7 5 8.7-5M12 22v-9.2"/>
                            @break
                        @case('building')
                            <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/>
                            @break
                        @case('check')
                            <circle cx="12" cy="12" r="9"/>
                            <path d="m8 12 2.5 2.5L16 9"/>
                            @break
                        @case('minus')
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M8 12h8"/>
                            @break
                        @case('user')
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21a8 8 0 0 1 16 0"/>
                            @break
                        @case('activity')
                            <path d="M3 12h4l3-8 4 16 3-8h4"/>
                            @break
                        @case('today')
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18m-11 5 2 2 4-4"/>
                            @break
                        @case('calendar')
                            <rect x="3" y="5" width="18" height="16" rx="2"/>
                            <path d="M16 3v4M8 3v4M3 10h18M8 14h2M14 14h2M8 18h2"/>
                            @break
                    @endswitch
                </svg>
            </span>

            <p class="st-metric-card__text">
                <span class="st-metric-card__label">{{ $item['label'] }}:</span>
                <strong class="st-metric-card__value">{{ $item['value'] }}</strong>
            </p>
        </article>
    @endforeach
</section>
