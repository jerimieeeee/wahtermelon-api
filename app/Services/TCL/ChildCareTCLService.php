<?php

namespace App\Services\TCL;

use App\Models\V1\Childcare\PatientCcdev;
use Illuminate\Support\Facades\DB;
use App\Services\ReportFilter\CategoryFilterService;

class ChildCareTCLService
{
    protected $categoryFilterService;

    public function __construct(CategoryFilterService $categoryFilterService)
    {
        $this->categoryFilterService = $categoryFilterService;
    }

    public function get_childcare_tcl($request)
    {
        return PatientCcdev::with([
            'patient',
            'patient.householdFolder',
            'patient.householdFolder.barangay.geographic',
            'mother.tdVaccine',
            'vaccine',
        ])
        ->tap(function ($query) use ($request) {
            $this->categoryFilterService->applyCategoryFilter($query, $request, 'patient_ccdevs.facility_code', 'patient_ccdevs.patient_id');
        })
        ->whereBetween(DB::raw('DATE(consult_date)'), [$request->start_date, $request->end_date])
        ->orderBy('consult_date')
        ->get();
    }
}
