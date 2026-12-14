@extends('layouts.admin')

@section('title', 'Kelola Modul | LMS UKM Bahasa')

@section('breadcrumb', 'Halaman / Kelola Modul')

@section('page-title', 'Kelola Modul')

@section('content')

    <style>
        .module-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .module-action-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 36px;
            padding: 8px 13px;
            border-radius: 7px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .module-action-button:hover {
            transform: translateY(-1px);
        }

        .module-action-edit {
            color: #1d4ed8;
            background: #eff6ff;
            border-color: #bfdbfe;
        }

        .module-action-edit:hover {
            background: #dbeafe;
        }

        .module-action-delete {
            color: #b91c1c;
            background: #fef2f2;
            border-color: #fecaca;
        }

        .module-action-delete:hover {
            background: #fee2e2;
        }

        .module-action-button svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
        }

        /* MODAL KONFIRMASI HAPUS */

        .module-delete-modal[hidden] {
            display: none !important;
        }

        .module-delete-modal {
            position: fixed;
            inset: 0;
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .module-delete-overlay {
            position: absolute;
            inset: 0;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(3px);
        }

        .module-delete-dialog {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 28px;
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.22);
            animation: moduleModalShow 0.2s ease;
        }

        @keyframes moduleModalShow {
            from {
                opacity: 0;
                transform: translateY(12px) scale(0.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .module-delete-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 52px;
            height: 52px;
            margin: 0 auto 17px;
            color: #dc2626;
            background: #fee2e2;
            border-radius: 50%;
        }

        .module-delete-icon svg {
            width: 25px;
            height: 25px;
        }

        .module-delete-title {
            margin: 0 0 10px;
            color: #1e293b;
            font-size: 20px;
            font-weight: 700;
            text-align: center;
        }

        .module-delete-description {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            text-align: center;
        }

        .module-delete-name {
            display: block;
            margin: 15px 0;
            padding: 11px 14px;
            color: #334155;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .module-delete-warning {
            margin-top: 14px;
            padding: 11px 13px;
            color: #991b1b;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            font-size: 12px;
            line-height: 1.6;
        }

        .module-delete-actions {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 24px;
        }

        .module-delete-cancel,
        .module-delete-confirm {
            min-height: 40px;
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .module-delete-cancel {
            color: #475569;
            background: #f1f5f9;
        }

        .module-delete-cancel:hover {
            background: #e2e8f0;
        }

        .module-delete-confirm {
            color: #ffffff;
            background: #dc2626;
        }

        .module-delete-confirm:hover {
            background: #b91c1c;
        }

        .module-delete-confirm:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        @media (max-width: 640px) {
            .module-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .module-action-button {
                width: 100%;
            }

            .module-delete-dialog {
                padding: 23px 18px;
            }

            .module-delete-actions {
                flex-direction: column-reverse;
            }

            .module-delete-cancel,
            .module-delete-confirm {
                width: 100%;
            }
        }
    </style>

    <section class="modules-content">

        {{-- NOTIFIKASI SUKSES --}}
        @if (session('success'))
            <div class="modules-alert modules-alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if (session('error'))
            <div class="modules-alert modules-alert-error">
                {{ session('error') }}
            </div>
        @endif

        {{-- ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="modules-alert modules-alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- JUDUL DAN TOMBOL TAMBAH --}}
        <div class="modules-heading">

            <div>
                <h1>Daftar Modul</h1>

                <p>
                    Kelola materi pembelajaran untuk setiap
                    kelompok bahasa.
                </p>
            </div>

            <a href="{{ route('admin.modules.create') }}" class="modules-add-button">
                + Tambah Modul
            </a>

        </div>

        {{-- PENCARIAN MODUL --}}
        <form action="{{ route('admin.modules.index') }}" method="GET" class="modules-toolbar">

            <input type="search" name="search" class="modules-search" placeholder="Cari judul modul..."
                value="{{ request('search') }}">

            <button type="submit" class="modules-add-button">
                Cari
            </button>

            @if (request()->filled('search'))
                <a href="{{ route('admin.modules.index') }}" class="modules-reset-link">
                    Reset
                </a>
            @endif

        </form>

        {{-- TABEL DAFTAR MODUL --}}
        <div class="modules-table-wrapper">

            <table class="modules-table">

                <thead>
                    <tr>
                        <th>Cover</th>
                        <th>Nama Modul</th>
                        <th>Kelompok Bahasa</th>
                        <th>Jumlah Soal</th>
                        <th>Diperbarui</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($modules as $module)

                        <tr>

                            {{-- COVER MODUL --}}
                            <td>

                                @if ($module->cover_image)

                                    <img src="{{ asset('storage/' . $module->cover_image) }}" alt="Cover {{ $module->title }}"
                                        class="module-cover">

                                @else

                                    <div class="module-cover">
                                        —
                                    </div>

                                @endif

                            </td>

                            {{-- NAMA DAN DESKRIPSI MODUL --}}
                            <td>

                                <div class="module-title">
                                    {{ $module->title }}
                                </div>

                                @if ($module->description)
                                    <div class="module-description">
                                        {{ \Illuminate\Support\Str::limit($module->description, 65) }}
                                    </div>
                                @endif

                            </td>

                            {{-- KELOMPOK BAHASA --}}
                            <td>

                                <span class="language-badge">
                                    {{ $module->languageGroup->name ?? 'Belum diatur' }}
                                </span>

                            </td>

                            {{-- JUMLAH SOAL --}}
                            <td>

                                @if ($module->questions_count > 0)

                                    {{ $module->questions_count }} soal

                                @else

                                    <span class="module-no-questions">
                                        Belum memiliki soal
                                    </span>

                                @endif

                            </td>

                            {{-- TANGGAL DIPERBARUI --}}
                            <td>
                                {{ $module->updated_at?->format('d M Y') ?? '—' }}
                            </td>

                            {{-- AKSI EDIT DAN HAPUS --}}
                            <td>

                                <div class="module-actions">

                                    {{-- TOMBOL EDIT --}}
                                    <a href="{{ route('admin.modules.edit', $module) }}"
                                        class="module-action-button module-action-edit" title="Edit modul">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M12 20h9" />
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z" />
                                        </svg>

                                        Edit
                                    </a>

                                    {{-- FORM HAPUS --}}
                                    <form action="{{ route('admin.modules.destroy', $module) }}" method="POST"
                                        class="module-delete-form">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                            class="module-action-button module-action-delete module-delete-trigger"
                                            data-module-title="{{ $module->title }}" title="Hapus modul">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M3 6h18" />
                                                <path d="M8 6V4h8v2" />
                                                <path d="m19 6-1 14H6L5 6" />
                                                <path d="M10 11v5" />
                                                <path d="M14 11v5" />
                                            </svg>

                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="modules-empty">

                                @if (request()->filled('search'))

                                    Modul dengan judul tersebut tidak ditemukan.

                                @else

                                    Belum ada modul yang tersedia.

                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="modules-pagination">
            {{ $modules->links() }}
        </div>

    </section>

    {{-- MODAL KONFIRMASI PENGHAPUSAN --}}
    <div class="module-delete-modal" id="moduleDeleteModal" role="dialog" aria-modal="true"
        aria-labelledby="moduleDeleteTitle" aria-describedby="moduleDeleteDescription" hidden>
        <div class="module-delete-overlay" data-close-modal></div>

        <div class="module-delete-dialog">

            <div class="module-delete-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 9v4" />
                    <path d="M12 17h.01" />
                    <circle cx="12" cy="12" r="10" />
                </svg>
            </div>

            <h2 class="module-delete-title" id="moduleDeleteTitle">
                Hapus Modul?
            </h2>

            <p class="module-delete-description" id="moduleDeleteDescription">
                Apakah kamu yakin ingin menghapus modul berikut?
            </p>

            <div class="module-delete-name" id="moduleDeleteName">
                Nama Modul
            </div>

            <div class="module-delete-warning">
                <strong>Perhatian!</strong>
                Penghapusan ini bersifat permanen. Seluruh data terkait
                modul, termasuk latihan, soal, riwayat pengerjaan,
                jawaban, nilai, dan progres membaca akan ikut terhapus.
                Data yang sudah dihapus tidak dapat dikembalikan.
            </div>

            <div class="module-delete-actions">

                <button type="button" class="module-delete-cancel" id="moduleDeleteCancel">
                    Batalkan
                </button>

                <button type="button" class="module-delete-confirm" id="moduleDeleteConfirm">
                    Ya, Hapus Modul
                </button>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('moduleDeleteModal');
            const modalName = document.getElementById('moduleDeleteName');
            const cancelButton = document.getElementById('moduleDeleteCancel');
            const confirmButton = document.getElementById('moduleDeleteConfirm');

            let activeForm = null;

            // Pindahkan modal ke body agar tidak terpotong
            // oleh container atau sidebar layout admin.
            document.body.appendChild(modal);

            function openModal(form, moduleTitle) {
                activeForm = form;

                modalName.textContent = moduleTitle;

                modal.hidden = false;
                document.body.style.overflow = 'hidden';

                cancelButton.focus();
            }

            function closeModal() {
                modal.hidden = true;
                document.body.style.overflow = '';

                activeForm = null;
            }

            // Membuka modal ketika tombol hapus diklik.
            document.querySelectorAll('.module-delete-trigger').forEach(function (button) {

                button.addEventListener('click', function () {

                    const form = button.closest('.module-delete-form');
                    const moduleTitle = button.dataset.moduleTitle || 'Modul ini';

                    openModal(form, moduleTitle);

                });

            });

            // Membatalkan penghapusan.
            cancelButton.addEventListener('click', closeModal);

            // Menutup modal ketika overlay diklik.
            modal.querySelectorAll('[data-close-modal]').forEach(function (element) {
                element.addEventListener('click', closeModal);
            });

            // Menutup modal dengan tombol Escape.
            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape' && !modal.hidden) {
                    closeModal();
                }

            });

            // Melanjutkan penghapusan setelah konfirmasi.
            confirmButton.addEventListener('click', function () {

                if (!activeForm) {
                    return;
                }

                confirmButton.disabled = true;
                confirmButton.textContent = 'Menghapus...';

                activeForm.requestSubmit();

            });

        });
    </script>

@endsection