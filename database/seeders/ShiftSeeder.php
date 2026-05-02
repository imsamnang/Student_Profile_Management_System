<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Morning',   'start_time' => '07:00', 'end_time' => '11:30'],
            ['name' => 'Afternoon', 'start_time' => '13:30', 'end_time' => '17:00'],
            ['name' => 'Evening',   'start_time' => '17:30', 'end_time' => '20:00'],
        ];

        foreach ($rows as $row) {
            Shift::updateOrCreate(['name' => $row['name']], array_merge($row, ['status' => 'active']));
        }
    }
}
