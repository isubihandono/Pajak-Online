<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class DatLhpBphtb extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_LHP_BPHTB';

    public $timestamps = false;

    protected $primaryKey = 'id_lhp_bphtb';

    protected $guarded = [];

    public function getAphbAwalAttribute()
    {
        return $this->id_aphb == '11001001' ? $this->nilai_aphb : 0;
    }

    public function getAphbAkhirAttribute()
    {
        return $this->id_aphb == '11001002' ? $this->nilai_aphb : 0;
    }
    public function pengenaanLhpSspd()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_pengenaan_sspd');
    }
    public function nilaiTransaksi()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_nilai_transaksi');
    }

    public function aphb()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_aphb');
    }

    public function jenisNjop()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_jenis_njop');
    }

    public function pengenaanSspd()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_pengenaan_sspd');
    }

    public function jenisSetoran()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_jenis_setoran');
    }

    public function transaksiLelang()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_transaksi_lelang');
    }

    public function pegawai()
    {
        return $this->hasOne(\App\Model\RefPegawai::class, 'nip', 'nip_approval_verifikasi');
    }

    public function pegawaiVerifikasi()
    {
        return $this->hasOne(\App\Model\RefPegawai::class, 'nip', 'nip_verifikasi');
    }

    public function pegawaiEsign()
    {
        return $this->hasOne(\App\Model\RefPegawai::class, 'nip', 'nip_esign_verifikasi');
    }

    public function esignSspd()
    {
        return $this->hasOne(\App\Model\DatPegawai::class, 'nip', 'nip_esign_verifikasi');
    }

    public function objek()
    {
        return $this->hasOne(\App\Model\DatObjek::class, 'id_nopd', 'id_nopd');
    }

    public function pelayanan()
    {
        return $this->hasOne(\App\Model\DatPelayanan::class, 'id_pelayanan', 'id_pelayanan');
    }

    public static function cekValidasiSspd($id_pelayanan)
    {
        // $query = DatDokumen::whereRaw("ID_PELAYANAN_PROSES =
        // (
        //     SELECT B.ID_PELAYANAN_PROSES FROM DAT_PELAYANAN A
        //     LEFT JOIN DAT_PELAYANAN_PROSES B ON A.ID_PELAYANAN = B.ID_PELAYANAN
        //     LEFT JOIN DAT_DOKUMEN D ON D.ID_PELAYANAN_PROSES = B.ID_PELAYANAN_PROSES
        //         WHERE A.ID_PELAYANAN = '$id_pelayanan' AND URUTAN = (SELECT COUNT(*) FROM DAT_PELAYANAN_PROSES C WHERE C.ID_PELAYANAN = A.ID_PELAYANAN)
        // )")->first();
        $query = DatPelayanan::whereRaw('id_pelayanan =' . $id_pelayanan)->first();
        return $query;
    }

    public function jenisKeringanan()
    {
        return $this->hasOne(\App\Model\RefParam::class, 'id_param', 'id_jenis_keringanan');
    }
}