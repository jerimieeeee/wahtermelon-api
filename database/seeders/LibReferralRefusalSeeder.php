<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibReferralRefusal;
use Illuminate\Database\Seeder;

class LibReferralRefusalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibReferralRefusal::upsert([
            ['id' => 1, 'desc' => 'Full Bed Capacity', 'sequence' => 1],
            ['id' => 2, 'desc' => 'Inadequate Service Capacity', 'sequence' => 2],
            ['id' => 99, 'desc' => 'Others', 'sequence' => 3],
        ], ['id']);
    }
}
