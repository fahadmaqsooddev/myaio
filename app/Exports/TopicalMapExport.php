<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Font;

class TopicalMapExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $data;
    protected $topicalMap;

    public function __construct(array $data, $topicalMap)
    {
        $this->data = $data;
        $this->topicalMap = $topicalMap;
    }

    public function array(): array
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Cluster',
            'Long Tail Keyword',
            'Search Intent',
            'Title'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Style the header row
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Add borders to all data
        $dataRange = 'A1:D' . (count($this->data) + 1);
        $sheet->getStyle($dataRange)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);

        // Style clusters alternately
        $currentCluster = '';
        $colorIndex = 0;
        $colors = ['F2F2F2', 'E6F3FF', 'F0F8E6', 'FFF2E6'];
        
        for ($i = 2; $i <= count($this->data) + 1; $i++) {
            $cluster = $sheet->getCell('A' . $i)->getValue();
            
            if ($cluster !== $currentCluster) {
                $currentCluster = $cluster;
                $colorIndex = ($colorIndex + 1) % count($colors);
            }
            
            // Apply background color to the row
            $sheet->getStyle('A' . $i . ':D' . $i)->applyFromArray([
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $colors[$colorIndex]],
                ],
            ]);
        }

        return [];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 20, // Cluster
            'B' => 35, // Long Tail Keyword
            'C' => 15, // Search Intent
            'D' => 60, // Title
        ];
    }

    public function title(): string
    {
        return 'Topical Map - ' . $this->topicalMap->target_keyword;
    }
}
