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

class RekapPergub60 extends DefaultValueBinder implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting,ShouldAutoSize, WithCustomValueBinder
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
        $refStatus = RefStatusPermohonan::all();

        return [
            [
                'NOPD',
                'KECAMATAN',
                $refStatus[0]->keterangan_id,
                $refStatus[1]->keterangan_id,
                $refStatus[2]->keterangan_id,
                $refStatus[3]->keterangan_id,
                $refStatus[4]->keterangan_id,
                $refStatus[6]->keterangan_id,
                'Pelayanan',
                'LHP',
                'SKPD',
                'PBK',
                $refStatus[5]->keterangan_id,
            ]
        ];
    }

    public function map($data): array
    {
        $check = 'V';

        return [
            (string) $data->nopd_pemohon,
            (string) $data->nm_kecamatan,
            $data->stat_1 ? $check : "",
            $data->stat_2 ? $check : "",
            $data->stat_3 ? $check : "",
            $data->stat_4 && !$data->stat_5 ? $check : "",
            $data->stat_5 ? $check : "",
            $data->stat_7 ? $check : "",
            $data->pelayanan ? $check : "",
            $data->lhp ? $check : "",
            $data->skpd ? $check : "",
            $data->pbk ? $check : "",
            $data->stat_6 ? $check : "",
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
