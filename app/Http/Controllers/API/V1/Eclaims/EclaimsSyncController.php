<?php

namespace App\Http\Controllers\API\V1\Eclaims;

use App\Classes\PhilHealthEClaimsEncryptor;
use App\Http\Controllers\Controller;
use App\Models\V1\PhilHealth\PhilhealthCredential;
use App\Models\V1\Eclaims\EclaimsEsoa;
use App\Services\PhilHealth\SoapService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Spatie\ArrayToXml\ArrayToXml;
use App\Services\Eclaims\EclaimseSoaXmlService;

/**
 * @authenticated
 *
 * @group eClaims Information
 *
 * APIs for managing eClaims Information
 *
 * @subgroup eClaims
 *
 * @subgroupDescription eClaims.
 */
class EclaimsSyncController extends Controller
{
    public function checkWS(SoapService $service)
    {
        try {
            return $service->_client()->checkWS();

        } catch (Exception $e) {
            return $e->getMessage();

        }
    }

    public function getPhilhealthAccreditation($request) {
        if($request->program_code) {
            $data = PhilhealthCredential::where('program_code', $request->program_code)->first();
        } else {
            $data = PhilhealthCredential::whereIn('program_code', ['ab', 'mc', 'cc', 'fp', 'tb', 'hf', 'cv', 'ml'])->first();
        }
    }

    public function handleReponse($result, $service, $hash = null)
    {
        $cipherKey = "PHilheaLthDuMmyZ04073";
        // return gettype($result);
        // return $result;
        if($result->status() == 200) {
            if($hash != null) {
                $result = json_decode($result);
                $result->result->hash = $hash;
                $result->result->key1 = "";
                $result->result->key2 = "";
                $result = json_encode($result, true);

                $result = new \Illuminate\Http\Client\Response(
                    new \GuzzleHttp\Psr7\Response(
                        200, // status code
                        ['Content-Type' => 'application/json'],
                        $result // updated body
                    )
                );
            }
            $decryptedResponse = $service->decryptResponse($result, $cipherKey);

            // return(is_string($decryptedResponse));
            if (isJson($decryptedResponse)) {
                return json_decode($decryptedResponse);
            } else if (is_string($decryptedResponse) && str_starts_with(trim($decryptedResponse), '<')) {
                $xml = simplexml_load_string($decryptedResponse);
                $json = json_encode($xml);
                return $json;
            } else {
                return $decryptedResponse; // Return the raw response if it's not JSON
            }
        } else {
            return $result;
        }
    }

