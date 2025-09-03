<?php

namespace App\Http\Controllers\API\V1\ItemList;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\ItemList\ItemListRequest;
use App\Http\Resources\API\V1\ItemList\ItemListResource;
use App\Models\V1\ItemList\ItemList;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class ItemListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $perPage = $request->per_page ?? self::ITEMS_PER_PAGE;

        $columns = ['item_name'];
        $medicines = QueryBuilder::for(ItemList::class)
            ->when(isset($request->filter['search']), function ($q) use ($request, $columns) {
                $q->whereHas('libItemClaim', function ($q) use ($request, $columns) {
                    $q->orSearch($columns, 'LIKE', $request->filter['search']);
                })
                ->orWhere('added_item', 'LIKE', '%' . $request->filter['search'] . '%');
            })
            ->with(['libItemClaim']);

        if ($perPage === 'all') {
            return ItemListResource::collection($medicines->get());
        }

        return ItemListResource::collection($medicines->paginate($perPage)->withQueryString());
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
    public function store(ItemListRequest $request)
    {
        $validatedData = $request->validated();
        $itemList = ItemList::updateOrCreate(
            [
                'id' => $request->id,
            ], $validatedData
        );

        return response()->json([
            'message' => 'Item list created successfully',
            'data' => $itemList
        ], 201);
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
    public function destroy(ItemList $itemList)
    {
        $itemList->deleteOrFail();

        return response()->json(['status' => 'Successfully deleted!'], 200);
    }
}
