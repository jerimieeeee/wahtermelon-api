<?php

namespace App\Services\Eclaims;

use App\Http\Resources\API\V1\Eclaims\EclaimsXmlCf1Resource;
use App\Models\V1\Patient\Patient;
use App\Models\V1\PhilHealth\PhilhealthCredential;
use Carbon\Carbon;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Spatie\ArrayToXml\ArrayToXml;
use Illuminate\Support\Str;

class EclaimseSoaXmlService
{
    public function createXml($request)
    {
        $root = [
            'rootElementName' => 'eSOA',
            '_attributes' => [
                'pHciPan' => Str::substr($request['transmittal_number'], 0, 9),
                'pHciTransmittalId' => $request['transmittal_number']
            ],
        ];

        $summary_of_fees = $this->summary($request);
        $summary_prof_fees = $this->summaryOfProfFees($request);
        $itemized_items = $this->itemizedItem($request);

        $array = [];
        $array['SummaryOfFees'] = $summary_of_fees;
        $array['ProfessionalFees'] = $summary_prof_fees;
        $array['ItemizedBillingItems'] = $itemized_items;

        $result = new ArrayToXml($array, $root, true, 'UTF-8');
        return $xml = $result->dropXmlDeclaration()->toXml();

        return ['transmittalNumber' => $transmittalNumber, 'xml' => $xml, 'cipher_key' => $creds->cipher_key];
    }

    public function summary($request)
    {
        $summaryFees = $request['esoa_summary']['SummaryOfFees'];
        $room_and_board = $this->getSummaryValue($summaryFees, 'RoomAndBoard');
        $drugs_and_medicines = $this->getSummaryValue($summaryFees, 'DrugsAndMedicine');
        $medical_supplies = $this->getSummaryValue($summaryFees, 'MedicalSupplies');
        $operating_rooms = $this->getSummaryValue($summaryFees, 'OperatingRoomFees');
        $others = $this->getSummaryValue($summaryFees, 'Others');
        $laboratories = $this->getSummaryValue($summaryFees, 'LaboratoryAndDiagnostic');

        $philhealth = [
            '_attributes' => [
                'pTotalCaseRateAmount' => $summaryFees['PhilHealth']['pTotalCaseRateAmount']
            ]
        ];

        $balance = [
            '_attributes' => [
                'pAmount' => $summaryFees['Balance']['pAmount']
            ]
        ];

        $array = [];
        $array['RoomAndBoard'] = $room_and_board;
        $array['DrugsAndMedicine'] = $drugs_and_medicines;
        $array['LaboratoryAndDiagnostic'] = $laboratories;
        $array['OperatingRoomFees'] = $operating_rooms;
        $array['MedicalSupplies'] = $medical_supplies;
        $array['Others'] = $others;
        $array['PhilHealth'] = $philhealth;
        $array['Balance'] = $balance;

        return $array;
    }

    public function dummySet($data, $varName) {
        return [
            'SummaryOfFee' => [
                '_attributes' => [
                    'pChargesNetOfApplicableVat' => "0.00",
                    'pSeniorCitizenDiscount' => "0.00",
                    'pPWDDiscount' => "0.00",
                    'pPCSO' => "0.00",
                    'pDSWD' => "0.00",
                    'pDOHMAP' => "0.00",
                    'pHMO' => "0.00"
                ]
            ]
        ];
    }

    public function getSummaryValue($data, $varName)
    {
        return [
            'SummaryOfFee' => [
                '_attributes' => [
                    'pChargesNetOfApplicableVat' => $data[$varName]['pChargesNetOfApplicableVat'],
                    'pSeniorCitizenDiscount' => $data[$varName]['pSeniorCitizenDiscount'],
                    'pPWDDiscount' => $data[$varName]['pPWDDiscount'],
                    'pPCSO' => $data['RoomAndBoard']['pPCSO'],
                    'pDSWD' => $data['RoomAndBoard']['pDSWD'],
                    'pDOHMAP' => $data['RoomAndBoard']['pDOHMAP'],
                    'pHMO' => $data['RoomAndBoard']['pHMO']
                ]
            ]
        ];
    }

