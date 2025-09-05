<?php

namespace App\Http\Controllers\API\V1\Reports\Adolescent;

use App\Http\Controllers\Controller;
use App\Services\Adolescent\AdolescentReportService;
use Illuminate\Http\Request;

class AdolescentReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AdolescentReportService $adolescentReportService)
    {
        //test
        $report = $adolescentReportService->get_adolescent_report($request)->get();
        $report2 = $adolescentReportService->get_adolescent_visits($request)->get();
        $report3 = $adolescentReportService->get_fp_service($request)->get();
        $report4 = $adolescentReportService->get_prenatal($request)->get();
        $report5 = $adolescentReportService->get_iron($request)->get();
        $report6 = $adolescentReportService->get_social_histories($request)->get();
        $report7 = $adolescentReportService->get_vitals($request)->get();
        $report8 = $adolescentReportService->get_dm_hpyn($request)->get();
        $report9 = $adolescentReportService->get_counselling($request)->get();
        $report10 = $adolescentReportService->risky_behavior($request)->get();
        $report11 = $adolescentReportService->get_top_5_disease($request)->get();

        return [
            'data' => [
                'main' => $report,
                'visits' => $report2,
                'fp' => $report3,
                'prenatal' => $report4,
                'iron' => $report5,
                'social_histories' => $report6,
                'vitals' => $report7,
                'dm_hypn' => $report8,
                'counselling' => $report9,
                'risky_behavior' => $report10,
                'top5' => $report11,
                ]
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
