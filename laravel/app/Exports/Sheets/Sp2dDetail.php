<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Events\AfterSheet;


class Sp2dDetail implements WithTitle, WithHeadings, ShouldAutoSize, WithEvents, FromArray
{
    public $sheetName;
    protected $details;

    public function __construct(String $sheetName, $details)
    {
        $this->sheetName = $sheetName;
        $this->details = $details;
    }

    public function title(): string
    {
        return $this->sheetName;
    }
    
    public function headings(): array
    {
        return ['nopd', 'masapajak', 'tahunpajak', 'idfasilitas', 'jumlahbayar'];
    }

    public function array(): array
    {
        return [
            ['NOPD', 'Masa Pajak', 'Tahun Pajak', 'ID Fasilitas', 'Jumlah Omzet']
        ];
    }

    public function registerEvents(): array
    {
        $comments = "Informasi kode fasilitas\n";
        foreach($this->details as $details){
            $comments .= $details->kdfasilitas." => ".$details->nama."\n";
        }
        return [
            AfterSheet::class => function(AfterSheet $event) use ($comments) {
                $event->sheet->getRowDimension("1")->setVisible(false);
                $event->sheet->getComment('D2')->setWidth("350px")->setHeight("700px")->getText()->createTextRun($comments);
                $event->sheet->getDelegate()->getStyle('A2:E2')->applyFromArray(['font'=>['bold'=>true]]);
            },
        ];
    }
}