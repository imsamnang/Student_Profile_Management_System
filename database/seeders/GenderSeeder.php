<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name_kh' => 'ប្រុស', 'name_en' => 'Male', 'sort_order' => 1],
            ['name_kh' => 'ស្រី',   'name_en' => 'Female', 'sort_order' => 2],
            ['name_kh' => 'ផ្សេងៗ', 'name_en' => 'Other', 'sort_order' => 3],
        ];

        foreach ($rows as $row) {
            Gender::updateOrCreate(['name_en' => $row['name_en']], $row);
        }
    }
}
