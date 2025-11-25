<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $users = [1, 2, 3, 4, 5, 6, 7, 8];
        $today = Carbon::today();

        foreach ($users as $userId) {
            for ($i = 0; $i < 5; $i++) {
                $date = $today->copy()->subDays($i);
                $checkIn = $date->copy()->setTime(9, rand(0, 30), 0);
                $checkOut = $checkIn->copy()->addHours(8)->addMinutes(rand(0, 60));

                Attendance::create([
                    'user_id' => $userId,
                    'check_in_time' => $checkIn,
                    'check_out_time' => $checkOut,
                    'check_in_method' => ['email', 'pin', 'qr'][rand(0, 2)],
                    'check_in_location' => 'Office',
                    'check_out_location' => 'Office',
                    'work_hours' => $checkOut->diffInHours($checkIn, true),
                    'status' => 'present',
                ]);
            }
        }
    }
}
