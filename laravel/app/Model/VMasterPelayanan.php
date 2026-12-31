<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class VMasterPelayanan extends Model
{
    protected $table = 'V_TBL_MASTER_PELAYANAN';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public function kantor()
    {
        return $this->belongsTo('App\Model\Kantor','kantorid','id');
    }

}
