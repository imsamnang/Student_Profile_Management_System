<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $branch = Branch::where('is_main', true)->first() ?? Branch::first();

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'phone' => '+855 12 000 001',
                'branch_id' => $branch?->id,
                'password' => Hash::make('password'),
                'status' => 'active',
            ],
        );

        $superRole = Role::where('name', 'super_admin')->first();
        if ($superRole) {
            $admin->roles()->sync([$superRole->id]);
        }

        if ($branch) {
            DB::table('branch_user')->updateOrInsert(
                ['branch_id' => $branch->id, 'user_id' => $admin->id],
                [],
            );
        }
    }
}
