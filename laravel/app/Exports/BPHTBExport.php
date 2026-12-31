<?php

namespace App\Exports;

use App\Model\BPHTB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Auth;
use DB;

class BPHTBExport implements FromView, ShouldAutoSize, WithColumnFormatting, WithEvents
{
	use Exportable;

    public function __construct(string $type = null, string $status = 'all')
    {
        $this->type = $type;
        $this->status = $status;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
    	$user = Auth::User();
    	if ($this->type == 'ppat') {
    		if ($this->status == 'all') {
        		$bphtbs = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->orderBy('tgl_rekam', 'desc')->get();
    		} else {
        		$bphtbs = BPHTB::where(DB::raw("TRIM(sspd_input)"),'PPAT')->where('ppat', $user->userid)->where('status', $this->status)->orderBy('tgl_rekam', 'desc')->get();
    		}
    	} else if ($this->type == 'petugas') {
    		$kantor = $user->kantor;
    		if ($this->status == 'all') {
        		$bphtbs = BPHTB::where('kdpropinsiop', 31)->where('kddati2op', $kantor->kd_dati2)->where('kdkecamatanop', $kantor->kd_kecamatan)->orderBy('tgl_rekam', 'desc')->get();
    		} else {
        		$bphtbs = BPHTB::where('kdpropinsiop', 31)->where('kddati2op', $kantor->kd_dati2)->where('kdkecamatanop', $kantor->kd_kecamatan)->where('status', $this->status)->orderBy('tgl_rekam', 'desc')->get();
    		}
    	}
		return view('excel.bphtb_laporan', compact('bphtbs'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $cellRange = 'A1:J1'; // All headers
                $event->sheet->getDelegate()->getStyle($cellRange)->applyFromArray(['font'=>['bold'=>true]]);
            },
        ];
    }

    public function columnFormats(): array
    {
        return [
            'G' => "#,##0_-",
            'H' => "#,##0_-",
        ];
    }
}
