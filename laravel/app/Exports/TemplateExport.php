<?php

namespace App\Exports;

use App\Exports\Sheets\Sp2dLaporan;
use App\Exports\Sheets\Sp2dDetail;
use App\Exports\Sheets\Sp2dPendukung;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TemplateExport implements WithMultipleSheets
{
    use Exportable;

    protected $pendukungs, $details;

    public function __construct($pendukungs, $details){
        $this->pendukungs = $pendukungs;
        $this->details = $details;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        $sheets['Detail'] = new Sp2dDetail('Detail', $this->details);
        $sheets['Pendukung'] = new Sp2dPendukung('Pendukung',$this->pendukungs);

        return $sheets;
    }

}
