<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Admin',
                'permissions' => ['manage_all', 'approve_leave', 'manage_payroll'],
            ],
            [
                'name' => 'Manager',
                'permissions' => ['manage_department', 'approve_leave', 'view_reports'],
            ],
            [
                'name' => 'HR',
                'permissions' => ['manage_employees', 'manage_attendance', 'manage_leave'],
            ],
            [
                'name' => 'Employee',
                'permissions' => ['view_own_data', 'mark_attendance', 'apply_leave'],
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
