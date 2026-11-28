<?php

namespace App\Exports;

use App\Models\Employer;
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

class EmployersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    /**
     * Retrieve all employers eager loaded with their jobs and applications.
     */
    public function collection(): Collection
    {
        return Employer::with(['jobs.applications'])
            ->latest('created_at')
            ->get();
    }

    /**
     * Worksheet tab title.
     */
    public function title(): string
    {
        return 'Employer Directory Report';
    }

    /**
     * Headings for the Excel export.
     */
    public function headings(): array
    {
        return [
            'Employer ID',
            'Company Name',
            'Authorized Contact Person',
            'Official Email',
            'Phone Number',
            'Company Website',
            'Registered Office Address',
            'Verification Status',
            'ID Proof Uploaded',
            'Total Jobs Posted',
            'Active / Approved Jobs',
            'Total Open Vacancies',
            'Total Candidate Applications Received',
            'Registration Date',
            'Account Created At',
        ];
    }

    /**
     * Map each employer record to a detailed row.
     *
     * @param Employer $employer
     */
    public function map($employer): array
    {
        $totalJobs = $employer->jobs ? $employer->jobs->count() : 0;
        $approvedJobs = $employer->jobs ? $employer->jobs->where('status', 'Approved')->count() : 0;
        $totalVacancies = $employer->jobs ? (int) $employer->jobs->sum('no_of_vacancies') : 0;
        $totalApplications = $employer->jobs ? (int) $employer->jobs->sum(fn ($job) => $job->applications ? $job->applications->count() : 0) : 0;

        return [
            'EMP-' . str_pad((string)$employer->id, 4, '0', STR_PAD_LEFT),
            $employer->company_name ?? 'N/A',
            $employer->employer_name ?? 'N/A',
            $employer->email ?? 'N/A',
            $employer->phone ?? 'N/A',
            $employer->website ? (str_starts_with($employer->website, 'http') ? $employer->website : 'https://' . $employer->website) : 'N/A',
            $employer->address ?? 'N/A',
            ucfirst($employer->status === 'active' ? 'Approved' : ($employer->status ?? 'Pending')),
            !empty($employer->id_proof) ? 'Yes (Uploaded)' : 'No',
            $totalJobs,
            $approvedJobs,
            $totalVacancies,
            $totalApplications,
            $employer->reg_date ? \Carbon\Carbon::parse($employer->reg_date)->format('Y-m-d') : ($employer->created_at ? $employer->created_at->format('Y-m-d') : 'N/A'),
            $employer->created_at ? $employer->created_at->format('Y-m-d H:i') : 'N/A',
        ];
    }

    /**
     * Apply professional styling to the sheet.
     */
    public function styles(Worksheet $sheet): array
    {
        // Set header row height
        $sheet->getRowDimension(1)->setRowHeight(28);

        return [
            // Header Row (Row 1)
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 11,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0F172A'], // Premium Deep Navy
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
