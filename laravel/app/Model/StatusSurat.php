<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StatusSurat extends Model
{
    // protected $connection = 'tsd';
    protected $table = 'k_ref_status_surat_keluar';
    protected $primaryKey = 'status_surat_id';
    public $timestamps = false;

    const MENUNGGU_APPROVAL_PEMARAF = 1;
    const REJECT_DARI_PEMARAF = 2;
    const MENUNGGU_APPROVAL_KAUNIT = 3;
    const REJECT_DARI_KAUNIT = 4;
    const DITANDATANGANI_KAUNIT = 5;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];
}
