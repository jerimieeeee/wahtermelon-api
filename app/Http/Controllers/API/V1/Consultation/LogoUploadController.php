<?php

namespace App\Http\Controllers\API\V1\Consultation;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LogoUploadController extends Controller
{

 public function uploadLogo(Request $request)
    /* {   

        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
            'facility_code' => 'required|string'
        ]);

        $facilityCode = $request->facility_code;

        // Store logo file in "logos/{facility_code}/"
        $path = $request->file('logo')->store("logos/{$facilityCode}", 'public');
        $url = Storage::url($path);

        // Load current facility logos JSON or start with an empty array
        $filePath = 'facility_logos.json';
        $logos = [];

        if (Storage::disk('local')->exists($filePath)) {
            $logos = json_decode(Storage::disk('local')->get($filePath), true);
        }

        // Save/update the logo path for this facility
        $logos[$facilityCode] = $url;

        Storage::disk('local')->put($filePath, json_encode($logos));

        return response()->json(['path' => $url]);
    }

    public function getLogo(Request $request)
    {
        $request->validate([
            'facility_code' => 'required|string'
        ]);

        $facilityCode = $request->facility_code;

        $filePath = 'facility_logos.json';

        if (!Storage::disk('local')->exists($filePath)) {
            return response()->json(['path' => null], 404);
        }

        $logos = json_decode(Storage::disk('local')->get($filePath), true);
        $logoPath = $logos[$facilityCode] ?? null;

        return response()->json(['path' => $logoPath]);
    } */


         {
          $request->validate([
        'facility_code' => 'required|string',
        'primary_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        'secondary_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
    ]);

    $facilityCode = $request->facility_code;
    $uploadedLogos = [];

    // Handle primary logo
    if ($request->hasFile('primary_logo')) {
        $path = $request->file('primary_logo')->store("logos/{$facilityCode}", 'public');
        $uploadedLogos['primary_logo'] = Storage::url($path);
    }

    // Handle secondary logo
    if ($request->hasFile('secondary_logo')) {
        $path = $request->file('secondary_logo')->store("logos/{$facilityCode}", 'public');
        $uploadedLogos['secondary_logo'] = Storage::url($path);
    }

    // Load current facility logos JSON
    $filePath = 'facility_logos.json';
    $logos = [];

    if (Storage::disk('local')->exists($filePath)) {
        $logos = json_decode(Storage::disk('local')->get($filePath), true);
    }

    // Normalize existing value (string → array)
    if (!isset($logos[$facilityCode])) {
        $logos[$facilityCode] = [];
    } elseif (is_string($logos[$facilityCode])) {
        $logos[$facilityCode] = ['primary_logo' => $logos[$facilityCode]];
    }

    // Merge new uploads
    $logos[$facilityCode] = array_merge($logos[$facilityCode], $uploadedLogos);

    // Save JSON
    Storage::disk('local')->put($filePath, json_encode($logos));

    return response()->json(['logos' => $logos[$facilityCode]]);
    }

   public function getLogo(Request $request)
{
    $request->validate([
        'facility_code' => 'required|string'
    ]);

    $facilityCode = $request->facility_code;
    $filePath = 'facility_logos.json';

    if (!Storage::disk('local')->exists($filePath)) {
        return response()->json(['logos' => null], 404);
    }

    $logos = json_decode(Storage::disk('local')->get($filePath), true);
    $facilityLogos = $logos[$facilityCode] ?? null;

    // Normalize to array format
    if (is_string($facilityLogos)) {
        // Old format (fallback safety)
        $facilityLogos = ['primary_logo' => $facilityLogos];
    }

    // Ensure at least primary_logo exists
    if (is_array($facilityLogos)) {
        $facilityLogos = array_merge([
            'primary_logo' => null,
            'secondary_logo' => null,
        ], $facilityLogos);
    }

    return response()->json(['logos' => $facilityLogos]);
}




}
