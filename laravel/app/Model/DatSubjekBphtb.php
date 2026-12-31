<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatSubjekBphtb extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_SUBJEK_BPHTB';

    public $timestamps = false;

    protected $primaryKey = 'id_subjek_bphtb';

    protected $guarded = [];

    public function objek()
    {
        return $this->hasOne(\App\Models\DatObjek::class, 'id_nopd', 'id_nopd');
    }

    public function subjek()
    {
        return $this->hasOne(\App\Model\DatSubjek::class, 'id_npwpd', 'id_npwpd');
    }
}
