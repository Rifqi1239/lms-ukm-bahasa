
@extends('layouts.admin')

@section('page_title', 'Kelola Modul')
@section('breadcrumb', 'Kelola Modul / Edit Modul')

@push('styles')
<style>
    .module-form-content {
        padding: 24px;
        background: #fff;
    }

    .module-form-heading {
        margin-bottom: 20px;
    }

    .module-form-heading h1 {
        margin: 0;
        color: #1f2937;
        font-size: 25px;
        font-weight: 700;
    }

    .module-form-heading p {
        margin: 7px 0 0;
        color: #6b7280;
        font-size: 13px;
    }

    .module-form-card {
        padding: 24px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff;
    }

    .module-form-group {
        margin-bottom: 22px;
    }

    .module-form-group > label,
    .module-cover-label {
        display: block;
        margin-bottom: 8px;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
    }

    .module-form-control {
        display: block;
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        background: #fff;
        color: #1f2937;
        font: inherit;
        font-size: 13px;
    }

    .module-form-control:focus {
        outline: none;
        border-color: #64748b;
        box-shadow: 0 0 0 2px rgb(100 116 139 / 12%);
    }

    .module-form-control::placeholder {
        color: #9ca3af;
    }

    textarea.module-form-control {
        min-height: 100px;
        resize: vertical;
    }

    .module-language-select {
        max-width: 360px;
    }

    /* AREA UNGGAH FILE */

    .module-upload-box {
        padding: 26px 18px;
        border: 1.5px dashed #94a3b8;
        border-radius: 9px;
        background: #f8fafc;
        text-align: center;
        transition: .2s ease;
    }

    .module-upload-box:hover {
        border-color: #475569;
        background: #f1f5f9;
    }

    .module-upload-icon {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #475569;
        font-size: 23px;
    }

    .module-upload-title {
        margin: 0 0 6px;
        color: #1f2937;
        font-size: 14px;
        font-weight: 600;
    }

    .module-upload-description {
        margin: 0 0 15px;
        color: #64748b;
        font-size: 12px;
    }

    .module-file-input {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    .module-file-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 17px;
        border: 1px solid #475569;
        border-radius: 6px;
        background: #475569;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: .2s ease;
    }

    .module-file-button:hover {
        background: #334155;
    }

    .module-file-button:focus-within {
        outline: 2px solid #64748b;
        outline-offset: 3px;
    }

    .module-file-name {
        margin: 12px 0 0;
        color: #475569;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .module-file-name.selected {
        color: #166534;
        font-weight: 600;
    }

    .module-current-file {
        margin: 8px 0 12px;
        color: #475569;
        font-size: 12px;
    }

    .module-current-file a {
        color: #334155;
        font-weight: 600;
        text-decoration: underline;
    }

    .module-upload-note {
        display: block;
        margin-top: 10px;
        color: #64748b;
        font-size: 11px;
    }

    /* PILIHAN SAMPUL */

    .module-cover-options {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 12px;
    }

    .module-cover-options label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 11px 14px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        color: #475569;
        font-size: 12px;
        cursor: pointer;
        transition: .2s ease;
    }

    .module-cover-options label:has(input:checked) {
        border-color: #64748b;
        background: #f1f5f9;
        color: #1f2937;
    }

    .module-cover-options input {
        accent-color: #374151;
    }

    .module-cover-upload {
        margin-top: 16px;
    }

    .module-cover-upload[hidden] {
        display: none;
    }

    .module-cover-upload .module-upload-box {
        padding: 22px 16px;
    }

    .module-cover-preview {
        margin-top: 16px;
        padding: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
    }

    .module-current-cover {
        display: block;
        width: auto;
        max-width: 220px;
        max-height: 300px;
        margin-top: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        object-fit: contain;
        background: #fff;
    }

    #automatic-cover-canvas {
        display: block;
        width: auto;
        max-width: 220px;
        max-height: 300px;
        margin-top: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #fff;
    }

    .module-cover-preview-status {
        margin: 10px 0 0;
        color: #64748b;
        font-size: 11px;
    }

    /* TOMBOL FORM */

    .module-form-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 28px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .module-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 100px;
        padding: 10px 17px;
        border: 1px solid #9ca3af;
        border-radius: 6px;
        background: #fff;
        color: #374151;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
    }

    .module-button-primary {
        border-color: #374151;
        background: #374151;
        color: #fff;
    }

    .module-button:hover {
        opacity: .9;
    }

    .module-button:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .module-form-error {
        margin-top: 6px;
        color: #dc2626;
        font-size: 12px;
    }

    .module-form-alert {
        margin-bottom: 16px;
        padding: 12px 15px;
        border-radius: 6px;
        background: #fee2e2;
        color: #991b1b;
        font-size: 13px;
    }

    @media (max-width: 640px) {
        .module-form-content {
            padding: 16px;
        }

        .module-form-card {
            padding: 16px;
        }

        .module-cover-options {
            flex-direction: column;
        }

        .module-cover-options label {
            width: 100%;
            box-sizing: border-box;
        }

        .module-form-actions {
            flex-direction: column-reverse;
        }

        .module-form-actions .module-button {
            width: 100%;
            box-sizing: border-box;
        }
    }
