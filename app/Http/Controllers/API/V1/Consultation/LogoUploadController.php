<?php

namespace App\Http\Controllers\API\V1\Consultation;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LogoUploadController extends Controller
{
/*     public function uploadLogo(Request $request)
{

      $request->validate([
        'logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
        'facility_code' => 'required|string'
    ]);

    $facilityCode = $request->facility_code;

    $path = $request->file('logo')->store("logos/{$facilityCode}", 'public');
    $url = Storage::url($path); 

    // Save path to a file
    Storage::disk('local')->put('facility_logo.json', json_encode(['path' => $url]));

    return response()->json(['path' => $url]);
}

public function getLogo()
{
    if (!Storage::disk('local')->exists('facility_logo.json')) {
        return response()->json(['path' => null], 404);
    }

    $data = json_decode(Storage::disk('local')->get('facility_logo.json'), true);
    return response()->json(['path' => $data['path'] ?? null]);
} */

 public function uploadLogo(Request $request)
    {

        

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
    }

}
