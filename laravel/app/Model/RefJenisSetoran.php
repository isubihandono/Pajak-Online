<?php

namespace App\model;

use Illuminate\Database\Eloquent\Model;

class RefJenisSetoran extends Model
{
    protected $table = 'TBL_REF_JENIS_SETORAN';
	protected $primaryKey = 'jenissetoranid';
    public $timestamps = false;

    public static function findByJenisPajak($jenispajakid){
        return self::where('jenispajakid', $jenispajakid)->get();
    }

    public function getJenisSetoranIdentifier(){
        return $this->jenissetoran.'-'.$this->jenissetoranid;
    }
}
