<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RekapSPTPDExport implements FromCollection, WithMapping, WithHeadings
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
                'NPWPD', 
                'NOPD', 
                'Masa Pajak', 
                'Tahun Pajak', 
                'Sanksi Administrasi', 
                'Pajak Sudah Bayar',
                'Pajak Lebih Bayar',
                'Pajak Kurang Bayar',
                'Tarif Pajak',
                'Status', 
            ]
        ];
    }
    
    public function map($data): array
    {
        return [
            $data->npwpd,
            $data->nopd,
            $data->masapajak,
            $data->tahunpajak,
            $data->sanksiadministrasi,
            $data->pajaksudahbayar,
            $data->pajaklebihbayar,
            $data->pajakkurangbayar,
            $data->tarifpajak,
            optional($data->statusPelaporan)->keterangan,
        ];
    }
}
