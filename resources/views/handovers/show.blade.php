@extends('layouts.app')

@section('title', 'Proses Serah Terima')
@section('topbar-title', 'Proses Serah Terima')

@section('content')
    <div class="mb-7">
        <p class="mb-2 text-sm font-semibold tracking-wide text-blue-700">OPERASIONAL</p>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    {{ $incomingItem->status === 'picked_up' ? 'Detail Serah Terima' : 'Proses Serah Terima' }}
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Referensi {{ $incomingItem->reference_no ?: '—' }}
                </p>
            </div>

            <a
                href="{{ route('operator.handovers.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
            >
                Kembali ke Antrean
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <p class="mb-2 font-semibold">Serah terima belum dapat diproses:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 grid gap-4 lg:grid-cols-2">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-5 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Informasi Kiriman</h2>

                @if ($incomingItem->status === 'picked_up')
                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                        Sudah Diserahkan
                    </span>
                @else
                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                        Belum Diserahkan
                    </span>
                @endif
            </div>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor Referensi</dt>
                    <dd class="mt-1 font-semibold text-slate-800">{{ $incomingItem->reference_no ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Nomor Resi</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->tracking_number ?: '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Tanggal Kedatangan</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->arrived_at?->format('d M Y H:i') ?? '—' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengirim</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->sender_name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenis Kiriman</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->item_type === 'letter' ? 'Surat' : 'Paket' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Kategori</dt>
                    <dd class="mt-1 font-medium text-slate-800">
                        {{ $incomingItem->category === 'official' ? 'Dinas' : 'Non Dinas' }}
                    </dd>
                </div>

                <div class="sm:col-span-2">
                    <dt class="text-xs font-medium uppercase tracking-wide text-slate-400">Judul / Keterangan</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $incomingItem->title }}</dd>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 font-semibold text-slate-900">Penerima Tujuan</h2>

            <div>
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                    {{ $incomingItem->recipient_type === 'tenant' ? 'Tenant / PIC Tujuan' : 'Pegawai Tujuan' }}
                </p>
                <p class="mt-1 text-lg font-semibold text-slate-900">
                    {{ $incomingItem->recipient_name_snapshot ?: 'Nama penerima tidak tersedia' }}
                </p>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $incomingItem->unit_name ?: 'Unit tidak tercatat' }}
                </p>
                @if ($incomingItem->recipient_email_snapshot)
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $incomingItem->recipient_email_snapshot }}
                    </p>
                @endif
            </div>

            <div class="mt-6 rounded-xl bg-slate-50 p-4">
                <p class="text-sm font-medium text-slate-700">Penting</p>
                <p class="mt-1 text-sm leading-6 text-slate-500">
                    Penerima tujuan adalah pihak yang memiliki kiriman. Pengambil aktual adalah orang yang
                    secara fisik menerima barang dari Operator. Keduanya dicatat secara terpisah.
                </p>
            </div>
        </section>
    </div>

    @if ($incomingItem->status === 'picked_up')
        @php
            $pickup = $incomingItem->pickupRecord;
        @endphp

        <section class="rounded-2xl border border-emerald-200 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h2 class="font-semibold text-slate-900">Bukti Serah Terima</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Informasi pengambilan yang sudah tercatat.
                </p>
            </div>

            @if ($pickup)
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengambil Aktual</p>
                        <p class="mt-1 font-semibold text-slate-900">
                            {{ $pickup->actual_picker_name ?: 'Tidak tercatat' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jenis Pengambil</p>
                        <p class="mt-1 font-medium text-slate-800">
                            @switch($pickup->actual_picker_type)
                                @case('recipient')
                                    Penerima sendiri
                                    @break
                                @case('office_boy')
                                    Office Boy / OB
                                    @break
                                @case('other')
                                    Perwakilan lain
                                    @break
                                @default
                                    Data historis / belum ditentukan
                            @endswitch
                        </p>
                    </div>

                    @if ($pickup->officeBoy)
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Data Office Boy</p>
                            <p class="mt-1 font-medium text-slate-800">{{ $pickup->officeBoy->name }}</p>
                        </div>
                    @endif

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Waktu Penyerahan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pickup->picked_up_at?->format('d M Y H:i:s') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Diproses Oleh</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pickup->processedBy?->name ?? 'Tidak tercatat' }}
                        </p>
                    </div>

                    @if ($pickup->notes)
                        <div class="sm:col-span-2">
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Catatan</p>
                            <p class="mt-1 text-sm text-slate-700">{{ $pickup->notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h3 class="mb-3 text-sm font-semibold text-slate-800">Foto Bukti</h3>

                    @if ($pickup->photo_path)
                        <a
                            href="{{ route('operator.pickup-records.photo', $pickup) }}"
                            target="_blank"
                            rel="noopener"
                            class="inline-block"
                        >
                            <img
                                src="{{ route('operator.pickup-records.photo', $pickup) }}"
                                alt="Foto bukti serah terima"
                                class="max-h-[480px] w-full rounded-xl border border-slate-200 object-contain sm:w-auto"
                            >
                        </a>
                    @else
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                            Tidak ada foto bukti pada catatan ini. Kemungkinan merupakan data historis dari sistem lama.
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                    Status transaksi menunjukkan sudah diambil, tetapi catatan serah terima tidak ditemukan.
                </div>
            @endif
        </section>
    @else
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h2 class="font-semibold text-slate-900">Konfirmasi Pengambilan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Tentukan siapa yang mengambil, dokumentasikan bersama barang, lalu konfirmasi penyerahan.
                </p>
            </div>

            <form
                id="handover-form"
                action="{{ route('operator.handovers.store', $incomingItem) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="mb-7">
                    <label for="actual_picker_type" class="mb-2 block text-sm font-medium text-slate-700">
                        Siapa yang mengambil? <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="actual_picker_type"
                        name="actual_picker_type"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 sm:max-w-xl"
                    >
                        <option value="recipient" @selected(old('actual_picker_type', 'recipient') === 'recipient')>
                            Penerima mengambil sendiri
                        </option>
                        <option value="office_boy" @selected(old('actual_picker_type') === 'office_boy')>
                            Diambil oleh Office Boy
                        </option>
                        <option value="other" @selected(old('actual_picker_type') === 'other')>
                            Diambil oleh perwakilan lain
                        </option>
                    </select>
                    @error('actual_picker_type')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="office-boy-field" class="mb-7 hidden">
                    <label for="office_boy_id" class="mb-2 block text-sm font-medium text-slate-700">
                        Pilih Office Boy <span class="text-red-500">*</span>
                    </label>

                    <select
                        id="office_boy_id"
                        name="office_boy_id"
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 sm:max-w-xl"
                    >
                        <option value="">Pilih Office Boy</option>
                        @foreach ($officeBoys as $officeBoy)
                            <option
                                value="{{ $officeBoy->id }}"
                                @selected((string) old('office_boy_id') === (string) $officeBoy->id)
                            >
                                {{ $officeBoy->name }}{{ $officeBoy->unit ? ' — '.$officeBoy->unit : '' }}
                            </option>
                        @endforeach
                    </select>

                    @if ($officeBoys->isEmpty())
                        <p class="mt-2 text-xs text-amber-700">
                            Belum ada OB aktif. Tambahkan atau aktifkan data OB terlebih dahulu.
                        </p>
                    @endif

                    @error('office_boy_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="other-picker-field" class="mb-7 hidden">
                    <label for="other_picker_name" class="mb-2 block text-sm font-medium text-slate-700">
                        Nama Perwakilan <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="other_picker_name"
                        name="other_picker_name"
                        value="{{ old('other_picker_name') }}"
                        maxlength="150"
                        placeholder="Masukkan nama orang yang mengambil"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 sm:max-w-xl"
                    >
                    @error('other_picker_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-7">
                    <label for="notes" class="mb-2 block text-sm font-medium text-slate-700">
                        Catatan (Opsional)
                    </label>
                    <textarea
                        id="notes"
                        name="notes"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tambahkan catatan bila diperlukan..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10"
                    >{{ old('notes') }}</textarea>
                    @error('notes')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="border-t border-slate-100 pt-7">
                    <div class="mb-4">
                        <h3 class="font-semibold text-slate-900">Dokumentasi Foto</h3>
                        <p class="mt-1 text-sm leading-6 text-slate-500">
                            Foto harus memperlihatkan wajah orang yang mengambil dan barang yang diserahkan
                            dalam satu frame.
                        </p>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-950">
                        <div class="relative flex min-h-[260px] items-center justify-center sm:min-h-[380px]">
                            <video
                                id="camera-video"
                                class="hidden max-h-[520px] w-full object-contain"
                                autoplay
                                muted
                                playsinline
                            ></video>

                            <img
                                id="photo-preview"
                                alt="Preview foto bukti serah terima"
                                class="hidden max-h-[520px] w-full object-contain"
                            >

                            <div id="camera-placeholder" class="px-6 py-12 text-center text-white">
                                <svg class="mx-auto mb-4 h-12 w-12 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M14 5h-4l-2 3H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-3z"/>
                                    <circle cx="12" cy="13" r="3"/>
                                </svg>
                                <p class="font-semibold">Kamera belum diaktifkan</p>
                                <p class="mt-2 text-sm text-slate-400">
                                    Izinkan akses kamera pada browser untuk mengambil foto.
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-center gap-3 border-t border-white/10 bg-slate-900 px-4 py-4">
                            <button
                                type="button"
                                id="start-camera"
                                class="rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10"
                            >
                                Aktifkan Kamera
                            </button>

                            <button
                                type="button"
                                id="capture-photo"
                                class="hidden rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                            >
                                Ambil Foto
                            </button>

                            <button
                                type="button"
                                id="retake-photo"
                                class="hidden rounded-xl border border-white/20 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/10"
                            >
                                Ambil Ulang
                            </button>
                        </div>
                    </div>

                    <p id="camera-status" class="mt-3 text-sm text-slate-500" aria-live="polite">
                        Belum ada foto yang dipilih.
                    </p>

                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/webp"
                        class="hidden"
                    >

                    <canvas id="photo-canvas" class="hidden"></canvas>
                    @error('photo')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('operator.handovers.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        id="submit-handover"
                        disabled
                        class="inline-flex items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700 disabled:cursor-not-allowed disabled:bg-slate-300"
                    >
                        Konfirmasi Serah Terima
                    </button>
                </div>
            </form>
        </section>

        <script>
            (() => {
                const form = document.getElementById('handover-form');
                if (!form) return;

                const pickerType = document.getElementById('actual_picker_type');
                const officeBoyField = document.getElementById('office-boy-field');
                const officeBoySelect = document.getElementById('office_boy_id');
                const otherPickerField = document.getElementById('other-picker-field');
                const otherPickerInput = document.getElementById('other_picker_name');

                const video = document.getElementById('camera-video');
                const preview = document.getElementById('photo-preview');
                const placeholder = document.getElementById('camera-placeholder');
                const canvas = document.getElementById('photo-canvas');
                const photoInput = document.getElementById('photo');

                const startButton = document.getElementById('start-camera');
                const captureButton = document.getElementById('capture-photo');
                const retakeButton = document.getElementById('retake-photo');
                const submitButton = document.getElementById('submit-handover');
                const cameraStatus = document.getElementById('camera-status');

                let cameraStream = null;
                let previewUrl = null;

                function updatePickerFields() {
                    const type = pickerType.value;

                    officeBoyField.classList.toggle('hidden', type !== 'office_boy');
                    officeBoySelect.disabled = type !== 'office_boy';
                    officeBoySelect.required = type === 'office_boy';

                    otherPickerField.classList.toggle('hidden', type !== 'other');
                    otherPickerInput.disabled = type !== 'other';
                    otherPickerInput.required = type === 'other';
                }

                function stopCamera() {
                    if (cameraStream) {
                        cameraStream.getTracks().forEach(track => track.stop());
                        cameraStream = null;
                    }

                    video.srcObject = null;
                }

                async function startCamera() {
                    if (!navigator.mediaDevices?.getUserMedia) {
                        cameraStatus.textContent =
                            'Browser tidak mendukung akses kamera. Buka aplikasi melalui localhost atau koneksi HTTPS dan gunakan browser yang mendukung kamera.';
                        return;
                    }

                    try {
                        stopCamera();

                        cameraStatus.textContent = 'Meminta akses kamera...';
                        startButton.disabled = true;

                        cameraStream = await navigator.mediaDevices.getUserMedia({
                            audio: false,
                            video: {
                                facingMode: 'user',
                                width: { ideal: 1280 },
                                height: { ideal: 720 }
                            }
                        });

                        video.srcObject = cameraStream;
                        await video.play();

                        placeholder.classList.add('hidden');
                        preview.classList.add('hidden');
                        video.classList.remove('hidden');

                        startButton.classList.add('hidden');
                        captureButton.classList.remove('hidden');
                        retakeButton.classList.add('hidden');

                        cameraStatus.textContent =
                            'Kamera aktif. Pastikan wajah pengambil dan barang terlihat dalam satu frame.';
                    } catch (error) {
                        stopCamera();

                        if (error.name === 'NotAllowedError') {
                            cameraStatus.textContent =
                                'Akses kamera ditolak. Izinkan kamera melalui pengaturan izin situs di browser.';
                        } else if (error.name === 'NotFoundError') {
                            cameraStatus.textContent =
                                'Kamera tidak ditemukan. Periksa apakah webcam tersedia dan terhubung.';
                        } else {
                            cameraStatus.textContent =
                                'Kamera tidak dapat digunakan. Tutup aplikasi lain yang mungkin sedang memakai webcam, lalu coba kembali.';
                        }
                    } finally {
                        startButton.disabled = false;
                        startButton.textContent = 'Coba Aktifkan Kamera';
                    }
                }

                function clearCapturedPhoto() {
                    photoInput.value = '';
                    submitButton.disabled = true;

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = null;
                    }
                }

                function capturePhoto() {
                    if (!video.videoWidth || !video.videoHeight) {
                        cameraStatus.textContent = 'Kamera belum siap. Tunggu beberapa saat lalu coba lagi.';
                        return;
                    }

                    canvas.width = video.videoWidth;
                    canvas.height = video.videoHeight;

                    const context = canvas.getContext('2d');
                    context.drawImage(video, 0, 0, canvas.width, canvas.height);

                    canvas.toBlob(blob => {
                        if (!blob) {
                            cameraStatus.textContent = 'Foto gagal dibuat. Silakan coba kembali.';
                            return;
                        }

                        const file = new File(
                            [blob],
                            'bukti-serah-terima.jpg',
                            { type: 'image/jpeg' }
                        );

                        const transfer = new DataTransfer();
                        transfer.items.add(file);
                        photoInput.files = transfer.files;

                        previewUrl = URL.createObjectURL(file);
                        preview.src = previewUrl;

                        stopCamera();

                        video.classList.add('hidden');
                        placeholder.classList.add('hidden');
                        preview.classList.remove('hidden');

                        captureButton.classList.add('hidden');
                        startButton.classList.add('hidden');
                        retakeButton.classList.remove('hidden');

                        submitButton.disabled = false;
                        cameraStatus.textContent =
                            'Foto berhasil diambil. Periksa preview sebelum mengonfirmasi serah terima.';
                    }, 'image/jpeg', 0.9);
                }

                pickerType.addEventListener('change', updatePickerFields);
                startButton.addEventListener('click', startCamera);
                captureButton.addEventListener('click', capturePhoto);

                retakeButton.addEventListener('click', () => {
                    clearCapturedPhoto();
                    preview.classList.add('hidden');
                    startButton.classList.remove('hidden');
                    retakeButton.classList.add('hidden');
                    cameraStatus.textContent = 'Silakan ambil foto ulang.';
                    startCamera();
                });

                form.addEventListener('submit', event => {
                    if (!photoInput.files.length) {
                        event.preventDefault();
                        cameraStatus.textContent =
                            'Ambil foto bukti terlebih dahulu sebelum mengonfirmasi serah terima.';
                        return;
                    }

                    const confirmed = window.confirm(
                        'Pastikan barang fisik telah diserahkan kepada pengambil. Lanjutkan konfirmasi serah terima?'
                    );

                    if (!confirmed) {
                        event.preventDefault();
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.textContent = 'Menyimpan serah terima...';
                });

                updatePickerFields();

                window.addEventListener('beforeunload', () => {
                    stopCamera();

                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                    }
                });
            })();
        </script>
    @endif
@endsection
