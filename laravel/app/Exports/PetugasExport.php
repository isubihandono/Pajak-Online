<?php

namespace App\Exports;

use App\Model\Petugas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PetugasExport implements FromCollection, WithHeadings, WithMapping, WithColumnFormatting
{
    public function collection()
    {
        return Petugas::with(['kantor', 'petugas_role', 'petugas_jabatan'])
            // ->select(['nik', 'nama', 'role_jabatan', ])
            ->whereNotNull('noktp')
            ->get();
    }

    public function headings(): array
    {
        return [
            ['Status TTE terakhir di perbaharui kemarin'],
            [],
            ['NIK', 'Nama', 'Role', 'Kantor', 'HP', 'Email', 'Username', 'Status Aktif', 'Status Sertifikat Elektronik', 'Keterangan Sertifikat Elektronik']
        ];
    }

    public function map($petugas): array
    {
        // $petugas->getStatusEsign(true);
        
        return [
            $petugas->nik,
            $petugas->nama,
            $petugas->petugas_role ? $petugas->petugas_role->keterangan : '',
            $petugas->kantor ? $petugas->kantor->unitkerja : '',
            $petugas->nohp,
            $petugas->alamatemail,
            $petugas->username,
            $petugas->aktif ? "Aktif" : "Tidak Aktif",
            $petugas->status_tte,
            $petugas->keterangan_tte
        ];
    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_NUMBER,
            'G' => NumberFormat::FORMAT_NUMBER,
        ];
    }
}