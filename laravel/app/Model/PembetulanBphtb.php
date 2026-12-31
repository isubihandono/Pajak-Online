<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class PembetulanBphtb extends Model
{
    protected $table = 'TBL_D_PEMBETULAN_BPHTB';
    protected $primaryKey = 'id';
    public $timestamps = false;

    const STATUS_BELUM_BUAT_KODEBAYAR = 0;
    const STATUS_SUDAH_BUAT_KODEBAYAR = 1;
    const STATUS_SUDAH_BAYAR = 2;
    const STATUS_KIRIM_BERKAS = 3;
    const STATUS_SELESAI = 4;

    const ID_JENIS_PELAYANAN_DETAIL_PEMBETULAN = '1100200';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    public static function statusPembetulan($status){
        $listStatus =  [
            self::STATUS_BELUM_BUAT_KODEBAYAR => 'SSPD KURANG BAYAR',
            self::STATUS_SUDAH_BUAT_KODEBAYAR => 'SSPD MENUNGGU PEMBAYARAN',
            self::STATUS_SUDAH_BAYAR => 'PEMBAYARAN SSPD DITERIMA',
            self::STATUS_KIRIM_BERKAS => 'DOKUMEN TELAH DITERIMA MENUNGGU VERIFIKASI PETUGAS',
            self::STATUS_SELESAI => 'SSPD TERVERIFIKASI'
         ];

        if (isset($listStatus[$status])){
            return $listStatus[$status];
        }

        return $listStatus;
    }

    public static function getNilaiKurangBayar($toArray, $infoLhp = false){
        $nilaiKurangBayar = 0;
        $isNormal = empty($toArray['is_pengurangan']) && empty($toArray['is_pembebasan']) && !empty($toArray['id_nopd']) && $toArray['id_jenis_objek'] == 1;
        if ($isNormal && $toArray['id_status_sspd'] == 9 && empty($toArray['id_lhp_formil']) && $toArray['id_status'] != 90025015){
            // $tmp = TmpRegDetail::where('id_nopd', $toArray['id_nopd'])->first();
            $tmp = TmpRegDetail::where('id_nopd', $toArray['id_nopd'])->orderByRaw('to_number(no_pelayanan) desc')->first();
            if(isset($tmp['no_pelayanan'])){
                $datPelayanan = DatPelayanan::with('lhpbphtb')->where('no_pelayanan', $tmp['no_pelayanan'])
                    ->where('id_status', DatPelayanan::STATUS_SELESAI)
                    ->first();
                if ($datPelayanan && $datPelayanan->lhpbphtb){
                    $lhpBphtb = $datPelayanan->lhpbphtb;
                    $pembayaran_stpd = DB::connection('coretax')
                    ->table('DAT_PELAYANAN A')
                    ->join('DAT_PENAGIHAN B', 'B.ID_PELAYANAN', '=', 'A.ID_PELAYANAN')
                    ->join('DAT_STPD C', 'C.ID_PENAGIHAN', '=', 'B.ID_PENAGIHAN')
                    ->join('DAT_PEMBAYARAN D', 'D.ID_STPD', '=', 'C.ID_STPD')
                    ->where('A.NO_PELAYANAN', '=', $tmp['no_pelayanan'])
                    ->first();

                    if(!empty($pembayaran_stpd)) {
                        $nilai_kurang_bayar = $lhpBphtb->nilai_kurang_bayar + $lhpBphtb->denda_kurang_bayar +
                        $lhpBphtb->sanksi_kurang_bayar + $lhpBphtb->bunga_kurang_bayar;
                        
                        $existingData = PembetulanBphtb::where('id_nopd', $toArray['id_nopd'])->first();
                        if(empty($existingData)) {
                            $user = Auth::User();

                            $pembetulanAktif = new PembetulanBphtb([
                                'id_nopd' => $toArray['id_nopd'],
                                'jumlah_kurang_bayar' => $pembayaran_stpd->total,
                                'status' => PembetulanBphtb::STATUS_SUDAH_BAYAR,
                                'kodebayar' => $pembayaran_stpd->kd_pengesahan,
                            ]);

                            if (self::isUserPpat()){
                                $pembetulanAktif->user_id_ppat = $user->userid;
                            } else {
                                $pembetulanAktif->user_id = $user->userid;
                            }
                            $pembetulanAktif->save();
                        }
                    } else {
                        $nilai_kurang_bayar = $lhpBphtb->nilai_kurang_bayar + $lhpBphtb->denda_kurang_bayar +
                            $lhpBphtb->sanksi_kurang_bayar + $lhpBphtb->bunga_kurang_bayar;
                    }
                    if ($nilai_kurang_bayar > 0){

                        $queryBelumPembetulan = DatPelayanan::whereHas('pelayananDetail',function ( $query) use ($toArray) {
                                $query->where('id_nopd',  $toArray['id_nopd']);
                            })
                            ->where('id_jenis_pelayanan_det', self::ID_JENIS_PELAYANAN_DETAIL_PEMBETULAN)
                            ->where('id_status', DatPelayanan::STATUS_SELESAI);

                        $pembetulanAktif = self::getPembetulanAktif($toArray['id_nopd']);

                        // bukan pembetulan yang sedang aktif
                        if ($pembetulanAktif && !empty($pembetulanAktif->no_pelayanan)){
                            $queryBelumPembetulan = $queryBelumPembetulan->where('no_pelayanan', '!=',  $pembetulanAktif->no_pelayanan);
                        }

                        // sudah ada pembetulan manual dr coretax
                        if ($queryBelumPembetulan->count() > 0){
                            return 0;
                        }

                        if (!$infoLhp) return $nilai_kurang_bayar;

                        $status = self::getStatusPembetulan($pembetulanAktif);
                        $path = 'wp';
                        $path = (Auth::User() instanceof \App\Model\PPAT) ? 'ppat'  : 'wp';

                        if($status == PembetulanBphtb::STATUS_KIRIM_BERKAS){
                            $pelayanan = DatPelayanan::where('no_pelayanan', $pembetulanAktif->no_pelayanan)->first();
                            if ($status != PembetulanBphtb::STATUS_SELESAI && $pelayanan->id_status == DatPelayanan::STATUS_SELESAI){
                                $status = PembetulanBphtb::STATUS_SELESAI;
                                $pembetulanAktif->update([
                                    'status' => PembetulanBphtb::STATUS_SELESAI
                                ]);
                            }
                        }

                        return (object) [
                            'nilai' => $nilai_kurang_bayar,
                            'lhp' => $lhpBphtb,
                            'pelayanan' => $datPelayanan,
                            'pembetulanAktif' => $pembetulanAktif,
                            'status' => self::statusPembetulan($status),
                            'isSelesai' => $status == self::STATUS_SELESAI,
                            'path' => $path
                        ];
                    }

                }
            }
        } elseif(isset($toArray['id_lhp_formil']) || isset($toArray['id_status']) && $toArray['id_status'] == 90025015) {
            // $tmp = TmpRegDetail::where('id_nopd', $toArray['id_nopd'])->first();
            $tmp = TmpRegDetail::where('id_nopd', $toArray['id_nopd'])->orderByRaw('to_number(no_pelayanan) desc')->first();
            if(isset($tmp['no_pelayanan'])){
                $datPelayanan = DatPelayanan::with('lhpbphtb')->where('no_pelayanan', $tmp['no_pelayanan'])
                    ->where('id_status', 90025015)
                    ->first();
                if ($datPelayanan && $datPelayanan->lhpbphtb){
                    $lhpBphtb = $datPelayanan->lhpbphtb;
                    $pembayaran_stpd = DB::connection('coretax')
                    ->table('DAT_PELAYANAN A')
                    ->join('DAT_PENAGIHAN B', 'B.ID_PELAYANAN', '=', 'A.ID_PELAYANAN')
                    ->join('DAT_STPD C', 'C.ID_PENAGIHAN', '=', 'B.ID_PENAGIHAN')
                    ->join('DAT_PEMBAYARAN D', 'D.ID_STPD', '=', 'C.ID_STPD')
                    ->where('A.NO_PELAYANAN', '=', $tmp['no_pelayanan'])
                    ->first();

                    if(!empty($pembayaran_stpd)) {
                        $nilai_kurang_bayar = $lhpBphtb->nilai_kurang_bayar + $lhpBphtb->denda_kurang_bayar +
                        $lhpBphtb->sanksi_kurang_bayar + $lhpBphtb->bunga_kurang_bayar;
                        
                        $existingData = PembetulanBphtb::where('id_nopd', $toArray['id_nopd'])->first();
                        if(empty($existingData)) {
                            $user = Auth::User();

                            $pembetulanAktif = new PembetulanBphtb([
                                'id_nopd' => $toArray['id_nopd'],
                                'jumlah_kurang_bayar' => $pembayaran_stpd->total,
                                'status' => PembetulanBphtb::STATUS_SUDAH_BAYAR,
                                'kodebayar' => $pembayaran_stpd->kd_pengesahan,
                            ]);

                            if (self::isUserPpat()){
                                $pembetulanAktif->user_id_ppat = $user->userid;
                            } else {
                                $pembetulanAktif->user_id = $user->userid;
                            }
                            $pembetulanAktif->save();
                        }
                    } else {
                        $nilai_kurang_bayar = $lhpBphtb->nilai_kurang_bayar + $lhpBphtb->denda_kurang_bayar +
                            $lhpBphtb->sanksi_kurang_bayar + $lhpBphtb->bunga_kurang_bayar;
                    }
                    if ($nilai_kurang_bayar > 0){

                        $queryBelumPembetulan = DatPelayanan::whereHas('pelayananDetail',function ( $query) use ($toArray) {
                                $query->where('id_nopd',  $toArray['id_nopd']);
                            })
                            ->where('id_jenis_pelayanan_det', self::ID_JENIS_PELAYANAN_DETAIL_PEMBETULAN)
                            ->where('id_status', 90025015);

                        $pembetulanAktif = self::getPembetulanAktif($toArray['id_nopd']);

                        // bukan pembetulan yang sedang aktif
                        if ($pembetulanAktif && !empty($pembetulanAktif->no_pelayanan)){
                            $queryBelumPembetulan = $queryBelumPembetulan->where('no_pelayanan', '!=',  $pembetulanAktif->no_pelayanan);
                        }

                        // sudah ada pembetulan manual dr coretax
                        if ($queryBelumPembetulan->count() > 0){
                            return 0;
                        }

                        if (!$infoLhp) return $nilai_kurang_bayar;

                        $status = self::getStatusPembetulan($pembetulanAktif);
                        $path = 'wp';
                        $path = (Auth::User() instanceof \App\Model\PPAT) ? 'ppat'  : 'wp';

                        if($status == PembetulanBphtb::STATUS_KIRIM_BERKAS){
                            $pelayanan = DatPelayanan::where('no_pelayanan', $pembetulanAktif->no_pelayanan)->first();
                            if ($status != PembetulanBphtb::STATUS_SELESAI && $pelayanan->id_status == DatPelayanan::STATUS_SELESAI){
                                $status = PembetulanBphtb::STATUS_SELESAI;
                                $pembetulanAktif->update([
                                    'status' => PembetulanBphtb::STATUS_SELESAI
                                ]);
                            }
                        }

                        return (object) [
                            'nilai' => $nilai_kurang_bayar,
                            'lhp' => $lhpBphtb,
                            'pelayanan' => $datPelayanan,
                            'pembetulanAktif' => $pembetulanAktif,
                            'status' => self::statusPembetulan($status),
                            'isSelesai' => $status == self::STATUS_SELESAI,
                            'path' => $path
                        ];
                    }

                }
            }
        }

        return $nilaiKurangBayar;
    }

    public static function getPembetulanAktif($id_nopd){
        $user = Auth::User();
        $query = self::where('id_nopd', $id_nopd);
        if ($user instanceof \App\Model\PPAT){
            $query = $query->where('user_id_ppat', $user->userid);
        } else {
            $query = $query->where('user_id', $user->userid);
        }

        return $query->orderBy('created_at')->first();
    }

    public static function getStatusPembetulan($pembetulanAktif){
        if ($pembetulanAktif === null){
            return self::STATUS_BELUM_BUAT_KODEBAYAR;
        }

        return $pembetulanAktif->status;
    }

    public static function isUserPpat(){
        if (Auth::user() instanceof \App\Model\PPAT){
            return true;
        }

        return false;
    }
}
