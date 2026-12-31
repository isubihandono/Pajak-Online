<?php

namespace App\Helpers;

use App\Model\RegEsppt;
use App\Model\CetakESpptD;

use Illuminate\Support\Facades\DB;

trait RiwayatUnduhanEsppt{

    protected $_tahunVersiLama = 2020;

    protected function _getRiwayatEsppt($riwayatEsppt, $listVersiCetakan = []){
        $result = [];
        foreach ($riwayatEsppt as $idx => $esppt){
            $temp = new RegEsppt;
            $temp->rn = $idx+1;
            $temp->nop = $esppt->nop;
            $temp->thn_pajak = $esppt->thn_pajak;
            $temp->tgl_kirim = $esppt->tgl_kirim;

            $dataCetakan = [ 'nop' => $esppt->nop, 'thn_pajak' => $esppt->thn_pajak];
            if ($esppt->thn_pajak > $this->_tahunVersiLama){
                $key = implode('_', $dataCetakan);
                if (isset($listVersiCetakan[$key])){
                    $dataCetakan['versi_cetakan'] = $listVersiCetakan[$key];
                }
            }
            $temp->encrypted_nop_thn_pajak = encrypt($dataCetakan);
            $temp->link_download = url("/esppt/download_esppt/") ."/" .$temp->encrypted_nop_thn_pajak;

            $result[] = $temp;
        }

        return $result;
    }

    protected function _getConditionVersiCetakan($riwayatEsppt){
        $result = [];
        foreach ($riwayatEsppt as $esppt){
            if ($esppt->thn_pajak > $this->_tahunVersiLama){
                $data = ['nop' => trim($esppt->nop), 'thn_pajak' => trim($esppt->thn_pajak)];
                $index = implode('_', $data);
                $result[$index] = $data;
            }
        }

        return $result;
    }

    protected function _getVersiCetakan($list){
         // return directly on empty
         if (count($list) < 1){
            return [];
        }
        
        $versiCetakan = CetakESpptD::select('nop', 'thn_pajak', DB::raw('MAX(versi_cetakan) as cetakan'));
        foreach ($list as $dataSppt){
            $versiCetakan->orWhere(function($query) use ($dataSppt) {
                $query->where('nop', $dataSppt['nop'])
                    ->where('thn_pajak',$dataSppt['thn_pajak']);
            });
        }
        $hasil = $versiCetakan->groupBy('NOP','THN_PAJAK')->get();

        $result = [];
        foreach ($hasil as $esppt){
            $data = ['nop' => trim($esppt->nop), 'thn_pajak' => trim($esppt->thn_pajak)];
            $index = implode('_', $data);
            $result[$index] = $esppt->cetakan;
        }

        return $result;
    }
}
