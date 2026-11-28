<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Collection;

class EmployeesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    /**
     * Retrieve all employees eager loaded with applications.
     */
    public function collection(): Collection
    {
        return Employee::with(['applications'])
            ->latest('created_at')
            ->get();
    }

    /**
     * Worksheet tab title.
     */
    public function title(): string
    {
        return 'Employee Candidate Report';
    }

    /**
     * Headings for the Excel export.
     */
    public function headings(): array
    {
        return [
            'Candidate ID',
            'Full Name',
            'Professional Title',
            'Email Address',
            'Phone Number',
            'Highest Qualification',
            'Specialization',
            'Experience (Years)',
            'Technical Skills',
            'Residential Address',
            'Account Status',
            'Email Verified',
            'Total Applications Submitted',
            'Registration Date',
            'Created At',
        ];
    }

    /**
     * Map each employee record to a detailed row.
     *
     * @param Employee $employee
     */
    public function map($employee): array
    {
        $skillsString = 'N/A';
        if (!empty($employee->skills)) {
            $skillsString = is_array($employee->skills) ? implode(', ', $employee->skills) : (string)$employee->skills;
        }

        $appCount = $employee->applications ? $employee->applications->count() : 0;

        return [
            'USR-' . str_pad((string)$employee->id, 4, '0', STR_PAD_LEFT),
            $employee->full_name ?? 'N/A',
            $employee->title ?: 'Candidate',
            $employee->email ?? 'N/A',
            $employee->phone ?? 'N/A',
            $employee->highest_qualification ?? 'Not Specified',
            $employee->specialization ?? 'N/A',
            $employee->work_experience !== null ? $employee->work_experience . ' yrs' : 'Fresher (0 yrs)',
            $skillsString,
            $employee->address ?? 'N/A',
            ucfirst($employee->status ?? 'Active'),
            $employee->email_verified_at ? 'Verified' : 'Unverified',
            $appCount,
            $employee->reg_date ? \Carbon\Carbon::parse($employee->reg_date)->format('Y-m-d') : ($employee->created_at ? $employee->created_at->format('Y-m-d') : 'N/A'),
            $employee->created_at ? $employee->created_at->format('Y-m-d H:i') : 'N/A',
        ];
    }

    /**
     * Apply professional styling to the sheet.
     */
    public function styles(Worksheet $sheet): array
    {
        $sheet->getRowDimension(1)->setRowHeight(28);

        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E293B'], // Slate-800
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}
