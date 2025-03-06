<?php

namespace App\Http\Controllers\API\V1\Eclaims;

use App\Classes\PhilHealthEClaimsEncryptor;
use App\Http\Controllers\Controller;
use App\Models\V1\PhilHealth\PhilhealthCredential;
use App\Services\PhilHealth\SoapService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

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

    public function handleReponse($result, $service)
    {
        $cipherKey = "PHilheaLthDuMmyZ04073";
        if($result->status() == 200) {
            return json_decode($service->decryptResponse($result, $cipherKey));
        } else {
            return $result;
        }
    }

    public function GetToken(SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereIn('program_code', ['ab', 'mc', 'cc', 'fp', 'tb', 'hf', 'cv', 'ml'])->first();
            $args = [
                'accreditationNo' => 'M01027454',
                'softwareCertificateId' => 'ECLAIMS-3.0-Z04073-DUMMY'
            ];
            $response = Http::withHeaders([
                'accreditationNo' => 'M01027454',
                'softwareCertificateId' => 'ECLAIMS-3.0-Z04073-DUMMY'
            ])->get(config('app.eclaims_url').'/getToken');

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

    public function GetMemberPIN(Request $request, SoapService $service)
    {
        $params = [
            'lastname' => $request->lastname,
            'firstname' => $request->firstname,
            'middlename' => $request->middlename,
            'suffix' => $request->suffix,
            'birthdate' => $request->birthdate,
        ];

        $result = $this->postServiceMethod('getMemberPIN', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function SearchCaseRate(Request $request, SoapService $service)
    {
        $params = [
            'icdcode' => $request->icdcode ?? '',
            'rvscode' => $request->rvscode ?? '',
            'description' => $request->description ?? '',
            'targetdate' => $request->targetdate ?? ''
        ];

        $result = $this->postServiceMethod('searchCaseRates', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function ValidateEsoa(Request $request, SoapService $service)
    {
        $params = [
            'docMimeType' => "text/xml",
            'hash' => $request->rvscode,
            'key1' => "",
            'key2' => "",
            'iv' => "",
            'doc' => $request->doc
        ];

        // dd($params);
        $result = $this->postServiceMethod('validateeSOA', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function ValidateCF5(Request $request, SoapService $service)
    {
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
        $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

        try {
            $params = [
                'docMimeType' => "text/xml",
                'hash' => $request->rvscode,
                'key1' => "",
                'key2' => "",
                'iv' => "",
                'doc' => $request->doc
            ];

            $result = $this->postServiceMethod('uploadeClaims', $params, $service);
            return $this->handleReponse($result, $service);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage(), 'success' => false], 400);
        }
    }

    public function SearchHospital(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('SearchHospital', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function SearchEmployer(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('SearchEmployer', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                '',
                '%'.$request->employer_name.'%'
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function GetDoctorPAN(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('GetDoctorPAN', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->tin_number,
                $request->last_name,
                $request->first_name,
                $request->middle_name,
                $request->suffix_name,
                $request->birthdate,
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function GetClaimStatus(Request $request, SoapService $service)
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
    }

    private function showErrorMessage($e)
    {
        $status_code = $e->getMessage() == 'Having problem connecting to philhealth server, please try again later' ? 503 : 400;
        // $message = $status_code == 400 ? 'Having problem connecting to philhealth server, please try again later' : $e->getMessage();
        $message = [$e->getMessage()];
        return response()->json(['message' => $message, 'status' => 'Bad Request'], $status_code);
    }

    public function GetVoucherDetails(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('GetVoucherDetails', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->voucher_no,
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    public function isClaimEligible(Request $request, SoapService $service)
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
    }

    public function isDoctorAccredited(Request $request, SoapService $service)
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
    }

    public function addRequiredDocument(Request $request, SoapService $service)
    {
        $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

        $encrypted = $service->_client('addRequiredDocument', [
            $data->username.':'.$data->software_certification_id,
            $data->password,
            $data->pmcc_number,
            $request->pClaimSeriesLhio,
            $request->encryptedXml
        ]);

        $decryptor = new PhilHealthEClaimsEncryptor();

        try {
            return $encrypted;
        } catch (Exception $e) {
            $desc = $e->getMessage();

            return $desc;
        }
    }

    public function getUploadedClaimsMap(Request $request, SoapService $service)
    {
        try {
            $data = PhilhealthCredential::whereProgramCode($request->program_code)->first();

            $encrypted = $service->_client('GetUploadedClaimsMap', [
                $data->username.':'.$data->software_certification_id,
                $data->password,
                $data->pmcc_number,
                $request->pReceiptTicketNumber
            ]);

            $decryptor = new PhilHealthEClaimsEncryptor();

            return XML2JSON($decryptor->decryptPayloadDataToXml($encrypted, $data->cipher_key));

        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
}