</style>
@endpush

@section('content')

<section class="module-form-content">

    <div class="module-form-heading">
        <h1>Edit Modul</h1>
        <p>Perbarui informasi modul dan file pembelajaran yang sudah tersimpan.</p>
    </div>

    @if (session('success'))
        <div class="module-success-alert">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="module-form-alert">
            <strong>Periksa kembali isian formulir.</strong>

            <ul style="margin-bottom:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="module-edit-form"
        action="{{ route('admin.modules.update', $module) }}"
        method="POST"
        enctype="multipart/form-data"
        class="module-form-card"
        data-current-pdf-url="{{ route('admin.modules.pdf', $module) }}">

        @csrf
        @method('PUT')

        <!-- JUDUL MODUL -->
        <div class="module-form-group">
            <label for="title">Judul Modul</label>

            <input
                type="text"
                id="title"
                name="title"
                class="module-form-control"
                placeholder="Masukkan judul modul"
                value="{{ old('title', $module->title) }}"
                required
                maxlength="255">

            @error('title')
                <div class="module-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- SINOPSIS -->
        <div class="module-form-group">
            <label for="description">Sinopsis</label>

            <textarea
                id="description"
                name="description"
                class="module-form-control"
                placeholder="Tuliskan ringkasan singkat isi modul..."
                rows="4">{{ old('description', $module->description) }}</textarea>

            @error('description')
                <div class="module-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- KELOMPOK BAHASA -->
        <div class="module-form-group">
            <label for="language_group_id">Kelompok Bahasa</label>

            <select
                id="language_group_id"
                name="language_group_id"
                class="module-form-control module-language-select"
                required>

                <option value="">Pilih kelompok bahasa</option>

                @foreach ($languageGroups as $group)
                    <option
                        value="{{ $group->id }}"
                        @selected(old('language_group_id', $module->language_group_id) == $group->id)>

                        {{ $group->name }}

                        @if ($group->code)
                            ({{ $group->code }})
                        @endif
                    </option>
                @endforeach

            </select>

            @error('language_group_id')
                <div class="module-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- FILE PDF -->
        <div class="module-form-group">

            <label>File Modul (PDF)</label>

            <p class="module-current-file">
                PDF tersimpan:

                @if ($module->pdf_file)
                    <a
                        href="{{ route('admin.modules.pdf', $module) }}"
                        target="_blank"
                        rel="noopener noreferrer">
                        Lihat PDF saat ini
                    </a>
                @else
                    Belum ada file PDF.
                @endif
            </p>

            <div class="module-upload-box">

                <div class="module-upload-icon">📄</div>

                <p class="module-upload-title">
                    Ganti file PDF modul
                </p>

                <p class="module-upload-description">
                    Pilih file PDF baru jika ingin mengganti materi pembelajaran.
                </p>

                <label for="pdf_file" class="module-file-button">
                    Pilih File PDF
                </label>

                <input
                    type="file"
                    id="pdf_file"
                    name="pdf_file"
                    class="module-file-input"
                    accept=".pdf,application/pdf">

                <p id="pdf-file-name" class="module-file-name">
                    Belum ada file baru yang dipilih
                </p>

            </div>

            <small class="module-upload-note">
                Kosongkan jika tidak ingin mengganti PDF.
                Format PDF, maksimal 20 MB.
            </small>

            @error('pdf_file')
                <div class="module-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- PILIHAN SAMPUL -->
        <div class="module-form-group">

            <span class="module-cover-label">Sampul Modul</span>

            @php
                $selectedCoverMode = old(
                    'cover_mode',
                    $module->cover_image ? 'upload' : 'automatic'
                );
            @endphp

            <div class="module-cover-options">

                <label>
                    <input
                        type="radio"
                        name="cover_mode"
                        value="automatic"
                        @checked($selectedCoverMode === 'automatic')>

                    Otomatis dari halaman pertama PDF
                </label>

                <label>
                    <input
                        type="radio"
                        name="cover_mode"
                        value="upload"
                        @checked($selectedCoverMode === 'upload')>

                    Unggah gambar sampul sendiri
                </label>

            </div>

            <!-- SAMPUL SAAT INI -->
            @if ($module->cover_image)

                <div class="module-cover-preview">

                    <p class="module-upload-title">
                        Sampul yang tersimpan saat ini
                    </p>

                    <img
                        src="{{ route('admin.modules.cover', $module) }}"
                        alt="Sampul {{ $module->title }}"
                        class="module-current-cover">

                </div>

            @endif

            <!-- PRATINJAU OTOMATIS -->
            <div class="module-cover-preview">

                <p class="module-upload-title">
                    Pratinjau halaman pertama PDF
                </p>

                <canvas id="automatic-cover-canvas"></canvas>

                <p
                    id="automatic-cover-preview-status"
                    class="module-cover-preview-status"
                    role="status"
                    aria-live="polite">
                    Sedang memuat pratinjau PDF...
                </p>

            </div>

            <!-- UPLOAD SAMPUL BARU -->
            <div
                id="cover-upload-container"
                class="module-cover-upload"
                @if ($selectedCoverMode !== 'upload') hidden @endif>

                <div class="module-upload-box">

                    <div class="module-upload-icon">🖼️</div>

                    <p class="module-upload-title">
                        Ganti gambar sampul modul
                    </p>

                    <p class="module-upload-description">
                        Pilih gambar baru jika ingin mengganti sampul yang tersimpan.
                    </p>

                    <label for="cover_image" class="module-file-button">
                        Pilih Gambar Sampul
                    </label>

                    <input
                        type="file"
                        id="cover_image"
                        name="cover_image"
                        class="module-file-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                    <p id="cover-file-name" class="module-file-name">
                        Belum ada gambar baru yang dipilih
                    </p>

                </div>

                <small class="module-upload-note">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    Kosongkan jika ingin mempertahankan sampul lama.
                </small>

            </div>

            <div
                id="automatic-cover-status"
                class="module-upload-note"
                role="status"
                aria-live="polite">
                Sampul otomatis dibuat dari halaman pertama PDF saat disimpan.
            </div>

            @error('cover_mode')
                <div class="module-form-error">{{ $message }}</div>
            @enderror

            @error('cover_image')
                <div class="module-form-error">{{ $message }}</div>
            @enderror

        </div>

        <!-- TOMBOL FORM -->
        <div class="module-form-actions">

            <a
                href="{{ route('admin.modules.index') }}"
                class="module-button">
                Batal
            </a>

            <button
                type="submit"
                id="save-module-button"
                class="module-button module-button-primary">
                Simpan Perubahan
            </button>

        </div>

    </form>

