<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibEclaimsDocType;
use Illuminate\Database\Seeder;

class LibEclaimsDocTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibEclaimsDocType::upsert([
            ['code' => 'ANR', 'desc' => 'Anesthesia Record', 'sequence' => 1],
            ['code' => 'BCR', 'desc' => 'Blood Culture Result', 'sequence' => 2],
            ['code' => 'CAB', 'desc' => 'Clinical Abstract', 'sequence' => 3],
            ['code' => 'CAE', 'desc' => 'Certification of Approval/Agreement from the Employer', 'sequence' => 4],
            ['code' => 'CBC', 'desc' => 'Complete Blood Count Result', 'sequence' => 5],
            ['code' => 'CF1', 'desc' => 'Claim Form 1', 'sequence' => 6],
            ['code' => 'CF2', 'desc' => 'Claim Form 2', 'sequence' => 7],
            ['code' => 'CF3', 'desc' => 'Claim Form 3', 'sequence' => 8],
            ['code' => 'CF4', 'desc' => 'Claim Form 4', 'sequence' => 9],
            ['code' => 'CF5', 'desc' => 'Electronic Claim Form 5 (for DRG Shadow Billing)', 'sequence' => 10],
            ['code' => 'COE', 'desc' => 'Certificate of Eligibility', 'sequence' => 11],
            ['code' => 'CSF', 'desc' => 'Claim Signature Form', 'sequence' => 12],
            ['code' => 'CTR', 'desc' => 'Confirmatory Test Results by SACCL or RITM', 'sequence' => 13],
            ['code' => 'DCR', 'desc' => 'Dental Chart Record', 'sequence' => 14],
            ['code' => 'DTR', 'desc' => 'Diagnostic Test Result', 'sequence' => 15],
            ['code' => 'ESA', 'desc' => 'Electronic Statement of Account (eSOA)', 'sequence' => 16],
            ['code' => 'ITB', 'desc' => 'Itemized Billing (PDF format)', 'sequence' => 17],
            ['code' => 'ITX', 'desc' => 'Itemized Billing (MS Excel Format)', 'sequence' => 18],
            ['code' => 'HDR', 'desc' => 'Hemodialysis Record', 'sequence' => 19],
            ['code' => 'MBC', 'desc' => 'Member\'s Birth Certificate', 'sequence' => 20],
            ['code' => 'MDR', 'desc' => 'Proof of MDR with Payment Details', 'sequence' => 21],
            ['code' => 'MEF', 'desc' => 'Member Empowerment Form', 'sequence' => 22],
            ['code' => 'MMC', 'desc' => 'Member\'s Marriage Contract', 'sequence' => 23],
            ['code' => 'MRF', 'desc' => 'PhilHealth Member Registration Form', 'sequence' => 24],
            ['code' => 'MSR', 'desc' => 'Malarial Smear Results', 'sequence' => 25],
            ['code' => 'NHC', 'desc' => 'Newborn Hearing Registry Card (Blue Card)', 'sequence' => 26],
            ['code' => 'NHT', 'desc' => 'Newborn Hearing Screening Test Result', 'sequence' => 27],
            ['code' => 'NIR', 'desc' => 'Neuroimaging Result', 'sequence' => 28],
            ['code' => 'MWV', 'desc' => 'Waiver for Consent for Release of Confidential Patient Health Information', 'sequence' => 29],
            ['code' => 'NTP', 'desc' => 'NTP Registry Card', 'sequence' => 30],
            ['code' => 'OPR', 'desc' => 'Operative Record', 'sequence' => 31],
            ['code' => 'ORS', 'desc' => 'Official Receipts', 'sequence' => 32],
            ['code' => 'OTH', 'desc' => 'Other documents', 'sequence' => 33],
            ['code' => 'PAC', 'desc' => 'Pre-Authorization Clearance', 'sequence' => 34],
            ['code' => 'PBC', 'desc' => 'Patient\'s Birth Certificate', 'sequence' => 35],
            ['code' => 'PIC', 'desc' => 'Valid Philhealth Indigent ID', 'sequence' => 36],
            ['code' => 'POR', 'desc' => 'PhilHealth Official Receipts', 'sequence' => 37],
            ['code' => 'RGR', 'desc' => 'Radiographic Result', 'sequence' => 38],
            ['code' => 'ROH', 'desc' => 'Konsulta Referral and Feedback Form', 'sequence' => 39],
            ['code' => 'SOA', 'desc' => 'Statement of Account', 'sequence' => 40],
            ['code' => 'STR', 'desc' => 'HIV Screening Test Result', 'sequence' => 41],
            ['code' => 'TCC', 'desc' => 'TB-Diagnostic Committee Certification (-) Sputum', 'sequence' => 42],
            ['code' => 'TYP', 'desc' => 'Three Years Payment of (2400 x 3 years of proof of payment)', 'sequence' => 43],
        ], ['code']);
    }
}
