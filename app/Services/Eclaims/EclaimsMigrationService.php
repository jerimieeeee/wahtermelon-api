<?php

namespace App\Services\Eclaims;

use App\Models\V1\Eclaims\EclaimsUpload;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use App\Models\V1\Patient\PatientPhilhealth;
use App\Models\V1\Patient\Patient;
use Carbon\Carbon;
use App\Classes\PhilHealthEClaimsEncryptor;
use App\Services\PhilHealth\SoapService;

class EclaimsMigrationService
{
    public function migrateXml($collection, $file, $cipher_key) {
        // return $collection;
        foreach($collection as $key => $value) {
            $fileName = 'Eclaims/'.auth()->user()->facility_code.'/'.$value->eTRANSMITTAL->CLAIM->pClaimSeriesLhio.'/imported.xml.enc';
            Storage::disk('spaces')->put($fileName, file_get_contents($file[0]->getRealPath()), ['visibility' => 'public', 'ContentType' => 'application/octet-stream']);
            $url = Storage::disk('spaces')->url($fileName);

            $record = $this->saveRecord($value, $cipher_key, $url);
            $files = $this->decryptDocs($value, $cipher_key);
            return ['status' => $record, 'files' => $files];
        }
    }


    public function saveRecord($value, $cipher_key, $url)
    {
        // return $value;
        $CF1 = $value->eTRANSMITTAL->CLAIM->CF1;
        $patient_id = '';

        if($CF1->pPatientIs == 'M') {
            $patientPhilhealth = PatientPhilhealth::select('patient_id')
                                ->where('philhealth_id', $CF1->pPatientPIN)
                                ->first();

            if(! $patientPhilhealth) {
                $patient = $this->savePatient($CF1);
                $patient_id = $patient->id;

                $philhealth = $this->savePhilhealth($value->eTRANSMITTAL->CLAIM, $patient_id);
            } else {
                $patient_id = $patientPhilhealth->patient_id;
                $philhealth = $patientPhilhealth;
            }
        } else {
            $patient = $this->savePatient($CF1);
            $patient_id = $patient->id;

            $philhealth = $this->savePhilhealth($value->eTRANSMITTAL->CLAIM, $patient_id);
        }

        // return $caserate = $this->saveCaseRate($value, $patient_id);
        return $eclaims = $this->saveEclaims($value, $patient_id, $url);
    }

    private function savePatient($value)
    {
        // return $value;
        $birthDate = Carbon::createFromFormat('m-d-Y', $value->pPatientBirthDate)->format('Y-m-d');

        $saveValues = [
            'last_name' => $value->pPatientLastName,
            'first_name' => $value->pPatientFirstName,
            'middle_name' => $value->pPatientMiddleName,
            'suffix_name' => ! $value->pPatientSuffix ? 'NA' : $value->pPatientSuffix,
            'birthdate' => $birthDate,
            'gender' => $value->pPatientSex,
            'pwd_type_code' => 'NA',
            'indegenous_flag' => 0,
            'blood_type_code' => 'NA',
            'consent_flag' => 1
        ];

        return $patient = Patient::create($saveValues);
    }

    private function savePhilhealth($value, $patient_id)
    {
        // return $value;
        $enlistment_date = Carbon::createFromFormat('m-d-Y', $value->CF2->pAdmissionDate)->format('Y-m-d');
        $effectivity_year = Carbon::createFromFormat('m-d-Y', $value->CF2->pAdmissionDate)->format('Y');
        $member_birthdate = Carbon::createFromFormat('m-d-Y', $value->CF1->pMemberBirthDate)->format('Y-m-d');

        $saveValues = [
            'patient_id' => $patient_id,
            'enlistment_date' => $enlistment_date,
            'effectivity_year' => $effectivity_year,
            'enlistment_status_id' => '1',
            'package_type_id' => 'K',
            'philhealth_id' => $value->CF1->pPatientIs == 'M' ? $value->CF1->pMemberPIN : $value->CF1->pPatientPIN,
            'membership_type_id' => $value->CF1->pPatientIs == 'M' ? 'MM' : 'DD',
            'membership_category_id' => $this->getMemberCat($value->CF1->pMemberShipType),
            'member_pin' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->pPatientPIN,
            'member_last_name' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->pMemberLastName,
            'member_first_name' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->pMemberFirstName,
            'member_middle_name' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->pMemberMiddleName,
            'member_suffix_name' => $value->CF1->pPatientIs == 'M' ? NULL : (! $value->CF1->pMemberSuffix ? 'NA' : $value->CF1->pMemberSuffix),
            'member_birthdate' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->member_birthdate,
            'member_gender' => $value->CF1->pPatientIs == 'M' ? NULL : $value->CF1->pMemberSex
        ];

        $philhealth = PatientPhilhealth::create($saveValues);
    }

    private function saveCaseRate($value, $patient_id)
    {

        $saveValues = [
            'pClaimSeriesLhio' => $value->eTRANSMITTAL->CLAIM->pClaimSeriesLhio,
            'imported_url' => $url,
        ];
        // Save Imported XMLs encrypted file for reference if needed
        $saveUpload = EclaimsUpload::create($saveValues);

        return ['success'];
    }

    private function saveEclaims($value, $patient_id, $url)
    {
        $saveValue = [
            'pClaimSeriesLhio' => $value->eTRANSMITTAL->CLAIM->pClaimSeriesLhio,
            'imported_url' => $url,
            'patient_id' => $patient_id,
        ];
        $saveUpload = EclaimsUpload::updateOrCreate(['pClaimSeriesLhio' => $value->eTRANSMITTAL->CLAIM->pClaimSeriesLhio], $saveValue);

        return ['success'];
    }

    private function decryptDocs($value, $cipher_key)
    {
        $documentsRaw = $value->eTRANSMITTAL->CLAIM->OFFLINEDOCUMENTS->OFFLINEDOCUMENT;
        $documents = is_array($documentsRaw) ? $documentsRaw : [$documentsRaw];

        $files = [];
        foreach ($documents as $document) {
            // return $document;
            $fileContent = base64_decode((string) $document);

            // // Detect MIME type from the decoded file content
            $finfo = finfo_open(FILEINFO_MIME_TYPE); // Returns MIME type
            $detectedMimeType = finfo_buffer($finfo, $fileContent);
            finfo_close($finfo);

            // // Generate a file name using a unique identifier
            // $fileName = uniqid() . '.' . $this->getExtensionFromMime($detectedMimeType);

            // $filePath = 'Eclaims/' . auth()->user()->facility_code . '/docs/' . $fileName;
            // Storage::disk('spaces')->put($filePath, $fileContent, ['visibility' => 'private']);

            // Return only the necessary data
            $files[] = [
                'mime_type' => $detectedMimeType,
                'base64_encoded' => $document,
            ];
        }

        return $files;
    }

    private function getExtensionFromMime($mimeType)
    {
        $map = [
            'application/pdf' => 'pdf',
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            // Add more as needed
        ];

        return $map[$mimeType] ?? 'bin';
    }

    private function getMemberCat($value)
    {
        switch ($value) {
            case 'S':
                return '1';
                break;
            case 'G':
                return '4';
                break;
            case 'I':
                return '21';
                break;
            case 'NS':
                return '12';
                break;
            case 'NO':
                return '10';
                break;
            case 'P':
                return '22';
                break;
            default:
                return '21';
        }
    }
}
