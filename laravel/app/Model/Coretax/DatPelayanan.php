<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPelayanan extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan';

    protected $guarded = [];

    protected $dateFormat = 'Y-m-d';

    const STATUS_SELESAI = '90025005';
    const STATUS_DITOLAK = '90025014';
    const STATUS_AKTIF = '90025001';
    const STATUS_DIBATALKAN = '90025003';

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     **/
    public function jenisPajak()
    {
        return $this->hasOne(\App\Model\RefJenisPajak::class, 'id_jenis_pajak', 'id_jenis_pajak');
    }

    public function jenisPelayanan()
    {
        return $this->hasOne(\App\Model\RefJenisPelayanan::class, 'id_jns_pelayanan', 'id_jenis_pelayanan');
    }

    public function jenisPelayananDetail()
    {
        return $this->hasOne(\App\Model\RefJenisPelayananDetail::class, 'id_jns_pelayanan_det', 'id_jenis_pelayanan_det');
    }

    public function pelayananDetail()
    {
        return $this->hasOne(DatPelayananDetail::class, 'id_pelayanan', 'id_pelayanan');
    }

    public function refStatus()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_status');
    }

    public function getTahapan()
    {
        $result='';
        $tahapan=\App\Model\DatPelayananProses::where([['id_pelayanan', '=', $this->id_pelayanan], ['status_aktif', '=', 1]])->first();
        if($tahapan){
            $result=$tahapan->deskripsi_sop;
        }
        return $result;
    }

    public static function getDurasi($tanggal,$jenis_pajak,$jenis_pelayanan_det) {
        $row=\App\Model\RefTemplatePelayanan::select(\DB::raw("SUM(DURASI) DURASI"))->whereRaw("ID_JNS_PELAYANAN_DET=$jenis_pelayanan_det AND ID_JENIS_PAJAK=$jenis_pajak")->first();
        if(!empty($row->durasi)){
            $durasi = date('d-m-Y', strtotime($tanggal . " +$row->durasi day"));
        }else{
            $durasi=$tanggal;
        }

        return $durasi;
    }

    public function jenisPelayananEmail()
    {
        return $this->hasOne(\App\Model\RefJenisPelayananCT::class, 'id_jns_pelayanan', 'id_jenis_pelayanan');
    }

    public function jenisPelayananDetailEmail()
    {
        return $this->hasOne(\App\Model\RefJenisPelayananDetailCT::class, 'id_jns_pelayanan_det', 'id_jenis_pelayanan_det');
    }

    public function lhpBphtb()
    {
        return $this->hasOne(\App\Model\DatLhpBphtb::class, 'id_pelayanan', 'id_pelayanan');
    }
}
