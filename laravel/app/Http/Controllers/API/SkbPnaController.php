<?php

namespace App\Http\Controllers\API;

use App\Helpers\HCPHelper;
use App\Http\Controllers\Controller;
use App\Imports\CollectionImport;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Model\CaraBayar;
use App\Model\MSurat;
use App\Model\DSurat;
use App\Model\Penerima;
use App\Model\Pemaraf;
use App\Model\Petugas;
use App\Model\PetugasRole;
use App\Model\PNAListPenerima;
use DB, PDF, Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;



class SkbPnaController extends Controller
{
    /** Get All Cara Bayar */
    public function index(Request $request)
    {
        $carabayar = CaraBayar::where('isparent', 1)->where('isaktif', 1)->get();
        $result = [];
        foreach ($carabayar as $key => $cara) {
            $result[$key] = $cara;
            // $result[$key]['child'] = [];
            foreach ($cara->child as $keychild => $child) {
                $result[$key]['child'][$keychild] = $child;
                $result[$key]['child'][$keychild]['petunjukbayar'] = $child->petunjukbayar;
            }
        }

        return response()->json(['data' => $result]);
    }

    function tgl_indo($tanggal, $reverse = false){
        $bulan = array (1 =>   'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        $exp = explode('-', $tanggal);

        if ($reverse){
            return $exp[2] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[0];
        }

        return $exp[0] . ' ' . $bulan[ (int)$exp[1] ] . ' ' . $exp[2];
    }

    public function cetak_pkb_skb(Request $request)
    {
        Log::info("XXY PKB SKB Debug API Masuk");

        // Get kepala badan
        $kaban = Petugas::with(['petugas_role'])->where('role_jabatan', 1)->where('kantorid', 0)->where('aktif', 1)->first();
        $kaban_role = PetugasRole::where('id', 1)->first();

        Log::info("XXY PKB SKB Debug API Kaban Data Queried ".json_encode($kaban));


        $kaunit_name = $request->kaunit_name;
        $kaunit_nip = $request->kaunit_nip;
        $kasubag_tu_name = $request->kasubag_tu_name;
        $kasubag_tu_nip = $request->kasubag_tu_nip;

        // Get data pembuat surat
        $pembuat_surat = Petugas::where('username', $request->username_pembuat_surat)->first();

        Log::info("XXY PKB SKB Debug API Pembuat Surat Data Queried ".$request->username_pembuat_surat.' '.json_encode($pembuat_surat));

        $data = new \stdClass;
        $data->date = $this->tgl_indo(date('d-m-Y'));

        $data->noskb = $request->noskb;
        $data->negara = $request->negara;
        $data->no_surat = $request->no_surat;
        $data->tgl_surat = $this->tgl_indo($request->tgl_surat);
        $data->no_diplomatik = $request->no_diplomatik;
        if($request->no_diplomatik) {
            $data->no_diplomatik = 'Nomor '.$request->no_diplomatik;
        }
        $data->tgl_nota_diplomatik = $request->tgl_nota_diplomatik;
        if($request->tgl_nota_diplomatik) {
            $data->tgl_nota_diplomatik = 'tanggal '.$this->tgl_indo($request->tgl_nota_diplomatik);
        }
        $data->tgl_proses = $this->tgl_indo($request->tgl_proses);
        $data->namapemohon = $request->namapemohon;
        $data->jabatan = $request->jabatan;
        $data->merk = $request->merk;
        $data->tipe = $request->tipe;
        $data->tahun = $request->tahun;
        $data->nomorrangka = $request->nomorrangka;
        $data->nomormesin = $request->nomormesin;
        $data->plat_no = Str::upper($request->plat_no);
        $data->nip_pembuat_surat = $request->nip_pembuat_surat;
        $data->username_pembuat_surat = $request->username_pembuat_surat;
        $data->sumber = $request->sumber;
        $data->tglproses = $this->tgl_indo($request->tglproses);
        $data->nama_wp = $request->nama_wp;
        $data->role = $request->role;
        $data->ket_setneg = "";
        if($data->role == 'SETNEG' || $data->role == 'OI') {
            $data->ket_setneg = "Kepala Biro Kerja Sama Teknik Luar Negeri Kementrian Sekretariat Negara Republik Indonesia";
        }else{
            $data->ket_setneg = "Direktur Fasilitas Diplomatik Direktorat jenderal Protokol dan Konsuler Kementerian Luar Negeri RI";
        }
        Log::info("XXY PKB SKB Debug API Data Setup ".json_encode($data));

        // Generate PDF
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $rands = rand(0,66);
        $counter = date("YmdHis") ."_".$rands;
        $filename = "SKB_" .$counter. ".pdf";
        $destination = "$pajakonlinefiles/suratkeluar/{$kaban->username}/KEPUTUSAN/$filename";
        //$destinationPath = "file_storage/$filename";
        $pdf = PDF::loadView('wp.pna.skb_kendaraan', compact('data'),[],[
            'title' => 'Surat Keputusan Bebas',
            'format' => [210, 330]
        ]);

        if (!file_exists("$pajakonlinefiles/suratkeluar/{$kaban->username}/KEPUTUSAN/")) {
            mkdir("$pajakonlinefiles/suratkeluar/{$kaban->username}/KEPUTUSAN/", 0755, true);
        }

        $pdf->save($destination);
        Log::info("XXY PKB SKB Debug PDF Generated");

        $data->tgl_surat = $request->tgl_surat;
        $data->tgl_proses = $request->tgl_proses;
        $data->tglproses = $request->tglproses;

        // Insert to TTE table
        DB::beginTransaction();
        $msurat = new MSurat;
        $msurat->username_pembuat_surat = $data->username_pembuat_surat;
        $msurat->nip_pembuat_surat = $data->nip_pembuat_surat;
        $msurat->kantorid = $pembuat_surat->kantorid;
        $msurat->nomor_surat = $data->no_surat;
        $msurat->tgl_surat = Carbon::createFromFormat('d-m-Y', $data->tglproses)
            ->setTime(0, 0)->format('Y/m/d H:i:s');
            // tes push
        $msurat->perihal_surat = "Surat Keterangan Bebas {$data->plat_no}/{$data->tahun} ";
        $msurat->tipe_penerima_id = 1; //Wajib Pajak
        $msurat->nip_ttde = $kaban->nik;
        $msurat->username_ttde = $kaban->username;
        $msurat->nama_ttde = $kaban->nama;
        $msurat->jenis_pajakid = 1; // PKB
        $msurat->jabatan_ttde = $kaban_role->keterangan;
        $msurat->status_surat_id = 0; // Handler event observer update
        $msurat->posisi_ttd = 1;
        $msurat->bidangid = 0;
        $msurat->kategori_surat_id = 9; // Keputusan
        $msurat->file_path = $destination;
        $msurat->nama_file = $filename;
        $msurat->sumber = $data->sumber;
        Log::info("XXY PKB SKB Debug Save Surat ".json_encode($msurat));
        if ($msurat->save()) {
            $penerima = new Penerima;
            $penerima->m_surat_id = $msurat->m_surat_id;
            $penerima->nama_kepada = "Kepala Badan";
            $penerima->alamat_kepada = "Dinas Teknis Abdul Muis";
            Log::info("XXY PKB SKB Debug Save Penerima ".json_encode($penerima));
            $penerima->save();

            $pemaraf = new Pemaraf;
            $pemaraf->m_surat_id = $msurat->m_surat_id;
            $pemaraf->nama_pemaraf = $request->kasubag_tu_name;
            $pemaraf->nip_pemaraf = $request->kasubag_tu_nip;
            $pemaraf->username_pemaraf = $request->kasubag_tu_username;
            Log::info("XXY PKB SKB Debug Save Pemaraf 1 ".json_encode($pemaraf));
            $pemaraf->save();


            $pemarafx = new Pemaraf;
            $pemarafx->m_surat_id = $msurat->m_surat_id;
            $pemarafx->nama_pemaraf = $kaunit_name;
            $pemarafx->nip_pemaraf = $kaunit_nip;
            $pemarafx->username_pemaraf = $request->kaunit_username;
            Log::info("XXY PKB SKB Debug Save Pemaraf 2 ".json_encode($pemarafx));
            $pemarafx->save();

            $msurat->status_surat_id = 1; //Menunggu approval ka unit
            $msurat->save();

            DB::commit();
            Log::info("XXY DB Done");

            return response()->json([
                "status" => true,
                "message" => "Succes",
                "path_sk" => $destination
            ], 200);
        } else {
            DB::rollback();
            Log::info("XXY DB Rolledback");

            Log::info("cetak_pkb_skb log", array('data' => $data));
            unlink($destination);

            return response()->json([
                "status" => false,
                "message" => "failed when save surat to database"
            ], 400);
        }
    }


    public function cetak_acara_hotel_skb(Request $request)
    {
        // Get kepala badan
        $kaban = Petugas::with(['petugas_role'])->where('role_jabatan', 1)->where('kantorid', 0)->where('aktif', 1)->first();
        $kaban_role = PetugasRole::where('id', 1)->first();

        $kaunit_hotel_name = $request->kaunit_hotel_name;
        $kaunit_hotel_nip = $request->kaunit_hotel_nip;
        $kasubag_tu_hotel_name = $request->kasubag_tu_hotel_name;
        $kasubag_tu_hotel_nip = $request->kasubag_tu_hotel_nip;

        // Get data pembuat surat
        $pembuat_surat = Petugas::where('username', $request->username_pembuat_surat)->first();

        $data = new \stdClass;
        $data->date = date('d-m-Y');

        $data->noskb = $request->noskb;
        $data->negara = Str::upper($request->negara);
        $data->no_surat = $request->no_surat;
        $data->tgl_surat = $request->tgl_surat;
        $data->no_diplomatik = $request->no_diplomatik;
        if($request->no_diplomatik) {
            $data->no_diplomatik = 'nomor '.$request->no_diplomatik;
        }
        $data->tgl_nota_diplomatik = $request->tgl_nota_diplomatik;
        if($request->tgl_nota_diplomatik) {
            $data->tgl_nota_diplomatik = 'tanggal '.$request->tgl_nota_diplomatik;
        }
        $data->tgl_proses = $request->tgl_proses;
        $data->namapemohon = $request->namapemohon;
        $data->jabatan = $request->jabatan;

        $data->mpr = $request->mpr;
        $data->nama = $request->nama;
        $data->numid = $request->numid;
        $data->expdate = $request->expdate;
        $data->tglproses = $request->tglproses;
        $data->organisasi = $request->organisasi;
        $data->acara = $request->acara;
        $data->tgl_acara = $request->tgl_acara;
        $data->tempat_acara = $request->tempat_acara;
        $data->nilai_transaksi_pajak = $request->nilai_transaksi_pajak;
        $anggota = [];
        $data->nip_pembuat_surat = $request->nip_pembuat_surat;
        $data->sumber = $request->sumber;
        $data->idpermohonan = $request->idpermohonan;
        $data->username_pembuat_surat = $request->username_pembuat_surat;



        // Generate PDF
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $rands = rand(0,66);
        $counter = date("YmdHis") ."_".$rands;
        $filename = "SKB_" .$counter. ".pdf";
        $destination = "$pajakonlinefiles/suratkeluar/{$kaban->nik}/KEPUTUSAN/$filename";
        //$destinationPath = "file_storage/$filename";

        $pdf = null;
        if($data->idpermohonan == 2)
        {
            $pdf = PDF::loadView('wp.pna.skb_acara_hotel', compact('data'),[],[
                'title' => 'Surat Keputusan Bebas',
                'format' => [210, 330]
            ]);
        } else {

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $file = $hcp->getHCPFileUrl($request->file_anggota, $request->nama_file_anggota);
            $fileName = $request->id_pembebasan_pajak.'_'.$request->nama_file_anggota;

            Storage::disk('local')->put($fileName, base64_decode($file));

            $anggota = Excel::toArray(new CollectionImport, $fileName)[0];
            Log::info(json_encode($anggota));

            $pdf = PDF::loadView('wp.pna.skb_hotel_id_card', compact('data', 'anggota'),[],[
                'title' => 'Surat Keputusan Bebas',
                'format' => [210, 330]
            ]);

            Storage::disk('local')->delete($fileName);

        }
        if (!file_exists("$pajakonlinefiles/suratkeluar/{$kaban->nik}/KEPUTUSAN/")) {
            mkdir("$pajakonlinefiles/suratkeluar/{$kaban->nik}/KEPUTUSAN/", 0755, true);
        }

        $pdf->save($destination);
        // Insert to TTE table

        DB::beginTransaction();
        $msurat = new MSurat;
        $msurat->username_pembuat_surat = $data->username_pembuat_surat;
        $msurat->nip_pembuat_surat = $data->nip_pembuat_surat;
        $msurat->kantorid = $pembuat_surat->kantorid;
        $msurat->nomor_surat = $data->no_surat;
        $msurat->tgl_surat = Carbon::createFromFormat('d-m-Y', $data->tglproses)
            ->setTime(0, 0)->format('Y-m-d H:i:s');
        // Log::info("Debug msurat->tgl_surat formatted ".$msurat->tgl_surat);
        $msurat->perihal_surat = "Surat Keterangan Bebas";
        $msurat->tipe_penerima_id = 1; //Wajib Pajak
        $msurat->nip_ttde = $kaban->nik;
        $msurat->username_ttde = $kaban->username;
        $msurat->nama_ttde = $kaban->nama;
        $msurat->jenis_pajakid = 1; // PKB
        $msurat->jabatan_ttde = $kaban_role->keterangan;
        $msurat->status_surat_id = 0; // Handler event observer update
        $msurat->posisi_ttd = 3;
        $msurat->bidangid = 0;
        $msurat->kategori_surat_id = 9; // Keputusan
        $msurat->file_path = $destination;
        $msurat->nama_file = $filename;
        $msurat->sumber = $data->sumber;
        if ($msurat->save()) {
            // Log::info("Debug msurat ".json_encode($msurat));
            $penerima = new Penerima;
            $penerima->m_surat_id = $msurat->m_surat_id;
            $penerima->nama_kepada = "Kepala Badan";
            $penerima->alamat_kepada = "Dinas Teknis Abdul Muis";
            $penerima->save();

            $pemaraf = new Pemaraf;
            $pemaraf->m_surat_id = $msurat->m_surat_id;
            $pemaraf->nama_pemaraf = $request->kaunit_hotel_name;
            $pemaraf->nip_pemaraf = $request->kaunit_hotel_nip;
            $pemaraf->username_pemaraf = $request->kaunit_hotel_username;
            $pemaraf->save();

            $pemaraf2 = new Pemaraf;
            $pemaraf2->m_surat_id = $msurat->m_surat_id;
            $pemaraf2->nama_pemaraf = $request->kasubag_tu_hotel_name;
            $pemaraf2->nip_pemaraf = $request->kasubag_tu_hotel_nip;
            $pemaraf2->username_pemaraf = $request->kasubag_tu_hotel_username;
            $pemaraf2->save();

            // $pemaraf2 = new Pemaraf;
            // $pemaraf2->m_surat_id = $msurat->m_surat_id;
            // $pemaraf2->nama_pemaraf = $request->kasubag_hotel_tu_name;
            // $pemaraf2->nip_pemaraf = $request->kasubag_hotel_tu_nip;
            // $pemaraf2->save();


            $msurat->status_surat_id = 1; //Menunggu approval ka unit (Pemaraf)
            $msurat->save();

            $negara = DB::table('pna_ref_kdnegara')
                ->whereRaw('trim(upper(namanegara)) = ?', trim(strtoupper($request->get('negara'))))->first();
            // Log::info('NOIDCARD : |' . trim(strtoupper($request->get('negara'))) . '|');
            Log::info('$negara : |' . json_encode($negara) . '|');

            foreach ($anggota as $k=>$v) {
                // cek baris yg hanya bernilai null semua
                $containsOnlyNull = empty(array_filter($v, function ($a) { return $a !== null;}));
                if ($k > 0 and !$containsOnlyNull) {
                    //insert ke PNA_LIST_PENERIMA
                    $pna = new PNAListPenerima;
                    // $pna->IDLIST = sequences('SEQ_PNA_LIST_PENERIMA');
                    Log::info('line: ' . json_encode($v));

                    $duplicate_PLP = DB::table('PNA_LIST_PENERIMA')
                        ->where(DB::raw('lower(namapna)'), 'like', '%' . strtolower($v[0]) . '%')
                        ->where(DB::raw('trim(upper(kdnegara))'), '=', trim(strtoupper($negara->kodenegara)))
                        ->where('isvalid', '=', 'Y')
                        ->orderBy('tglinput', 'desc')
                    // Log::info('bindings: ' . Str::replaceArray('?', $duplicate_PLP->getBindings(), $duplicate_PLP->toSql()));
                    // $duplicate_PLP->first();
                        ->first();
                    // Log::info('duplicate : ' . json_encode($duplicate_PLP));
                    if ($duplicate_PLP) {
                        // foreach($duplicate_PLP as $old) {
                            Log::info('duplicate between set namapna (request): ' . strtolower($v[0]) . ' | kdnegara: ' . $negara->kodenegara);
                            Log::info('and set namapna (db) : ' . $duplicate_PLP->namapna . ' | kdnegara: ' .$duplicate_PLP->kdnegara);
                            $temp = PNAListPenerima::find($duplicate_PLP->idlist);
                            if ($temp) {
                                $temp->update(['ISVALID' => 'N']);
                                Log::info('changed isvalid : ' . json_encode($temp));
                            }
                        // }
                    }
                    $pna->KDNEGARA = $negara->kodenegara;
                    $pna->NOIDCARD = $v[2];
                    $pna->NAMAPNA = $v[0];
                    $pna->JABATANPNA = $v[1];
                    $pna->ALAMATPNA = null;
                    $pna->URLPDF = $msurat->nama_file;
                    $pna->ISVALID = 'Y';
                    $pna->TGLSK = Carbon::createFromFormat('d/m/Y', $request->tgl_skb)
                        ->setTime(0, 0)->format('Y-m-d H:i:s');
                    // Log::info('pna tglsk : ' . $pna->TGLSK . ' request->tgl_skb: ' . $request->tgl_skb);
                    $pna->NOSK = $request->noskb;
                    // $pna->BERLAKUSAMPAI = $request->tgl_berlaku;
                    $pna->TGLINPUT = null;
                    $pna->TGLUPDATE = null;
                    $pna->NIPINPUT = null;
                    $pna->M_SURAT_ID = $msurat->m_surat_id;
                    // Log::info('PNA ke-' . $k .': ' . json_encode($pna));
                    $pna->save();
                }
            }
            DB::commit();
            return response()->json([
                "status" => true,
                "message" => "Succes",
                "path_sk" => $destination
            ], 200);
        } else {
            DB::rollback();
            Log::info("cetak_pkb_skb log", array('data' => $data));
            unlink($destination);

            return response()->json([
                "status" => false,
                "message" => "failed when save surat to database"
            ], 400);

       }
    }
}
