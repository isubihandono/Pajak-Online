<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class KategoriSurat extends Model
{
    protected $table = 'k_ref_kategori_surat';
    protected $primaryKey = 'kategori_surat_id';
    public $timestamps = false;

    protected $guarded = [];
}
