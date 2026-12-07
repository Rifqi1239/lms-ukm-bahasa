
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

        @media (max-width: 640px) {
            .module-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .module-action-button {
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

            <a
                href="{{ route('admin.modules.create') }}"
                class="modules-add-button"
            >
                + Tambah Modul
            </a>

        </div>

        {{-- PENCARIAN MODUL --}}
        <form
            action="{{ route('admin.modules.index') }}"
            method="GET"
            class="modules-toolbar"
        >

            <input
                type="search"
                name="search"
                class="modules-search"
                placeholder="Cari judul modul..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="modules-add-button">
                Cari
            </button>

            @if (request()->filled('search'))
                <a
                    href="{{ route('admin.modules.index') }}"
                    class="modules-reset-link"
                >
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

                                    <img
                                        src="{{ asset('storage/' . $module->cover_image) }}"
                                        alt="Cover {{ $module->title }}"
                                        class="module-cover"
                                    >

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
                                    <a
                                        href="{{ route('admin.modules.edit', $module) }}"
                                        class="module-action-button module-action-edit"
                                        title="Edit modul"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        >
                                            <path d="M12 20h9"/>
                                            <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                        </svg>

                                        Edit
                                    </a>

                                    {{-- TOMBOL HAPUS --}}
                                    <form
                                        action="{{ route('admin.modules.destroy', $module) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus modul {{ addslashes($module->title) }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="module-action-button module-action-delete"
                                            title="Hapus modul"
                                        >
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            >
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="m19 6-1 14H6L5 6"/>
                                                <path d="M10 11v5"/>
                                                <path d="M14 11v5"/>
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

@endsection
