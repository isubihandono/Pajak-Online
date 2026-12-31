<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DokumenPendukung extends Model
{
    protected $table = 'TBL_D_DOKUMEN_PENDUKUNG';
    protected $primaryKey = 'dokumenpendukungid';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function pelayanan() {
        return $this->belongsTo('App\Model\Pelayanan', 'jenispelayananid');
    }

}
