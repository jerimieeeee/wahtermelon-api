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
        Schema::table('dental_oral_health_conditions', function (Blueprint $table) {
            $table->index('healthy_gums_flag');
            $table->index('orally_fit_flag');
            $table->index('oral_rehab_flag');
            $table->index('dental_caries_flag');
            $table->index('gingivitis_flag');
            $table->index('periodontal_flag');
            $table->index('debris_flag');
            $table->index('calculus_flag');
            $table->index('abnormal_growth_flag');
            $table->index('cleft_lip_flag');
            $table->index('supernumerary_flag');
            $table->index('dento_facial_flag');
            $table->index('others_flag');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dental_oral_health_conditions', function (Blueprint $table) {
            $table->dropIndex(['healthy_gums_flag']);
            $table->dropIndex(['orally_fit_flag']);
            $table->dropIndex(['oral_rehab_flag']);
            $table->dropIndex(['dental_caries_flag']);
            $table->dropIndex(['gingivitis_flag']);
            $table->dropIndex(['periodontal_flag']);
            $table->dropIndex(['debris_flag']);
            $table->dropIndex(['calculus_flag']);
            $table->dropIndex(['abnormal_growth_flag']);
            $table->dropIndex(['cleft_lip_flag']);
            $table->dropIndex(['supernumerary_flag']);
            $table->dropIndex(['dento_facial_flag']);
            $table->dropIndex(['others_flag']);
        });
    }
};
