<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatPembayaran extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PEMBAYARAN';

    public $timestamps = false;

    protected $primaryKey = 'id_bayar';

    protected $guarded = [];

    public function jenisPajak()
    {
        return $this->hasOne(\App\Models\RefJenisPajak::class, 'id_jenis_pajak', 'id_jenis_pajak');
    }

    public function subjek()
    {
        return $this->hasOne(\App\Models\DatSubjek::class, 'id_npwpd', 'id_npwpd');
    }

    public function objek()
    {
        return $this->hasOne(\App\Models\DatObjek::class, 'id_nopd', 'id_nopd');
    }

    public function ketetapan()
    {
        return $this->hasOne(\App\Models\DatKetetapan::class, 'id_ketetapan', 'id_ketetapan');
    }

    public function jenisPembayaran()
    {
        return $this->hasOne(\App\Models\RefJenisPembayaran::class, 'id_jns_pembayaran', 'id_jenis_pembayaran');
    }

    public function jenisPembayaranDet()
    {
        return $this->hasOne(\App\Models\RefJenisPembayaranDetail::class, 'id_jns_pembayaran_det', 'id_jenis_pembayaran_det');
    }

    public function unit()
    {
        return $this->hasOne(\App\Models\RefUnit::class, 'id_unit', 'id_unit');
    }

    public function lhpBphtb()
    {
        return $this->hasOne(\App\Models\DatLhpBphtb::class, 'id_nopd', 'id_nopd')->orderBy('id_lhp_bphtb', 'DESC');
    }

    public static function savePembayaranNihil($data, $datPembayaran = null)
    {

        if (!empty($datPembayaran)) {
            $pembayaran = DatPembayaran::find($datPembayaran->id_bayar);
        } else {
            $pembayaran = new DatPembayaran();
            $pembayaran->tahun_pajak = date('Y');
            $pembayaran->tgl_pembayaran = $data["tgl_pembayaran"];
        }

        $pembayaran->id_jenis_pajak = $data["id_jenis_pajak"];
        $pembayaran->id_npwpd =  $data["id_npwpd"];
        $pembayaran->id_nopd =  $data["id_nopd"];
        $pembayaran->kd_pengesahan =  $data["kd_pengesahan"];
        $pembayaran->npwpd =  $data["npwpd"];
        $pembayaran->nopd =  $data["nopd"];
        $pembayaran->nama_wp =  $data["nama_wp"];
        $pembayaran->alamat_wp =  $data["alamat_wp"];
        $pembayaran->jml_yg_dibayar = 0;
        $pembayaran->jml_pokok = 0;
        $pembayaran->jml_sanksi = 0;
        $pembayaran->jml_denda = 0;
        $pembayaran->jml_bunga = 0;
        $pembayaran->nip_petugas = \Auth::user()->nip_pegawai;
        // $pembayaran->id_status = $data->id_status;

        return  $pembayaran->save();
    }
}
