<?php

namespace App\Http\Resources\API\V1\Appointment;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AppointmentResource extends JsonResource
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
            'patient_id' => $this->when(! $this->relationLoaded('patient'), $this->patient_id),
            'patient' => $this->whenLoaded('patient'),
            'name' => $this->name,
            'program_code' => $this->program_code,
            'program_id' => $this->program_id,
            'facility_code' => $this->when(! $this->relationLoaded('facility'), $this->facility_code),
            'referral_facility_code' => $this->when(! $this->relationLoaded('facility'), $this->referral_facility_code),
            'facility' => $this->whenLoaded('facility'),
            'appointment_desc' => $this->appointment_desc,
            'modules' => $this->modules,
            'appointment_date' => $this->appointment_date?->format('Y-m-d'),
            'referral_reason' => $this->referral_reason,

            'referral_category_id' => $this->referral_category_id,
            'referral_reason_id' => $this->referral_reason_id,
            'outcome_date' => $this->outcome_date,
            'referral_refusal_id' => $this->referral_refusal_id,
            'refusal_others' => $this->refusal_others,
            'referral_uncoordinated_id' => $this->referral_uncoordinated_id,
            'uncoordinated_others' => $this->uncoordinated_others,
        ];
    }
}
