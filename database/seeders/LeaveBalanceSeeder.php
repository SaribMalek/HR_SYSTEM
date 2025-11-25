<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveBalance;

class LeaveBalanceSeeder extends Seeder
{
    public function run(): void
    {
        $currentYear = date('Y');
        $users = [1, 2, 3, 4, 5, 6, 7, 8];
        $leaveTypes = [
            1 => 20,
            2 => 10,
            3 => 7,
        ];

        foreach ($users as $userId) {
            foreach ($leaveTypes as $leaveTypeId => $totalDays) {
                $usedDays = rand(0, 5);
                LeaveBalance::create([
                    'user_id' => $userId,
                    'leave_type_id' => $leaveTypeId,
                    'year' => $currentYear,
                    'total_days' => $totalDays,
                    'used_days' => $usedDays,
                    'remaining_days' => $totalDays - $usedDays,
                ]);
            }
        }
    }
}
