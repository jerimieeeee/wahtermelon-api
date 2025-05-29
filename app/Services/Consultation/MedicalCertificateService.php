<?php

namespace App\Services\Consultation;

use App\Models\V1\Consultation\Consult;
use Illuminate\Support\Facades\DB;

class MedicalCertificateService
{
    public function get_medical_certificate($request)
    {
        return Consult::with([
            'patient.occupation',
            'patient.civilStatus',
            'consultNotes.finaldx.libIcd10',
            'patient.householdFolder.barangay',
            'patient.householdFolder.municipality',
            'physician',
            'facility.municipality'
        ])
        ->where('pt_group', 'cn')
        ->where('id', $request->consult_id)
        ->where('patient_id', $request->patient_id)
        ->get();
    }
}
