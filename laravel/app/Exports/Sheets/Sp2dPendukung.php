<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Events\AfterSheet;


class Sp2dPendukung implements WithTitle, WithHeadings, ShouldAutoSize, WithEvents, FromArray
{
    public $sheetName;
    protected $pendukungs;

    public function __construct(String $sheetName, $pendukungs)
    {
        $this->sheetName = $sheetName;
        $this->pendukungs = $pendukungs;
    }

    public function title(): string
    {
        return $this->sheetName;
    }
    
    public function headings(): array
    {
        return ['nopd', 'masapajak', 'tahunpajak', 'idpendukung', 'namafile'];
    }

    public function array(): array
    {
        return [
            ['NOPD', 'Masa Pajak', 'Tahun Pajak', 'ID Pendukung', 'Nama File']
        ];
    }

    public function registerEvents(): array
    {
        $comments = "Isi dengan angka sesuai id\n";
        foreach($this->pendukungs as $pendukung){
            $comments .= $pendukung->idpendukung." => ".$pendukung->deskripsi."\n";
        }
        return [
            AfterSheet::class => function(AfterSheet $event) use ($comments) {
                $event->sheet->getRowDimension("1")->setVisible(false);
                $event->sheet->getDelegate()->getStyle('A2:E2')->applyFromArray(['font'=>['bold'=>true]]);
                $event->sheet->getComment('D2')->setWidth("350px")->setHeight("250px")->getText()->createTextRun($comments);
                $event->sheet->getComment('E2')->setWidth("350px")->setHeight("250px")->getText()->createTextRun('Tolong di sesuaikan nama file dengan isi zip di data lampiran.');
            },
        ];
    }
}