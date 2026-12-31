@extends('layouts.app')

@section('title', 'Ganti Password')
@section('topbar-title', 'Ganti Password')

@section('content')
    <div class="st-page-shell">
        <section class="st-page-header st-page-header--form">
            <div class="st-page-heading">
                <p class="st-page-eyebrow">AKUN</p>
                <h1 class="st-page-title">Ganti Password</h1>
                <p class="st-page-description">Gunakan minimal 8 karakter dan jangan bagikan password kepada siapa pun.</p>
            </div>
        </section>

        <form action="{{ route('operator.password.update') }}" method="POST"
              class="max-w-xl space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            @foreach ([
                'current_password' => ['Password lama', 'current-password'],
                'password' => ['Password baru', 'new-password'],
                'password_confirmation' => ['Konfirmasi password baru', 'new-password'],
            ] as $field => [$label, $autocomplete])
                <div>
                    <label for="{{ $field }}" class="mb-1.5 block text-sm font-semibold text-slate-700">{{ $label }}</label>
                    <div class="relative">
                        <input type="password" id="{{ $field }}" name="{{ $field }}" required
                               autocomplete="{{ $autocomplete }}"
                               class="w-full rounded-xl border border-slate-200 py-2.5 pl-3 pr-11 text-sm focus:border-blue-500 focus:outline-none focus:ring-4 focus:ring-blue-500/10">
                        <button type="button" data-eye="{{ $field }}" aria-label="Tampilkan password" aria-pressed="false"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-slate-700">
                            <svg class="h-5 w-5" data-show viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                <path d="M2.8 12s3.3-6 9.2-6 9.2 6 9.2 6-3.3 6-9.2 6-9.2-6-9.2-6Z"/><circle cx="12" cy="12" r="2.5"/>
                            </svg>
                            <svg class="hidden h-5 w-5" data-hide viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18M10.6 6.2A9.8 9.8 0 0 1 12 6c5.9 0 9.2 6 9.2 6a15.4 15.4 0 0 1-3 3.5M6.2 6.3C4 7.8 2.8 12 2.8 12s3.3 6 9.2 6c1.3 0 2.4-.3 3.4-.8"/>
                            </svg>
                        </button>
                    </div>
                    @error($field)
                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach

            <div class="flex justify-end">
                <button type="submit" class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Simpan Password
                </button>
            </div>
        </form>
    </div>

    <script>
        // Klik salah satu ikon mata: semua kolom password ikut berubah.
        const eyeButtons = document.querySelectorAll('[data-eye]');

        eyeButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const reveal = button.getAttribute('aria-pressed') !== 'true';

                eyeButtons.forEach((other) => {
                    document.getElementById(other.dataset.eye).type = reveal ? 'text' : 'password';
                    other.setAttribute('aria-pressed', String(reveal));
                    other.setAttribute('aria-label', reveal ? 'Sembunyikan password' : 'Tampilkan password');
                    other.querySelector('[data-show]').classList.toggle('hidden', reveal);
                    other.querySelector('[data-hide]').classList.toggle('hidden', !reveal);
                });
            });
        });
    </script>
@endsection
