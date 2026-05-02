<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\FeeType;
use Illuminate\Database\Seeder;

class FeeTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Tuition Fee',       'amount' => 100.00],
            ['name' => 'Registration Fee',  'amount' => 30.00],
            ['name' => 'Book & Material',   'amount' => 15.00],
            ['name' => 'Exam Fee',          'amount' => 10.00],
            ['name' => 'Certificate Fee',   'amount' => 25.00],
        ];

        foreach (Branch::all() as $branch) {
            foreach ($rows as $row) {
                FeeType::updateOrCreate(
                    ['branch_id' => $branch->id, 'name' => $row['name']],
                    array_merge($row, ['branch_id' => $branch->id, 'status' => 'active']),
                );
            }
        }
    }
}
