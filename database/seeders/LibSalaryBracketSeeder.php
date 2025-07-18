<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibSalaryBracket;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibSalaryBracketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LibSalaryBracket::upsert([
            ['id' => 1, 'desc' => '₱ 9,000 and below'],
            ['id' => 2, 'desc' => '₱ 10,000 to ₱ 19,000'],
            ['id' => 3, 'desc' => '₱ 20,000 to ₱ 29,000'],
            ['id' => 4, 'desc' => '₱ 30,000 to ₱ 39,000'],
            ['id' => 5, 'desc' => '₱ 40,000 to ₱ 49,000'],
            ['id' => 6, 'desc' => '₱ 50,000 and above'],
        ], ['id']);
    }
}
