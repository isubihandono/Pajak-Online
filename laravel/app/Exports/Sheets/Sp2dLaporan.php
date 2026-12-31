<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromArray;

class Sp2dLaporan implements WithTitle, WithHeadings, ShouldAutoSize, WithEvents, FromArray
{
    public $sheetName;

    public function __construct(String $sheetName)
    {
        $this->sheetName = $sheetName;
    }

    public function title(): string
    {
        return $this->sheetName;
    }
    
    public function headings(): array
    {
        return ['nopd', 'masapajak', 'tahunpajak'];
    }

    public function array(): array
    {
        return [
            ['NOPD', 'Masa Pajak', 'Tahun Pajak']
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->getRowDimension("1")->setVisible(false);
                $event->sheet->getDelegate()->getStyle('A2:C2')->applyFromArray(['font'=>['bold'=>true]]);
            },
        ];
    }
}