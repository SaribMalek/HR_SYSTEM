<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Holiday;
use Carbon\Carbon;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $currentYear = date('Y');

        $holidays = [
            ['name' => 'New Year', 'date' => "$currentYear-01-01", 'type' => 'national'],
            ['name' => 'Independence Day', 'date' => "$currentYear-07-04", 'type' => 'national'],
            ['name' => 'Labor Day', 'date' => "$currentYear-09-02", 'type' => 'national'],
            ['name' => 'Thanksgiving', 'date' => "$currentYear-11-28", 'type' => 'national'],
            ['name' => 'Christmas', 'date' => "$currentYear-12-25", 'type' => 'national'],
        ];

        foreach ($holidays as $holiday) {
            Holiday::create($holiday);
        }
    }
}
