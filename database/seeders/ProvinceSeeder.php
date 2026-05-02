<?php

namespace Database\Seeders;

use App\Models\Province;
use Illuminate\Database\Seeder;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['code' => '12', 'name_kh' => 'ភ្នំពេញ',     'name_en' => 'Phnom Penh'],
            ['code' => '17', 'name_kh' => 'សៀមរាប',     'name_en' => 'Siem Reap'],
            ['code' => '02', 'name_kh' => 'បាត់ដំបង',   'name_en' => 'Battambang'],
            ['code' => '08', 'name_kh' => 'កណ្ដាល',      'name_en' => 'Kandal'],
            ['code' => '15', 'name_kh' => 'ព្រះសីហនុ', 'name_en' => 'Preah Sihanouk'],
        ];

        foreach ($rows as $row) {
            Province::updateOrCreate(['code' => $row['code']], $row);
        }
    }
}
