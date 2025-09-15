<?php

namespace App\Services\Adolescent;
use App\Services\ReportFilter\CategoryFilterService;

use Illuminate\Support\Facades\DB;

class AdolescentReportNamelistService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_adolescent_namelist($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        patients.id AS patient_id,
                        CONCAT(patients.last_name, ',', ' ', patients.first_name, ', ', patients.middle_name) AS name,
	                    patients.birthdate,
	                    consults.consult_date AS consult_date,
	                    lib_pt_groups.desc AS pt_group,
	                    consult_notes_final_dxes.icd10_code AS icd10_code,
	                    lib_icd10s.icd10_desc AS icd10_desc
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->leftJoin('consult_asrh_rapids', 'patients.id', '=', 'consult_asrh_rapids.patient_id')
            ->leftJoin('consult_asrh_rapid_answers', 'consult_asrh_rapids.id', '=', 'consult_asrh_rapid_answers.consult_asrh_rapid_id')
            ->leftJoin('consult_asrh_comprehensives', 'patients.id', '=', 'consult_asrh_comprehensives.patient_id')
            ->leftJoin('patient_vaccines', 'patients.id', '=', 'patient_vaccines.patient_id')
            ->leftJoin('patient_mc', 'patients.id', '=', 'patient_mc.patient_id')
            ->leftJoin('patient_mc_pre_registrations', 'patient_mc.id', '=', 'patient_mc_pre_registrations.patient_mc_id')
            ->leftJoin('consult_mc_prenatals', 'patients.id', '=', 'consult_mc_prenatals.patient_id')
            ->leftJoin('patient_fp_methods', 'patients.id', '=', 'patient_fp_methods.patient_id')
            ->leftJoin('patient_social_histories', 'patients.id', '=', 'patient_social_histories.patient_id')
            ->leftJoin('patient_vitals', 'patients.id', '=', 'patient_vitals.patient_id')
            ->leftJoin('consults', 'patients.id', '=', 'consults.patient_id')
            ->leftJoin('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->leftJoin('consult_notes_management', 'consult_notes.id', '=', 'consult_notes_management.notes_id')
            ->leftJoin('dental_oral_health_conditions', 'patients.id', '=', 'dental_oral_health_conditions.patient_id')
            ->leftJoin('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->leftJoin('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
            ->leftJoin('patient_services', function ($join) {
                $join->on('patients.id', '=', 'patient_services.patient_id')
                    ->whereNull('patient_services.deleted_at');
            })
            ->leftJoin('lib_pt_groups', 'consults.pt_group', '=', 'lib_pt_groups.id')
            // AGE 10-14
            ->when($request->age == '10-14', function ($q) use ($request) {
                $q->when($request->indicator == 'registered', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patients.created_at)'), [$request->start_date, $request->end_date])
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'assessed_headsss', function ($q) use ($request) {
                    $q->whereNotNull('consult_asrh_rapids.id')
                        ->whereBetween(DB::raw(
                            '(SELECT MIN(c2.assessment_date) FROM consult_asrh_rapids c2
                                    WHERE c2.patient_id = consult_asrh_rapids.patient_id)'),
                            [$request->start_date, $request->end_date]
                        )
                        ->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14")
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'adolescent_visits', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->groupBy('consults.id');
                })
                ->when($request->indicator == 'referred_by_peer_educators', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consult_asrh_rapids.referral_date)'), [$request->start_date, $request->end_date])
                        ->where('consult_asrh_rapids.client_type', 'referred')
                        ->where('consult_asrh_rapids.lib_asrh_client_type_code', 04);
                })
                ->when($request->indicator == 'dental_visits', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->where('consults.pt_group', 'dn')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'iron', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_services.service_date)'), [$request->start_date, $request->end_date])
                        ->where('patient_services.lib_service_id', 'IRON')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'immunization', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_vaccines.vaccine_date)'), [$request->start_date, $request->end_date])
                        ->whereIn('patient_vaccines.vaccine_id', ['TDGR7', 'MRGR7', 'HPV'])
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'medical_consultation', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->where('consults.pt_group', 'cn')
                        ->groupBy('consult_notes.consult_id');
                })
                ->when($request->indicator == 'counselling', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->whereIn('consult_notes_management.management_code', [2, 3])
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'prenatal', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consult_mc_prenatals.prenatal_date)'), [$request->start_date, $request->end_date])
                        ->whereNotNull('consult_mc_prenatals.prenatal_date')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'fp_service', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_fp_methods.enrollment_date)'), [$request->start_date, $request->end_date])
                        ->whereNull('patient_fp_methods.deleted_at')
                        ->where('consults.pt_group', 'fp')
                        ->whereIn('patient_fp_methods.client_code', ['NA', 'CC', 'CM', 'RS'])
                        ->where(function ($query) {
                            $query->whereNull('patient_fp_methods.dropout_date')
                                ->orWhereColumn('patient_fp_methods.enrollment_date', '!=', 'patient_fp_methods.dropout_date');
                        })
                        ->groupBy('patient_fp_methods.id');
                })
                ->when($request->indicator == 'new_pregnant', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_mc_pre_registrations.pre_registration_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_mc_pre_registrations.pre_registration_date)'), [$request->start_date, $request->end_date])
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'risky_behavior', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consult_asrh_comprehensives.assessment_date)'), [$request->start_date, $request->end_date])
                        ->whereNull('consult_asrh_comprehensives.deleted_at')
                        ->where('consult_asrh_comprehensives.risky_behavior', 1)
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'underweight', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                        ->where('patient_vitals.patient_bmi', '<', 18.5)
                        ->where('patient_vitals.patient_bmi_class', 'Underweight')
                        ->groupBy('patient_vitals.patient_id', 'patient_vitals.vitals_date');
                })
                ->when($request->indicator == 'obese', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                        ->where('patient_vitals.patient_bmi', '>=', 25)
                        ->groupBy('patient_vitals.patient_id', 'patient_vitals.vitals_date');
                })
                ->when($request->indicator == 'smoker', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                        ->where('patient_social_histories.smoking', 'Y')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'alcohol_drinker', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                        ->where('patient_social_histories.alcohol', 'Y')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'illicit_drugs', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                        ->where('patient_social_histories.illicit_drugs', 'Y')
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'dental_carries', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->where('dental_oral_health_conditions.dental_caries_flag', 1)
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'dm_hypn', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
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
                        ->groupBy('consults.id', 'consult_notes_final_dxes.icd10_code');
                })
                ->when($request->indicator == 'mental_concerns', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consult_asrh_rapids.assessment_date)'), [$request->start_date, $request->end_date])
                        ->where(function ($query) {
                            $query->where(function ($query) {
                                $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 4)
                                    ->where('consult_asrh_rapid_answers.answer', 1);
                            })->orWhere(function ($query) {
                                $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 12)
                                    ->where('consult_asrh_rapid_answers.answer', 1);
                            });
                        })
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'accident', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                        ->where('consult_asrh_comprehensives.seriously_injured', 1)
                        ->groupBy('patients.id');
                })
                ->when($request->indicator == 'abuse_victim', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(consult_asrh_rapids.assessment_date)'), [$request->start_date, $request->end_date])
                        ->where(function ($q) {
                            $q->where(function ($query) {
                                $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 1)
                                    ->where('consult_asrh_rapid_answers.answer', 1);
                            })->orWhere(function ($query) {
                                $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 3)
                                    ->where('consult_asrh_rapid_answers.answer', 1);
                            })
                            ->orWhere(function ($query) {
                                $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 10)
                                    ->where('consult_asrh_rapid_answers.answer', 1);
                            });
                        })
                        ->groupBy('patients.id');
                });
            })
            // AGE 15-19
            ->when($request->age == '15-19', function ($q) use ($request) {
                $q->when($request->indicator == 'registered', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patients.created_at) BETWEEN 15 AND 19")
                        ->whereBetween(DB::raw('DATE(patients.created_at)'), [$request->start_date, $request->end_date])
                        ->groupBy('patients.id');
                })
                    ->when($request->indicator == 'assessed_headsss', function ($q) use ($request) {
                        $q->whereNotNull('consult_asrh_rapids.id')
                            ->whereBetween(DB::raw(
                                '(SELECT MIN(c2.assessment_date) FROM consult_asrh_rapids c2
                                    WHERE c2.patient_id = consult_asrh_rapids.patient_id)'),
                                [$request->start_date, $request->end_date]
                            )
                            ->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19")
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'adolescent_visits', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->groupBy('consults.id');
                    })
                    ->when($request->indicator == 'referred_by_peer_educators', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.referral_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consult_asrh_rapids.referral_date)'), [$request->start_date, $request->end_date])
                            ->where('consult_asrh_rapids.client_type', 'referred')
                            ->where('consult_asrh_rapids.lib_asrh_client_type_code', 04);
                    })
                    ->when($request->indicator == 'dental_visits', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->where('consults.pt_group', 'dn')
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'iron', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_services.service_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_services.service_date)'), [$request->start_date, $request->end_date])
                            ->where('patient_services.lib_service_id', 'IRON')
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'immunization', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vaccines.vaccine_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_vaccines.vaccine_date)'), [$request->start_date, $request->end_date])
                            ->whereIn('patient_vaccines.vaccine_id', ['TDGR7', 'MRGR7', 'HPV'])
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'medical_consultation', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->where('consults.pt_group', 'cn')
                            ->groupBy('consult_notes.consult_id');
                    })
                    ->when($request->indicator == 'counselling', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->whereIn('consult_notes_management.management_code', [2, 3])
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'prenatal', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_mc_prenatals.prenatal_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consult_mc_prenatals.prenatal_date)'), [$request->start_date, $request->end_date])
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'fp_service', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_fp_methods.enrollment_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_fp_methods.enrollment_date)'), [$request->start_date, $request->end_date])
                            ->whereNull('patient_fp_methods.deleted_at')
                            ->where('consults.pt_group', 'fp')
                            ->whereIn('patient_fp_methods.client_code', ['NA', 'CC', 'CM', 'RS'])
                            ->where(function ($query) {
                                $query->whereNull('patient_fp_methods.dropout_date')
                                    ->orWhereColumn('patient_fp_methods.enrollment_date', '!=', 'patient_fp_methods.dropout_date');
                            })
                            ->groupBy('patient_fp_methods.id');
                    })
                    ->when($request->indicator == 'new_pregnant', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_mc_pre_registrations.pre_registration_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_mc_pre_registrations.pre_registration_date)'), [$request->start_date, $request->end_date])
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'risky_behavior', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_comprehensives.assessment_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consult_asrh_comprehensives.assessment_date)'), [$request->start_date, $request->end_date])
                            ->whereNull('consult_asrh_comprehensives.deleted_at')
                            ->where('consult_asrh_comprehensives.risky_behavior', 1)
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'underweight', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                            ->where('patient_vitals.patient_bmi', '<', 18.5)
                            ->groupBy('patient_vitals.patient_id', 'patient_vitals.vitals_date');
                    })
                    ->when($request->indicator == 'obese', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                            ->where('patient_vitals.patient_bmi', '>=', 25)
                            ->groupBy('patient_vitals.patient_id', 'patient_vitals.vitals_date');
                    })
                    ->when($request->indicator == 'smoker', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                            ->where('patient_social_histories.smoking', 'Y')
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'alcohol_drinker', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                            ->where('patient_social_histories.alcohol', 'Y')
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'illicit_drugs', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_social_histories.updated_at) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_social_histories.updated_at)'), [$request->start_date, $request->end_date])
                            ->where('patient_social_histories.illicit_drugs', 'Y')
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'dental_carries', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->where('dental_oral_health_conditions.dental_caries_flag', 1)
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'dm_hypn', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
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
                            ->groupBy('consults.id', 'consult_notes_final_dxes.icd10_code');
                    })
                    ->when($request->indicator == 'mental_concerns', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consult_asrh_rapids.assessment_date)'), [$request->start_date, $request->end_date])
                            ->where(function ($query) {
                                $query->where(function ($query) {
                                    $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 4)
                                        ->where('consult_asrh_rapid_answers.answer', 1);
                                })->orWhere(function ($query) {
                                    $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 12)
                                        ->where('consult_asrh_rapid_answers.answer', 1);
                                });
                            })
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'accident', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
                            ->where('consult_asrh_comprehensives.seriously_injured', 1)
                            ->groupBy('patients.id');
                    })
                    ->when($request->indicator == 'abuse_victim', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consult_asrh_rapids.assessment_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(consult_asrh_rapids.assessment_date)'), [$request->start_date, $request->end_date])
                            ->where(function ($q) {
                                $q->where(function ($query) {
                                    $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 1)
                                        ->where('consult_asrh_rapid_answers.answer', 1);
                                })->orWhere(function ($query) {
                                    $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 3)
                                        ->where('consult_asrh_rapid_answers.answer', 1);
                                })
                                    ->orWhere(function ($query) {
                                        $query->where('consult_asrh_rapid_answers.lib_rapid_questionnaire_id', 10)
                                            ->where('consult_asrh_rapid_answers.answer', 1);
                                    });
                            })
                            ->groupBy('patients.id');
                    });
            })
            ->whereIn('patients.gender', explode(',', $request->gender));
    }

    public function get_top_5_disease_namelist($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        patients.id AS patient_id,
                        CONCAT(patients.last_name, ',', ' ', patients.first_name, ', ', patients.middle_name) AS name,
	                    patients.birthdate,
	                    consult_notes_final_dxes.icd10_code
                    ")
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'patients.facility_code', 'patients.id');
            })
            ->join('consults', 'patients.id', '=', 'consults.patient_id')
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->join('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
            ->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date) BETWEEN 0 AND 19")
            ->where('consult_notes_final_dxes.icd10_code', $request->icd10_code)
            ->whereBetween('consults.consult_date', [$request->start_date, $request->end_date]);
    }
}
