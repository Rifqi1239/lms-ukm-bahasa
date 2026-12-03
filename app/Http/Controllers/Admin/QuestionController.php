<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\ModulePractice;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    private function currentUser(): User
    {
        $user = Auth::user();

        abort_unless($user, 401, 'Sesi pengguna tidak valid.');

        return $user;
    }

    private function authorizeTeacherGroup(): void
    {
        $user = $this->currentUser();

        if ($user->role === 'pengajar') {
            abort_unless(
                $user->language_group_id,
                403,
                'Akun pengajar belum terdaftar pada kelompok bahasa.'
            );
        }
    }

    private function authorizeQuestionAccess(Question $question): void
    {
        $user = $this->currentUser();

        if ($user->role === 'pengajar') {
            $this->authorizeTeacherGroup();

            abort_unless(
                $question->module &&
                    $question->module->language_group_id == $user->language_group_id,
                403,
                'Anda tidak memiliki akses ke soal ini.'
            );
        }
    }

    /**
     * Mengunci pengelolaan soal selama periode assessment aktif.
     */
    private function ensurePracticeCanManageQuestions(ModulePractice $practice): void
    {
        if (
            $practice->type === 'assessment' &&
            $practice->isAvailable()
        ) {
            throw ValidationException::withMessages([
                'practice_type' => 'Soal latihan penilaian tidak dapat diubah selama periode penilaian masih berlangsung.',
            ]);
        }
    }

    /**
     * Memeriksa jadwal latihan asal sebelum perubahan.
     */
    private function ensureQuestionCanBeModified(Question $question): void
    {
        $question->loadMissing('practice');

        if ($question->practice) {
            $this->ensurePracticeCanManageQuestions($question->practice);
        }
    }

    /**
     * Mendapatkan atau membuat latihan berdasarkan modul dan tipe.
     *
     * Jika latihan sudah ada, periksa jadwal LAMA terlebih dahulu.
     * Jika jadwal lama sudah berakhir, jadwal baru boleh disimpan,
     * termasuk ketika jadwal baru membuka kembali periode penilaian.
     *
     * Jika latihan belum ada, jadwal awal diperiksa setelah dibuat.
     */
    private function getOrCreatePractice(array $data): ModulePractice
    {
        $practice = ModulePractice::firstOrNew([
            'module_id' => $data['module_id'],
            'type' => $data['practice_type'],
        ]);

        $alreadyExists = $practice->exists;

        if ($alreadyExists) {
            // Pemeriksaan dilakukan menggunakan jadwal lama.
            // Histori tidak menghalangi perubahan setelah deadline.
            $this->ensurePracticeCanManageQuestions($practice);
        }

        $practice->is_active = true;

        if ($practice->type === 'independent') {
            $practice->start_at = null;
            $practice->deadline_at = null;
        } else {
            $practice->start_at = $data['start_at'];
            $practice->deadline_at = $data['deadline_at'];
        }

        $practice->save();

        if (!$alreadyExists) {
            // Latihan baru tidak boleh langsung dibuat dalam periode aktif.
            $this->ensurePracticeCanManageQuestions($practice);
        }

        return $practice;
    }

    /**
     * Memeriksa apakah soal memiliki histori pengerjaan.
     *
     * Pemeriksaan seluruh percobaan pada praktik melindungi histori
     * lama yang belum memiliki snapshot.
     */
    private function questionHasHistory(Question $question): bool
    {
        $question->loadMissing('practice');

        return $question->quizAnswers()->exists()
            || $question->attemptSnapshots()->exists()
            || $question->practice?->quizAttempts()->exists();
    }

    /**
     * Menyimpan pilihan jawaban untuk sebuah soal.
     */
    private function saveOptions(Question $question, array $data): void
    {
        $question->options()->delete();

        foreach ($data['options'] as $label => $optionText) {
            if ($optionText === null || trim($optionText) === '') {
                continue;
            }

            QuestionOption::create([
                'question_id' => $question->id,
                'label' => $label,
                'option_text' => $optionText,
                'is_correct' => $label === $data['correct_option'],
            ]);
        }
    }

    /**
     * Memastikan token belum pernah dipakai.
     */
    private function findDuplicateSubmission(string $token): ?Question
    {
        return Question::where('submission_token', $token)->first();
    }

    public function index(Request $request)
    {
        $user = $this->currentUser();

        $this->authorizeTeacherGroup();

        $modules = Module::when(
            $user->role === 'pengajar',
            function ($query) use ($user) {
                $query->where(
                    'language_group_id',
                    $user->language_group_id
                );
            }
        )
            ->orderBy('title')
            ->get();

        $selectedModuleId = $request->query('module_id');

        $questions = Question::with([
            'module',
            'options',
            'practice',
        ])
            ->where('is_active', true)
            ->whereNull('archived_at')
            ->when(
                $user->role === 'pengajar',
                function ($query) use ($user) {
                    $query->whereHas('module', function ($moduleQuery) use ($user) {
                        $moduleQuery->where(
                            'language_group_id',
                            $user->language_group_id
                        );
                    });
                }
            )
            ->when($selectedModuleId, function ($query, $moduleId) {
                $query->where('module_id', $moduleId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $selectedQuestion = null;

        if ($request->filled('edit')) {
            $selectedQuestion = Question::with([
                'options',
                'practice',
            ])
                ->where('is_active', true)
                ->whereNull('archived_at')
                ->when(
                    $user->role === 'pengajar',
                    function ($query) use ($user) {
                        $query->whereHas('module', function ($moduleQuery) use ($user) {
                            $moduleQuery->where(
                                'language_group_id',
                                $user->language_group_id
                            );
                        });
                    }
                )
                ->when($selectedModuleId, function ($query, $moduleId) {
                    $query->where('module_id', $moduleId);
                })
                ->findOrFail($request->query('edit'));
        }

        $submissionToken = (string) Str::uuid();

        return view('admin.questions.index', compact(
            'modules',
            'questions',
            'selectedModuleId',
            'selectedQuestion',
            'submissionToken'
        ));
    }

    public function create()
    {
        $user = $this->currentUser();

        $this->authorizeTeacherGroup();

        $modules = Module::when(
            $user->role === 'pengajar',
            function ($query) use ($user) {
                $query->where(
                    'language_group_id',
                    $user->language_group_id
                );
            }
        )
            ->orderBy('title')
            ->get();

        $submissionToken = (string) Str::uuid();

        return view('admin.questions.create', compact(
            'modules',
            'submissionToken'
        ));
    }

    /**
     * Menambahkan soal baru.
     */
    public function store(Request $request)
    {
        $validated = $this->validateQuestion($request);

        $duplicate = $this->findDuplicateSubmission(
            $validated['submission_token']
        );

        if ($duplicate) {
            return $this->redirectToQuestionList(
                $request,
                $duplicate->module_id,
                'Pengiriman ini sudah diproses sebelumnya.'
            );
        }

        $moduleId = $validated['module_id'];

        DB::transaction(function () use ($validated) {
            $practice = $this->getOrCreatePractice($validated);

            $question = Question::create([
                'module_id' => $validated['module_id'],
                'module_practice_id' => $practice->id,
                'question_text' => $validated['question_text'],
                'explanation' => $validated['explanation'] ?? null,
                'version_group_id' => (string) Str::uuid(),
                'version_number' => 1,
                'is_active' => true,
                'submission_token' => $validated['submission_token'],
            ]);

            $this->saveOptions($question, $validated);
        });

        return $this->redirectToQuestionList(
            $request,
            $moduleId,
            'Soal berhasil ditambahkan.'
        );
    }

    public function edit(Question $question)
    {
        $user = $this->currentUser();

        $this->authorizeQuestionAccess($question);

        abort_unless(
            $question->is_active && !$question->archived_at,
            404
        );

        $question->load([
            'options',
            'practice',
        ]);

        $modules = Module::when(
            $user->role === 'pengajar',
            function ($query) use ($user) {
                $query->where(
                    'language_group_id',
                    $user->language_group_id
                );
            }
        )
            ->orderBy('title')
            ->get();

        return view('admin.questions.edit', compact(
            'question',
            'modules'
        ));
    }

    /**
     * Memperbarui soal.
     *
     * Jika memiliki histori, perubahan menghasilkan versi baru.
     * Soal lama dan histori pengerjaannya tetap dipertahankan.
     */
    public function update(Request $request, Question $question)
    {
        $this->authorizeQuestionAccess($question);

        abort_unless(
            $question->is_active && !$question->archived_at,
            404
        );

        $this->ensureQuestionCanBeModified($question);

        $validated = $this->validateQuestion($request);

        $duplicate = $this->findDuplicateSubmission(
            $validated['submission_token']
        );

        if ($duplicate) {
            return $this->redirectToQuestionList(
                $request,
                $duplicate->module_id,
                'Pengiriman perubahan ini sudah diproses sebelumnya.'
            );
        }

        $resultModuleId = $validated['module_id'];

        DB::transaction(function () use (
            $validated,
            $question,
            &$resultModuleId
        ) {
            $question = Question::whereKey($question->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $question->is_active && !$question->archived_at,
                404
            );

            $currentPractice = ModulePractice::findOrFail(
                $question->module_practice_id
            );

            // Periksa jadwal lama sebelum ada perubahan jadwal.
            $this->ensurePracticeCanManageQuestions($currentPractice);

            $newPractice = $this->getOrCreatePractice($validated);

            // Jangan periksa ulang jadwal baru di sini.
            // Jadwal baru boleh membuka kembali periode penilaian.
            // Penguncian berdasarkan jadwal baru berlaku pada request berikutnya.

            if (
                $currentPractice->id !== $newPractice->id &&
                $currentPractice->quizAttempts()->exists()
            ) {
                throw ValidationException::withMessages([
                    'practice_type' => 'Soal tidak dapat dipindahkan karena latihan asal sudah memiliki riwayat pengerjaan.',
                ]);
            }

            $hasHistory = $this->questionHasHistory($question);

            if ($hasHistory) {
                // Nonaktifkan versi lama tanpa menghapus histori.
                $question->update([
                    'is_active' => false,
                ]);

                $versionGroupId = $question->version_group_id
                    ?: (string) Str::uuid();

                if (!$question->version_group_id) {
                    $question->update([
                        'version_group_id' => $versionGroupId,
                    ]);
                }

                $nextVersion = Question::where(
                    'version_group_id',
                    $versionGroupId
                )->max('version_number') + 1;

                $newQuestion = Question::create([
                    'module_id' => $validated['module_id'],
                    'module_practice_id' => $newPractice->id,
                    'question_text' => $validated['question_text'],
                    'explanation' => $validated['explanation'] ?? null,
                    'version_group_id' => $versionGroupId,
                    'version_number' => $nextVersion,
                    'is_active' => true,
                    'submission_token' => $validated['submission_token'],
                ]);

                $this->saveOptions($newQuestion, $validated);

                $resultModuleId = $newQuestion->module_id;
            } else {
                $question->update([
                    'module_id' => $validated['module_id'],
                    'module_practice_id' => $newPractice->id,
                    'question_text' => $validated['question_text'],
                    'explanation' => $validated['explanation'] ?? null,
                    'submission_token' => $validated['submission_token'],
                ]);

                $this->saveOptions($question, $validated);
            }
        });

        return $this->redirectToQuestionList(
            $request,
            $resultModuleId,
            'Soal berhasil diperbarui.'
        );
    }

    /**
     * Menghapus soal tanpa histori atau mengarsipkannya
     * jika memiliki histori pengerjaan.
     */
    public function destroy(Request $request, Question $question)
    {
        $this->authorizeQuestionAccess($question);

        abort_unless(
            $question->is_active && !$question->archived_at,
            404
        );

        $this->ensureQuestionCanBeModified($question);

        $returnModuleId = $request->input('return_module_id')
            ?: $question->module_id;

        DB::transaction(function () use ($question) {
            $question = Question::whereKey($question->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $question->is_active && !$question->archived_at,
                404
            );

            $this->ensureQuestionCanBeModified($question);

            if ($this->questionHasHistory($question)) {
                $question->update([
                    'is_active' => false,
                    'archived_at' => now(),
                ]);
            } else {
                $question->delete();
            }
        });

        return redirect()
            ->route('admin.questions.index', [
                'module_id' => $returnModuleId,
            ])
            ->with(
                'success',
                'Soal berhasil dihapus atau diarsipkan sesuai riwayat pengerjaannya.'
            );
    }

    /**
     * Validasi tambah dan edit soal.
     */
    private function validateQuestion(Request $request): array
    {
        $user = $this->currentUser();

        $this->authorizeTeacherGroup();

        $moduleRule = Rule::exists('modules', 'id');

        if ($user->role === 'pengajar') {
            $moduleRule->where(
                'language_group_id',
                $user->language_group_id
            );
        }

        $validated = $request->validate([
            'submission_token' => [
                'required',
                'uuid',
            ],

            'module_id' => [
                'required',
                'integer',
                $moduleRule,
            ],

            'practice_type' => [
                'required',
                Rule::in(['independent', 'assessment']),
            ],

            'start_at' => [
                'nullable',
                'required_if:practice_type,assessment',
                'date',
            ],

            'deadline_at' => [
                'nullable',
                'required_if:practice_type,assessment',
                'date',
                'after:start_at',
            ],

            'question_text' => [
                'required',
                'string',
            ],

            'explanation' => [
                'nullable',
                'string',
            ],

            'options' => [
                'required',
                'array:A,B,C,D,E,F,G,H',
                'min:5',
                'max:8',
            ],

            'options.A' => ['required', 'string', 'max:1000'],
            'options.B' => ['required', 'string', 'max:1000'],
            'options.C' => ['required', 'string', 'max:1000'],
            'options.D' => ['required', 'string', 'max:1000'],
            'options.E' => ['required', 'string', 'max:1000'],

            'options.F' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'options.G' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'options.H' => ['sometimes', 'nullable', 'string', 'max:1000'],

            'correct_option' => [
                'required',
                Rule::in(['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']),
            ],
        ]);

        foreach (['F', 'G', 'H'] as $label) {
            if (
                !isset($validated['options'][$label]) ||
                trim($validated['options'][$label]) === ''
            ) {
                unset($validated['options'][$label]);
            }
        }

        $correctOption = $validated['correct_option'];

        if (!isset($validated['options'][$correctOption])) {
            throw ValidationException::withMessages([
                'correct_option' => 'Pilihan jawaban benar harus menunjuk opsi yang sudah diisi.',
            ]);
        }

        return $validated;
    }

    private function redirectToQuestionList(
        Request $request,
        int $moduleId,
        string $message
    ) {
        $returnModuleId = $request->input('return_module_id')
            ?: $moduleId;

        return redirect()
            ->route('admin.questions.index', [
                'module_id' => $returnModuleId,
            ])
            ->with('success', $message);
    }
}
