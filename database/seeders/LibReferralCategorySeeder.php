<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibReferralCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibReferralCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibReferralCategory::upsert([
            ['code' => 'A1', 'desc' => 'Emergency/Life threatening conditions that require subspecialist evaluation and management', 'sequence' => 1],
            ['code' => 'A2', 'desc' => 'Urgent (non-life threatening but needs immediate care) and non-urgent conditions that require subspecialist evaluation and management', 'sequence' => 2],
            ['code' => 'B1', 'desc' => 'Emergency conditions that require specialist evaluation and management', 'sequence' => 3],
            ['code' => 'B2', 'desc' => 'Urgent and non-urgent conditions that require specialist evaluation and management', 'sequence' => 4],
            ['code' => 'C1', 'desc' => 'Emergency conditions that require trained generalist evaluation and management', 'sequence' => 5],
            ['code' => 'C2', 'desc' => 'Both urgent and non-urgent conditions that require trained generalist evaluation and management', 'sequence' => 6],
        ], ['code']);
    }
}
