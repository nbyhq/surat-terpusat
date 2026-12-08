<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | SURAT TERPUSAT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800 antialiased">

    @php
        $currentUser = auth()->user();
        $dashboardRoute = 'operator.dashboard';
    @endphp

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-950 text-white transition-transform duration-300 ease-in-out lg:translate-x-0">

        <div class="flex h-20 items-center justify-between border-b border-white/10 px-6">
            <a href="{{ route('operator.dashboard') }}" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-lg font-bold text-white">ST</div>
                <div>
                    <p class="text-sm font-bold tracking-wide text-white">SURAT TERPUSAT</p>
                    <p class="mt-0.5 text-xs text-slate-400">Mail Management System</p>
                </div>
            </a>

            <button type="button" data-sidebar-close class="rounded-lg p-2 text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m18 6-12 12M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="mx-4 mt-6 rounded-xl border border-white/10 bg-white/5 p-4">
            <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Pengguna aplikasi</p>
            <div class="mt-2 flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ $currentUser->name }}</p>
                    <p class="mt-0.5 text-xs text-slate-400">Operator</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 space-y-7 overflow-y-auto px-4 py-7">

            <div>
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Menu Utama</p>
                <a href="{{ route('operator.dashboard') }}"
                   class="{{ request()->routeIs('operator.dashboard') ? 'bg-blue-600 text-white shadow-lg shadow-blue-950/30' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                    </svg>
                    Dashboard
                </a>
            </div>

            <div>
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Operasional</p>
                <div class="space-y-1">
                    <a href="{{ route('operator.incoming-items.create') }}"
                       class="{{ request()->routeIs('operator.incoming-items.create') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 5v14M5 12h14"/>
                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                        </svg>
                        Input Surat Datang
                    </a>

                    <a href="{{ route('operator.incoming-items.index') }}"
                       class="{{ request()->routeIs('operator.incoming-items.index') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Monitoring Surat
                    </a>

                    <a href="{{ route('operator.handovers.index') }}"
                       class="{{ request()->routeIs('operator.handovers.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="m5 12 4 4L19 6"/>
                            <circle cx="12" cy="12" r="10"/>
                        </svg>
                        Serah Terima
                    </a>
                </div>
            </div>

            <div>
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Data Master</p>
                <div class="space-y-1">
                    <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-3 text-sm text-slate-500" aria-disabled="true">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                        Data Pegawai
                        <span class="ml-auto text-[10px] text-slate-600">Segera</span>
                    </div>

                    <a href="{{ route('operator.tenants.index') }}"
                       class="{{ request()->routeIs('operator.tenants.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-3"/>
                        </svg>
                        Data Tenant
                    </a>

                    <a href="{{ route('operator.office-boys.index') }}"
                       class="{{ request()->routeIs('operator.office-boys.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M5 21a7 7 0 0 1 14 0"/>
                        </svg>
                        Data OB
                    </a>
                </div>
            </div>

            <div>
                <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Administrasi</p>
                <div class="space-y-1">
                    <div class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-3 text-sm text-slate-500" aria-disabled="true">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M4 19V5M4 19h16M8 15l3-4 3 2 4-6"/>
                        </svg>
                        Laporan
                        <span class="ml-auto text-[10px] text-slate-600">Segera</span>
                    </div>
                    <a href="{{ route('operator.activity-logs.index') }}"
                       class="{{ request()->routeIs('operator.activity-logs.*') ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-white/5 hover:text-white' }} flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium transition">
                        <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 8v4l3 2"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                        Activity Log
                    </a>
                </div>
            </div>

        </nav>

        <div class="border-t border-white/10 p-5">
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                <span class="text-xs text-slate-400">Environment Development</span>
            </div>
            <p class="mt-3 text-[11px] text-slate-600">
                SURAT TERPUSAT &copy; {{ date('Y') }}<br>Versi 0.1.0
            </p>
        </div>
    </aside>

    <div class="min-h-screen lg:pl-72">
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <button type="button" data-sidebar-open class="rounded-xl border border-slate-200 p-2.5 text-slate-600 transition hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div>
                    <p class="text-sm font-semibold text-slate-900">@yield('topbar-title', 'Workspace')</p>
                    <p class="mt-1 hidden text-xs text-slate-500 sm:block">Sistem Pengelolaan Surat dan Paket Perusahaan</p>
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-5">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">{{ $currentUser->name }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Operator</p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                    {{ strtoupper(substr($currentUser->name, 0, 1)) }}
                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M10 17l5-5-5-5M15 12H3"/>
                            <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                        </svg>
                        <span class="hidden sm:inline">Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="mx-auto w-full max-w-screen-2xl px-4 py-7 sm:px-6 sm:py-8 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    {{ session('status') }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-white px-4 py-5 text-center sm:px-6 lg:px-8">
            <p class="text-xs text-slate-400">
                SURAT TERPUSAT &copy; {{ date('Y') }}. Sistem Pengelolaan Surat dan Paket Perusahaan.
            </p>
        </footer>
    </div>
</body>
</html>
