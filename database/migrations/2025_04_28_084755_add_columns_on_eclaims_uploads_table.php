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
        Schema::table('eclaims_uploads', function (Blueprint $table) {
            $table->string('pVoucherNo')->after('pCheckDate')->nullable();
            $table->string('pCheckNo')->after('pVoucherNo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eclaims_uploads', function (Blueprint $table) {
            $table->dropColumn('pVoucherNo');
            $table->dropColumn('pCheckNo');
        });
    }
};
