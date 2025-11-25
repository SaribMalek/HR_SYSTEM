<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Leave;
use Carbon\Carbon;

class LeaveSeeder extends Seeder
{
    public function run(): void
    {
        $leaves = [
            [
                'user_id' => 4,
                'leave_type_id' => 1,
                'start_date' => Carbon::now()->addDays(10),
                'end_date' => Carbon::now()->addDays(12),
                'days' => 3,
                'reason' => 'Family vacation',
                'status' => 'pending',
            ],
            [
                'user_id' => 5,
                'leave_type_id' => 2,
                'start_date' => Carbon::now()->subDays(2),
                'end_date' => Carbon::now()->subDays(2),
                'days' => 1,
                'reason' => 'Medical appointment',
                'status' => 'approved',
                'approved_by' => 2,
                'approved_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_id' => 6,
                'leave_type_id' => 3,
                'start_date' => Carbon::now()->addDays(5),
                'end_date' => Carbon::now()->addDays(5),
                'days' => 1,
                'reason' => 'Personal work',
                'status' => 'pending',
            ],
            [
                'user_id' => 7,
                'leave_type_id' => 1,
                'start_date' => Carbon::now()->addDays(15),
                'end_date' => Carbon::now()->addDays(20),
                'days' => 6,
                'reason' => 'Annual leave',
                'status' => 'approved',
                'approved_by' => 2,
                'approved_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($leaves as $leave) {
            Leave::create($leave);
        }
    }
}
