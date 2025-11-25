<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Department;
use App\Models\Role;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_employees' => User::where('status', 'active')->count(),
            'total_departments' => Department::count(),
            'total_roles' => Role::count(),
            'present_today' => Attendance::whereDate('check_in_time', Carbon::today())->count(),
            'on_leave_today' => Leave::where('status', 'approved')
                ->whereDate('start_date', '<=', Carbon::today())
                ->whereDate('end_date', '>=', Carbon::today())
                ->count(),
            'pending_leaves' => Leave::where('status', 'pending')->count(),
            'total_payroll_this_month' => Payroll::whereYear('pay_period_start', Carbon::now()->year)
                ->whereMonth('pay_period_start', Carbon::now()->month)
                ->sum('net_salary'),
        ];

        $recent_employees = User::with(['role', 'department'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $departments = Department::withCount('users')->get();

        $roles = Role::withCount('users')->get();

        $recent_attendances = Attendance::with('user')
            ->whereDate('check_in_time', Carbon::today())
            ->orderBy('check_in_time', 'desc')
            ->limit(10)
            ->get();

        $pending_leaves = Leave::with(['user', 'leaveType'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $attendance_by_day = Attendance::select(
            DB::raw('DATE(check_in_time) as date'),
            DB::raw('COUNT(*) as count')
        )
            ->where('check_in_time', '>=', Carbon::now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_employees',
            'departments',
            'roles',
            'recent_attendances',
            'pending_leaves',
            'attendance_by_day'
        ));
    }
}
