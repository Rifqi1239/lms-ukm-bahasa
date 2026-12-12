
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('final_grade_records', function (Blueprint $table) {
            $table->foreignId('revoked_by')
                ->nullable()
                ->after('approved_at')
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('revoked_at')
                ->nullable()
                ->after('revoked_by');

            $table->text('revocation_reason')
                ->nullable()
                ->after('revoked_at');
        });
    }

    public function down(): void
    {
        Schema::table('final_grade_records', function (Blueprint $table) {
            $table->dropForeign(['revoked_by']);

            $table->dropColumn([
                'revoked_by',
                'revoked_at',
                'revocation_reason',
            ]);
        });
    }
};
