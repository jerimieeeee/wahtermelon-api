<?php

namespace App\Services\Adolescent;

use App\Http\Resources\API\V1\Reports\DailyServiceConsultationReportResource;
use App\Models\V1\Adolescent\ConsultAsrhRapid;
use App\Models\V1\Consultation\Consult;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;
use App\Services\ReportFilter\CategoryFilterService;

class AdolescentReportService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_adolescent_report($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 10 AND 14
                                AND patients.created_at BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_10_to_14_registered',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 15 AND 19
                                AND patients.created_at BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_15_to_19_registered',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 10 AND 14
                                AND patients.created_at BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_10_to_14_registered',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 15 AND 19
                                AND patients.created_at BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_15_to_19_registered',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND (
                                    SELECT
                                        MIN(c2.assessment_date)
                                    FROM
                                        consult_asrh_rapids c2
                                    WHERE
                                        c2.patient_id = consult_asrh_rapids.patient_id
                                ) BETWEEN ? AND ?
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_10_to_14_assessed_headsss,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND (
                                    SELECT
                                        MIN(c2.assessment_date)
                                    FROM
                                        consult_asrh_rapids c2
                                    WHERE
                                        c2.patient_id = consult_asrh_rapids.patient_id
                                ) BETWEEN ? AND ?
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_15_to_19_assessed_headsss,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND (
                                    SELECT
                                        MIN(c2.assessment_date)
                                    FROM
                                        consult_asrh_rapids c2
                                    WHERE
                                        c2.patient_id = consult_asrh_rapids.patient_id
                                ) BETWEEN ? AND ?
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_10_to_14_assessed_headsss,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND (
                                    SELECT
                                        MIN(c2.assessment_date)
                                    FROM
                                        consult_asrh_rapids c2
                                    WHERE
                                        c2.patient_id = consult_asrh_rapids.patient_id
                                ) BETWEEN ? AND ?
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_15_to_19_assessed_headsss,
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND client_type = 'referred'
                                AND lib_asrh_client_type_code = '04'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.referral_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_referred_by_peer_educators',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND client_type = 'referred'
                                AND lib_asrh_client_type_code = '04'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.referral_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_referred_by_peer_educators',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND client_type = 'referred'
                                AND lib_asrh_client_type_code = '04'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.referral_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_referred_by_peer_educators',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND client_type = 'referred'
                                AND lib_asrh_client_type_code = '04'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.referral_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_referred_by_peer_educators',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_iron',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                    AND (
                                        vaccine_id = 'TDGR7'
                                        OR vaccine_id = 'MRGR7'
                                        OR vaccine_id = 'HPV'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 10 AND 14
                                    AND patient_vaccines.vaccine_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_10_to_14_immunization,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                    AND (
                                        vaccine_id = 'TDGR7'
                                        OR vaccine_id = 'MRGR7'
                                        OR vaccine_id = 'HPV'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 15 AND 19
                                    AND patient_vaccines.vaccine_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_15_to_19_immunization,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                    AND (
                                        vaccine_id = 'TDGR7'
                                        OR vaccine_id = 'MRGR7'
                                        OR vaccine_id = 'HPV'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 10 AND 14
                                    AND patient_vaccines.vaccine_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_10_to_14_immunization,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                    AND (
                                        vaccine_id = 'TDGR7'
                                        OR vaccine_id = 'MRGR7'
                                        OR vaccine_id = 'HPV'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 15 AND 19
                                    AND patient_vaccines.vaccine_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_15_to_19_immunization,
                        COUNT(
                            DISTINCT CASE
                               WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, patient_mc_pre_registrations.pre_registration_date) BETWEEN 10 AND 14
                               AND patient_mc_pre_registrations.pre_registration_date BETWEEN ? AND ?
                               THEN patient_mc_pre_registrations.patient_mc_id
                               ELSE NULL
                               END
                        ) AS female_10_to_14_new_pregnant,
                        COUNT(
                            DISTINCT CASE
                               WHEN TIMESTAMPDIFF(YEAR, patients.birthdate, patient_mc_pre_registrations.pre_registration_date) BETWEEN 15 AND 19
                               AND patient_mc_pre_registrations.pre_registration_date BETWEEN ? AND ?
                               THEN patient_mc_pre_registrations.patient_mc_id
                               ELSE NULL
                               END
                        ) AS female_15_to_19_new_pregnant,
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.deleted_at IS NULL
                                AND consult_asrh_comprehensives.risky_behavior = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_risky_behavior',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.deleted_at IS NULL
                                AND consult_asrh_comprehensives.risky_behavior = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_risky_behavior',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.deleted_at IS NULL
                                AND consult_asrh_comprehensives.risky_behavior = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_risky_behavior',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.deleted_at IS NULL
                                AND consult_asrh_comprehensives.risky_behavior = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_risky_behavior',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi < 18.5
                                AND patient_vitals.patient_bmi_class = 'Underweight'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi < 18.5
                                AND patient_vitals.patient_bmi_class = 'Underweight'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi < 18.5
                                AND patient_vitals.patient_bmi_class = 'Underweight'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi < 18.5
                                AND patient_vitals.patient_bmi_class = 'Underweight'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi >= 25
                                AND patient_vitals.patient_bmi_class = 'Obese'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi >= 25
                                AND patient_vitals.patient_bmi_class = 'Obese'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi >= 25
                                AND patient_vitals.patient_bmi_class = 'Obese'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi >= 25
                                AND patient_vitals.patient_bmi_class = 'Obese'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                AND patient_vitals.vitals_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                AND patient_social_histories.updated_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_illicit_drugs',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 12
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_10_to_14_mental_concerns',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 12
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_15_to_19_mental_concerns',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 12
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_10_to_14_mental_concerns',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 12
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_15_to_19_mental_concerns',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_accident',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_accident',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_accident',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_accident',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 1
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 3
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 10
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_10_to_14_abuse_victim',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 1
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 3
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 10
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_15_to_19_abuse_victim',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 1
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 3
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 10
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_10_to_14_abuse_victim',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND (
                                    (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 1
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 3
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                    OR (
                                        consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 10
                                        AND consult_asrh_rapid_answers.answer = 1
                                    )
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_rapids.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_15_to_19_abuse_victim'
                ",
                [
                    //male_10_to_14_registered
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_registered
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_registered
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_registered
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_assessed_headsss
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_assessed_headsss
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_assessed_headsss
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_assessed_headsss
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_referred_by_peer_educators
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_referred_by_peer_educators
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_referred_by_peer_educators
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_referred_by_peer_educators
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_iron
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_iron
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_iron
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_iron
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_immunization
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_immunization
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_immunization
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_immunization
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_new_pregnant
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_new_pregnant
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_risky_behavior
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_risky_behavior
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_risky_behavior
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_risky_behavior
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_underweight
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_underweight
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_underweight
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_underweight
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_obese
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_obese
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_obese
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_obese
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_smoker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_smoker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_smoker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_smoker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_alcohol_drinker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_alcohol_drinker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_alcohol_drinker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_alcohol_drinker
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_illicit_drugs
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_illicit_drugs
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_illicit_drugs
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_illicit_drugs
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_mental_concern
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_mental_concern
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_mental_concern
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_mental_concern
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_accident
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_accident
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_accident
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_accident
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_10_to_14_abuse_victim
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //male_15_to_19_abuse_victim
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_10_to_14_abuse_victim
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                    //female_15_to_19_abuse_victim
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59',
                ])
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->leftJoin('consult_asrh_rapids', 'patients.id', '=', 'consult_asrh_rapids.patient_id')
            ->leftJoin('consult_asrh_rapid_answers', 'consult_asrh_rapids.id', '=', 'consult_asrh_rapid_answers.consult_asrh_rapid_id')
            ->leftJoin('consult_asrh_comprehensives', 'patients.id', '=', 'consult_asrh_comprehensives.patient_id')
            ->leftJoin('patient_vaccines', 'patients.id', '=', 'patient_vaccines.patient_id')
            ->leftJoin('patient_mc', 'patients.id', '=', 'patient_mc.patient_id')
            ->leftJoin('patient_mc_pre_registrations', 'patient_mc.id', '=', 'patient_mc_pre_registrations.patient_mc_id')
            ->leftJoin('patient_social_histories', 'patients.id', '=', 'patient_social_histories.patient_id')
            ->leftJoin(DB::raw("(
                        SELECT
                            pv1.id AS vitals_id,
                            pv1.patient_id,
                            MAX(pv1.vitals_date) AS latest_vitals_date
                        FROM
                            patient_vitals AS pv1
                        WHERE
                            pv1.vitals_date BETWEEN '2025-03-01' AND '2025-03-31'
                    ) AS latest_vitals"), 'patients.id', '=', 'latest_vitals.patient_id')
            ->leftJoin('patient_vitals', function ($join) {
                $join->on('patients.id', '=', 'patient_vitals.patient_id')
                    ->on('patient_vitals.vitals_date', '=', 'latest_vitals.latest_vitals_date');
            })
//            ->leftJoin('consults', 'patients.id', '=', 'consults.patient_id')
//            ->leftJoin('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
//            ->leftJoin('consult_notes_management', 'consult_notes.id', '=', 'consult_notes_management.notes_id')
//            ->leftJoin('dental_oral_health_conditions', 'consults.id', '=', 'dental_oral_health_conditions.consult_id')
//            ->leftJoin('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->leftJoin('patient_services', function ($join) {
                $join->on('patients.id', '=', 'patient_services.patient_id')
                    ->whereNull('patient_services.deleted_at');
            });
    }

    public function get_adolescent_visits($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_medical_consultation',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                    AND consults.pt_group = 'cn'
                                    AND (
                                        management_code = '2'
                                        OR management_code = '3'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                    AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_10_to_14_counselling,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                    AND consults.pt_group = 'cn'
                                    AND (
                                        management_code = '2'
                                        OR management_code = '3'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                    AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS male_15_to_19_counselling,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                    AND consults.pt_group = 'cn'
                                    AND (
                                        management_code = '2'
                                        OR management_code = '3'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                    AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_10_to_14_counselling,
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'cn'
                                AND (
                                    management_code = '2'
                                    OR management_code = '3'
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_15_to_19_counselling
                    ", [
                        //male_10_to_14_adolescent_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_15_to_19_adolescent_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_10_to_14_abuse_victim
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_15_to_19_adolescent_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_10_to_14_dental_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_15_to_19_dental_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_10_to_14_dental_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_15_to_19_dental_visits
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_10_to_14_medical_consultation
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_15_to_19_medical_consultation
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_10_to_14_medical_consultation
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_15_to_19_medical_consultation
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_10_to_14_counselling
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_15_to_19_counselling
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_10_to_14_counselling
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_15_to_19_counselling
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                    ])
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consults', 'patients.id', '=', 'consults.patient_id')
            ->leftJoin('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
//            ->leftJoin('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->leftJoin('consult_notes_management', 'consult_notes.id', '=', 'consult_notes_management.notes_id');
    }

    public function get_fp_service($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_fp_methods.deleted_at IS NULL
                                AND (patient_fp_methods.dropout_date IS NULL OR patient_fp_methods.enrollment_date != patient_fp_methods.dropout_date)
                                AND patient_fp_methods.client_code IN('NA', 'CC', 'CM', 'RS')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 10 AND 14
                                AND patient_fp_methods.enrollment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_fp_service',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_fp_methods.deleted_at IS NULL
                                AND (patient_fp_methods.dropout_date IS NULL OR patient_fp_methods.enrollment_date != patient_fp_methods.dropout_date)
                                AND patient_fp_methods.client_code IN('NA', 'CC', 'CM', 'RS')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 15 AND 19
                                AND patient_fp_methods.enrollment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_fp_service',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_fp_methods.deleted_at IS NULL
                                AND (patient_fp_methods.dropout_date IS NULL OR patient_fp_methods.enrollment_date != patient_fp_methods.dropout_date)
                                AND patient_fp_methods.client_code IN('NA', 'CC', 'CM', 'RS')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 10 AND 14
                                AND patient_fp_methods.enrollment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_fp_service',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_fp_methods.deleted_at IS NULL
                                AND (patient_fp_methods.dropout_date IS NULL OR patient_fp_methods.enrollment_date != patient_fp_methods.dropout_date)
                                AND patient_fp_methods.client_code IN('NA', 'CC', 'CM', 'RS')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 15 AND 19
                                AND patient_fp_methods.enrollment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_fp_service'
                    ", [
                //male_10_to_14_fp_service
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //male_15_to_19_fp_service
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_10_to_14_fp_service
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_fp_service
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ])
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('patient_fp_methods', 'patients.id', '=', 'patient_fp_methods.patient_id');
    }

    public function get_prenatal($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND prenatal_date IS NOT NULL
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 10 AND 14
                                AND consult_mc_prenatals.prenatal_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_prenatal',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND prenatal_date IS NOT NULL
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 15 AND 19
                                AND consult_mc_prenatals.prenatal_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_prenatal'
                    ", [
                //female_10_to_14_prenatal
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_prenatal
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ])
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consult_mc_prenatals', 'patients.id', '=', 'consult_mc_prenatals.patient_id');
    }

    public function get_iron($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                AND patient_services.service_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_iron'
                    ", [
                        //male_10_to_14_iron
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //male_15_to_19_iron
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_10_to_14_iron
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                        //female_15_to_19_iron
                        $request->start_date . ' 00:00:00',
                        $request->end_date . ' 23:59:59',
                    ])
                    ->tap(function ($query) use ($request) {
                        $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
                    })
                    ->join('patient_services', 'patients.id', '=', 'patient_services.patient_id');
    }


    public function get_top_5_disease($request)
    {
        return DB::table('patients')
            ->selectRaw('
                        consult_notes_final_dxes.icd10_code,
                        lib_icd10s.icd10_desc,
                        COUNT(*) AS patient_count
                    ')
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consults', 'patients.id', '=', 'consults.patient_id')
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->join('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
            ->where('consult_notes_final_dxes.icd10_code', '<>', '000')
            ->whereBetween('consults.consult_date', [$request->start_date, $request->end_date])
            ->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 0 AND 19")
            ->groupBy('lib_icd10s.icd10_desc')
            ->orderBy('patient_count', 'DESC')
            ->limit(5);
    }
}
