<?php

namespace App\Http\Controllers\Petugas;

//use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Imports\CollectionImport;
use App\Mail\BPHTBApproved;
use App\Mail\BPHTBNEWApproved;
use App\Mail\BPHTBRejected;
use App\Mail\LaporJualApproved;
use App\Mail\LaporJualRejected;
use App\Mail\PelayananApproved;
use App\Mail\PelayananNotifikasiPetugas;
use App\Mail\PelayananRejected;
use App\Model\BPHTB;
use App\Model\DPelayananReklame;
use App\Model\EspptExclude;
use App\Model\EspptExcludeHapus;
use App\Model\JenisPajak;
use App\Model\Kantor;
use App\Model\MasterPelayanan;
use App\Model\MBayarPajak;
use App\Model\MBayarPajakHistory;
use App\Model\MPermohonanPelayanan;
use App\Model\PelayananPetugas;
use App\Model\PermohonanPetugas;
use App\Model\PPAT;
use App\Model\RefBiroReklame;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananCT;
use App\Model\RefJenisPelayananDetailCT;
use App\Model\RefReklJenis;
use App\Model\RefReklTipe;
use App\Model\RefStatusLokasi;
use App\Model\RefStatusPermohonan;
use App\Model\RefStatusPermohonanBPHTB;
use App\Model\RekDetailPerpanjangan;
use App\Model\SSPDBPHTBPetugas;
use App\Model\BPHTBNEW;
use App\Model\User;
use Carbon\Carbon;
use Curl;
use DB;
use File;
use App\Helpers\HCPHelper;
use App\Model\BPHTBKeteranganBatal;
use App\Model\DatObjek;
use App\Model\DPermohonanPelayanan;
use App\Model\DPelayananSKPOnline;
use App\Model\DPendukungPelayanan;
use App\Model\RefTemplateDokumenPelayanan;
use App\Model\LogDownloadDokumen;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use Mail;
use PDF;
use Illuminate\Support\Str;
use QrCode;

//model TMP Reg
use App\Model\TmpReg;
use App\Model\TmpRegDetail;
use App\Model\TmpRegProses;
use App\Model\DatPelayanan;
use App\Model\DatPelayananDetail;
use App\Model\DatPelayananProses;
use App\Model\DokumenPendukungCoreTax;
use App\Model\DatObjekBphtb;
use App\Model\DatPengurangan;
use App\Model\DatPenguranganBphtb;
use App\Model\DatPelayananLampiran;
use App\Model\DatPembayaran;
use App\Model\RefParam;
use App\Model\RefUnit;
use App\Model\RefWil;
use App\Model\DatSubjekBphtb;
use App\Model\DBayarPajak;
use App\Model\DPelayananReklameBiro;
use App\Model\LogPBK;
use App\Model\RefReklame;
use App\Model\Reklame\Reklame;
use App\Model\TmpSspdBphtbBatal;

class PelayananController extends Controller
{
    private $jenispajak;
    private $masterPelayanan;
    const STATUS_ONPROGRESS = 2;
    const STATUS_APPROVE = 4;
    const STATUS_REJECT = 3;
    const STATUS_INPUT_SIPKB = 5;

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
        $this->jenispajak = request()->segment(3);

