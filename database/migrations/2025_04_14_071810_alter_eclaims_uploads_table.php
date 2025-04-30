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
        Schema::disableForeignKeyConstraints();
        Schema::table('eclaims_uploads', function (Blueprint $table) {
            $table->foreignUlid('eclaims_caserate_list_id')->nullable()->change();
            $table->string('pHospitalTransmittalNo', 21)->nullable()->change();
            $table->string('program_desc', 3)->nullable()->change();

            $table->dropForeign(['patient_id']);
            $table->string('patient_id')->nullable()->change();
        });
        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
