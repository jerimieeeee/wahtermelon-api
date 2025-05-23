<?php

namespace App\Http\Resources\API\V1\Eclaims;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EclaimsEsoaResource extends JsonResource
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
            // 'facility_code' => $this->when(! $this->relationLoaded('facility'), $this->facility_code),
            // 'facility' => $this->whenLoaded('facility'),
            // 'user_id' => $this->when(! $this->relationLoaded('user'), $this->user_id),
            // 'user' => $this->whenLoaded('user'),
            'eclaims_upload_id' => $this->eclaims_upload_id,
            'category' => $this->category,
            'pChargesNetOfApplicableVat' => $this->pChargesNetOfApplicableVat,
            'pDOHMAP' => $this->pDOHMAP,
            'pDSWD' => $this->pDSWD,
            'pHMO' => $this->pHMO,
            'pPCSO' => $this->pPCSO,
            'pPWDDiscount' => $this->pPWDDiscount,
            'pSeniorCitizenDiscount' => $this->pSeniorCitizenDiscount,
        ];
    }
}
