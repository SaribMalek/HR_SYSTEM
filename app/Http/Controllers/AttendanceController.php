<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('user');

        if ($request->filled('date_from')) {
            $query->whereDate('check_in_time', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('check_in_time', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attendances = $query->orderBy('check_in_time', 'desc')->paginate(20);
        $users = User::select('id', 'name', 'employee_id')->get();

        return view('attendance.index', compact('attendances', 'users'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['date_from', 'date_to', 'status', 'user_id']);
        $format = $request->get('format', 'xlsx');

        $fileName = 'attendance_' . date('Y-m-d_His') . '.' . $format;

        return Excel::download(new AttendanceExport($filters), $fileName);
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'check_in_method' => 'required|in:email,pin,qr',
            'check_in_location' => 'nullable|string',
        ]);

        $today = Carbon::today();
        $existing = Attendance::where('user_id', $validated['user_id'])
            ->whereDate('check_in_time', $today)
            ->first();

        if ($existing) {
            return back()->with('error', 'Already checked in today');
        }

        Attendance::create([
            'user_id' => $validated['user_id'],
            'check_in_time' => Carbon::now(),
            'check_in_method' => $validated['check_in_method'],
            'check_in_location' => $validated['check_in_location'] ?? null,
            'status' => 'present',
        ]);

        return back()->with('success', 'Checked in successfully');
    }

    public function checkOut(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'check_out_location' => 'nullable|string',
        ]);

        $today = Carbon::today();
        $attendance = Attendance::where('user_id', $validated['user_id'])
            ->whereDate('check_in_time', $today)
            ->whereNull('check_out_time')
            ->first();

        if (!$attendance) {
            return back()->with('error', 'No active check-in found');
        }

        $checkOutTime = Carbon::now();
        $workHours = $checkOutTime->diffInHours($attendance->check_in_time, true);

        $attendance->update([
            'check_out_time' => $checkOutTime,
            'check_out_location' => $validated['check_out_location'] ?? null,
            'work_hours' => round($workHours, 2),
        ]);

        return back()->with('success', 'Checked out successfully');
    }
}
