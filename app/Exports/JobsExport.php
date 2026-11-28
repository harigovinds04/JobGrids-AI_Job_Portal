<?php

namespace App\Exports;

use App\Models\Job;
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

class JobsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle
{
    /**
     * Retrieve job records eager loaded with all key relations and metrics.
     */
    public function collection(): Collection
    {
        return Job::with([
            'employer',
            'subcategory.category',
            'location.district',
        ])
        ->withCount('applications')
        ->latest('created_at')
        ->get();
    }

    /**
     * Worksheet tab title.
     */
    public function title(): string
    {
        return 'Job Postings Report';
    }

    /**
     * Column headers for the Excel spreadsheet.
     */
    public function headings(): array
    {
        return [
            'Job ID',
            'Job Title',
            'Company Name',
            'Employer Contact Person',
            'Employer Email',
            'Employer Phone',
            'Category',
            'Subcategory',
            'Location',
            'District',
            'Employment Type',
            'Experience Required',
            'Qualification',
            'Required Skills',
            'Salary (LPA)',
            'No. of Vacancies',
            'Total Applications Received',
            'Application Deadline',
            'Status',
            'Job Posted Date & Time',
        ];
    }

    /**
     * Map each job model into a comprehensive, formatted row.
     *
     * @param Job $job
     */
    public function map($job): array
    {
        $skillsText = is_array($job->skills)
            ? implode(', ', $job->skills)
            : ($job->skills ?? 'Not Specified');

        return [
            $job->job_id,
            $job->job_title,
            $job->employer->company_name ?? 'N/A',
            $job->employer->employer_name ?? 'N/A',
            $job->employer->email ?? 'N/A',
            $job->employer->phone ?? 'N/A',
            $job->subcategory->category->category_name ?? 'N/A',
            $job->subcategory->subcategory_name ?? 'N/A',
            $job->location->name ?? 'N/A',
            $job->location->district->name ?? $job->district->name ?? 'N/A',
            $job->employment_type ?? 'N/A',
            $job->formatted_experience,
            $job->qualification ?? 'Not Specified',
            $skillsText,
            $job->formatted_salary,
            $job->no_of_vacancies ?? 1,
            $job->applications_count ?? 0,
            $job->last_apply_date ? $job->last_apply_date->format('Y-m-d') : 'No Deadline',
            $job->is_expired ? 'Expired' : 'Active',
            $job->created_at ? $job->created_at->format('Y-m-d H:i') : 'N/A',
        ];
    }

    /**
     * Apply professional formatting and styling to the sheet.
     */
    public function styles(Worksheet $sheet): array
    {
        // Set row height for the header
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
                    'startColor' => ['rgb' => '1E293B'], // Dark slate corporate header
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}