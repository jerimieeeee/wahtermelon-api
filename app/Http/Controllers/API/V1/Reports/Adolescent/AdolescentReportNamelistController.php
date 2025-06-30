<?php

namespace App\Http\Controllers\API\V1\Reports\Adolescent;

use App\Http\Controllers\Controller;
use App\Services\Adolescent\AdolescentReportNamelistService;
use Illuminate\Http\Request;

class AdolescentReportNamelistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AdolescentReportNamelistService $service)
    {
        $perPage = $request->per_page ?? self::ITEMS_PER_PAGE;

        $data = null;

        //Return Medical, Social, Oral Health Status
        if (in_array($request->indicator, [
            'registered',
            'assessed_headsss',
            'adolescent_visits',
            'referred_by_peer_educators',
            'dental_visits',
            'iron',
            'immunization',
            'medical_consultation',
            'counselling',
            'prenatal',
            'fp_service',
            'new_pregnant',
            'risky_behavior',
            'underweight',
            'obese',
            'smoker',
            'alcohol_drinker',
            'illicit_drugs',
            'dental_carries',
            'dm_hypn',
            'mental_concerns',
            'accident',
            'abuse_victim',
        ])) {
            // If the condition is true, fetch the data
            $query = $service->get_adolescent_namelist($request);

            $data = $query->get();
        }

        //Return Orally Fit Children
        if (in_array($request->indicator, [
            'top5',
        ])) {
            // If the condition is true, fetch the data
            $query = $service->get_top_5_disease_namelist($request);

            $data = $query->get();
        }

        // Check if search term is provided
        if ($request->has('search')) {
            $searchTerm = $request->input('search');

            // Split the search term by space
            $keywords = explode(' ', $searchTerm);

            // Filter the namelist collection based on each keyword
            $filteredNamelist = $data->filter(function ($item) use ($keywords) {
                foreach ($keywords as $keyword) {
                    if (stripos($item->last_name, $keyword) !== false ||
                        stripos($item->middle_name, $keyword) !== false ||
                        stripos($item->first_name, $keyword) !== false) {
                        return true;
                    }
                }
                return false;
            });
        } else {
            // If no search term provided, use the original namelist
            $filteredNamelist = $data;
        }

        // Count the total number of items in the filtered namelist
        $totalItems = $filteredNamelist->count();

        // Calculate the last page
        $lastPage = ceil($totalItems / $perPage);

        // Paginate the filtered namelist
        $page = $request->has('page') ? $request->input('page') : 1;
        $offset = ($page - 1) * $perPage;
        $data = $filteredNamelist->slice($offset, $perPage)->values();

        return [
            'current_page' => $page,
            'last_page' => $lastPage,
            'data' => $data,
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
