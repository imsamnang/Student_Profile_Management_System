<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\BranchSetting;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            ['code' => 'HQ', 'name_kh' => 'ការិយាល័យកណ្តាល', 'name_en' => 'Headquarters', 'is_main' => true, 'sort_order' => 1],
            ['code' => 'PP01', 'name_kh' => 'សាខាភ្នំពេញ', 'name_en' => 'Phnom Penh Branch', 'is_main' => false, 'sort_order' => 2],
            ['code' => 'SR01', 'name_kh' => 'សាខាសៀមរាប', 'name_en' => 'Siem Reap Branch', 'is_main' => false, 'sort_order' => 3],
        ];

        foreach ($branches as $branch) {
            $b = Branch::updateOrCreate(
                ['code' => $branch['code']],
                array_merge($branch, ['status' => 'active', 'address' => 'Cambodia']),
            );

            BranchSetting::updateOrCreate(
                ['branch_id' => $b->id],
                [
                    'school_name_kh' => $b->name_kh,
                    'school_name_en' => $b->name_en,
                    'address' => $b->address,
                    'phone' => '+855 12 000 000',
                    'email' => 'info@example.com',
                ],
            );
        }
    }
}
