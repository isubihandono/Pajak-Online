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

class RekapDetailKompensasiPergub60 extends DefaultValueBinder implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting,ShouldAutoSize, WithCustomValueBinder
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
                'TGL REKAM',
                'NOMOR SURAT',
                'TGL SURAT',
                'NAMA PEMBUAT SURAT',
                'NIP PEMBUAT SURAT',
                'NAMA PEMARAF',
                'NIP PEMARAF',
                'TGL PARAF',
                'NAMA TTDE',
                'NIP TTDE',
                'TGL TTDE',
                'NOPD PEMOHON',
                'TAHUN PAJAK',
            ]
        ];
    }

    public function map($data): array
    {
        $check = 'V';

        return [
            (string) $data->tgl_rekam,
            "`".$data->nomor_surat,
            (string) $data->tgl_surat,
            (string) $data->nama_pembuat_surat,
            "`".$data->nip_pembuat_surat,
            (string) $data->nama_pemaraf,
            "`".$data->nip_pemaraf,
            (string) $data->tgl_paraf,
            (string) $data->nama_ttde,
            "`".$data->nip_ttde,
            (string) $data->tgl_ttde,
            "`".$data->nopd_pemohon,
            (string) $data->thn_pajak,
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
