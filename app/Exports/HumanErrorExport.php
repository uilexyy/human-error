<?php

namespace App\Exports;

use App\Models\HumanError;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class HumanErrorExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query(): Builder
    {
        $query = HumanError::with('category', 'unit');

        if (! empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (! empty($this->filters['unit_id'])) {
            $query->where('unit_id', $this->filters['unit_id']);
        }

        if (! empty($this->filters['employee_name'])) {
            $query->where('employee_name', 'like', "%{$this->filters['employee_name']}%");
        }

        if (! empty($this->filters['error_category_id'])) {
            $query->where('error_category_id', $this->filters['error_category_id']);
        }

        if (! empty($this->filters['date_from'])) {
            $query->whereDate('occurred_at', '>=', $this->filters['date_from']);
        }

        if (! empty($this->filters['date_to'])) {
            $query->whereDate('occurred_at', '<=', $this->filters['date_to']);
        }

        $query->latest('occurred_at');

        return $query;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Karyawan',
            'Unit',
            'Kategori Error',
            'Severity',
            'Deskripsi',
            'Akar Masalah',
            'Dampak',
            'Tindakan',
            'Status',
            'Tanggal Kejadian',
            'Tanggal Selesai',
        ];
    }

    public function map($row): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $row->employee_name,
            $row->unit?->name ?? '-',
            $row->category->name,
            ucfirst($row->category->severity_level),
            $row->description,
            $row->root_cause ?? '-',
            $row->impact ?? '-',
            $row->action_taken ?? '-',
            ucfirst($row->status),
            $row->occurred_at->format('d/m/Y H:i'),
            $row->resolved_at?->format('d/m/Y H:i') ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1f2937'],
                ],
            ],
        ];
    }
}
