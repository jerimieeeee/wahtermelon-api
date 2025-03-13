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

    public function ValidateEsoa(Request $request, SoapService $service)
    {
        // This method validates an encrypted eSOA XML file against the Document Type Definition (DTD),
        // ensuring compliance with the required data format and valid values set by PhilHealth.
        // Important Note:
        // After successful validation, the eSOA XML must be encrypted using the PhilHealth Public Key
        // and submitted as an attachment to electronic claims through the EclaimsUpload method, with
        // the Document Type set to ESA.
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

    public function SearchCaseRate(Request $request, SoapService $service)
    {
        // This method allows the caller to retrieve case rate amounts for target benefit packages, including
        // different applicable periods.
        $params = [
            'icdcode' => $request->icdcode ?? '',
            'rvscode' => $request->rvscode ?? '',
            'description' => $request->description ?? '',
            'targetdate' => $request->targetdate ?? ''
        ];

        $result = $this->postServiceMethod('searchCaseRates', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function addRequiredDocument(Request $request, SoapService $service)
    {
        // This method allows the addition of required documents in compliance with RTH claims.
        $params = [
            "pSeriesLhioNo" => $request->pSeriesLhioNo,
            "pXML" => [
                'docMimeType' => "text/xml",
                'hash' => $request->rvscode,
                'key1' => "",
                'key2' => "",
                'iv' => "",
                'doc' => $request->doc
            ]
        ];

        $result = $this->postServiceMethod('addRequiredDocument', $params, $service);
        return $this->handleReponse($result, $service);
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
            'serieslhionos' => $request->serieslhionos,
        ];

        $result = $this->postServiceMethod('getClaimStatus', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function GetDoctorPAN(Request $request, SoapService $service)
    {
        // This method retrieves the PhilHealth Accreditation Number (PAN) of a health care professional
        // (HCP) using the professional's complete name and date of birth.
        $params = [
            'lastname' => $request->lastname,
            'firstname' => $request->firstname,
            'middlename' => $request->middlename,
            'suffix' => $request->suffix,
            'birthdate' => $request->birthdate
        ];

        $result = $this->postServiceMethod('getDoctorPAN', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function GetMemberPIN(Request $request, SoapService $service)
    {
        // This method will generate a token as authorization key to access API methods using the encrypted
        // Accreditation Number and Sofware Certification ID of the health facility.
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

        $result = $this->postServiceMethod('getUploadedClaimsMap', $params, $service);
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
            'voucherNo' => $request->voucherNo
        ];

        $result = $this->postServiceMethod('getVoucherDetails', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function SearchEmployer(Request $request, SoapService $service)
    {
        // This method allows searching for an employed member's employer using the PhilHealth
        // Employer Number (PEN) and/or employer name.
        $params = [
            'philhealthno' => $request->philhealthno,
            'employername' => $request->employername,
        ];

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
        $params = [
            'hospitalCode' => $request->hospitalCode,
            'isForOPDHemodialysisClaim' => 'N',
            'memberPIN' => $request->memberPIN,
            'memberBasicInformation' => [
                "lastname" => $request->member_lastname,
                "firstname" => $request->member_firstname,
                "middlename" => $request->member_middlename,
                "maidenname" => $request->member_maidenname,
                "suffix" => $request->member_suffix,
                "sex" => $request->member_sex,
                "dateOfBirth" => $request->member_dateOfBirth,
            ],
            'patientIs' => $request->patientIs,
            'admissionDate' => $request->admissionDate,
            'patientPIN' => $request->patientPIN,
            'PatientBasicInformation' => [
                "lastname" => $request->patient_lastname,
                "firstname" => $request->patient_firstname,
                "middlename" => $request->patient_middlename,
                "maidenname" => $request->patient_maidenname,
                "suffix" => $request->patient_suffix,
                "sex" => $request->patient_sex,
                "dateOfBirth" => $request->patient_dateOfBirth,
            ],
            'membershipType' => $request->membershipType,
            'pEN' => $request->pEN,
            'employerName' => $request->employerName,
            'isFinal' => $request->isFinal,
            'hospitalCode' => $request->hospitalCode,
        ];

        $result = $this->postServiceMethod('isClaimEligible', $params, $service);
        return $this->handleReponse($result, $service);
    }

    public function generatePbef(Request $request, SoapService $service)
    {
        // This method retrieves the current server version
        $params = [
            'accreno' => $request->accreno,
            'referenceno' => $request->referenceno
        ];

        $result = $this->postServiceMethod('getServerVersion', $params, $service);
        return $this->handleReponse($result, $service);
    }

    A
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
