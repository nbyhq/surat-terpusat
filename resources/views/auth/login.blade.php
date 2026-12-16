<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f3f6fb">
    <meta name="description" content="Portal internal PT INTI untuk pengelolaan surat dan paket.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>Masuk | SURAT TERPUSAT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/surat-terpusat-favicon.png') }}">
</head>

<body class="st-login-page">
    <div class="st-login-backdrop" aria-hidden="true"></div>

    <main class="st-login-shell">
        <section class="st-login-card" aria-label="Login SURAT TERPUSAT">
            <aside class="st-login-visual">
                <img
                    class="st-login-visual-image"
                    src="{{ asset('images/gedung-inti-login.webp') }}"
                    alt="Gedung PT Industri Telekomunikasi Indonesia (Persero)"
                    fetchpriority="high"
                >
                <div class="st-login-visual-overlay" aria-hidden="true"></div>

                <div class="st-login-visual-content">
                    <span class="st-login-kicker">
                        <span aria-hidden="true"></span>
                        PORTAL INTERNAL PT INTI
                    </span>

                    <h1>Pengelolaan surat dan paket <em>dalam satu alur.</em></h1>
                    <p>
                        Satu portal untuk mencatat kiriman, memantau pengambilan,
                        dan mengelola proses serah terima dengan lebih tertata.
                    </p>
                </div>

                <div class="st-login-visual-footer">
                    <span class="st-login-footer-mark" aria-hidden="true"></span>
                    <span>PENCATATAN</span>
                    <i aria-hidden="true"></i>
                    <span>MONITORING</span>
                    <i aria-hidden="true"></i>
                    <span>SERAH TERIMA</span>
                </div>
            </aside>

            <section class="st-login-content" aria-labelledby="login-title">
                <div class="st-login-content-inner">
                    <div class="st-login-content-brand">
                        <a href="{{ route('login') }}" aria-label="SURAT TERPUSAT oleh INTI">
                            <img
                                src="{{ asset('images/surat-terpusat-logo.png') }}"
                                alt="Logo INTI SURAT TERPUSAT"
                                class="st-login-content-brand-image"
                                width="1314"
                                height="717"
                                fetchpriority="high"
                            >
                        </a>
                    </div>

                    <div class="st-login-heading">

                    </div>

                    @if (session('status'))
                        <div class="st-login-alert st-login-alert--success" role="status">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="st-login-alert st-login-alert--error" role="alert">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="1.6"/>
                                <path d="M10 6v4.5M10 13.5v.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                            <span>{{ $errors->first() }}</span>
                        </div>
                    @endif

                    <form action="{{ route('login.store') }}" method="POST" class="st-login-form" data-login-form>
                        @csrf

                        <div class="st-login-field">
                            <label for="username">Username</label>
                            <div class="st-login-input-wrap">
                                <svg class="st-login-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M5 20a7 7 0 0 1 14 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                </svg>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    value="{{ old('username') }}"
                                    placeholder="Masukkan username"
                                    autocomplete="username"
                                    autocapitalize="none"
                                    spellcheck="false"
                                    required
                                    autofocus
                                    class="st-login-input"
                                >
                            </div>
                        </div>

                        <div class="st-login-field">
                            <label for="password">Password</label>
                            <div class="st-login-input-wrap">
                                <svg class="st-login-input-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <rect x="4.5" y="10" width="15" height="10" rx="2.2" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M8 10V7a4 4 0 1 1 8 0v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                </svg>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                    class="st-login-input st-login-input--password"
                                    data-password-input
                                >
                                <button
                                    type="button"
                                    class="st-login-password-toggle"
                                    data-password-toggle
                                    aria-label="Tampilkan password"
                                    aria-pressed="false"
                                >
                                    <svg data-eye-show viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M2.8 12s3.3-6 9.2-6 9.2 6 9.2 6-3.3 6-9.2 6-9.2-6-9.2-6Z" stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                                    </svg>
                                    <svg data-eye-hide viewBox="0 0 24 24" fill="none" aria-hidden="true" hidden>
                                        <path d="m3 3 18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c5.9 0 9.2 6 9.2 6a15.4 15.4 0 0 1-3 3.5M6.2 6.3C4 7.8 2.8 12 2.8 12s3.3 6 9.2 6c1.3 0 2.4-.3 3.4-.8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="st-login-options">
                            <label class="st-login-remember" for="remember">
                                <input type="checkbox" id="remember" name="remember" value="1">
                                <span class="st-login-checkbox" aria-hidden="true"></span>
                                <span>Ingat saya</span>
                            </label>
                        </div>

                        <button type="submit" class="st-login-submit" data-login-submit>
                            <span data-submit-label>Masuk ke Aplikasi</span>
                            <svg class="st-login-submit-arrow" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M3.5 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="st-login-spinner" data-submit-spinner hidden aria-hidden="true"></span>
                        </button>
                    </form>

                    <div class="st-login-security-note">
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M10 2.5 16 5v4.6c0 3.6-2.4 6.3-6 7.9-3.6-1.6-6-4.3-6-7.9V5l6-2.5Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                            <path d="m7.5 9.8 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span>Akses terbatas untuk pengguna yang terdaftar.</span>
                    </div>
                </div>

                <footer class="st-login-content-footer">
                    <span>© {{ date('Y') }} SURAT TERPUSAT</span>
                    <span>PT Industri Telekomunikasi Indonesia (Persero)</span>
                </footer>
            </section>
        </section>

    </main>
</body>
</html>
