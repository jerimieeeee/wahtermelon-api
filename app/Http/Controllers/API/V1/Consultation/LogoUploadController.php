<?php

namespace App\Http\Controllers\API\V1\Consultation;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LogoUploadController extends Controller
{
    public function uploadLogo(Request $request)
{

      $request->validate([
        'logo' => 'required|image|mimes:png,jpg,jpeg,svg|max:2048',
    ]);

    $path = $request->file('logo')->store('logos', 'public');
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
}

}
