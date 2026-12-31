<?php

namespace App\Imports;

use App\Model\NopBulk;
use Maatwebsite\Excel\Concerns\ToModel;

class NopBulkImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new NopBulk([
            'ID' => $row[0],
            'UNIT_ID' => $row[1],
            'THN_PAJAK' =>$row[2],
            'KD_KELURAHAN' =>$row[3],
            'TARIF' =>$row[4],
            'VERSI_CETAKAN' =>$row[5],
            'NOP' =>$row[6],
            'INSERT_DATE' =>$row[7],
            'STATUS' =>$row[8],
            'PASSPHRASE' =>$row[9],
            'NIK' =>$row[10],
        ]);
    }
}
