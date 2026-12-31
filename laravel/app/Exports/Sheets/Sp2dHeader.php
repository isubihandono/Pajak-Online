<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromArray;

class Sp2dHeader implements WithTitle, ShouldAutoSize, WithEvents, FromArray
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
    
    public function array(): array
    {
        return [
            ['nopd', 'sanksiadministrasi', 'pajaksudahbayar', 'masapajak', 'tahunpajak'],
            ['nopd', 'masapajak', 'tahunpajak', 'idfasilitas', 'jumlah'],
            ['nopd', 'masapajak', 'tahunpajak', 'idpendukung', 'filelampiran']
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $event->sheet->setSheetState('hidden');
            },
        ];
    }
}