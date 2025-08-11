<?php

namespace App\Http\Controllers\API\V1\Eclaims;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\V1\Eclaims\EclaimsUploadRequest;
use App\Http\Resources\API\V1\Eclaims\EclaimsUploadResource;
use App\Models\V1\Eclaims\EclaimsUpload;
use App\Models\V1\Eclaims\EclaimsUploadDocument;
use App\Models\V1\PhilHealth\PhilhealthCredential;
use App\Services\PhilHealth\SoapService;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Facades\Storage;
use Spatie\ArrayToXml\ArrayToXml;
use Spatie\QueryBuilder\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use App\Classes\PhilHealthEClaimsEncryptor;
use App\Services\Eclaims\EclaimsMigrationService;

class EclaimsUploadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): ResourceCollection
    {
        $perPage = $request->per_page ?? self::ITEMS_PER_PAGE;

        $columns = ['last_name', 'first_name', 'middle_name'];
        $query = QueryBuilder::for(EclaimsUpload::class)
            ->when(isset($request->patient_id), function ($q) use ($request) {
                $q->where('patient_id', $request->patient_id);
            })
            ->when(isset($request->program_desc), function ($q) use ($request) {
                $q->where('program_desc', $request->program_desc);
            })
            ->when(isset($request->pStatus), function ($q) use ($request) {
                if($request->pStatus == 'TRANSMITTED') {
                    $q->whereNotNull('pTransmissionControlNumber');
                } else {
                    $q->where('pStatus', $request->pStatus);
                }
            })
            ->when(isset($request->filter['search']), function ($q) use ($request, $columns) {
                $q->whereHas('patient', function ($q) use ($request, $columns) {
                    $q->orSearch($columns, 'LIKE', $request->filter['search']);
                });
            })
            ->when(isset($request->code), function ($q) use ($request) {
                $q->whereHas('caserate', function ($q) use ($request) {
                    $q->where('code', $request->code);
                });
            })
            ->when(isset($request->start_date) && ! isset($request->end_date), function ($q) use ($request) {
                $q->where('pTransmissionDate', '>=', $request->start_date);
            })
            ->when(! isset($request->start_date) && isset($request->end_date), function ($q) use ($request) {
                $q->where('pTransmissionDate', '<=', $request->end_date);
            })
            ->when(isset($request->start_date) && isset($request->end_date), function ($q) use ($request) {
                $q->whereBetween('pTransmissionDate', [$request->start_date, $request->end_date]);
            })
            ->with(['patient', 'patient.philhealthLatest', 'caserate', 'caserate.attendant',
                'caserate.patientAb', 'caserate.patientAb.abPostExposure',
                'caserate.patientCc',
                'caserate.patientMc', 'caserate.patientMc.prenatal', 'caserate.patientMc.postRegister',
                'caserate.patientTb', 'caserate.patientTb.tbCaseHolding'])
            ->defaultSort('-created_at')
            ->allowedSorts('created_at');

        if ($perPage === 'all') {
            return EclaimsUploadResource::collection($query->get());
        }

        return EclaimsUploadResource::collection($query->paginate($perPage)->withQueryString());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = EclaimsUpload::updateOrCreate(
            [
                'pHospitalTransmittalNo' => $request->pHospitalTransmittalNo,
            ],
            $request->only([
                'pTransmissionControlNumber',
                'pReceiptTicketNumber',
                'pClaimSeriesLhio',
                'pStatus',
                'denied_reason',
                'return_reason',
                'pVoucherNo',
                'voucher_details',
                'pCheckNo',
                'pTransmissionDate',
                'pTransmissionTime',
                'pCheckDate',
                'isSuccess',
            ])
        );

        return response()->json(['data' => $data, 'status' => 'Success'], 201);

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
    public function update(Request $request, EclaimsUpload $eclaimsUpload)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function createRequiredXml(EclaimsUploadRequest $request)
    {
        $message = '';

        $documents = EclaimsUploadDocument::where('pHospitalTransmittalNo', $request->pHospitalTransmittalNo)
                    ->where('required', 'Y')
                    ->get();

        if ($documents) {
            $service = new SoapService();
            $creds = PhilhealthCredential::where('facility_code', auth()->user()->facility_code)
                ->where('program_code', ($request->program_desc == 'cc' || $request->program_desc == 'fp' ? 'mc' : $request->program_desc))
                ->first();

            $eClaimsXMLDocs = '<DOCUMENTS>';
            foreach ($documents as $key => $value) {
                $eClaimsXMLDocs .= "<DOCUMENT pDocumentType='".$value['doc_type_code']."' pDocumentURL='".$value['doc_url']."'/>";
            }
            $eClaimsXMLDocs .= '</DOCUMENTS>';

            $xml = new DOMDocument($eClaimsXMLDocs);
            $xml->loadXML($eClaimsXMLDocs);
            // $fragment = $xml->createDocumentFragment();
            // $fragment->appendXML($eClaimsXMLDocs);

            // $xml->getElementsByTagName('DOCUMENTS')->item(0)->appendChild($fragment);
            $ck = $creds->cipher_key;
            $result = '';
            foreach ($xml->childNodes as $node) {
                $result .= $xml->saveXML($node)."\n";
            }

            //gettype($xml);

            $encryptedXml = $service->encryptData($eClaimsXMLDocs, $ck);

            $path = 'Eclaims/'.auth()->user()->facility_code.'/'.$request->pHospitalTransmittalNo.'/'.$request->pHospitalTransmittalNo.'-required.xml';
            Storage::disk('spaces')->put($path.'.enc', $encryptedXml, ['visibility' => 'public', 'ContentType' => 'application/octet-stream']);

            $message = 'Created Successfully!';
        } else {
            $message = 'No Document Found!';
        }

        return response()->json([
            'message' => $message,
            'xml' => $encryptedXml
        ], 201);
    }

    public function importXML(Request $request, EclaimsMigrationService $migrationService) {
        // Import XML from other EMR
        // return 'test';
        throw_if(! request()->hasFile('xml'), 'No File to be uploaded');

        $file = $request->file('xml');
        // return [$file[0]];
        if(! is_array($file)) {
            $fileContent = file_get_contents($file);
            $jsonXml = XML2JSON($fileContent);

            return response()->json([
                'status' => 'File successfully uploaded',
            ], 201);
        };

        foreach ($file as $key => $value) {
            $fileContent = file_get_contents($value);
            $decryptor = new PhilHealthEClaimsEncryptor();
            $cipher_key = $request->cipher_key;
            try {
                $data = $decryptor->decryptPayloadDataToXml($fileContent, $cipher_key);

                // Check if result is valid XML and UTF-8
                if (!mb_check_encoding($data, 'UTF-8')) {
                    throw new \Exception("Decrypted content is not valid UTF-8.");
                }

                $arrValue[] = XML2JSON($data);
            } catch (\Throwable $e) {
                return response()->json([
                    'message' => 'Error processing file: ' . $value,
                    'error' => $e->getMessage()
                ], 422);
            }
        }

        // return $cipher_key;
        $returnValue = $migrationService->migrateXml($arrValue, $file, $cipher_key);

        /* return response()->json([
            'data' => $returnValue,
            'status' => 'File successfully uploaded',
        ], 500); */

        // return $migrationService->savePatient(collect($arrValue), $file);
        // $decoded_data = $this->migrateXml(collect($arrValue), $file);

        return response()->json([
            'data' => $returnValue,
            'status' => 'File successfully uploaded',
        ], 201);
    }


    private function savePatient() {

    }

    public function exportXML(Request $request) {
        // Create XML for exporting eclaims file to other EMR
        $message = '';

        $documents = EclaimsUploadDocument::where('pHospitalTransmittalNo', $request->pHospitalTransmittalNo)
                    ->where('required', 'N')
                    ->get();

        $creds = PhilhealthCredential::where('facility_code', auth()->user()->facility_code)
                ->where('program_code', ($request->program_desc == 'cc' || $request->program_desc == 'fp' ? 'mc' : $request->program_desc))
                ->first();

        // return [$documents];
        $encryptedXmlPath = 'Eclaims/'.auth()->user()->facility_code.'/'.$request->pHospitalTransmittalNo.'/'.$request->pHospitalTransmittalNo.'.xml.enc';
        $encryptedXmlFile = Storage::disk('spaces')->get($encryptedXmlPath);

        $service = new SoapService();

        $encryptedXmlFile = new \Illuminate\Http\Client\Response(
            new \GuzzleHttp\Psr7\Response(
                200, // status code
                ['Content-Type' => 'application/json'],
                $encryptedXmlFile // updated body
            )
        );
        $ck = $creds->cipher_key;
        $decryptedXml = $service->decryptResponse($encryptedXmlFile, $ck);
        $eclaimsOfflineDocs = "";

        foreach ($documents as $key => $value) {
            $relativeUrl = str_replace('https://wah.sgp1.digitaloceanspaces.com/', '', $value->doc_url);
            $cleanedUrl = Str::beforeLast($relativeUrl, '.enc');

            $file = Storage::disk('spaces')->get($cleanedUrl);
            // $encryptedFile = $service->encryptData($file, 'PHilheaLthDuMmyZ04073');
            $base64Encoded = base64_encode($file);
            // $encryptedJson = json_decode($encryptedFile);
            /* $eclaimsOfflineDocs .= "<OFFLINEDOCUMENT
                                    content='".$encryptedFile."'/>"; */
                                    $mimeType = $value->doc_type_code == 'ESA' ? 'text/xml' : 'application/pdf';
            $eclaimsOfflineDocs .= "<OFFLINEDOCUMENT pDocumentType='" . $value->doc_type_code . "' pMimeType='" . $mimeType . "' pEncryptionUsed='N'>" . $base64Encoded . "</OFFLINEDOCUMENT>";
        }

        $xml = new DOMDocument();
        $xml->preserveWhiteSpace = false;
        $xml->formatOutput = true;
        $xml->loadXML($decryptedXml); // $file is your original XML string

        $xpath = new DOMXPath($xml);

        $claimNodes = $xpath->query('//eCLAIMS/eTRANSMITTAL/CLAIM');

        foreach ($claimNodes as $claim) {
            // Remove existing DOCUMENTS node under CLAIM
            $claim->setAttribute('pClaimSeriesLhio', $request->pClaimSeriesLhio);

            $documentsNode = $xpath->query('DOCUMENTS', $claim)->item(0);
            if ($documentsNode) {
                $claim->removeChild($documentsNode);
            }

            // Create new OFFLINEDOCUMENTS element
            $offlineDocumentsNode = $xml->createElement('OFFLINEDOCUMENTS');

            // Append your prepared XML fragment (e.g., from $eclaimsOfflineDocs)
            $fragment = $xml->createDocumentFragment();
            $fragment->appendXML($eclaimsOfflineDocs);
            $offlineDocumentsNode->appendChild($fragment);

            // Append OFFLINEDOCUMENTS to CLAIM
            $claim->appendChild($offlineDocumentsNode);
        }

        // return [$encryptedJson->doc];
        $newXml = $xml->saveXML($xml->documentElement);

        $newEncryptedXml = $service->encryptData($newXml, 'PHilheaLthDuMmyZ04073');
        return response($newEncryptedXml, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function createEncXml(EclaimsUploadRequest $request)
    {
        $message = '';

        $documents = EclaimsUploadDocument::where('pHospitalTransmittalNo', $request->pHospitalTransmittalNo)
                    ->where('required', 'N')
                    ->get();

        if ($documents) {
            $service = new SoapService();
            $creds = PhilhealthCredential::where('facility_code', auth()->user()->facility_code)
                ->where('program_code', ($request->program_desc == 'cc' || $request->program_desc == 'fp' ? 'mc' : $request->program_desc))
                ->first();

            $eClaimsXMLDocs = '';
            foreach ($documents as $key => $value) {
                $eClaimsXMLDocs .= "
                <DOCUMENT
                    pDocumentType='".$value['doc_type_code']."'
                    pDocumentURL='".$value['doc_url']."'/>";
            }

            $path = 'Eclaims/'.auth()->user()->facility_code.'/'.$request->pHospitalTransmittalNo.'/'.$request->pHospitalTransmittalNo.'.xml';
            $file = Storage::disk('spaces')->get($path);

            $xml = new DOMDocument($file);
            $xml->loadXML($file);
            $fragment = $xml->createDocumentFragment();
            $fragment->appendXML($eClaimsXMLDocs);

            $xml->getElementsByTagName('DOCUMENTS')->item(0)->appendChild($fragment);
            $result = '';
            foreach ($xml->childNodes as $node) {
                $result .= $xml->saveXML($node)."\n";
            }
            // return gettype($result);
            $cipherKey = $creds->cipher_key;
            $encryptedXml = $service->encryptData($result, $cipherKey);
            Storage::disk('spaces')->put($path.'.enc', $encryptedXml, ['visibility' => 'public', 'ContentType' => 'application/octet-stream']);

            $message = 'Created Successfully!';
        } else {
            $message = 'No Document Found!';
        }

        return response()->json([
            'message' => $message,
            'xml' => $encryptedXml,
        ], 201);
    }
}
