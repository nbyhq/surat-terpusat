@php
    $isEdit = $tenant->exists;
    $currentStatus = (string) old('is_active', (int) ($tenant->is_active ?? true));
@endphp

<form
    action="{{ $isEdit ? route('operator.tenants.update', $tenant) : route('operator.tenants.store') }}"
    method="POST"
    class="rounded-xl border border-slate-200 bg-white shadow-sm p-5"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-6">
        <h2 class="font-semibold text-slate-900">Informasi Tenant</h2>
        <p class="mt-1 text-sm text-slate-500">
            Lengkapi informasi tenant dan penanggung jawabnya.
        </p>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                Nama Tenant <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $tenant->name) }}"
                maxlength="150"
                required
                placeholder="Masukkan nama tenant"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="location" class="mb-2 block text-sm font-medium text-slate-700">
                Lokasi Tenant <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="location"
                name="location"
                value="{{ old('location', $tenant->location) }}"
                maxlength="150"
                required
                placeholder="Contoh: Gedung A Lantai 2"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('location')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="pic_name" class="mb-2 block text-sm font-medium text-slate-700">
                Nama PIC <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="pic_name"
                name="pic_name"
                value="{{ old('pic_name', $tenant->pic_name) }}"
                maxlength="150"
                required
                placeholder="Nama penanggung jawab tenant"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('pic_name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="pic_whatsapp" class="mb-2 block text-sm font-medium text-slate-700">
                Nomor WhatsApp PIC
            </label>
            @php
                $whatsappRaw = old('pic_whatsapp', $tenant->pic_whatsapp);
                $whatsappDigits = preg_replace('/\D+/', '', (string) $whatsappRaw);
                if (str_starts_with($whatsappDigits, '62')) {
                    $whatsappDigits = substr($whatsappDigits, 2);
                }
                if (str_starts_with($whatsappDigits, '0')) {
                    $whatsappDigits = substr($whatsappDigits, 1);
                }
                $whatsappDigits = substr($whatsappDigits, 0, 12);
            @endphp
            <div class="flex w-full min-w-0 items-stretch overflow-hidden rounded-xl border border-slate-300 bg-white transition focus-within:border-blue-600 focus-within:ring-4 focus-within:ring-blue-600/10">
                <span aria-hidden="true" class="inline-flex shrink-0 select-none items-center border-r border-slate-200 bg-slate-50 px-4 text-sm font-semibold text-slate-600">+62</span>
                <input
                    type="tel"
                    id="pic_whatsapp"
                    name="pic_whatsapp"
                    value="{{ $whatsappDigits }}"
                    maxlength="12"
                    autocomplete="tel-national"
                    inputmode="numeric"
                    pattern="[0-9]{1,12}"
                    data-indonesia-mobile-phone
                    placeholder="81234567890"
                    class="block min-w-0 w-full flex-1 border-0 bg-transparent px-4 py-3 text-sm outline-none focus:ring-0"
                >
            </div>
            @error('pic_whatsapp')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="pic_email" class="mb-2 block text-sm font-medium text-slate-700">
                Email PIC
            </label>
            <input
                type="email"
                id="pic_email"
                name="pic_email"
                value="{{ old('pic_email', $tenant->pic_email) }}"
                maxlength="255"
                placeholder="nama@perusahaan.com"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('pic_email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="is_active" class="mb-2 block text-sm font-medium text-slate-700">
                Status Tenant <span class="text-red-500">*</span>
            </label>
            <select
                id="is_active"
                name="is_active"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
                <option value="1" @selected((string) $currentStatus === '1')>Aktif</option>
                <option value="0" @selected((string) $currentStatus === '0')>Nonaktif</option>
            </select>
            @error('is_active')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a
            href="{{ $isEdit ? route('operator.tenants.show', $tenant) : route('operator.tenants.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            Batal
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Tenant' }}
        </button>
    </div>
</form>
