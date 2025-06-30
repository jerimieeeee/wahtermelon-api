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
        Schema::table('consult_notes_final_dxes', function (Blueprint $table) {
            $table->index('notes_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consult_notes_final_dxes', function (Blueprint $table) {
            $table->dropIndex(['notes_id']);
        });
    }
};
