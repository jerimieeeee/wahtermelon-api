<?php

namespace App\Http\Resources\API\V1\Consultation;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;
use Illuminate\Support\Str;

class MedicalCertificateResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'municipality_name' => $this->facility->municipality->name,
            'header_name' => $this->facility_name ? $this->facility_name : 'Province Of '. $this->facility->province->name,
                /* $rawName = $this->facility_name ?? $this->facility->province->name,

                'header_name' => Str::contains($rawName, 'City Of')
                    ? $rawName
                    : 'Province Of ' . $rawName, */
            'facility_name' => $this->facility->facility_name,
            'province' => $this->facility->province->name,
            'consult_date' => $this->consult_date ? Carbon::parse($this->consult_date)->format('m/d/Y') : null,
            'patient_name' => ($this->patient->last_name ?? '') . ', ' . ($this->patient->first_name ?? '') . ' ' . ($this->patient->middle_name ?? ''),
            'file_patient_name' => ($this->patient->last_name ?? '') . '_' . ($this->patient->first_name ?? ''),
            'age' => ! empty($this->patient->birthdate) ? Carbon::parse($this->patient->birthdate)->diff($this->consult_date ?? '')->y.' Year(s) Old ' : '',
            'gender' => $this->patient->gender ?? null,
            'civil_status' => $this->patient->civilStatus->status_desc,
            'birthdate' => $this->patient->birthdate ? Carbon::parse($this->patient->birthdate)->format('m/d/Y') : null,
            'address' => ($this->patient->householdFolder->address ?? '') . ', ' . ($this->patient->householdFolder->barangay->name ?? '') . ', ' . ($this->patient->householdFolder->barangay->geographic->name ?? ''),
            'occupation'  => $this->patient->occupation->occupation_desc,
            'final_diagnosis' => $this->consultNotes->finaldx ?? null,
            'final_dx_remarks' => $this->consultNotes->fdx_remarks ?? null,
            'treatment_plan' => $this->consultNotes->plan ?? null,
             'physician' => ($this->physician->first_name ?? '') . ' ' .
               (isset($this->physician->middle_name) && $this->physician->middle_name !== '' ? strtoupper(substr($this->physician->middle_name, 0, 1)) . '. ' : '') .
               ($this->physician->last_name ?? ''),
            'physician_prc' => $this->physician->prc_number ?? null
            
        ];
    }
}
