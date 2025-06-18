<?php

namespace App\Http\Controllers\API\V1\Consultation;

use App\Http\Controllers\Controller;
use App\Http\Resources\API\V1\Consultation\MedicalCertificateResource;
use App\Models\V1\Consultation\Consult;
use App\Services\Consultation\MedicalCertificateService;
use Illuminate\Http\Request;

class MedicalCertificateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, MedicalCertificateService $medCert)
    {
         $medicalCert = $medCert->get_medical_certificate($request);

        //   return $medicalCert;

        return MedicalCertificateResource::collection($medicalCert);


    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $consult = Consult::findOrFail($request->consult_id);

        if (!$consult) {
            return response()->json(['error' => 'Consultation not found'], 404);
        }

        $consult->increment('print_count');

        return response()->json(['message' => 'Print count incremented successfully']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $consult = Consult::findOrFail($id);
        $consult->print_count += 1;
        $consult->save();

        return response()->json(['message' => 'Print count incremented successfully']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