    public function summaryOfProfFees($request)
    {
        $professional_fee = $request['esoa_prof']['ProfessionalFees'][0]['ProfessionalFee'];
        $professional_info = [
            '_attributes' => [
                'pPAN' => $professional_fee['ProfessionalInfo']['pPAN'],
                'pFirstName' => Str::upper($professional_fee['ProfessionalInfo']['pFirstName']),
                'pMiddleName' => Str::upper($professional_fee['ProfessionalInfo']['pMiddleName']),
                'pLastName' => Str::upper($professional_fee['ProfessionalInfo']['pLastName']),
                'pSuffixName' => Str::upper($professional_fee['ProfessionalInfo']['pSuffixName'])
            ]
        ];

        $summary_of_fee = [
            '_attributes' => [
                'pChargesNetOfApplicableVat' => $professional_fee['SummaryOfFee']['pChargesNetOfApplicableVat'],
                'pSeniorCitizenDiscount' => $professional_fee['SummaryOfFee']['pSeniorCitizenDiscount'],
                'pPWDDiscount' => $professional_fee['SummaryOfFee']['pPWDDiscount'],
                'pPCSO' => $professional_fee['SummaryOfFee']['pPCSO'],
                'pDSWD' => $professional_fee['SummaryOfFee']['pDSWD'],
                'pDOHMAP' => $professional_fee['SummaryOfFee']['pDOHMAP'],
                'pHMO' => $professional_fee['SummaryOfFee']['pHMO']
            ]
        ];

        $philhealth = [
            '_attributes' => [
                'pTotalCaseRateAmount' => $request['esoa_prof']['ProfessionalFees'][0]['PhilHealth']['pTotalCaseRateAmount']
            ]
        ];

        $balance = [
            '_attributes' => [
                'pAmount' => $request['esoa_prof']['ProfessionalFees'][0]['Balance']['pAmount']
            ]
        ];

        $array = [];
        $array['ProfessionalFee']['ProfessionalInfo'] = $professional_info;
        $array['ProfessionalFee']['SummaryOfFee'] = $summary_of_fee;
        $array['PhilHealth'] = $philhealth;
        $array['Balance'] = $balance;

        return $array;
    }

    public function itemizedItem($request)
    {
        $item_list = $request['esoa_items']['ItemizedBillingItems'];

        $array = [];

        foreach($item_list as $key => $value)
        {
            $item = [
                '_attributes' => [
                    'pServiceDate' => $value['ItemizedBillingItem']['pServiceDate'],
                    'pItemCode' => $value['ItemizedBillingItem']['pItemCode'],
                    'pCategory' => $value['ItemizedBillingItem']['pCategory'],
                    'pItemName' => $value['ItemizedBillingItem']['pItemName'],
                    'pUnitOfMeasurement' => $value['ItemizedBillingItem']['pUnitOfMeasurement'],
                    'pUnitPrice' => $value['ItemizedBillingItem']['pUnitPrice'],
                    'pQuantity' => $value['ItemizedBillingItem']['pQuantity'],
                    'pTotalAmount' => $value['ItemizedBillingItem']['pTotalAmount']
                ]
            ];

            $array['ItemizedBillingItem'][] = $item;
        }

        if(empty($item_list)){
            $array['ItemizedBillingItem'][] = [
                '_attributes' => [
                    'pServiceDate' => $value['ItemizedBillingItem']['pServiceDate'],
                    'pItemCode' => $value['ItemizedBillingItem']['pItemCode'],
                    'pCategory' => $value['ItemizedBillingItem']['pCategory'],
                    'pItemName' => $value['ItemizedBillingItem']['pItemName'],
                    'pUnitOfMeasurement' => $value['ItemizedBillingItem']['pUnitOfMeasurement'],
                    'pUnitPrice' => $value['ItemizedBillingItem']['pUnitPrice'],
                    'pQuantity' => $value['ItemizedBillingItem']['pQuantity'],
                    'pTotalAmount' => $value['ItemizedBillingItem']['pTotalAmount']
                ]
            ];
        }
        return $array;
    }
}
