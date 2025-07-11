<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibReferralUncoordinated;
use Illuminate\Database\Seeder;

class LibReferralUncoordinatedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibReferralUncoordinated::upsert([
            ['id' => 1, 'desc' => 'Hotlines are not working', 'sequence' => 1],
            ['id' => 2, 'desc' => 'No HSP to Accommodate Call/Referral', 'sequence' => 2],
            ['id' => 99, 'desc' => 'Others', 'sequence' => 3]
        ], ['id']);
    }
}
