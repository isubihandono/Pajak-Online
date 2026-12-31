<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class CetakESpptS extends Model
{
    protected $table = "S_CETAK_ESPPT";

    public $timestamps = false;

    const STATUS_ONPROGRESS = 0;
    const STATUS_BERHASIL = 1;
    const STATUS_GAGAL = 2;

    public static function listStatus($item = null)
    {
        $listStatus = [
            'On Progress',
            'Berhasil',
            'Gagal',
        ];

        if ($item !== null && isset($listStatus[$item]))
            return $listStatus[$item];

        return $listStatus;
    }

    public static function listSalinanStatus($item = null)
    {
        $listStatus = [
            'Belum TTE',
            'Behasil TTE',
        ];

        if ($item !== null && isset($listStatus[$item]))
            return $listStatus[$item];

        return $listStatus;
    }
}
