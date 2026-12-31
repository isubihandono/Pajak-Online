<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class JenisPajak extends Model
{
    CONST BPHTB = 11;
    CONST PBB = 13;
    CONST PAT = 4;
    CONST PBBKB = 3;
    protected $table = 'TBL_REF_JENIS_PAJAK';
    protected $primaryKey = 'jenispajakid';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    static $listJenisPajak = [
            'hotel' => array(
                'name' => 'Pajak Hotel',
                'type' => 'SP2D',
                'id' => '05',
                'koderef' => '05',
                'jenispajakid' => 5,
            ),
            'restoran' => array(
                'name' => 'Pajak Restoran',
                'type' => 'SP2D',
                'id' => '06',
                'koderef' => '06',
                'jenispajakid' => '6'
            ),
            'hiburan' => array(
                'name' => 'Pajak Hiburan',
                'type' => 'SP2D',
                'id' => '07',
                'koderef' => '07',
                'jenispajakid' => '7'
            ),
            'pbbkb' => array(
                'name' => 'PBBKB',
                'type' => 'SP2D',
                'id' => '03',
                'koderef' => '03',
                'jenispajakid' => '3'
            ),
            'parkir' => array(
                'name' => 'Pajak Parkir',
                'type' => 'SP2D',
                'id' => '11',
                'koderef' => '10',
                'jenispajakid' => '10'
            ),
            'reklame' => array(
                'type' => 'Reklame',
                'name' => 'Pajak Reklame',
                'jenispajakid' => '8'
            ),
            'pat' => array(
                'type' => 'Pat',
                'name' => 'Pajak Air Tanah',
                'jenispajakid' => '4'
            ),
        ];

    public function persyaratans()
    {
        return $this->hasMany('App\Model\Persyaratan', 'jenispersyaratan', 'jenispajakid');
    }

    public static function allowed($column = '*')
    {
        return static::select($column)->whereNotIn('jenispajakid', static::notAllowed());
    }

    public static function notAllowed()
    {
        return [2, 11, 12];
    }

    public static function sp2d()
    {
        return [3, 5, 6, 7, 9, 10];
    }

    public static function listSp2d($namaPajak = null){
        $list = [];
        foreach (self::$listJenisPajak as $key => $jenisPajak ){
            if (isset($jenisPajak['type']) && $jenisPajak['type'] === 'SP2D'){
                $list[$key] = $jenisPajak;
            }
        }

        if ($namaPajak && isset($list[$namaPajak])){
            return $list[$namaPajak];
        }

        return $list;
    }

    public static function listskpd($namaPajak = null){

        $list = self::$listJenisPajak;

        if ($namaPajak && isset($list[$namaPajak])){
            return $list[$namaPajak];
        }

        return $list;
    }

    public static function listAll($namaPajak = null){

        $list = self::$listJenisPajak;

        $list['pbb'] = array(
                'type' => 'Pbb',
                'name' => 'Pajak Bumi dan Bangunan',
                'jenispajakid' => '13'
        );

        if ($namaPajak && isset($list[$namaPajak])){
            return $list[$namaPajak];
        }

        return $list;
    }

    public static function virtualAccount($namaPajak = null){
        return array_merge( ['pbbkb' => [
                'name' => 'PBB-KB',
                'type' => 'SP2D',
                'id' => '03',
                'koderef' => '03',
                'jenispajakid' => '3' ],
            'bphtb' => [
                'name' => 'BPHTB',
                'type' => 'BPHTB',
                'id' => '11',
                'koderef' => '11',
                'jenispajakid' => '11' ] ], self::listAll($namaPajak));
    }
}
