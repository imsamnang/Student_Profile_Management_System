<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'super_admin', 'display_name' => 'Super Administrator', 'description' => 'Full system access'],
            ['name' => 'admin',       'display_name' => 'Administrator',       'description' => 'Branch admin'],
            ['name' => 'staff',       'display_name' => 'Staff',               'description' => 'Branch staff'],
            ['name' => 'teacher',     'display_name' => 'Teacher',             'description' => 'Class teacher'],
            ['name' => 'cashier',     'display_name' => 'Cashier',             'description' => 'Finance & payments'],
            ['name' => 'viewer',      'display_name' => 'Viewer',              'description' => 'Read-only'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['name' => $role['name']], $role);
        }

        $modules = [
            'branches', 'users', 'roles', 'permissions',
            'students', 'staff', 'guardians',
            'courses', 'levels', 'classes', 'enrollments', 'attendances',
            'rooms', 'buildings', 'student_room_assignments',
            'invoices', 'payments', 'fee_types',
            'student_cards', 'student_certificates', 'student_diplomas', 'print_templates',
            'audit_logs', 'reports',
        ];

        $actions = ['view', 'create', 'update', 'delete', 'export', 'print'];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    ['name' => "{$module}.{$action}"],
                    [
                        'module' => $module,
                        'display_name' => ucfirst($action).' '.str_replace('_', ' ', $module),
                    ],
                );
            }
        }

        $superAdmin = Role::where('name', 'super_admin')->first();
        if ($superAdmin) {
            $superAdmin->permissions()->sync(Permission::pluck('id'));
        }
    }
}
