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
        Schema::table('appointments', function (Blueprint $table) {
            $table->char('referral_category_id', 2)->after('referral_facility_code')->nullable();
            $table->foreignId('referral_reason_id')->after('referral_category_id')->nullable()->on('lib_referral_reasons');

            $table->date('outcome_date')->after('referral_reason')->nullable();
            $table->foreignId('referral_refusal_id')->after('outcome_date')->nullable()->on('lib_referral_refusals');
            $table->string('refusal_others')->after('referral_refusal_id')->nullable();

            $table->foreignId('referral_uncoordinated_id')->after('refusal_others')->nullable()->on('lib_referral_uncoordinateds');
            $table->string('uncoordinated_others')->after('referral_uncoordinated_id')->nullable();

            $table->foreign('referral_category_id')->references('code')->on('lib_referral_categories');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['referral_category_id']);
            $table->dropForeign(['referral_reason_id']);
            $table->dropForeign(['referral_refusal_id']);
            $table->dropForeign(['referral_uncoordinated_id']);
            $table->dropColumn([
                'referral_category_id',
                'referral_reason_id',
                'outcome_date',
                'referral_refusal_id',
                'refusal_others',
                'referral_uncoordinated_id',
                'uncoordinated_others'
            ]);
        });
    }
};
