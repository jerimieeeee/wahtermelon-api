<?php

namespace App\Http\Resources\API\V1\ItemList;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ItemListResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'added_item' => $this->added_item,
            'facility_code' => $this->facility_code,
            'lib_item_id' => $this->lib_item_id,
            'libItemClaim' => $this->whenLoaded('libItemClaim'),
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price
        ];
    }
}
