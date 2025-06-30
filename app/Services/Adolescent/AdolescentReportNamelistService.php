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
	                    consult_mc_prenatals.prenatal_date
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
            ->leftJoin('consults', 'patients.id', '=', 'consults.patient_id')
            ->leftJoin('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->leftJoin('consult_notes_management', 'consult_notes.id', '=', 'consult_notes_management.notes_id')
            ->leftJoin('dental_oral_health_conditions', 'consults.id', '=', 'dental_oral_health_conditions.consult_id')
            ->leftJoin('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->leftJoin('patient_services', function ($join) {
                $join->on('patients.id', '=', 'patient_services.patient_id')
                    ->whereNull('patient_services.deleted_at');
            })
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
                        ->groupBy('patients.id', 'consults.pt_group', 'consults.consult_date');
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
                        ->groupBy('patients.id', 'consults.consult_date');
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
                        ->where('consult_asrh_comprehensives.risky_behavior', 1);
                })
                ->when($request->indicator == 'underweight', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                        ->where('patient_vitals.patient_bmi', '<', 18.5)
                        ->where('patient_vitals.patient_bmi_class', 'Underweight');
                })
                ->when($request->indicator == 'obese', function ($q) use ($request) {
                    $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 10 AND 14")
                        ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                        ->where('patient_vitals.patient_bmi', '>=', 18.5)
                        ->where('patient_vitals.patient_bmi_class', 'Underweight');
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
                        ->where('dental_oral_health_conditions.dental_caries_flag', 1);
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
                        ->where('consult_asrh_comprehensives.seriously_injured', 1);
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
                            ->groupBy('patients.id', 'consults.pt_group', 'consults.consult_date');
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
                            ->groupBy('patients.id', 'consults.consult_date');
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
                            ->where('consult_asrh_comprehensives.risky_behavior', 1);
                    })
                    ->when($request->indicator == 'underweight', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                            ->where('patient_vitals.patient_bmi', '<', 18.5)
                            ->where('patient_vitals.patient_bmi_class', 'Underweight');
                    })
                    ->when($request->indicator == 'obese', function ($q) use ($request) {
                        $q->whereRaw("TIMESTAMPDIFF(YEAR, patients.birthdate, patient_vitals.vitals_date) BETWEEN 15 AND 19")
                            ->whereBetween(DB::raw('DATE(patient_vitals.vitals_date)'), [$request->start_date, $request->end_date])
                            ->where('patient_vitals.patient_bmi', '>=', 18.5)
                            ->where('patient_vitals.patient_bmi_class', 'Underweight');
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
                            ->where('dental_oral_health_conditions.dental_caries_flag', 1);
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
                            ->where('consult_asrh_comprehensives.seriously_injured', 1);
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
