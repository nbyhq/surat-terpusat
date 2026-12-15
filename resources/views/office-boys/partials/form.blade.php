@php
    $isEdit = $officeBoy->exists;
    $currentStatus = (string) old('is_active', (int) ($officeBoy->is_active ?? true));
    $phoneInput = old('phone', $officeBoy->phone_national);
    $phoneInput = preg_replace('/\D+/', '', (string) $phoneInput);

    if (str_starts_with($phoneInput, '62')) {
        $phoneInput = substr($phoneInput, 2);
    }

    if (str_starts_with($phoneInput, '0')) {
        $phoneInput = substr($phoneInput, 1);
    }

    $phoneInput = substr($phoneInput, 0, 12);
@endphp

<form
    action="{{ $isEdit ? route('operator.office-boys.update', $officeBoy) : route('operator.office-boys.store') }}"
    method="POST"
    class="rounded-xl border border-slate-200 bg-white shadow-sm p-5"
>
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-6">
        <h2 class="font-semibold text-slate-900">Informasi Office Boy</h2>
        <p class="mt-1 text-sm text-slate-500">
            Lengkapi identitas, nomor telepon, dan unit kerja Office Boy.
        </p>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-2 block text-sm font-medium text-slate-700">
                Nama OB <span class="text-red-500">*</span>
            </label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $officeBoy->name) }}"
                maxlength="150"
                required
                placeholder="Masukkan nama Office Boy"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="mb-2 block text-sm font-medium text-slate-700">
                Nomor Telepon
            </label>
            <div class="flex w-full overflow-hidden rounded-xl border border-slate-300 bg-white transition focus-within:border-blue-600 focus-within:ring-4 focus-within:ring-blue-600/10">
                <span class="inline-flex shrink-0 items-center border-r border-slate-200 bg-slate-50 px-4 text-sm font-semibold text-slate-700">
                    +62
                </span>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ $phoneInput }}"
                    maxlength="12"
                    minlength="9"
                    pattern="8[0-9]{8,11}"
                    autocomplete="tel-national"
                    inputmode="numeric"
                    data-indonesia-mobile-phone
                    placeholder="81234567890"
                    aria-describedby="phone-help"
                    class="w-full min-w-0 border-0 bg-transparent px-4 py-3 text-sm outline-none ring-0 focus:border-0 focus:ring-0"
                >
            </div>
            <p id="phone-help" class="mt-1.5 text-xs text-slate-400">
                Masukkan 9–12 digit setelah +62. Maksimal 14 digit termasuk kode negara.
            </p>
            @error('phone')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="unit" class="mb-2 block text-sm font-medium text-slate-700">
                Lantai / Unit
            </label>
            <input
                type="text"
                id="unit"
                name="unit"
                value="{{ old('unit', $officeBoy->unit) }}"
                maxlength="150"
                placeholder="Contoh: Gedung A Lantai 2"
                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
            @error('unit')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="is_active" class="mb-2 block text-sm font-medium text-slate-700">
                Status OB <span class="text-red-500">*</span>
            </label>
            <select
                id="is_active"
                name="is_active"
                required
                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
            >
                <option value="1" @selected($currentStatus === '1')>Aktif</option>
                <option value="0" @selected($currentStatus === '0')>Nonaktif</option>
            </select>
            @error('is_active')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
        <a
            href="{{ $isEdit ? route('operator.office-boys.show', $officeBoy) : route('operator.office-boys.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
        >
            Batal
        </a>

        <button
            type="submit"
            class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
        >
            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data OB' }}
        </button>
    </div>
</form>
