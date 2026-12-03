
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan identitas versi dan status arsip pada soal.
        Schema::table('questions', function (Blueprint $table) {
            $table->uuid('version_group_id')->nullable();
            $table->unsignedInteger('version_number')->default(1);
            $table->boolean('is_active')->default(true);
            $table->timestamp('archived_at')->nullable();
        });

        // Setiap soal lama menjadi versi pertama dari kelompoknya sendiri.
        DB::table('questions')
            ->select('id')
            ->orderBy('id')
            ->chunkById(500, function ($questions) {
                foreach ($questions as $question) {
                    DB::table('questions')
                        ->where('id', $question->id)
                        ->update([
                            'version_group_id' => (string) Str::uuid(),
                        ]);
                }
            });

        Schema::table('questions', function (Blueprint $table) {
            $table->unique(
                ['version_group_id', 'version_number'],
                'questions_version_group_version_unique'
            );
        });

        // 2. Simpan snapshot soal untuk setiap percobaan kuis.
        Schema::create('quiz_attempt_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_attempt_id')
                ->constrained('quiz_attempts')
                ->cascadeOnDelete();

            $table->foreignId('question_id')
                ->constrained('questions')
                ->restrictOnDelete();

            $table->text('question_text');
            $table->text('explanation')->nullable();
            $table->json('options');

            $table->timestamps();

            $table->unique(
                ['quiz_attempt_id', 'question_id'],
                'attempt_question_snapshot_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempt_questions');

        Schema::table('questions', function (Blueprint $table) {
            $table->dropUnique(
                'questions_version_group_version_unique'
            );

            $table->dropColumn([
                'version_group_id',
                'version_number',
                'is_active',
                'archived_at',
            ]);
        });
    }
};
