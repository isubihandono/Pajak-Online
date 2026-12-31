<?php

namespace App\Exports;

use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
// use Maatwebsite\Excel\Concerns\WithStyles;

class RekapObjekPajak extends DefaultValueBinder implements FromCollection, WithMapping, WithHeadings, ShouldAutoSize, WithCustomValueBinder
{
    use Exportable;

    protected $data;

    public function __construct($data){
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    // public function styles(Worksheet $sheet)
    // {
    //     $styleHeading = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //                 'color' => ['argb' => '0000'],
    //             ],
    //         ],
    //         'font' => [
    //             'size' => 12,
    //             'bold' => true
    //         ]
    //     ];
    //     $styleBody = [
    //         'borders' => [
    //             'allBorders' => [
    //                 'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
    //                 'color' => ['argb' => '0000'],
    //             ],
    //         ],
    //         'font' => [
    //             'size' => 10,
    //         ]
    //     ];

    //     $styleTitle = [
    //         'font' => [
    //             'size' => 14,
    //             'bold' => true
    //         ]
    //     ];



    //     // $sheet->getStyle('A1:G1')->applyFromArray($styleTitle);
    //     $sheet->getStyle('A1:G1')->applyFromArray($styleHeading);
    //     // $sheet->getStyle('D3')->getFont()->setBold(true);
    //     $sheet->getStyle('A2:B'.(sizeof($this->data)))->applyFromArray($styleBody);
    // }

    public function headings(): array
    {

        return [
            [
                'NOPD',
                'SKPD TERAKHIR',
                'PEMILIK',
                'TEKS',
                'ALAMAT PEMASANGAN',
                'LUAS',
                'MASA BERLAKU'
            ]
        ];
    }

    public function map($data): array
    {
        return [
            (string) $data->nopd,
            (string) $data->nomorpenetapan,
            (string) $data->pemilik,
            (string) $data->teks,
            (string) $data->alamat_pasang,
            (string) $data->luas,
            (string) Carbon::parse($data->pasang_akhir)->format('d F Y')
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_TEXT,
        ];
    }

    public function bindValue(Cell $cell, $value)
    {
        if ($cell->getColumn() == 'A') {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }
}
