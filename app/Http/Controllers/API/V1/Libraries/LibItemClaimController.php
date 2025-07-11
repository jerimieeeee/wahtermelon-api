<?php

namespace App\Http\Controllers\API\V1\Libraries;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\Libraries\LibItemClaimResource;
use App\Models\V1\Libraries\LibItemClaim;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Spatie\QueryBuilder\QueryBuilder;

class LibItemClaimController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): ResourceCollection
    {
        $perPage = $request->per_page ?? self::ITEMS_PER_PAGE;
        $columns = ['item_name'];
        $query = QueryBuilder::for(LibItemClaim::class)
            ->when(isset($request->filter['search']), function ($q) use ($request, $columns) {
                $q->orSearch($columns, 'LIKE', $request->filter['search']);
            })
            ->when(isset($request->category), function ($q) use ($request) {
                $q->where('category', $request->category);
            });

        if ($perPage === 'all') {
            return LibItemClaimResource::collection($query->get());
        }

        return LibItemClaimResource::collection($query->paginate($perPage)->withQueryString());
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
