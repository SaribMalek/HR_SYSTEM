<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            DepartmentSeeder::class,
            ShiftSeeder::class,
            LeaveTypeSeeder::class,
            UserSeeder::class,
            AttendanceSeeder::class,
            LeaveSeeder::class,
            LeaveBalanceSeeder::class,
            HolidaySeeder::class,
        ]);
    }
}
