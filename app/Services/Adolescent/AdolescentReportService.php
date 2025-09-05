<?php

namespace App\Services\Adolescent;

use Illuminate\Support\Facades\DB;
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
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_10_to_14_accident',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'male_15_to_19_accident',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS 'female_10_to_14_accident',
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'F'
                                AND consult_asrh_comprehensives.seriously_injured = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19
                                AND consult_asrh_comprehensives.assessment_date BETWEEN ? AND ?
                                THEN patients.id
                                ELSE NULL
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
            ->leftJoin('patient_social_histories', 'patients.id', '=', 'patient_social_histories.patient_id');
    }

    public function get_adolescent_visits($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_adolescent_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'dn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_dental_visits',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_medical_consultation',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND consults.pt_group = 'cn'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_medical_consultation',
                        SUM(
                            CASE WHEN dental_oral_health_conditions.dental_caries_flag = 1
                                AND patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14 THEN
                                1
                            ELSE
                                0
                            END
                        ) AS male_10_to_14_dental_carries,
                        SUM(
                            CASE WHEN dental_oral_health_conditions.dental_caries_flag = 1
                                AND patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19 THEN
                                1
                            ELSE
                                0
                            END
                        ) AS male_15_to_19_dental_carries,
                        SUM(
                            CASE WHEN dental_oral_health_conditions.dental_caries_flag = 1
                                AND patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14 THEN
                                1
                            ELSE
                                0
                            END
                        ) AS female_10_to_14_dental_carries,
                        SUM(
                            CASE WHEN dental_oral_health_conditions.dental_caries_flag = 1
                                AND patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19 THEN
                                1
                            ELSE
                                0
                            END
                        ) AS female_15_to_19_dental_carries
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->leftJoin('consults', 'patients.id', '=', 'consults.patient_id')
            ->leftJoin('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->leftJoin('dental_oral_health_conditions', 'consults.id', '=', 'dental_oral_health_conditions.consult_id')
            ->whereBetween('consults.consult_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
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
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_fp_service'
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('patient_fp_methods', 'patients.id', '=', 'patient_fp_methods.patient_id')
            ->whereBetween('patient_fp_methods.enrollment_date', [$request->start_date, $request->end_date]);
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
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_prenatal',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND prenatal_date IS NOT NULL
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_prenatal'
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consult_mc_prenatals', 'patients.id', '=', 'consult_mc_prenatals.patient_id')
            ->whereBetween('consult_mc_prenatals.prenatal_date', [$request->start_date, $request->end_date]);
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
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_iron',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_services.lib_service_id = 'IRON'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_iron'
                    ")
                    ->tap(function ($query) use ($request) {
                        $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
                    })
                    ->join('patient_services', 'patients.id', '=', 'patient_services.patient_id')
                    ->whereBetween('patient_services.service_date', [$request->start_date, $request->end_date]);
    }

    public function get_social_histories($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.smoking = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_smoker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.alcohol = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_alcohol_drinker',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_illicit_drugs',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_social_histories.illicit_drugs = 'Y'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_illicit_drugs'
            ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('patient_social_histories', 'patients.id', '=', 'patient_social_histories.patient_id')
            ->whereBetween('patient_social_histories.updated_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
    }

    public function get_vitals($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi < 18.5
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi < 18.5
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi < 18.5
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi < 18.5
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_underweight',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi >= 25
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND patient_vitals.patient_bmi >= 25
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi >= 25
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_obese',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND patient_vitals.patient_bmi >= 25
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_obese'
            ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('patient_vitals', 'patients.id', '=', 'patient_vitals.patient_id')
            ->whereBetween('patient_vitals.vitals_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
    }

    public function get_dm_hpyn($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_dm_hypn',
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_15_to_19_dm_hypn',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_10_to_14_dm_hypn',
                        SUM(
                            CASE
                                WHEN patients.gender = 'F'
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_dm_hypn'
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consults', 'patients.id', '=', 'consults.patient_id')
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->whereIn('consult_notes_final_dxes.icd10_code', [
                //HYPERTENSION
                'G93.2', 'I10', 'I10.0', 'I10.1', 'I10.9', 'I11.0',
                'I11.9', 'I15', 'I15.0', 'I15.1', 'I15.2', 'I15.8',
                'I15.9', 'I27.0', 'K76.6', 'O10', 'O10.0', 'O10.4',
                'O10.9', 'O12', 'O13', 'O14', 'O16', 'P29.2',
                'R03.0',
                //HYPERTENSIVE
                'I11', 'I11.0', 'I11.9', 'I12', 'I12.0', 'I12.9', 'I13',
                'I13.0', 'I13.1', 'I13.2', 'I13.9', 'I67.4', 'O10.1',
                'O10.2', 'O10.3', 'O11', 'P00.0', 'T46.5', 'Y52.5',
                //DIABETES MELLITUS
                'E10', 'E10.1', 'E10.2', 'E10.3', 'E10.4', 'E10.5', 'E10.6', 'E10.8', 'E10.9',
                'E11', 'E11.0', 'E11.2', 'E11.3', 'E11.4', 'E11.5', 'E11.6', 'E11.8', 'E11.9',
                'E12', 'E12.9', 'E13', 'E13.0', 'E13.2', 'E13.3', 'E13.4', 'E13.5', 'E13.6',
                'E13.8', 'E13.9', 'E14', 'E14.0', 'E14.1', 'E14.2', 'E14.3', 'E14.4', 'E14.5',
                'E14.6', 'E14.7', 'E14.8', 'E14.9', 'E23.2', 'N08.3', 'N25.1', 'O24', 'O24.0',
                'O24.1', 'O24.2', 'O24.3', 'O24.4', 'O24.9', 'P70.0', 'P70.2', 'Z13.1', 'Z83.3'
            ])
            ->whereBetween('consults.consult_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
    }

    public function get_counselling($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        COUNT(
                            DISTINCT CASE
                                WHEN patients.gender = 'M'
                                    AND consults.pt_group = 'cn'
                                    AND (
                                        management_code = '2'
                                        OR management_code = '3'
                                    )
                                    AND TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14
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
                                THEN patients.id
                                ELSE NULL
                            END
                        ) AS female_15_to_19_counselling
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consults', 'patients.id', '=', 'consults.patient_id')
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->leftJoin('consult_notes_management', 'consult_notes.id', '=', 'consult_notes_management.notes_id')
            ->whereBetween('consults.consult_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
    }

    public function risky_behavior($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        SUM(
                            CASE
                                WHEN patients.gender = 'M'
                                AND consult_asrh_comprehensives.deleted_at IS NULL
                                AND consult_asrh_comprehensives.risky_behavior = 1
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14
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
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'female_15_to_19_risky_behavior'
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->leftJoin('consult_asrh_rapids', 'patients.id', '=', 'consult_asrh_rapids.patient_id')
            ->leftJoin('consult_asrh_comprehensives', 'consult_asrh_rapids.id', '=', 'consult_asrh_comprehensives.consult_asrh_rapid_id')
            ->whereBetween('consult_asrh_comprehensives.assessment_date', [$request->start_date, $request->end_date]);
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
            ->whereBetween('consults.consult_date', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ])
            ->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 0 AND 19")
            ->groupBy('lib_icd10s.icd10_desc')
            ->orderBy('patient_count', 'DESC')
            ->limit(5);
    }
}
