<?php

namespace App\Http\Controllers\API\V1\Reports\Fhsis2025\Morbidity;

use App\Http\Controllers\Controller;
use App\Services\Fhsis2025\Morbidity\MorbidityReportService;
use App\Services\ReportFilter\CategoryFilterService;
use Illuminate\Http\Request;

class MorbidityReport2025Controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, MorbidityReportService $morbidityReportService)
    {
        $morbidity = $morbidityReportService
            ->get_morbidity_report($request)
            ->orderBy('icd10_code')
            ->get();

        return [
            'data' => $morbidity
        ];
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
