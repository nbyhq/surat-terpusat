<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f7fc">
    <meta name="description" content="Portal internal untuk pengelolaan surat dan paket perusahaan.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <title>Masuk | Portal Operasional</title>
    <link rel="icon" type="image/png" href="{{ asset('images/surat-terpusat-icon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="st-login-page">
    <div class="st-login-backdrop" aria-hidden="true">
        <span class="st-login-backdrop-orb st-login-backdrop-orb--one"></span>
        <span class="st-login-backdrop-orb st-login-backdrop-orb--two"></span>
        <span class="st-login-backdrop-grid"></span>
    </div>

    <main class="st-login-shell">
        <section class="st-login-card" aria-label="Login SURAT TERPUSAT">
            {{-- Brand and product introduction --}}
            <aside class="st-login-visual">
                <div class="st-login-visual-glow st-login-visual-glow--one" aria-hidden="true"></div>
                <div class="st-login-visual-glow st-login-visual-glow--two" aria-hidden="true"></div>

                <a href="{{ route('login') }}" class="st-login-brand st-login-brand--wordmark" aria-label="Logo Surat Terpusat">
                    <img src="{{ asset('images/surat-terpusat-wordmark.png') }}" alt="Logo Surat Terpusat" class="st-login-brand-image">
                </a>

                <div class="st-login-hero-copy">
                    <span class="st-login-kicker"><span></span> PORTAL OPERASIONAL</span>
                    <h1>Semua kiriman,<br><em>dalam satu</em><br>sistem terpusat.</h1>
                    <p>Kelola pencatatan surat, paket, dan proses serah terima dengan alur kerja yang lebih tertata.</p>
                </div>

                {{-- Decorative illustration --}}
                <div class="st-login-art" aria-hidden="true">
                    <div class="st-login-art-orbit st-login-art-orbit--outer"></div>
                    <div class="st-login-art-orbit st-login-art-orbit--inner"></div>
                    <div class="st-login-art-paper">
                        <div class="st-login-art-paper-top"><span></span><span></span><span></span></div>
                        <div class="st-login-art-envelope">
                            <svg viewBox="0 0 160 112" fill="none">
                                <rect x="8" y="10" width="144" height="92" rx="13" fill="#F8FBFF"/>
                                <path d="M13 22 80 70l67-48" stroke="#B7CCF8" stroke-width="7" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="m13 94 48-39M147 94 99 55" stroke="#D8E4FA" stroke-width="6" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <div class="st-login-art-lines"><span></span><span></span><span></span></div>
                    </div>
                    <div class="st-login-art-parcel">
                        <svg viewBox="0 0 100 100" fill="none">
                            <path d="m12 31 38-20 38 20v42L50 94 12 73V31Z" fill="#D7E5FF"/>
                            <path d="m12 31 38 21 38-21M50 52v42" stroke="#6D96E8" stroke-width="3" stroke-linejoin="round"/>
                            <path d="m37 18 38 21v16" stroke="#6D96E8" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M50 52 88 31" stroke="#6D96E8" stroke-width="3"/>
                        </svg>
                    </div>
                    <div class="st-login-art-spark st-login-art-spark--one"></div>
                    <div class="st-login-art-spark st-login-art-spark--two"></div>
                </div>

                <div class="st-login-visual-footer">
                    <span class="st-login-footer-dot"></span>
                    <span>PENCATATAN</span><i></i><span>MONITORING</span><i></i><span>SERAH TERIMA</span>
                </div>
            </aside>

            {{-- Login form --}}
            <div class="st-login-content">
                <div class="st-login-content-inner">
                    <div class="st-login-mobile-brand">
                        <img src="{{ asset('images/surat-terpusat-wordmark.png') }}" alt="Logo Surat Terpusat" class="st-login-mobile-brand-image">
                    </div>

                    <div class="st-login-heading">
                        <span class="st-login-eyebrow">AKSES OPERATOR</span>
                        <h2>Selamat datang kembali</h2>
                        <p>Masuk untuk melanjutkan pengelolaan surat dan paket.</p>
                    </div>

                    @if (session('status'))
                        <div class="st-login-alert st-login-alert--success" role="status">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m4 10 4 4 8-8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="st-login-alert st-login-alert--error" role="alert">
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7.5" stroke="currentColor" stroke-width="1.6"/><path d="M10 6v4.5M10 13.5v.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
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
                            <div class="st-login-label-row">
                                <label for="password">Password</label>
                            </div>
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

                <div class="st-login-content-footer">
                    <img src="{{ asset('images/surat-terpusat-wordmark.png') }}" alt="Logo Surat Terpusat" class="st-login-footer-logo">
                    <span>Sistem Pengelolaan Surat dan Paket</span>
                </div>
            </div>
        </section>

        <p class="st-login-bottom-caption">PLATFORM PENGELOLAAN KIRIMAN</p>
    </main>
</body>
</html>
