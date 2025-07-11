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
        Schema::table('lib_laboratories', function (Blueprint $table) {
            $table->foreignUlid('item_list_id')->nullable()->constrained('item_lists');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lib_laboratories', function (Blueprint $table) {
            $table->foreignUlid('item_list_id')->nullable()->constrained('item_lists');
        });
    }
};
