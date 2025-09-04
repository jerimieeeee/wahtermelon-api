<?php

namespace Database\Seeders;

use App\Models\V1\Libraries\LibReligion;
use Illuminate\Database\Seeder;

class LibReligionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        LibReligion::upsert([
            ['code' => 'AGLIP', 'religion_desc' => 'Aglipay', 'is_active' => true],
            ['code' => 'ALLY', 'religion_desc' => 'Alliance of Bible Christian Communities', 'is_active' => true],
            ['code' => 'ANGLI', 'religion_desc' => 'Anglican', 'is_active' => true],
            ['code' => 'BAPTI', 'religion_desc' => 'Baptist', 'is_active' => true],
            ['code' => 'BRNAG', 'religion_desc' => 'Born Again Christian', 'is_active' => true],
            ['code' => 'BUDDH', 'religion_desc' => 'Buddhism', 'is_active' => true],
            ['code' => 'CATHO', 'religion_desc' => 'Catholic', 'is_active' => true],
            ['code' => 'CHOG', 'religion_desc' => 'Church of God', 'is_active' => true],
            ['code' => 'EVANG', 'religion_desc' => 'Evangelical', 'is_active' => true],
            ['code' => 'IGNIK', 'religion_desc' => 'Iglesia ni Cristo', 'is_active' => true],
            ['code' => 'JEWIT', 'religion_desc' => 'Jehovahs Witness', 'is_active' => true],
            ['code' => 'LRCM', 'religion_desc' => 'Life Renewal Christian Ministry', 'is_active' => true],
            ['code' => 'LUTHR', 'religion_desc' => 'Lutheran', 'is_active' => true],
            ['code' => 'METOD', 'religion_desc' => 'Methodist', 'is_active' => true],
            ['code' => 'MORMO', 'religion_desc' => 'LDS-Mormons', 'is_active' => true],
            ['code' => 'MUSLI', 'religion_desc' => 'Islam', 'is_active' => true],
            ['code' => 'PENTE', 'religion_desc' => 'Pentecostal', 'is_active' => true],
            ['code' => 'PROTE', 'religion_desc' => 'Protestant', 'is_active' => true],
            ['code' => 'SVDAY', 'religion_desc' => 'Seventh Day Adventist', 'is_active' => true],
            ['code' => 'UCCP', 'religion_desc' => 'UCCP', 'is_active' => true],
            ['code' => 'UNKNO', 'religion_desc' => 'Unknown', 'is_active' => false],
            ['code' => 'WESLY', 'religion_desc' => 'Wesleyan', 'is_active' => true],
            ['code' => 'XTIAN', 'religion_desc' => 'Christian', 'is_active' => true],
            ['code' => 'RMNCATHO', 'religion_desc' => 'Roman Catholic', 'is_active' => true],
            ['code' => 'OTHERS', 'religion_desc' => 'Others', 'is_active' => true],
            ['code' => 'CHCHRIST', 'religion_desc' => 'Church of Christ', 'is_active' => true],
            ['code' => 'RIZAL', 'religion_desc' => 'Rizalista', 'is_active' => true],
            ['code' => 'CDCC', 'religion_desc' => 'Crusaders of the Divine Church of Christ (CDCC)', 'is_active' => true],
            ['code' => 'DDNAAN', 'religion_desc' => 'Dating Daan', 'is_active' => true],
            ['code' => 'PHILIND', 'religion_desc' => 'Philippine Independent Church', 'is_active' => true],
            ['code' => 'CSPI', 'religion_desc' => 'The Christian Spiritists in the Philippines, Inc. (CSPI)', 'is_active' => true],
            ['code' => 'ATHEIST', 'religion_desc' => 'Atheist', 'is_active' => true],
            ['code' => 'UEC', 'religion_desc' => 'Union Espiritista de Christiana', 'is_active' => true],
            ['code' => 'SANTUALA', 'religion_desc' => 'Santuala/Paltiing', 'is_active' => true],
        ], ['code']);
    }
}
