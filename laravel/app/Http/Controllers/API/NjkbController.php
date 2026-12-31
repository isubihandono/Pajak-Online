<?php

namespace App\Http\Controllers\API;

use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Model\MSurat;
use App\Model\Pemaraf;
use App\Model\Penerima;
use App\Model\Petugas;
use App\Model\PetugasRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NjkbController extends Controller
{
    public function ttde_sk_njkb(Request $request)
    {
        try {
            \Log::info("ttde_sk_njkb data request: ", array('data' => $request->all()));

            $validator = Validator::make($request->all(),[
                'path' => 'required',
                'filename' => 'required',
                'username_pembuat_surat' => 'required',
                'nip_pembuat_surat' => 'required',
                'nama_sekretaris' => 'required',
                'nik_sekretaris' => 'required',
                'username_sekretaris' => 'required',
                'nama_wakaban' => 'required',
                'nik_wakaban' => 'required',
                'username_wakaban' => 'required',
                'nomor_sk' => 'required',
                //'tanggal_sk' => 'required',
                'posisi_ttd' => 'required',
                'pemohon' => 'required',
                'id_pemrosesan' => 'required',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->all()
                ]);
            }

            // Get kepala badan
            $kepala_badan = Petugas::with(['petugas_role'])->where('role_jabatan', 1)->where('kantorid', 0)->where('aktif', 1)->first();
            $kepala_badan_role = PetugasRole::where('id', 1)->first();

            /*UPDATE: NOT USING HCP
            //get file from HCP and save to suratkeluar pajak online
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $fileEncoded = $hcp->getHCPFileUrl($request->path, $request->filename);
            $file = base64_decode($fileEncoded); */
            $file = $request->file_sk;
            $filename = $request->filename;

            // Save file
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // $destination = "$pajakonlinefiles/SURATKELUAR/{$kepala_badan->username}/KEPUTUSAN/".$filename;
            $destination = $pajakonlinefiles.'/SURATKELUAR/' .$kepala_badan->username. '/KEPUTUSAN/'.$filename;
            //$path = config('bprd.bprd_url').'/api/pdf/suratkeluar/' .$kepala_badan->username. '/KEPUTUSAN/'.$filename;
            $path = 'https://bprd.jakarta.go.id/api/pdf/suratkeluar/' .$kepala_badan->username. '/KEPUTUSAN/'.$filename;

            $saveFile = Storage::disk('rootserver')->put($destination,file_get_contents($file));
            //$exists = Storage::disk('rootserver')->exists($destination);
            \Log::info("ttde_sk_njkb lokasi surat: ". $destination);
            \Log::info("saved file sk njkb: ".json_encode($saveFile));

            if($saveFile) {
                // Get data pembuat surat
                $pembuatSurat = Petugas::where('username', $request->username_pembuat_surat)->first();

                // Insert to TTE table
                DB::beginTransaction();
                $msurat = new MSurat;
                $msurat->username_pembuat_surat = $request->username_pembuat_surat;
                $msurat->nip_pembuat_surat = $request->nip_pembuat_surat;
                $msurat->kantorid = $pembuatSurat->kantorid;
                $msurat->nomor_surat = $request->nomor_sk;
                $msurat->tgl_surat = date('Y-m-d'); //$request->tanggal_sk;
                $msurat->perihal_surat = "Surat Keputusan Atas Pengajuan NJKB - {$request->nomor_sk}";
                $msurat->tipe_penerima_id = 1; //Wajib Pajak
                $msurat->jenis_pajakid = 1; // PKB
                $msurat->nip_ttde = $kepala_badan->nik;
                $msurat->nama_ttde = $kepala_badan->nama;
                $msurat->username_ttde = $kepala_badan->username;
                $msurat->jabatan_ttde =  $kepala_badan_role->keterangan;
                $msurat->status_surat_id = 0; // Handler event observer update
                $msurat->posisi_ttd = $request->posisi_ttd;
                $msurat->bidangid = 0;
                $msurat->kategori_surat_id = 9; // Keputusan
                $msurat->file_path = $destination;
                $msurat->nama_file = $filename;
                $msurat->sumber = "Pengajuan_NJKB";


                if ($msurat->save()) {
                    $penerima = new Penerima();
                    $penerima->m_surat_id = $msurat->m_surat_id;
                    $penerima->nama_kepada = "Pemohon NJKB";
                    $penerima->alamat_kepada = $request->pemohon;
                    $penerima->save();

                    $pemaraf = new Pemaraf();
                    $pemaraf->m_surat_id = $msurat->m_surat_id;
                    $pemaraf->nama_pemaraf = $request->nama_sekretaris;
                    $pemaraf->nip_pemaraf = $request->nik_sekretaris;
                    $pemaraf->username_pemaraf = $request->username_sekretaris;
                    $pemaraf->save();

                    $pemarafx = new Pemaraf;
                    $pemarafx->m_surat_id = $msurat->m_surat_id;
                    $pemarafx->nama_pemaraf = $request->nama_wakaban;
                    $pemarafx->nip_pemaraf = $request->nik_wakaban;
                    $pemarafx->username_pemaraf = $request->username_wakaban;
                    $pemarafx->save();

                    $msurat->status_surat_id = 1; //Menunggu approval ka unit
                    $msurat->save();

                    DB::commit();
                    \Log::info("ttde_sk_njkb msurat id: ".$msurat->m_surat_id);
                    return response()->json([
                        "status" => true,
                        "message" => "Berhasil menyimpan surat di pajakonline",
                        "path" => $path
                    ], 200);
                } else {
                    DB::rollback();
                    \Log::info("ttde_sk_njkb gagal menyimpan data surat di database pajakonline");
                    unlink($destination);

                    return response()->json([
                        "status" => false,
                        "message" => "Gagal menyimpan data surat di database pajakonline"
                    ], 500);
                }
            } else { //file tidak tersimpan ke storage pajakonline
                \Log::info("ttde_sk_njkb gagal menyimpan surat di storage pajakonline");
                    unlink($destination);

                    return response()->json([
                        "status" => false,
                        "message" => "Gagal menyimpan surat di storage pajakonline"
                    ], 500);
            }  
        } catch(Exception $e) {
            DB::rollback();
            \Log::info("ttde_sk_njkb gagal menyimpan surat di pajakonline karena exception: ".$e->getMessage());
            unlink($destination);

            return response()->json([
                "status" => false,
                "message" => "Gagal menyimpan surat di pajakonline, exception: ".$e->getMessage()
            ], 500);
        }
    }

    public function cek_ttde_sk(Request $request)
    {
        if(!$request->has('nomor_surat') || empty($request->nomor_surat)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor surat harus diisi'
            ], 400);
        }

        $surat = MSurat::where('nomor_surat', $request->nomor_surat)->first();
        if($surat) {
            if($surat->status_surat_id == 5) {
                \Log::info("cek_ttde_sk nomor ".$request->nomor_surat." sudah di-TTDE");
                return response()->json([
                    "status" => true,
                    "message" => "Success"
                ], 200);
            } else {
                return response()->json([
                    "status" => false,
                    "message" => "cek_ttde_sk nomor ".$request->nomor_surat." belum di-TTDE"
                ], 200);
            }
        } else {
            return response()->json([
                "status" => false,
                "message" => "SK NJKB dengan nomor ".$request->nomor_surat." tidak ditemukan"
            ], 200);
        }
    }

    public function tesApi($nomor)
    {
        \Log::info("tesApiNjkb ".$nomor);
        return response()->json([
            "status" => true,
            "message" => "Success"
        ], 200);
    } 
}
