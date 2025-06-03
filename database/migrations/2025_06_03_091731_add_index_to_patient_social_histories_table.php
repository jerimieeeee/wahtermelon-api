<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('patient_social_histories', function (Blueprint $table) {
            $table->index('smoking');
            $table->index('alcohol');
            $table->index('illicit_drugs');
            $table->index('sexually_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patient_social_histories', function (Blueprint $table) {
            $table->dropIndex(['smoking']);
            $table->dropIndex(['alcohol']);
            $table->dropIndex(['illicit_drugs']);
            $table->dropIndex(['sexually_active']);
        });
    }
};
