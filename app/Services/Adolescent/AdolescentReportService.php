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
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 10 AND 14
                                AND patients.created_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_registered',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 15 AND 19
                                AND patients.created_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_registered',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 10 AND 14
                                AND patients.created_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_registered',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 15 AND 19
                                AND patients.created_at BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_registered',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND consult_asrh_rapids.assessment_date = (
                                    SELECT
                                        MIN(inner_assessment.assessment_date)
                                    FROM
                                        consult_asrh_rapids AS inner_assessment
                                    WHERE
                                        inner_assessment.patient_id = consult_asrh_rapids.patient_id
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_assessed_headsss',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND consult_asrh_rapids.assessment_date = (
                                    SELECT
                                        MIN(inner_assessment.assessment_date)
                                    FROM
                                        consult_asrh_rapids AS inner_assessment
                                    WHERE
                                        inner_assessment.patient_id = consult_asrh_rapids.patient_id
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_assessed_headsss',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND consult_asrh_rapids.assessment_date = (
                                    SELECT
                                        MIN(inner_assessment.assessment_date)
                                    FROM
                                        consult_asrh_rapids AS inner_assessment
                                    WHERE
                                        inner_assessment.patient_id = consult_asrh_rapids.patient_id
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_assessed_headsss',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_rapids.id IS NOT NULL
                                AND consult_asrh_rapids.assessment_date = (
                                    SELECT
                                        MIN(inner_assessment.assessment_date)
                                    FROM
                                        consult_asrh_rapids AS inner_assessment
                                    WHERE
                                        inner_assessment.patient_id = consult_asrh_rapids.patient_id
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_assessed_headsss',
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
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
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
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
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
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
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
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                    AND patient_vaccines.vaccine_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_15_to_19_immunization,
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group IN('cn', 'ncd')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group IN('cn', 'ncd')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group IN('cn', 'ncd')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group IN('cn', 'ncd')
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
                        ) AS female_15_to_19_counselling,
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
                        ) AS 'female_15_to_19_prenatal',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_fp_methods.deleted_at IS NULL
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
                                AND patient_fp_methods.client_code IN('NA', 'CC', 'CM', 'RS')
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 15 AND 19
                                AND patient_fp_methods.enrollment_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_fp_service',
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
                                AND patient_vitals.patient_bmi > 18.5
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
                                AND patient_vitals.patient_bmi > 18.5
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
                                AND patient_vitals.patient_bmi > 18.5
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
                                AND patient_vitals.patient_bmi > 18.5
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
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND dental_oral_health_conditions.dental_caries_flag = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_dental_carries',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND dental_oral_health_conditions.dental_caries_flag = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_dental_carries',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND dental_oral_health_conditions.dental_caries_flag = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_dental_carries',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND dental_oral_health_conditions.dental_caries_flag = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_dental_carries',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_notes_final_dxes.icd10_code IN
                                (
                                'E10','E10.1','E10.2','E10.3','E10.4',
                                'E10.5','E10.6','E10.8','E10.9','E11',
                                'E11.0','E11.2','E11.3','E11.4','E11.5',
                                'E11.6','E11.8','E11.9','E12','E12.9',
                                'E13','E13.0','E13.2','E13.3','E13.4',
                                'E13.5','E13.6','E13.8','E13.9','E14','E14.0',
                                'E14.1','E14.2','E14.3','E14.4','E14.5','E14.6',
                                'E14.7','E14.8','E14.9','E23.2','N08.3','N25.1',
                                'O24','O24.0','O24.1','O24.2','O24.3','O24.4',
                                'O24.9','P70.0','P70.2','Z13.1','Z83.3',
                                'G93.2',
                                'I10','I10.0','I10.1','I10.9','I11.0','I11.9',
                                'I15','I15.0','I15.1','I15.2','I15.8','I15.9',
                                'I27.0','K76.6','O10','O10.0','O10.4','O10.9',
                                'O12','O13','O14','O16','P29.2','R03.0'
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_10_to_14_dm_hypn',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_notes_final_dxes.icd10_code IN
                                (
                                'E10','E10.1','E10.2','E10.3','E10.4',
                                'E10.5','E10.6','E10.8','E10.9','E11',
                                'E11.0','E11.2','E11.3','E11.4','E11.5',
                                'E11.6','E11.8','E11.9','E12','E12.9',
                                'E13','E13.0','E13.2','E13.3','E13.4',
                                'E13.5','E13.6','E13.8','E13.9','E14','E14.0',
                                'E14.1','E14.2','E14.3','E14.4','E14.5','E14.6',
                                'E14.7','E14.8','E14.9','E23.2','N08.3','N25.1',
                                'O24','O24.0','O24.1','O24.2','O24.3','O24.4',
                                'O24.9','P70.0','P70.2','Z13.1','Z83.3',
                                'G93.2',
                                'I10','I10.0','I10.1','I10.9','I11.0','I11.9',
                                'I15','I15.0','I15.1','I15.2','I15.8','I15.9',
                                'I27.0','K76.6','O10','O10.0','O10.4','O10.9',
                                'O12','O13','O14','O16','P29.2','R03.0'
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_15_to_19_dm_hypn',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_notes_final_dxes.icd10_code IN
                                (
                                'E10','E10.1','E10.2','E10.3','E10.4',
                                'E10.5','E10.6','E10.8','E10.9','E11',
                                'E11.0','E11.2','E11.3','E11.4','E11.5',
                                'E11.6','E11.8','E11.9','E12','E12.9',
                                'E13','E13.0','E13.2','E13.3','E13.4',
                                'E13.5','E13.6','E13.8','E13.9','E14','E14.0',
                                'E14.1','E14.2','E14.3','E14.4','E14.5','E14.6',
                                'E14.7','E14.8','E14.9','E23.2','N08.3','N25.1',
                                'O24','O24.0','O24.1','O24.2','O24.3','O24.4',
                                'O24.9','P70.0','P70.2','Z13.1','Z83.3',
                                'G93.2',
                                'I10','I10.0','I10.1','I10.9','I11.0','I11.9',
                                'I15','I15.0','I15.1','I15.2','I15.8','I15.9',
                                'I27.0','K76.6','O10','O10.0','O10.4','O10.9',
                                'O12','O13','O14','O16','P29.2','R03.0'
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_10_to_14_dm_hypn',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_notes_final_dxes.icd10_code IN
                                (
                                'E10','E10.1','E10.2','E10.3','E10.4',
                                'E10.5','E10.6','E10.8','E10.9','E11',
                                'E11.0','E11.2','E11.3','E11.4','E11.5',
                                'E11.6','E11.8','E11.9','E12','E12.9',
                                'E13','E13.0','E13.2','E13.3','E13.4',
                                'E13.5','E13.6','E13.8','E13.9','E14','E14.0',
                                'E14.1','E14.2','E14.3','E14.4','E14.5','E14.6',
                                'E14.7','E14.8','E14.9','E23.2','N08.3','N25.1',
                                'O24','O24.0','O24.1','O24.2','O24.3','O24.4',
                                'O24.9','P70.0','P70.2','Z13.1','Z83.3',
                                'G93.2',
                                'I10','I10.0','I10.1','I10.9','I11.0','I11.9',
                                'I15','I15.0','I15.1','I15.2','I15.8','I15.9',
                                'I27.0','K76.6','O10','O10.0','O10.4','O10.9',
                                'O12','O13','O14','O16','P29.2','R03.0'
                                )
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                AND consults.consult_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_15_to_19_dm_hypn',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND(
                                    (
                                      consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                      AND consult_asrh_rapid_answers.answer = 1
                                    ) OR
                                    (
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
                                AND(
                                    (
                                      consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                      AND consult_asrh_rapid_answers.answer = 1
                                    ) OR
                                    (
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
                                AND(
                                    (
                                      consult_asrh_rapid_answers.lib_rapid_questionnaire_id = 4
                                      AND consult_asrh_rapid_answers.answer = 1
                                    ) OR
                                    (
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
                        ) AS 'female_15_to_19_mental_concerns'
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
                //male_10_to_14_adolescent_visits
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //male_15_to_19_adolescent_visits
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_10_to_14_adolescent_visits
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_adolescent_visits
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
                //female_10_to_14_prenatal
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_prenatal
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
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
                //male_10_to_14_dental_carries
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //male_15_to_19_dental_carries
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_10_to_14_dental_carries
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_dental_carries
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //male_10_to_14_dm_hypn
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //male_15_to_19_dm_hypn
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_10_to_14_dm_hypn
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
                //female_15_to_19_dm_hypn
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
            ])
            ->leftJoin('consult_asrh_rapids', 'patients.id', '=', 'consult_asrh_rapids.patient_id')
            ->leftJoin('consult_asrh_rapid_answers', 'consult_asrh_rapids.id', '=', 'consult_asrh_rapid_answers.consult_asrh_rapid_id')
            ->leftJoin('consult_asrh_comprehensives', 'patients.id', '=', 'consult_asrh_comprehensives.patient_id')
            ->leftJoin('patient_vaccines', 'patients.id', '=', 'patient_vaccines.patient_id')
            ->leftJoin('consult_notes_management', 'patients.id', '=', 'consult_notes_management.patient_id')
            ->leftJoin('patient_mc', 'patients.id', '=', 'patient_mc.patient_id')
            ->leftJoin('patient_mc_pre_registrations', 'patient_mc.id', '=', 'patient_mc_pre_registrations.patient_mc_id')
            ->leftJoin('consult_mc_prenatals', 'patients.id', '=', 'consult_mc_prenatals.patient_id')
            ->leftJoin('patient_fp_methods', 'patients.id', '=', 'patient_fp_methods.patient_id')
            ->leftJoin('patient_social_histories', 'patients.id', '=', 'patient_social_histories.patient_id')
            ->leftJoin('dental_oral_health_conditions', 'patients.id', '=', 'dental_oral_health_conditions.patient_id')
            ->leftJoin('consults', function($join) {
                $join->on('patients.id', '=', 'consults.patient_id')
                    ->whereRaw('DATE(consults.consult_date) >= consult_asrh_rapids.assessment_date');
            })
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->leftJoin('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->leftJoin('patient_services', function($join) {
                $join->on('patients.id', '=', 'patient_services.patient_id')
                    ->whereNull('patient_services.deleted_at');
            })
            ->leftJoin('patient_vitals', function($join) use($request) {
                $join->on('patients.id', '=', 'patient_vitals.patient_id')
                    ->whereBetween('patient_vitals.vitals_date', [$request->start_date, $request->end_date])
                    ->whereRaw('patient_vitals.vitals_date = (
                             SELECT MAX(vitals_date) FROM patient_vitals pv2
                             WHERE pv2.patient_id = patients.id
                             AND pv2.vitals_date BETWEEN ? AND ?
                         )', [$request->start_date, $request->end_date]);
            })
            ->join('users', 'patients.user_id', '=', 'users.id')
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            });
    }
}
