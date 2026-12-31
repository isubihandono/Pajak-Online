<?php

namespace App\Exports;

use App\Model\RefStatusPermohonan;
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

class RekapDetilProgresPergub60Simpbb extends DefaultValueBinder implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting,ShouldAutoSize, WithCustomValueBinder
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

    public function headings(): array
    {

        return [
            [
                'NOPD PEMOHON',
                'PERMOHONAN',
                'PROSES TANDA TERIMA DI SIM-PBB',
                'PROSES PLH DI SIM-PBB',
                'PROSES SKPBLD DI SIM-PBB',
                'PROSES PBK DI SIM-PBB',
            ]
        ];
    }

    public function map($data): array
    {
        return [
           $data->nopd_pemohon,
           $data->permohonan,
           $data->proses_tanda_terima_di_simpbb,
           $data->proses_lhp_di_simpbb,
           $data->proses_skpdlb_di_simpbb,
           $data->proses_pbk_di_simpbb,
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
