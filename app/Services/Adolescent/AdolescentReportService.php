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
                                AND prenatal_date IS NOT NULL
                                AND TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 15 AND 19
                                AND consult_mc_prenatals.prenatal_date BETWEEN ? AND ?
                                THEN 1
                                ELSE 0
                            END
                        ) AS 'male_10_to_14_prenatal'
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
            ])
            ->leftJoin('consult_asrh_rapids', 'patients.id', '=', 'consult_asrh_rapids.patient_id')
            ->leftJoin('patient_vaccines', 'patients.id', '=', 'patient_vaccines.patient_id')
            ->leftJoin('consult_notes_management', 'patients.id', '=', 'consult_notes_management.patient_id')
            ->leftJoin('consult_mc_prenatals', 'patients.id', '=', 'consult_mc_prenatals.patient_id')
            ->leftJoin('patient_fp_methods', 'patients.id', '=', 'patient_fp_methods.patient_id')
            ->leftJoin('consults', function($join) {
                $join->on('patients.id', '=', 'consults.patient_id')
                    ->whereColumn('consults.consult_date', '>=', 'consult_asrh_rapids.assessment_date');
            })
            ->leftJoin('patient_services', function($join) {
                $join->on('patients.id', '=', 'patient_services.patient_id')
                    ->whereNull('patient_services.deleted_at');
            })
            ->join('users', 'patients.user_id', '=', 'users.id')
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            });
    }
}