        switch ($this->jenispajak) {
            case 'reklame':
                $this->masterPelayanan = MasterPelayanan::with('lokasipasang')->with('letakreklame')->with('pelayananreklame');
                break;

            default:
                # code...
                break;
        }
    }

    public function index($id = null, $type = null)
    {
        $user = Auth::User();
        $jenispajaks = JenisPajak::all();
        $jenisPajak = null;
        $jenispelayanan = null;
        $bphtb = null;
        $pelayanan = null;

        if ($id) {
            if ($type == 'bphtb') {
                $jenisPajak = JenisPajak::BPHTB;
                $bphtb = BPHTB::find($id);
            }
            if ($type == 'pbb') {
                $jenisPajak = JenisPajak::PBB;
                $pelayanan = MPermohonanPelayanan::find($id);
            } else {
                $pelayanan = MPermohonanPelayanan::find($id);
                if ($pelayanan) {
                    $jenisPajak = $pelayanan->jenispajak;
                }
            }
        }

        if ($jenisPajak) {
            $jenispelayanan = jenispelayanan($jenisPajak);
        }

        $allowedJenisPajak = JenisPajak::whereNotIn('jenispajakid', [3, 5, 7, 9, 10, 11])->pluck('jenispajak', 'jenispajakid');
        return view('petugas.pelayanan', compact('jenispajaks', 'jenisPajak', 'jenispelayanan', 'pelayanan', 'bphtb', 'allowedJenisPajak'));
    }

    public function umum($id = null)
    {
        $permohonan = null;
        $jenis_pelayanan = null;
        $sub_pelayanan = null;

        $user = Auth::User();
        if ($id) {
            $rules = [
                'id' => ['integer'],
            ];
            $messages = [];

            $validator = Validator::make(['id' => $id], $rules, $messages);
            if (!$validator->fails()) {
                $permohonan = MPermohonanPelayanan::find($id);
                if ($permohonan) {
                    if ($permohonan->id_jenis_pajak) {
                        $jenis_pelayanan = RefJenisPelayananCT::whereNotIn('id_jns_pelayanan', array('14007', '14018'));
                        $jenis_pelayanan = $jenis_pelayanan->where('id_jns_pajak', $permohonan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
                        $allOption = new \stdClass;
                        $allOption->id_jns_pelayanan = 'ALL';
                        $allOption->nama = 'Semua Jenis Pelayanan';
                        $jenis_pelayanan->prepend($allOption);
                    }

                    if ($permohonan->id_jenis_pelayanan) {
                        $sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $permohonan->id_jenis_pelayanan)->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get();

                        $allOption = new \stdClass;
                        $allOption->id_jns_pelayanan_det = 'ALL';
                        $allOption->urut_detail_pelayanan = 'ALL';
                        $allOption->nm_pelayanan_detail = 'Semua Jenis Sub Pelayanan';
                        $sub_pelayanan->prepend($allOption);
                    }
                }
            }
        }

        $title = 'Pelayanan Perpajakan';

        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])->get();
        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });
        $allOption = new \stdClass;
        $allOption->jns_pajak = 'ALL';
        $allOption->nama_pajak = 'Semua Jenis Pajak';
        $jenisPajak->prepend($allOption);

        return view('petugas.layanan_umum', compact('user', 'title', 'jenisPajak', 'permohonan', 'jenis_pelayanan', 'sub_pelayanan'));
    }

    public function disposisi_index($id = null)
    {
        $permohonan = null;
        $jenis_pelayanan = null;
        $sub_pelayanan = null;

        $user = Auth::User();
        if ($id) {
            $rules = [
                'id' => ['integer'],
            ];
            $messages = [];

            $validator = Validator::make(['id' => $id], $rules, $messages);
            if (!$validator->fails()) {
                $permohonan = MPermohonanPelayanan::find($id);
                if ($permohonan) {
                    if ($permohonan->id_jenis_pajak) {
                        $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $permohonan->id_jenis_pajak)->orderBy('urut', 'asc')->get();
                        $allOption = new \stdClass;
                        $allOption->id_jns_pelayanan = 'ALL';
                        $allOption->nama = 'Semua Jenis Pelayanan';
                        $jenis_pelayanan->prepend($allOption);
                    }

                    if ($permohonan->id_jenis_pelayanan) {
                        $sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $permohonan->id_jenis_pelayanan)->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get();

                        $allOption = new \stdClass;
                        $allOption->id_jns_pelayanan_det = 'ALL';
                        $allOption->urut_detail_pelayanan = 'ALL';
                        $allOption->nm_pelayanan_detail = 'Semua Jenis Sub Pelayanan';
                        $sub_pelayanan->prepend($allOption);
                    }
                }
            }
        }

        $title = 'Disposisi Permohonan';

        if (empty($user->kantor->kd_kecamatan) && empty($user->kodeunit_samsat)) {
            $jenis_disposisi = DB::table('TBL_SATUAN_DISPOSISI')->where('ROLE', 'SUBAN')->get();
        } else {
            $jenis_disposisi = DB::table('TBL_SATUAN_DISPOSISI')->get();
        }


        $jenisPajak = RefJenisPajakCT::with(['jenis_pelayanan'])->get();
        $jenisPajak = $jenisPajak->filter(function ($value, $key) {
            return $value->jenis_pelayanan->count() > 0;
        });
        $allOption = new \stdClass;
        $allOption->jns_pajak = 'ALL';
        $allOption->nama_pajak = 'Semua Jenis Pajak';
        $jenisPajak->prepend($allOption);

        return view('petugas.disposisi', compact('user', 'title', 'jenisPajak', 'permohonan', 'jenis_pelayanan', 'sub_pelayanan', 'jenis_disposisi'));
    }

    public function input_disposisi_pelayanan(Request $request)
    {

        $noPelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
            ->select('NO_PELAYANAN')
            ->WHERE('M_PERMOHONAN_ID', $request->id_disposisi)
            ->get();

        $insertData = DB::table('TBL_M_PERMOHONAN_DISPOSISI')->insert(
            [
                'SATUAN_ID' => $request->satuan_pelayanan,
                'INSTRUKSI' => $request->instruksi_pelayanan,
                'NO_PELAYANAN' => $noPelayanan[0]->no_pelayanan,
                'CREATED_DATE' => date('Y-m-d H:i:s')
            ]
        );

        if ($insertData) {
            $affected = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                ->WHERE('M_PERMOHONAN_ID', $request->id_disposisi)
                ->update(['STATUS_PERMOHONAN' => 7]);
        }

        if ($insertData) {
            $status['status'] = 'success';
            $status['message'] = 'Data berhasil disimpan';
        } else {
            $status['status'] = 'error';
            $status['message'] = 'Terjadi kesalahan';
        }

        return $status;
    }

    public function detail_wp()
    {
        $user = Auth::User();
        $permohonan = MPermohonanPelayanan::where('M_PERMOHONAN_ID', $id)->first();
        return view('wp.pelayanan.detail_wp', compact('$permohonan'));
    }

    public function get_dtbphtb(Request $request)
    {
        $user = Auth::User();
        $columns = array(
            0 => 'kodedaftar',
            1 => 'sspd_input',
            2 => 'namawp',
            3 => 'nop',
            4 => 'status',
            5 => 'info',
        );

        $kantor = Auth::User()->kantor;

        $totalPelayanan = BPHTB::where('kdpropinsiop', 31)
            ->where('kddati2op', $kantor->kd_dati2)
            ->where('kdkecamatanop', $kantor->kd_kecamatan)
            ->where('status', '<>', 0)
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = empty($columns[$request->input('order.0.column')]) ? null : $columns[$request->input('order.0.column')];
        $dir =  empty($request->input('order.0.dir')) ? null : $request->input('order.0.dir');
        if (empty($request->input('search.value'))) {
            $bphtbs = BPHTB::where('kdpropinsiop', 31)
                ->where('kddati2op', $kantor->kd_dati2)
                ->where('kdkecamatanop', $kantor->kd_kecamatan)
                ->where('status', '<>', 0)
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $bphtbs = BPHTB::where('kdpropinsiop', 31)
                ->where('kddati2op', $kantor->kd_dati2)
                ->where('kdkecamatanop', $kantor->kd_kecamatan)
                ->where('status', '<>', 0)
                ->where(function ($query) use ($search) {
                    $query->where('namawp', 'LIKE', "%{$search}%")
                        ->orWhere('kodedaftar', 'LIKE', "%{$search}%")
                        ->orWhere('sspd_input', 'LIKE', "%{$search}%")
                        ->orWhere('nop', 'LIKE', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = BPHTB::where('kdpropinsiop', 31)
                ->where('kddati2op', $kantor->kd_dati2)
                ->where('kdkecamatanop', $kantor->kd_kecamatan)
                ->where('status', '<>', 0)
                ->where(function ($query) use ($search) {
                    $query->where('namawp', 'LIKE', "%{$search}%")
                        ->orWhere('kodedaftar', 'LIKE', "%{$search}%")
                        ->orWhere('sspd_input', 'LIKE', "%{$search}%")
                        ->orWhere('nop', 'LIKE', "%{$search}%");
                })
                ->count();
        }
        $data = array();
        if (!empty($bphtbs)) {
            foreach ($bphtbs as $bphtb) {
                $nestedData['kodedaftar'] = $bphtb->kodedaftar;
                $nestedData['tgl_permohonan'] = $bphtb->tgl_rekam;
                $nestedData['sspd_input'] = $bphtb->sspd_input;
                $nestedData['namawp'] = $bphtb->namawp;
                $nestedData['nop'] = $bphtb->nop;
                $nestedData['status'] = $bphtb->statusBPHTB->keterangan;
                $nestedData['info'] = '<div class="text-center">
                                        <div id="load' . $bphtb->sspdbphtbid . '" style="display: none;">
                                            <img src="' . asset('images/loads.gif') . '">
                                        </div>
                                        <div id="info' . $bphtb->sspdbphtbid . '">';
                $nestedData['info'] .= '<a href="javascript:void(0);" title="detail" onclick="detail_bphtb(' . $bphtb->sspdbphtbid . ');"><i class="glyphicon glyphicon-th-list"></i></a>';
                if ($bphtb->status == 1) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->sspdbphtbid . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve(' . $bphtb->sspdbphtbid . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Berkas" onclick="reject(' . $bphtb->sspdbphtbid . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                } else if ($bphtb->status == 2 || $bphtb->status == 3) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->sspdbphtbid . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $bphtb->sspdbphtbid . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($user->jabatanid == 1 && $bphtb->status == 8) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->sspdbphtbid . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tanda Tangani Dokumen" onclick="sign_bphtb(' . $bphtb->sspdbphtbid . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
                if ($bphtb->status == 9) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/bphtb/buktibayar/' . $bphtb->kodedaftar) . '" target="_blank" title="Cetak SSPD BPHTB" class="glyphicon glyphicon-print"></a>';
                }
                $nestedData['info'] .= '</div></div>';
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function get_dtbphtbnew(Request $request, $jenispajak, $pelayananid, $ref_status)
    {

        if($ref_status == 'x'){
            $sql_status = 'AND b.id_status_sspd = 99';
        }else{
            $sql_status = "AND b.id_status_sspd = '" . $ref_status . "'";
        }

        $user = Auth::User();
        $columns = array(
            0 => 'nopd',
            1 => 'NAMA',
            2 => 'nop_pbb',
            3 => 'tgl_rekam',
            4 => 'id_status_sspd',
            5 => 'info',
        );

        $kantor = Auth::User()->kantor;

        //    $databphtbnew = DB::select("SELECT a.nopd,a.id_nopd,b.id_status_sspd,e.NAMA,c.keterangan,d.kd_kecamatan,a.NOP_PBB FROM BPHTB_TBL_DAT_OBJEK a
        //    JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
        //    JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
        //    JOIN BPHTB_VW_BPHTB_V_DAT_NJOP d ON d.nop = a.NOP_PBB
        //    JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
        //    WHERE d.KD_KECAMATAN = '" . $kantor->kd_kecamatan . "' and d.KD_DATI2 = '" . $kantor->kd_dati2 . "'
        //  ");
        $nop =  "31".$kantor->kd_dati2."".$kantor->kd_kecamatan;

        // $databphtbnew = DB::select("SELECT a.nopd,a.id_nopd,b.id_status_sspd,e.NAMA,c.keterangan,SUBSTR(b.NOP,5,3) kd_kecamatan,a.NOP_PBB
        //     FROM BPHTB_TBL_DAT_OBJEK a
        //     JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
        //     JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
        //     JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
        //     WHERE SUBSTR(b.NOP,0,7) =  '" . $nop . "' $sql_status
        // ");
        // $totalPelayanan = count($databphtbnew);
        $databphtbnew = DB::select("SELECT b.id_nopd, b.nop, b.id_status_sspd FROM TMP_DAT_SSPD_BPHTB b
            JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
            WHERE SUBSTR(b.NOP,0,7) =  '" . $nop . "' $sql_status
        ");
        $totalPelayanan = count($databphtbnew);
        //dd($kantor->kd_kecamatan);
        /*$totalPelayanan = BPHTBNEW::where('kdpropinsiop', 31)
            ->where('kddati2op', $kantor->kd_dati2)
            ->where('kdkecamatanop', $kantor->kd_kecamatan)
            ->where('status', '<>', 0)
            ->count();*/
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if (empty($request->input('search.value'))) {
            // $bphtbs = DB::select("SELECT a.nopd,a.id_nopd,e.NAMA,b.id_status_sspd,a.tgl_rekam,c.keterangan,d.kd_kecamatan,a.NOP_PBB FROM BPHTB_TBL_DAT_OBJEK a
            //                       JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
            //                       JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
            //                       JOIN BPHTB_VW_BPHTB_V_DAT_NJOP d ON d.nop = a.NOP_PBB
            //                       JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
            //                       WHERE d.KD_KECAMATAN = '" . $kantor->kd_kecamatan . "'
            //                       and d.KD_DATI2 = '" . $kantor->kd_dati2 . "'
            //                       ORDER BY b.id_status_sspd DESC, " . $order . " " . $dir . "
            //                       OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
            //                     ");
            $bphtbs = DB::select("SELECT a.nopd,a.id_nopd,e.NAMA,b.id_status_sspd,a.tgl_rekam,c.keterangan,SUBSTR(B.NOP,5,3) kd_kecamatan,a.NOP_PBB FROM BPHTB_TBL_DAT_OBJEK a
                JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
                JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
                JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
                WHERE SUBSTR(B.NOP,0,7) =  '" . $nop . "' $sql_status
                OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
            ");
        } else {
            $search = $request->input('search.value');

            // $bphtbs = DB::select("SELECT a.nopd,a.id_nopd,e.NAMA,b.id_status_sspd,a.tgl_rekam,c.keterangan,d.kd_kecamatan,a.NOP_PBB FROM BPHTB_TBL_DAT_OBJEK a
            //                       JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
            //                       JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
            //                       JOIN BPHTB_VW_BPHTB_V_DAT_NJOP d ON d.nop = a.NOP_PBB
            //                       JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
            //                       WHERE d.KD_KECAMATAN = '" . $kantor->kd_kecamatan . "' AND
            //                       e.NAMA LIKE '%" . strtoupper($search) . "%' OR a.nopd LIKE '%" . strtoupper($search) . "%' OR a.NOP_PBB LIKE '%" . strtoupper($search) . "%'
            //                       and d.KD_DATI2 = '" . $kantor->kd_dati2 . "'
            //                       ORDER BY b.id_status_sspd DESC, " . $order . " " . $dir . "
            //                       OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
            //                     ");
            $bphtbs = DB::select("SELECT a.nopd,a.id_nopd,e.NAMA,b.id_status_sspd,a.tgl_rekam,c.keterangan,SUBSTR(B.NOP,5,3) kd_kecamatan,a.NOP_PBB FROM BPHTB_TBL_DAT_OBJEK  a
                    JOIN TMP_DAT_SSPD_BPHTB b ON a.ID_NOPD = b.ID_NOPD
                    JOIN TBL_REF_STATUS_BPHTB c ON b.id_status_sspd = c.id
                    JOIN BPHTB_TBL_DAT_SUBJEK e ON e.id_npwpd = a.ID_NPWPD
                    WHERE SUBSTR(B.NOP,0,7) =  '" . $nop . "' $sql_status AND
                    (e.NAMA LIKE '".strtoupper($search)."%' OR a.nopd = '".strtoupper($search)."' OR a.NOP_PBB = '".strtoupper($search)."')
                    OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
            ");

            $totalFiltered = count($bphtbs);
        }

        $data = array();
        if (!empty($bphtbs)) {
            foreach ($bphtbs as $bphtb) {
                $nestedData['nopd'] = $bphtb->nopd;
                $nestedData['NAMA'] = $bphtb->nama;
                $nestedData['nop_pbb'] = $bphtb->nop_pbb;
                $nestedData['tgl_rekam'] = $bphtb->tgl_rekam;
                $nestedData['keterangan'] = $bphtb->keterangan;
                $nestedData['info'] = '<div class="text-center">
                                        <div id="load' . $bphtb->id_nopd . '" style="display: none;">
                                            <img src="' . asset('images/loads.gif') . '">
                                        </div>
                                        <div id="info' . $bphtb->id_nopd . '">';
                $nestedData['info'] .= '<a href="javascript:void(0);" title="detail" onclick="detail_bphtb(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-th-list"></i></a>';
                if ($bphtb->id_status_sspd == 1 || $bphtb->id_status_sspd == 99) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Dikembalikan ke WP" onclick="reject(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                } else if ($bphtb->id_status_sspd == 2 || $bphtb->id_status_sspd == 3) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($user->jabatanid == 1 && $bphtb->id_status_sspd == 8) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tanda Tangani Dokumen" onclick="sign_bphtb(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
                if ($bphtb->id_status_sspd == 9) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/bphtb/buktibayar/' . $bphtb->id_nopd) . '" target="_blank" title="Cetak SSPD BPHTB" class="glyphicon glyphicon-print"></a>';
                }
                if($bphtb->id_status_sspd == 3 || $bphtb->id_status_sspd == 5 || $bphtb->id_status_sspd == 99 ) {
                   // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Pemindahbukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                }
                $nestedData['info'] .= '</div></div>';
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);

    }

    public function get_dtbphtbnewpembebasan(Request $request)
    {
        $user = Auth::User();
        $columns = array(
            0 => 'nopd',
            1 => 'NAMA',
            2 => 'nop_pbb',
            3 => 'keterangan',
            4 => 'info',
        );

        $kantor = Auth::User()->kantor;

        $databphtbnew = DB::table('BPHTB_TBL_DAT_OBJEK AS a')
            ->select('a.nopd', 'a.id_nopd', 'a.tgl_rekam', 'b.id_status_sspd', 'e.NAMA', 'c.keterangan', 'd.kd_kecamatan', 'a.NOP_PBB')
            ->join('TMP_DAT_SSPD_BPHTB AS b', 'a.ID_NOPD', '=', 'b.ID_NOPD')
            ->join('TBL_REF_STATUS_BPHTB AS c', 'b.id_status_sspd', '=', 'c.id')
            ->join('BPHTB_VW_BPHTB_V_DAT_NJOP AS d', 'a.NOP_PBB', '=', 'd.nop')
            ->join('BPHTB_TBL_DAT_SUBJEK AS e', 'a.ID_NPWPD', '=', 'e.ID_NPWPD')
            ->where('d.KD_KECAMATAN', $kantor->kd_kecamatan)->where('b.IS_PEMBEBASAN', 1)
            ->where('d.KD_DATI2', $kantor->kd_dati2)
            ->orderBy('b.id_status_sspd', 'DESC')
            ->orderBy('a.tgl_rekam', 'DESC');

        $totalPelayanan = $databphtbnew->count();

        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if (empty($request->input('search.value'))) {
            $bphtbs = $databphtbnew->orderBy($order, $dir)->skip($start)->take($limit)->get();
        } else {
            $search = $request->input('search.value');
            $bphtbs = $databphtbnew->where('e.NAMA', 'like', '%' . strtoupper($search) . '%')
                ->orWhere('a.nopd', 'like', '%' . strtoupper($search) . '%')
                ->orWhere('a.NOP_PBB', 'like', '%' . strtoupper($search) . '%')
                ->orderBy($order, $dir)->skip($start)->take($limit)->get();
            $totalFiltered = count($bphtbs);
        }
        $data = array();
        if (!empty($bphtbs)) {
            foreach ($bphtbs as $bphtb) {
                $nestedData['nopd'] = $bphtb->nopd;
                $nestedData['NAMA'] = $bphtb->nama;
                $nestedData['nop_pbb'] = $bphtb->nop_pbb;
                $nestedData['tgl_rekam'] = $bphtb->tgl_rekam;
                $nestedData['keterangan'] = $bphtb->keterangan;
                $nestedData['info'] = '<div class="text-center">
                                        <div id="load' . $bphtb->id_nopd . '" style="display: none;">
                                            <img src="' . asset('images/loads.gif') . '">
                                        </div>
                                        <div id="info' . $bphtb->id_nopd . '">';
                $nestedData['info'] .= '<a href="javascript:void(0);" title="detail" onclick="detail_bphtb(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-th-list"></i></a>';
                if ($bphtb->id_status_sspd == 1 || $bphtb->id_status_sspd == 99) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Dikembalikan ke WP" onclick="reject(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                } else if ($bphtb->id_status_sspd == 2 || $bphtb->id_status_sspd == 3) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($user->jabatanid == 1 && $bphtb->id_status_sspd == 8) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tanda Tangani Dokumen" onclick="sign_bphtb(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
                if ($bphtb->id_status_sspd == 9) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/bphtb/buktibayar/' . $bphtb->id_nopd) . '" target="_blank" title="Cetak SSPD BPHTB" class="glyphicon glyphicon-print"></a>';
                }
                if ($bphtb->id_status_sspd == 3 || $bphtb->id_status_sspd == 5 || $bphtb->id_status_sspd == 99){
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Pemindahbukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                }
                $nestedData['info'] .= '</div></div>';
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function get_dtbphtbnewpengurangan(Request $request)
    {
        $user = Auth::User();
        $columns = array(
            0 => 'nopd',
            1 => 'NAMA',
            2 => 'nop_pbb',
            3 => 'keterangan',
            4 => 'info',
        );

        $kantor = Auth::User()->kantor;

        $databphtbnew = DB::table('BPHTB_TBL_DAT_OBJEK AS a')
            ->select('a.nopd', 'a.id_nopd', 'a.tgl_rekam', 'b.id_status_sspd', 'e.NAMA', 'c.keterangan', 'd.kd_kecamatan', 'a.NOP_PBB')
            ->join('TMP_DAT_SSPD_BPHTB AS b', 'a.ID_NOPD', '=', 'b.ID_NOPD')
            ->join('TBL_REF_STATUS_BPHTB AS c', 'b.id_status_sspd', '=', 'c.id')
            ->join('BPHTB_VW_BPHTB_V_DAT_NJOP AS d', 'a.NOP_PBB', '=', 'd.nop')
            ->join('BPHTB_TBL_DAT_SUBJEK AS e', 'a.ID_NPWPD', '=', 'e.ID_NPWPD')
            ->where('d.KD_KECAMATAN', $kantor->kd_kecamatan)->where('b.is_pengurangan', 1)
            ->where('d.KD_DATI2', $kantor->kd_dati2)
            ->orderBy('b.id_status_sspd', 'DESC')
            ->orderBy('a.tgl_rekam', 'DESC');

        $totalPelayanan = $databphtbnew->count();

        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if (empty($request->input('search.value'))) {
            $bphtbs = $databphtbnew->orderBy($order, $dir)->skip($start)->take($limit)->get();
        } else {
            $search = $request->input('search.value');
            $bphtbs = $databphtbnew->where('e.NAMA', 'like', '%' . strtoupper($search) . '%')
                ->orWhere('a.nopd', 'like', '%' . strtoupper($search) . '%')
                ->orWhere('a.NOP_PBBs', 'like', '%' . strtoupper($search) . '%')
                ->orderBy($order, $dir)->skip($start)->take($limit)->get();
            $totalFiltered = count($bphtbs);
        }
        $data = array();
        if (!empty($bphtbs)) {
            foreach ($bphtbs as $bphtb) {
                $nestedData['nopd'] = $bphtb->nopd;
                $nestedData['NAMA'] = $bphtb->nama;
                $nestedData['nop_pbb'] = $bphtb->nop_pbb;
                $nestedData['tgl_rekam'] = $bphtb->tgl_rekam;
                $nestedData['keterangan'] = $bphtb->keterangan;
                $nestedData['info'] = '<div class="text-center">
                                        <div id="load' . $bphtb->id_nopd . '" style="display: none;">
                                            <img src="' . asset('images/loads.gif') . '">
                                        </div>
                                        <div id="info' . $bphtb->id_nopd . '">';
                $nestedData['info'] .= '<a href="javascript:void(0);" title="detail" onclick="detail_bphtb(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-th-list"></i></a>';
                if ($bphtb->id_status_sspd == 1 || $bphtb->id_status_sspd == 99) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Dikembalikan ke WP" onclick="reject(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                } else if ($bphtb->id_status_sspd == 2 || $bphtb->id_status_sspd == 3) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $bphtb->sspdbphtbid . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                if ($user->jabatanid == 1 && $bphtb->id_status_sspd == 8) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="pemindah bukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tanda Tangani Dokumen" onclick="sign_bphtb(' . $bphtb->id_nopd . ')"><i class="glyphicon glyphicon-pencil"></i></a>';
                }
                if ($bphtb->id_status_sspd == 9) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/bphtb/buktibayar/' . $bphtb->id_nopd) . '" target="_blank" title="Cetak SSPD BPHTB" class="glyphicon glyphicon-print"></a>';
                }
                if($bphtb->id_status_sspd == 3 || $bphtb->id_status_sspd == 5 || $bphtb->id_status_sspd == 99 ){
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Pemindahbukuan" onclick="pemindahbukuan(' . $bphtb->id_nopd . ');"><i class="glyphicon glyphicon-retweet"></i></a>';
                }
                $nestedData['info'] .= '</div></div>';
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function bphtb_pemindahbukuan_cek(Request $request) {
        $id_nopd = $request->id;
        $bphtb = BPHTBNEW::join(
            'BPHTB_TBL_DAT_OBJEK',
            'BPHTB_TBL_DAT_OBJEK.id_nopd',
            '=',
            'TMP_DAT_SSPD_BPHTB.id_nopd'
        // ) -> join(
        //     'BPHTB_TBL_DAT_SUBJEK',
        //     'BPHTB_TBL_DAT_SUBJEK.id_npwpd',
        //     '=',
        //     'BPHTB_TBL_DAT_OBJEK.id_npwpd'
        // ) -> join(
        //     'BPHTB_TBL_DAT_SUBJEK_PRIBADI',
        //     'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd',
        //     '=',
        //     'BPHTB_TBL_DAT_SUBJEK.id_npwpd'
        ) -> where('BPHTB_TBL_DAT_OBJEK.id_nopd', $id_nopd) -> first();
        $bphtb -> bphtb_harus_dibayar_sspd = fnumber(
            $bphtb -> bphtb_harus_dibayar_sspd
        );
        return json_encode($bphtb);
    }

    public function bphtb_pemindahbukuan(Request $request) {
        $bphtb = BPHTBNEW::join(
            'BPHTB_TBL_DAT_OBJEK',
            'BPHTB_TBL_DAT_OBJEK.id_nopd',
            '=',
            'TMP_DAT_SSPD_BPHTB.id_nopd'
        // ) -> join(
        //     'BPHTB_TBL_DAT_SUBJEK',
        //     'BPHTB_TBL_DAT_SUBJEK.id_npwpd',
        //     '=',
        //     'BPHTB_TBL_DAT_OBJEK.id_npwpd'
        // ) -> join(
        //     'BPHTB_TBL_DAT_SUBJEK_PRIBADI',
        //     'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd',
        //     '=',
        //     'BPHTB_TBL_DAT_SUBJEK.id_npwpd'
        ) -> where('BPHTB_TBL_DAT_OBJEK.nopd', $request -> cek) -> first();
        $bphtb -> bphtb_harus_dibayar_sspd = fnumber(
            $bphtb -> bphtb_harus_dibayar_sspd
        );
        return json_encode($bphtb);
    }


    public function update_pemindahbukuan(Request $request)
    {   $id_nopd_sumber = $request->id_nopd_sumber;
        $id_nopd_tujuan = $request->id_nopd_tujuan;

        if (!empty($id_nopd_sumber) && !empty($id_nopd_tujuan) && $id_nopd_sumber != null && $id_nopd_tujuan != null) {
            DB::connection('oracle')->beginTransaction();
            DB::connection('coretax')->beginTransaction();
            $bayarpajakhis = MBayarPajakHistory::where('kode', $id_nopd_sumber)->first();
            if(!empty($bayarpajakhis)){
                try {
                    $bayarpajakhistory = MBayarPajakHistory::where('KODE',$id_nopd_sumber)
                        ->update(['KODE' => $id_nopd_tujuan]);
                    if($bayarpajakhistory){
                        DatPembayaran::where('ID_NOPD', $id_nopd_sumber)
                            ->update(['ID_NOPD' => $id_nopd_tujuan]);
                    } else {
                        DB::connection('oracle')->rollback();
                        DB::connection('coretax')->rollback();
                        $data['status'] = 'error';
                        $data['message'] = 'Kode Bayar Gagal Dipindahkan';
                        return json_encode($data);
                    }

                    $bayarpajakid = MBayarPajak::select('BAYARPAJAKID')->where(
                        'KODE',$id_nopd_tujuan)->first();
                    if($request->sspdtujuan == 2){
                        BPHTBNEW::where('ID_NOPD', $id_nopd_tujuan)
                        ->update(['ID_STATUS_SSPD' => 4]);
                    }
                    BPHTBNEW::where('ID_NOPD', $id_nopd_sumber)
                            ->update(['ID_STATUS_SSPD' => 2]);

                    // dd($bayarpajakid);
                    if(!empty($bayarpajakid)){
                        MBayarPajak::where('BAYARPAJAKID', $bayarpajakid->bayarpajakid)->delete();
                        DBayarPajak::where('BAYARPAJAKID', $bayarpajakid->bayarpajakid)->delete();
                    }
                    $user = Auth::User();
                    $nip=$user->username;
                    LogPBK::insert(
                        [
                            'ID_NOPD_SOURCE' => $id_nopd_sumber,
                            'ID_NOPD_TARGET' => $id_nopd_tujuan,
                            'NIP_PETUGAS' => $nip,
                            "TGL_REKAM" => date('Y-m-d H:i:s')
                        ]
                    );
                } catch (Exception $ex) {
                    $data['status'] = 'error';
                    $data['message'] = 'Kode Bayar gagal dipindahkan!';
                    DB::connection('oracle')->rollback();
                    DB::connection('coretax')->rollback();
                }
                $data['status'] = 'success';
                $data['message'] = 'Kode Bayar berhasil dipindahkan!';
                DB::commit();
                DB::connection('coretax')->commit();
                return json_encode($data);
             } else {
                $data['status'] = 'error';
                $data['message'] = 'Kode Bayar Gagal Dipindahkan';
                return json_encode($data);
             }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Bayar Gagal Dipindahkan';
            return json_encode($data);
        }
    }

    public function bphtb_detail(Request $request)
    {
        $user = Auth::User();
        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
            ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
        if (!$bphtb) {
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
        }
        if($bphtb->is_pengurangan == 1 || $bphtb->is_pembebasan == 2){
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->orderBy('TMP_REG_DETAIL.id_pelayanan_detail', 'ASC')->first();
            if(!$bphtb){
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->orderBy('TMP_REG_DETAIL.id_pelayanan_detail', 'ASC')->first();
            }
        }
        if($bphtb->id_status_sspd == 3 && !$bphtb->is_pengurangan == 1 && !$bphtb->is_pembebasan == 2){
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                           ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                           ->leftjoin('TBL_SSPD_BPHTB_PETUGAS', 'TBL_SSPD_BPHTB_PETUGAS.IDSSPDBPHTB', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                           ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
            if(!$bphtb){
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                    ->leftjoin('TMP_REG_DETAIL', 'TMP_REG_DETAIL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                    ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                    ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                    ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->orderBy('TMP_REG_DETAIL.id_pelayanan_detail', 'ASC')->first();
            }
        }
        if ($bphtb->id_status_sspd == 3 && !$bphtb->is_pengurangan == 1) {
            $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                ->join('BPHTB_TBL_DAT_SUBJEK_PRIBADI', 'BPHTB_TBL_DAT_SUBJEK_PRIBADI.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                ->leftjoin('TBL_SSPD_BPHTB_PETUGAS', 'TBL_SSPD_BPHTB_PETUGAS.IDSSPDBPHTB', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
            if (!$bphtb) {
                $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                    ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
                    ->join('BPHTB_TBL_DAT_SUBJEK_BADAN', 'BPHTB_TBL_DAT_SUBJEK_BADAN.id_npwpd', '=', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd')
                    ->leftjoin('TBL_SSPD_BPHTB_PETUGAS', 'TBL_SSPD_BPHTB_PETUGAS.IDSSPDBPHTB', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                    ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->id)->first();
            }
        }
        if (!empty($bphtb->rt && !empty($bphtb->rw))) {
            $kdposwp = !empty($bphtb->kd_pos) ? ' Kode Pos ' . $bphtb->kd_pos : '';
            $bphtb->alamat = $bphtb->alamat . ' ' . $bphtb->rwwp . $kdposwp;
        }
        if (!empty($bphtb->rt && !empty($bphtb->rw))) {
            $kdposop = !empty($bphtb->kd_pos) ? ' Kode Pos ' . $bphtb->kd_pos : '';
            $bphtb->alamat = $bphtb->alamat . ' ' . $bphtb->rwop . $kdposop;
        }
        $bphtb->kd_perolehan = $bphtb->kd_perolehan;
        $luasnjoptanah = $bphtb->njopbumi * $bphtb->luas_bumi;
        $luasnjopbangunan = $bphtb->njopbangunan * $bphtb->luasbangunan;
        $bphtb->namawp = $bphtb->nama;
        $bphtb->nikwp = $bphtb->npwpd;
        $bphtb->npwpwp = $bphtb->npwpd_new;
        $bphtb->alamatwp = $bphtb->alamat;
        $bphtb->telpwp = $bphtb->telepon;
        $bphtb->emailwp = $bphtb->email;
        // $bphtb->propinsiwp = 'DKI JAKARTA';
        $bphtb->kebangsaan = $bphtb->kebangsaan;
        $ref_kebangsaan = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kebangsaan)->where('status_aktif', 'Y')->first();
        if (isset($ref_kebangsaan->nm_lookup)) {
            $bphtb->kebangsaan = $ref_kebangsaan->nm_lookup;
        } else {
            $bphtb->kebangsaan = "-";
        }
        if (isset($bphtb->negara_asal)) {
            $bphtb->negara_asal = $bphtb->negara_asal;
        } else {
            $bphtb->negara_asal = "-";
        }
        if (isset($bphtb->no_paspor)) {
            $bphtb->no_paspor = $bphtb->no_paspor;
        } else {
            $bphtb->no_paspor = "-";
        }

        // $bphtb->luastanah = fnumber($bphtb->luas_bumi);
        // $bphtb->luasbangunan = fnumber($bphtb->luasbangunan);
        // $bphtb->njoptanah = fnumber($bphtb->njopbumi);
        // $bphtb->njopbangunan = fnumber($bphtb->njopbangunan);
        // $bphtb->njopbumim2 = fnumber($luasnjoptanah);
        // $bphtb->njopbangunanm2 = fnumber($luasnjopbangunan);
        $bphtb->luas_bumi = fnumber($bphtb->luas_bumi);
        $bphtb->luasbangunan = fnumber($bphtb->luasbangunan);
        $bphtb->luas_bumi_bersama = fnumber($bphtb->luasbumibersama);
        $bphtb->luasbangunanbersama = fnumber($bphtb->luasbangunanbersama);
        $bphtb->njopbumi = fnumber($bphtb->njopbumi);
        $bphtb->njopbangunan = fnumber($bphtb->njopbangunan);
        $bphtb->njopbumibersama = fnumber($bphtb->njopbumibersama);
        $bphtb->njopbangunanbersama = fnumber($bphtb->njopbangunanbersama);
        $bphtb->njopbumim2 = fnumber($bphtb->njopbumim2);
        $bphtb->njopbangunanm2 = fnumber($bphtb->njopbangunanm2);
        $bphtb->njopbumibersamam2 = fnumber($bphtb->njopbumibersamam2);
        $bphtb->njopbangunanbersamam2 = fnumber($bphtb->njopbangunanbersamam2);
        $bphtb->njop_total = fnumber($bphtb->njop_total);
        $bphtb->hrgtransaksi = fnumber($bphtb->hrgtransaksi);
        $bphtb->id_aphb = $bphtb->id_aphb;
        $bphtb->pembagi_aphb = $bphtb->pembagi_aphb;
        $bphtb->nilai_aphb = fnumber($bphtb->nilai_aphb);
        $bphtb->npop = fnumber($bphtb->npop);
        $bphtb->npopkp = fnumber($bphtb->npopkp);
        $bphtb->npoptkp = fnumber($bphtb->npoptkp);
        $bphtb->bphtb_terutang = fnumber($bphtb->bphtb_terutang);
        $bphtb->nilai_pengenaan_sspd = fnumber($bphtb->nilai_pengenaan_sspd);
        $bphtb->terbilangbphtb = strtoupper(terbilang($bphtb->bphtb_harus_dibayar_sspd, ' rupiah'));
        $bphtb->bphtb_harus_dibayar_sspd = fnumber($bphtb->bphtb_harus_dibayar_sspd);
        $bphtb->persen_pengurangan = fnumber($bphtb->persen_pengurangan);
        $bphtb->nilai_pengurangan = fnumber($bphtb->nilai_pengurangan);
        $bphtb->persen_pembebasan = fnumber($bphtb->persen_pembebasan);
        $bphtb->nilai_pembebasan = fnumber($bphtb->nilai_pembebasan);
        $bphtb->propinsiop = 'DKI JAKARTA';
        $bphtb->alamatop = $bphtb->jalan;
        $bphtb->kotaop = $bphtb->kota;
        $bphtb->kecamatanop = $bphtb->kecamatan;
        $bphtb->kelurahanop = $bphtb->kelurahan;
        $bphtb->namapenjual = $bphtb->nama_penjual;
        $bphtb->alamatpenjual = $bphtb->alamat_penjual;

        $bphtb->kotawp = $bphtb->kota;
        $bphtb->kecamatanwp = $bphtb->kecamatan;
        $bphtb->kelurahanwp = $bphtb->kelurahan;
        $bphtb->pesan_verifikasi = $bphtb->keterangan_tambahan;
        $bphtb->tgl_verifikasi = $bphtb->tgl_sspd;
        $bphtb->nip_approve = $bphtb->nip_petugas;
        $bphtb->nm_ppat = $bphtb->nama_ppat;
        if ($bphtb->id_jenis_objek == 2) {
            $ref_jenis_non = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kd_perolehan)->where('status_aktif', 'Y')->first();

            if (isset($ref_jenis_non->nm_lookup)) {
                $bphtb->jenisperolehan = $ref_jenis_non->nm_lookup;
            } else {
                $bphtb->jenisperolehan = "-";
            }
            $bphtb->jenisobjek = "SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB NON-OBJEK";
        } else if ($bphtb->id_jenis_objek == 1) {
            $ref_jenis = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->kd_perolehan)->where('status_aktif', 'Y')->first();

            if (isset($ref_jenis->nm_lookup)) {
                $bphtb->jenisperolehan = $ref_jenis->nm_lookup;
            } else {
                $bphtb->jenisperolehan = "-";
            }
            $bphtb->jenisobjek = "SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB OBJEK";
        } else {
            $bphtb->jenisobjek = "SURAT SETORAN PAJAK DAERAH (SSPD)";
        }
        $ref_jenis_aphb = RefParam::select('id_param', 'lookup_id', 'nm_lookup', 'nom')->where('id_param', $bphtb->id_aphb)->where('jenis_id', 11)->where('group_id', '1')->where('status_aktif', 'Y')->first();
        if (isset($ref_jenis_aphb->nm_lookup)) {
            $bphtb->aphb = $ref_jenis_aphb->nm_lookup;
        } else {
            $bphtb->aphb = "-";
        }

        $folder = $bphtb->nik_ppat . 'depepe';
        $nik_npwp_kehakiman = $bphtb->nik_ppat;
        $jenis_pajak_id = '11';
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $destination = $pajakonlinefiles . '/development/pajakonline/' . $folder;

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $html = '';
        $i = 0;
        $no_urut = 1;
        if ($bphtb->is_pembebasan == 1) {
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 18
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // $no_urut = 18;
        } elseif ($bphtb->is_pengurangan == 1) {
            if($bphtb->id_jenis_pelayanan_det_split == 1100700){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1100701){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 1 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1100702){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 2 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1100703){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 3 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1100704){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 4 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // } elseif($bphtb->id_jenis_pelayanan_det_split == 1100705){
            // $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7 AND URUT_DETAIL_PELAYANAN = 2');
            // } elseif($bphtb->id_jenis_pelayanan_det_split == 1100706){
            // $dokpel =  DB::select('SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL WHERE ID_JNS_PAJAK = 11 AND URUT_PELAYANAN = 7 AND URUT_DETAIL_PELAYANAN = 2');
            }elseif($bphtb->id_jenis_pelayanan_det_split == 1100707){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 7 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }elseif($bphtb->id_jenis_pelayanan_det_split == 1100708){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 8 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }elseif($bphtb->id_jenis_pelayanan_det_split == 1100709){
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 9 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }else{
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 7
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 99 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }
        } elseif($bphtb->is_pembebasan == 2) {
            if($bphtb->id_jenis_pelayanan_det_split == 1101501) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 1 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1101502) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 2 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1101503) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 3 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } elseif($bphtb->id_jenis_pelayanan_det_split == 1101504) {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 4 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            } else {
                $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
                WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 15
                AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 99 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            }
        } else {
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");
            // $no_urut = 1;
        }
        foreach ($dokpel as $dokumen) {
            $datDokumen = DokumenPendukungCoreTax::where('id_nopd', $request->id)->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
            $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen . ' (' . $dokumen->nm_sub_detail . ')' : $dokumen->lampiran_dokumen;
            // dd($datDokumen[0]->file_name);die;
            if (isset($datDokumen[0]->file_name)) {

                if ($dokumen->id_jenis_dokumen == 90035034) {

                    if (isset($datDokumen[$i]->file_name)) {

                        $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                        $href = url('petugas/pelayanan/preview_dokumen_bphtb/' . str_replace('/', '+', $filename) . "/" . $nik_npwp_kehakiman . "/" . $jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;
                    } else {
                        $filename = $dokumen->lampiran_dokumen;
                        $href = url('images/PPAT/no-image.jpg');
                        $src = asset('images/no-image.jpg');
                        $blank = "no-image.jpg";
                    }
                    $i++;
                } else {
                    $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                    $href = url('petugas/pelayanan/preview_dokumen_bphtb/' . str_replace('/', '+', $filename) . "/" . $nik_npwp_kehakiman . "/" . $jenis_pajak_id);
                    $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                    $blank = $filename;
                }
                $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="' . $src . '" class="img-responsive thumbnail" id="dokumen_photo' . $filename . '" style="max-width: 100%; max-height: 100px;">
                                </div>
                                <div style="float: left;">
                                    <strong>' . $caption_dok . '</strong><br>
                                    <span id="filename_dokumen' . $filename . '"><a href="' . $href . '" target="_blank">' . $blank . '</a></span>
                                </div>
                            </div>
                        </div>';
            } else {
                $folder = $user->nik . 'depepe';
                $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                // dd($info);die;
                $html .= '<div class="row clearfix">
                            <div class="col-xs-12">
                                <div style="width: 100px; float: left; margin-right: 15px;">
                                    <img src="' . $info->src . '" class="img-responsive thumbnail" id="dokumen_photo' . $dokumen->id_template_dok_pel . '" style="max-width: 100%; max-height: 100px;">
                                </div>
                                <div style="float: left;">
                                    <strong>' . $caption_dok . '</strong><br>
                                    <span id="filename_dokumen' . $dokumen->id_template_dok_pel . '"><a href="' . url('images/PPAT/' . $folder . '/' . $info->lampiran_dokumen) . '" target="_blank">' . $info->dokumen . '</a></span>
                                </div>
                            </div>
                        </div>';
            }
        }
        if ($bphtb->is_pengurangan == 1) {
            $html .= '<h4>G. Dokumen Pendukung Pengurangan</h4>
                <hr>';
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");

            foreach ($dokpel as $dokumen) {
                $datDokumen = DokumenPendukungCoreTax::where('id_nopd', $request->id)->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
                $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen . ' (' . $dokumen->nm_sub_detail . ')' : $dokumen->lampiran_dokumen;
                // dd($datDokumen[0]->file_name);die;
                if (isset($datDokumen[0]->file_name)) {

                    if ($dokumen->id_jenis_dokumen == 90035034) {

                        if (isset($datDokumen[$i]->file_name)) {

                            $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                            $href = url('petugas/pelayanan/preview_dokumen_bphtb/' . str_replace('/', '+', $filename) . "/" . $nik_npwp_kehakiman . "/" . $jenis_pajak_id);
                            $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                            $blank = $filename;
                        } else {
                            $filename = $dokumen->lampiran_dokumen;
                            $href = url('images/PPAT/no-image.jpg');
                            $src = asset('images/no-image.jpg');
                            $blank = "no-image.jpg";
                        }
                        $i++;
                    } else {
                        $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                        $href = url('petugas/pelayanan/preview_dokumen_bphtb/' . str_replace('/', '+', $filename) . "/" . $nik_npwp_kehakiman . "/" . $jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;
                    }
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="' . $src . '" class="img-responsive thumbnail" id="dokumen_photo' . $filename . '" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>' . $caption_dok . '</strong><br>
                                        <span id="filename_dokumen' . $filename . '"><a href="' . $href . '" target="_blank">' . $blank . '</a></span>
                                    </div>
                                </div>
                            </div>';
                } else {
                    $folder = $user->nik . 'depepe';
                    $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                    // dd($info);die;
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="' . $info->src . '" class="img-responsive thumbnail" id="dokumen_photo' . $dokumen->id_template_dok_pel . '" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>' . $caption_dok . '</strong><br>
                                        <span id="filename_dokumen' . $dokumen->id_template_dok_pel . '"><a href="' . url('images/PPAT/' . $folder . '/' . $info->lampiran_dokumen) . '" target="_blank">' . $info->dokumen . '</a></span>
                                    </div>
                                </div>
                            </div>';
                }
            }
        } elseif($bphtb->is_pembebasan == 2){
            $html.= '<h4>G. Dokumen Pendukung Pembebasan 103</h4>
                <hr>';
            $dokpel =  DB::select("SELECT * FROM BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL JOIN BPHTB_TBL_DAT_DOKUMEN ON BPHTB_TBL_DAT_DOKUMEN.ID_JENIS_DOKUMEN = BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JENIS_DOKUMEN
            WHERE BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.ID_JNS_PAJAK = 11 AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_PELAYANAN = 1
            AND BPHTB_TBL_REF_TEMPLATE_DOKUMEN_PEL.URUT_DETAIL_PELAYANAN = 0 AND BPHTB_TBL_DAT_DOKUMEN.ID_NOPD = $request->id");

            foreach ($dokpel as $dokumen) {
                $datDokumen = DokumenPendukungCoreTax::where('id_nopd', $request->id)->where('id_jenis_dokumen', $dokumen->id_jenis_dokumen)->latest('tgl_rekam')->get();
                $caption_dok = $dokumen->nm_sub_detail ? $dokumen->lampiran_dokumen .' ('.$dokumen->nm_sub_detail.')' : $dokumen->lampiran_dokumen;
                // dd($datDokumen[0]->file_name);die;
                if(isset($datDokumen[0]->file_name)){

                    if($dokumen->id_jenis_dokumen == 90035034){

                        if(isset($datDokumen[$i]->file_name)){

                            $filename = str_replace("HCP://", "", $datDokumen[$i]->file_name);
                            $href = url('petugas/pelayanan/preview_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                            $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                            $blank = $filename;
                        } else{
                            $filename = $dokumen->lampiran_dokumen;
                            $href = url('images/PPAT/no-image.jpg');
                            $src = asset('images/no-image.jpg');
                            $blank = "no-image.jpg";
                        }
                        $i++;
                    } else{
                        $filename = str_replace("HCP://", "", $datDokumen[0]->file_name);
                        $href = url('petugas/pelayanan/preview_dokumen_bphtb/'. str_replace('/', '+', $filename)."/".$nik_npwp_kehakiman."/".$jenis_pajak_id);
                        $src = "http://10.15.90.96/assets/LOGO%20BAPENDA-01.png";
                        $blank = $filename;

                    }
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$src.'" class="img-responsive thumbnail" id="dokumen_photo'.$filename.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$filename.'"><a href="'.$href.'" target="_blank">'.$blank.'</a></span>
                                    </div>
                                </div>
                            </div>';
                } else{
                    $folder = $user->nik.'depepe';
                    $info = get_dokumen_info($bphtb->id_nopd, $dokumen->id_template_dok_pel, $folder, 'PPAT');
                    // dd($info);die;
                    $html .= '<div class="row clearfix">
                                <div class="col-xs-12">
                                    <div style="width: 100px; float: left; margin-right: 15px;">
                                        <img src="'.$info->src.'" class="img-responsive thumbnail" id="dokumen_photo'.$dokumen->id_template_dok_pel.'" style="max-width: 100%; max-height: 100px;">
                                    </div>
                                    <div style="float: left;">
                                        <strong>'.$caption_dok.'</strong><br>
                                        <span id="filename_dokumen'.$dokumen->id_template_dok_pel.'"><a href="'.url('images/PPAT/'.$folder.'/'.$info->lampiran_dokumen).'" target="_blank">'.$info->dokumen.'</a></span>
                                    </div>
                                </div>
                            </div>';
                }
            }
        }
        $bphtb->dokumen = $html;

        $listSubjek = $this->_getListNamaSubjekBphtb($bphtb->id_nopd);
        if (isset($listSubjek['listnama'], $listSubjek['listnpwpd'])) {
            $bphtb->nama = $listSubjek['listnama'];
            $bphtb->npwpd = $listSubjek['listnpwpd'];
        }

        return json_encode($bphtb);
    }

    function get_status_permohonan(){
        $statusPermohonans = RefStatusPermohonan::all();
        $listStatus = '';
        foreach ($statusPermohonans as $statusPermohonan) {
            $listStatus .= '<option value="' . $statusPermohonan->status_id . '">' . $statusPermohonan->keterangan_id . '</option>';
        }
        $listStatus.= '<option value="3" selected>PROSES VERIFIKASI PETUGAS</option>';
        return $listStatus;
    }

    function get_status_permohonan_bphtb(){
        $statusPermohonans = RefStatusPermohonanBPHTB::where('id' ,'!=', 0)->where('id' ,'!=', 1)->where('id' ,'!=', 6)->where('id' ,'!=', 7)->where('id' ,'!=', 8)->where('id' ,'!=', 99)->get();
        $listStatus = '';
        foreach ($statusPermohonans as $statusPermohonan) {
            $listStatus .= '<option value="' . $statusPermohonan->id . '">' . $statusPermohonan->keterangan . '</option>';
        }
        $listStatus.= '<option value="99" selected>SSPD DILAPORKAN</option>';
        return $listStatus;
    }


    public function get_dtpbb(Request $request, $jenispajak, $pelayananid, $ref_status)
    {
        $user = Auth::User();
        $columns = array(
            0 => 'no_pelayanan',
            1 => 'nopd_pemohon',
            2 => 'tgl_permohonan',
            3 => 'tgl_kirim',
            4 => 'nik_npwp_pemohon',
            5 => 'nama_pemohon',
            6 => 'status',
            7 => 'info',
        );
        $kantor = Auth::User()->kantor;
        $jenispajak = '14';

        if($ref_status == 'x'){
            $pbbs = DB::select("SELECT  a.no_pelayanan
                                FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                        JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                WHERE   a.kd_prop_op = 31
                                AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                AND     a.status_permohonan >= 3
                                AND     a.source in ('2')
                                ORDER BY a.status_permohonan ASC, a.tgl_permohonan ASC");
        } else {
            $pbbs = DB::select("SELECT  a.no_pelayanan
                                FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                        JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                WHERE   a.kd_prop_op = 31
                                AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                AND     a.status_permohonan IN ($ref_status)
                                AND     a.source in ('2')
                                ORDER BY a.status_permohonan ASC, a.tgl_permohonan ASC");
        }
        $totalPelayanan = count($pbbs);
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if (empty($request->input('search.value'))) {
            if($ref_status == 'x'){
            $pbbs = DB::select("SELECT  a.m_permohonan_id, a.no_pelayanan, a.nopd_pemohon, a.tgl_permohonan, a.tgl_kirim, a.nik_npwp_pemohon, a.nama_pemohon, a.status_permohonan, b.keterangan_id as keterangan_status
                                FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                        JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                WHERE   a.kd_prop_op = 31
                                AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                AND     a.status_permohonan >= 3
                                AND     a.source in ('2')
                                ORDER BY a.status_permohonan ASC, a.tgl_permohonan ASC
                                OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
                                ");
            } else {
                $pbbs = DB::select("SELECT  a.m_permohonan_id, a.no_pelayanan,a.nopd_pemohon, a.tgl_permohonan, a.tgl_kirim, a.nik_npwp_pemohon, a.nama_pemohon, a.status_permohonan, b.keterangan_id as keterangan_status
                                FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                        JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                WHERE   a.kd_prop_op = 31
                                AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                AND     a.status_permohonan IN ($ref_status)
                                AND     a.source in ('2')
                                ORDER BY a.status_permohonan ASC, a.tgl_permohonan ASC
                                OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
                                ");
            }

            // $pbbs = MpermohonanPelayanan::where('kd_prop_op', 31)
            //     ->where('kd_dati2_op', $kantor->kd_dati2)
            //     ->where('kd_kec_op', $kantor->kd_kecamatan)
            //     ->where('status_permohonan', '<>', 0)
            //     ->where('id_jenis_pajak', 14)
            //     ->offset($start)
            //     ->limit($limit)
            //     ->orderBy($order, $dir)
            //     ->get();
        } else {
            $search = $request->input('search.value');
            if($ref_status == 'x'){
                $pbbs = DB::select("SELECT  a.m_permohonan_id, a.no_pelayanan, a.nopd_pemohon, a.tgl_permohonan, a.tgl_kirim, a.nik_npwp_pemohon, a.nama_pemohon, a.status_permohonan, b.keterangan_id as keterangan_status
                                    FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                            JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                    WHERE   a.kd_prop_op = 31
                                    AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                    AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                    AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                    AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                    AND     a.status_permohonan >= 3
                                    AND     a.source in ('2')
                                    AND     ( a.nama_pemohon LIKE '%" . strtoupper($search) . "%' OR a.no_pelayanan LIKE '%" . strtoupper($search) . "%' OR a.nopd_pemohon LIKE '%" . strtoupper($search) . "%')
                                    ORDER BY " . $order . " " . $dir . "
                                    OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
                                    ");
            } else {
                $pbbs = DB::select("SELECT  a.m_permohonan_id, a.no_pelayanan, a.nopd_pemohon, a.tgl_permohonan, a.tgl_kirim, a.nik_npwp_pemohon, a.nama_pemohon, a.status_permohonan, b.keterangan_id as keterangan_status
                                    FROM    TBL_M_PERMOHONAN_PELAYANAN a
                                            JOIN TBL_REF_STATUS_PERMOHONAN b ON b.status_id = a.status_permohonan
                                    WHERE   a.kd_prop_op = 31
                                    AND     a.kd_dati2_op = '" . $kantor->kd_dati2 . "'
                                    AND     a.kd_kec_op = '" . $kantor->kd_kecamatan . "'
                                    AND     a.id_jenis_pajak = '" . $jenispajak . "'
                                    AND     a.id_jenis_pelayanan = '" . $pelayananid . "'
                                    AND     a.status_permohonan IN ($ref_status)
                                    AND     a.source in ('2')
                                    AND     ( a.nama_pemohon LIKE '%" . strtoupper($search) . "%' OR a.no_pelayanan LIKE '%" . strtoupper($search) . "%' OR a.nopd_pemohon LIKE '%" . strtoupper($search) . "%')
                                    ORDER BY " . $order . " " . $dir . "
                                    OFFSET '" . $start . "' ROWS FETCH FIRST '" . $limit . "' ROWS ONLY
                                    ");
            }

            $totalFiltered = count($pbbs);

            // $search = $request->input('search.value');
            // $pbbs = MpermohonanPelayanan::where('kd_prop_op', 31)
            //     ->where('kd_dati2_op', $kantor->kd_dati2)
            //     ->where('kd_kec_opx', $kantor->kd_kecamatan)
            //     ->where('status_permohonan', '<>', 0)
            //     ->where('id_jenis_pajak', 14)
            //     ->where(function ($query) use ($search) {
            //         $query->where('nama_pemohon', 'LIKE', "'%{$search}%'")
            //             ->orWhere('no_pelayanan', 'LIKE', "'%{$search}%'");

            //     })
            //     ->offset($start)
            //     ->limit($limit)
            //     ->orderBy($order, $dir)
            //     ->count();
        }
        $data = array();

        if (!empty($pbbs)) {
            foreach ($pbbs as $pbb) {
                $nestedData['no_pelayanan'] = $pbb->no_pelayanan;
                $nestedData['nopd_pemohon'] = $pbb->nopd_pemohon;
                $nestedData['tgl_permohonan'] = $pbb->tgl_permohonan;
                $nestedData['tgl_kirim'] = $pbb->tgl_kirim;
                $nestedData['nik_npwp_pemohon'] = $pbb->nik_npwp_pemohon;
                $nestedData['nama_pemohon'] = $pbb->nama_pemohon;
                $nestedData['status'] = $pbb->keterangan_status;
                // $nestedData['info'] = '<div class="text-center">
                //                         <div id="load' . $pbb->no_pelayanan . '" style="display: none;">
                //                             <img src="' . asset('images/loads.gif') . '">
                //                         </div>
                //                         <div id="info' . $pbb->no_pelayanan . '">';

                $nestedData['info'] = '<div id="loader' . $pbb->m_permohonan_id . '" style="display: none;">
                                        <img src="' . asset('images/loads.gif') . '">
                                        </div>
                                        <div id="action' . $pbb->m_permohonan_id . '">';

                // New Visual
                $sts_permohonan = $pbb->status_permohonan;
                $btn_disbled = 'style="color:grey;opacity:0.25"';

                // Detail
                $btn_dtl = '<td><a href="javascript:void(0)" onclick="detail_pbb(' . $pbb->m_permohonan_id . ')" title="Detail"><i class="glyphicon glyphicon-th-list"></i></a></td>';

                $btn_app = '<td><a href="javascript:void(0)" title="Terima Berkas"><i class="glyphicon glyphicon-ok" ' . $btn_disbled . '></i></a></td>';
                $btn_rjc = '<td><a href="javascript:void(0)" title="Tolak Berkas"><i class="glyphicon glyphicon-remove" ' . $btn_disbled . '></i></a></td>';
                $btn_psn = '<td><a href="javascript:void(0)" title="Kirim Pesan"><i class="glyphicon glyphicon-comment" ' . $btn_disbled . '></i></a></td>';
                $btn_ket = '<td><a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" ' . $btn_disbled . '></i></a></td>';
                $btn_ttd = '<td><a href="javascript:void(0)" title="Cetak Tanda Terima"><i class="glyphicon glyphicon-print" ' . $btn_disbled . '></i></a></td>';
                $btn_srt = '<td><a href="javascript:void(0)" title="Lihat SK"><i class="glyphicon glyphicon-file" ' . $btn_disbled . '></i></a></td>';
                $btn_pdf = '<td><a href="javascript:void(0)" title="Download Surat Permohonan"><i class="glyphicon glyphicon-save" '.$btn_disbled.'></i></a></td>';

                if ($sts_permohonan == 3) {
                    $btn_app = '<td><a href="javascript:void(0)" onclick="approvePbb(' . $pbb->m_permohonan_id . ')" title="Terima Berkas"><i class="glyphicon glyphicon-ok"></i></a></td>';
                    $btn_rjc = '<td><a href="javascript:void(0)" onclick="rejectPbb(' . $pbb->m_permohonan_id . ')" title="Tolak Berkas"><i class="glyphicon glyphicon-remove"></i></a></td>';
                    $btn_psn = '<td><a href="javascript:void(0)" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
                }

                if ($sts_permohonan == 4 || $sts_permohonan == 5) {
                    $btn_psn = '<td><a href="javascript:void(0)" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
                    $btn_ket = '<td><a href="javascript:void(0)" onclick="get_pesan_petugas(' . $pbb->m_permohonan_id . ')" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope"></i></a></td>';
                }

                if ($sts_permohonan == 7) {
                    $btn_psn = '<td><a href="javascript:void(0)" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
                    $btn_ttd = '<td><a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$pbb->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }

                if ($sts_permohonan == 6) {
                    $btn_ttd = '<td><a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$pbb->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                    $btn_srt = '<td><a  href="javascript:void(0)" onclick="detail_foto(' . $pbb->m_permohonan_id . ')" title="Lihat SK"><i class="glyphicon glyphicon-file"></i></a></td>';
                }

                $surat = MPermohonanPelayanan::where('m_permohonan_id', $pbb->m_permohonan_id)->first();
                if($surat->id_jenis_pelayanan == '14007' || $surat->id_jenis_pelayanan == '14015'){
                    $btn_pdf = '<td><a href="'.url("petugas/pelayanan/download_permohonan_pbb/$surat->nama_file_srt/$surat->m_permohonan_id").'" title="Download Surat Permohonan" target="_blank"><i class="glyphicon glyphicon-save"></i></a>';
                }
                /*
                $btn_app = '<td><a href="javascript:void(0)" onclick="approvePbb('.$pbb->m_permohonan_id.')" title="Terima Berkas"><i class="glyphicon glyphicon-ok"></i></a></td>';
                $btn_rjc = '<td><a href="javascript:void(0)" onclick="rejectPbb('.$pbb->m_permohonan_id.')" title="Tolak Berkas"><i class="glyphicon glyphicon-remove"></i></a></td>';
                $btn_psn = '<td><a href="javascript:void(0)" onclick="sendChat('.$pbb->m_permohonan_id.', \' pbb\')" title="Kirim Pesan"><i class="glyphicon glyphicon-comment"></i></a></td>';
                $btn_ket = '<td><a href="javascript:void(0)" onclick="get_pesan_petugas('.$pbb->m_permohonan_id.')" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope"></i></a></td>';
                $btn_ttd = '<td><a href="'.url("/wp/pelayanan/cetak_permohonan_pelayanan/$pbb->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                $btn_srt = '<td><a  href="javascript:void(0)" onclick="detail_foto('.$pbb->m_permohonan_id.')" title="Lihat SK"><i class="glyphicon glyphicon-file"></i></a></td>';
*/
                $btn_row1 =  $btn_dtl . $btn_app . $btn_rjc . $btn_ttd;
                if(!empty($surat->nama_file_srt)){
                    $btn_row2 =  $btn_psn . $btn_ket . $btn_srt . $btn_pdf;
                } else {
                    $btn_row2 =  $btn_psn . $btn_ket . $btn_srt;
                }

                $nestedData['info'] .=
                    '<center>
                        <table border="0" cellpadding="0" cellspacing="0">
                            <tr>
                                ' . $btn_row1 . '
                            </tr>
                            <tr>
                                ' . $btn_row2 . '
                            </tr>
                        </table>
                    </center>';
                $nestedData['info'] .= '</div>';
                /*
                $nestedData['info'] .= '<a href="javascript:void(0);" title="detail" onclick="detail_pbb(' . $pbb->m_permohonan_id . ');"><i class="glyphicon glyphicon-th-list"></i></a>';
                if ($pbb->status_permohonan == 3 ) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approvePbb(' . $pbb->m_permohonan_id . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Berkas" onclick="rejectPbb(' . $pbb->m_permohonan_id . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $pbb->no_pelayanan . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pbb->no_pelayanan . ', \' bphtb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                }
                else if ($pbb->status_permohonan == 4 || $pbb->status_permohonan == 5 ) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $pbb->no_pelayanan . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$pbb->m_permohonan_id.')"></i></a>';
                }
                else if ($pbb->status_permohonan == 7) {
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(' . $pbb->no_pelayanan . ')"><i class="glyphicon glyphicon-info-sign"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pbb->m_permohonan_id . ', \' pbb\')"><i class="glyphicon glyphicon-comment"></i></a>';
                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/add_images/$pbb->m_permohonan_id") . '" title="Upload Berkas Selesai" target="_blank"><i class="glyphicon glyphicon glyphicon-picture"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$pbb->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }
                else if ($pbb->status_permohonan == 6) {
                    // $nestedData['info'] .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $pbb->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Lihat SK" onclick="detail_foto(\'' . $pbb->m_permohonan_id . '\');"><i class="glyphicon glyphicon-triangle-top"></i></a>';
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$pbb->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }
                $nestedData['info'] .= '</div></div>';
                */
                $data[] = $nestedData;
            }
        }

        // dd($data);
        // die();

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function bphtb_approve(Request $request)
    {
        DB::beginTransaction();
        $bphtb = BPHTBNEW::join('CORETAX_NG.DAT_OBJEK', 'CORETAX_NG.DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
            ->join('CORETAX_NG.DAT_SUBJEK', 'CORETAX_NG.DAT_SUBJEK.id_npwpd', '=', 'CORETAX_NG.DAT_OBJEK.id_npwpd')
            ->where('CORETAX_NG.DAT_OBJEK.id_nopd', $request->sspdbphtbid)->first();

        // $bphtbApproved = BPHTBNEW::where("ID_NOPD", $request->sspdbphtbid)->update([
        //     "KETERANGAN_TAMBAHAN" => $request->keterangan,
        //     "TGL_SSPD" => date('Y-m-d H:i:s'),
        //     "ID_STATUS_SSPD" => 2,
        // ]);

        $bphtbApproved = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where("ID_NOPD", $request->sspdbphtbid)->update([
            "KETERANGAN_TAMBAHAN" => $request->keterangan,
            "TGL_SSPD" => date('Y-m-d H:i:s'),
            "ID_STATUS_SSPD" => 2,
        ]);
        DB::commit();

        $mbayarpajak = MBayarPajak::where('kode', $bphtb->id_nopd)->first();

        if ($bphtb->id_jenis_objek == 1 && $bphtb->is_pembebasan != 1) {
            $pembayaran = DB::table('CORETAX_NG.DAT_PEMBAYARAN')->where("kode_bayar", $mbayarpajak->kodebayar)->update([
                "id_jenis_setoran" => 11009001,
                "id_npwpd" => $bphtb->id_npwpd,
                "id_nopd" => $bphtb->id_nopd,
                "npwpd" => $bphtb->npwpd,
                "nopd" => $bphtb->nopd,
                "nama_wp" => $bphtb->nama,
            ]);
            DB::commit();
        }

        if ($bphtbApproved) {
            $approval = new SSPDBPHTBPetugas;
            $approval->idsspdbphtb = $request->sspdbphtbid;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->status = $bphtb->id_status_sspd;
            $approval->petugas = Auth::User()->username;
            $approval->keterangan = $request->keterangan;

            $ins_to_coretax = $this->ins_to_coretax($request->sspdbphtbid);

            if ($approval->save() && sizeof($ins_to_coretax) != 0) {
                // $user = PPAT::where("nik", $bphtb->nik_ppat);
                // Mail::to($user->alamatemail)->send(new BPHTBApproved($bphtb));
                $data['status'] = 'success';
                $data['message'] = 'Berkas SSPD BPHTB berhasil di terima!';
                DB::commit();
            } else {
                $data['status'] = 'error';
                $data['message'] = 'Berkas SSPD BPHTB gagal di terima!';
                DB::rollBack();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Berkas SSPD BPHTB gagal di terima!';
            DB::rollBack();
        }
        return json_encode($data);
    }

    public function bphtb_reject(Request $request)
    {
        DB::beginTransaction();
        // DB::connection('coretax')->beginTransaction();

        $bphtb = BPHTBNEW::join('BPHTB_TBL_DAT_OBJEK', 'BPHTB_TBL_DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
            ->join('BPHTB_TBL_DAT_SUBJEK', 'BPHTB_TBL_DAT_SUBJEK.id_npwpd', '=', 'BPHTB_TBL_DAT_OBJEK.id_npwpd')
            ->where('BPHTB_TBL_DAT_OBJEK.id_nopd', $request->sspdbphtbid)->first();

        // if($bphtb->is_pengurangan == 1 ) {
        //     $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->sspdbphtbid)->where('id_jenis_pelayanan', 11001)->first();
        //     $tmp_reg_detail_pengurangan = TmpRegDetail::where('id_nopd', $request->sspdbphtbid)->where('id_jenis_pelayanan', 11007)->first();
        // } else {
        //     $tmp_reg_detail = TmpRegDetail::where('id_nopd', $request->sspdbphtbid)->first();
        // }

        $bphtbReject = BPHTBNEW::where("ID_NOPD", $request->sspdbphtbid)->update([
            "KETERANGAN_TAMBAHAN" => $request->keterangan,
            "TGL_SSPD" => date('Y-m-d H:i:s'),
            "ID_STATUS_SSPD" => 3,
        ]);

        if ($bphtbReject) {
            $approval = new SSPDBPHTBPetugas;
            $approval->idsspdbphtb = $request->sspdbphtbid;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->status = $bphtb->id_status_sspd;
            $approval->petugas = Auth::User()->username;
            $approval->keterangan = $request->keterangan;
            if ($approval->save()) {
                // if($bphtb->is_pengurangan == 1) {
                //     DatPelayanan::where('no_pelayanan', $tmp_reg_detail->no_pelayanan)
                //         ->update([
                //             'status_petugas' => 'Berkas sedang diperbaiki',
                //     ]);
                //     DatPelayanan::where('no_pelayanan', $tmp_reg_detail_pengurangan->no_pelayanan)
                //         ->update([
                //             'status_petugas' => 'Berkas sedang diperbaiki',
                //     ]);
                // } else {
                //     DatPelayanan::where('no_pelayanan', $tmp_reg_detail->no_pelayanan)
                //         ->update([
                //             'status_petugas' => 'Berkas sedang diperbaiki',
                //     ]);
                // }

                $user = PPAT::where("nik", $bphtb->nik_ppat)->first();
                // Mail::to($user->alamatemail)->send(new BPHTBRejected($bphtb));
                $data['status'] = 'success';
                $data['message'] = 'Berkas SSPD BPHTB berhasil di tolak!';
                // DB::connection('coretax')->commit();
                DB::commit();
            } else {
                // DB::connection('coretax')->rollback();
                DB::rollBack();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Berkas SSPD BPHTB gagal di tolak!';
        }
        return json_encode($data);
    }

    public function bphtb_sign_request(Request $request)
    {
        $petugas = Auth::User();
        $bphtb = BPHTB::find($request->sspdbphtbid);
        $bphtb->nip_sign = $petugas->nik;
        $bphtb->tgl_sign = date('Y-m-d h:i:s');
        if ($bphtb->save()) {
            if (trim($bphtb->sspd_input) == 'WP') {
                $user = User::find($bphtb->userid);
                $folder = $user->nik_npwp_nokehakiman . 'depepe';
                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            } else {
                if ($bphtb->statuswp == 1) {
                    $user = $bphtb->nikwp;
                    $folder = $user . 'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                } else {
                    $user = $bphtb->npwpwp;
                    $folder = $user . 'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                }
                // $user = PPAT::find($bphtb->ppat);
                // $folder = $user->nik.'depepe';
                // $pajakonlinefiles = config('bprd.pajakonlinefiles');
                // $destination = $pajakonlinefiles.'/Data-PPAT/'.$folder;
            }
            // $mbayarpajak = MBayarPajak::where('kode', $bphtb->kodedaftar)->first();
            // DB::enableQueryLog();
            $mbayarpajak = MBayarPajakHistory::orderBy('tglpermohonan', 'desc')->where('kode', $bphtb->kodedaftar)->first();
            // $mbayarpajak->get();
            // dd(DB::getQueryLog());
            // dd($mbayarpajak->pembayaran);
            $pdf = PDF::loadView('wp.bphtb.buktibayar', compact('mbayarpajak'));
            if (!file_exists($destination)) {
                File::makeDirectory($destination, $mode = 0755, true, true);
            }
            $pdf->save($destination . '/buktibayar_' . $bphtb->kodedaftar . '.pdf');
            $file = $destination . '/buktibayar_' . $bphtb->kodedaftar . '.pdf';
            if (!file_exists($file)) {
                $mbayarpajak = MBayarPajakHistory::where('kode', $bphtb->kodedaftar)->first();
                $pdf = PDF::loadView('wp.bphtb.buktibayar', compact('mbayarpajak'));
                $pdf->save($destination . '/buktibayar_' . $bphtb->kodedaftar . '.pdf');
            }
            // NEW WAY
            $data['status'] = 'success';
            $data['file'] = $file;
        } else {
            $data['status'] = 'error';
            $data['message'] = 'error nih';
        }
        // OLD WAY
        // $id_signed = $this->send_sign_request($file, $token);
        // if ($id_signed) {
        //     $data['status'] = 'success';
        //     $data['id_signed'] = $id_signed;
        //     $data['token'] = $token;
        //     $data['file'] = $file;
        // } else {
        //     $data['status'] = 'error';
        //     $data['message'] = 'error nih';
        // }
        return json_encode($data);
    }

    public function bphtb_sign_document_old_way(Request $request)
    {
        $signed = $this->sign_document($request->token, $request->id_signed, $request->passphrase);
        if ($signed) {
            $download = $this->download_document($request->token, $request->id_signed, $request->file, $request->sspdbphtbid);
            if ($download) {
                $data['status'] = 'success';
                $data['message'] = 'Dokumen berhasil ditandatangani';
            }
        } else {
            $data['status'] = 'error';
        }
        return json_encode($data);
    }

    public function bphtb_sign_document(Request $request)
    {
        $status = $this->esign_api_baru($request->passphrase, $request->file, $request->sspdbphtbid);
        if ($status == 'berhasil') {
            $data['status'] = 'success';
            $data['message'] = 'Dokumen berhasil ditandatangani';
        } else {
            $data['status'] = 'error';
            $data['message'] = $status;
        }
        return json_encode($data);
    }

    // ESIGN NEW WAY

    public function esign_api_baru($passphrase, $file, $sspdbphtbid)
    {
        $user = Auth::User();
        $fields = array('file' => "");
        $curl = curl_init();
        $filenames = array($file);

        foreach ($filenames as $f) {
            $files[$f] = file_get_contents($f);
        }

        $url_data = http_build_query($fields);
        $boundary = uniqid();
        $delimiter = '-------------' . $boundary;
        $post_data = $this->build_data_files($boundary, $fields, $files);

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') . ":" . config('services.tte_bsre.password'),
            // CURLOPT_PROXY => "10.15.3.20:80",
            // CURLOPT_URL => "10.15.37.40:8080/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=visible&halaman=pertama&image=false&linkQR=http://siktln.kemensetneg.go.id/doc&xAxis=17&width=60&height=60&yAxis=30",
            // CURLOPT_URL => "10.15.37.40:8080/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=invisible",
            CURLOPT_URL => "10.15.37.38/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=invisible",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $post_data,
            CURLOPT_HTTPHEADER => array(
                // "Authorization:Basic YnNyZTpzZWN1cmV0cmFuc2FjdGlvbnMhISE=",
                "cache-control:no-cache",
                "Content-Type: multipart/form-data; boundary=" . $delimiter,
                "Content-Length: " . strlen($post_data),
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);

        if ($err) {
            $status = $err;
        } else {
            $status = json_decode($response);
            if (isset($status->error)) {
                $status = $status->error;
            } else {
                // dd($sspdbphtbid);
                header('Cache-Control: public');
                header('Content-type: application/pdf');
                header('Content-Disposition: attachment; filename="new.pdf"');
                // header('Content-Length: '.strlen($response));
                file_put_contents($file, $response);
                header_remove('Cache-Control');
                header_remove('Content-type');
                header_remove('Content-Disposition');
                // header_remove('Content-Length');
                $bphtb = BPHTB::find($sspdbphtbid);
                $bphtb->status = 9;
                if ($bphtb->save()) {
                    $status = 'berhasil';
                }
            }
        }

        return $status;
    }

    // ESIGN OLD WAY

    protected function esign_get_access_token()
    {
        $response = Curl::to('https://esign-dev.bssn.go.id/oauth/token?client_id=16314426&client_secret=39j1-sifb-del9-3cg6&grant_type=client_credentials')
            ->post();
        $response = json_decode($response);
        return $response->access_token;
    }

    protected function send_sign_request($file, $token)
    {
        $user = Auth::User();
        $fields = array('file' => $token);
        $curl = curl_init();
        $file1 = $file;

        $filenames = array($file1);

        foreach ($filenames as $f) {
            $files[$f] = file_get_contents($f);
        }

        $url_data = http_build_query($fields);
        $boundary = uniqid();
        $delimiter = '-------------' . $boundary;
        $post_data = $this->build_data_files($boundary, $fields, $files);

        $opt = curl_setopt_array($curl, array(
            CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/request?penandatangan=" . $user->noktp . "&tampilan=visible&image=false&linkQR=http://.../doc&halaman=pertama&yAxis=30&xAxis=17&width=70&height=70",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $post_data,
            CURLOPT_HTTPHEADER => array(
                "Authorization:Bearer " . $token,
                "cache-control:no-cache",
                "Content-Type: multipart/form-data; boundary=" . $delimiter,
                "Content-Length: " . strlen($post_data),
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            $this->id_signed = $err;
        } else {
            $data = json_decode($response);
            if (isset($data->id_signed)) {
                $this->id_signed = $data->id_signed;
            } else {
                $this->id_signed = false;
            }
        }
        return $this->id_signed;
    }

    protected function sign_document($token, $id_signed, $password)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/$id_signed?passphrase=$password&approved_info=ok",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer " . $token,
                "cache-control: no-cache",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            $this->sign_document = $err;
        } else {
            $data = json_decode($response);
            if (isset($data->error)) {
                $this->sign_document = false;
            } else {
                $this->sign_document = true;
            }
        }

        return $this->sign_document;
    }

    protected function download_document($token, $id_signed, $file, $sspdbphtbid)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => "https://esign-dev.bssn.go.id/api/v2/entity/sign/download/$id_signed",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "Authorization: Bearer " . $token,
                "cache-control: no-cache",
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            $status = $err;
        } else {
            header('Cache-Control: public');
            header('Content-type: application/pdf');
            header('Content-Disposition: attachment; filename="new.pdf"');
            header('Content-Length: ' . strlen($response));
            file_put_contents($file, $response);
            header_remove('Cache-Control');
            header_remove('Content-type');
            header_remove('Content-Disposition');
            header_remove('Content-Length');
            $bphtb = BPHTB::find($sspdbphtbid);
            $bphtb->status = 9;
            if ($bphtb->save()) {
                $status = true;
            }
        }

        return $status;
    }

    protected function build_data_files($boundary, $fields, $files)
    {
        $data = '';
        $eol = "\r\n";

        $delimiter = '-------------' . $boundary;

        foreach ($files as $name => $content) {
            $data .= "--" . $delimiter . $eol
                . 'Content-Disposition: form-data; name="file"; filename="' . $name . '"' . $eol
                . 'Content-Type: application/pdf' . $eol;

            $data .= $eol;
            $data .= $content . $eol;
        }
        $data .= "--" . $delimiter . "--" . $eol;

        return $data;
    }

    public function get_jenis_pelayanan($jenis_pajak_id)
    {
        try {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $jenis_pajak_id);
            $jenis_pelayanan = $jenis_pelayanan->whereNotIn('id_jns_pelayanan', array('14007', '14018'))->orderBy('urut', 'asc')->get(); // Exclude Pelayanan PBB Khusus

            $allOption = new \stdClass;
            $allOption->id_jns_pelayanan = 'ALL';
            $allOption->nama = 'Semua Jenis Pelayanan';
            $jenis_pelayanan->prepend($allOption);

            echo json_encode($jenis_pelayanan);
        } catch (Execption $e) {
            echo json_encode($e);
        }
    }

    public function get_jenis_pelayanan_detail($jenis_pelayanan_id)
    {
        try {
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan_id)->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get();

            $allOption = new \stdClass;
            $allOption->id_jns_pelayanan_det = 'ALL';
            $allOption->nama = 'Semua Jenis Sub Pelayanan';
            $jenis_pelayanan_detail->prepend($allOption);

            return response()->json($jenis_pelayanan_detail);
        } catch (Exception $e) {
            echo json_encode($e);
        }
    }

    public function get_dtpelayanan_disposisi(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'tgl_rekam',
            3 => 'tgl_kirim',
            4 => 'tgl_approve',
            5 => 'nip_approve',
            6 => 'status_pelayanan',
            7 => 'keterangan',
        );

        $kantor = Kantor::where('id', auth()->user()->kantorid)->first();
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');
        $jenis_pajak_id = $request->input('jenis_pajak_id');

        if ($order == 'no') {
            $order = 'status_permohonan';
            $dir = 'asc';
        }

        $query = MpermohonanPelayanan::with(["status_pelayanan", "unit_kewenangan"])
            ->where(function ($q) use ($jenis_pajak_id, $pelayanan_id) {
                if ($jenis_pajak_id != 'ALL') $q->where('id_jenis_pajak', $jenis_pajak_id);

                if ($pelayanan_id != 'ALL') $q->where('id_jenis_pelayanan', 'like', '%' . $pelayanan_id . '%');
            })
            // ->where('unit_kewenangan', $kantor->id)
            ->whereIn('status_permohonan', [5, 6, 7]);

        if (empty($kantor->kd_kecamatan) && empty($kantor->kodeunit_samsat)) {
            $permohonan = $query->join(
                'tbl_ref_kantor',
                'tbl_m_permohonan_pelayanan.unit_kewenangan',
                '=',
                'tbl_ref_kantor.id'
            )
                ->join('ref_jenis_pelayanan_detail_new', function ($join) {
                    $join->on('tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan');
                    $join->on('tbl_m_permohonan_pelayanan.urut_sub_detail', '=', 'ref_jenis_pelayanan_detail_new.urut_detail_pelayanan');
                })
                ->where([
                    ['ref_jenis_pelayanan_detail_new.role', '=', 'SUBAN'],
                    ['tbl_ref_kantor.kd_dati2', '=', $kantor->kd_dati2]
                ]);
        } else {
            $permohonan = $query->join('ref_jenis_pelayanan_detail_new', function ($join) {
                $join->on('tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan');
                $join->on('tbl_m_permohonan_pelayanan.urut_sub_detail', '=', 'ref_jenis_pelayanan_detail_new.urut_detail_pelayanan');
            })
                ->where([
                    ['ref_jenis_pelayanan_detail_new.role', '=', NULL],
                    ['unit_kewenangan', '=', $kantor->id]
                ]);
        }

        $totalPermohonan = $query->count();
        $totalFiltered = $totalPermohonan;

        if (!empty($request->input('search.value'))) {
            $search = strtolower($request->input('search.value'));
            $querySearch = $query
                ->where(function ($query) use ($search) {
                    $query->whereRaw('no_pelayanan LIKE (?)', "%{$search}%");
                });
            $query = $querySearch
                ->offset($start)
                ->limit($limit);
            $totalPermohonan = $query->count();
            $totalFiltered = $totalPermohonan;
        }

        $permohonan = $query
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->get();

        // Setup keterangan field
        foreach ($permohonan as $object) {
            $object->keterangan .= '<div id="loader' . $object->m_permohonan_id . '" style="display: none;">
                <img src="' . asset('images/loads.gif') . '">
                </div>
                <div id="action' . $object->m_permohonan_id . '">';

            if ($object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                // terima
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Disposisi ke" onclick="menu_disposisi(' . $object->m_permohonan_id . ')"><i class="glyphicon glyphicon-ok"></i></a>';
            }
            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function get_dtpelayanan_umum(Request $request)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'no_pelayanan',
            3 => 'tgl_rekam',
            4 => 'tgl_kirim',
            5 => 'tgl_approve',
            6 => 'nip_approve',
            7 => 'status_pelayanan',
            8 => 'keterangan',
        );

        $user = Auth::user();
        $kantor = Kantor::where('id', auth()->user()->kantorid)->first();

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');

        $jenis_pajak_id = $request->input('jenis_pajak_id');

        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {

            #============================= New FUnction =============================
            $permohonan = MpermohonanPelayanan::with([
                "status_pelayanan" => function ($q) use ($order, $dir) {
                    if ($order == 'status_pelayanan') {
                        $q->orderBy('keterangan_id', $dir);
                    }
                },
                "unit_kewenangan" => function ($q) use ($order, $dir) {
                    if ($order == 'unit_kewenangan') {
                        $q->orderBy('unitkerja', $dir);
                    }
                },
            ])

                ->when($jenis_pajak_id != 'ALL', function ($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' ), function ($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan',  $pelayanan_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function ($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->whereNotIn('status_permohonan', [1, 2])

                ->whereRaw("NVL(source,'0') not in ('2')")

                ->offset($start)
                ->limit($limit);

            if (empty($kantor->kd_kecamatan) && empty($kantor->kodeunit_samsat)) {
                $permohonan = $permohonan->join(
                    'tbl_ref_kantor',
                    'tbl_m_permohonan_pelayanan.unit_kewenangan',
                    '=',
                    'tbl_ref_kantor.id'
                )
                    ->join('ref_jenis_pelayanan_detail_new', function ($join) {
                        $join->on('tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan');
                        $join->on('tbl_m_permohonan_pelayanan.urut_sub_detail', '=', 'ref_jenis_pelayanan_detail_new.urut_detail_pelayanan');
                    })
                    ->where([
                        ['ref_jenis_pelayanan_detail_new.role', '=', 'SUBAN'],
                        ['tbl_ref_kantor.kd_dati2', '=', $kantor->kd_dati2]
                    ]);
            } else {
                $permohonan = $permohonan->join('ref_jenis_pelayanan_detail_new', function ($join) {
                    $join->on('tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan');
                    $join->on('tbl_m_permohonan_pelayanan.urut_sub_detail', '=', 'ref_jenis_pelayanan_detail_new.urut_detail_pelayanan');
                })
                    ->where([
                        ['ref_jenis_pelayanan_detail_new.role', '=', NULL],
                        ['unit_kewenangan', '=', $kantor->id]
                    ]);
            }

            if ($order != 'status_pelayanan' && $order != 'unit_kewenangan') {
                $permohonan = $permohonan->orderBy('status_permohonan', 'asc')->orderBy($order, $dir)->get();
            } else {
                $permohonan = $permohonan->orderBy('status_permohonan', 'asc')->get();
            }

            $totalPermohonan = MpermohonanPelayanan::where('unit_kewenangan', $kantor->id)->whereNotIn('status_permohonan', [1, 2])
                ->when($jenis_pajak_id != 'ALL', function ($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL'), function ($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function ($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->count();

            $totalFiltered = $totalPermohonan;

            #=============================

        } else {

            #===================================New FUnction======================================
            $search = strtolower($request->input('search.value'));
            $kid = $kantor->id;
            $permohonan = MpermohonanPelayanan::with([
                "status_pelayanan" => function ($q) use ($order, $dir) {
                    if ($order == 'status_pelayanan') {
                        $q->orderBy('keterangan_id', $dir);
                    }
                },
                "unit_kewenangan" => function ($q) use ($order, $dir) {
                    if ($order == 'unit_kewenangan') {
                        $q->orderBy('unitkerja', $dir);
                    }
                },
            ])
                ->where(function ($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user, $kid) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('nopd_pemohon LIKE (?)', "%{$search}%");
                    $query->whereNotIn('status_permohonan', [1, 2]);
                    $query->where('unit_kewenangan', $kid);
                })
                ->when($jenis_pajak_id != 'ALL', function ($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL'), function ($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function ($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->offset($start)
                ->limit($limit);

            if ($order != 'status_pelayanan' && $order != 'unit_kewenangan') {
                $permohonan = $permohonan->orderBy('status_permohonan', 'asc')->orderBy($order, $dir)->get();
            } else {
                $permohonan = $permohonan->orderBy('status_permohonan', 'asc')->get();
            }

            $totalPermohonan = MpermohonanPelayanan::with([
                "status_pelayanan" => function ($q) use ($order, $dir) {
                    if ($order == 'status_pelayanan') {
                        $q->orderBy('keterangan_id', $dir);
                    }
                },
                "unit_kewenangan" => function ($q) use ($order, $dir) {
                    if ($order == 'unit_kewenangan') {
                        $q->orderBy('unitkerja', $dir);
                    }
                },
            ])
                ->where(function ($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user, $kid) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('nopd_pemohon LIKE (?)', "%{$search}%");
                    $query->whereNotIn('status_permohonan', [1, 2]);
                    $query->where('unit_kewenangan', $kid);
                })
                ->when($jenis_pajak_id != 'ALL', function ($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL'), function ($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function ($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->orWhereHas('status_pelayanan', function ($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->whereRaw("NVL(source,'0') not in ('2')")
                ->count();

            $totalFiltered = $totalPermohonan;
            #======================================================================================
        }



        foreach ($permohonan as $object) {
            if ($object->status_permohonan == 7) {
                $object->status_pelayanan = "disposisi ke petugas";
            }
        }

        // Setup keterangan field
        foreach ($permohonan as $object) {
            $object->keterangan .= '<div id="loader' . $object->m_permohonan_id . '" style="display: none;">
                <img src="' . asset('images/loads.gif') . '">
                </div>
                <div id="action' . $object->m_permohonan_id . '">';

            if ($object->status_permohonan == 1 || $object->status_permohonan == 2) {
                // Detail

                //$object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                // // Kirim
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';

                // // Hapus
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if ($object->status_permohonan == 3) {
                // Detail
                $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve(' . $object->m_permohonan_id . ')"><i class="glyphicon glyphicon-ok"></i></a>';

                // Tolak
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Berkas" onclick="reject(' . $object->m_permohonan_id . ')"><i class="glyphicon glyphicon-remove"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

                // // Hapus
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if ($object->status_permohonan == 7) {
                // Detail
                $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Menambahkan Foto Untuk Wajib Pajak
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/add_images/$object->m_permohonan_id") . '" title="Upload Berkas Selesai" target="_blank"><i class="glyphicon glyphicon glyphicon-picture"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';
            } else if ($object->status_permohonan == 4 || $object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                // Chat
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->m_permohonan_id . ', \' umum\')"><i class="glyphicon glyphicon-comment"></i></a>';

                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas(' . $object->m_permohonan_id . ')"></i></a>';

                // Keterangan Petugas
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="" title="Tolak Permohonan"><i class="glyphicon glyphicon-remove"></i></a>';

                // Tandai Selesai
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="" title="Tolak Permohonan"><i class="glyphicon glyphicon-ok"></i></a>';

                // // Hapus
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if ($object->status_permohonan == 6) {
                $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-th-list"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Lihat SK Di Upload" onclick="detail_foto(\'' . $object->m_permohonan_id . '\');"><i class="glyphicon glyphicon-triangle-top"></i></a>';

                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url("/petugas/pelayanan/cetak_permohonan_pelayanan/$object->m_permohonan_id") . '" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
            }

            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function get_pesan_petugas($m_permohonan_id)
    {
        try {
            $ket_petugas = PermohonanPetugas::where('id_m_permohonan', $m_permohonan_id)
                ->orderBy('id_his', 'desc')
                ->first();

            echo json_encode($ket_petugas);
        } catch (Exception $e) {
            echo json_encode($e);
        }
    }

    // Cetak Permohonan Untuk Petugas

    public function cetak_permohonan_pelayanan($m_permohonan_id)
    {
        $user = Auth::User();

        $detail_pelayanan = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('tbl_ref_kantor', 'tbl_m_permohonan_pelayanan.unit_kewenangan', '=', 'tbl_ref_kantor.id')
            ->join('tbl_m_user', 'tbl_m_permohonan_pelayanan.m_user_id', '=', 'tbl_m_user.userid')
            ->select('ref_jenis_pelayanan_new.nama', 'no_pelayanan', 'tgl_approve', 'm_permohonan_id', 'tgl_permohonan', 'tgl_kirim', 'nama_pemohon', 'nama_op', 'alamat_objek', 'dati2_objek', 'nama_pajak', 'peraturan', 'kec_objek', 'kel_objek', 'nama_pajak', 'alamat_pemohon', 'tbl_ref_kantor.unitkerja', 'tbl_ref_kantor.alamat', 'ref_jenis_pelayanan_detail_new.*', 'alamatemail', 'nohp', 'no_ketetapan_pemohon', 'nopd_pemohon', 'tahun_pajak')
            ->where('m_permohonan_id', $m_permohonan_id)
            ->whereRaw('tbl_m_permohonan_pelayanan.urut_sub_detail = ref_jenis_pelayanan_detail_new.urut_detail_pelayanan')
            ->get()[0];
        /*
        $pbb_urut = substr($detail_pelayanan->id_jns_pelayanan, 4, 1);

        if($detail_pelayanan->id_jns_pelayanan = 14007){
            $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $pbb_urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->get();
        } else {
            $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $detail_pelayanan->urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->get();
        }
        */

        $allDocs = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $detail_pelayanan->urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->get();

        $pelayananDocs = DPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->get();

        $petugas = DB::table('tbl_m_permohonan_pelayanan')
            ->join('tbl_m_user_petugas', 'tbl_m_permohonan_pelayanan.nip_approve', '=', 'tbl_m_user_petugas.username')
            ->select('username', 'nama', 'alamatemail', 'nohp')
            ->where('m_permohonan_id', $m_permohonan_id)
            ->get()[0];




        $pdf = PDF::loadView('pdf/cetak_tanda_terima', compact('user', 'detail_pelayanan', 'petugas', 'allDocs', 'pelayananDocs'));
        return $pdf->stream('pdf/tanda_terima.pdf');
    }

    public function get_dtpelayanan(Request $request, $jenispajak, $pelayananid)
    {
        $columns = array(
            0 => 'nop',
            1 => 'no_ketetapan_lama',
            2 => 'tgl_entri',
            3 => 'jenispermohonan',
        );
        $masterPelayanan = new MasterPelayanan;

        $kantor = Kantor::where('id', auth()->user()->kantorid)->first();
        switch ($jenispajak) {
            case 8:
                // $masterPelayanan = in_array($pelayananid, array(25,26,27)) ? $masterPelayanan->with('pelayananreklame')->with('statuspelayanan') : $masterPelayanan->with('pelayananbiro')->with('statuspelayanan');

                $masterPelayanan = in_array($pelayananid, array(25,26,27)) ?
                                    $masterPelayanan->join('TBL_D_PELAYANAN_REKLAME', 'TBL_MASTER_PELAYANAN.id', '=', 'TBL_D_PELAYANAN_REKLAME.idmpelayanan')->join('TBL_REF_STS_PELAYANAN', 'TBL_MASTER_PELAYANAN.status', '=', 'TBL_REF_STS_PELAYANAN.id')->select('TBL_MASTER_PELAYANAN.id', 'TBL_MASTER_PELAYANAN.status', 'TBL_MASTER_PELAYANAN.nop', 'TBL_MASTER_PELAYANAN.no_ketetapan_lama', 'TBL_MASTER_PELAYANAN.no_ketetapan_baru', 'TBL_MASTER_PELAYANAN.tgl_entri',  'TBL_MASTER_PELAYANAN.jenispermohonan', 'TBL_D_PELAYANAN_REKLAME.tglkirimkode', 'TBL_D_PELAYANAN_REKLAME.teksreklame' ,'TBL_D_PELAYANAN_REKLAME.alamatpasang', 'TBL_D_PELAYANAN_REKLAME.nokavpasang', 'TBL_D_PELAYANAN_REKLAME.kelpasang', 'TBL_REF_STS_PELAYANAN.keterangan')
                                   :
                                   $masterPelayanan->join('TBL_D_PELAYANAN_REKLAME_BIRO', 'TBL_MASTER_PELAYANAN.id', '=', 'TBL_D_PELAYANAN_REKLAME_BIRO.idmpelayanan')->join('TBL_REF_STS_PELAYANAN', 'TBL_MASTER_PELAYANAN.status', '=', 'TBL_REF_STS_PELAYANAN.id')->select('TBL_MASTER_PELAYANAN.id', 'TBL_MASTER_PELAYANAN.status', 'TBL_MASTER_PELAYANAN.nop', 'TBL_MASTER_PELAYANAN.no_ketetapan_lama', 'TBL_MASTER_PELAYANAN.no_ketetapan_baru', 'TBL_MASTER_PELAYANAN.tgl_entri',  'TBL_MASTER_PELAYANAN.jenispermohonan', 'TBL_D_PELAYANAN_REKLAME_BIRO.tglkirimkode', 'TBL_D_PELAYANAN_REKLAME_BIRO.namabiro' ,'TBL_D_PELAYANAN_REKLAME_BIRO.alamatbiro');

                $totalPelayanan = in_array($pelayananid, array(25,26,27)) ? MasterPelayanan::join('TBL_D_PELAYANAN_REKLAME', 'TBL_MASTER_PELAYANAN.id', '=', 'TBL_D_PELAYANAN_REKLAME.idmpelayanan')->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)
                    ->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                    ->where('TBL_D_PELAYANAN_REKLAME.unit_kewenangan',  $kantor->unit_kewenangan_reklame)
                    ->count() : MasterPelayanan::join('TBL_D_PELAYANAN_REKLAME_BIRO', 'TBL_MASTER_PELAYANAN.id', '=', 'TBL_D_PELAYANAN_REKLAME_BIRO.idmpelayanan')->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)
                    ->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                    ->where('TBL_D_PELAYANAN_REKLAME_BIRO.unitkewenangan', $kantor->unit_kewenangan_reklame)
                    ->count();

                $totalFiltered = $totalPelayanan;
                $limit = $request->input('length');
                $start = $request->input('start');
                $order = empty($columns[$request->input('order.0.column')]) ? null : $columns[$request->input('order.0.column')];
                $dir =  empty($request->input('order.0.dir')) ? null : $request->input('order.0.dir');
                if ($order == 'no') {
                    $order = 'tgl_entri';
                    $dir = 'desc';
                } else {
                    $order = 'tgl_entri';
                    $dir = 'desc';
                }
                if (empty($request->input('search.value'))) {
                    if (in_array($pelayananid, array(25,26,27))) {
                        $pelayanans = $masterPelayanan->where('jenispajak', $jenispajak)->where('id_pelayanan', $pelayananid)
                            ->where('TBL_D_PELAYANAN_REKLAME.unit_kewenangan',  $kantor->unit_kewenangan_reklame)
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();
                    }else{
                        $pelayanans = $masterPelayanan->where('jenispajak', $jenispajak)->where('id_pelayanan', $pelayananid)
                            ->where('TBL_D_PELAYANAN_REKLAME_BIRO.unitkewenangan', $kantor->unit_kewenangan_reklame)
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();
                    }

                    // dd($pelayanans);
                } else {
                    $search = Str::lower($request->input('search.value'));
                    if (in_array($pelayananid, array(25,26,27))) {
                        $pelayanan = $masterPelayanan->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                                     ->where('TBL_D_PELAYANAN_REKLAME.unit_kewenangan',  $kantor->unit_kewenangan_reklame)
                                     ->where(function ($query) use ($search) {
                                        $query->WhereRaw('lower(TBL_MASTER_PELAYANAN.nop) LIKE (?)', "%{$search}%")
                                            ->orWhereRaw('lower(TBL_D_PELAYANAN_REKLAME.teksreklame) LIKE (?)', "%{$search}%")
                                            ->orWhereRaw('lower(TBL_MASTER_PELAYANAN.no_ketetapan_lama) LIKE (?)', "%{$search}%");
                                     });
                    }else{
                        $pelayanan = $masterPelayanan->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                            // ->whereHas('pelayananbiro', function ($query) use ($kantor, $search) {
                            //     $query->where('unitkewenangan', $kantor->unit_kewenangan_reklame)
                            //         ->whereRaw('lower(teksreklame) LIKE (?)', "%{$search}%");
                            // })
                            // ->orWhere(function ($query) use ($search) {
                            //     $query->whereRaw('lower(nop) LIKE (?)', "%{$search}%")
                            //         ->orWhereRaw('lower(no_ketetapan_lama) LIKE (?)', "%{$search}%");
                            // });
                            ->where('TBL_D_PELAYANAN_REKLAME_BIRO.unitkewenangan',  $kantor->unit_kewenangan_reklame)
                            ->where(function ($query) use ($search) {
                            $query ->orWhereRaw('lower(TBL_D_PELAYANAN_REKLAME_BIRO.namabiro) LIKE (?)', "%{$search}%")
                                ->orWhereRaw('lower(TBL_D_PELAYANAN_REKLAME_BIRO.alamatbiro) LIKE (?)', "%{$search}%");
                            });
                    }
                    $pelayanans = $pelayanan
                        ->offset($start)
                        ->limit($limit)
                        ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                        ->orderBy($order, $dir)
                        ->get();

                    $totalFiltered = $pelayanan->count();
                }
                $data = [];
                if (!empty($pelayanans)) {
                    foreach ($pelayanans as $object) {
                        $nestedData['nop'] = $object->nop;
                        $nestedData['no_ketetapan_lama'] = '<span title="No Ketetapan Lama">'.$object->no_ketetapan_lama.'</span><br><span class="font-bold" title="No Ketetapan Baru">('.($object->no_ketetapan_baru ?? '-' ).')</span>';
                        $nestedData['tgl_entri'] = $object->tgl_entri;
                        $nestedData['tglkirimkode'] = (empty($object->tglkirimkode)) ? '-' : $object->tglkirimkode;
                        $nestedData['jenispermohonan'] = (in_array($pelayananid, array(25,26,27))) ? '<span class="font-bold font-15">[' . $object->jenispermohonan . ']</span><br><span class="font-12">TEKS: ' . $object->teksreklame . '</span><br><span class="font-11"> ALAMAT: ' . $object->alamatpasang . ' ' . $object->nokavpasang . ', ' . $object->kelpasang . '</span>' : '<span class="font-bold font-15">[' . $object->jenispermohonan . ']</span><br><span class="font-12">BIRO: ' . $object->namabiro . '</span><br><span class="font-11"> ALAMAT: ' . $object->alamatbiro . '</span>';
                        $nestedData['status'] = $object->keterangan;
                        $nestedData['info'] = '<div class="text-center">';
                        $nestedData['info'] .= '<a href="' . url('petugas/pelayanan/reklame/detail/' . $object->no_ketetapan_lama . '/' . $object->id) . '" title="Detail" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';

                        $nestedData['info'] .= '<img src="' . asset('images/loads.gif') . '" alt="Loading" style="display:none" id="loadingState-' . $object->id . '">';
                        if ($object->status == 2) {
                            $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="masterapprove(' . $object->id . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                            $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Berkas" onclick="masterreject(' . $object->id . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                            // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' reklame\')"><i class="glyphicon glyphicon-comment"></i></a>';
                        } else if ($object->status == 3 || $object->status == 4) {
                            $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="master_message(' . $object->id . ')"><i class="glyphicon glyphicon-envelope"></i></a>';
                            // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' reklame\')"><i class="glyphicon glyphicon-comment"></i></a>';
                        }
                        if ($object->status == 4) {
                            if (in_array($pelayananid, array(25,26,27))) {
                                $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/reklame/cetaksptpd/' . $object->id) . '"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                            }else{
                                $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/reklame/cetaksptpd/biro/' . base64_encode($object->id)) . '"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';


                                $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('petugas/pelayanan/reklame/cetaksptpd/biro/' . base64_encode($object->id))  . '/permohonan"  title="Cetak Surat Permohonan" target="_blank"><i class="glyphicon glyphicon-save-file"></i></a>';
                                $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('petugas/pelayanan/reklame/cetaksptpd/biro/' . base64_encode($object->id))  . '/pernyataan"  title="Cetak Surat Pernyataan" target="_blank"><i class="glyphicon glyphicon-file"></i></a>';
                            }
                        }

                        $nestedData['info'] .= '</div>';
                        $data[] = $nestedData;
                    }
                }

                break;

            case 1:
                if ($pelayananid == 155) {
                    $kodewil_pkb = strtoupper($kantor->kdwil_pkb);
                    // dd("ini kode wil", $kantor);
                    DB::enableQueryLog();
                    $masterPelayanan = $masterPelayanan->with('pelayananlaporjual')->with('statuspelayanan')
                        ->join('TBL_D_PELAYANAN_LAPORJUAL', 'TBL_D_PELAYANAN_LAPORJUAL.masterpelayananid', 'TBL_MASTER_PELAYANAN.id')
                        ->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)
                        ->whereNotIn('TBL_MASTER_PELAYANAN.status', [0, 1])
                        ->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                        ->orderBy('TGL_ENTRI', 'DESC');
                    if (!empty($kodewil_pkb)) {
                        if ($kodewil_pkb == '3175') {
                            $masterPelayanan = $masterPelayanan
                                ->whereHas('pelayananlaporjual', function ($query) use ($kodewil_pkb) {
                                    $query->whereRaw('kode LIKE (?)', "%{$kodewil_pkb}%")
                                        ->orWhereRaw('kode LIKE (?)', "%3176%");
                                });
                        } else {
                            $masterPelayanan = $masterPelayanan
                                ->whereHas('pelayananlaporjual', function ($query) use ($kodewil_pkb) {
                                    $query->whereRaw('kode LIKE (?)', "%{$kodewil_pkb}%");
                                });
                        }
                    }
                    // $masterPelayanan->get();
                    // dd(DB::getQueryLog());

                    $totalPelayanan = $masterPelayanan->count();

                    $totalFiltered = $totalPelayanan;
                    $limit = $request->input('length');
                    $start = $request->input('start');
                    // $order = $columns[$request->input('order.0.column')];
                    // $dir = $request->input('order.0.dir');
                    // if ($order == 'no') {
                    //     $order = 'id';
                    //     $dir = 'asc';
                    // }else{
                    $order = 'status';
                    $dir = 'desc';
                    // }
                    if (empty($request->input('search.value'))) {
                        $pelayanans = $masterPelayanan
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();
                        // dd($pelayanans);
                    } else {
                        $search = strtolower($request->input('search.value'));
                        $pelayanan = $masterPelayanan
                            ->where(function ($query) use ($search) {
                                $query->whereRaw('lower(nop) LIKE (?)', "%{$search}%")
                                    ->orWhereRaw('lower(tgl_entri) LIKE (?)', "%{$search}%")
                                    ->orWhereRaw('lower(jenispermohonan) LIKE (?)', "%{$search}%");
                            });
                        $pelayanans = $pelayanan
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();

                        $totalFiltered = $pelayanan->count();
                    }
                    $data = [];
                    if (!empty($kodewil_pkb)) {
                        if (!empty($pelayanans)) {
                            foreach ($pelayanans as $object) {
                                $nestedData['nop'] = $object->nop;
                                $nestedData['no_ketetapan_lama'] = '-';
                                $nestedData['tgl_entri'] = $object->tglsubmit;
                                $nestedData['jenispermohonan'] = $object->jenispermohonan;
                                $nestedData['status'] = $object->statuspelayanan->keterangan;
                                $nestedData['info'] = '<div class="text-center">';
                                $nestedData['info'] .= '<a href="' . url('petugas/pelayanan/' . $jenispajak . '/detail/' . $object->masterpelayananid) . '" title="Detail" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                                $nestedData['info'] .= '<img src="' . asset('images/loads.gif') . '" alt="Loading" style="display:none" id="loadingState-' . $object->masterpelayananid . '">';
                                if ($object->status == 2) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Pelayanan" onclick="pelayanan_approve(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Pelayanan" onclick="pelayanan_reject(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                } else if ($object->status == 3 || $object->status == 4) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Pesan Petugas" onclick="pelayanan_message(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-envelope"></i></a>';
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                }
                                if ($object->status == 4) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tandai sudah di input di SI-PKB" onclick="input_sipkb(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-saved"></i></a>';
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                }
                                if ($object->status == 2 || $object->status == 3 || $object->status == 4 || $object->status == 5) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan/' . $jenispajak . '/cetak/' . $object->masterpelayananid) . '"  title="Cetak Permohonan Lapor Jual" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                                }
                                $nestedData['info'] .= '</div>';
                                $data[] = $nestedData;
                            }
                        }
                    }
                } elseif ($pelayananid == 157) {
                    $kodewil_pkb = strtoupper($kantor->kdwil_pkb);
                    // dd("ini kode wil", $kantor);
                    DB::enableQueryLog();
                    $masterPelayanan = $masterPelayanan->with('pelayananskponline')->with('statuspelayanan')
                        ->join('TBL_D_PELAYANAN_SKPONLINE', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', 'TBL_MASTER_PELAYANAN.id')
                        ->where('TBL_MASTER_PELAYANAN.jenispajak', $jenispajak)
                        ->whereNotIn('TBL_MASTER_PELAYANAN.status', [0, 1])
                        ->where('TBL_MASTER_PELAYANAN.id_pelayanan', $pelayananid)
                        ->orderBy('TBL_D_PELAYANAN_SKPONLINE.TGLSUBMIT', 'DESC');
                    if (!empty($kodewil_pkb)) {
                        if ($kodewil_pkb == '3175') {
                            $masterPelayanan = $masterPelayanan
                                ->whereHas('pelayananskponline', function ($query) use ($kodewil_pkb) {
                                    $query->whereRaw('kode LIKE (?)', "%{$kodewil_pkb}%")
                                        ->orWhereRaw('kode LIKE (?)', "%3176%");
                                });
                        } else {
                            $masterPelayanan = $masterPelayanan
                                ->whereHas('pelayananskponline', function ($query) use ($kodewil_pkb) {
                                    $query->whereRaw('kode LIKE (?)', "%{$kodewil_pkb}%");
                                });
                        }
                    }
                    // $masterPelayanan->get();
                    // dd(DB::getQueryLog());

                    $totalPelayanan = $masterPelayanan->count();

                    $totalFiltered = $totalPelayanan;
                    $limit = $request->input('length');
                    $start = $request->input('start');
                    $order = empty($columns[$request->input('order.0.column')]) ? 'tgl_entri' : $columns[$request->input('order.0.column')];
                    $dir =  empty($request->input('order.0.dir')) ? 'desc' : $request->input('order.0.dir');
                    if ($order == 'no') {
                        $order = 'id';
                        $dir = 'asc';
                    }
                    if (empty($request->input('search.value'))) {
                        $pelayanans = $masterPelayanan
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();
                        // dd($pelayanans);
                    } else {
                        $search = strtolower($request->input('search.value'));
                        $pelayanan = $masterPelayanan
                            ->where(function ($query) use ($search) {
                                $query->whereRaw('lower(nop) LIKE (?)', "%{$search}%")
                                    ->orWhereRaw('lower(tgl_entri) LIKE (?)', "%{$search}%")
                                    ->orWhereRaw('lower(jenispermohonan) LIKE (?)', "%{$search}%");
                            });
                        $pelayanans = $pelayanan
                            ->offset($start)
                            ->limit($limit)
                            ->orderByRaw("DECODE(status , '2', '0', '1', '3', '4','5') ASC")
                            ->orderBy($order, $dir)
                            ->get();

                        $totalFiltered = $pelayanan->count();
                    }
                    $data = [];
                    if (!empty($kodewil_pkb)) {
                        if (!empty($pelayanans)) {
                            foreach ($pelayanans as $object) {
                                // $dataDetail = DPelayananSKPOnline::where('masterpelayananid', $object->id)->first();
                                $datdok = PelayananPetugas::where('idnopelayanan', $object->masterpelayananid)->where('status', '=', '4')->orderBy('id', 'desc')->first();
                                $nestedData['nop'] = $object->nop;
                                $nestedData['no_ketetapan_lama'] = '-';
                                $nestedData['tgl_entri'] = $object->tglsubmit;
                                $nestedData['jenispermohonan'] = $object->jenispermohonan;
                                $nestedData['status'] = $object->statuspelayanan->keterangan;
                                $nestedData['info'] = '<div class="text-center">';
                                $nestedData['info'] .= '<a href="' . url('petugas/pelayanan/' . $jenispajak . '/detail_skp/' . $object->masterpelayananid) . '" title="Detail" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                                $nestedData['info'] .= '<img src="' . asset('images/loads.gif') . '" alt="Loading" style="display:none" id="loadingState-' . $object->masterpelayananid . '">';
                                if ($object->status == 2) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Pelayanan" onclick="pelayanan_approve_skp(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-ok"></i></a>';
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Pelayanan" onclick="pelayanan_reject_skp(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-remove"></i></a>';
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                } else if ($object->status == 3 || $object->status == 4) {
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Pesan Petugas" onclick="pelayanan_message(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-envelope"></i></a>';
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                }
                                // if ($object->status == 4) {
                                //     $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tandai sudah di input di SI-PKB" onclick="input_sipkb(' . $jenispajak . ',' . $object->masterpelayananid . ')"><i class="glyphicon glyphicon-saved"></i></a>';
                                //     // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $object->id . ', \' laporjual\')"><i class="glyphicon glyphicon-comment"></i></a>';
                                // }
                                if ($object->status == 4 || $object->status == 5) {
                                    // $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('petugas/pelayanan' . '/cetak_skp/' . $object->id) . '"  title="Cetak Permohonan SKP"><i class="glyphicon glyphicon-print"></i></a>';
                                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="' .  url('petugas/pelayanan/download_dokumen_skp/' . $object->niknpwp_wp . 'depepe/' . preg_replace('/\s+|[,\/]/', '_', $datdok->keterangan)) . '"  title="Cetak Permohonan SKP"><i class="glyphicon glyphicon-print"></i></a>';
                                }
                                $nestedData['info'] .= '</div>';
                                $data[] = $nestedData;
                            }
                        }
                    }
                }

                break;

            default:
                # code...
                break;
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        echo json_encode($json_data);
    }

    public function master_detail($nomorpenetapan, $id)
    {
        $masterPelayanan = $this->masterPelayanan->where('id', $id)->first();
        if (in_array($masterPelayanan->id_pelayanan, ['25','26','27'])) {
            $detailPelayanan = $masterPelayanan->pelayananreklame;

            $dataDetail = DPelayananReklame::where('idmpelayanan', $id)
                ->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
                ->join('dmp_vw_ref_kelurahan', function ($join) {
                    $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'dmp_vw_ref_kelurahan.kd_kelurahan')
                        ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'dmp_vw_ref_kelurahan.kd_kecamatan')
                        ->on('tbl_d_pelayanan_reklame.kodedati2pasang', '=', 'dmp_vw_ref_kelurahan.kd_dati2');
                })
                ->leftJoin('dmp_vw_ref_kelurahan domisili_wp', function ($join) {
                    $join->on('tbl_d_pelayanan_reklame.kodekelwp', '=', 'domisili_wp.kd_kelurahan')
                        ->on('tbl_d_pelayanan_reklame.kodekecwp', '=', 'domisili_wp.kd_kecamatan')
                        ->on('tbl_d_pelayanan_reklame.dati2wp', '=', 'domisili_wp.kd_dati2');
                })
                ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                    $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                        ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
                })
                ->select('tbl_d_pelayanan_reklame.*', 'REF_REKL_JENIS.namajenis', 'domisili_wp.nm_kecamatan as domisiliwp_namakec', 'domisili_wp.nm_kelurahan as domisiliwp_namakel', 'vw_reklame_kelas_jalan_pergub27_2021.namakelas')
                ->first();
            // return json_encode($dataDetail)
            // if ($masterPelayanan->id_pelayanan == 25) {
            //     $dataDetail = $masterPelayanan->pelayananreklame;
            // }

            $pendukungPelayanan = $masterPelayanan->pendukungreklame;


            $dataBiro = RefBiroReklame::select('no', 'nama')->where('tmt_akhir', '>', Carbon::today())->get();
            $dataJenis = RefReklJenis::all();
            $dataStatus = RefStatusLokasi::all();
            $dataTipe = RefReklTipe::all();
            $user = auth()->user();
            $akhirpasang = new Carbon($detailPelayanan->akhirpasang);
            $awalpasang = new Carbon($detailPelayanan->awalpasang);
            $akhirpasangbaru = date('d-m-Y', strtotime($detailPelayanan->tglakhirbaru));
            // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
            // FROM TBL_M_PERSYARATAN a
            // JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
            // JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
            // WHERE A.PELAYANANID ='$masterPelayanan->id_pelayanan'
            // order by dokumenid");
            $upppd_tujuan = null;
            $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN, NVL(existDoc.FILELAMPIRAN,'') FILELAMPIRAN_exist, NVL(existDoc.FILETYPE,'') FILETYPE_EXIST, NVL(existDoc.IDMPELAYANAN,'') IDMPELAYANAN_EXIST  FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . $id . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN, FILETYPE, IDMPELAYANAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = '".$id."' ) existDoc ON c.DOKUMENID = existDoc.DOKUMENID WHERE A.PELAYANANID ='".$masterPelayanan->id_pelayanan."' order by dokumenid");
            // dd($dataDetail);

            return view('petugas.subpages.detailreklame', compact('masterPelayanan', 'detailPelayanan', 'dataBiro', 'dataJenis', 'dataStatus', 'dataTipe', 'akhirpasangbaru', 'dataPendukung', 'dataDetail', 'pendukungPelayanan', 'user', 'upppd_tujuan'));
        }else{
            $pelayananid = $masterPelayanan->id_pelayanan;
            // return json_encode($id);
            $detailPelayanan = DPelayananReklameBiro::where('idmpelayanan', $id)->first();
            $biro = $masterPelayanan->pelayananbiro;
            $pendukungPelayanan = $masterPelayanan->pendukungreklame;
            $type = 'detil';
            $user = User::where('nik_npwp_nokehakiman', $masterPelayanan->entri_by)->first();
            // return json_encode($pendukungPelayanan);
            // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='$pelayananid' order by dokumenid");

            // $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . ($masterPelayanan->id) . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID WHERE A.PELAYANANID ='".$pelayananid."' order by dokumenid");
            $upppd_tujuan = Kantor::join('DMP_VW_REF_KECAMATAN', function($join){
                $join->on('TBL_REF_KANTOR.KD_DATI2', '=', 'DMP_VW_REF_KECAMATAN.KD_DATI2')
                     ->on('DMP_VW_REF_KECAMATAN.KD_PROPINSI', '=', 31)
                     ->on('TBL_REF_KANTOR.KD_KECAMATAN', '=', 'DMP_VW_REF_KECAMATAN.KD_KECAMATAN');
            })->where('TBL_REF_KANTOR.UNIT_KEWENANGAN_REKLAME', $biro->unitkewenangan)
            ->select('DMP_VW_REF_KECAMATAN.NM_KECAMATAN')->first();

            $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID, NVL(prevDoc.FILELAMPIRAN,'') FILELAMPIRAN, NVL(existDoc.FILELAMPIRAN,'') FILELAMPIRAN_exist, NVL(existDoc.FILETYPE,'') FILETYPE_EXIST, NVL(existDoc.IDMPELAYANAN,'') IDMPELAYANAN_EXIST  FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = " . $id . ") prevDoc ON c.DOKUMENID = prevDoc.DOKUMENID LEFT JOIN (SELECT DOKUMENID, FILELAMPIRAN, FILETYPE, IDMPELAYANAN FROM TBL_D_PDKG_PELAYANAN WHERE IDMPELAYANAN = '".$id."' ) existDoc ON c.DOKUMENID = existDoc.DOKUMENID WHERE A.PELAYANANID ='".$masterPelayanan->id_pelayanan."' order by dokumenid");
            // return json_encode($detailPelayanan);
            // $dataDetail->namajenis ="L E D  (LARGE ELECTRONIC DISPLAY)";
            return view('wp.reklame.biro_detail', compact('masterPelayanan', 'dataPendukung', 'detailPelayanan', 'user',  'pelayananid', 'biro', 'pendukungPelayanan', 'type', 'upppd_tujuan'));
        }

        // dd($masterPelayanan);
        // $dataDetail = RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first();
        // $dataDetail = RekDetailPerpanjangan::where([
        //     ['nomorpenetapan', '=', $nomorpenetapan]
        // ])->first();

        // $dataDetail = ($masterPelayanan->id_pelayanan == 26) ? RekDetailPerpanjangan::where('nomorpenetapan', $nomorpenetapan)->first() : DPelayananReklame::where('idmpelayanan', $id)->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
        //     ->join('vw_ref_kelurahan', function ($join) {
        //         $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'vw_ref_kelurahan.kd_kelurahan')
        //             ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'vw_ref_kelurahan.kd_kecamatan');
        //     })
        //     ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
        //         $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
        //             ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
        //     })
        //     ->first();

    }

    public function masterApprove(Request $request)
    {

        $approveSuccess = 'Permohonan berhasil diterima!';
        $approveFail = 'Permohonan gagal diterima!';

        $data = array();
        try {
            $MPelayanan = MasterPelayanan::find($request->id);
            if ($MPelayanan->status != self::STATUS_ONPROGRESS) {
                $data['status'] = 'error';
                $data['message'] = 'Status berkas telah berubah';
                return json_encode($data);
            }

            DB::beginTransaction();
            $data['status'] = 'error';
            $data['message'] = $approveFail;

            $MPelayanan->status = self::STATUS_APPROVE;

            if ($MPelayanan->save()) {
                $approval = new PelayananPetugas;
                $approval->idnopelayanan = $request->id;
                $approval->tgl = date('Y-m-d H:i:s');
                $approval->status = self::STATUS_APPROVE;
                $approval->petugas = Auth::User()->username;
                $approval->keterangan = $request->keterangan;
                if ($approval->save()) {
                    Log::info(in_array($MPelayanan->id_pelayanan, array(25,26,27)) ? $MPelayanan->pelayananreklame : $MPelayanan->pelayananbiro);
                    if (in_array($MPelayanan->id_pelayanan, array(25,26,27))) {
                        try {
                            Log::info('Approved Pelayanan Send Mail');
                            Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                            $data['status'] = 'success';
                            $data['message'] = $approveSuccess;
                        } catch (\Exception $e) {
                            Log::info('Gagal kirim email Pelayanan Notifikasi Petugas');
                            Log::info($e->getMessage());
                            $data['status'] = 'error';
                            $data['message'] = 'Gagal approve karena masalah smtp mail';
                        }

                        //Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                        // Mail::to($MPelayanan->pelayananbiro->emailpemilik)->send(new PelayananApproved($MPelayanan));
                    }
                    // Mail::to(in_array($MPelayanan->id_pelayanan, array(25,26,27)) ? $MPelayanan->pelayananreklame->emailwp : $MPelayanan->pelayananbiro->emailpemilik)->send(new PelayananApproved($MPelayanan));


                    //jika pelayanan reklame perpanjangan, update kolom flag di reklame menjadi R
                    if ($MPelayanan->id_pelayanan == '26') {
                        $reklame = Reklame::where('nopd', $MPelayanan->nop)->first();
                        if (empty($reklame)) {
                            $data['status'] = 'error';
                            $data['message'] = 'NOP tidak ditemukan';
                            return json_encode($data);
                        }

                        Reklame::where([
                            'nopd' => $MPelayanan->nop
                        ])->update(['flag' => 'R']);
                    }
                    DB::commit();
                } else {
                    DB::rollBack();
                }
            } else {
                DB::rollBack();
            }
        } catch (\Exception $e) {
            //throw $th;
            DB::rollBack();
            Log::info('Approved Pelayanan Error ');
            Log::info($e->getMessage());
        }


        return json_encode($data);
    }

    public function masterReject(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);
        $MPelayanan->status = self::STATUS_REJECT;

        $approval = new PelayananPetugas;
        $approval->idnopelayanan = $request->id;
        $approval->status = self::STATUS_REJECT;
        $approval->tgl = date('Y-m-d H:i:s');
        $approval->petugas = Auth::User()->username;
        $approval->keterangan = $request->keterangan;
        // dd($approval);
        if ($MPelayanan->save()) {
            $approval->save();
            Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananRejected($MPelayanan));
            $data['status'] = 'success';
            $data['message'] = 'Berkas Pelayanan berhasil di tolak!';
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Berkas Pelayanan gagal di tolak!';
        }
        return json_encode($data);
    }

    public function masterMessage(Request $request)
    {
        $data = PelayananPetugas::where('idnopelayanan', $request->id)->orderBy('id', 'desc')->first();
        return json_encode($data);
    }

    public function cetakSptpd($id)
    {
        // $masterPelayanan = MasterPelayanan::with(['pelayananpetugas' => function ($query) {
        //     $query->with('datapetugas')->orderBy('tgl', 'desc')->first();
        // }, 'pelayananreklame', 'detailperpanjangan'])->with('letakreklame')->find($id);
        $dataJenis = RefReklJenis::all()->toArray();
        $dataJenis = array_chunk($dataJenis, 2);
        // $data = $masterPelayanan->pelayananreklame;
        // $masterPelayanan = MasterPelayanan::where([
        //     ['id', '=', $id]
        // ])->first();

        $masterPelayanan = MasterPelayanan::where([
            ['id', '=', $id]
        ])
        ->join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')
        ->select('tbl_master_pelayanan.*', 'tbl_m_user.nama as namawp')->first();

        $data = DPelayananReklame::where('idmpelayanan', $id)->join('REF_REKL_JENIS', 'tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'ref_rekl_jenis.kode')
            ->join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame.idmpelayanan', '=', 'tbl_master_pelayanan.id')
            ->leftJoin('dmp_vw_ref_kelurahan', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelpasang', '=', 'dmp_vw_ref_kelurahan.kd_kelurahan')
                    ->on('tbl_d_pelayanan_reklame.kodekecpasang', '=', 'dmp_vw_ref_kelurahan.kd_kecamatan')
                    ->where('dmp_vw_ref_kelurahan.kd_propinsi', '31');
            })
            ->leftJoin('vw_reklame_kelas_jalan_pergub27_2021', function ($join) {
                $join->on('tbl_d_pelayanan_reklame.kodekelasjalan', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kelasjalan')
                    ->on('tbl_d_pelayanan_reklame.kodejenisreklame', '=', 'vw_reklame_kelas_jalan_pergub27_2021.kdjns');
            })
            ->first();

        $no_poreklame = DPelayananReklame::where('idmpelayanan', $id)->select('id')->first();
        // $dataDetail = $masterPelayanan->detailperpanjangan;
        $jenisPerhitungan = "NILAI KONTRAK";
        if (!empty($data->kodejenisperhitungan) && $data->kodejenisperhitungan == "N") {
            $jenisPerhitungan = "NILAI SEWA REKLAME";
        }
        // return json_encode($masterPelayanan);
        $petugasApproval = PelayananPetugas::where([
            ['idnopelayanan', '=', $id],
            ['status', '=', 4]
        ])
        ->join('tbl_m_user_petugas', 'tbl_pelayanan_petugas.petugas', '=', 'tbl_m_user_petugas.username')
        ->first();

        $skpdlb = null;
        if (!empty($data->no_skpdlb)) {
            // $skpdlb = RefReklameSkpdLb::where('no_skpd', $data->no_skpdlb)->select('tgl_daftar')->first();
            $skpdlb = RefReklame::where('nomorpenetapan', $data->no_skpdlb)->select('tglterbit')->first();
        }
        // return json_encode($skpdlb);
        $qrcodeApproval = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            // ->eye('circle')
            ->generate($petugasApproval->username.' '.$petugasApproval->nama.' @ '.$petugasApproval->tgl);

        $qrcodeWp = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            // ->eye('circle')
            ->generate($masterPelayanan->entri_by.' '.$masterPelayanan->namawp.' @ '.$masterPelayanan->tgl_entri);
        // return json_encode($data);
        // $data->id_pelayanan = $masterPelayanan->id_pelayanan;
        $pdf = PDF::loadView('pdf/spopd_pajak_reklame', compact('data', 'dataJenis', 'jenisPerhitungan',  'petugasApproval', 'no_poreklame', 'qrcodeApproval', 'skpdlb', 'qrcodeWp'));
        return $pdf->stream('spopd_pajak_reklame.pdf');
    }

    public function cetakSpopdBiro($nomorpenetapan, $type = null)
    {
        $nomorpenetapan = base64_decode($nomorpenetapan);
        $masterPelayanan = MasterPelayanan::where([
            ['id', '=', $nomorpenetapan]
        ])
        ->join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')
        ->select('tbl_master_pelayanan.*', 'tbl_m_user.nama as namawp')->first();

        if (empty($masterPelayanan))
            return redirect()->back();

        $data = DPelayananReklameBiro::where('idmpelayanan', $nomorpenetapan)
            ->join('tbl_ref_kantor', 'tbl_d_pelayanan_reklame_biro.unitkewenangan', '=', 'tbl_ref_kantor.unit_kewenangan_reklame')
            ->join('tbl_master_pelayanan', 'tbl_d_pelayanan_reklame_biro.idmpelayanan', '=', 'tbl_master_pelayanan.id')
            ->select('tbl_d_pelayanan_reklame_biro.*', 'tbl_master_pelayanan.id_pelayanan', 'tbl_master_pelayanan.tgl_entri', 'tbl_ref_kantor.unitkerja', 'tbl_ref_kantor.alamat', 'tbl_ref_kantor.telp', 'tbl_ref_kantor.fax', 'tbl_ref_kantor.email', 'tbl_master_pelayanan.no_ketetapan_lama')
            ->first();

        // $no_poreklame = DPelayananReklame::where('idmpelayanan', $nomorpenetapan)->select('id')->first();
        $petugasApproval = PelayananPetugas::where([
            ['idnopelayanan', '=', $nomorpenetapan],
            ['status', '=', 4]
        ])
        ->join('tbl_m_user_petugas', 'tbl_pelayanan_petugas.petugas', '=', 'tbl_m_user_petugas.username')
        ->first();

        $docPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN, A.PERSYARATANID FROM TBL_M_PERSYARATAN a JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID WHERE A.PELAYANANID ='".$masterPelayanan->id_pelayanan."' order by dokumenid");


        $qrcodeApproval = null;
        if (!empty($petugasApproval)) {
            $qrcodeApproval = QrCode::format('png')
                // ->size(100)
                ->errorCorrection('H')
                ->generate($petugasApproval->username.' '.$petugasApproval->nama.' @ '.$petugasApproval->tgl);
        }

        $qrcodeWp = QrCode::format('png')
            // ->size(100)
            ->errorCorrection('H')
            ->generate($masterPelayanan->entri_by.' '.$masterPelayanan->namawp.' @ '.$masterPelayanan->tgl_entri);
        if ($type == 'permohonan') {
            $pdf = PDF::loadView('pdf/surat_permohonan_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('surat_permohonan_reklame_biro.pdf');
        }else if ($type == 'pernyataan') {
            $pdf = PDF::loadView('pdf/surat_pernyataan_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('surat_pernyataan_reklame_biro.pdf');
        }else{
            $pdf = PDF::loadView('pdf/spopd_pajak_reklame_biro', compact('data', 'petugasApproval', 'qrcodeApproval', 'qrcodeWp', 'docPendukung'));
            return $pdf->stream('spopd_pajak_reklame_biro.pdf');
        }

    }

    //Generic Pelayanan

    public function pelayanan_approve(Request $request)
    {
        $approveSuccess = 'Berkas permohonan berhasil diterima!';
        $approveFail = 'Berkas permohonan gagal diterima!';

        $data = array();
        $MPelayanan = MasterPelayanan::find($request->id);
        if ($MPelayanan->status != self::STATUS_ONPROGRESS) {
            $data['status'] = 'error';
            $data['message'] = 'Status berkas telah berubah';
            return json_encode($data);
        }

        DB::beginTransaction();
        $data['status'] = 'error';
        $data['message'] = $approveFail;

        $MPelayanan->status = self::STATUS_APPROVE;
        if ($MPelayanan->save()) {
            $approval = new PelayananPetugas;
            $approval->idnopelayanan = $request->id;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->status = self::STATUS_APPROVE;
            $approval->petugas = Auth::User()->username;
            $approval->keterangan = $request->keterangan;
            if ($approval->save()) {

                // Generic Jenis Pajak
                if ($request->jenis_pajak_id == '8') {
                    Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                } elseif ($request->jenis_pajak_id == '1') {
                    Mail::to($MPelayanan->pemohonWP->alamatemail)->send(new LaporJualApproved($MPelayanan));
                } else {
                    Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                }

                $data['status'] = 'success';
                $data['message'] = $approveSuccess;
                DB::commit();
            } else {
                DB::rollBack();
            }
        } else {
            DB::rollBack();
        }

        return json_encode($data);
    }

    public function pelayanan_reject(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);
        $MPelayanan->status = self::STATUS_REJECT;

        $approval = new PelayananPetugas;
        $approval->idnopelayanan = $request->id;
        $approval->status = self::STATUS_REJECT;
        $approval->tgl = date('Y-m-d H:i:s');
        $approval->petugas = Auth::User()->username;
        $approval->keterangan = $request->keterangan;
        // dd($approval);
        if ($MPelayanan->save()) {
            $approval->save();

            // Generic Jenis Pajak
            if ($request->jenis_pajak_id == '8') {
                Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananRejected($MPelayanan));
            } elseif ($request->jenis_pajak_id == '1') {
                Mail::to($MPelayanan->pemohonWP->alamatemail)->send(new LaporJualRejected($MPelayanan));
                //smsMessage($MPelayanan->pemohonWP->nohp,'Permohonan Pelayanan Lapor Jual Anda terdapat kekurangan persyaratan.');
            } else {
                Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananRejected($MPelayanan));
            }

            $data['status'] = 'success';
            $data['message'] = 'Berkas Pelayanan berhasil di tolak!';
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Berkas Pelayanan gagal di tolak!';
        }
        return json_encode($data);
    }

    public function pelayanan_approve_skp(Request $request)
    {
        $approveSuccess = 'Berkas permohonan berhasil diterima!';
        $approveFail = 'Berkas permohonan gagal diterima!';

        $data = array();
        $MPelayanan = MasterPelayanan::find($request->id);
        if ($MPelayanan->status != self::STATUS_ONPROGRESS) {
            $data['status'] = 'error';
            $data['message'] = 'Status berkas telah berubah';
            return json_encode($data);
        }
        $dataDetail = DPelayananSKPOnline::where('masterpelayananid', $MPelayanan->id)->first();

        DB::beginTransaction();
        $data['status'] = 'error';
        $data['message'] = $approveFail;

        $MPelayanan->status = self::STATUS_APPROVE;
        if ($MPelayanan->save()) {

            $folder = $dataDetail->niknpwp_wp . 'depepe';
            $nik_npwp_kehakiman = $dataDetail->niknpwp_wp;
            $jenis_pajak_id = '1';
            $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
            $destination = $pajakonlinefiles . '/' . $folder;

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            $dokumen = $request->file('upload_skp');
            $dokumen_skp = $dokumen->getClientOriginalName();
            $dkm_skp = pathinfo($dokumen_skp, PATHINFO_FILENAME);
            $upTime = date('YmdHis');
            $filename = 'SKP' . '_' . $upTime . '_' . $MPelayanan->id . '.' . $dokumen->getClientOriginalExtension();

            $approval = new PelayananPetugas;
            $approval->idnopelayanan = $request->id;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->status = self::STATUS_APPROVE;
            $approval->petugas = Auth::User()->username;
            $approval->keterangan = $filename;
            if ($approval->save()) {

                $hcp->uploadHCPFileNewSKP($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                //Generic Jenis Pajak
                // if ($request->jenis_pajak_id == '8') {
                //     Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                // } elseif ($request->jenis_pajak_id == '1') {
                //     Mail::to($MPelayanan->pemohonWP->alamatemail)->send(new LaporJualApproved($MPelayanan));
                // } else {
                //     Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananApproved($MPelayanan));
                // }

                $data['status'] = 'success';
                $data['message'] = $approveSuccess;
                DB::commit();
            } else {
                DB::rollBack();
            }
        } else {
            DB::rollBack();
        }

        return json_encode($data);
    }

    public function pelayanan_reject_skp(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);
        $MPelayanan->status = self::STATUS_REJECT;

        $approval = new PelayananPetugas;
        $approval->idnopelayanan = $request->id;
        $approval->status = self::STATUS_REJECT;
        $approval->tgl = date('Y-m-d H:i:s');
        $approval->petugas = Auth::User()->username;
        $approval->keterangan = $request->keterangan;
        // dd($approval);
        if ($MPelayanan->save()) {
            $approval->save();

            //Generic Jenis Pajak
            // if ($request->jenis_pajak_id == '8') {
            //     Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananRejected($MPelayanan));
            // } elseif ($request->jenis_pajak_id == '1') {
            //     Mail::to($MPelayanan->pemohonWP->alamatemail)->send(new LaporJualRejected($MPelayanan));
            //     //smsMessage($MPelayanan->pemohonWP->nohp,'Permohonan Pelayanan Lapor Jual Anda terdapat kekurangan persyaratan.');
            // } else {
            //     Mail::to($MPelayanan->pelayananreklame->emailwp)->send(new PelayananRejected($MPelayanan));
            // }

            $data['status'] = 'success';
            $data['message'] = 'Berkas Pelayanan berhasil di tolak!';
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Berkas Pelayanan gagal di tolak!';
        }
        return json_encode($data);
    }

    public function pelayanan_message(Request $request)
    {
        $data = PelayananPetugas::where('idnopelayanan', $request->id)->orderBy('id', 'desc')->first();
        return json_encode($data);
    }

    public function pelayanan_cetak($id)
    {

        $data = MasterPelayanan::where('id', $id)->first();
        $dataDetail = $data->pelayananlaporjual;

        $pdf = PDF::loadView('pdf/form_pkb_lapor_jual', compact('data', 'dataDetail'));

        //dd($data, $dataDetail);

        return $pdf->stream('form_pkb_lapor_jual.pdf');
    }

    public function pelayanan_cetak_skp($id)
    {

        $data = MasterPelayanan::join('TBL_D_PELAYANAN_SKPONLINE', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', 'TBL_MASTER_PELAYANAN.id')
            ->where('TBL_MASTER_PELAYANAN.id', $id)->first();
        $dataDetail = $data->pelayananlaporjual;

        $pdf = PDF::loadView('pdf/form_pkb_skp', compact('data', 'dataDetail'));

        //dd($data, $dataDetail);

        return $pdf->stream('form_pkb_skp.pdf');
    }

    public function cetak_skp(Request $request)
    {
        $datskp = MasterPelayanan::join('TBL_D_PELAYANAN_SKPONLINE', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', 'TBL_MASTER_PELAYANAN.id')
            ->where('TBL_MASTER_PELAYANAN.id', $request->id)->first();
        $datdok = PelayananPetugas::where('idnopelayanan', $datskp->masterpelayananid)->orderBy('id', 'desc')->first();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        $hcpShow = $hcp->getHCPFileNewSKP($datskp->niknpwp_wp . 'depepe', preg_replace('/\s+|[,\/]/', '_', $datdok->keterangan));

        if (is_array($hcpShow)) {
            session()->flash('error', 'Gagal Cetak SKP.');
            return $hcpShow;
        } else {

            return $hcpShow;
        }
    }

    public function pelayanan_detail($id)
    {
        $KdPelayananLaporJual = 155;

        $data = MasterPelayanan::where('id', $id)->first();
        $dataDetail = $data->pelayananlaporjual;

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =" . $KdPelayananLaporJual . "
        order by dokumenid");

        $dataPelayanan = $data->pendukungPelayanan;

        //dd($dataDetail,$dataPendukung, $dataPelayanan);

        return view('petugas.subpages.detaillaporjual', compact('dataDetail', 'dataPendukung', 'dataPelayanan'));
    }

    public function pelayanan_detail_skp($id)
    {
        $KdPelayananSKPOnline = 157;

        $data = MasterPelayanan::join('TBL_D_PELAYANAN_SKPONLINE', 'TBL_D_PELAYANAN_SKPONLINE.masterpelayananid', 'TBL_MASTER_PELAYANAN.id')
            ->where('TBL_MASTER_PELAYANAN.id', $id)->first();
        $MPelayanan = MasterPelayanan::where('id', $id)->first();
        // $dataDetail = $data->pelayananlaporjual;
        // $dataDetail = DPelayananSKPOnline::where('id', $id)->first();
        // dd($data);

        $dataPendukung = DB::select("SELECT c.DOKUMENID, c.DOKUMEN,A.PERSYARATANID
        FROM TBL_M_PERSYARATAN a
        JOIN TBL_D_PERSYARATAN b ON b.PERSYARATANID = a.PERSYARATANID
        JOIN TBL_M_DOKUMEN c ON b.DOKUMENID = c.DOKUMENID
        WHERE A.PELAYANANID =" . $KdPelayananSKPOnline . "
        order by dokumenid");

        // if($data->jeniskuasa){
        //     $dataPelayanan = DPendukungPelayanan::where('idmpelayanan', $MPelayanan->id)->orderBy('id', 'DESC')->take(3)->get();
        // } else{
        //     $dataPelayanan = DPendukungPelayanan::where('idmpelayanan', $MPelayanan->id)->orderBy('id', 'DESC')->take(2)->get();
        // }
        $dataPelayanan = $MPelayanan->pendukungPelayanan;

        //dd($dataDetail,$dataPendukung, $dataPelayanan);

        return view('petugas.subpages.detailskp', compact('data', 'dataPendukung', 'dataPelayanan'));
    }

    public function download_dokumen_skp($niknpwp_wp, $filelampiran)
    {

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->getHCPFileNewSKP($niknpwp_wp, $filelampiran);
    }

    public function buktibayar_bphtb($kodedaftar)
    {
        $mbayarpajak = MBayarPajakHistory::where('kode', $kodedaftar)->first();
        if (!$mbayarpajak) {
            session()->flash('error', 'Kode Daftar tidak ditemukan.');
            return redirect('petugas/pelayanan');
        }
        // dd($mbayarpajak->bphtb->statuswp);
        if ($mbayarpajak->bphtb->statuswp == '1') {
            $folder = $mbayarpajak->bphtb->nikwp . 'depepe';
        } else if ($mbayarpajak->bphtb->statuswp == '2') {
            $folder = $mbayarpajak->bphtb->npwpwp . 'depepe';
        } else {
            session()->flash('error', 'Folder tidak ditemukan.');
            return redirect('petugas/pelayanan');
        }
        // $folder = $mbayarpajak->bphtb->user->nik_npwp_nokehakiman.'depepe';
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
        header('Content-type: application/pdf');
        if (file_exists($destination . '/buktibayar_' . $kodedaftar . '.pdf')) {
            return response()->file($destination . '/buktibayar_' . $kodedaftar . '.pdf');
        } else {
            session()->flash('error', 'File tidak ditemukan.');
            return redirect('petugas/pelayanan');
        }
    }

    public function input_sipkb(Request $request)
    {
        $MPelayanan = MasterPelayanan::find($request->id);

        DB::beginTransaction();

        $MPelayanan->status = self::STATUS_INPUT_SIPKB;
        if ($MPelayanan->save()) {
            $approval = new PelayananPetugas;
            $approval->idnopelayanan = $request->id;
            $approval->tgl = date('Y-m-d H:i:s');
            $approval->status = self::STATUS_INPUT_SIPKB;
            $approval->petugas = Auth::User()->username;
            $approval->keterangan = $request->keterangan;
            if ($approval->save()) {
                $data['status'] = 'success';
                $data['message'] = 'Status Pelayanan berhasil di rubah.';
                DB::commit();
            } else {
                $data['status'] = 'error';
                $data['message'] = 'Status Pelayanan gagal di rubah.';
                DB::rollBack();
            }
        } else {
            DB::rollBack();
        }
        return json_encode($data);
    }

    public function get_detail_layanan_umum(Request $request)
    {
        $permohonan = MPermohonanPelayanan::with('user')->find($request->m_permohonan_id);

        $detail_pelayanan = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select('ref_jenis_pajak_new.nama_pajak', 'peraturan', 'ref_jenis_pelayanan_new.nama', 'ref_jenis_pelayanan_detail_new.nm_pelayanan_detail')
            ->where('m_permohonan_id', $permohonan->m_permohonan_id)
            ->whereRaw('tbl_m_permohonan_pelayanan.urut_sub_detail = ref_jenis_pelayanan_detail_new.urut_detail_pelayanan')
            ->get()[0];

        $pendukungs = DB::select("select a.id_template_dok_pel, a.id_jns_pajak, a.urut_pelayanan, nama_pelayanan, f.urut_detail_pelayanan, f.nm_pelayanan_detail,
        a.urut_dokumen, a.lampiran_dokumen|| ' ' ||a.nm_sub_detail syarat, a.ket_optional, a.urut_sub_detail, a.nm_sub_detail, id_jenis_dokumen, c.nama
        ,d_permohonan_id, d.m_permohonan_id, d.id_template_dok_pel, d.id_jenis_pajak,
        nama_file, path_file, e.unitkerja,  d.lampiran_dokumen,b.no_pelayanan,
        filetype from ref_template_dokumen_pel_new a, tbl_m_permohonan_pelayanan b,
        ref_jenis_pelayanan_new c, tbl_d_permohonan_pelayanan d
        ,tbl_ref_kantor e, ref_jenis_pelayanan_detail_new f
        where a.id_jns_pajak = b.id_jenis_pajak
        and a.id_jns_pajak = c.id_jns_pajak
         and a.id_template_dok_pel = d.id_template_dok_pel
        and d.urut_dokumen = a.urut_dokumen
        and c.id_jns_pelayanan = b.id_jenis_pelayanan
        and c.urut = a.urut_pelayanan
        and  A.urut_detail_pelayanan = f.urut_detail_pelayanan
        and b.m_permohonan_id = $permohonan->m_permohonan_id
        and b.m_permohonan_id = d.m_permohonan_id
        and e.id = b.unit_kewenangan
        and c.id_jns_pelayanan = f.id_jns_pelayanan
        and c.id_jns_pajak = $permohonan->id_jenis_pajak
        and f.urut_detail_pelayanan =$permohonan->urut_sub_detail
        order by  urut_dokumen
         ");

        $disposisi = array();

        if ($permohonan->status_permohonan == 7) {
            $disposisi = DB::select("SELECT * FROM TBL_M_PERMOHONAN_PELAYANAN
            INNER JOIN TBL_M_PERMOHONAN_DISPOSISI ON
            TBL_M_PERMOHONAN_DISPOSISI.NO_PELAYANAN = TBL_M_PERMOHONAN_PELAYANAN.NO_PELAYANAN
            INNER JOIN TBL_SATUAN_DISPOSISI ON
            TBL_SATUAN_DISPOSISI.ID = TBL_M_PERMOHONAN_DISPOSISI.SATUAN_ID
            WHERE M_PERMOHONAN_ID = $request->m_permohonan_id");
        }
        if($permohonan->jenis_user == 'PPAT'){
            $folder = $permohonan->nik_user_ppat;
        } else {
            $folder = $permohonan->nik_npwp_m_user;
        }
        // $folder = $permohonan->nik_npwp_m_user;

        $dokHtml = '';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->lampiran_dokumen) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    if (str_contains($pendukung->nama_file, 'HCP://')) {
                        $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_file));
                    } else {
                        $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    // $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    if (str_contains($pendukung->nama_file, 'HCP://')) {
                        $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_file));
                    } else {
                        $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }
                } else {
                    //$src = $href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    // $src = $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    // $src = $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    if (str_contains($pendukung->nama_file, 'HCP://')) {
                        $src = $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_file));
                    } else {
                        $src = $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }
                }
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->urut_dokumen . '" style="max-width: 50%; max-height: 50px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 50%; max-height: 50px;">';
            }

            $dokHtml .= '<div class="row clearfix data-pendukung">' .
                '<div class="col-xs-3">' .
                $filelampiran .
                '<input type="file" name="imagedokumenpendukung' . $pendukung->urut_dokumen . '" id="imagedokumenpendukung' . $pendukung->urut_dokumen . '" style="display: none;" accept="image/*;capture=camera" />' .
                '</div>' .
                '<div class="col-xs-9">' .
                '<p class="m-b-10 font-bold">' . $pendukung->syarat . '</p>' .
                '<span id="filename-dokumen-pendukung' . $pendukung->urut_dokumen . '"><a href="' . $href . '" target="_blank">' . $pendukung->nama_file . '</a></span>' .
                '</div>' .
                '</div>';
        }

        $details = array();
        $details['no_pelayanan'] = $permohonan->no_pelayanan;
        $details['nama_pemohon'] = $permohonan->nama_pemohon;
        $details['alamat_pemohon'] = $permohonan->alamat_pemohon;
        $details['rt_pemohon'] = $permohonan->rt_pemohon;
        $details['rw_pemohon'] = $permohonan->rw_pemohon;
        $details['dati2_pemohon'] = $permohonan->rt_pemohon;
        $details['kec_pemohon'] = $permohonan->kec_pemohon;
        $details['kel_pemohon'] = $permohonan->kel_pemohon;
        $details['nik_npwp_pemohon'] = $permohonan->nik_npwp_pemohon;
        $details['nohp'] = $permohonan->user->nohp;
        $details['alamatemail'] = $permohonan->user->alamatemail;
        $details['nama_op'] = $permohonan->nama_op;
        $details['no_ketetapan_pemohon'] = $permohonan->no_ketetapan_pemohon;
        $details['dati2_objek'] = $permohonan->dati2_objek;
        $details['kec_objek'] = $permohonan->kec_objek;
        $details['kel_objek'] = $permohonan->kel_objek;
        $details['nopd_pemohon'] = $permohonan->nopd_pemohon;
        $details['npwpd_pemohon'] = $permohonan->npwpd_pemohon;
        $details['alamat_objek'] = $permohonan->alamat_objek;
        $details['nama_pajak'] = $detail_pelayanan->nama_pajak;
        $details['nama'] = $detail_pelayanan->nama;
        $details['sub_jenis'] = $detail_pelayanan->nm_pelayanan_detail;
        $details['dokumen'] = $dokHtml;
        $details['jenis_dokumen'] = $permohonan->jenis_dokumen;
        $details['disposisi'] = $disposisi;

        return json_encode($details);
    }

    public function get_berkas_sk(Request $request)
    {
        $user = Auth::User();
        $permohonan = MPermohonanPelayanan::find($request->m_permohonan_id);

        $detilWp = MPermohonanPelayanan::where('m_permohonan_id', $permohonan->m_permohonan_id)->first();

        //$queries = DB::getQueryLog();
        $pendukung = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select('ref_jenis_pelayanan_detail_new.nm_pelayanan_detail', 'm_permohonan_id', 'nama_dokumen_sk', 'no_pelayanan', 'nama_pemohon', 'alamat_pemohon', 'nama_op', 'alamat_objek', 'file_type_sk', 'nip_upload', 'path_dokumen_sk', 'ref_jenis_pajak_new.nama_pajak', 'peraturan', 'ref_jenis_pelayanan_new.nama', 'tbl_m_permohonan_pelayanan.id_jenis_pajak','tbl_m_permohonan_pelayanan.id_jenis_pelayanan')
            ->where('m_permohonan_id', $permohonan->m_permohonan_id)
            //->where('nama_dokumen_sk',)
            ->first();
        //dd($pendukungs);die();

        //print_r($pendukungs->m_permohonan_id);die();

        $dokHtml = '';
        $folder = $permohonan->nik_npwp_pemohon;
        $keterangan = "DOKUMEN KEPADA WAJIB PAJAK";

        //foreach ($pendukungs as $pendukung) {
        $href = 'javascript:void(0);';
        if (isset($pendukung->nama_dokumen_sk)) {
            if ($pendukung->file_type_sk == 'pdf') {
                $src = url('images/pdf.png');
                if ($pendukung->id_jenis_pajak == '14') {
                    if($pendukung->id_jenis_pelayanan == '14007' || $pendukung->id_jenis_pelayanan == '14015' || $pendukung->id_jenis_pelayanan == '14018'){
                        $filename = $pendukung->nama_dokumen_sk;
                        $m_permohonan_id = $pendukung->m_permohonan_id;
                        $href = url('petugas/pelayanan/download_dokumen_pbb/'. str_replace('/', '+', $filename)."/".$m_permohonan_id);
                    }
                    else {$href = str_replace('/pajakonlinefiles', 'https://bprd.jakarta.go.id/api/pdf', $pendukung->path_dokumen_sk) . '/' . $pendukung->nama_dokumen_sk;
                    }
                } else if (str_contains($pendukung->nama_dokumen_sk, 'HCP://')) {
                    $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                } else {
                    $href = url('imagespelayanan/WP/' . 'dokumen_sk/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                }
                //print_r($href);die();
            } else if ($pendukung->file_type_sk == 'xls' || $pendukung->file_type_sk == 'xlsx') {
                $src = url('images/excel.png');
                if (str_contains($pendukung->nama_dokumen_sk, 'HCP://')) {
                    $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                } else {
                    $href = url('imagespelayanan/WP/' . 'dokumen_sk/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                }
            } else {
                if (str_contains($pendukung->nama_dokumen_sk, 'HCP://')) {
                    $src = $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                    $href = url('petugas/pelayanan/download_dokumen/' . str_replace('HCP://', '', $pendukung->nama_dokumen_sk));
                } else {
                    $src = $href = url('imagespelayanan/WP/' . 'dokumen_sk/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_dokumen_sk);
                }
            }
            //print_r("MASUK DISINI");die();
            $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->m_permohonan_id . '" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
        } else {
            $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
        }

        $dokHtml .= '<div class="row clearfix data-pendukung">' .
            '<div class="col-xs-3">' .
            $filelampiran .
            '<input type="file" name="imagedokumenpendukung' . $pendukung->nama_dokumen_sk . '" id="imagedokumenpendukung' . $pendukung->nama_dokumen_sk . '" style="display: none;" accept="image/*;capture=camera" />' .
            '</div>' .
            '<div class="col-xs-9">' .
            '<p class="m-b-10 font-bold">' . $keterangan . '</p>' .
            '<span id="filename-dokumen-pendukung' . $pendukung->nama_dokumen_sk . '"><a href="' . $href . '" target="_blank">' . $pendukung->nama_dokumen_sk . '</a></span>' .
            '</div>' .
            '</div>';

        $details = array();
        $details['no_pelayanan_sk'] = $pendukung->no_pelayanan;
        $details['nama_dokumen_sk'] = $detilWp->nama_dokumen_sk;
        $details['nm_pelayanan_detail'] = $pendukung->nm_pelayanan_detail;

        $details['nama_pemohon_sk'] = $detilWp->nama_pemohon;
        $details['alamat_pemohon_sk'] = $detilWp->alamat_pemohon;
        $details['rt_pemohon_sk'] = $detilWp->rt_pemohon;
        $details['rw_pemohon_sk'] = $detilWp->rw_pemohon;
        $details['dati2_pemohon_sk'] = $detilWp->rt_pemohon;
        $details['kec_pemohon_sk'] = $detilWp->kec_pemohon;
        $details['kel_pemohon_sk'] = $detilWp->kel_pemohon;
        $details['nik_npwp_pemohon_sk'] = $detilWp->nik_npwp_pemohon;
        $details['nama_op_sk'] = $detilWp->nama_op;
        $details['no_ketetapan_pemohon_sk'] = $detilWp->no_ketetapan_pemohon;
        $details['dati2_objek_sk'] = $detilWp->dati2_objek;
        $details['kec_objek_sk'] = $detilWp->kec_objek;
        $details['kel_objek_sk'] = $detilWp->kel_objek;
        $details['nopd_pemohon_sk'] = $detilWp->nopd_pemohon;
        $details['npwpd_pemohon_sk'] = $detilWp->npwpd_pemohon;
        $details['alamat_objek_sk'] = $detilWp->alamat_objek;
        $details['nama_pajak_sk'] = $pendukung->nama_pajak;
        $details['nama_sk'] = $pendukung->nama;
        $details['nip_upload'] = $detilWp->nip_upload;
        $details['tgl_approve_sk'] = $detilWp->tgl_approve;
        //print_r($detilWp->tgl_approve);die();

        $details['dokumen_sk'] = $dokHtml;

        //print_r($details);die();
        //$details['dokumen'] = $dokHtml;
        //print_r(json_encode($details));die();

        //var_dump($queries);

        return json_encode($details);
    }

    public function approve_pelayanan_umum(Request $request)
    {
        $approveSuccess = 'Berkas permohonan berhasil diterima!';
        $approveFail = 'Berkas permohonan gagal diterima!';

        $data = array();
        $user = Auth::user();

        $pelayanan = MPermohonanPelayanan::find($request->m_permohonan_id);
        if ($pelayanan->status_permohonan != 3) {
            $data['status'] = 'error';
            $data['message'] = 'Status berkas telah berubah';
            return json_encode($data);
        }

        DB::beginTransaction();
        $data['status'] = 'error';
        $data['message'] = $approveFail;

        $pelayanan->status_permohonan = 5;
        $pelayanan->tgl_approve = date('Y-m-d H:i:s');
        $pelayanan->nip_approve = $user->username;

        if ($pelayanan->save()) {
            $approval = new PermohonanPetugas;
            $approval->id_m_permohonan = $pelayanan->m_permohonan_id;
            $approval->tgl_rekam = $pelayanan->tgl_rekam;
            $approval->tgl_approve = $pelayanan->tgl_approve;
            $approval->status = 5;
            $approval->nip_petugas = $user->username;
            $approval->unit_kewenangan = $pelayanan->unit_kewenangan;
            $approval->keterangan = "Berhasil";
            $approval->keterangan = $request->input('keterangan');
            $wajibPajak = DB::table('tbl_m_user')->where('userid', $pelayanan->m_user_id)->first();

            if ($approval->save()) {

                Mail::to($wajibPajak->alamatemail)->send(new PelayananNotifikasiPetugas($pelayanan, $approval, "Diterima"));

                $data['status'] = 'success';
                $data['message'] = $approveSuccess;
                DB::commit();
            } else {
                DB::rollBack();
            }
        } else {
            DB::rollBack();
        }

        return json_encode($data);
    }

    public function approve_pelayanan_pbb(Request $request)
    {
        $approveSuccess = 'Berkas permohonan berhasil diterima!';
        $approveFail = 'Berkas permohonan gagal diterima!';

        $data = array();
        $user = Auth::user();

        $pelayanan = MPermohonanPelayanan::find($request->m_permohonan_id);

        // dd($pelayanan->status_permohonan);
        if ($pelayanan->status_permohonan != 3) {
            $data['status'] = 'error';
            $data['message'] = 'Status berkas telah berubah';
            return json_encode($data);
        }

        DB::beginTransaction();
        try {
            $data['status'] = 'error';
            $data['message'] = $approveFail;

            $pelayanan->status_permohonan = 7;
            $pelayanan->tgl_approve = date('Y-m-d H:i:s');
            $pelayanan->nip_approve = $user->username;
            $dpermohonan = DPermohonanPelayanan::where('m_permohonan_id', $pelayanan->m_permohonan_id)
                                        ->orderBy('urut_dokumen', 'desc')
                                        ->first();
            if(!empty($pelayanan->path_file_srt)){
                $dPermohonanPelayanan = new DPermohonanPelayanan();
                $dPermohonanPelayanan->M_PERMOHONAN_ID = $dpermohonan->m_permohonan_id;
                $dPermohonanPelayanan->ID_TEMPLATE_DOK_PEL = $dpermohonan->id_template_dok_pel;
                $dPermohonanPelayanan->ID_JENIS_PAJAK = $dpermohonan->id_jenis_pajak;
                $dPermohonanPelayanan->URUT_PELAYANAN = $dpermohonan->urut_pelayanan;
                $dPermohonanPelayanan->URUT_DOKUMEN = ($dpermohonan->urut_dokumen + 1);
                $dPermohonanPelayanan->LAMPIRAN_DOKUMEN = 'Surat Permohonan';
                $dPermohonanPelayanan->KET_OPTIONAL = 'Optional';
                $dPermohonanPelayanan->URUT_SUB_DETAIL = $dpermohonan->urut_sub_detail;
                $dPermohonanPelayanan->NM_SUB_DETAIL = NULL;
                $dPermohonanPelayanan->NAMA_FILE = 'HCP://'.$pelayanan->nama_file_srt;
                $dPermohonanPelayanan->PATH_FILE = '/development/pajakonline/'.$pelayanan->path_file_srt;
                $dPermohonanPelayanan->FILETYPE = 'pdf';
                $dPermohonanPelayanan->save();
            }



            if ($pelayanan->save()) {
                $approval = new PermohonanPetugas;
                $approval->id_m_permohonan = $pelayanan->m_permohonan_id;
                $approval->tgl_rekam = $pelayanan->tgl_rekam;
                $approval->tgl_approve = $pelayanan->tgl_approve;
                $approval->status = 7;
                $approval->nip_petugas = $user->username;
                $approval->unit_kewenangan = $pelayanan->unit_kewenangan;
                $approval->keterangan = "Berhasil";
                $approval->keterangan = $request->input('keterangan');
                if($pelayanan->jenis_user == 'PPAT'){
                    $wajibPajak = DB::table('tbl_m_user_ppat')->where('userid', $pelayanan->user_id_ppat)->first();
                }else{
                    $wajibPajak = DB::table('tbl_m_user')->where('userid', $pelayanan->m_user_id)->first();
                }
                if ($approval->save()) {

                    $data['status'] = 'success';
                    $data['message'] = $approveSuccess;

                    try {
                        Log::info('Kirim email Pelayanan Notifikasi Petugas PBB');
                        Mail::to($wajibPajak->alamatemail)->send(new PelayananNotifikasiPetugas($pelayanan, $approval, "Diterima"));
                    } catch (\Exception $ec) {
                        Log::info('Gagal kirim email Pelayanan Notifikasi Petugas PBB');
                        Log::info($ec->getMessage());
                        $data['status'] = 'error';
                        $data['message'] = 'Terjadi masalah pada smtp email';
                    }
                    //HIT PROCEDURE SIM PBB
                    try {
                        $hitOctStatus = env('OCR_IS_AKTIF',false);
                        $hitOctStatus = true;
                        $idJenisPelayanan = $pelayanan->id_jenis_pelayanan;
                        if ($hitOctStatus && $idJenisPelayanan == '14002') {
                            Log::info('Permohonan OCR PBB');
                            hitOcr($pelayanan, 4);
                        }

                    } catch (\Exception $e) {
                        Log::info('Gagal Proses OCR Permohonan PBB');
                        Log::info($e->getMessage());
                    }
                    Log::info('Eksekusi proc_pelayanan_pbb_2');
                    DB::executeProcedure('proc_pelayanan_pbb_2', [$request->m_permohonan_id]);

                    if($data['status'] == "success"){
                        DB::commit();
                    }else{
                        DB::rollBack();
                    }
                } else {
                    $data['status'] = 'error';
                    $data['message'] = $approveFail;
                    DB::rollBack();
                }
            } else {
                $data['status'] = 'error';
                $data['message'] = $approveFail;
                DB::rollBack();
            }
        } catch (\Exception $e) {
            //throw $th;
            $data['status'] = 'error';
            $data['message'] = $approveFail;
            Log::info('Gagal Approval Permohonan PBB');
            Log::info($e->getMessage());
        }


        return json_encode($data);
    }


    public function reject_pelayanan_umum(Request $request)
    {
        $rejectSuccess = 'Berkas permohonan berhasil ditolak!';
        $rejectFail = 'Berkas permohonan gagal ditolak!';

        $data = array();
        $user = Auth::user();
        $pelayanan = MPermohonanPelayanan::find($request->m_permohonan_id);

        $data['status'] = 'error';
        $data['message'] = $rejectFail;

        $pelayanan = MPermohonanPelayanan::find($request->m_permohonan_id);
        if ($pelayanan->status_permohonan != 3) {
            $data['status'] = 'error';
            $data['message'] = 'Status berkas telah berubah';
            return json_encode($data);
        }

        DB::beginTransaction();
        $data['status'] = 'error';
        $data['message'] = $rejectFail;

        $pelayanan->status_permohonan = 4;
        $pelayanan->tgl_approve = date('Y-m-d H:i:s');
        $pelayanan->nip_approve = $user->username;

        if ($pelayanan->save()) {
            $approval = new PermohonanPetugas;
            $approval->id_m_permohonan = $pelayanan->m_permohonan_id;
            $approval->tgl_rekam = $pelayanan->tgl_rekam;
            $approval->tgl_approve = $pelayanan->tgl_approve;
            $approval->status = 4;
            $approval->nip_petugas = $user->username;
            $approval->unit_kewenangan = $pelayanan->unit_kewenangan;
            $approval->keterangan = $request->input('keterangan');
            if($pelayanan->jenis_user == 'PPAT'){
                $wajibPajak = DB::table('tbl_m_user_ppat')->where('userid', $pelayanan->user_id_ppat)->first();
            }else{
                $wajibPajak = DB::table('tbl_m_user')->where('userid', $pelayanan->m_user_id)->first();
            }
            if ($approval->save()) {
                $data['status'] = 'success';
                $data['message'] = $rejectSuccess;
                try {
                    Log::info('Kirim email Pelayanan Notifikasi Petugas');
                    Mail::to($wajibPajak->alamatemail)->send(new PelayananNotifikasiPetugas($pelayanan, $approval, "Ditolak"));
                } catch (\Exception $ec) {
                    Log::info('Gagal kirim email Pelayanan Notifikasi Petugas');
                    Log::info($ec->getMessage());
                    $data['status'] = 'error';
                    $data['message'] = 'Terjadi masalah pada smtp email';
                }
                if($data['status'] == "success"){
                    DB::commit();
                }else{
                    DB::rollBack();
                }
            } else {
                DB::rollBack();
            }
        } else {
            DB::rollBack();
        }

        return json_encode($data);
    }

    // upload images ke Pemohon

    public function add_images($m_permohonan_id)
    {
        $user = Auth::User();

        $surat = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();

        $dataPelayanan = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select(
                'ref_jenis_pajak_new.nama_pajak',
                'ref_jenis_pelayanan_new.nama',
                'tbl_m_permohonan_pelayanan.m_permohonan_id',
                'ref_jenis_pelayanan_detail_new.nm_pelayanan_detail',
                'tgl_rekam',
                'nik_npwp_pemohon',
                'no_pelayanan',
                'unit_kewenangan',
                'status_permohonan',
                'kode_otp',
                'tgl_permohonan',
                'tgl_kirim',
                'tgl_approve',
                'nip_approve',
                'no_pelayanan_core',
                'no_registrasi',
                'tgl_registrasi',
                'nama_pemohon',
                'alamat_pemohon',
                'rt_pemohon',
                'rw_pemohon',
                'kel_pemohon',
                'kec_pemohon',
                'dati2_pemohon',
                'prop_pemohon',
                'npwpd_pemohon',
                'nopd_pemohon',
                'no_ketetapan_pemohon',
                'kode_wilayah',
                'kd_prop_op',
                'kd_dati2_op',
                'kd_kec_op',
                'kd_kel_op',
                'alamat_objek',
                'dati2_objek',
                'kec_objek',
                'kel_objek',
                'nama_op',
                'nama_dokumen_sk',
                'path_dokumen_sk',
                'nip_upload',
                'file_type_sk'
            )
            ->where('m_permohonan_id', $m_permohonan_id)
            ->get()[0];

        //print_r($dataPelayanan);die();

        return view('petugas.add_image_selesai', compact('surat', 'dataPelayanan', 'user'));
        //return view('petugas.add_image_selesai');
    }

    public function create_images_pelayanan(Request $request, $m_permohonan_id)
    {
        $user = Auth::User();

        $surat = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)->first();
        if($surat->jenis_user == 'PPAT'){
            $nik_npwp_kehakiman = $surat->nik_user_ppat;
        } else {
            $nik_npwp_kehakiman = $surat->nik_npwp_m_user;
        }
        // $nik_npwp_kehakiman = $surat->nik_npwp_m_user;
        $jenis_pajak_id = $surat->id_jenis_pajak;

        //$queries = DB::getQueryLog();
        $dataPelayanan = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select(
                'nama_pajak',
                'peraturan',
                'nama',
                'tbl_m_permohonan_pelayanan.m_permohonan_id',
                'tgl_rekam',
                'nik_npwp_pemohon',
                'no_pelayanan',
                'unit_kewenangan',
                'status_permohonan',
                'kode_otp',
                'tgl_permohonan',
                'tgl_kirim',
                'tgl_approve',
                'nip_approve',
                'no_pelayanan_core',
                'no_registrasi',
                'tgl_registrasi',
                'nama_pemohon',
                'alamat_pemohon',
                'rt_pemohon',
                'rw_pemohon',
                'kel_pemohon',
                'kec_pemohon',
                'dati2_pemohon',
                'prop_pemohon',
                'npwpd_pemohon',
                'nopd_pemohon',
                'no_ketetapan_pemohon',
                'kode_wilayah',
                'kd_prop_op',
                'kd_dati2_op',
                'kd_kec_op',
                'kd_kel_op',
                'alamat_objek',
                'dati2_objek',
                'kec_objek',
                'kel_objek',
                'nama_op',
                'nama_dokumen_sk',
                'path_dokumen_sk',
                'nip_upload',
                'file_type_sk'
            )
            ->where('m_permohonan_id', $m_permohonan_id)
            ->get()[0];

        //print_r($pendukung);die();
        $nopel = $dataPelayanan->no_pelayanan;
        $status = '6';

        if (!empty($request->file('imagedokumenpendukung' . $dataPelayanan->m_permohonan_id))) {

            $subpath = "/Data-Wajib-Pajak" . "/$nik_npwp_kehakiman" . "depepe" . "/$jenis_pajak_id";
            $dokumen = $request->file('imagedokumenpendukung' . $dataPelayanan->m_permohonan_id);
            $folder = 'dokumen_sk';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/pelayanan_general/' . $folder . '/' . $nopel;
            $filename = 'sk' . $dataPelayanan->m_permohonan_id . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();

            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            if ($dokumen->isValid()) {

                if (!config('bprd.hcp_upload')) {
                    $dokumen->move($destination, $filename);
                } else {
                    // HCP upload
                    $hcp->uploadHCPFileNew($dokumen, $filename, $nik_npwp_kehakiman, $jenis_pajak_id);
                    $filename = 'HCP://' . $filename;
                }

                $surat->path_dokumen_sk = $subpath;
                $surat->nama_dokumen_sk = $filename;
                $surat->no_registrasi = $request->no_registrasi;
                $surat->no_pelayanan_core = $request->no_pelayanan_core;
                $surat->tgl_registrasi = $request->tgl_registrasi;
                $surat->nip_upload = auth()->user()->username;
                $surat->file_type_sk = $dokumen->getClientOriginalExtension();
                $surat->status_permohonan = $status;
            }
        }

        if ($surat->save()) {
            //DB::commit();
            session()->flash('success', 'Data  berhasil diperbaharui.');
            return redirect('petugas/umum');
        } else {
            //DB::rollback();
            session()->flash('error', 'Data  diperbaharui.');
            return redirect('petugas/umum');
        }
    }

    public function exclude_esspt()
    {
        $user = auth()->user();
        $kantor = $user->kantor;
        $ableToCreate = true;

        if ($kantor->kd_dati2 && $kantor->kdwil_pkb || $kantor->dati2 && $kantor->kd_kecamatan) { // filter petugas samsat & suban
            $ableToCreate = false;
        }

        return view('petugas.esppt-exclude.index', compact(['ableToCreate']));
    }

    public function check_nop(Request $request)
    {
        $kantorUser = auth()->user()->kantor;
        $nop = $request->nop;
        if (strlen($nop) < 18) {
            return ['valid' => false, "message" => "NOP tidak valid!"];
        }

        $createdNop = EspptExclude::where('nop', $nop)->first();
        if ($createdNop) {
            return ['valid' => false, "message" => "NOP Sudah terinput!"];
        }

        $dati = substr($nop, 2, 2);
        $kecamatan = substr($nop, 4, 3);
        if ($dati != $kantorUser->kd_dati2 || $kecamatan != $kantorUser->kd_kecamatan) {
            return ['valid' => false, "message" => "Tidak bisa menginput diluar kewenangan"];
        }

        // $nopExist = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $nop)->first();
        // 317402000501202100

        // return response()->json(['valid' => $nopExist ? true : false, "message" => $nopExist ? "" : "NOP Tidak ditemukan"]);
        return response()->json(['valid' => true, "message" => ""]);
    }

    public function open_exclude(Request $request)
    {
        DB::beginTransaction();

        try {
            $data = EspptExclude::find($request->nop_id);
            $created = EspptExcludeHapus::create($data->toArray() + $request->only(['no_surat_hapus', 'tgl_surat_hapus']) + ["nip_hapus" => auth()->user()->nik]);
            if ($created) {
                $data->delete();
            }
            DB::commit();
            session()->flash('success', "Proses berhasil");
        } catch (Execption $e) {
            session()->flash('error', $e->getMessage());
            DB::rollback();
        }

        return redirect()->back();
    }

    public function get_dtexclude(Request $request)
    {
        $columns = array(
            'nop',
            'tgl_input',
            'no_surat',
            'keterangan',
            'tgl_surat',
        );
        $user = auth()->user();
        $kantor = $user->kantor;

        $totalPelayanan = EspptExclude::with('unit');

        if (!$user->superadmin) { // filter !superadmin && badan
            if ($user->kantorid != 0) {
                $totalPelayanan = $totalPelayanan->where('nop', 'like', "31$kantor->kd_dati2$kantor->kd_kecamatan%");
            }
        }

        $totalPelayanan = $totalPelayanan->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = empty($columns[$request->input('order.0.column')]) ? null : $columns[$request->input('order.0.column')];
        $dir =  empty($request->input('order.0.dir')) ? null : $request->input('order.0.dir');
        if ($order == 'nop') {
            $order = 'tgl_input';
            $dir = 'desc';
        }
        $datas = EspptExclude::with('unit');

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            $datas =  EspptExclude::with('unit')->where(function ($query) use ($search) {
                $query->whereRaw('nop LIKE (?)', "%{$search}%")
                    ->orWhereRaw('tgl_input LIKE (?)', "%{$search}%")
                    ->orWhereRaw('no_surat LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(keterangan) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('tgl_surat LIKE (?)', "%{$search}%");
            });

            $totalFiltered = $datas->count();
        }

        if (!$user->superadmin) { // filter !superadmin && badan
            if ($user->kantorid != 0) {
                $datas = $datas->where('nop', 'like', "31$kantor->kd_dati2$kantor->kd_kecamatan%");
            }
        }

        if ($kantor->kd_dati2 && $kantor->kdwil_pkb) { // filter petugas samsat
            $datas = [];
        } else {
            $datas = $datas
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        }

        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->action = '<a href="javascript:void(0)" onclick="return detail(\'' . $object->nop_id . '\');" title="Lihat Detail">
                            <i class="glyphicon glyphicon-list"></i>
                        </a>
                        <a href="javascript:void(0)" onclick="return buka(' . $object->nop_id . ')" title="Buka">
                            <i class="glyphicon glyphicon-open-file"></i>
                        </a>';
                $object->tgl_input = date('d-m-Y', strtotime($object->tgl_input));
                $object->tgl_surat = date('d-m-Y', strtotime($object->tgl_surat));
            }
            $data = $datas;
        }
        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelayanan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }


    public function exclude_detail(Request $request)
    {
        $esppt = EspptExclude::with('unit')->find($request->nop_id);
        $esppt->tgl_surat = date('d-m-Y', strtotime($esppt->tgl_surat));
        $esppt->tgl_input = date('d-m-Y', strtotime($esppt->tgl_input));
        return response()->json($esppt);
    }

    public function store_exclude(Request $request)
    {
        EspptExclude::create(
            $request->only(['nop', 'no_surat', 'keterangan', 'tgl_surat']) + ['nip_input' => auth()->user()->nik, 'unit_id' => auth()->user()->kantorid]
        );

        session()->flash('success', "Berhasil ditambahkan");
        return redirect()->route('exclude-esppt');
    }

    public function mass_store_exclude(Request $request)
    {
        $messages = [
            'file.required' => 'Data Laporan tidak boleh kosong!',
            'file.file' => 'Data Lampiran bukan sebuah file!',
            'file.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx'
        ];
        Validator::make($request->all(), ['file' => 'required|file|mimes:xls,xlsx'], $messages)->validate();

        DB::beginTransaction();
        try {
            $getDataExcel = Excel::toCollection(new CollectionImport, $request->file);
            $data = Arr::except($getDataExcel[0], ['0', '1']);
            $error = false;
            $kantorUser = auth()->user()->kantor;
            foreach ($data as $esppt) {
                $nop = Arr::get($esppt, 0);
                $col1 = Arr::get($esppt, 1);
                $col2 = Arr::get($esppt, 2);
                $col3 = Arr::get($esppt, 3);

                if (!$nop || $col1 == null || $col2 == null || $col3 == null) continue;

                if (strlen($nop) < 18) {
                    $error = "Terdapat NOP dengan jumlah karakter yang tidak valid";
                }

                // $valid = DB::table('VW_REF_SAL_SPPT_PBB')->where('nop', $nop)->first();
                // if(!$valid || strlen($nop) < 18) {
                //     $error = "NOP: $nop tidak valid!";
                // }

                $dati = substr($nop, 2, 2);
                $kecamatan = substr($nop, 4, 3);
                if ($dati != $kantorUser->kd_dati2 || $kecamatan != $kantorUser->kd_kecamatan) {
                    $error = "NOP: $nop diluar kewenangan";
                }

                $exist = EspptExclude::where('nop', $nop)->first();
                if ($exist) {
                    $error = "NOP: $nop sudah di kecualikan!";
                }

                if ($error == false) {
                    $model = new EspptExclude;
                    $model->nop = $nop;
                    $model->no_surat = Arr::get($esppt, 1);
                    $model->keterangan = Arr::get($esppt, 2);
                    $model->tgl_surat = Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject(Arr::get($esppt, 3)))->format('Y-m-d');
                    $model->nip_input = auth()->user()->nik;
                    $model->unit_id = auth()->user()->kantorid;
                    $model->save();
                } else {
                    DB::rollback();
                    session()->flash('error', $error);
                    return redirect()->route('exclude-esppt');
                }
            }

            session()->flash('success', "Tambah massal berhasil di lakukan");
            DB::commit();
        } catch (Execption $e) {
            DB::rollback();
            session()->flash('error', 'Tambah massal gagal di lakukan');
        }

        return redirect()->route('exclude-esppt');
    }

    public function download_template_massal()
    {
        return response()->download(
            public_path('documents/Template Massal Esppt Di kecualikan .xlsx')
        );
    }

    //controller ESPPT TEREGISTER
    public function include_esspt()
    {
        $user = auth()->user();
        $kantor = $user->kantor;
        $ableToCreate = true;

        if ($kantor->kd_dati2 && $kantor->kdwil_pkb || $kantor->dati2 && $kantor->kd_kecamatan) { // filter petugas samsat & suban
            $ableToCreate = false;
        }

        return view('petugas.esppt-include.index', compact(['ableToCreate']));
    }

    public function get_dtinclude(Request $request)
    {
        $columns = array(
            'nik_wp',
            'nop',
            'alamat_email',
            'nama_wp',
            'status_hub',
            'nama_pengunduh'
        );
        $user = auth()->user();
        $kantor = $user->kantor;
        $limit = $request->input('length');
        $start = $request->input('start');
        $kdt = $kantor->kd_dati2;
        $kc = $kantor->kd_kecamatan;

        //Edited to Bug Fix By Egi
        // $allData = DB::select("SELECT * FROM(
        //    SELECT SUBSTR(NOP,3,2) dati2,SUBSTR(NOP,5,3) kecamatan ,ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB,NAMA_PENGUNDUH
        //   FROM TBL_REGISTER_ESPPT)
        //  WHERE dati2 = ? AND kecamatan = ?", array($kantor->kd_dati2, $kantor->kd_kecamatan));

        $allData = DB::select("SELECT COUNT(ID) as count FROM TBL_REGISTER_ESPPT WHERE status = 'berhasil' AND NOP like '31$kdt$kc%'")[0];


        /*
        $datas = DB::select("SELECT * FROM(
            SELECT SUBSTR(NOP,3,2) dati2,SUBSTR(NOP,5,3) kecamatan ,ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB,NAMA_PENGUNDUH
            FROM TBL_REGISTER_ESPPT)
            WHERE dati2 = ? AND kecamatan = ?
            OFFSET $start ROWS FETCH NEXT $limit ROWS ONLY",
            array($kantor->kd_dati2, $kantor->kd_kecamatan));
		*/

        if (!empty($request->input('search.value'))) {
            $search = $request->input('search.value');
            /*
            $datas = DB::select("SELECT * FROM(
                SELECT SUBSTR(NOP,3,2) dati2,SUBSTR(NOP,5,3) kecamatan ,ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB,NAMA_PENGUNDUH
                FROM TBL_REGISTER_ESPPT) WHERE dati2 = ? AND kecamatan = ? AND NOP LIKE ?
                OFFSET $start ROWS FETCH NEXT $limit ROWS ONLY", array($kantor->kd_dati2, $kantor->kd_kecamatan, "%$search%"));


			*/
            $datas = DB::select("select * from(SELECT ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB,NAMA_PENGUNDUH FROM TBL_REGISTER_ESPPT
            WHERE status = 'berhasil' AND NOP like '31$kdt$kc%')a where NOP LIKE '%$search%'
            OFFSET $start ROWS FETCH NEXT $limit ROWS ONLY ");

            $datasFiltered = count($datas);
            $datasCount = count($datas);
        } else {
            $datas = DB::select("SELECT ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB,NAMA_PENGUNDUH FROM TBL_REGISTER_ESPPT
            WHERE status = 'berhasil' AND NOP like '31$kdt$kc%'
            OFFSET $start ROWS FETCH NEXT $limit ROWS ONLY ");

            $datasCount = count($datas);
            $datasFiltered = $allData->count;
        }


        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->action = '<a href="javascript:void(0)" onclick="return detail(\'' . $object->id . '\');" title="Lihat Detail">
                <i class="glyphicon glyphicon-list"></i>
            </a>
                        <a href="javascript:void(0)" onclick="return remove(' . $object->id . ')" title="Hapus">
                            <i class="glyphicon glyphicon-remove"></i>
                        </a>';
            }
            $data = $datas;
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($datasCount),
            "recordsFiltered" => intval($datasFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function include_detail(Request $request)
    {

        $user = auth()->user();
        $kantor = $user->kantor;

        $datas = DB::table("TBL_REGISTER_ESPPT")->where("ID", $request->nop_id)->get();
        // $datas = DB::select("select * from(
        //     select SUBSTR(NOP,3,2) dati2,SUBSTR(NOP,5,3) kecamatan ,ID, NIK_WP, NOP, ALAMAT_EMAIL, NAMA_WP, STATUS_HUB, NO_HP, NAMA_PENGUNDUH
        //     FROM TBL_REGISTER_ESPPT) where id = ?", array($request->nop_id));
        return $datas;
    }

    public function delete_teregister(Request $request)
    {

        $user = auth()->user();

        $datas = DB::table("TBL_REGISTER_ESPPT")
            ->where('ID', $request->id_nop)
            ->first();

        if ($datas) {
            $dataInsert = DB::table('TBL_REGISTER_ESPPT_HAPUS')->insert(
                [
                    'ID' => $datas->id,
                    'NAMA_FILE' => $datas->nama_file,
                    'NIK_WP' => $datas->nik_wp,
                    'NOP' => $datas->nop,
                    'NAMA_WP' => $datas->nama_wp,
                    'LUAS_BUMI' => $datas->luas_bumi,
                    'LUAS_BANGUNAN' => $datas->luas_bangunan,
                    'JML_PBB_DIBYR_LALU' => $datas->jml_pbb_dibyr_lalu,
                    'NAMA_PENGUNDUH' => $datas->nama_pengunduh,
                    'NIK_PENGUNDUH' => $datas->nik_pengunduh,
                    'NO_HP' => $datas->no_hp,
                    'ALAMAT_EMAIL' => $datas->alamat_email,
                    'STATUS_HUB' => $datas->status_hub,
                    'TANGGAL_INPUT' => $datas->tanggal_input,
                    'THN_PAJAK' => $datas->thn_pajak,
                    'TGL_KIRIM' => $datas->tgl_kirim,
                    'NPWP_WP' => $datas->npwp_wp,
                    'NPWP_PENGUNDUH' => $datas->npwp_pengunduh,
                    'STATUS' => $datas->status,
                    'KETERANGAN_GAGAL' => $datas->keterangan_gagal,
                    'LOKASI_WP' => $datas->lokasi_wp,
                    'JENIS_WP' => $datas->jenis_wp,
                    'THN_SPPT_KONFIRMASI' => $datas->thn_sppt_konfirmasi,
                    'TGL_BAYAR_KONFIRMASI' => $datas->tgl_bayar_konfirmasi,
                    'LOKASI_PENGUNDUH' => $datas->lokasi_pengunduh,
                    'JENIS_PENGUNDUH' => $datas->jenis_pengunduh,
                    "SOURCE" => $datas->source,
                    "NO_SURAT_HELPDESK" => $request->no_surat,
                    "KETERANGAN_HAPUS" => $request->keterangan,
                    "NIK_PENGHAPUS" => $user->nik
                ]
            );
        }


        if ($dataInsert) {
            DB::table('TBL_REGISTER_ESPPT')->where('ID', $request->id_nop)->delete();
            $status['status_insert'] = "success";
        } else {
            $status['status_insert'] = "gagal";
        }

        return response()->json($status);
    }

    public function download_dokumen($filename)
    {
        $data_pendukung = DB::table("TBL_D_PERMOHONAN_PELAYANAN")
            ->where('nama_file', 'like', "%$filename%")
            ->first();
        // dd($data_pendukung->m_permohonan_id);
        if ($data_pendukung) {
            $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
                ->first();

            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
            // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
            } else {
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
            }
            // $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
        } else { // untuk mencari dokumen sk
            $data_pendukung = DB::table("TBL_M_PERMOHONAN_PELAYANAN")
                ->where('nama_dokumen_sk', 'like', "%$filename%")
                ->first();
            if ($data_pendukung) {
                $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                    ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
                    ->first();
                $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
                // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
                if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
                } else {
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
                }
                // $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
            }
        }
//sini
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        return $hcp->getHCPFileNew($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function download_dokumen_pbb($filename, $m_permohonan_id)
    {
        $user = auth()->user();

        $dokumen_sk = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select('ref_jenis_pelayanan_detail_new.nm_pelayanan_detail', 'm_permohonan_id', 'nama_dokumen_sk', 'no_pelayanan', 'nama_pemohon', 'alamat_pemohon', 'nama_op', 'alamat_objek', 'file_type_sk', 'nip_upload', 'path_dokumen_sk', 'ref_jenis_pajak_new.nama_pajak', 'peraturan', 'ref_jenis_pelayanan_new.nama', 'tbl_m_permohonan_pelayanan.id_jenis_pajak','tbl_m_permohonan_pelayanan.id_jenis_pelayanan', 'tbl_m_permohonan_pelayanan.nopd_pemohon')
            ->where('m_permohonan_id', $m_permohonan_id)
            //->where('nama_dokumen_sk',)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_dokumen_sk;
            } else {
                $suratpbb = MSurat::where('m_surat_id', $m_permohonan_id)->first();
                $file_path = $suratpbb->file_path;
            }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $file_path
        ]);

        if(!empty($user)) {
            $data_log = array(
                'id_jenis_pajak' => $dokumen_sk->id_jenis_pajak,
                'id_jenis_pelayanan' => $dokumen_sk->id_jenis_pelayanan,
                'userid' => $user->userid,
                'nama_pemohon' => $dokumen_sk->nama_pemohon,
                'nop' => $dokumen_sk->nopd_pemohon,
                'tgl_rekam' => date('Y-m-d H:i:s'),
                'jenis_user' => 'PETUGAS',
                'source' => 'PAJOL',
            );
        } else {
            $data_log = array(
                'id_jenis_pajak' => $dokumen_sk->id_jenis_pajak,
                'id_jenis_pelayanan' => $dokumen_sk->id_jenis_pelayanan,
                'userid' => '',
                'nama_pemohon' => $dokumen_sk->nama_pemohon,
                'nop' => $dokumen_sk->nopd_pemohon,
                'tgl_rekam' => date('Y-m-d H:i:s'),
                'jenis_user' => '',
                'source' => 'EMAIL',
            );
        }

        LogDownloadDokumen::create($data_log);

        return $hcp->getHCPFileGlobal($filename);
    }
    public function download_permohonan_pbb($filename, $m_permohonan_id)
    {
        $dokumen_sk = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_file_srt;
            }
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $path = $pajakonlinefiles.'/'.$file_path;
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $path
        ]);
        $hcpfile = $hcp->getHCPFileGlobal($filename);
        $type = $this->getContenType($filename);
        header("Content-type: $type");
        if($type == "application/pdf"){
            $file = "data:$type;base64," . base64_encode($hcpfile);
            $showDokumen = '<iframe src="' . $file . '" width="100%" height="100%"></iframe>';
        } else{
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
        }
        return $showDokumen;

    }

    public function download_pernyataan_pbb($filename, $m_permohonan_id)
    {
        $dokumen_sk = MPermohonanPelayanan::where('m_permohonan_id', $m_permohonan_id)
            ->first();
            if (!empty($dokumen_sk)){
                $file_path = $dokumen_sk->path_file_pernyataan;
            }
        $pajakonlinefiles = config('bprd.hcp.pajakonline.api_path');
        $path = $pajakonlinefiles.'/'.$file_path;
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => $path
        ]);

        $hcpfile = $hcp->getHCPFileGlobal($filename);
        $type = $this->getContenType($filename);
        header("Content-type: $type");
        if($type == "application/pdf"){
            $file = "data:$type;base64," . base64_encode($hcpfile);
            $showDokumen = '<iframe src="' . $file . '" width="100%" height="100%"></iframe>';
        } else{
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
        }
        return $showDokumen;
    }

    public function get_detail_pbb(Request $request)
    {
        $permohonan = MPermohonanPelayanan::with('user')->find($request->m_permohonan_id);
        // dd($permohonan);

        $detail_pelayanan = DB::table('tbl_m_permohonan_pelayanan')
            ->join('ref_jenis_pajak_new', 'tbl_m_permohonan_pelayanan.id_jenis_pajak', '=', 'ref_jenis_pajak_new.id_jenis_pajak')
            ->join('ref_jenis_pelayanan_new', 'tbl_m_permohonan_pelayanan.id_jenis_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->join('ref_jenis_pelayanan_detail_new', 'ref_jenis_pelayanan_detail_new.id_jns_pelayanan', '=', 'ref_jenis_pelayanan_new.id_jns_pelayanan')
            ->select('ref_jenis_pajak_new.nama_pajak', 'peraturan', 'ref_jenis_pelayanan_new.nama', 'ref_jenis_pelayanan_detail_new.nm_pelayanan_detail')
            ->where('m_permohonan_id', $permohonan->m_permohonan_id)
            ->whereRaw('tbl_m_permohonan_pelayanan.urut_sub_detail = ref_jenis_pelayanan_detail_new.urut_detail_pelayanan')
            ->get()[0];

        $pendukungs = DB::select("select a.id_template_dok_pel, a.id_jns_pajak, a.urut_pelayanan, nama_pelayanan, f.urut_detail_pelayanan, f.nm_pelayanan_detail,
        a.urut_dokumen, a.lampiran_dokumen|| ' ' ||a.nm_sub_detail syarat, a.ket_optional, a.urut_sub_detail, a.nm_sub_detail, id_jenis_dokumen, c.nama
        ,d_permohonan_id, d.m_permohonan_id, d.id_template_dok_pel, d.id_jenis_pajak,
        nama_file, path_file, e.unitkerja,  d.lampiran_dokumen,b.no_pelayanan,
        filetype from ref_template_dokumen_pel_new a, tbl_m_permohonan_pelayanan b,
        ref_jenis_pelayanan_new c, tbl_d_permohonan_pelayanan d
        ,tbl_ref_kantor e, ref_jenis_pelayanan_detail_new f
        where a.id_jns_pajak = b.id_jenis_pajak
        and a.id_jns_pajak = c.id_jns_pajak
         and a.id_template_dok_pel = d.id_template_dok_pel
        and d.urut_dokumen = a.urut_dokumen
        and c.id_jns_pelayanan = b.id_jenis_pelayanan
        and c.urut = a.urut_pelayanan
        and  A.urut_detail_pelayanan = f.urut_detail_pelayanan
        and b.m_permohonan_id = $permohonan->m_permohonan_id
        and b.m_permohonan_id = d.m_permohonan_id
        and e.id = b.unit_kewenangan
        and c.id_jns_pelayanan = f.id_jns_pelayanan
        and c.id_jns_pajak = $permohonan->id_jenis_pajak
        and f.urut_detail_pelayanan =$permohonan->urut_sub_detail
        order by  urut_dokumen
         ");

        $disposisi = array();

        if ($permohonan->status_permohonan == 7) {
            $disposisi = DB::select("SELECT * FROM TBL_M_PERMOHONAN_PELAYANAN
            INNER JOIN TBL_M_PERMOHONAN_DISPOSISI ON
            TBL_M_PERMOHONAN_DISPOSISI.NO_PELAYANAN = TBL_M_PERMOHONAN_PELAYANAN.NO_PELAYANAN
            INNER JOIN TBL_SATUAN_DISPOSISI ON
            TBL_SATUAN_DISPOSISI.ID = TBL_M_PERMOHONAN_DISPOSISI.SATUAN_ID
            WHERE M_PERMOHONAN_ID = $request->m_permohonan_id");
        }
        if($permohonan->jenis_user == 'PPAT'){
            $folder = $permohonan->nik_user_ppat;
        } else {
            $folder = $permohonan->nik_npwp_m_user;
        }
        // $folder = $permohonan->nik_npwp_m_user;

        $dokHtml = '';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->lampiran_dokumen) {

                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                } else {
                }
                $src = url('petugas/pelayanan/preview_dokumen/' . str_replace('HCP://', '', $pendukung->nama_file));
                $href = url('petugas/pelayanan/preview_dokumen/' . str_replace('HCP://', '', $pendukung->nama_file));


                /*
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    if(str_contains($pendukung->nama_file, 'HCP://')){
                        $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    }else{
                        $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    //$href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    // $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    // $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    if(str_contains($pendukung->nama_file, 'HCP://')){
                        $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    }else{
                        $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }
                } else {
                    //$src = $href = url('images/WP/'.$folder.'pelayanan/'.$pendukung->lampiran_dokumen);
                    // $src = $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    // $src = $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    if(str_contains($pendukung->nama_file, 'HCP://')){
                        $src = $href = url('petugas/pelayanan/download_dokumen/'. str_replace('HCP://', '', $pendukung->nama_file));
                    }else{
                        $src = $href = url('imagespelayanan/WP/' . $folder . 'depepe/' . $pendukung->no_pelayanan . '/' . $pendukung->nama_file);
                    }

                }
                */
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->urut_dokumen . '" style="max-width: 50%; max-height: 50px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 50%; max-height: 50px;">';
            }

            $dokHtml .= '<div class="row clearfix data-pendukung">' .
                '<div class="col-xs-3">' .
                $filelampiran .
                '<input type="file" name="imagedokumenpendukung' . $pendukung->urut_dokumen . '" id="imagedokumenpendukung' . $pendukung->urut_dokumen . '" style="display: none;" accept="image/*;capture=camera" />' .
                '</div>' .
                '<div class="col-xs-9">' .
                '<p class="m-b-10 font-bold">' . $pendukung->syarat . '</p>' .
                '<span id="filename-dokumen-pendukung' . $pendukung->urut_dokumen . '"><a href="' . $href . '" target="_blank">' . $pendukung->nama_file . '</a></span>' .
                '</div>' .
                '</div>';
        }
        if($permohonan->status_wp == 1){
            $status_wp = "Hidup";
        } else {
            $status_wp = "Wafat";
        }
        $encrypted_nop_thn_pajak = encrypt(['nop' => ''.$permohonan->nopd_pemohon.'', 'thn_pajak' => ''.$permohonan->tahun_pajak.'']);
        $link = url("/esppt/download_esppt/pbb/") . "/" . $encrypted_nop_thn_pajak;

        $details = array();
        $details['no_pelayanan'] = $permohonan->no_pelayanan;
        $details['nama_pemohon'] = $permohonan->nama_pemohon;
        $details['alamat_pemohon'] = $permohonan->alamat_pemohon;
        $details['rt_pemohon'] = $permohonan->rt_pemohon;
        $details['rw_pemohon'] = $permohonan->rw_pemohon;
        $details['dati2_pemohon'] = $permohonan->rt_pemohon;
        $details['kec_pemohon'] = $permohonan->kec_pemohon;
        $details['kel_pemohon'] = $permohonan->kel_pemohon;
        $details['nik_npwp_pemohon'] = $permohonan->nik_npwp_pemohon;
        if($permohonan->jenis_user == 'PPAT'){
            $user_ppat = DB::select("SELECT * FROM TBL_M_USER_PPAT WHERE userid = ".$permohonan->user_id_ppat."");
            $details['nohp'] = $user_ppat[0]->nohp;
            $details['alamatemail'] = $user_ppat[0]->alamatemail;
        }else {
            $details['nohp'] = $permohonan->user->nohp;
            $details['alamatemail'] = $permohonan->user->alamatemail;
        }
        $details['nama_op'] = $permohonan->nama_op;
        $details['no_ketetapan_pemohon'] = $permohonan->no_ketetapan_pemohon;
        $details['dati2_objek'] = $permohonan->dati2_objek;
        $details['kec_objek'] = $permohonan->kec_objek;
        $details['kel_objek'] = $permohonan->kel_objek;
        $details['nopd_pemohon'] = $permohonan->nopd_pemohon;
        $details['npwpd_pemohon'] = $permohonan->npwpd_pemohon;
        $details['alamat_objek'] = $permohonan->alamat_objek;
        $details['nama_pajak'] = $detail_pelayanan->nama_pajak;
        $details['nama'] = $detail_pelayanan->nama;
        $details['sub_jenis'] = $detail_pelayanan->nm_pelayanan_detail;
        $details['status_wp'] = $status_wp;
        $details['no_sk_wp'] = $permohonan->no_sk_wp;
        $details['nama_sk_wp'] = $permohonan->nama_sk_wp;
        $details['id_jenis_pelayanan'] = $permohonan->id_jenis_pelayanan;
        $details['dokumen'] = $dokHtml;
        $details['jenis_dokumen'] = $permohonan->jenis_dokumen;
        $details['disposisi'] = $disposisi;
        $details['tahun_pajak'] = $permohonan->tahun_pajak;
        $details['link'] = $link;
        $details['obej_ke'] = $permohonan->objek_ke;
        if(!empty($permohonan->nama_file_pernyataan)){
            $details['cek_pyt'] = 'isi';
            $details['link_pernyataan'] = url("/petugas/pelayanan/download_pernyataan_pbb") . "/" . $permohonan->nama_file_pernyataan . "/" . $permohonan->m_permohonan_id;
        } else {
            $details['cek_pyt'] = 'kosong';
            $details['link_pernyataan'] = 'kosong';
        }
        if(!empty($permohonan->nama_file_srt)){
            $details['cek_prm'] = 'isi';
            $details['link_permohonan'] = url("/petugas/pelayanan/download_permohonan_pbb") . "/" . $permohonan->nama_file_srt . "/" . $permohonan->m_permohonan_id;
        } else {
            $details['cek_prm'] = 'kosong';
            $details['link_permohonan'] = 'kosong';
        }

        return json_encode($details);
    }

    public function previewDokumen($filename)
    {
        $data_pendukung = DB::table("TBL_D_PERMOHONAN_PELAYANAN")
                ->where('nama_file', 'like', "%$filename%")
                ->first();
        // dd($data_pendukung->m_permohonan_id);
        if ($data_pendukung) {
            $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
                ->first();

            // dd($Mpermohonan_pelayanan);
            $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
            // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
            if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
            } else {
                $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
            }
            // $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
        } else { // untuk mencari dokumen sk
            $data_pendukung = DB::table("TBL_M_PERMOHONAN_PELAYANAN")
                ->where('nama_dokumen_sk', 'like', "%$filename%")
                ->first();
            if ($data_pendukung) {
                $Mpermohonan_pelayanan = DB::table('TBL_M_PERMOHONAN_PELAYANAN')
                    ->where('m_permohonan_id', $data_pendukung->m_permohonan_id)
                    ->first();
                $id_jenis_pajak = $Mpermohonan_pelayanan->id_jenis_pajak;
                // $m_user_id = $Mpermohonan_pelayanan->m_user_id;
                if($Mpermohonan_pelayanan->jenis_user == 'PPAT'){
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_user_ppat;
                } else {
                    $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
                }
                // $nik_npwp_kehakiman = $Mpermohonan_pelayanan->nik_npwp_m_user;
            }
        }
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        // $preview=$hcp->getHCPFileNew($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
        // $filepath = $data_pendukung->path_file;
        // return $hcp->showFile($filename, $filepath);
        $hcpfile = $hcp->getHCPFileNew($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
        $type = $this->getContenType($filename);

        if ($type == "application/pdf") {
            header("Content-type: $type");
            header("Content-Disposition: inline; filename=$filename");
            header("Content-Length: " . strlen($hcpfile));
            echo $hcpfile;
        } else {
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
            return $showDokumen;
        }

    }

    public function getContenType($filename) {
        switch($filename) {
            case stripos(strtolower($filename), '.jpg') !== false:
            case stripos(strtolower($filename), '.jpeg') !== false:
                return "image/jpeg";
            case stripos(strtolower($filename), '.png') !== false:
                return "image/png";
            case stripos(strtolower($filename), '.xls') !== false:
                return "application/vnd.ms-excel";
            case stripos(strtolower($filename), '.xlsx') !== false:
                return "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet";
            case stripos(strtolower($filename), '.rar') !== false:
                return "application/vnd.rar";
            case stripos(strtolower($filename), '.zip') !== false:
                return "application/zip";
            default:
                return "application/pdf";
        }
    }



    public function download_dokumen_bphtb($filenames, $nik_npwp_kehakiman, $id_jenis_pajak)
    {

        $filename = str_replace('+', '/', $filenames);

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return $hcp->getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
    }

    public function ins_to_coretax($id_nopd)
    {
        $user = Auth::User();
        $cek_tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)
            ->get();

        if (sizeof($cek_tmp_reg_detail) == 2) {
            $ins_to_coretax_pengurangan = $this->ins_to_coretax_pengurangan($cek_tmp_reg_detail);
            return $ins_to_coretax_pengurangan;
        } elseif (sizeof($cek_tmp_reg_detail) == 0) {
            return response()->json([
                "message" => "Data TMP Reg Detail dengan ID NOPD ini tidak ada!",
            ]);
        } else {
            $tmp_reg_detail = TmpRegDetail::where("id_nopd", $id_nopd)->first();
            if (!$tmp_reg_detail) {
                return response()->json([
                    "message" => "Data TMP Reg Detail dengan ID NOPD ini tidak ada!",
                ]);
            } else {
                $tmp_reg = TmpReg::where("id_pelayanan", $tmp_reg_detail->id_pelayanan)
                    ->first();
            }

            $bphtb = BPHTBNEW::join('CORETAX_NG.DAT_OBJEK', 'CORETAX_NG.DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                ->join('CORETAX_NG.DAT_SUBJEK', 'CORETAX_NG.DAT_SUBJEK.id_npwpd', '=', 'CORETAX_NG.DAT_OBJEK.id_npwpd')
                ->where('CORETAX_NG.DAT_OBJEK.id_nopd', $id_nopd)->first();

            // First Update TMP REG Proses
            $dat_pelayanan = DB::select("SELECT * FROM CORETAX_NG.DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '" . $tmp_reg_detail->no_pelayanan . "'");

            if ($bphtb->id_jenis_objek == 2) {
                $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            } elseif ($bphtb->is_pembebasan == 1) {
                $banks = DatPembayaran::where("id_nopd", $id_nopd)->first();
            } else {
                $mbayarpajak = MBayarPajak::where('kode', $id_nopd)->first();
                $banks = DatPembayaran::where("kode_bayar", $mbayarpajak->kodebayar)->first();
            }

            if (!$dat_pelayanan) {
                $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                try {

                    DB::beginTransaction();

                    $pelayanan_proses = [];

                    $DatPelayanan = new DatPelayanan;
                    $DatPelayanan->id_pelayanan = $dual_s->nextid;
                    $DatPelayanan->tgl_perkiraan_selesai = $tmp_reg->tgl_perkiraan_selesai;
                    $DatPelayanan->id_npwpd = $tmp_reg->id_npwpd;
                    $DatPelayanan->id_unit = 14;
                    $DatPelayanan->id_jenis_pajak = $tmp_reg->id_jenis_pajak;
                    $DatPelayanan->id_jenis_pelayanan = $tmp_reg->id_jenis_pelayanan;
                    $DatPelayanan->id_jenis_pelayanan_det = $tmp_reg->id_jenis_pelayanan_det;
                    $DatPelayanan->no_pelayanan = $tmp_reg_detail->no_pelayanan;
                    $DatPelayanan->nip_petugas = $user->nik;
                    $DatPelayanan->tgl_pelayanan = $tmp_reg->tgl_pelayanan;
                    $DatPelayanan->tgl_surat_permohonan = $tmp_reg->tgl_surat_permohonan;
                    $DatPelayanan->no_srt_permohonan = $tmp_reg->no_srt_permohonan;
                    $DatPelayanan->keterangan = $tmp_reg->keterangan;
                    $DatPelayanan->catatan_pelayanan = $tmp_reg->catatan_pelayanan;
                    $DatPelayanan->nama_pemohon = $tmp_reg->nama_pemohon;
                    $DatPelayanan->alamat_pemohon = $tmp_reg->alamat_pemohon;
                    $DatPelayanan->id_kolektif = $tmp_reg->id_kolektif;
                    $DatPelayanan->asal_permohonan = 1;

                    if ($DatPelayanan->save()) {
                        $DatPelayananDetail = new DatPelayananDetail;
                        $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                        $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                        $DatPelayananDetail->id_unit = 14;
                        $DatPelayananDetail->id_nopd = $tmp_reg_detail->id_nopd;
                        $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                        $DatPelayananDetail->id_jenis_pajak = $tmp_reg_detail->id_jenis_pajak;
                        $DatPelayananDetail->id_jenis_pelayanan = $tmp_reg_detail->id_jenis_pelayanan;
                        $DatPelayananDetail->id_jenis_pelayanan_det = $tmp_reg_detail->id_jenis_pelayanan_det;
                        $DatPelayananDetail->no_pelayanan = $tmp_reg_detail->no_pelayanan;
                        $DatPelayananDetail->nip_petugas = $user->nik;
                        $DatPelayananDetail->nopd = $tmp_reg_detail->nopd;
                        $DatPelayananDetail->nopd_new = $tmp_reg_detail->nopd_new;
                        $DatPelayananDetail->nop_pbb = $tmp_reg_detail->nop_pbb;

                        if ($DatPelayananDetail->save()) {
                            $jnsplyn = (int)substr($tmp_reg_detail->id_jenis_pelayanan, strlen($tmp_reg_detail->id_jenis_pelayanan) - 1, strlen($tmp_reg_detail->id_jenis_pelayanan));
                            $jnsplyndtl = (int)substr($tmp_reg_detail->id_jenis_pelayanan_det, strlen($tmp_reg_detail->id_jenis_pelayanan_det) - 1, strlen($tmp_reg_detail->id_jenis_pelayanan_det));

                            foreach (dokumen_uploads_coretax($jnsplyn, $jnsplyndtl) as $dok) {
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $id_template_dok_pel = $dok->id_template_dok_pel;
                                if ($dok->ket_optional == 1) {
                                    $flag_upload = 'Y';
                                } else {
                                    $flag_upload = 'N';
                                }
                                $getFile = DokumenPendukungCoreTax::where('id_nopd', $id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                                // if(isset($getFile->path_dokumen)
                                $path_file = $getFile->path_dokumen ?? "-";
                                $file_name = $getFile->file_name ?? "-";

                                $insFileCore = new DatPelayananLampiran;
                                $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                                $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                $insFileCore->path_file = $path_file;
                                $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                $insFileCore->nip_petugas = $user->nik;
                                $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                                $insFileCore->flag_upload = $flag_upload;
                                $insFileCore->save();
                            }

                            $tmp_reg_proses_before_update = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                            $status_tmp_reg = 0;
                            if (sizeof($tmp_reg_proses_before_update) > 0) {
                                $get_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->first();
                                $mulai = new \DateTime($get_tmp_reg_proses_pertama->mulai);
                                $selesai = new \DateTime;
                                $calcTime = date_diff($mulai, $selesai);

                                $data_tmp_reg_proses_pertama = [
                                    "selesai" => date("Y-m-d H:i:s"),
                                    "durasi" => $calcTime->d . " Hari " . $calcTime->h . " Jam " . $calcTime->i . " Menit",
                                    "status_aktif" => 0,
                                ];
                                $upd_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_pertama);
                                if ($upd_tmp_reg_proses_pertama == 1) {
                                    $data_tmp_reg_proses_kedua = [
                                        "mulai" => date("Y-m-d H:i:s"),
                                        "status_aktif" => 1,
                                    ];
                                    $upd_tmp_reg_proses_kedua = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 3)->update($data_tmp_reg_proses_kedua);
                                    $status_tmp_reg = $upd_tmp_reg_proses_kedua;
                                }
                            }

                            // pelayanan proses
                            $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                            $ID_PEL = $DatPelayanan->id_pelayanan;
                            $ID_JENIS_PAJAK = $tmp_reg->id_jenis_pajak;
                            $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;

                            if ($banks->jml_yg_dibayar > 0) {
                                $id_status_sspd = '11005001';
                            } else {
                                $id_status_sspd = '11005002';
                            }

                            $dual_ob = DB::select('SELECT CORETAX_NG.DAT_OBJEK_BPHTB_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                            $id_akta = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 2)->where("lookup_id", $bphtb->id_akta)->first();
                            // $id_sertipikat = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 4)->where("lookup_id", $bphtb->id_sertipikat)->first();

                            // Get CORETAX_NG Ref Unit
                            $unit = RefUnit::where("id_kantor_pajol", $bphtb->id_wil)->first();
                            // Get CORETAX_NG Ref Wil
                            $wil = RefWil::where("id_unit", $unit->id_unit)->first();

                            $DatObjekBphtb = new DatObjekBphtb;
                            $DatObjekBphtb->id_nopd_bphtb = $dual_ob->nextid;
                            $DatObjekBphtb->id_nopd =  $bphtb->id_nopd;
                            // $DatObjekBphtb->nop = $bphtb->nop;
                            $DatObjekBphtb->hrgtransaksi = $bphtb->hrgtransaksi;
                            $DatObjekBphtb->id_wil = $wil->id_wil;
                            $DatObjekBphtb->npop = $bphtb->npop;
                            $DatObjekBphtb->npoptkp = $bphtb->npoptkp;
                            $DatObjekBphtb->npopkp = $bphtb->npopkp;
                            $DatObjekBphtb->luasbangunan = $bphtb->luasbangunan;
                            $DatObjekBphtb->njopbangunanm2 = $bphtb->njopbangunanm2;
                            $DatObjekBphtb->njopbangunan = $bphtb->njopbangunan;
                            $DatObjekBphtb->tgl_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->no_akta = $bphtb->no_akta;
                            // $DatObjekBphtb->id_akta = isset($id_akta->id_param) ? $id_akta->id_param : null;
                            $DatObjekBphtb->id_akta = $bphtb->id_akta;
                            $DatObjekBphtb->tgl_terima_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->kd_perolehan = $bphtb->kd_perolehan;
                            $DatObjekBphtb->id_nilai_transaksi = $bphtb->id_nilai_transaksi;
                            $DatObjekBphtb->id_status_sspd = $id_status_sspd;
                            $DatObjekBphtb->id_sertipikat = $bphtb->id_sertipikat;
                            $DatObjekBphtb->tgl_sertipikat = $bphtb->tgl_sertipikat;
                            $DatObjekBphtb->no_sertipikat = $bphtb->no_sertipikat;
                            $DatObjekBphtb->id_aphb = $bphtb->id_aphb;
                            $DatObjekBphtb->pembagi_aphb = $bphtb->pembagi_aphb;
                            $DatObjekBphtb->nilai_aphb = $bphtb->nilai_aphb;
                            $DatObjekBphtb->id_transaksi_lelang = $bphtb->id_transaksi_lelang;
                            $DatObjekBphtb->luas_bumi = $bphtb->luas_bumi;
                            $DatObjekBphtb->njopbumim2 = $bphtb->njopbumim2;
                            $DatObjekBphtb->njopbumi = $bphtb->njopbumi;
                            $DatObjekBphtb->luasbumibersama = $bphtb->luasbumibersama;
                            $DatObjekBphtb->njopbumibersamam2 = $bphtb->njopbumibersamam2;
                            $DatObjekBphtb->njopbumibersama = $bphtb->njopbumibersama;
                            $DatObjekBphtb->luasbangunanbersama = $bphtb->luasbangunanbersama;
                            $DatObjekBphtb->njopbangunanbersamam2 = $bphtb->njopbangunanbersamam2;
                            $DatObjekBphtb->njopbangunanbersama = $bphtb->njopbangunanbersama;
                            // $DatObjekBphtb->id_jenis_objek = $bphtb->id_jenis_objek;

                            $DatObjekBphtb->id_jenis_njop = $bphtb->id_jenis_njop;
                            $DatObjekBphtb->no_sk_njop = $bphtb->no_sk_njop;
                            $DatObjekBphtb->tahun_njop = $bphtb->tahun_njop;
                            $DatObjekBphtb->njop_total = $bphtb->njop_total;

                            $DatObjekBphtb->id_jenis_penjual = $bphtb->id_jenis_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nama_penjual = $bphtb->nama_penjual;
                            $DatObjekBphtb->alamat_penjual = $bphtb->alamat_penjual;
                            $DatObjekBphtb->dpp = $bphtb->dpp;
                            $DatObjekBphtb->tarif = $bphtb->tarif;
                            $DatObjekBphtb->bphtb_terutang = $bphtb->bphtb_terutang;
                            $DatObjekBphtb->id_pengenaan_sspd = $bphtb->id_pengenaan_sspd;
                            $DatObjekBphtb->persen_pengenaan_sspd = $bphtb->persen_pengenaan_sspd;
                            $DatObjekBphtb->nilai_pengenaan_sspd = $bphtb->nilai_pengenaan_sspd;
                            $DatObjekBphtb->persen_pengurangan = $bphtb->persen_pengurangan;
                            $DatObjekBphtb->nilai_pengurangan = $bphtb->nilai_pengurangan;

                            $DatObjekBphtb->bphtb_harus_dibayar_sspd = $bphtb->bphtb_harus_dibayar_sspd;
                            $DatObjekBphtb->nik_ppat = $bphtb->nik_ppat;
                            $DatObjekBphtb->nama_ppat = $bphtb->nama_ppat;
                            $DatObjekBphtb->npwp_ppat = $bphtb->npwp_ppat;
                            $DatObjekBphtb->nip_petugas = $bphtb->nip_petugas;
                            $DatObjekBphtb->lat_objek = $bphtb->lat_objek;
                            $DatObjekBphtb->long_objek = $bphtb->long_objek;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->id_pelayanan = $ID_PEL;
                            $DatObjekBphtb->id_jenis_setoran = $banks->id_jenis_setoran;
                            //from DAT_PEMBAYARAN
                            $DatObjekBphtb->ntpd = $banks->kd_pengesahan;
                            $DatObjekBphtb->nilai_total_dibayar = $banks->jml_yg_dibayar;
                            $DatObjekBphtb->nilai_pokok = $banks->jml_pokok;
                            $DatObjekBphtb->nilai_bunga = $banks->jml_sanksi;
                            $DatObjekBphtb->nilai_sanksi = $banks->jml_denda;
                            $DatObjekBphtb->nilai_denda = $banks->jml_bunga;
                            //to this
                            $DatObjekBphtb->bank = $bphtb->bank;
                            $DatObjekBphtb->tgl_bayar = $bphtb->tgl_bayar;

                            //add by indra
                            $DatObjekBphtb->tgl_register = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_register = $tmp_reg_detail->no_pelayanan;
                            $DatObjekBphtb->tgl_sspd = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_form_sspd = $tmp_reg_detail->no_pelayanan;
                            //end
                            if ($DatObjekBphtb->save()) {
                                if ($status_tmp_reg == 1) {
                                    $tmp_reg_proses = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                                    foreach ($tmp_reg_proses as $key => $proses) {
                                        $DatPelayananProses = new DatPelayananProses;
                                        $DatPelayananProses->id_pelayanan = $ID_PEL;
                                        $DatPelayananProses->id_jenis_pajak = $ID_JENIS_PAJAK;
                                        $DatPelayananProses->id_jenis_pelayanan = $ID_JENIS_PELAYANAN;
                                        $DatPelayananProses->urutan = $proses->urutan;
                                        $DatPelayananProses->nama_sop = $proses->nama_sop;
                                        $DatPelayananProses->deskripsi_sop = $proses->deskripsi_sop;
                                        $DatPelayananProses->mulai = $proses->mulai;
                                        $DatPelayananProses->selesai = $proses->selesai;
                                        $DatPelayananProses->durasi = $proses->durasi;
                                        $DatPelayananProses->keterangan = $proses->keterangan;
                                        $DatPelayananProses->id_status = $proses->id_status;
                                        $DatPelayananProses->tgl_rekam = $proses->tgl_rekam;
                                        $DatPelayananProses->tgl_upd = $proses->tgl_upd;
                                        $DatPelayananProses->nip_petugas = $proses->nip_petugas;
                                        $DatPelayananProses->status_aktif = $proses->status_aktif;
                                        $DatPelayananProses->id_jenis_pelayanan_det = $ID_JENIS_PELAYANAN_DET;
                                        $DatPelayananProses->tampilkan = 'Y';
                                        $DatPelayananProses->id_role = $proses->id_role;
                                        $DatPelayananProses->nip_ttd = $proses->nip_ttd;
                                        $DatPelayananProses->ket_ttd = $proses->ket_ttd;
                                        $DatPelayananProses->jabatan_ttd = $proses->jabatan_ttd;

                                        if ($DatPelayananProses->save()) {
                                            array_push($pelayanan_proses, $DatPelayananProses);
                                        } else {
                                            DB::rollback();
                                            return redirect("petugas/pelayanan");
                                        }
                                    }
                                }
                                //SEND EMAIL
                                if (in_array($DatPelayanan->id_jenis_pajak, [4, 11])) {
                                    if (!empty($this->email)) {
                                        $pelayanan_proses = DatPelayananProses::where('id_pelayanan', $DatPelayanan->id_pelayanan)->where('urutan', 1)->first();
                                        // Mail::to(trim($this->email))
                                        Mail::to(trim($bphtb->email))
                                            ->send(new BPHTBNEWApproved($pelayanan_proses));
                                    }
                                }
                            } else {
                                $errs = [];
                                DB::rollback();
                                return $errs;
                            }
                        } else {
                            $errs = [];
                            DB::rollback();
                            return $errs;
                        }
                    }
                    BPHTBNEW::where('id_nopd', $id_nopd)->update([
                        'id_status_sspd' => 99,
                    ]);

                    DB::commit();
                    return $pelayanan_proses;
                } catch (Throwable $e) {
                    $errs = [];
                    DB::rollback();
                    return $errs;
                }
            } else {
                $errs = [];
                DB::rollback();
                return $errs;
            }
        }
    }

    public function ins_to_coretax_pengurangan($data_pengurangan)
    {
        $user = Auth::User();

        $pelayanan_proses = [];
        $pelayanan_data = [];

        try {
            foreach ($data_pengurangan as $key => $pengurangan) {
                $bphtb = BPHTBNEW::join('CORETAX_NG.DAT_OBJEK', 'CORETAX_NG.DAT_OBJEK.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.id_nopd')
                    ->join('CORETAX_NG.DAT_SUBJEK', 'CORETAX_NG.DAT_SUBJEK.id_npwpd', '=', 'CORETAX_NG.DAT_OBJEK.id_npwpd')
                    ->where('CORETAX_NG.DAT_OBJEK.id_nopd', $pengurangan->id_nopd)->first();

                $tmp_reg = TmpReg::where("id_pelayanan", $pengurangan->id_pelayanan)->first();

                // First Update TMP REG Proses
                $dat_pelayanan = DB::select("SELECT * FROM CORETAX_NG.DAT_PELAYANAN x WHERE x.NO_PELAYANAN = '" . $pengurangan->no_pelayanan . "'");

                $banks = DatPembayaran::where("id_nopd", $pengurangan->id_nopd)->first();

                $tmp_reg_proses_before_update = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                $status_tmp_reg = 0;
                if (sizeof($tmp_reg_proses_before_update) > 0) {
                    foreach ($tmp_reg_proses_before_update as $keys => $tmpreg) {
                        if ($tmpreg->nama_sop != "PENGURANGAN POKOK") {
                            $get_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->first();

                            $mulai = new \DateTime($get_tmp_reg_proses_pertama->mulai);
                            $selesai = new \DateTime;
                            $calcTime = date_diff($mulai, $selesai);

                            $data_tmp_reg_proses_pertama = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime->d . " Hari " . $calcTime->h . " Jam " . $calcTime->i . " Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_pertama);
                            if ($upd_tmp_reg_proses_pertama == 1) {
                                $data_tmp_reg_proses_kedua = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 3)->update($data_tmp_reg_proses_kedua);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua;
                            }
                        } else {
                            $get_tmp_reg_proses_pertama_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->first();

                            $mulai_pengurangan = new \DateTime($get_tmp_reg_proses_pertama_pengurangan->mulai);
                            $selesai_pengurangan = new \DateTime;
                            $calcTime_pengurangan = date_diff($mulai_pengurangan, $selesai_pengurangan);

                            $data_tmp_reg_proses_pertama_pengurangan = [
                                "selesai" => date("Y-m-d H:i:s"),
                                "durasi" => $calcTime_pengurangan->d . " Hari " . $calcTime_pengurangan->h . " Jam " . $calcTime_pengurangan->i . " Menit",
                                "status_aktif" => 0,
                            ];
                            $upd_tmp_reg_proses_pertama_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 1)->update($data_tmp_reg_proses_pertama_pengurangan);
                            if ($upd_tmp_reg_proses_pertama_pengurangan == 1) {
                                $data_tmp_reg_proses_kedua_pengurangan = [
                                    "mulai" => date("Y-m-d H:i:s"),
                                    "status_aktif" => 1,
                                ];
                                $upd_tmp_reg_proses_kedua_pengurangan = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->where("urutan", "=", 2)->update($data_tmp_reg_proses_kedua_pengurangan);
                                $status_tmp_reg = $upd_tmp_reg_proses_kedua_pengurangan;
                            }
                        }
                    }
                }

                if (!$dat_pelayanan) {
                    $dual_s = DB::select('SELECT CORETAX_NG.DAT_PELAYANAN_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                    DB::beginTransaction();

                    $DatPelayanan = new DatPelayanan;
                    $DatPelayanan->id_pelayanan = $dual_s->nextid;
                    $DatPelayanan->tgl_perkiraan_selesai = $tmp_reg->tgl_perkiraan_selesai;
                    $DatPelayanan->id_npwpd = $tmp_reg->id_npwpd;
                    $DatPelayanan->id_unit = 14;
                    $DatPelayanan->id_jenis_pajak = $tmp_reg->id_jenis_pajak;
                    $DatPelayanan->id_jenis_pelayanan = $tmp_reg->id_jenis_pelayanan;
                    $DatPelayanan->id_jenis_pelayanan_det = $tmp_reg->id_jenis_pelayanan_det;
                    $DatPelayanan->no_pelayanan = $pengurangan->no_pelayanan;
                    $DatPelayanan->nip_petugas = $user->nik;
                    $DatPelayanan->tgl_pelayanan = $tmp_reg->tgl_pelayanan;
                    $DatPelayanan->tgl_surat_permohonan = $tmp_reg->tgl_surat_permohonan;
                    $DatPelayanan->no_srt_permohonan = $tmp_reg->no_srt_permohonan;
                    $DatPelayanan->keterangan = $tmp_reg->keterangan;
                    $DatPelayanan->catatan_pelayanan = $tmp_reg->catatan_pelayanan;
                    $DatPelayanan->nama_pemohon = $tmp_reg->nama_pemohon;
                    $DatPelayanan->alamat_pemohon = $tmp_reg->alamat_pemohon;
                    $DatPelayanan->id_kolektif = $tmp_reg->id_kolektif;
                    $DatPelayanan->asal_permohonan = 1;

                    if ($DatPelayanan->save()) {
                        $DatPelayananDetail = new DatPelayananDetail;
                        $DatPelayananDetail->id_pelayanan = $DatPelayanan->id_pelayanan;
                        $DatPelayananDetail->id_npwpd = $DatPelayanan->id_npwpd;
                        $DatPelayananDetail->id_unit = 14;
                        $DatPelayananDetail->id_nopd = $pengurangan->id_nopd;
                        $DatPelayananDetail->id_pelayanan = $dual_s->nextid;
                        $DatPelayananDetail->id_jenis_pajak = $pengurangan->id_jenis_pajak;
                        $DatPelayananDetail->id_jenis_pelayanan = $pengurangan->id_jenis_pelayanan;
                        $DatPelayananDetail->id_jenis_pelayanan_det = $pengurangan->id_jenis_pelayanan_det;
                        $DatPelayananDetail->no_pelayanan = $pengurangan->no_pelayanan;
                        $DatPelayananDetail->nip_petugas = $user->nik;
                        $DatPelayananDetail->nopd = $pengurangan->nopd;
                        $DatPelayananDetail->nopd_new = $pengurangan->nopd_new;
                        $DatPelayananDetail->nop_pbb = $pengurangan->nop_pbb;

                        if ($DatPelayananDetail->save()) {
                            $jnsplyn = (int)substr($pengurangan->id_jenis_pelayanan, strlen($pengurangan->id_jenis_pelayanan) - 1, strlen($pengurangan->id_jenis_pelayanan));
                            $jnsplyndtl = (int)substr($pengurangan->id_jenis_pelayanan_det, strlen($pengurangan->id_jenis_pelayanan_det) - 1, strlen($pengurangan->id_jenis_pelayanan_det));

                            foreach (dokumen_uploads_coretax($jnsplyn, $jnsplyndtl) as $dok) {
                                $id_jenis_dokumen = $dok->id_jenis_dokumen;
                                $id_template_dok_pel = $dok->id_template_dok_pel;
                                if ($dok->ket_optional == 1) {
                                    $flag_upload = 'Y';
                                } else {
                                    $flag_upload = 'N';
                                }
                                $getFile = DokumenPendukungCoreTax::where('id_nopd', $pengurangan->id_nopd)->where('id_jenis_dokumen', $id_jenis_dokumen)->first();
                                // if(isset($getFile->path_dokumen)
                                $path_file = $getFile->path_dokumen ?? "-";
                                $file_name = $getFile->file_name ?? "-";

                                $insFileCore = new DatPelayananLampiran;
                                $insFileCore->id_pelayanan_detail = $DatPelayananDetail->id_pelayanan_detail;
                                $insFileCore->id_pelayanan = $DatPelayananDetail->id_pelayanan;
                                $insFileCore->id_jenis_dokumen = $id_jenis_dokumen;
                                $insFileCore->no_pelayanan = $DatPelayananDetail->no_pelayanan;
                                $insFileCore->path_file = $path_file;
                                $insFileCore->file_name = str_replace("HCP://", "", $file_name);
                                $insFileCore->nip_petugas = $user->nik;
                                $insFileCore->id_template_dok_pel = $id_template_dok_pel;
                                $insFileCore->flag_upload = $flag_upload;
                                $insFileCore->save();
                            }

                            // pelayanan proses
                            $ID_JENIS_PELAYANAN_DET = $tmp_reg->id_jenis_pelayanan_det;
                            $ID_PEL = $DatPelayanan->id_pelayanan;
                            $ID_JENIS_PAJAK = $tmp_reg->id_jenis_pajak;
                            $ID_JENIS_PELAYANAN = $tmp_reg->id_jenis_pelayanan;

                            if ($banks->jml_yg_dibayar > 0) {
                                $id_status_sspd = '11005001';
                            } else {
                                $id_status_sspd = '11005002';
                            }

                            $dual_ob = DB::select('SELECT CORETAX_NG.DAT_OBJEK_BPHTB_SEQ.NEXTVAL AS NEXTID FROM DUAL')[0];

                            $id_akta = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 2)->where("lookup_id", $bphtb->id_akta)->first();
                            // $id_sertipikat = RefParam::where("jenis_id", "=", 11)->where("group_id", "=", 4)->where("lookup_id", $bphtb->id_sertipikat)->first();

                            // Get CORETAX_NG Ref Unit
                            $unit = RefUnit::where("id_kantor_pajol", $bphtb->id_wil)->first();
                            // Get CORETAX_NG Ref Wil
                            $wil = RefWil::where("id_unit", $unit->id_unit)->first();

                            if ($bphtb->is_pengurangan == 1 || $bphtb->is_pengurangan == "1") {
                                $dat_reg = [
                                    "id_pelayanan" => $ID_PEL,
                                ];
                                $gen_no_reg = $this->generate_no_reg_pengurangan($dat_reg);

                                $DatPengurangan = new DatPengurangan;
                                $DatPengurangan->id_jenis_pajak = $ID_JENIS_PAJAK;
                                $DatPengurangan->id_nopd = $bphtb->id_nopd;
                                $DatPengurangan->id_npwpd = $bphtb->id_npwpd;
                                // $DatPengurangan->no_sk_pengurangan = ;
                                // $DatPengurangan->tanggal_terbit = $bphtb->tgl_terima_akta;
                                // $DatPengurangan->tanggal_jatuh_tempo = date("Y-m-d H:i:s");
                                $DatPengurangan->tahun_pajak = date("Y");
                                $DatPengurangan->pengurangan_pokok = $banks->jml_pokok;
                                $DatPengurangan->pengurangan_bunga = $banks->jml_bunga;
                                $DatPengurangan->pengurangan_denda = $banks->jml_denda;
                                // $DatPengurangan->pengurangan_kenaikan = 0;
                                $DatPengurangan->total_pengurangan = $bphtb->nilai_pengurangan;
                                $DatPengurangan->id_status = 90025001;
                                $DatPengurangan->tgl_rekam = $bphtb->tgl_rekam;
                                $DatPengurangan->tgl_upd = $bphtb->tgl_upd;
                                $DatPengurangan->nip_petugas = $user->nik;
                                $DatPengurangan->id_pelayanan = $ID_PEL;
                                $DatPengurangan->persen_pengurangan_pokok = 0;
                                $DatPengurangan->persen_pengurangan_bunga = 0;
                                $DatPengurangan->persen_pengurangan_denda = 0;
                                $DatPengurangan->persen_pengurangan_kenaikan = 0;
                                $DatPengurangan->total_persen_pengurangan = $bphtb->persen_pengurangan;
                                $DatPengurangan->persen_yg_dimohonkan = $bphtb->persen_pengurangan;
                                // $DatPengurangan->tanggal_sk = ;
                                $DatPengurangan->no_register = $gen_no_reg;
                                $DatPengurangan->nop_pbb = $pengurangan->nop_pbb;
                                $DatPengurangan->id_unit = 14;
                                $DatPengurangan->source_pajak = "BPHTB";
                                $DatPengurangan->save();
                            }

                            $DatObjekBphtb = new DatObjekBphtb;
                            $DatObjekBphtb->id_nopd_bphtb = $dual_ob->nextid;
                            $DatObjekBphtb->id_nopd =  $bphtb->id_nopd;
                            // $DatObjekBphtb->nop = $bphtb->nop;
                            $DatObjekBphtb->hrgtransaksi = $bphtb->hrgtransaksi;
                            $DatObjekBphtb->id_wil = $wil->id_wil;
                            $DatObjekBphtb->npop = $bphtb->npop;
                            $DatObjekBphtb->npoptkp = $bphtb->npoptkp;
                            $DatObjekBphtb->npopkp = $bphtb->npopkp;
                            $DatObjekBphtb->luasbangunan = $bphtb->luasbangunan;
                            $DatObjekBphtb->njopbangunanm2 = $bphtb->njopbangunanm2;
                            $DatObjekBphtb->njopbangunan = $bphtb->njopbangunan;
                            $DatObjekBphtb->tgl_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->no_akta = $bphtb->no_akta;
                            // $DatObjekBphtb->id_akta = isset($id_akta->id_param) ? $id_akta->id_param : null;
                            $DatObjekBphtb->id_akta = $bphtb->id_akta;
                            $DatObjekBphtb->tgl_terima_akta = $bphtb->tgl_terima_akta;
                            $DatObjekBphtb->kd_perolehan = $bphtb->kd_perolehan;
                            $DatObjekBphtb->id_nilai_transaksi = $bphtb->id_nilai_transaksi;
                            $DatObjekBphtb->id_status_sspd = $id_status_sspd;
                            $DatObjekBphtb->id_sertipikat = $bphtb->id_sertipikat;
                            $DatObjekBphtb->tgl_sertipikat = $bphtb->tgl_sertipikat;
                            $DatObjekBphtb->no_sertipikat = $bphtb->no_sertipikat;
                            $DatObjekBphtb->id_aphb = $bphtb->id_aphb;
                            $DatObjekBphtb->pembagi_aphb = $bphtb->pembagi_aphb;
                            $DatObjekBphtb->nilai_aphb = $bphtb->nilai_aphb;
                            $DatObjekBphtb->id_transaksi_lelang = $bphtb->id_transaksi_lelang;
                            $DatObjekBphtb->luas_bumi = $bphtb->luas_bumi;
                            $DatObjekBphtb->njopbumim2 = $bphtb->njopbumim2;
                            $DatObjekBphtb->njopbumi = $bphtb->njopbumi;
                            $DatObjekBphtb->luasbumibersama = $bphtb->luasbumibersama;
                            $DatObjekBphtb->njopbumibersamam2 = $bphtb->njopbumibersamam2;
                            $DatObjekBphtb->njopbumibersama = $bphtb->njopbumibersama;
                            $DatObjekBphtb->luasbangunanbersama = $bphtb->luasbangunanbersama;
                            $DatObjekBphtb->njopbangunanbersamam2 = $bphtb->njopbangunanbersamam2;
                            $DatObjekBphtb->njopbangunanbersama = $bphtb->njopbangunanbersama;
                            // $DatObjekBphtb->id_jenis_objek = $bphtb->id_jenis_objek;

                            $DatObjekBphtb->id_jenis_njop = $bphtb->id_jenis_njop;
                            $DatObjekBphtb->no_sk_njop = $bphtb->no_sk_njop;
                            $DatObjekBphtb->tahun_njop = $bphtb->tahun_njop;
                            $DatObjekBphtb->njop_total = $bphtb->njop_total;

                            $DatObjekBphtb->id_jenis_penjual = $bphtb->id_jenis_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nama_penjual = $bphtb->nama_penjual;
                            $DatObjekBphtb->alamat_penjual = $bphtb->alamat_penjual;
                            $DatObjekBphtb->dpp = $bphtb->dpp;
                            $DatObjekBphtb->tarif = $bphtb->tarif;
                            $DatObjekBphtb->bphtb_terutang = $bphtb->bphtb_terutang;
                            $DatObjekBphtb->id_pengenaan_sspd = $bphtb->id_pengenaan_sspd;
                            $DatObjekBphtb->persen_pengenaan_sspd = $bphtb->persen_pengenaan_sspd;
                            $DatObjekBphtb->nilai_pengenaan_sspd = $bphtb->nilai_pengenaan_sspd;
                            $DatObjekBphtb->persen_pengurangan = $bphtb->persen_pengurangan;
                            $DatObjekBphtb->nilai_pengurangan = $bphtb->nilai_pengurangan;

                            $DatObjekBphtb->bphtb_harus_dibayar_sspd = $bphtb->bphtb_harus_dibayar_sspd;
                            $DatObjekBphtb->nik_ppat = $bphtb->nik_ppat;
                            $DatObjekBphtb->nama_ppat = $bphtb->nama_ppat;
                            $DatObjekBphtb->npwp_ppat = $bphtb->npwp_ppat;
                            $DatObjekBphtb->nip_petugas = $bphtb->nip_petugas;
                            $DatObjekBphtb->lat_objek = $bphtb->lat_objek;
                            $DatObjekBphtb->long_objek = $bphtb->long_objek;
                            $DatObjekBphtb->npwp_penjual = $bphtb->npwp_penjual;
                            $DatObjekBphtb->nik_penjual = $bphtb->nik_penjual;
                            $DatObjekBphtb->id_pelayanan = $ID_PEL;
                            $DatObjekBphtb->id_jenis_setoran = $bphtb->id_jenis_setoran;
                            //from DAT_PEMBAYARAN
                            $DatObjekBphtb->ntpd = $banks->kd_pengesahan;
                            $DatObjekBphtb->nilai_total_dibayar = $banks->jml_yg_dibayar;
                            $DatObjekBphtb->nilai_pokok = $banks->jml_pokok;
                            $DatObjekBphtb->nilai_bunga = $banks->jml_sanksi;
                            $DatObjekBphtb->nilai_sanksi = $banks->jml_denda;
                            $DatObjekBphtb->nilai_denda = $banks->jml_bunga;
                            //to this
                            $DatObjekBphtb->bank = $bphtb->bank;
                            $DatObjekBphtb->tgl_bayar = $bphtb->tgl_bayar;

                            $DatObjekBphtb->tgl_register = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_register = $pengurangan->no_pelayanan;
                            $DatObjekBphtb->tgl_sspd = date('Y-m-d H:i;s');
                            $DatObjekBphtb->no_form_sspd = $pengurangan->no_pelayanan;

                            if ($DatObjekBphtb->save()) {
                                if ($status_tmp_reg == 1) {
                                    $tmp_reg_proses = TmpRegProses::where("id_pelayanan", $tmp_reg->id_pelayanan)->get();

                                    foreach ($tmp_reg_proses as $key => $proses) {
                                        $DatPelayananProses = new DatPelayananProses;
                                        $DatPelayananProses->id_pelayanan = $ID_PEL;
                                        $DatPelayananProses->id_jenis_pajak = $ID_JENIS_PAJAK;
                                        $DatPelayananProses->id_jenis_pelayanan = $ID_JENIS_PELAYANAN;
                                        $DatPelayananProses->urutan = $proses->urutan;
                                        $DatPelayananProses->nama_sop = $proses->nama_sop;
                                        $DatPelayananProses->deskripsi_sop = $proses->deskripsi_sop;
                                        $DatPelayananProses->mulai = $proses->mulai;
                                        $DatPelayananProses->selesai = $proses->selesai;
                                        $DatPelayananProses->durasi = $proses->durasi;
                                        $DatPelayananProses->keterangan = $proses->keterangan;
                                        $DatPelayananProses->id_status = $proses->id_status;
                                        $DatPelayananProses->tgl_rekam = $proses->tgl_rekam;
                                        $DatPelayananProses->tgl_upd = $proses->tgl_upd;
                                        $DatPelayananProses->nip_petugas = $proses->nip_petugas;
                                        $DatPelayananProses->status_aktif = $proses->status_aktif;
                                        $DatPelayananProses->id_jenis_pelayanan_det = $ID_JENIS_PELAYANAN_DET;
                                        $DatPelayananProses->tampilkan = 'Y';
                                        $DatPelayananProses->id_role = $proses->id_role;
                                        $DatPelayananProses->nip_ttd = $proses->nip_ttd;
                                        $DatPelayananProses->ket_ttd = $proses->ket_ttd;
                                        $DatPelayananProses->jabatan_ttd = $proses->jabatan_ttd;

                                        if ($DatPelayananProses->save()) {
                                            array_push($pelayanan_proses, $DatPelayananProses);
                                        } else {
                                            DB::rollback();
                                            return redirect("petugas/pelayanan");
                                        }
                                    }
                                }
                            } else {
                                $errs = [];
                                DB::rollback();
                                return $errs;
                            }
                        } else {
                            $errs = [];
                            DB::rollback();
                            return $errs;
                        }
                    }
                    array_push($pelayanan_data, $DatPelayanan);
                } else {
                    $errs = [];
                    DB::rollback();
                    return $errs;
                }
            }

            if (sizeof($pelayanan_data) == 2) {
                $update_status_bphtb = DB::table('REGISTRASI.TMP_DAT_SSPD_BPHTB')->where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                    'id_status_sspd' => 99,
                ]);
                // $update_status_bphtb = BPHTBNEW::where('id_nopd', $data_pengurangan[0]->id_nopd)->update([
                //     'id_status_sspd' => 99,
                // ]);

                // if ($update_status_bphtb == 1) {
                DB::commit();

                return $pelayanan_proses;
                // } else {
                //     $errs = [];
                //     DB::rollback();
                //     return $errs;
                // }
            } else {
                $errs = [];
                DB::rollback();
                return $errs;
            }
        } catch (Throwable $e) {
            $errs = [];
            DB::rollback();
            return $errs;
        }
    }
    public function generate_no_reg_pengurangan($data)
    {
        $generated = "SK/PENG/" . $data["id_pelayanan"] . "/" . date("Y-m-d");
        return $generated;
    }

    private function _getListNamaSubjekBphtb($id_nopd)
    {
        $listSubjekBphtb = DatSubjekBphtb::with(['subjek'])->where('id_nopd', $id_nopd)->orderBy('id_subjek_bphtb')->get();
        if ($listSubjekBphtb->count() > 0) {
            $listSubjek = [
                'listnama' => [],
                'listnpwpd' => [],
            ];
            foreach ($listSubjekBphtb as $subjekBphtb) {
                if ($subjekBphtb->subjek != null && !empty($subjekBphtb->subjek->nama))
                    $listSubjek['listnama'][] = $subjekBphtb->subjek->nama;
                if ($subjekBphtb->subjek != null && !empty($subjekBphtb->subjek->npwpd))
                    $listSubjek['listnpwpd'][] = $subjekBphtb->subjek->npwpd;
            }

            $listSubjek['listnama'] = implode(', ', $listSubjek['listnama']);
            $listSubjek['listnpwpd'] = implode(', ', $listSubjek['listnpwpd']);

            return $listSubjek;
        }

        return false;
    }

    public function previewDokumen_bphtb($filename, $nik_npwp_kehakiman, $id_jenis_pajak)
    {
        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);
        $hcpfile = $hcp->getHCPFileNewPPAT($filename, $nik_npwp_kehakiman, $id_jenis_pajak);
        $URL = url("/Data-Wajib-Pajak" ."/$nik_npwp_kehakiman"."depepe"."/$id_jenis_pajak" ."/$filename");

        $type = $this->getContenType_bphtb($filename);
        header("Content-type: $type");
        if($type == "application/pdf"){
            $file = "data:$type;base64," . base64_encode($hcpfile);
            $showDokumen = '<iframe src="' . $file . '" width="100%" height="100%"></iframe>';
        } else{
            $file = "data:$type;base64," . base64_encode($hcpfile->getContent());
            $showDokumen = '<img src="' . $file . '" width="100%" height="100%"/>';
        }
        return $showDokumen;
    }

    public function getContenType_bphtb($filename) {
        switch($filename) {
            case stripos(strtolower($filename), '.jpg') !== false:
            case stripos(strtolower($filename), '.jpeg') !== false:
                return "image/jpeg";
            case stripos(strtolower($filename), '.png') !== false:
                return "image/png";
            default:
                return "application/pdf";
        }
    }

    public function bphtbPembatalan(Request $request)
    {
        $user = Auth::User();

        // $bphtb = DatObjekBphtb::where('id_nopd_bphtb','2036097')->first();

        return view('petugas.bphtb-pembatalan.index');
    }

    public function getDataBphtbPembatalan(Request $request)
    {
        $columns = array(
            0 => 'id_nopd_bphtb',
            1 => 'nop',
            2 => 'user.nama',
            3 => 'id_nopd',
            4 => 'tgl_rekam',
            5 => 'status',
        );

        // $limit = empty($request->input('length')) ? 10 : $request->input('length');
        // $start = empty($request->input('start')) ? 0 : $request->input('start');
        // $order = empty($request->input('order.0.column')) ? 'tgl_rekam' : $columns[$request->input('order.0.column')];
        // $dir = empty($request->input('order.0.dir')) ? 'asc' : $request->input('order.0.dir');

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        // if ($order == 'no') {
        //     $order = 'tgl_entri';
        //     $dir = 'desc';
        // }


        $user = Auth::User();
        // $get_wil_user = RefWil::where('ID_UNIT', $user->kantorid)->pluck('id_wil');
        $get_kantor = Kantor::where('id', $user->kantorid)->select('KD_DATI2', 'KD_KECAMATAN')->first();

        $ref_unit = '31'.$get_kantor->kd_dati2.$get_kantor->kd_kecamatan;
        // return json_encode($ref_unit);

        // $filtered_wilayah = '('.trim($get_wil_user, '[]').')' ;
        // $filtered_wilayah = explode(',', $filtered_wilayah);
        $data = TmpSspdBphtbBatal::whereRaw('substr(TEMP_DAT_SSPD_BPHTB_BATAL.nop,0,7) = '.$ref_unit)
                ->select('TEMP_DAT_SSPD_BPHTB_BATAL.id_nopd_bphtb', 'TEMP_DAT_SSPD_BPHTB_BATAL.nik_wp', 'TEMP_DAT_SSPD_BPHTB_BATAL.npwp_ppat', 'TEMP_DAT_SSPD_BPHTB_BATAL.id_status_sspd', 'TEMP_DAT_SSPD_BPHTB_BATAL.id_nopd', 'TEMP_DAT_SSPD_BPHTB_BATAL.tgl_rekam', 'TEMP_DAT_SSPD_BPHTB_BATAL.nop', 'TEMP_DAT_SSPD_BPHTB_BATAL.sspd_input', 'TEMP_DAT_SSPD_BPHTB_BATAL.nik_ppat')
                ->with([
                    'user' => function($query) {
                        $query->select('nik_npwp_nokehakiman', 'nama', 'alamatemail');
                    },
                    'ppat' => function($query) {
                        $query->select('nik', 'npwp', 'nama', 'alamatemail');
                    },
                    'statusbphtb' => function($query) {
                        $query->select('id', 'keterangan');
                    },
                    'datObject' => function($query) {
                        $query->select('id_nopd', 'nopd', 'nop_pbb','nopd_new');
                    },
                ])
                ->join('TMP_DAT_SSPD_BPHTB', 'TEMP_DAT_SSPD_BPHTB_BATAL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.ID_NOPD')
                ->where('TEMP_DAT_SSPD_BPHTB_BATAL.ID_STATUS_SSPD', '<=', 5);
                // ->whereRaw('id_nopd_bphtb NOT IN (SELECT id_nopd_bphtb FROM TMP_DAT_SSPD_BPHTB WHERE ID_STATUS_SSPD > 5 AND ID_WIL IN '.$filtered_wilayah.' )');
                // ->whereNotIn('id_nopd_bphtb', function($query){
                //     $query->select('id_nopd_bphtb')->from('TMP_DAT_SSPD_BPHTB')->where('id_status_sspd', '>', 5);
                //  });
                // ->where('id_status_sspd','<', 5);

        if (!empty($request->input('search.value'))) {
            $search = strtolower($request->input('search.value'));
            $data = TmpSspdBphtbBatal::whereRaw('substr(TEMP_DAT_SSPD_BPHTB_BATAL.nop,0,7) = '.$ref_unit)
                ->select('id_nopd_bphtb', 'nik_wp', 'npwp_ppat', 'id_status_sspd', 'id_nopd', 'tgl_rekam', 'nop', 'sspd_input', 'nik_ppat')
                ->with([
                    'user' => function($query) {
                        $query->select('nik_npwp_nokehakiman', 'nama', 'alamatemail');
                    },
                    'ppat' => function($query) {
                        $query->select('nik','npwp', 'nama', 'alamatemail');
                    },
                    'statusbphtb' => function($query) use ($search) {
                        $query->select('id', 'keterangan');
                    },
                    'datObject' => function($query) use ($search) {
                        $query->select('id_nopd', 'nopd', 'nop_pbb','nopd_new')->whereRaw('lower(nopd) LIKE (?)', "%{$search}%");
                    },
                ])
                ->join('TMP_DAT_SSPD_BPHTB', 'TEMP_DAT_SSPD_BPHTB_BATAL.id_nopd', '=', 'TMP_DAT_SSPD_BPHTB.ID_NOPD')
                ->where('TEMP_DAT_SSPD_BPHTB_BATAL.ID_STATUS_SSPD', '<=', 5)
                // ->where(function ($query) use ($search) {
                //     $query->whereRaw('lower(nop) LIKE (?)', "%{$search}%")
                //     ->orWhereHas('datObject', function ($q) use ($search) {
                //         $q->connection('coretax')->from('dat_objek')->whereRaw('lower(nopd) LIKE (?)', "%{$search}%");
                //     });
                // })
                ->distinct();
        }
        $total_data = $data->count();

        $data = $data
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

        // if (!empty($data)) {
        //     foreach ($data as $item) {
        //         $item->object = $item->id_nopd_bphtb;
        //     }
        // }

        $totalFiltered = $data->count();

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalFiltered),
            "recordsFiltered" => intval($total_data),
            "data" => $data,
        );

        return response()->json($json_data);
    }

    public function bphtbPembatalanSubmit(Request $request)
    {
        $user = Auth::User();
        $id_gagal = [];
        $error = [];

        $response = [];
        $data_need_to_process = 1;
        if (is_array($request->id_nopd_bphtb)) {
            $data_need_to_process = sizeof($request->id_nopd_bphtb);
            foreach ($request->id_nopd_bphtb as $item) {
               $resp =  $this->executeBphtbPembatalan($item, $request);
               if (!$resp['status']) {
                    $error[] = 'ID '.$item.' - '.$resp['message'];
               }
            }
        }else {
            $resp = $this->executeBphtbPembatalan($request->id_nopd_bphtb, $request);
            if (!$resp['status']) {
                $error[] = 'ID '.$request->id_nopd_bphtb.' - '.$resp['message'];
           }
        }

        return response()->json(array(
            'status' => sizeof($error) >= $data_need_to_process ? false : true,
            'valid' => sizeof($error) > 0 ? false : true,
            'message' => sizeof($error) > 0 ? 'Terdapat data gagal di proses ['.implode(',', $error).']' : 'Data berhasil di proses'
        ));
    }

    public function executeBphtbPembatalan($id_nopd_bphtb, $request)
    {
        $user = Auth::User();
        DB::beginTransaction();
        try {
            $success = true;
            $cekBphtbExist = BPHTBNEW::where('ID_NOPD_BPHTB', $id_nopd_bphtb)->first();
            $msg = 'Data sukses di proses';
            if (empty($cekBphtbExist)) {

                $msg = 'Permohonan tidak ditemukan';
                $success = false;
            }else{
                if ($cekBphtbExist->id_status_sspd > 5) {
                    $msg = 'Permohonan sudah tidak masuk kelompok 3';
                    $success = false;
                }else{
                    // TmpSspdBphtbBatal::where('id_nopd_bphtb', $id_nopd_bphtb)
                    //                     ->delete();
                    BPHTBNEW::where('id_nopd_bphtb', $id_nopd_bphtb)
                                        ->update(array('id_status_sspd' => 88));
                    BPHTBKeteranganBatal::insert(array(
                        'id' => rand(),
                        'nip_pembatalan' => $user->nik,
                        'tgl_batal' => Carbon::now(),
                        'alasan_pembatalan' => $request->keterangan,
                        'tgl_sk' => Carbon::parse($request->tanggal_sk),
                        'nomor_sk' => $request->nomor_sk,
                        'id_nopd' => $cekBphtbExist->id_nopd
                    ));
                    $success = true;
                }
            }
            DB::commit();
            return array(
                'status' => $success,
                'message' => $msg
            );
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            Log::error($e);
            DB::rollBack();
            return array(
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage()
            );
        }
    }
}
