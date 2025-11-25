<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Attendance::with('user');

        if (!empty($this->filters['date_from'])) {
            $query->whereDate('check_in_time', '>=', $this->filters['date_from']);
        }

        if (!empty($this->filters['date_to'])) {
            $query->whereDate('check_in_time', '<=', $this->filters['date_to']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['user_id'])) {
            $query->where('user_id', $this->filters['user_id']);
        }

        return $query->orderBy('check_in_time', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Employee Name',
            'Check In',
            'Check Out',
            'Work Hours',
            'Check In Method',
            'Location',
            'Status',
        ];
    }

    public function map($attendance): array
    {
        return [
            $attendance->user->employee_id ?? 'N/A',
            $attendance->user->name ?? 'N/A',
            $attendance->check_in_time->format('Y-m-d H:i:s'),
            $attendance->check_out_time ? $attendance->check_out_time->format('Y-m-d H:i:s') : 'Not checked out',
            $attendance->work_hours ? number_format($attendance->work_hours, 2) . ' hrs' : 'N/A',
            ucfirst($attendance->check_in_method),
            $attendance->check_in_location ?? 'N/A',
            ucfirst($attendance->status),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
