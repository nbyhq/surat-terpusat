<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <title>@yield('title', 'Dashboard') | Portal Operasional</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>
<body class="flex min-h-screen flex-col bg-slate-50 font-sans text-slate-800 antialiased">
    @php
        $currentUser = auth()->user();
        $userName = $currentUser?->name ?? 'Operator';
        $userInitial = strtoupper(mb_substr($userName, 0, 1));
        $isDashboard = request()->routeIs('operator.dashboard');
        $isMailArea = request()->routeIs('operator.incoming-items.*', 'operator.handovers.*');
        $isTenant = request()->routeIs('operator.tenants.*');
        $isOfficeBoy = request()->routeIs('operator.office-boys.*');
        $isMasterData = $isTenant || $isOfficeBoy;
        $isActivity = request()->routeIs('operator.activity-logs.*');
        $isReport = request()->routeIs('operator.reports.*');
    @endphp

    <header class="sticky top-0 z-40 shrink-0 border-b border-slate-200/80 bg-white/95 shadow-[0_2px_12px_rgba(15,23,42,0.03)] backdrop-blur">
        <div class="mx-auto flex min-h-[76px] max-w-[1600px] items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            {{-- Official INTI / SURAT TERPUSAT logo --}}
            {{-- Official stacked INTI / SURAT TERPUSAT logo --}}
            <a href="{{ route('operator.dashboard') }}"
               class="st-app-brand focus:outline-none focus:ring-4 focus:ring-blue-500/10"
               aria-label="Logo INTI SURAT TERPUSAT - Dashboard">
                <img src="{{ asset('images/surat-terpusat-logo.png') }}"
                     alt="INTI SURAT TERPUSAT"
                     class="st-app-brand-image"
                     fetchpriority="high">
            </a>

            {{-- Desktop navigation --}}
            <nav class="hidden min-w-0 flex-1 items-center justify-center gap-1 xl:flex" aria-label="Navigasi utama">
                <a
                    href="{{ route('operator.dashboard') }}"
                    @if ($isDashboard) aria-current="page" @endif
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isDashboard ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    <svg class="h-4 w-4 shrink-0 {{ $isDashboard ? 'text-blue-700' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>
                    </svg>
                    Dashboard
                </a>

                <a
                    href="{{ route('operator.incoming-items.index') }}"
                    @if ($isMailArea) aria-current="page" @endif
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isMailArea ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    <svg class="h-4 w-4 shrink-0 {{ $isMailArea ? 'text-blue-700' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5z"/><path d="m5 7 7 5.5L19 7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Surat & Paket
                </a>

                <details class="st-master-data-menu {{ $isMasterData ? 'is-active' : '' }}" data-master-data-menu>
                    <summary class="st-master-data-trigger {{ $isMasterData ? 'is-active' : '' }}" aria-label="Buka menu Master Data">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M3.5 20.5h17M5.5 20.5V5.8l6.5-2.3v17M18.5 20.5V10l-6.5-2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M8.5 8h.5m-.5 3h.5m-.5 3h.5m6.5-1h.5m-.5 3h.5" stroke-linecap="round"/>
                        </svg>
                        <span>Master Data</span>
                        <svg class="st-master-data-chevron h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </summary>

                    <div class="st-master-data-dropdown" aria-label="Menu Master Data">
                        <a href="{{ route('operator.tenants.index') }}"
                           @if ($isTenant) aria-current="page" @endif
                           class="st-master-data-link {{ $isTenant ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M3.5 20.5h17M5.5 20.5V5.8l6.5-2.3v17M18.5 20.5V10l-6.5-2.2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Data Tenant
                        </a>
                        <a href="{{ route('operator.office-boys.index') }}"
                           @if ($isOfficeBoy) aria-current="page" @endif
                           class="st-master-data-link {{ $isOfficeBoy ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke-linecap="round"/>
                            </svg>
                            Data Office Boy
                        </a>
                    </div>
                </details>

                <a
                    href="{{ route('operator.activity-logs.index') }}"
                    @if ($isActivity) aria-current="page" @endif
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isActivity ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    <svg class="h-4 w-4 shrink-0 {{ $isActivity ? 'text-blue-700' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.7"/><path d="M12 7v5l3.2 2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Aktivitas
                </a>

                <a
                    href="{{ route('operator.reports.index') }}"
                    @if ($isReport) aria-current="page" @endif
                    class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $isReport ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                >
                    <svg class="h-4 w-4 shrink-0 {{ $isReport ? 'text-blue-700' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M14 3.5H7A2.5 2.5 0 0 0 4.5 6v12A2.5 2.5 0 0 0 7 20.5h10a2.5 2.5 0 0 0 2.5-2.5V9L14 3.5Z" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M14 3.5V9h5.5M8.5 13h7m-7 3.5h4.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Laporan
                </a>
            </nav>

            {{-- User and responsive menu --}}
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">

                <details class="relative hidden sm:block" data-account-menu>
                    <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-full border border-blue-100 bg-blue-50 text-blue-700 transition hover:bg-blue-100 focus:outline-none focus:ring-4 focus:ring-blue-500/10 [&::-webkit-details-marker]:hidden" aria-label="Menu akun" title="Akun">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
                    </summary>

                    <div class="absolute right-0 top-full z-50 mt-2 w-60 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10">
                        <div class="border-b border-slate-100 px-3 pb-3 pt-2">
                            <p class="truncate text-sm font-bold text-slate-800">{{ $userName }}</p>
                            <p class="truncate text-xs text-slate-400">{{ '@' . $currentUser?->username }}</p>
                        </div>
                        <a href="{{ route('operator.password.edit') }}" class="mt-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                            Ganti Password
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                                Keluar
                            </button>
                        </form>
                    </div>
                </details>

                <script>
                    document.addEventListener('click', (event) => {
                        document.querySelectorAll('[data-account-menu][open]').forEach((menu) => {
                            if (!menu.contains(event.target)) menu.open = false;
                        });
                    });
                </script>

                <details class="relative xl:hidden">
                    <summary class="flex h-10 cursor-pointer list-none items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 [&::-webkit-details-marker]:hidden">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" stroke-linecap="round"/>
                        </svg>
                        <span class="hidden sm:inline">Menu</span>
                    </summary>
                    <nav class="absolute right-0 top-full z-50 mt-3 w-64 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10" aria-label="Navigasi utama">
                        <a href="{{ route('operator.dashboard') }}" @if ($isDashboard) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ $isDashboard ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('operator.incoming-items.index') }}" @if ($isMailArea) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ $isMailArea ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 7.5A2.5 2.5 0 0 1 6.5 5h11A2.5 2.5 0 0 1 20 7.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 16.5z"/><path d="m5 7 7 5.5L19 7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Surat & Paket
                        </a>
                        <details class="st-mobile-master-data-menu {{ $isMasterData ? 'is-active' : '' }}" data-master-data-menu>
                            <summary class="st-mobile-master-data-trigger {{ $isMasterData ? 'is-active' : '' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path d="M3.5 20.5h17M5.5 20.5V5.8l6.5-2.3v17M18.5 20.5V10l-6.5-2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>Master Data</span>
                                <svg class="st-master-data-chevron ml-auto h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m7 10 5 5 5-5"/>
                                </svg>
                            </summary>
                            <div class="st-mobile-master-data-items">
                                <a href="{{ route('operator.tenants.index') }}"
                                   @if ($isTenant) aria-current="page" @endif
                                   class="st-master-data-link {{ $isTenant ? 'is-active' : '' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M3.5 20.5h17M5.5 20.5V5.8l6.5-2.3v17M18.5 20.5V10l-6.5-2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    Data Tenant
                                </a>
                                <a href="{{ route('operator.office-boys.index') }}"
                                   @if ($isOfficeBoy) aria-current="page" @endif
                                   class="st-master-data-link {{ $isOfficeBoy ? 'is-active' : '' }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <circle cx="12" cy="8" r="3.5"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0" stroke-linecap="round"/>
                                    </svg>
                                    Data Office Boy
                                </a>
                            </div>
                        </details>
                        <a href="{{ route('operator.activity-logs.index') }}" @if ($isActivity) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ $isActivity ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.7"/><path d="M12 7v5l3.2 2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Activity Log
                        </a>
                        <a href="{{ route('operator.reports.index') }}" @if ($isReport) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold {{ $isReport ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M14 3.5H7A2.5 2.5 0 0 0 4.5 6v12A2.5 2.5 0 0 0 7 20.5h10a2.5 2.5 0 0 0 2.5-2.5V9L14 3.5Z" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M14 3.5V9h5.5M8.5 13h7m-7 3.5h4.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Laporan
                        </a>
                        <div class="my-2 border-t border-slate-100"></div>
                        <div class="flex items-center gap-3 px-3 py-2 sm:hidden">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">{{ $userInitial }}</span>
                            <span class="min-w-0"><span class="block truncate text-xs font-bold text-slate-800">{{ $userName }}</span><span class="text-xs text-slate-400">Operator</span></span>
                        </div>
                        <a href="{{ route('operator.password.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 sm:hidden">
                            Ganti Password
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="sm:hidden">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-semibold text-red-600 hover:bg-red-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6" stroke-linecap="round"/></svg>
                                Keluar
                            </button>
                        </form>
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main class="mx-auto flex-1 w-full max-w-[1600px] px-4 py-5 sm:px-6 sm:py-6 lg:px-8 lg:py-7 ui-page-frame">
        @if (session('status'))
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 4 4L19 6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if (session('mail_warning'))
            <div class="mb-5 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800" role="alert">
                <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <span>{{ session('mail_warning') }}</span>
            </div>
        @endif

        <div class="ui-page-root">
            @yield('content')
        </div>
    </main>

    <footer class="mt-auto shrink-0 border-t border-slate-200/80 bg-white px-4 py-4 text-center sm:px-6 lg:px-8">
        <div class="mx-auto flex max-w-[1600px] flex-col items-center justify-center gap-2">
            <img src="{{ asset('images/surat-terpusat-logo.png') }}" alt="INTI SURAT TERPUSAT" class="st-app-footer-logo">
            <span class="text-xs text-slate-400">&copy; {{ date('Y') }} · Sistem Pengelolaan Surat dan Paket</span>
        </div>
    </footer>
</body>
</html>
