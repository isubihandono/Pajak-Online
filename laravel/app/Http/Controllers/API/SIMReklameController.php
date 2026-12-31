<?php

namespace App\Http\Controllers\API;

use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Mail\PelayananApproved;
use App\Mail\PelayananRejected;
use App\Model\DPelayananReklame;
use App\Model\DPelayananReklameBiro;
use Illuminate\Http\Request;
use App\Model\Petugas;
use App\Model\MSurat;
use App\Model\Penerima;
use App\Model\Pemaraf;
use App\Model\DSurat;
use App\Model\Kantor;
use App\Model\MasterPelayanan;
use App\Model\PelayananPetugas;
use App\Model\User;
use DB, File;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class SIMReklameController extends Controller
{
    public function esign_skpd_stpd_reklame(Request $request)
    {
        // Map Input
        $nip_ka_unit = $request->input('nip_ka_unit');
        $nama_ka_unit = $request->input('nama_ka_unit');
        $jabatan_ka_unit = $request->input('jabatan_ka_unit');
        $no_skpd = $request->input('no_skpd');
        $nopd = $request->input('nopd');
        $awal_pasang_reklame = $request->input('awal_pasang');
        $akhir_pasang_reklame = $request->input('akhir_pasang');
        $tahun_pajak = $request->input('tahun_pajak');
        $nip_pembuat = $request->input('nip_pembuat');
        $nama_pemilik_reklame = $request->input('nama_pemilik_reklame');
        $alamat_pemilik_reklame = $request->input('alamat_pemilik_reklame');
        $perihal_surat = $request->input('perihal_surat');
        $jumlah_tagihan = $request->input('jumlah_tagihan');
        $nama_pemaraf_penetapan_1 = $request->input('nama_pemaraf_penetapan_1');
        $nip_pemaraf_penetapan_1 = $request->input('nip_pemaraf_penetapan_1');
        $nama_pemaraf_penetapan_2 = $request->input('nama_pemaraf_penetapan_2');
        $nip_pemaraf_penetapan_2 = $request->input('nip_pemaraf_penetapan_2');
        $file = $request->file('file');

        // Get kantor id pembuat surat
        $pembuat_surat = Petugas::where('username', $nip_pembuat)->first();

        // Save file
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $file_name = "EDokumen_Bapenda_$no_skpd" . "_" . date("dmyhis") . ".pdf";
        $file_path = "$pajakonlinefiles/suratkeluar/$nip_ka_unit/KEPUTUSAN/";
        $file->move($file_path,  $file_name);

        // Save Data Surat
        DB::beginTransaction();
        $msurat = new MSurat;
        $msurat->nip_pembuat_surat = $nip_pembuat;
        $msurat->username_pembuat_surat = $nip_pembuat; // For SIM R Username is same with NIP
        $msurat->kantorid = $pembuat_surat->kantorid;
        $msurat->kategori_surat_id = 9; // Keputusan
        $msurat->nomor_surat = $no_skpd;
        $msurat->tgl_surat = date('Y-m-d');
        $msurat->perihal_surat = $perihal_surat;
        $msurat->tipe_penerima_id = 2; // Wajib Pajak
        $msurat->username_ttde = $nip_ka_unit; // For SIM R Username is same with NIP
        $msurat->nip_ttde = $nip_ka_unit;
        $msurat->nama_ttde = $nama_ka_unit;
        $msurat->jenis_pajakid = 8; // Reklame
        $msurat->jabatan_ttde = $jabatan_ka_unit;
        $msurat->status_surat_id = 0; // Handler event observer update default value 0
        $msurat->posisi_ttd = 1;
        $msurat->bidangid = $pembuat_surat->bidangid;
        $msurat->nama_file = $file_name;
        $msurat->file_path = $file_path . $file_name;
        $msurat->sumber = "SIMR";

        if ($msurat->save()) {
            $dsurat = new DSurat;
            $dsurat->m_surat_id = $msurat->m_surat_id;
            $dsurat->nomor_ketetapan = $no_skpd;
            $dsurat->nopd = $nopd;
            $dsurat->masa_pajak = $awal_pasang_reklame . "-" . $akhir_pasang_reklame;
            $dsurat->tahun_pajak = $tahun_pajak;
            $dsurat->nilai_ketetapan = $jumlah_tagihan;
            $dsurat->jenis_pajak_id = 8;

            $penerima = new Penerima;
            $penerima->m_surat_id = $msurat->m_surat_id;
            $penerima->nama_kepada = $nama_pemilik_reklame;
            $penerima->alamat_kepada = $alamat_pemilik_reklame;

            $pemaraf1 = new Pemaraf;
            $pemaraf1->m_surat_id = $msurat->m_surat_id;
            $pemaraf1->username_pemaraf = $nip_pemaraf_penetapan_1; // For SIM R Username is same with NIP
            $pemaraf1->nip_pemaraf = $nip_pemaraf_penetapan_1;
            $pemaraf1->nama_pemaraf = $nama_pemaraf_penetapan_1;

            $pemaraf2 = new Pemaraf;
            $pemaraf2->m_surat_id = $msurat->m_surat_id;
            $pemaraf2->username_pemaraf = $nip_pemaraf_penetapan_2; // For SIM R Username is same with NIP
            $pemaraf2->nip_pemaraf = $nip_pemaraf_penetapan_2;
            $pemaraf2->nama_pemaraf = $nama_pemaraf_penetapan_2;

            $msurat->status_surat_id = 1; //Menunggu approval pemaraf
        }

        if ($msurat->save() && $dsurat->save() && $penerima->save() && $pemaraf1->save() && $pemaraf2->save()) {
            DB::commit();
            return response()->json([
                "status" => true,
                "message" => "Succes",
                "path_skpd" => $file_path . $file_name
            ], 200);
        } else {
            DB::rollback();
            Log::info("esign_skpd_reklame", array('data' => $request->input()));
            unlink($file_path . $file_name);

            return response()->json([
                "status" => false,
                "message" => "failed when save surat to database"
            ], 400);
        }
    }

    public function get_skpd_file(Request $request)
    {
        $file_path = $request->input('file_path');
        $file_name = $request->input('file_name');

        if (File::exists($file_path)) {
            return response()->file($file_path, [
                "Content-Disposition" => "inline; filename=$file_name.pdf"
            ]);
        } else {
            return response('File tidak ditemukan', 404);
        }
    }

    public function esign_ketetapan_reklame(Request $request)
    {
        Log::info("Esign reklame");
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $check_exist_ketetapan = MSurat::where('nomor_surat', $request->input('no_ketetapan'))->first();

            if (!empty($check_exist_ketetapan)) {
                throw new Exception("No ketetapan sudah terdaftar");
            }

            // Map Input
            $nip_ka_unit = $request->input('nip_ka_unit');
            $nama_ka_unit = $request->input('nama_ka_unit');
            $jabatan_ka_unit = $request->input('jabatan_ka_unit');
            $no_ketetapan = $request->input('no_ketetapan');
            $nopd = $request->input('nopd');
            $awal_pasang_reklame = $request->input('awal_pasang');
            $akhir_pasang_reklame = $request->input('akhir_pasang');
            $tahun_pajak = $request->input('tahun_pajak');
            $nip_pembuat = $request->input('nip_pembuat');
            $nama_pemilik_reklame = $request->input('nama_pemilik_reklame');
            $alamat_pemilik_reklame = $request->input('alamat_pemilik_reklame');
            $perihal_surat = $request->input('perihal_surat');
            $jumlah_tagihan = $request->input('jumlah_tagihan');
            $nama_pemaraf_penetapan_1 = $request->input('nama_pemaraf_penetapan_1');
            $nip_pemaraf_penetapan_1 = $request->input('nip_pemaraf_penetapan_1');
            $nama_pemaraf_penetapan_2 = $request->input('nama_pemaraf_penetapan_2');
            $nip_pemaraf_penetapan_2 = $request->input('nip_pemaraf_penetapan_2');
            $file = $request->file('file');
            $nodaftar = $request->input('nomordaftar');
            // return json_encode(substr($nodaftar, 9));

            if (Str::contains($nodaftar, 'POREKLAME')) {
                $check_exist_pelayanan = DPelayananReklame::where('id', substr($nodaftar, 9))->first();
            }

            if (Str::contains($nodaftar, 'POBIRO')) {
                $check_exist_pelayanan = DPelayananReklameBiro::where('id', substr($nodaftar, 6))->first();
            }

            if (((Str::contains($nodaftar, 'POREKLAME')) || (Str::contains($nodaftar, 'POBIRO'))) && (empty($check_exist_pelayanan))) {
                throw new Exception("Pelayanan tidak terdaftar");
            }


            // Get kantor id pembuat surat
            $pembuat_surat = Petugas::where('username', $nip_pembuat)->first();
            $user_tte = Petugas::where('username', $nip_ka_unit)->first();
            $pemaraf_tte = Petugas::where('username', $nip_pemaraf_penetapan_1)->first();


            if (empty($user_tte)) {
                throw new Exception("Ka Unit tidak terdaftar");
            }

            if (empty($nip_pemaraf_penetapan_1) || $nip_pemaraf_penetapan_1 == '-' || $nip_pemaraf_penetapan_1 == '0' || empty($pemaraf_tte)) {
                throw new Exception("Pemaraf tidak terdaftar");
            }

            // Save file
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $file_name = "EDokumen_Bapenda_$no_ketetapan" . "_" . date("dmyhis") . ".pdf";
            $file_name = preg_replace('/[\s\/]+/', '_', $file_name);

            // $file_path = "suratkeluar/$nip_ka_unit/KETETAPAN";
            $file_path = "suratkeluar/$user_tte->nik/KETETAPAN";

            // $file->move($file_path,  $file_name);

            if (!empty($file)) {
                $dokumen = $file;
                // $filename = str_replace('/', '_', $pendukung->dokumen) .'_'. $id_pelayanan . '.' . $dokumen->getClientOriginalExtension();
                $file_name = "EDokumen_Bapenda_$no_ketetapan" . "_" . date("dmyhis") . ".pdf";
                $file_name = preg_replace('/[\s\/]+/', '_', $file_name);
                $upload_hcp = $hcp->uploadHCPFileGlobal($file, $file_name, $file_path, '08');
                $filename = 'HCP://' . $file_name;
                Log::info("HCP RESPONSE ");
                Log::info($upload_hcp);
                if (!in_array($upload_hcp['code'], array('200', '201', '409'))) {
                    throw new Exception("gagal memproses dokumen ke HCP ");
                }
                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                // $dokumen->move($destination, $filename);

            } else {
                throw new Exception("Harap sertakan dokumen ketetapan");
            }

            // Save Data Surat
            $msurat = new MSurat;
            $msurat->nip_pembuat_surat = $nip_pembuat;
            $msurat->username_pembuat_surat = $nip_pembuat;
            $msurat->kantorid = $pembuat_surat->kantorid;
            $msurat->kategori_surat_id = 8;
            $msurat->nomor_surat = $no_ketetapan;
            $msurat->tgl_surat = date('Y-m-d');
            $msurat->perihal_surat = $perihal_surat;
            $msurat->tipe_penerima_id = 2;
            $msurat->username_ttde = $nip_ka_unit;
            // $msurat->nip_ttde = $nip_ka_unit; sementara utk dev
            $msurat->nip_ttde = $user_tte->nik;

            $msurat->nama_ttde = $nama_ka_unit;
            $msurat->jenis_pajakid = 8;
            $msurat->jabatan_ttde = $jabatan_ka_unit;
            $msurat->status_surat_id = 0;
            $msurat->posisi_ttd = 'terakhir';
            $msurat->bidangid = $pembuat_surat->bidangid;
            $msurat->nama_file = $file_name;
            $msurat->file_path = 'HCP://' . $file_path . '/08/' . $file_name;
            $msurat->sumber = "SIMR";

            if ($msurat->save()) {
                $get_user_pemaraf = Petugas::where('username', $nip_pemaraf_penetapan_1)->first();
                if (empty($get_user_pemaraf))
                    throw new Exception("Data Pemaraf tidak ditemukan");

                $dsurat = new DSurat;
                $dsurat->m_surat_id = $msurat->m_surat_id;
                $dsurat->nomor_ketetapan = $no_ketetapan;
                $dsurat->nopd = $nopd;
                $dsurat->masa_pajak = $awal_pasang_reklame . "-" . $akhir_pasang_reklame;
                $dsurat->tahun_pajak = $tahun_pajak;
                $dsurat->nilai_ketetapan = $jumlah_tagihan;
                $dsurat->jenis_pajak_id = 8;

                $penerima = new Penerima;
                $penerima->m_surat_id = $msurat->m_surat_id;
                $penerima->nama_kepada = $nama_pemilik_reklame;
                $penerima->alamat_kepada = empty($alamat_pemilik_reklame) ? '-' : $alamat_pemilik_reklame;

                $pemaraf1 = new Pemaraf;
                $pemaraf1->m_surat_id = $msurat->m_surat_id;
                $pemaraf1->username_pemaraf = $nip_pemaraf_penetapan_1;
                $pemaraf1->nip_pemaraf = $get_user_pemaraf->nik;
                $pemaraf1->nama_pemaraf = $nama_pemaraf_penetapan_1;

                if (!empty($nip_pemaraf_penetapan_2) && $nip_pemaraf_penetapan_2 != '-') {
                    $pemaraf2 = new Pemaraf;
                    $pemaraf2->m_surat_id = $msurat->m_surat_id;
                    $pemaraf2->username_pemaraf = $nip_pemaraf_penetapan_2;
                    $pemaraf2->nip_pemaraf = $nip_pemaraf_penetapan_2;
                    $pemaraf2->nama_pemaraf = $nama_pemaraf_penetapan_2;
                    $pemaraf2->save();
                }


                $msurat->status_surat_id = 1;

                if (Str::contains($nodaftar, 'POREKLAME')) {
                    $dpelayanan = DPelayananReklame::find(substr($nodaftar, 9));
                    $dpelayanan->simrproses = 1;
                    $dpelayanan->save();

                    $mpelayanan = MasterPelayanan::find($dpelayanan->idmpelayanan);

                    if ($mpelayanan->id_pelayanan == 25) {
                        $mpelayanan->nop = $nopd;
                    }

                    if (Str::contains($perihal_surat, 'KETETAPAN_STPD_REKLAME')) {
                        $mpelayanan->NO_STPD = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'KETETAPAN_REKLAME')) {
                        $mpelayanan->NO_KETETAPAN_BARU = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'BUKTI_PBK')) {
                        $mpelayanan->NO_PBK = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'SK_PEMBETULAN')) {
                        $mpelayanan->NO_SK_PEMBETULAN = $no_ketetapan;
                    }

                    $mpelayanan->save();
                }

                if (Str::contains($nodaftar, 'POBIRO')) {
                    $dpelayanan = DPelayananReklameBiro::find(substr($nodaftar, 6));
                    $dpelayanan->simrproses = 1;
                    $dpelayanan->save();

                    $mpelayanan = MasterPelayanan::find($dpelayanan->idmpelayanan);

                    if (Str::contains($perihal_surat, 'SKT_BIRO_REKLAME')) {
                        $mpelayanan->NO_KETETAPAN_BARU = $no_ketetapan;
                    }

                    $mpelayanan->save();
                }
            }

            if ($msurat->save() && $dsurat->save() && $penerima->save() && $pemaraf1->save()) {
                DB::commit();
                return response()->json([
                    "status" => true,
                    "message" => "Success",
                    "path_skpd" => $file_path . '/' . $file_name
                ], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::info("esign_skpd_reklame", array('data' => $request->input()));
            Log::info("gagal " . $e->getMessage());
            Log::info("gagal esign_skpd_reklame" . $e);
            // unlink($file_path.$file_name);

            return response()->json([
                "status" => false,
                "message" => $e->getMessage()
            ], 400);
        }
    }

    public function pembetulan_esign_reklame(Request $request)
    {
        Log::info("Pembetulan Esign reklame");
        DB::beginTransaction();
        try {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $check_exist_ketetapan = MSurat::where('nomor_surat', $request->input('no_ketetapan'))->first();

            if (!empty($check_exist_ketetapan)) {
                // throw new Exception("No ketetapan sudah terdaftar");
                Log::info("Move data to history");
                //Remove k_d_data_surat
                $d_surat = DSurat::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->first();
                $new_d_surat = $d_surat->replicate();
                $new_d_surat->d_surat_id = $d_surat->d_surat_id;
                $new_d_surat->setTable('k_d_data_surat_history')->save();
                DSurat::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->delete();

                $k_pemaraf = Pemaraf::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->first();
                $new_k_pemaraf = $k_pemaraf->replicate();
                $new_k_pemaraf->id = $k_pemaraf->id;
                $new_k_pemaraf->setTable('k_surat_pemaraf_history')->save();
                Pemaraf::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->delete();

                $k_penerima = Penerima::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->first();
                $new_k_penerima = $k_penerima->replicate();
                $new_k_penerima->id = $k_penerima->id;
                $new_k_penerima->setTable('k_surat_penerima_history')->save();
                Penerima::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->delete();

                $new_m_surat = $check_exist_ketetapan->replicate();
                $new_m_surat->m_surat_id = $check_exist_ketetapan->m_surat_id;
                $new_m_surat->setTable('k_m_data_surat_history')->save();
                MSurat::where('m_surat_id', $check_exist_ketetapan->m_surat_id)->delete();

                // DSurat::query()
                //     ->where('m_surat_id', $check_exist_ketetapan->m_surat_id)
                //     ->each(function ($oldRecord) {
                //         $newRecord = $oldRecord->replicate();
                //         $newRecord->setTable('k_d_data_surat_history');
                //         $newRecord->save();
                //         $oldRecord->delete();
                //     });
            }

            // Map Input
            $nip_ka_unit = $request->input('nip_ka_unit');
            $nama_ka_unit = $request->input('nama_ka_unit');
            $jabatan_ka_unit = $request->input('jabatan_ka_unit');
            $no_ketetapan = $request->input('no_ketetapan');
            $nopd = $request->input('nopd');
            $awal_pasang_reklame = $request->input('awal_pasang');
            $akhir_pasang_reklame = $request->input('akhir_pasang');
            $tahun_pajak = $request->input('tahun_pajak');
            $nip_pembuat = $request->input('nip_pembuat');
            $nama_pemilik_reklame = $request->input('nama_pemilik_reklame');
            $alamat_pemilik_reklame = $request->input('alamat_pemilik_reklame');
            $perihal_surat = $request->input('perihal_surat');
            $jumlah_tagihan = $request->input('jumlah_tagihan');
            $nama_pemaraf_penetapan_1 = $request->input('nama_pemaraf_penetapan_1');
            $nip_pemaraf_penetapan_1 = $request->input('nip_pemaraf_penetapan_1');
            $nama_pemaraf_penetapan_2 = $request->input('nama_pemaraf_penetapan_2');
            $nip_pemaraf_penetapan_2 = $request->input('nip_pemaraf_penetapan_2');
            $file = $request->file('file');
            $nodaftar = $request->input('nomordaftar');
            // return json_encode(substr($nodaftar, 9));

            if (Str::contains($nodaftar, 'POREKLAME')) {
                $check_exist_pelayanan = DPelayananReklame::where('id', substr($nodaftar, 9))->first();
            }

            if (Str::contains($nodaftar, 'POBIRO')) {
                $check_exist_pelayanan = DPelayananReklameBiro::where('id', substr($nodaftar, 6))->first();
            }

            if (((Str::contains($nodaftar, 'POREKLAME')) || (Str::contains($nodaftar, 'POBIRO'))) && (empty($check_exist_pelayanan))) {
                throw new Exception("Pelayanan tidak terdaftar");
            }


            // Get kantor id pembuat surat
            $pembuat_surat = Petugas::where('username', $nip_pembuat)->first();
            $user_tte = Petugas::where('username', $nip_ka_unit)->first();
            $pemaraf_tte = Petugas::where('username', $nip_pemaraf_penetapan_1)->first();


            if (empty($user_tte)) {
                throw new Exception("Ka Unit tidak terdaftar");
            }

            if (empty($nip_pemaraf_penetapan_1) || $nip_pemaraf_penetapan_1 == '-' || $nip_pemaraf_penetapan_1 == '0' || empty($pemaraf_tte)) {
                throw new Exception("Pemaraf tidak terdaftar");
            }

            // Save file
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $file_name = "EDokumen_Bapenda_$no_ketetapan" . "_" . date("dmyhis") . ".pdf";
            // $file_path = "suratkeluar/$nip_ka_unit/KETETAPAN";
            $file_path = "suratkeluar/$user_tte->nik/KETETAPAN";

            // $file->move($file_path,  $file_name);

            if (!empty($file)) {
                $dokumen = $file;
                // $filename = str_replace('/', '_', $pendukung->dokumen) .'_'. $id_pelayanan . '.' . $dokumen->getClientOriginalExtension();
                $file_name = "EDokumen_Bapenda_$no_ketetapan" . "_" . date("dmyhis") . ".pdf";
                $file_name = preg_replace('/[\s\/]+/', '_', $file_name);
                $upload_hcp = $hcp->uploadHCPFileGlobal($file, $file_name, $file_path, '08');
                $filename = 'HCP://' . $file_name;
                Log::info("HCP RESPONSE ");
                Log::info($upload_hcp);
                if (!in_array($upload_hcp['code'], array('200', '201', '409'))) {
                    throw new Exception("gagal memproses dokumen ke HCP ");
                }
                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                // $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;

                // $dokumen->move($destination, $filename);

            } else {
                throw new Exception("Harap sertakan dokumen ketetapan");
            }

            // Save Data Surat
            $msurat = new MSurat;
            $msurat->nip_pembuat_surat = $nip_pembuat;
            $msurat->username_pembuat_surat = $nip_pembuat;
            $msurat->kantorid = $pembuat_surat->kantorid;
            $msurat->kategori_surat_id = 8;
            $msurat->nomor_surat = $no_ketetapan;
            $msurat->tgl_surat = date('Y-m-d');
            $msurat->perihal_surat = $perihal_surat;
            $msurat->tipe_penerima_id = 2;
            $msurat->username_ttde = $nip_ka_unit;
            // $msurat->nip_ttde = $nip_ka_unit; sementara utk dev
            $msurat->nip_ttde = $user_tte->nik;

            $msurat->nama_ttde = $nama_ka_unit;
            $msurat->jenis_pajakid = 8;
            $msurat->jabatan_ttde = $jabatan_ka_unit;
            $msurat->status_surat_id = 0;
            $msurat->posisi_ttd = 'terakhir';
            $msurat->bidangid = $pembuat_surat->bidangid;
            $msurat->nama_file = $file_name;
            $msurat->file_path = 'HCP://' . $file_path . '/08/' . $file_name;
            $msurat->sumber = "SIMR";

            if ($msurat->save()) {

                $get_user_pemaraf = Petugas::where('username', $nip_pemaraf_penetapan_1)->first();
                if (empty($get_user_pemaraf))
                    throw new Exception("Data Pemaraf tidak ditemukan");

                $dsurat = new DSurat;
                $dsurat->m_surat_id = $msurat->m_surat_id;
                $dsurat->nomor_ketetapan = $no_ketetapan;
                $dsurat->nopd = $nopd;
                $dsurat->masa_pajak = $awal_pasang_reklame . "-" . $akhir_pasang_reklame;
                $dsurat->tahun_pajak = $tahun_pajak;
                $dsurat->nilai_ketetapan = $jumlah_tagihan;
                $dsurat->jenis_pajak_id = 8;

                $penerima = new Penerima;
                $penerima->m_surat_id = $msurat->m_surat_id;
                $penerima->nama_kepada = $nama_pemilik_reklame;
                $penerima->alamat_kepada = $alamat_pemilik_reklame;

                $pemaraf1 = new Pemaraf;
                $pemaraf1->m_surat_id = $msurat->m_surat_id;
                $pemaraf1->username_pemaraf = $nip_pemaraf_penetapan_1;
                $pemaraf1->nip_pemaraf = $get_user_pemaraf->nik;
                $pemaraf1->nama_pemaraf = $nama_pemaraf_penetapan_1;

                if (!empty($nip_pemaraf_penetapan_2) && $nip_pemaraf_penetapan_2 != '-') {
                    $pemaraf2 = new Pemaraf;
                    $pemaraf2->m_surat_id = $msurat->m_surat_id;
                    $pemaraf2->username_pemaraf = $nip_pemaraf_penetapan_2;
                    $pemaraf2->nip_pemaraf = $nip_pemaraf_penetapan_2;
                    $pemaraf2->nama_pemaraf = $nama_pemaraf_penetapan_2;
                    $pemaraf2->save();
                }


                $msurat->status_surat_id = 1;

                if (Str::contains($nodaftar, 'POREKLAME')) {
                    $dpelayanan = DPelayananReklame::find(substr($nodaftar, 9));
                    $dpelayanan->simrproses = 1;
                    $dpelayanan->save();

                    $mpelayanan = MasterPelayanan::find($dpelayanan->idmpelayanan);

                    if ($mpelayanan->id_pelayanan == 25) {
                        $mpelayanan->nop = $nopd;
                    }

                    if (Str::contains($perihal_surat, 'KETETAPAN_STPD_REKLAME')) {
                        $mpelayanan->NO_STPD = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'KETETAPAN_REKLAME')) {
                        $mpelayanan->NO_KETETAPAN_BARU = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'BUKTI_PBK')) {
                        $mpelayanan->NO_PBK = $no_ketetapan;
                    }

                    if (Str::contains($perihal_surat, 'SK_PEMBETULAN')) {
                        $mpelayanan->NO_SK_PEMBETULAN = $no_ketetapan;
                    }

                    $mpelayanan->save();
                }

                if (Str::contains($nodaftar, 'POBIRO')) {
                    $dpelayanan = DPelayananReklameBiro::find(substr($nodaftar, 6));
                    $dpelayanan->simrproses = 1;
                    $dpelayanan->save();

                    $mpelayanan = MasterPelayanan::find($dpelayanan->idmpelayanan);

                    if (Str::contains($perihal_surat, 'SKT_BIRO_REKLAME')) {
                        $mpelayanan->NO_KETETAPAN_BARU = $no_ketetapan;
                    }

                    $mpelayanan->save();
                }
            }

            if ($msurat->save() && $dsurat->save() && $penerima->save() && $pemaraf1->save()) {
                DB::commit();
                return response()->json([
                    "status" => true,
                    "message" => "Success",
                    "path_skpd" => $file_path . '/' . $file_name
                ], 200);
            }
        } catch (\Exception $e) {
            DB::rollback();
            Log::info("esign_skpd_reklame", array('data' => $request->input()));
            Log::info("gagal " . $e->getMessage());
            Log::info($e);
            // unlink($file_path.$file_name);

            return response()->json([
                "status" => false,
                "message" => $e->getMessage()
            ], 400);
        }
    }

    public function action_permohonan(Request $request)
    {
        Log::info("Set action permohonan reklame");
        DB::beginTransaction();
        try {

            //Validasi request
            if (empty($request->alasan))
                throw new Exception("Sertakan alasan pernolakan permohonan / penerimaan permohonan");

            if (empty($request->aksi))
                throw new Exception("Tipe pemrosesan permohonan masih kosong");

            if (!in_array($request->aksi, array(3, 4)))
                throw new Exception("Tipe pemrosesan permohonan tidak ditemukan");

            //Cek Permohonan Terdaftar apa tidak
            $detil_permohonan = DPelayananReklameBiro::where('id', $request->id)->first();
            if (empty($detil_permohonan))
                throw new Exception("Permohonan tidak ditemukan");

            //Cek Petugas
            $get_petugas = Petugas::where('username', $request->nip_petugas)->first();
            if (empty($get_petugas))
                throw new Exception("Petugas tidak ditemukan");

            $MPelayanan = MasterPelayanan::find($detil_permohonan->idmpelayanan);

            $user_pemohon = User::where('nik_npwp_nokehakiman', $MPelayanan->entri_by)->first();

            //proses aksi permohonan
            $approval = new PelayananPetugas();
            $approval->idnopelayanan = $detil_permohonan->idmpelayanan;
            $approval->status = $request->aksi;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->petugas = $request->nip_petugas;
            $approval->keterangan = $request->alasan;
            $approval->save();

            $MPelayanan->status = $request->aksi;
            $MPelayanan->save();

            if ($request->aksi == 3) {
                Mail::to($user_pemohon->alamatemail)->send(new PelayananRejected($MPelayanan));
            } else if ($request->aksi == 4) {
                Mail::to($user_pemohon->alamatemail)->send(new PelayananApproved($MPelayanan));
            }

            DB::commit();

            return response()->json([
                "status" => true,
                "message" => "Berhasil"
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info("action permohonan", array('data' => $request->input()));
            Log::info("gagal " . $e->getMessage());
            // unlink($file_path.$file_name);

            return response()->json([
                "status" => false,
                "message" => $e->getMessage()
            ], 400);
        }
    }

    public function pembatalan_skpd_baru(Request $request)
    {
        Log::info("Set action pembatalan permohonan");
        DB::beginTransaction();
        try {
            $check_exist_surat = MSurat::where('nomor_surat', $request->input('no_ketetapan'))->first();
            $cek_permohonan = MasterPelayanan::where('no_ketetapan_baru', $request->input('no_ketetapan'))->first();
            if (empty($cek_permohonan) && empty($check_exist_surat)) {
                throw new Exception("Permohonan tidak ditemukan");
            } else {
                MasterPelayanan::where('id', $cek_permohonan->id)->update([
                    'no_ketetapan_baru' => NULL,
                    'no_stpd' => NULL,
                    'no_skpdlb' => NULL,
                    'no_pbk' => NULL,
                    'no_sk_pembetulan' => NULL
                ]);

                DPelayananReklame::where('idmpelayanan', $cek_permohonan->id)->update([
                    'simrproses' => 0
                ]);
            }

            if (!empty($check_exist_surat)) {
                // DSurat::where('m_surat_id', $check_exist_surat->m_surat_id)->delete();
                DSurat::query()
                    ->where('m_surat_id', $check_exist_surat->m_surat_id)
                    ->each(function ($oldRecord) {
                        $newRecord = $oldRecord->replicate();
                        $newRecord->setTable('k_d_data_surat_history');
                        $newRecord->save();
                        $oldRecord->delete();
                    });
                // Penerima::where('m_surat_id', $check_exist_surat->m_surat_id)->delete();
                Penerima::query()
                    ->where('m_surat_id', $check_exist_surat->m_surat_id)
                    ->each(function ($oldRecord) {
                        $newRecord = $oldRecord->replicate();
                        $newRecord->setTable('k_surat_penerima_history');
                        $newRecord->save();
                        $oldRecord->delete();
                    });
                // Pemaraf::where('m_surat_id', $check_exist_surat->m_surat_id)->delete();
                Pemaraf::query()
                    ->where('m_surat_id', $check_exist_surat->m_surat_id)
                    ->each(function ($oldRecord) {
                        $newRecord = $oldRecord->replicate();
                        $newRecord->setTable('k_surat_pemaraf_history');
                        $newRecord->save();
                        $oldRecord->delete();
                    });
                // MSurat::where('nomor_surat', $request->input('no_ketetapan'))->delete();
                MSurat::query()
                    ->where('m_surat_id', $request->input('no_ketetapan'))
                    ->each(function ($oldRecord) {
                        $newRecord = $oldRecord->replicate();
                        $newRecord->setTable('k_m_data_surat_history');
                        $newRecord->save();
                        $oldRecord->delete();
                    });
            }

            return response()->json([
                "status" => true,
                "message" => "Proses Batal Permohonan Berhasil"
            ], 200);
        } catch (\Exception $e) {
            DB::rollback();
            Log::info("batal_permohonan_reklame", array('data' => $request->input()));
            Log::info("gagal " . $e->getMessage());
            Log::info($e);
            // unlink($file_path.$file_name);

            return response()->json([
                "status" => false,
                "message" => $e->getMessage()
            ], 400);
        }
    }
}
