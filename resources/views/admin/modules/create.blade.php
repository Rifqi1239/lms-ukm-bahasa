
@extends('layouts.admin')

@section('page_title', 'Kelola Modul')
@section('breadcrumb', 'Kelola Modul / Tambah Modul')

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

    .module-upload-note {
        display: block;
        margin-top: 10px;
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
        <h1>Unggah Modul Baru</h1>
        <p>Lengkapi informasi modul dan unggah file pembelajaran.</p>
    </div>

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
        action="{{ route('admin.modules.store') }}"
        method="POST"
        enctype="multipart/form-data"
        class="module-form-card">

        @csrf

        <!-- JUDUL MODUL -->
        <div class="module-form-group">
            <label for="title">Judul Modul</label>

            <input
                type="text"
                id="title"
                name="title"
                class="module-form-control"
                placeholder="Masukkan judul modul"
                value="{{ old('title') }}"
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
                rows="4">{{ old('description') }}</textarea>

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
                        @selected(old('language_group_id') == $group->id)>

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

            <div class="module-upload-box">

                <div class="module-upload-icon">📄</div>

                <p class="module-upload-title">
                    Unggah file PDF modul
                </p>

                <p class="module-upload-description">
                    Pilih file PDF dari perangkat kamu untuk dijadikan materi pembelajaran.
                </p>

                <label for="pdf_file" class="module-file-button">
                    Pilih File PDF
                </label>

                <input
                    type="file"
                    id="pdf_file"
                    name="pdf_file"
                    class="module-file-input"
                    accept=".pdf,application/pdf"
                    required>

                <p id="pdf-file-name" class="module-file-name">
                    Belum ada file yang dipilih
                </p>

            </div>

            <small class="module-upload-note">
                Format file yang didukung: PDF.
            </small>

            @error('pdf_file')
                <div class="module-form-error">{{ $message }}</div>
            @enderror
        </div>

        <!-- PILIHAN SAMPUL -->
        <div class="module-form-group">

            <span class="module-cover-label">Sampul Modul</span>

            <div class="module-cover-options">

                <label>
                    <input
                        type="radio"
                        name="cover_mode"
                        value="automatic"
                        @checked(old('cover_mode', 'automatic') === 'automatic')>

                    Otomatis dari halaman pertama PDF
                </label>

                <label>
                    <input
                        type="radio"
                        name="cover_mode"
                        value="upload"
                        @checked(old('cover_mode') === 'upload')>

                    Unggah gambar sampul sendiri
                </label>

            </div>

            <div
                id="cover-upload-container"
                class="module-cover-upload"
                @if (old('cover_mode', 'automatic') !== 'upload') hidden @endif>

                <div class="module-upload-box">

                    <div class="module-upload-icon">🖼️</div>

                    <p class="module-upload-title">
                        Tambahkan gambar sampul modul
                    </p>

                    <p class="module-upload-description">
                        Pilih gambar yang akan digunakan sebagai sampul modul.
                    </p>

                    <label for="cover_image" class="module-file-button">
                        Pilih Gambar Sampul
                    </label>

                    <input
                        type="file"
                        id="cover_image"
                        name="cover_image"
                        class="module-file-input"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @required(old('cover_mode') === 'upload')>

                    <p id="cover-file-name" class="module-file-name">
                        Belum ada gambar yang dipilih
                    </p>

                </div>

                <small class="module-upload-note">
                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                </small>

                @error('cover_image')
                    <div class="module-form-error">{{ $message }}</div>
                @enderror

            </div>

        </div>

        <!-- TOMBOL -->
        <div class="module-form-actions">

            <a
                href="{{ route('admin.modules.index') }}"
                class="module-button">
                Batal
            </a>

            <button
                type="submit"
                class="module-button module-button-primary">
                Simpan Modul
            </button>

        </div>

    </form>

</section>

@endsection

@push('scripts')
<script>
    const coverRadios = document.querySelectorAll(
        'input[name="cover_mode"]'
    );

    const coverContainer = document.getElementById(
        'cover-upload-container'
    );

    const coverInput = document.getElementById('cover_image');

    const pdfInput = document.getElementById('pdf_file');
    const pdfFileName = document.getElementById('pdf-file-name');
    const coverFileName = document.getElementById('cover-file-name');

    function updateFileName(input, display, emptyText) {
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
            'Belum ada file yang dipilih'
        );
    });

    coverInput.addEventListener('change', function () {
        updateFileName(
            coverInput,
            coverFileName,
            'Belum ada gambar yang dipilih'
        );
    });

    function updateCoverInput() {
        const selected = document.querySelector(
            'input[name="cover_mode"]:checked'
        );

        const uploadSelected = selected && selected.value === 'upload';

        coverContainer.hidden = !uploadSelected;
        coverInput.required = Boolean(uploadSelected);

        if (!uploadSelected) {
            coverInput.value = '';

            updateFileName(
                coverInput,
                coverFileName,
                'Belum ada gambar yang dipilih'
            );
        }
    }

    coverRadios.forEach(function (radio) {
        radio.addEventListener('change', updateCoverInput);
    });

    updateCoverInput();
</script>
@endpush
