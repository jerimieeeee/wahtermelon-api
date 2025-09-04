<?php

namespace App\Http\Controllers\API\V1\Libraries;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\Libraries\LibSalaryBracketResource;
use App\Models\V1\Libraries\LibSalaryBracket;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class LibSalaryBracketController extends Controller
{
    /**
    * Display a listing of the resource.
    *
    * @group Salary Brackets
    *
    * Get a list of all salary brackets.
    *
    * @response 200 scenario="Success" {
    *   "data": [
    *     {"id": 1, "desc": "₱ 9,000 and below"},
    *     {"id": 2, "desc": "₱ 10,000 to ₱ 19,000"},
    *     {"id": 3, "desc": "₱ 20,000 to ₱ 29,000"},
    *     {"id": 4, "desc": "₱ 30,000 to ₱ 39,000"},
    *     {"id": 5, "desc": "₱ 40,000 to ₱ 49,000"},
    *     {"id": 6, "desc": "₱ 50,000 and above"}
    *   ]
    * }
    */
    public function index()
    {
        $query = QueryBuilder::for(LibSalaryBracket::class)
            ->defaultSort('id')
            ->allowedSortsid('code');

        return LibSalaryBracketResource::collection($query->get());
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
     *
     * @group Salary Brackets
     *
     * Get a specific salary bracket by its ID.
     *
     * @urlParam id integer required The ID of the salary bracket. Example: 1
     *
     * @response 200 scenario="Success" {
     *   "data": {
     *     "id": 1,
     *     "desc": "₱ 9,000 and below"
     *   }
     * }
     */
    public function show(LibSalaryBracket $libSalaryBracket): LibSalaryBracketResource
    {
        $query = LibSalaryBracket::where('id', $$libSalaryBracket->id);
        $salary = QueryBuilder::for($query)
            ->first();

        return new LibSalaryBracketResource($salary);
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
