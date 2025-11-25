<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Exports\LeavesExport;
use Maatwebsite\Excel\Facades\Excel;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with(['user', 'leaveType', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('leave_type')) {
            $query->where('leave_type_id', $request->leave_type);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('end_date', '<=', $request->date_to);
        }

        $leaves = $query->orderBy('created_at', 'desc')->paginate(20);
        $leaveTypes = LeaveType::all();
        $users = User::select('id', 'name', 'employee_id')->get();

        return view('leaves.index', compact('leaves', 'leaveTypes', 'users'));
    }

    public function export(Request $request)
    {
        $filters = $request->only(['status', 'leave_type', 'user_id', 'date_from', 'date_to']);
        $format = $request->get('format', 'xlsx');

        $fileName = 'leaves_' . date('Y-m-d_His') . '.' . $format;

        return Excel::download(new LeavesExport($filters), $fileName);
    }

    public function create()
    {
        $leaveTypes = LeaveType::all();
        return view('leaves.create', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $days = $startDate->diffInDays($endDate) + 1;

        $validated['days'] = $days;
        $validated['status'] = 'pending';

        Leave::create($validated);

        return redirect()->route('leaves.index')->with('success', 'Leave request submitted successfully');
    }

    public function approve(Leave $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_at' => Carbon::now(),
        ]);

        return back()->with('success', 'Leave approved successfully');
    }

    public function reject(Leave $leave)
    {
        $leave->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Leave rejected');
    }
}
