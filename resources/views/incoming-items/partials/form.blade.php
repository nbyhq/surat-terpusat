    {{-- Validation errors --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v5m0 3h.01"/>
                </svg>

                <div>
                    <p class="text-sm font-semibold text-red-800">
                        Data belum dapat disimpan.
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('operator.incoming-items.store') }}"
        method="POST" class="st-incoming-create-form space-y-3">

        @csrf

        <input type="hidden" name="return_to" value="{{ $returnTo ?? 'create' }}">


        {{-- Informasi Kiriman --}}
        <section class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 py-3 px-5">
                <h2 class="text-sm font-semibold text-slate-900">
                    Informasi Kiriman
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Informasi dasar surat atau paket yang diterima.
                </p>
            </div>

            <div class="grid gap-x-4 gap-y-3 p-4 sm:grid-cols-2">

                {{-- Tanggal dan waktu --}}
                <div>
                    <label for="arrived_at" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Tanggal dan Waktu Masuk <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="arrived_at"
                        name="arrived_at"
                        value="{{ old('arrived_at', now()->format('Y-m-d\TH:i')) }}"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                    @error('arrived_at')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Pengirim --}}
                <div>
                    <label for="sender_name" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Pengirim <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="sender_name"
                        name="sender_name"
                        value="{{ old('sender_name') }}"
                        placeholder="Contoh: PT Pos Indonesia"
                        maxlength="255"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                    @error('sender_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis --}}
                <div>
                    <label for="item_type" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Jenis Kiriman <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="item_type"
                            name="item_type"
                            required
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="letter" @selected(old('item_type', 'letter') === 'letter')>
                                Surat
                            </option>
                            <option value="package" @selected(old('item_type') === 'package')>
                                Paket
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>

                    @error('item_type')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Kategori --}}
                <div>
                    <label for="category" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Kategori <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="category"
                            name="category"
                            required
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="official" @selected(old('category', 'official') === 'official')>
                                Dinas
                            </option>
                            <option value="non_official" @selected(old('category') === 'non_official')>
                                Non Dinas
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>

                    @error('category')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Perihal --}}
                <div>
                    <label for="title" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Perihal / Nama Kiriman <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Contoh: Surat Undangan Rapat"
                        maxlength="255"
                        required
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nomor resi --}}
                <div>
                    <label for="tracking_number" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nomor Resi
                        <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>

                    <input
                        type="text"
                        id="tracking_number"
                        name="tracking_number"
                        value="{{ old('tracking_number') }}"
                        placeholder="Masukkan nomor resi"
                        maxlength="100"
                        class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                    @error('tracking_number')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                    @if ($errors->has('duplicate_tracking'))
                        <label class="mt-2 flex items-start gap-2 text-xs font-medium text-amber-700">
                            <input type="checkbox" name="confirm_duplicate" value="1"
                                class="mt-0.5 rounded border-slate-300">
                            <span>Tetap simpan, nomor resi ini memang untuk transaksi yang berbeda.</span>
                        </label>
                    @endif
                </div>

                {{-- Catatan tambahan --}}
                <div class="sm:col-span-2">
                    <label for="notes" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>

                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tambahkan informasi atau instruksi khusus terkait kiriman..."
                        class="w-full resize-y rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >{{ old('notes') }}</textarea>

                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-[11px] text-slate-400">Maksimal 1.000 karakter.</p>
                </div>

            </div>
        </section>


        {{-- Informasi Penerima --}}
        <section class="rounded-xl overflow-hidden border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 py-3 px-5">
                <h2 class="text-sm font-semibold text-slate-900">
                    Informasi Penerima
                </h2>
                <p class="mt-0.5 text-xs text-slate-500">
                    Tentukan pihak yang menjadi tujuan surat atau paket.
                </p>
            </div>

            <div class="st-incoming-create-recipient-grid grid grid-cols-1 items-end gap-3 p-4 lg:grid-cols-12">

                @php
                    $oldEmployee = $employees->firstWhere(
                        'nipeg',
                        old('employee_nipeg')
                    );

                    $oldEmployeeDivision = $oldEmployee?->division;

                    $oldDivisionFilter = $oldEmployee
                        ? (filled($oldEmployeeDivision)
                            ? trim($oldEmployeeDivision)
                            : '__NO_DIVISION__')
                        : '';

                    $hasEmployeesWithoutDivision = $employees->contains(
                        fn ($employee) => blank($employee->division)
                    );
                @endphp


                {{-- Jenis penerima --}}
                <div class="lg:col-span-3">
                    <label for="recipient_type" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Tujuan Kiriman <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="recipient_type"
                            name="recipient_type"
                            data-recipient-type
                            required
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="employee" @selected(old('recipient_type', 'employee') === 'employee')>
                                Pegawai
                            </option>
                            <option value="tenant" @selected(old('recipient_type') === 'tenant')>
                                Tenant
                            </option>
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>
                </div>


                {{-- Filter Divisi Pegawai --}}
                <div
                    class="lg:col-span-3"
                    data-recipient-section="employee"
                    @if (old('recipient_type', 'employee') !== 'employee') hidden @endif
                >
                    <label for="employee_division" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Pilih Divisi <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="employee_division"
                            data-employee-division-filter
                            @if (old('recipient_type', 'employee') !== 'employee') disabled @endif
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="">Pilih divisi</option>

                            @foreach ($divisions as $division)
                                <option
                                    value="{{ $division }}"
                                    @selected($oldDivisionFilter === $division)
                                >
                                    {{ $division }}
                                </option>
                            @endforeach

                            @if ($hasEmployeesWithoutDivision)
                                <option
                                    value="__NO_DIVISION__"
                                    @selected($oldDivisionFilter === '__NO_DIVISION__')
                                >
                                    Tanpa Divisi
                                </option>
                            @endif
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>

                    @if ($divisions->isEmpty() && ! $hasEmployeesWithoutDivision && $employees->isNotEmpty())
                        <p class="mt-1 text-xs text-amber-700">
                            Data divisi pegawai belum tersedia dari ERP.
                        </p>
                    @endif
                </div>

                {{-- Pegawai --}}
                <div
                    class="lg:col-span-3"
                    data-recipient-section="employee"
                    @if (old('recipient_type', 'employee') !== 'employee') hidden @endif
                >
                    <label for="employee_nipeg" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Pegawai <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="employee_nipeg"
                            name="employee_nipeg"
                            @if (old('recipient_type', 'employee') !== 'employee') disabled @endif
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="">Pilih pegawai</option>

                            @foreach ($employees as $employee)
                                <option
                                    value="{{ $employee->nipeg }}"
                                    data-division="{{ filled($employee->division) ? trim($employee->division) : '__NO_DIVISION__' }}"
                                    @selected(old('employee_nipeg') === $employee->nipeg)
                                >
                                    {{ $employee->name }} — {{ $employee->nipeg }}
                                </option>
                            @endforeach
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>

                    @if ($employees->isEmpty())
                        <p class="mt-1 text-xs text-amber-700">
                            Belum tersedia pegawai aktif. Periksa sinkronisasi ERP.
                        </p>
                    @endif

                    @error('employee_nipeg')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tenant --}}
                <div
                    class="lg:col-span-6"
                    data-recipient-section="tenant"
                    @if (old('recipient_type', 'employee') !== 'tenant') hidden @endif
                >
                    <label for="tenant_id" class="mb-1.5 block text-xs font-semibold text-slate-700">
                        Nama Tenant <span class="text-red-500">*</span>
                    </label>

                    <div class="relative">
                        <select
                            id="tenant_id"
                            name="tenant_id"
                            @if (old('recipient_type', 'employee') !== 'tenant') disabled @endif
                            class="w-full appearance-none rounded-lg border border-slate-200 bg-white py-2.5 pl-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                        >
                            <option value="">Pilih tenant</option>

                            @foreach ($tenants as $tenant)
                                <option
                                    value="{{ $tenant->id }}"
                                    @selected((string) old('tenant_id') === (string) $tenant->id)
                                >
                                    {{ $tenant->name }} — {{ $tenant->location }}
                                </option>
                            @endforeach
                        </select>

                        <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m7 10 5 5 5-5"/>
                        </svg>
                    </div>

                    @if ($tenants->isEmpty())
                        <p class="mt-1 text-xs text-amber-700">
                            Belum tersedia tenant aktif. Periksa Data Tenant.
                        </p>
                    @endif

                    @error('tenant_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            <div class="st-incoming-create-actions lg:col-span-3">
                <a href="{{ route('operator.incoming-items.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex min-w-0 items-center justify-center gap-2 rounded-xl bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-600/20">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                    Simpan Kiriman
                </button>
            </div>

            </div>
        </section>

        {{-- Informasi status --}}
        <section class="st-incoming-create-status flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50 p-3">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5m0-8h.01"/>
                </svg>
            </div>

            <div>
                <p class="text-base font-semibold text-blue-900">
                    Status awal: Belum Diambil
                </p>
                <p class="mt-1 text-base leading-6 text-blue-800">
                    Setelah data disimpan, surat atau paket akan tercatat di halaman Monitoring.
                    Status hanya berubah setelah proses serah terima dengan verifikasi foto dikonfirmasi.
                </p>
            </div>
        </section>

    </form>
