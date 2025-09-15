<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patient_fp', function (Blueprint $table) {
            $table->foreignId('lib_salary_bracket_id')->nullable()->index()->after('average_monthly_income')
                ->constrained('lib_salary_brackets')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->decimal('average_monthly_income', 12, 2)->nullable(1)->change();
        });

        // Artisan::call('average:salary-update');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_fp', function (Blueprint $table) {
            $table->dropForeign(['lib_salary_bracket_id']);
            $table->dropColumn('lib_salary_bracket_id');
            $table->decimal('average_monthly_income', 12, 2)->nullable(0)->change();
        });
    }
};