    public function GetToken(SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereIn('program_code', ['ab', 'mc', 'cc', 'fp', 'tb', 'hf', 'cv', 'ml'])->first();

            $response = Http::withHeaders([
                'accreditationNo' => $data->accreditation_number,
                'softwareCertificateId' => $data->software_certification_id
            ])->get(config('app.eclaims_url').'/getToken');

            /* $response = Http::withHeaders([
                'accreditationNo' => 'M01027454',
                'softwareCertificateId' => 'ECLAIMS-3.0-Z04073-DUMMY'
            ])->get(config('app.eclaims_url').'/getToken'); */

            if ($response->successful()) {
                $token = $response->json();
                try {
                    return response()->json([
                        'token' => $token['result'],
                        'status' => 200
                    ], 200);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Failed to parse response'], 500);
                }
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Exception occurred: ' . $e->getMessage(),
                'status' => 500
            ], 500);
        }
    }

    public function postServiceMethod($methodName, $params, SoapService $service) {
        $tokenResponse = $this->GetToken($service);

        if($tokenResponse->status() == 200) {
            $decodedResponse = $tokenResponse->getData(true);
            try {
                $response = Http::withHeaders([
                    'token' => $decodedResponse['token'],
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->post(config('app.eclaims_url').'/'.$methodName, $params);

                // dd($response->json());
                if ($response->successful()) {
                    try {
                        return $response;
                    } catch (\Exception $e) {
                        return response()->json(['error' => 'Failed to parse response'], 500);
                    }
                } else {
                    return response()->json(['error' => $response->body()], 500);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Exception occurred: ' . $e->getMessage(),
                    'status' => 500
                ], 500);
            }

        } else {
            return $tokenResponse;
        }
    }


    public function getServiceMethod($methodName, $params, SoapService $service) {
        $tokenResponse = $this->GetToken($service);

        if($tokenResponse->status() == 200) {
            $decodedResponse = $tokenResponse->getData(true);
            try {
                // return $params;
                $response = Http::withHeaders([
                    'token' => $decodedResponse['token'],
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])->get(config('app.eclaims_url').'/'.$methodName, $params);

                // return ($response);
                if ($response->successful()) {
                    try {
                        return $response;
                    } catch (\Exception $e) {
                        return response()->json(['error' => 'Failed to parse response'], 500);
                    }
                } else {
                    return response()->json(['error' => $response->body()], 500);
                }
            } catch (\Exception $e) {
                return response()->json([
                    'error' => 'Exception occurred: ' . $e->getMessage(),
                    'status' => 500
                ], 500);
            }

        } else {
            return $tokenResponse;
        }
    }

    public function ValidateEsoa(Request $request, SoapService $service, EclaimseSoaXmlService $eclaimseSoaXmlService)
    {
        // This method validates an encrypted eSOA XML file against the Document Type Definition (DTD),
        // ensuring compliance with the required data format and valid values set by PhilHealth.
        // Important Note:
        // After successful validation, the eSOA XML must be encrypted using the PhilHealth Public Key
        // and submitted as an attachment to electronic claims through the EclaimsUpload method, with
        // the Document Type set to ESA.

        $esoaXML = $eclaimseSoaXmlService->createXml($request->all());
        $root = [
            'rootElementName' => 'eSOA',
            '_attributes' => [
                'pHciPan' => Str::substr($request['transmittal_number'], 0, 9),
                'pHciTransmittalId' => $request['transmittal_number']
            ],
        ];

        $xml = simplexml_load_string($esoaXML, "SimpleXMLElement", LIBXML_NOCDATA);
        $json = json_encode($xml, true);
        $array = json_decode($json, true);

        $xml = new ArrayToXml($array, $root, true, 'UTF-8');
        //raw xml
        $xml_final = $xml->dropXmlDeclaration()->toXml();

        //return encrypted xml
        $payloadData = json_decode($service->encryptData($xml_final, 'PHilheaLthDuMmyZ04073'));

        $result = $this->postServiceMethod('validateeSOA', $payloadData, $service);
        $response = $this->handleReponse($result, $service);
        $json_encoded = json_encode($response);
        if( $json_encoded ) {
            $saveSoa = $this->iterateEsoa($request);
            if($saveSoa) {
                return response($xml->dropXmlDeclaration()->toXml(), 200)
                        ->header('Content-Type', 'application/xml');
            } else {
                return response()->json(['error' => 'Failed to save eSOA'], 500);
            }
        } else {
            return $response;
        }
    }

    private function iterateEsoa($request)
    {
        try {
            foreach ($request['esoa_summary'] as $key => $item) {
                foreach ($item as $k => $v) {
                    if($k != 'Balance' && $k != 'PhilHealth') {
                        $this->saveEsoa($v, $k, $request);
                    }
                }
            }

            $this->saveEsoa($request['esoa_prof']['ProfessionalFees'][0]['ProfessionalFee']['SummaryOfFee'], 'ProfessionalFee', $request);
            return response()->json(['data' => $data, 'status' => 'Successfully saved'], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    private function saveEsoa($value, $category, $request)
    {
        $data = EclaimsEsoa::updateOrCreate(
            [
                'eclaims_upload_id' => $request['eclaims_upload_id'],
                'category' => $category,
            ],
            $value
        );
        return response()->json(['data' => $data, 'status' => 'Successfully saved'], 201);
    }

    public function ValidateCF5(Request $request, SoapService $service)
    {
        // This method validates an encrypted CF5 XML file against the Document Type Definition (DTD),
        // ensuring compliance with the required data format and values set by PhilHealth.
        // Important Note:
        // After successful validation, CF5 XML should be encrypted using PhilHealth Public Key and
        // submitted as attachment to electronic claims using the EclaimsUpload Method, with the
        // Document Type set to CF5.

        $params = [
            "cf5" => [
                'docMimeType' => "text/xml",
                'hash' => $request->rvscode,
                'key1' => "",
                'key2' => "",
                'iv' => "",
                'doc' => $request->doc
            ],
            "eclaims" => [
                'docMimeType' => "text/xml",
                'hash' => $request->rvscode,
                'key1' => "",
                'key2' => "",
                'iv' => "",
                'doc' => $request->doc
            ]
        ];

        $result = $this->postServiceMethod('validateCF5', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function eClaimsUpload(Request $request, SoapService $service)
    {
        // This method allows health facilities to transmit electronic claims (eClaims) files to PhilHealth.
        // It ensures Document Type Definition (DTD) compliance and validates XML element attributes
        // based on the eClaims XML Elements Attribute Definition table.
        // The transmission date serves as the official date received for the uploaded claims, which will
        // be used to measure the Turnaround Time (TAT).
        $payloadData = json_decode($request->encryptedXml);
        // return $payloadData->hash;
        $result = $this->postServiceMethod('uploadeClaims', $payloadData, $service);
        return $this->handleReponse($result, $service, $payloadData->hash);
    }

    public function SearchCaseRate(Request $request, SoapService $service)
    {
        // This method allows the caller to retrieve case rate amounts for target benefit packages, including
        // different applicable periods.
        $params = [
            'icdcode' => $request->icd ?? '',
            'rvscode' => $request->rvs ?? '',
            'description' => $request->description ?? '',
            'targetdate' => $request->targetdate ?? ''
        ];

        $result = $this->postServiceMethod('searchCaseRates', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function addRequiredDocument(Request $request, SoapService $service)
    {
        // This method allows the addition of required documents in compliance with RTH claims.
        $payloadData = json_decode($request->encryptedXml);
        $params = [
            "pSeriesLhioNo" => $request->pClaimSeriesLhio,
            "pXML" => $payloadData
        ];

        // return $payloadData->hash;
        $result = $this->postServiceMethod('addRequiredDocument', $params, $service);
        return $this->handleReponse($result, $service);

        /* $result = $this->postServiceMethod('addRequiredDocument', $params, $service);
        return $this->handleReponse($result, $service); */
    }

    public function eclaimsFileCheck(Request $request, SoapService $service)
    {
        //This method allows the caller to validate the eClaims XML File.
        $params = [
            'docMimeType' => "text/xml",
            'hash' => $request->rvscode,
            'key1' => "",
            'key2' => "",
            'iv' => "",
            'doc' => $request->doc
        ];

        $result = $this->postServiceMethod('eClaimsFileCheck', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function GetClaimStatus(Request $request, SoapService $service)
    {
        // This method allows the retrieval of the processing status of one or more claims using claim series
        // numbers.
        $params = [
            'serieslhionos' => $request->series_lhio,
        ];

        $result = $this->getServiceMethod('getClaimStatus', $params, $service);
        return $this->handleReponse($result, $service, '1');
    }

    public function GetDoctorPAN(Request $request, SoapService $service)
    {
        // This method retrieves the PhilHealth Accreditation Number (PAN) of a health care professional
        // (HCP) using the professional's complete name and date of birth.
        $params = [
            'lastname' => strtoupper($request->lastname),
            'firstname' => strtoupper($request->firstname),
            'middlename' => strtoupper($request->middlename),
            'suffix' => strtoupper($request->suffix),
            'birthdate' => $request->birthdate
        ];

        $jsonParams =  json_encode($params);
        $payloadData = json_decode($service->encryptData($jsonParams, 'PHilheaLthDuMmyZ04073'));

        $result = $this->postServiceMethod('getDoctorPAN', $payloadData, $service);
        return $this->handleReponse($result, $service);
    }

    public function GetMemberPIN(Request $request, SoapService $service)
    {
        // This method will generate a token as authorization key to access API methods using the encrypted
        // Accreditation Number and Sofware Certification ID of the health facility.
        $params = [
            'lastname' => strtoupper($request->last_name),
            'firstname' => strtoupper($request->first_name),
            'middlename' => strtoupper($request->middle_name),
            'suffix' => strtoupper($request->suffix_name),
            'birthdate' => $request->birthdate,
        ];

        $jsonParams =  json_encode($params);
        $payloadData = json_decode($service->encryptData($jsonParams, 'PHilheaLthDuMmyZ04073'));

        $result = $this->postServiceMethod('getMemberPIN', $payloadData, $service);
        return $this->handleReponse($result, $service);
    }

    public function getUploadedClaimsMap(Request $request, SoapService $service)
    {
        // This method facilitates claim reconciliation and verification by mapping the health facility's
        // system-generated ID to the PhilHealth Claim Series Number. The Claim Series Number serves as
        // a common reference between the health facility and PhilHealth for a given claim.
        // The method processes claims included in the e-claim XML file submitted through the
        // eClaimsUpload method. The receiptTicketNo parameter must match the
        // pReceiptTicketNumber attribute returned by the eClaimsUpload method for the
        // corresponding set of claims.
        $params = [
            'receiptTicketNumber' => $request->receiptTicketNumber
        ];

        // $jsonParams =  json_encode($params);
        // $payloadData = json_decode($service->encryptData($jsonParams, 'PHilheaLthDuMmyZ04073'));

        $result = $this->getServiceMethod('getUploadedClaimsMap', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function GetVoucherDetails(Request $request, SoapService $service)
    {
        // This method facilitates the reconciliation of paid claims by returning the voucher details and
        // other payment information associated with claims.
        // The voucherNo parameter should be set to the pVoucherNo attribute returned by the
        // getClaimStatus method if a voucher has already been prepared for the claim’s payment. Note that
        // a single voucher may contain multiple claims.
        $params = [
            'voucherno' => $request->voucherNo
        ];

        $result = $this->getServiceMethod('getVoucherDetails', $params, $service);
        // return $result;
        return $this->handleReponse($result, $service, '1');
    }

    public function SearchEmployer(Request $request, SoapService $service)
    {
        // This method allows searching for an employed member's employer using the PhilHealth
        // Employer Number (PEN) and/or employer name.
        $params = [
            'philhealthno' => strtoupper($request->philhealthno),
            'employername' => strtoupper($request->employername),
        ];

        // return $params;
        $result = $this->postServiceMethod('searchEmployer', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function getDBServerDateTime(Request $request, SoapService $service)
    {
        // This method retrieves the current database server date and time, allowing the caller to verify the
        // availability of one of PhilHealth's databases and determine if it is down or inaccessible.
        $params = [];

        $result = $this->postServiceMethod('getDBServerDateTime', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function getServerDateTime(Request $request, SoapService $service)
    {
        // This method retrieves the current server date and time, allowing the caller to monitor the system's
        // operational status and determine whether the API or server is active or experiencing downtime.
        $params = [];

        $result = $this->postServiceMethod('getServerDateTime', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function getServerVersion(Request $request, SoapService $service)
    {
        // This method retrieves the current server version
        $params = [];

        $result = $this->postServiceMethod('getServerVersion', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function isClaimEligible(Request $request, SoapService $service)
    {
        $programCode = $request->program_code == 'cc' || $request->program_code == 'fp' ? 'mc' : $request->program_code;
        $data = PhilhealthCredential::where('program_code', $programCode)->first();

        if($data == null) {
            return response()->json(['message' => 'PhilHealth Credential not found for the specified program code'], 404);
        }

        $params = [
            'hospitalCode' => $data->pmcc_number,
            'isForOPDHemodialysisClaim' => 'N',
            'memberPIN' => $request->member_pin,
            'memberBasicInformation' => [
                "lastname" => $request->member_last_name,
                "firstname" => $request->member_first_name,
                "middlename" => $request->member_middle_name,
                "maidenname" => $request->member_maidenname ?? '',
                "suffix" => $request->member_suffix_name ?? '',
                "sex" => $request->member_gender,
                "dateOfBirth" => $request->member_birthdate,
            ],
            'patientIs' => $request->patient_is,
            'admissionDate' => $request->admission_date,
            'patientPIN' => $request->patient_pin,
            'patientBasicInformation' => [
                "lastname" => $request->patient_last_name,
                "firstname" => $request->patient_first_name,
                "middlename" => $request->patient_middle_name,
                "maidenname" => $request->patient_maidenname ?? '',
                "suffix" => $request->patient_suffix_name ?? '',
                "sex" => $request->patient_gender,
                "dateOfBirth" => $request->patient_birthdate,
            ],
            'membershipType' => $request->membership_type,
            'pEN' => $request->pEN ?? '',
            'employerName' => $request->employerName ?? '',
            'isFinal' => 'Y',
        ];

        $jsonParams =  json_encode($params);
        $payloadData = json_decode($service->encryptData($jsonParams, 'PHilheaLthDuMmyZ04073'));

        $result = $this->postServiceMethod('isClaimEligible', $payloadData, $service);
        return $this->handleReponse($result, $service);
    }

    public function generatePbef(Request $request, SoapService $service)
    {
        // This method retrieves the current server version
        $params = [
            'accreno' => 'M01027454',
            'referenceno' => $request->referenceno,
        ];

        $result = $this->postServiceMethod('generatePBEFPDF', $params, $service);
        // return $decryptedResponse = $service->decryptResponse($result, 'PHilheaLthDuMmyZ04073');
        return ['result' => $this->handleReponse($result, $service)];
    }

    public function isDoctorAccredited(Request $request, SoapService $service)
    {
        // This method retrieves the current server version
        $params = [
            'accrecode' => $request->accrecode,
            'admissiondate' => $request->admissiondate,
            'dischargedate' => $request->admissiondate
        ];

        $result = $this->postServiceMethod('isDoctorAccredited', $params, $service);
        // return $decryptedResponse = $service->decryptResponse($result, 'PHilheaLthDuMmyZ04073');
        return ['result' => $this->handleReponse($result, $service)];
    }
    /* public function GetClaimStatus(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('GetClaimStatus', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->series_lhio,
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();
            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $this->showErrorMessage($e);
        }
    } */

    private function showErrorMessage($e)
    {
        $status_code = $e->getMessage() == 'Having problem connecting to philhealth server, please try again later' ? 503 : 400;
        // $message = $status_code == 400 ? 'Having problem connecting to philhealth server, please try again later' : $e->getMessage();
        $message = [$e->getMessage()];
        return response()->json(['message' => $message, 'status' => 'Bad Request'], $status_code);
    }

    /* public function isClaimEligible(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('isClaimEligible', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->member_pin,
                $request->member_last_name,
                $request->member_first_name,
                $request->member_middle_name,
                $request->member_suffix_name,
                $request->member_birthdate,
                '',
                '',
                $request->patient_is,
                $request->admission_date,
                $request->discharge_date,
                $request->patient_last_name,
                $request->patient_first_name,
                $request->patient_middle_name,
                $request->patient_suffix_name,
                $request->patient_birthdate,
                $request->patient_gender,
                '',
                '',
                '',
                '',
                '',
                '',
                '1',
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    } */

    /* public function isDoctorAccredited(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('isDoctorAccredited', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->accreditation_code,
                $request->admission_date,
                $request->discharge_date,
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    } */
}
