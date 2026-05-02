<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Branch;
use Illuminate\Database\Seeder;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Branch::all() as $branch) {
            AcademicYear::updateOrCreate(
                ['branch_id' => $branch->id, 'name' => '2025-2026'],
                [
                    'branch_id' => $branch->id,
                    'start_date' => '2025-09-01',
                    'end_date' => '2026-07-31',
                    'is_current' => true,
                    'status' => 'active',
                ],
            );
        }
    }
}
