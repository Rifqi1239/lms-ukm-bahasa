<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Soal | LMS UKM Bahasa</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="lms-page admin-page">

    @php
    $currentPracticeType = old('practice_type', 'independent');
    $currentCorrectOption = old('correct_option');

    $optionLabels = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

    $showOptions = [
    'F' => old('options.F', '') !== '' || $currentCorrectOption === 'F',
    'G' => old('options.G', '') !== '' || $currentCorrectOption === 'G',
    'H' => old('options.H', '') !== '' || $currentCorrectOption === 'H',
    ];

    $showOptionF = $showOptions['F'];
    $showOptionG = $showOptions['G'] || $currentCorrectOption === 'G';
    $showOptionH = $showOptions['H'] || $currentCorrectOption === 'H';
    @endphp

    <div class="admin-layout">

        <!-- SIDEBAR -->
        <aside class="admin-sidebar">

            <a href="{{ route('admin.dashboard') }}" class="admin-brand">

                <img
                    src="{{ asset('assets/images/logo-ukm-bahasa.png') }}"
                    alt="Logo UKM Bahasa"
                    class="sidebar-logo">

                <div class="admin-brand-text">
                    <span>LMS UKM Bahasa</span>
                    <small>Administrator</small>
                </div>

            </a>

            <div class="admin-sidebar-divider"></div>

            <p class="admin-sidebar-label">MENU UTAMA</p>

            <nav class="admin-sidebar-nav">

                <a href="{{ route('admin.dashboard') }}"
                    class="admin-sidebar-link">
                    <span class="admin-menu-icon">▦</span>
                    <span>Dashboard</span>
                </a>

                <a href="#" class="admin-sidebar-link">
                    <span class="admin-menu-icon">♙</span>
                    <span>Pengguna</span>
                </a>

                <a href="#" class="admin-sidebar-link">
                    <span class="admin-menu-icon">▤</span>
                    <span>Kelompok Bahasa</span>
                </a>

                <a href="{{ route('admin.modules.index') }}"
                    class="admin-sidebar-link">
                    <span class="admin-menu-icon">▣</span>
                    <span>Kelola Modul</span>
                </a>

                <a href="{{ route('admin.questions.index') }}"
                    class="admin-sidebar-link active">
                    <span class="admin-menu-icon">☷</span>
                    <span>Soal Latihan</span>
                </a>

                <a href="#" class="admin-sidebar-link">
                    <span class="admin-menu-icon">▥</span>
                    <span>Hasil Belajar</span>
                </a>

                <a href="#" class="admin-sidebar-link">
                    <span class="admin-menu-icon">✓</span>
                    <span>Penilaian Akhir</span>
                </a>

            </nav>

            <!-- PROFIL ADMIN DAN LOGOUT -->
            <div class="admin-sidebar-bottom">

                <div class="admin-profile">

                    <div class="admin-profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="admin-profile-info">
                        <span>{{ auth()->user()->name }}</span>
                        <small>Administrator</small>
                    </div>

                </div>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit" class="admin-logout-button">
                        Keluar dari Sistem
                    </button>
                </form>

            </div>

        </aside>

        <!-- AREA KONTEN -->
        <div class="admin-main">

            <!-- TOPBAR -->
            <header class="admin-topbar">

                <div>
                    <span class="admin-breadcrumb">
                        Halaman / Soal Latihan / Tambah Soal
                    </span>

                    <h2>Tambah Soal Latihan</h2>
                </div>

                <div class="admin-topbar-user">

                    <div class="admin-profile-avatar">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <div class="admin-profile-info">
                        <span>{{ auth()->user()->name }}</span>
                        <small>Admin</small>
                    </div>

                </div>

            </header>

            <!-- KONTEN UTAMA -->
            <main class="admin-content">

                <!-- SAMBUTAN -->
                <section class="admin-welcome">

                    <p class="eyebrow">MANAJEMEN PEMBELAJARAN</p>

                    <h1>Tambah Soal Baru</h1>

                    <p>
                        Buat soal latihan untuk modul bahasa.
                        Lengkapi pertanyaan, minimal lima pilihan jawaban,
                        dan tentukan jawaban yang benar.
                    </p>

                </section>

                <!-- FORM SOAL -->
                <section class="admin-dashboard-section">

                    <div class="admin-section-heading">
                        <div>
                            <h2>Informasi Soal</h2>
                            <p>
                                Isikan informasi soal dengan lengkap.
                            </p>
                        </div>
                    </div>

                    <!-- PESAN VALIDASI -->
                    @if ($errors->any())

                    <div class="admin-stat-card question-validation-card">

                        <strong>
                            Periksa kembali data berikut:
                        </strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                    @endif

                    @if ($modules->isEmpty())

                    <!-- JIKA BELUM ADA MODUL -->
                    <div class="admin-stat-card">

                        <h3>Modul belum tersedia</h3>

                        <p>
                            Tambahkan modul pembelajaran terlebih dahulu
                            sebelum membuat soal.
                        </p>

                        <a href="{{ route('admin.modules.create') }}">
                            Kelola Modul
                        </a>

                    </div>

                    @else

                    <!-- FORM TAMBAH SOAL -->
                    <div class="admin-stat-card">

                        <form
                            action="{{ route('admin.questions.store') }}"
                            method="POST"
                            id="create-question-form">

                            @csrf

                            <!-- PILIH MODUL -->
                            <div class="question-form-group">

                                <label for="module_id">
                                    Modul Bahasa
                                </label>

                                <select
                                    id="module_id"
                                    name="module_id"
                                    class="question-form-control"
                                    required>

                                    <option value="">
                                        -- Pilih Modul --
                                    </option>

                                    @foreach ($modules as $module)

                                    <option
                                        value="{{ $module->id }}"
                                        @selected(old('module_id')==$module->id)
                                        >
                                        {{ $module->title }}
                                    </option>

                                    @endforeach

                                </select>

                            </div>

                            <!-- JENIS LATIHAN -->
                            <div class="question-form-group">

                                <label for="practice_type">
                                    Jenis Latihan
                                </label>

                                <select
                                    id="practice_type"
                                    name="practice_type"
                                    class="question-form-control"
                                    required>

                                    <option
                                        value="independent"
                                        @selected($currentPracticeType==='independent' )>
                                        Latihan Mandiri
                                    </option>

                                    <option
                                        value="assessment"
                                        @selected($currentPracticeType==='assessment' )>
                                        Latihan Penilaian
                                    </option>

                                </select>

                                <small>
                                    Latihan mandiri dapat dikerjakan kapan saja.
                                    Latihan penilaian memiliki jadwal pengerjaan.
                                </small>

                            </div>

                            <!-- JADWAL LATIHAN PENILAIAN -->
                            <div
                                id="assessment-schedule"
                                style="{{ $currentPracticeType === 'assessment' ? '' : 'display: none;' }}">

                                <div class="question-form-group">

                                    <label for="start_at">
                                        Tanggal dan Waktu Mulai
                                    </label>

                                    <input
                                        type="datetime-local"
                                        id="start_at"
                                        name="start_at"
                                        class="question-form-control"
                                        value="{{ old('start_at') }}"
                                        {{ $currentPracticeType === 'assessment' ? 'required' : 'disabled' }}>

                                </div>

                                <div class="question-form-group">

                                    <label for="deadline_at">
                                        Deadline Pengerjaan
                                    </label>

                                    <input
                                        type="datetime-local"
                                        id="deadline_at"
                                        name="deadline_at"
                                        class="question-form-control"
                                        value="{{ old('deadline_at') }}"
                                        {{ $currentPracticeType === 'assessment' ? 'required' : 'disabled' }}>

                                    <small>
                                        Anggota hanya dapat memulai dan menyelesaikan
                                        latihan penilaian sebelum deadline.
                                    </small>

                                </div>

                            </div>

                            <!-- PERTANYAAN -->
                            <div class="question-form-group">

                                <label for="question_text">
                                    Pertanyaan
                                </label>

                                <textarea
                                    id="question_text"
                                    name="question_text"
                                    class="question-form-control"
                                    rows="4"
                                    required
                                    placeholder="Tuliskan pertanyaan di sini...">{{ old('question_text') }}</textarea>

                            </div>

                            <!-- PILIHAN JAWABAN -->
                            <div class="question-options-section">

                                <h3>Pilihan Jawaban</h3>

                                <p>
                                    Opsi A sampai E wajib diisi.
                                    Opsi F sampai H dapat ditambahkan jika diperlukan.
                                    Pilih tepat satu jawaban yang benar.
                                </p>

                                <!-- OPSI A-E WAJIB -->
                                @foreach (['A', 'B', 'C', 'D', 'E'] as $label)

                                <div class="admin-activity-item question-option-item">

                                    <label for="option_{{ $label }}">
                                        Pilihan {{ $label }}
                                    </label>

                                    <input
                                        type="text"
                                        id="option_{{ $label }}"
                                        name="options[{{ $label }}]"
                                        class="question-form-control"
                                        value="{{ old('options.'.$label) }}"
                                        required
                                        maxlength="1000"
                                        placeholder="Masukkan pilihan {{ $label }}">

                                    <label class="question-correct-answer">

                                        <input
                                            type="radio"
                                            name="correct_option"
                                            value="{{ $label }}"
                                            @checked($currentCorrectOption===$label)
                                            required>

                                        Jadikan pilihan {{ $label }}
                                        sebagai jawaban benar

                                    </label>

                                </div>

                                @endforeach

                                <!-- OPSI F OPSIONAL -->
                                <div
                                    id="option-F-container"
                                    class="{{ $showOptionF ? '' : 'question-option-hidden' }}">

                                    <div class="admin-activity-item question-option-item">

                                        <label for="option_F">
                                            Pilihan F (Opsional)
                                        </label>

                                        <input
                                            type="text"
                                            id="option_F"
                                            name="options[F]"
                                            class="question-form-control"
                                            value="{{ old('options.F') }}"
                                            maxlength="1000"
                                            placeholder="Masukkan pilihan F"
                                            {{ $showOptionF ? '' : 'disabled' }}>

                                        <label class="question-correct-answer">

                                            <input
                                                type="radio"
                                                name="correct_option"
                                                value="F"
                                                @checked($currentCorrectOption==='F' )
                                                {{ $showOptionF ? '' : 'disabled' }}>

                                            Jadikan pilihan F sebagai jawaban benar

                                        </label>

                                    </div>

                                </div>

                                <!-- OPSI G OPSIONAL -->
                                <div
                                    id="option-G-container"
                                    class="{{ $showOptionG ? '' : 'question-option-hidden' }}">

                                    <div class="admin-activity-item question-option-item">

                                        <label for="option_G">
                                            Pilihan G (Opsional)
                                        </label>

                                        <input
                                            type="text"
                                            id="option_G"
                                            name="options[G]"
                                            class="question-form-control"
                                            value="{{ old('options.G') }}"
                                            maxlength="1000"
                                            placeholder="Masukkan pilihan G"
                                            {{ $showOptionG ? '' : 'disabled' }}>

                                        <label class="question-correct-answer">

                                            <input
                                                type="radio"
                                                name="correct_option"
                                                value="G"
                                                @checked($currentCorrectOption==='G' )
                                                {{ $showOptionG ? '' : 'disabled' }}>

                                            Jadikan pilihan G sebagai jawaban benar

                                        </label>

                                    </div>

                                </div>

                                <!-- OPSI H OPSIONAL -->
                                <div
                                    id="option-H-container"
                                    class="{{ $showOptionH ? '' : 'question-option-hidden' }}">

                                    <div class="admin-activity-item question-option-item">

                                        <label for="option_H">
                                            Pilihan H (Opsional)
                                        </label>

                                        <input
                                            type="text"
                                            id="option_H"
                                            name="options[H]"
                                            class="question-form-control"
                                            value="{{ old('options.H') }}"
                                            maxlength="1000"
                                            placeholder="Masukkan pilihan H"
                                            {{ $showOptionH ? '' : 'disabled' }}>

                                        <label class="question-correct-answer">

                                            <input
                                                type="radio"
                                                name="correct_option"
                                                value="H"
                                                @checked($currentCorrectOption==='H' )
                                                {{ $showOptionH ? '' : 'disabled' }}>

                                            Jadikan pilihan H sebagai jawaban benar

                                        </label>

                                    </div>

                                </div>

                                <!-- TOMBOL TAMBAH OPSI -->
                                <button
                                    type="button"
                                    id="add-option-button"
                                    class="question-button question-add-option-button"
                                    {{ $showOptionH ? 'hidden disabled' : '' }}>
                                    + Tambah opsi
                                </button>

                            </div>

                            <!-- PEMBAHASAN -->
                            <div class="question-form-group">

                                <label for="explanation">
                                    Pembahasan
                                    <span>(Opsional)</span>
                                </label>

                                <textarea
                                    id="explanation"
                                    name="explanation"
                                    class="question-form-control"
                                    rows="4"
                                    placeholder="Jelaskan mengapa jawaban tersebut benar...">{{ old('explanation') }}</textarea>

                            </div>

                            <!-- TOMBOL AKSI -->
                            <div class="question-form-actions">

                                <button
                                    type="submit"
                                    id="submit-question-button">
                                    Simpan Soal
                                </button>

                                <a href="{{ route('admin.questions.index') }}">
                                    Batal
                                </a>

                            </div>

                        </form>

                    </div>

                    @endif

                </section>

                <!-- FOOTER -->
                <footer class="admin-footer">
                    LMS UKM Bahasa &copy; {{ date('Y') }}
                </footer>

            </main>

        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // TAMBAH OPSI F, G, H SECARA BERURUTAN
            // ==========================================

            const addButton = document.getElementById('add-option-button');

            const optionalOptions = [{
                    label: 'F',
                    container: document.getElementById('option-F-container'),
                    input: document.getElementById('option_F'),
                    radio: document.querySelector('input[name="correct_option"][value="F"]')
                },
                {
                    label: 'G',
                    container: document.getElementById('option-G-container'),
                    input: document.getElementById('option_G'),
                    radio: document.querySelector('input[name="correct_option"][value="G"]')
                },
                {
                    label: 'H',
                    container: document.getElementById('option-H-container'),
                    input: document.getElementById('option_H'),
                    radio: document.querySelector('input[name="correct_option"][value="H"]')
                }
            ];

            function updateAddOptionButton() {

                if (!addButton) {
                    return;
                }

                const nextOption = optionalOptions.find(function(option) {
                    return option.container.classList.contains('question-option-hidden');
                });

                if (nextOption) {
                    addButton.hidden = false;
                    addButton.disabled = false;
                    addButton.textContent = '+ Tambah opsi ' + nextOption.label;
                } else {
                    addButton.hidden = true;
                    addButton.disabled = true;
                }

            }

            if (addButton) {

                addButton.addEventListener('click', function() {

                    const nextOption = optionalOptions.find(function(option) {
                        return option.container.classList.contains('question-option-hidden');
                    });

                    if (!nextOption) {
                        return;
                    }

                    nextOption.container.classList.remove('question-option-hidden');

                    nextOption.input.disabled = false;
                    nextOption.radio.disabled = false;

                    nextOption.input.focus();

                    updateAddOptionButton();

                });

                updateAddOptionButton();

            }

            // ==========================================
            // JENIS LATIHAN DAN JADWAL
            // ==========================================

            const practiceType = document.getElementById('practice_type');
            const scheduleContainer = document.getElementById('assessment-schedule');

            const startInput = document.getElementById('start_at');
            const deadlineInput = document.getElementById('deadline_at');

            function toggleAssessmentSchedule() {

                if (!practiceType || !scheduleContainer) {
                    return;
                }

                const isAssessment = practiceType.value === 'assessment';

                scheduleContainer.style.display = isAssessment ? '' : 'none';

                startInput.required = isAssessment;
                deadlineInput.required = isAssessment;

                startInput.disabled = !isAssessment;
                deadlineInput.disabled = !isAssessment;

            }

            if (practiceType) {
                practiceType.addEventListener('change', toggleAssessmentSchedule);
                toggleAssessmentSchedule();
            }

            // ==========================================
            // VALIDASI DEADLINE
            // ==========================================

            if (startInput && deadlineInput) {

                function validateDeadline() {

                    if (startInput.value) {
                        deadlineInput.min = startInput.value;
                    } else {
                        deadlineInput.removeAttribute('min');
                    }

                }

                startInput.addEventListener('change', validateDeadline);

                validateDeadline();

            }

            // ==========================================
            // CEGAH KLIK SIMPAN BERULANG
            // ==========================================

            const form = document.getElementById('create-question-form');
            const submitButton = document.getElementById('submit-question-button');

            if (form && submitButton) {

                form.addEventListener('submit', function() {

                    if (!form.checkValidity()) {
                        return;
                    }

                    submitButton.disabled = true;
                    submitButton.textContent = 'Menyimpan...';

                });

            }

        });
    </script>

</body>

</html>