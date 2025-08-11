<?php

namespace App\Services\Fhsis2025\Morbidity;
use App\Services\ReportFilter\CategoryFilterService;

use Illuminate\Support\Facades\DB;

class MorbidityReportNameListService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_report_namelist($request)
    {
        return DB::table('patients')
            ->selectRaw("
                        CONCAT(patients.last_name, ',', ' ', patients.first_name) AS name,
                        patients.birthdate,
                        consults.consult_date,
                        consult_notes_final_dxes.icd10_code,
                        lib_icd10s.icd10_desc
                        ")
            ->join('consults', 'patients.id', '=', 'consults.id')
            ->join('consult_notes', 'consults.id', '=', 'consult_notes.consult_id')
            ->join('consult_notes_final_dxes', 'consult_notes.id', '=', 'consult_notes_final_dxes.notes_id')
            ->join('lib_icd10s', 'consult_notes_final_dxes.icd10_code', '=', 'lib_icd10s.icd10_code')
            ->join('users', 'consults.user_id', '=', 'users.id')
            //Male
            ->when($request->gender == 'M', function ($q) use ($request) {
                $q->when($request->date_type == 'days', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAYS, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                })
                ->where('patients.gender', 'M');
            })
            //Female
            ->when($request->gender == 'F', function ($q) use ($request) {
                $q->when($request->date_type == 'days', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAYS, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                })
                ->where('patients.gender', 'F');
            })
            //Male & Female
            ->when($request->gender == 'M-F', function ($q) use ($request) {
                $q->when($request->date_type == 'days', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(DAYS, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == 'years', function ($q) use ($request) {
                    $q->whereBetween(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), $request->age);
                })
                ->when($request->date_type == '>=60', function ($q) {
                    $q->where(DB::raw('TIMESTAMPDIFF(YEAR, patients.birthdate, consults.consult_date)'), '>=', 60);
                });
            })
            ->whereBetween(DB::raw('DATE(consults.consult_date)'), [$request->start_date, $request->end_date])
            ->whereBetween('consult_notes_final_dxes.icd10_code', $request->icd10_code)
            ->where('consult_notes_final_dxes.icd10_code', '<>', '000')
            ->tap(function ($query) use ($request) {
                $this->categoryFilterService->applyCategoryFilter($query, $request, 'consults.facility_code', 'consults.patient_id');
            });
    }
}
