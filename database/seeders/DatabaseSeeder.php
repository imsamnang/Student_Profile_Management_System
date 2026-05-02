<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BranchSeeder::class,
            RolePermissionSeeder::class,
            UserSeeder::class,
            GenderSeeder::class,
            ProvinceSeeder::class,
            ShiftSeeder::class,
            CourseLevelSeeder::class,
            FeeTypeSeeder::class,
            AcademicYearSeeder::class,
        ]);
    }
}
