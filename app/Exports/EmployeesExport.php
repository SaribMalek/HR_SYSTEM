<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::with(['role', 'department']);

        if (!empty($this->filters['department'])) {
            $query->where('department_id', $this->filters['department']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['role'])) {
            $query->where('role_id', $this->filters['role']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Name',
            'Email',
            'Department',
            'Role',
            'Position',
            'Joining Date',
            'Salary',
            'Phone',
            'Status',
        ];
    }

    public function map($user): array
    {
        return [
            $user->employee_id,
            $user->name,
            $user->email,
            $user->department->name ?? 'N/A',
            $user->role->name ?? 'N/A',
            $user->position,
            $user->joining_date ? $user->joining_date->format('Y-m-d') : 'N/A',
            $user->salary ? number_format($user->salary, 2) : 'N/A',
            $user->phone ?? 'N/A',
            ucfirst($user->status),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
