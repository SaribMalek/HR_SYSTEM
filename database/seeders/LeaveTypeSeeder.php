<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $leaveTypes = [
            ['name' => 'Annual Leave', 'days_per_year' => 20, 'carry_forward' => true],
            ['name' => 'Sick Leave', 'days_per_year' => 10, 'carry_forward' => false],
            ['name' => 'Casual Leave', 'days_per_year' => 7, 'carry_forward' => false],
            ['name' => 'Maternity Leave', 'days_per_year' => 90, 'carry_forward' => false],
            ['name' => 'Paternity Leave', 'days_per_year' => 7, 'carry_forward' => false],
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::create($leaveType);
        }
    }
}
