<?php

namespace App\Http\Resources\API\V1\Consultation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConsultItemSupplyResource extends JsonResource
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
            'facility_code' => $this->facility_code,
            'added_item' => $this->added_item,
            'item_list_id' => $this->item_list_id,
            'item_list' => $this->whenLoaded('itemList'),
            'quantity' => $this->quantity,
            'unit_price' => $this->unit_price,
            'total_price' => $this->total_price
        ];
    }
}
