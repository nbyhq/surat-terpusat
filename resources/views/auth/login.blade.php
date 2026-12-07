<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | SURAT TERPUSAT</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 font-sans">

    <main class="flex min-h-screen items-center justify-center px-5 py-10">

        <div class="w-full max-w-md">

            <!-- Brand -->
            <div class="mb-8 text-center">

                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-900 text-xl font-bold text-white shadow-lg">
                    ST
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    SURAT TERPUSAT
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Corporate Mail & Package Management
                </p>

            </div>

            <!-- Login Card -->
            <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-xl shadow-slate-200/60 sm:p-9">

                <div class="mb-7">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Selamat Datang
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Silakan masuk menggunakan akun Anda.
                    </p>
                </div>

                <!-- Status Message -->
                @if (session('status'))
                    <div class="mb-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                    <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.store') }}" method="POST" class="space-y-5">

                    @csrf

                    <!-- Username -->
                    <div>
                        <label for="username" class="mb-2 block text-sm font-medium text-slate-700">
                            Username
                        </label>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            required
                            autofocus
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
                            Password
                        </label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                        >
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-600"
                        >

                        <label for="remember" class="ml-2 text-sm text-slate-600">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 focus:outline-none focus:ring-4 focus:ring-slate-900/20"
                    >
                        Masuk ke Aplikasi
                    </button>

                </form>

            </div>

            <p class="mt-6 text-center text-xs text-slate-500">
                SURAT TERPUSAT &copy; {{ date('Y') }}
                <br>
                Sistem Pengelolaan Surat dan Paket Perusahaan
            </p>

        </div>

    </main>

</body>
</html>
