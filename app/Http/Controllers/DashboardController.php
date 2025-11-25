<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Department;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees' => User::where('status', 'active')->count(),
            'present_today' => Attendance::whereDate('check_in_time', Carbon::today())->count(),
            'on_leave_today' => Leave::where('status', 'approved')
                ->whereDate('start_date', '<=', Carbon::today())
                ->whereDate('end_date', '>=', Carbon::today())
                ->count(),
            'pending_leaves' => Leave::where('status', 'pending')->count(),
        ];

        $recent_attendances = Attendance::with('user')
            ->whereDate('check_in_time', Carbon::today())
            ->orderBy('check_in_time', 'desc')
            ->limit(10)
            ->get();

        $departments = Department::withCount('users')->get();

        return view('dashboard', compact('stats', 'recent_attendances', 'departments'));
    }
}
