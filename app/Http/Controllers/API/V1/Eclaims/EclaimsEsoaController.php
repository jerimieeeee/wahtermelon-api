<?php

namespace App\Http\Controllers\API\V1\Eclaims;

use App\Http\Requests\API\V1\Consultation\ConsultItemSupplyRequest;
use App\Http\Resources\API\V1\Consultation\ConsultItemSupplyResource;
use App\Models\V1\Consultation\ConsultItemSupply;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class EclaimsEsoaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $itemSupplies = QueryBuilder::for(ConsultItemSupply::class)
        ->when(isset($request->consult_id), function ($q) use ($request) {
            $q->where('consult_id', '=', $request->consult_id);
        })
        ->with(['itemList.libItemClaim']);

        return ConsultItemSupplyResource::collection($itemSupplies->get());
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
