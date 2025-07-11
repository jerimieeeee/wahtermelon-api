<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibReferralReason;
use Illuminate\Database\Seeder;

class LibReferralReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibReferralReason::upsert([
            ['id' => 1, 'desc' => 'Higher Level of Care', 'sequence' => 1],
            ['id' => 2, 'desc' => 'Step Down Management/Care', 'sequence' => 2],
            ['id' => 3, 'desc' => 'Ancillary/Diagnostic Procedure', 'sequence' => 3],
            ['id' => 4, 'desc' => 'Patient Choice', 'sequence' => 4],
            ['id' => 99, 'desc' => 'Others', 'sequence' => 5],
        ], ['id']);
    }
}
