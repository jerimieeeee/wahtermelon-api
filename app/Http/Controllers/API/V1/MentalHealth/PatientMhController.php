<?php

namespace App\Http\Controllers\API\V1\MentalHealth;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\MentalHealth\PatientMhRequest;
use App\Http\Resources\API\V1\MentalHealth\PatientMhResource;
use App\Models\V1\MentalHealth\PatientMh;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Spatie\QueryBuilder\QueryBuilder;

class PatientMhController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): ResourceCollection
    {
        $perPage = $request->per_page ?? self::ITEMS_PER_PAGE;

        $mhRecord = QueryBuilder::for(PatientMh::class)
            ->when($request->patient_id, function ($q) use ($request) {
                $q->where('patient_id', $request->patient_id);
            })
            ->when($request->id, function ($q) use ($request) {
                $q->where('id', $request->id);
            });

        return $perPage === 'all' ? PatientMhResource::collection($mhRecord->get()) : PatientMhResource::collection($mhRecord->paginate($perPage));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PatientMhRequest $request): JsonResponse
    {
        $data = PatientMh::updateOrCreate(['id' => $request->id], $request->validated());

        return response()->json(['data' => $data, 'status' => 'Success'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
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
