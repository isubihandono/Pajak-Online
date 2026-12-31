<?php

namespace App\Exports\Sheets;

use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Events\AfterSheet;

class PbbkbDetail implements WithTitle, WithHeadings, ShouldAutoSize, WithEvents, FromArray
{
    public $sheetName;
    protected $details;
    protected $pbbkbjenispajak;

    public function __construct(String $sheetName, $details, $pbbkbjenispajak)
    {
        $this->sheetName = $sheetName;
        $this->details = $details;
        $this->pbbkbjenispajak = $pbbkbjenispajak;
    }

    public function title(): string
    {
        return $this->sheetName;
    }

    public function headings(): array
    {
        return ['nopd', 'masapajak', 'tahunpajak', 'idjenispbbkb', 'idfasilitas', 'volume', 'dpp', 'pbbkb'];
    }

    public function array(): array
    {
        return [
            ['NOPD', 'Masa Pajak', 'Tahun Pajak', 'id jenis pajak', 'ID Fasilitas', 'Volume', 'Dpp']
        ];
    }

    public function registerEvents(): array
    {
        $comments = "Informasi kode fasilitas\n";
        $comments2 = "Info kode jenis pajak\n";

        foreach($this->details as $details) {
            $comments  .= $details->kdfasilitas." => ".$details->nama."\n";
        }
        foreach($this->pbbkbjenispajak as $pbbkbjenispajak) {
            $comments2 .= $pbbkbjenispajak->id." => ".$pbbkbjenispajak->deskripsi."\n";
        }

        return [
            AfterSheet::class => function(AfterSheet $event) use ($comments, $comments2) {
                $event->sheet->getRowDimension("1")->setVisible(false);
                $event->sheet->getComment('D2')->setWidth("350px")->setHeight("700px")->getText()->createTextRun($comments2);
                $event->sheet->getComment('E2')->setWidth("350px")->setHeight("700px")->getText()->createTextRun($comments);
                $event->sheet->getDelegate()->getStyle('A2:H2')->applyFromArray(['font'=>['bold'=>true]]);
            },
        ];
    }
}
