<?php

namespace App\Exports;

use App\Exports\Sheets\Sp2dLaporan;
use App\Exports\Sheets\Sp2dDetail;
use App\Exports\Sheets\PbbkbDetail;
use App\Exports\Sheets\Sp2dPendukung;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class PbbkbExport implements WithMultipleSheets
{
    use Exportable;

    protected $pendukungs, $details, $pbbkbjenispajak;

    public function __construct($pendukungs, $details, $pbbkbjenispajak){
        $this->pendukungs = $pendukungs;
        $this->details = $details;
        $this->pbbkbjenispajak = $pbbkbjenispajak;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        $sheets['Detail'] = new PbbkbDetail('Detail', $this->details, $this->pbbkbjenispajak);
        $sheets['Pendukung'] = new Sp2dPendukung('Pendukung', $this->pendukungs);

        return $sheets;
    }

}
