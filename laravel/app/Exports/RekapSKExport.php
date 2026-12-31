<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class RekapSKExport implements FromCollection, WithMapping, WithHeadings, WithColumnFormatting, ShouldAutoSize
{
    use Exportable;

    protected $request;

    public function __construct($request){
        $this->request = $request;
    }
    
    public function collection()
    {
        return $this->request;
    }

    public function headings(): array
    {
        return [
            [
                'Kategori Surat', 
                'Penerima Surat', 
                'Perihal Surat', 
                'Nomor Surat',
                'Tanggal Rekam',
                'Nama Pembuat Surat',
                'Kantor', 
                'Nama TTDE', 
                'Jabatan TTDE', 
                'Tanggal TTDE', 
                'Link Download File', 
            ]
        ];
    }
    
    public function map($data): array
    {
        $kategori = $data->kategori ? $data->kategori->keterangan_kategori : '';
        $link = "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$data->nip_ttde/$kategori/$data->nama_file";

        return [
            $kategori,
            $data->tipePenerima ? $data->tipePenerima->keterangan_penerima : '',
            $data->perihal_surat,
            $data->nomor_surat,
            date('d-m-Y H:i', strtotime($data->tgl_rekam)),
            $data->pembuatSurat ? $data->pembuatSurat->nama : '',
            $data->kantor ? $data->kantor->unitkerja : '',
            $data->nama_ttde,
            $data->jabatan_ttde,
            date('d-m-Y', strtotime($data->tgl_approve)),
            '=HYPERLINK("' . $link . '", "Download")'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => NumberFormat::FORMAT_TEXT,
        ];
    }
}