</section>

@endsection

@push('scripts')

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('module-edit-form');
    const pdfInput = document.getElementById('pdf_file');
    const coverInput = document.getElementById('cover_image');

    const pdfFileName = document.getElementById('pdf-file-name');
    const coverFileName = document.getElementById('cover-file-name');

    const coverContainer = document.getElementById('cover-upload-container');
    const status = document.getElementById('automatic-cover-status');
    const saveButton = document.getElementById('save-module-button');

    const previewCanvas = document.getElementById('automatic-cover-canvas');
    const previewStatus = document.getElementById('automatic-cover-preview-status');

    const radios = document.querySelectorAll('input[name="cover_mode"]');

    if (
        !form ||
        !pdfInput ||
        !coverInput ||
        !coverContainer ||
        !status ||
        !saveButton
    ) {
        return;
    }

    const currentPdfUrl = form.dataset.currentPdfUrl || '';

    let isSubmitting = false;
    let generatedCover = false;
    let previewRequest = 0;

    if (window.pdfjsLib) {
        pdfjsLib.GlobalWorkerOptions.workerSrc =
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    /* NAMA FILE */
    function updateFileName(input, display, emptyText) {

        if (!display) {
            return;
        }

        if (input.files && input.files.length > 0) {
            display.textContent = '✓ ' + input.files[0].name;
            display.classList.add('selected');
        } else {
            display.textContent = emptyText;
            display.classList.remove('selected');
        }
    }

    pdfInput.addEventListener('change', function () {

        updateFileName(
            pdfInput,
            pdfFileName,
            'Belum ada file baru yang dipilih'
        );

        renderAutomaticCoverPreview();
    });

    coverInput.addEventListener('change', function () {

        updateFileName(
            coverInput,
            coverFileName,
            'Belum ada gambar baru yang dipilih'
        );

    });

    /* MEMBACA MODE SAMPUL */
    function selectedMode() {

        const selected = document.querySelector(
            'input[name="cover_mode"]:checked'
        );

        return selected ? selected.value : 'automatic';
    }

    /* MENGATUR PILIHAN SAMPUL */
    function updateCoverMode() {

        const automatic = selectedMode() === 'automatic';

        coverContainer.hidden = automatic;

        if (automatic) {

            status.textContent =
                'Sampul akan dibuat dari halaman pertama PDF saat formulir disimpan.';

        } else {

            status.textContent =
                'Unggah gambar baru, atau kosongkan untuk mempertahankan sampul lama.';

            if (generatedCover) {

                coverInput.value = '';
                generatedCover = false;

                updateFileName(
                    coverInput,
                    coverFileName,
                    'Belum ada gambar baru yang dipilih'
                );
            }
        }
    }

    radios.forEach(function (radio) {
        radio.addEventListener('change', updateCoverMode);
    });

    /* MENGAMBIL DATA PDF */
    async function getPdfData() {

        const selectedPdf = pdfInput.files[0];

        if (selectedPdf) {
            return await selectedPdf.arrayBuffer();
        }

        if (!currentPdfUrl) {
            throw new Error(
                'Modul ini belum memiliki PDF. Pilih file PDF terlebih dahulu.'
            );
        }

        const response = await fetch(currentPdfUrl);

        if (!response.ok) {
            throw new Error(
                'PDF lama tidak dapat dibaca. Periksa file PDF atau unggah ulang PDF.'
            );
        }

        return await response.arrayBuffer();
    }

    /* PRATINJAU HALAMAN PERTAMA PDF */
    async function renderAutomaticCoverPreview() {

        if (!previewCanvas || !previewStatus) {
            return;
        }

        const requestNumber = ++previewRequest;

        if (!window.pdfjsLib) {
            previewStatus.textContent =
                'PDF.js gagal dimuat. Periksa koneksi internet.';
            return;
        }

        let pdf = null;

        try {

            previewStatus.textContent =
                'Sedang membaca halaman pertama PDF...';

            const pdfData = await getPdfData();

            pdf = await pdfjsLib.getDocument({
                data: new Uint8Array(pdfData)
            }).promise;

            if (requestNumber !== previewRequest) {
                return;
            }

            if (pdf.numPages < 1) {
                throw new Error('PDF tidak memiliki halaman.');
            }

            const page = await pdf.getPage(1);

            const viewport = page.getViewport({
                scale: 1.2
            });

            const context = previewCanvas.getContext('2d');

            if (!context) {
                throw new Error('Gagal membuat pratinjau sampul.');
            }

            previewCanvas.width = Math.floor(viewport.width);
            previewCanvas.height = Math.floor(viewport.height);

            await page.render({
                canvas: previewCanvas,
                canvasContext: context,
                viewport: viewport
            }).promise;

            if (requestNumber === previewRequest) {
                previewStatus.textContent =
                    'Pratinjau diambil dari halaman pertama PDF.';
            }

        } catch (error) {

            console.error(error);

            if (requestNumber === previewRequest) {
                previewStatus.textContent =
                    error.message || 'Gagal memuat pratinjau PDF.';
            }

        } finally {

            if (pdf) {
                await pdf.destroy();
            }
        }
    }

    /* MEMBUAT SAMPUL OTOMATIS */
    async function generateCoverFromPdf() {

        if (!window.pdfjsLib) {
            throw new Error(
                'PDF.js gagal dimuat. Periksa koneksi internet, lalu coba lagi.'
            );
        }

        const pdfData = await getPdfData();

        const pdf = await pdfjsLib.getDocument({
            data: new Uint8Array(pdfData)
        }).promise;

        try {

            const page = await pdf.getPage(1);

            const viewport = page.getViewport({
                scale: 1.2
            });

            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');

            if (!context) {
                throw new Error(
                    'Browser tidak dapat membuat gambar sampul.'
                );
            }

            canvas.width = Math.floor(viewport.width);
            canvas.height = Math.floor(viewport.height);

            await page.render({
                canvas: canvas,
                canvasContext: context,
                viewport: viewport
            }).promise;

            const blob = await new Promise(function (resolve, reject) {

                canvas.toBlob(function (result) {

                    if (result) {
                        resolve(result);
                    } else {
                        reject(
                            new Error('Gagal membuat gambar sampul.')
                        );
                    }

                }, 'image/jpeg', 0.75);

            });

            const file = new File(
                [blob],
                'sampul-modul.jpg',
                {
                    type: 'image/jpeg'
                }
            );

            const transfer = new DataTransfer();

            transfer.items.add(file);

            coverInput.files = transfer.files;

            generatedCover = true;

        } finally {

            await pdf.destroy();

        }
    }

    /* PROSES SIMPAN FORM */
    form.addEventListener('submit', async function (event) {

        if (isSubmitting || selectedMode() !== 'automatic') {
            return;
        }

        event.preventDefault();

        try {

            saveButton.disabled = true;
            saveButton.textContent = 'Membuat Sampul...';

            status.textContent =
                'Sedang membaca PDF dan membuat gambar sampul...';

            await generateCoverFromPdf();

            status.textContent =
                'Sampul berhasil dibuat. Menyimpan perubahan...';

            isSubmitting = true;

            form.requestSubmit();

        } catch (error) {

            console.error(error);

            status.textContent =
                error.message || 'Gagal membuat sampul otomatis.';

            saveButton.disabled = false;
            saveButton.textContent = 'Simpan Perubahan';

        }

    });

    /* INISIALISASI */
    updateCoverMode();
    renderAutomaticCoverPreview();

});
</script>

@endpush
