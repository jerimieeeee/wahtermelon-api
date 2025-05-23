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
        Schema::create('eclaims_esoa', function (Blueprint $table) {
            $table->id();
            $table->foreignUuid('user_id')->index()->constrained();
            $table->string('facility_code')->index();
            $table->foreignId('eclaims_upload_id');
            $table->string('category');
            $table->decimal('pChargesNetOfApplicableVat', 10, 2)->default(0);
            $table->decimal('pDOHMAP', 10, 2)->default(0);
            $table->decimal('pDSWD', 10, 2)->default(0);
            $table->decimal('pHMO', 10, 2)->default(0);
            $table->decimal('pPCSO', 10, 2)->default(0);
            $table->decimal('pPWDDiscount', 10, 2)->default(0);
            $table->decimal('pSeniorCitizenDiscount', 10, 2)->default(0);
            $table->timestamps();

            // $table->foreign('pHospitalTransmittalNo')->references('pHospitalTransmittalNo')->on('eclaims_uploads');
            $table->foreign('facility_code')->references('code')->on('facilities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eclaims_esoa');
    }
};
