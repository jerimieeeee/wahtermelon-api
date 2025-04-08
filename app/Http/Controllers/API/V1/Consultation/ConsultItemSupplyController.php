<?php

namespace App\Http\Controllers\API\V1\Consultation;

use App\Http\Requests\API\V1\Consultation\ConsultItemSupplyRequest;
use App\Http\Resources\API\V1\Consultation\ConsultItemSupplyResource;
use App\Models\V1\Consultation\ConsultItemSupply;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConsultItemSupplyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
    public function store(ConsultItemSupplyRequest $request)
    {
        // return auth()->user()->facility_code;
        $data = ConsultItemSupply::updateOrCreate(['id' => $request->id], $request->validated());

        return response()->json(['data' => new ConsultItemSupplyResource($data), 'status' => 'Success'], 201);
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
