
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_attempt_adjustments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('quiz_attempt_id')
                ->constrained('quiz_attempts')
                ->restrictOnDelete();

            // void atau correct
            $table->string('action', 20);

            // Nilai asli dalam skala 0-100 saat tindakan dilakukan.
            $table->decimal('original_score', 5, 2);

            // Hanya diisi jika action = correct.
            $table->decimal('corrected_score', 5, 2)->nullable();

            // Alasan pembatalan atau koreksi.
            $table->text('reason');

            // Petugas yang melakukan tindakan.
            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['quiz_attempt_id', 'id']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempt_adjustments');
    }
};
