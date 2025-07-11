<?php

namespace App\Http\Resources\API\V1\MentalHealth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientMhResource extends JsonResource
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
            'patient_id' => $this->patient_id,
            'user_id' => $this->user_id,
            'facility_code' => $this->facility_code,
            'treatment_start' => $this->treatment_start,
            'treatment_end' => $this->treatment_end,
            'treatment_done' => $this->treatment_done,
            'treatment_remarks' => $this->treatment_remarks
        ];
    }
}
