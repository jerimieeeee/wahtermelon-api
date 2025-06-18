<?php

namespace App\Services\Consultation;

use App\Models\V1\Consultation\Consult;
use Illuminate\Support\Facades\DB;

class MedicalCertificateService
{
    public function get_header()
    {
        return DB::table('facilities')
            ->selectRaw("
                        code AS facility_code,
                        CASE 
                            WHEN facilities.code IN (
                                'DOH000000000004806', 'DOH000000000000817', 'DOH000000000005338', 'DOH000000000005088', 
                                'DOH000000000000826', 'DOH000000000006113', 'DOH000000000003288', 'DOH000000000006106', 
                                'DOH000000000005236', 'DOH000000000027884', 'DOH000000000000832', 'DOH000000000002635', 
                                'DOH000000000006116', 'DOH000000000000844', 'DOH000000000006723', 'DOH000000000008218', 
                                'DOH000000000000850', 'DOH000000000007021', 'DOH000000000000851', 'DOH000000000002696', 
                                'DOH000000000005128', 'DOH000000000006121', 'DOH000000000003569', 'DOH000000000000860', 
                                'DOH000000000002263', 'DOH000000000003840', 'DOH000000000003841', 'DOH000000000005183', 
                                'DOH000000000005831', 'DOH000000000004151', 'DOH000000000024037', 'DOH000000000005342', 
                                'DOH000000000005279', 'DOH000000000027879', 'DOH000000000000893', 'DOH000000000000897', 
                                'DOH000000000000901', 'DOH000000000027922', 'DOH000000000002723', 'DOH000000000002524', 
                                'DOH000000000005173', 'DOH000000000002800', 'DOH000000000003062', 'DOH000000000000918', 
                                'DOH000000000050268', 'WAH000000000000001', 'DOH000000000004708', 'DOH000000000022594', 
                                'DOH000000000022598', 'DOH000000000006888', 'DOH000000000003500', 'DOH000000000003498'
                            ) 
                            THEN 'Manila Health Department'
                            ELSE NULL
                        END AS facility_name
                    ");
    }

    public function get_medical_certificate($request)
    {
        return Consult::with([
                'patient.occupation',
                'patient.civilStatus',
                'consultNotes.finaldx.libIcd10',
                'patient.householdFolder.barangay.geographic',
                'physician',
                'facility.municipality',
                'facility.province',    
            ])
            ->joinSub($this->get_header(), 'get_header', function ($join) {
                $join->on('consults.facility_code', '=', 'get_header.facility_code');
            })
            ->select(
                'consults.*',             // all consult columns
                'get_header.facility_name'
            )
            ->where('consults.pt_group', 'cn')
            ->where('consults.id', $request->consult_id)
            ->where('consults.patient_id', $request->patient_id)
            ->get();
    }
}
