<?php

namespace App\Http\Controllers\Petugas;

use App\Events\SendWPChat;
use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BPHTB;
use App\Model\MasterPelayanan;
use App\Model\Message;
use App\Model\MPermohonanPelayanan;
use App\Model\MSPTPDSP2D;
use App\Model\Thread;
use App\Model\Petugas;
use App\Model\User;
use App\Model\VPermohonanPelayanan;
use Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MessagingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index()
    {
        $threads = Thread::with(['messages' => function($q) {
                $q->where('seen', 0)->orWhereNull('seen');
            }, "user"])
            ->where('kantor_id', auth()->user()->kantorid)
            ->get()
            ->sortByDesc('messages');

        return view('petugas.messaging.index', compact('threads'));
    }

    public function get_thread_datatables(Request $request)
    {
        $columns = array(
            'no',
            'jenis_thread_id',
            'subject',
            'user.nama',
            'user_type',
            'status',
            'keterangan'
        );

        $model = new Thread;
        $totalPelayanan = $model
            ->where('kantor_id', auth()->user()->kantorid)
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        // if ($order == 'no') {
        //     $order = 'tanggal_rekam';
        //     $dir = 'desc';
        // }

        $query = $model
            ->with(['messages' => function($q) {
                $q->where('seen', 0)
                    ->whereRaw("(message.SENDER_TYPE!='PETUGAS')");
            }, "user", 'jenis_thread'])
            ->where('kantor_id', auth()->user()->kantorid)
            ->offset($start)
            ->limit($limit);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->with(['messages' => function($q) {
                    $q->where('seen', 0)
                        ->whereRaw("(message.SENDER_TYPE!='PETUGAS')");
                }, 'jenis_thread', "user"])
                ->where('kantor_id', auth()->user()->kantorid)
                ->where(function($query) use ($search) {
                    $query->whereRaw('lower(subject) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit);

            $totalFiltered = $querySearch->count();
        }

        //RestuAdtya added on 16-08-2021, Issue : sorting last message di atas
        $query = $query->leftJoin(DB::RAW("(SELECT THREAD_ID, ROW_NUMBER() OVER (PARTITION BY THREAD_ID ORDER BY SEEN ASC, CREATED_AT DESC) AS ACTIVITY_RN, CREATED_AT, SEEN FROM MESSAGE WHERE  SENDER_TYPE!='PETUGAS' ) LAST_ACTIVITY"), 'thread.id', '=', 'last_activity.thread_id')
                ->where('last_activity.activity_rn', 1)
                ->orderBy('last_activity.seen', 'ASC')
                ->orderBy('last_activity.created_at', 'desc');


        $data = $query->get();
        if (!empty($data)) {
            foreach($data as $object){
                $totalUnread = count($object->messages);

                $user = $object->user_type == "PPAT" ? $object->ppat : $object->user;
                $object->status = "$totalUnread Unread";
                $object->nama_jenis = $object->jenis_thread ? $object->jenis_thread->nama_jenis : "";
                $object->nama = $user ? $user->nama : "";
                if($totalUnread > 0) { //bold casting
                    $object->status = "<b>$object->status</b>";
                    $object->unitkerja = "<b>$object->unitkerja<b>";
                    $object->subject = "<b>$object->subject<b>";
                    $object->nama_jenis = "<b>$object->nama_jenis<b>";
                    $object->nama = "<b>$object->nama<b>";
                }
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="'.url('petugas/messaging/'. $object->id).'"  title="Edit"><i class="fas fa-envelope-open" title="Baca Pesan"></i></a>';
                $object->action .= "<img src='".asset('images/loads.gif')."' alt='Loading' style='display:none;' id='loadingState-$user->userid'>";
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detailUser('.$user->userid.');" title="Detail WP"><i class="fas fa-info-circle" id="waitingState-'.$user->userid.'" title="Detail User"></i></a>';
                if($object->master_id) {
                    $object->action .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detailPelayanan('.$object->id.');" title="Detail Pelayanan"><i class="fas fa-info-circle" title="Detail Pelayanan"></i></a>';
                }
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

    public function get_detail_user(Request $request)
    {
        // dd($request->all());
        // $user =
        return User::findOrFail($request->userid);
    }

    public function create()
    {
        $thread = Thread::firstOrCreate([
            'user_id' => auth()->user()->userid,
            'subject' => "Kode OTP"
        ]);
        $message = new Message;
        $message->thread_id = $thread->id;
        $message->message = "Kode Verifikasi untuk Permohonan Pelayanan dengan Nomor Pelayanan 123123123 adalah <br><br><strong>12345</strong><br><br>Silahkan input kode ini di menu pelayanan.<br>
        Kode ini berlaku selama 5 menit setelah ". date("d-m-Y H:i") ."
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        $message->save();

        dd($thread, $message);
    }

    public function storeThread(Request $request)
    {
        $data = $this->findMasterData($request->jenis, $request->master_id);
        $thread = Thread::firstOrCreate([
            "user_id" => $data->user_id,
            "kantor_id" => auth()->user()->kantorid,
            "subject" => $data->subject,
            "jenis_thread_id" => $data->jenis_thread_id,
            "master_id" => $request->master_id
        ]);

        if(!$thread->wasRecentlyCreated) { // if existing
            return response()->json([
                "success" => false,
                "message" => "Pesan layanan ini sudah ada!",
                "link" => url("petugas/messaging/$thread->id")
            ]);
        }

        $message = new Message;
        $message->message = $request->pesanTextarea;
        $message->thread_id = $thread->id;
        $message->sender_id = auth()->id();
        $message->sender_type = "PETUGAS";
        $message->sender_name = auth()->user()->nama;
        $message->nip_petugas = auth()->user()->nik;
        $message->jabatan_petugas = auth()->user()->petugas_role ? auth()->user()->petugas_role->keterangan : "Petugas" ;

        if($message->save()) {
            return response()->json([
                "success" => true,
                "message" => "Pesan berhasil dibuat!",
                "link" => url("petugas/messaging/$thread->id"),
                'mesage' => $message
            ]);
        }
    }

    public function findMasterData($jenis, $master_id)
    {
        $result = new \stdClass;
        switch ($jenis) {
            case 'umum':
            case 1:
                $data = MPermohonanPelayanan::with(['jenis_pajak', 'jenis_pelayanan.jenis_pelayanan_detail', 'status_pelayanan'])->where('m_permohonan_id', $master_id)->firstOrFail();

                $result->user_id = $data->m_user_id;
                $result->data = $data;
                $result->jenis_thread_id = 1;
                $result->subject = "Pelayanan Umum Nomor: $data->no_pelayanan";
            break;

            case 'pelaporan sptpd':
            case 2:
                $data = MSPTPDSP2D::with(['refSP2D.user', 'refSP2D.kodejenis'])->findOrFail($master_id);

                $result->data = $data;
                $result->user_id = $data->refSP2D->user->userid;
                $result->jenis_thread_id = 2;
                $result->subject = "Pelaporan SPTPD NOPD: $data->nopd Tahun: $data->tahunpajak Masa Pajak: ".bulan($data->masapajak);
            break;

            case 'reklame':
            case 3:
                $data = MasterPelayanan::with(['pemohonWP', 'pelayananreklame'])->findOrFail($master_id);

                $result->data = $data;
                $result->user_id = $data->pemohonWP->userid;
                $result->jenis_thread_id = 3;
                $result->subject = "Perpanjangan Reklame Nomor: $data->no_ketetapan_lama";
            break;

            case 'laporjual':
            case 4:
                $data = MasterPelayanan::with(['pemohonWP', 'pelayananlaporjual'])->findOrFail($master_id);
                $dataLaporJual = $data->pelayananlaporjual;

                $result->data = $data;
                $result->user_id = $data->pemohonWP->userid;
                $result->jenis_thread_id = 4;
                $result->subject = "Lapor Jual NOPOL: $dataLaporJual->nopol atas nama $dataLaporJual->nama_pelapor";
            break;

            case 'bphtb':
            case 5:
                $data = BPHTB::with(['statusBPHTB'])->findOrFail($master_id);

                $result->data = $data;
                $result->user_id = $data->userid;
                $result->jenis_thread_id = 5;
                $result->subject = "BPHTB kode daftar : $data->kodedaftar";
            break;

            case 'pbb':
                $data = MPermohonanPelayanan::with(['jenis_pajak', 'jenis_pelayanan.jenis_pelayanan_detail', 'status_pelayanan'])->where('m_permohonan_id', $master_id)->firstOrFail();

                $result->user_id = $data->m_user_id;
                $result->data = $data;
                $result->jenis_thread_id = 6;
                $result->subject = "Pelayanan Khusus PBB Nomor: $data->no_pelayanan";
            break;

            default:
                # code...
                break;
        }

        return $result;
    }

    public function store(Request $request)
    {
        Log::info('upload message attachment HCP');
        try {
            $message = new Message;
            $message->message = $request->message;
            $message->thread_id = $request->thread_id;
            $message->sender_id = auth()->id();
            $message->sender_type = "PETUGAS";
            $message->sender_name = auth()->user()->nama;
            $message->nip_petugas = auth()->user()->nik;
            $message->jabatan_petugas = auth()->user()->petugas_role ? auth()->user()->petugas_role->keterangan : "" ;
            Log::info($message);

            if ($request->hasFile('attachment_path')) {
                // return response()->json(["data" => 'isset file']);
                Log::info('Isset Attachment');
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);

                $attachment = $request->file('attachment_path');

                $filename = 'pesan_attachment_'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
                $upl = $hcp->uploadFileNew($attachment, "/Pesan-Layanan/$request->thread_id", $filename);

                // Log::info('upload message attachment HCP');
                Log::info($filename);
                Log::info($upl);

                $filename = "Pesan-Layanan/$request->thread_id/$filename";
                $message->attachment_path = $filename;
            }

            // if($request->attachment_path) {
            //     $hcp = new HCPHelper([
            //         'base_url' => config('bprd.hcp.pajakonline.api_url'),
            //         'username' => config('bprd.hcp.pajakonline.api_username'),
            //         'password' => config('bprd.hcp.pajakonline.api_password'),
            //         'path' => config('bprd.hcp.pajakonline.api_path')
            //     ]);

            //     $attachment = $request->attachment_path;

            //     $filename = 'pesan_attachment_'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            //     // dd($filename);
            //     $upl = $hcp->uploadFile($attachment, "/Pesan-Layanan/$request->thread_id", $filename);
            //     Log::info('upload message attachment HCP');
            //     Log::info($request->thread_id);
            //     Log::info($upl);

            //     $filename = "Pesan-Layanan/$request->thread_id/$filename";

            //     $message->attachment_path = $filename;
            // }

            if($message->save()) {
                $message->created = $message->created_at->format('d-m-Y H:i');
                event(new SendWPChat($message->toArray()));

                return response()->json(["data" => $message]);
            }
        } catch (\Exception $e) {
            //throw $th;

            return response()->json(["message" => $e->getMessage(), 'status'=> 500]);
        }

    }

    public function show($id)
    {
        $thread = Thread::with(['messages' => function ($q) {
            $q
            ->with(['petugas.petugas_role', 'user'])
            // ->offset(2)
            // ->limit(1)
            ->orderBy('created_at', 'asc');
        }])->where('id', $id)->firstOrFail();
        $kantor_id = auth()->user()->kantorid;
        if($thread->kantor_id != $kantor_id) return abort(403);
        $thread->readMessages(["WP", "PPAT"]);

        return view('petugas.messaging.messages', compact('thread', 'kantor_id'));
    }

    public function closeThread(Request $request)
    {
        $thread = Thread::findOrFail($request->thread_id);
        $isClosed = $thread->closed;
        $thread->closed = $isClosed ? 0 : 1;
        $thread->tanggal_closed = $isClosed ? "" : date("Y-m-d");
        $thread->save();

        return response()->json(["success" => true]);
    }

    public function detail_pelayanan(Request $request)
    {
        $thread = Thread::findOrFail($request->threadId);
        $masterData = $this->findMasterData($thread->jenis_thread_id, $thread->master_id);

        return $this->buildRowTable($masterData);
        return response()->json(["data" => $this->buildRowTable($masterData)]);
    }

    private function buildRowTable($masterData)
    {
        $tableRow = [];
        $tableRow['User detail'] = '<a href="javascript:void(0)" onclick="return detailUser('.$masterData->user_id.');" title="Detail WP"><i class="fas fa-info-circle" id="waitingState-'.$masterData->user_id.'" title="Detail User"></i></a>';
        $tableRow['Subject'] = $masterData->subject;
        $data = $masterData->data;
        switch ($masterData->jenis_thread_id) {
            case 1:
                $tableRow['Status Pelayanan'] = optional($data->status_pelayanan)->keterangan_id;
                $tableRow['Jenis Pajak'] = optional($data->jenis_pajak)->nama_pajak;
                $tableRow['Jenis Pelayanan'] = optional($data->jenis_pelayanan)->nama;
                $jenisSubPelayanan = optional($data->jenis_pelayanan)->jenis_pelayanan_detail;
                foreach($jenisSubPelayanan as $sub){
                    if($sub->urut_detail_pelayanan == $data->urut_sub_detail) {
                        $tableRow['Jenis Sub Pelayanan'] = $sub->nm_pelayanan_detail;
                    }
                }
                $tableRow['Tanggal Permohonan'] = date('d-m-Y H:i', strtotime($data->tgl_rekam));
                $tableRow['Tanggal Approve'] = date('d-m-Y H:i', strtotime($data->tgl_approve));
                break;

            case 2;
                $tableRow['Tanggal Permohonan'] = date('d-m-Y H:i', strtotime($data->tgl_entri));
                $tableRow['Jenis Pajak'] = optional($data->refSP2D)->jenis_pajak;
                $tableRow['Jenis Pajak Detail'] = optional(optional($data->refSP2D)->kodejenis)->nm_jns_pajak;
                $tableRow['NOPD'] = $data->nopd;
                $tableRow['NOPD'] = $data->nopd;
                $tableRow['Masa Pajak'] = $data->masapajak;
                $tableRow['Tahun Pajak'] = $data->tahunpajak;
                $tableRow['Detail Permohonan'] = '<a href="' . url('petugas/pelayanan/reklame/detail/' . $data->no_ketetapan_lama . '/' . $data->id) . '" title="Detail" target="_blank"><i class="fas fa-info-circle"></i></a>';
                break;

            case 3;
                $tableRow['Tanggal Permohonan'] = date('d-m-Y H:i', strtotime($data->tgl_entri));
                $tableRow['Jenis Permohonan'] = $data->jenispermohonan;
                $tableRow['Jenis WP'] = optional($data->pelayananreklame)->jeniswp;
                $tableRow['Jenis Kuasa'] = optional($data->pelayananreklame)->jeniskuasa;
                $tableRow['Teks Reklame'] = optional($data->pelayananreklame)->teksreklame;
                $tableRow['Tempat Pasang'] = optional($data->pelayananreklame)->tempatpasang;
                $tableRow['Alamat Pasang'] = optional($data->pelayananreklame)->alamatpasang;
                $tableRow['Detail Permohonan'] = '<a href="' . url('petugas/pelayanan/reklame/detail/' . $data->no_ketetapan_lama . '/' . $data->id) . '" title="Detail" target="_blank"><i class="fas fa-info-circle"></i></a>';
                break;

            case 4;
                $tableRow['Tanggal Permohonan'] = date('d-m-Y H:i', strtotime($data->tgl_entri));
                $tableRow['Jenis Permohonan'] = $data->jenispermohonan;
                $tableRow['NOPOL'] = $data->nop;
                $tableRow['Merk'] = optional($data->pelayananlaporjual)->merekkbm;
                $tableRow['Tipe'] = optional($data->pelayananlaporjual)->typekbm;
                break;

            case 5;
                $tableRow['Status Permohonan'] = optional($data->kodedaftar)->keterangan;
                $tableRow['Kode Daftar'] = $data->kodedaftar;
                $tableRow['Tanggal Permohonan'] = date('d-m-Y H:i', strtotime($data->tgl_rekam));
                $tableRow['Tanggal Verifikasi'] = date('d-m-Y H:i', strtotime($data->tgl_verifikasi));
                $tableRow['Nama PPAT'] = $data->nm_ppat;
                // $tableRow['Detail Permohonan'] = '<a href="' . url('petugas/pelayanan/' . $data->sspdbphtbid . '/bphtb') . '" title="Detail" target="_blank"><i class="fas fa-info-circle"></i></a>';
                break;

            default:

                # code...
                break;
        }
        // dd($masterData, $tableRow);

        return $tableRow;
    }

    public function get_list_messaging(Request $request)
    {
        try {
            $data = Thread::leftJoin(DB::RAW("(SELECT THREAD_ID, ROW_NUMBER() OVER (PARTITION BY THREAD_ID ORDER BY SEEN ASC, CREATED_AT DESC) AS ACTIVITY_RN, CREATED_AT AS LAST_ACTIVITY_DATE, SEEN, TBL_M_USER.NAMA FROM MESSAGE LEFT JOIN TBL_M_USER ON MESSAGE.SENDER_ID = TBL_M_USER.USERID WHERE SENDER_TYPE != 'PETUGAS' ) LAST_ACTIVITY"), 'thread.id', '=', 'last_activity.thread_id')
            ->with(['jenis_thread'])
            ->where([
                ['last_activity.activity_rn', '=', 1],
                ['thread.kantor_id', '=', auth()->user()->kantorid],
                ['last_activity.seen', '=', 0]
            ])
            ->orderBy('last_activity.seen', 'ASC')
            ->orderBy('last_activity.last_activity_date', 'desc')->get();

            $response = array(
                'message' => 'Berhasil mengambil data',
                'status' => true,
                'code' => 200,
                'data' => $data
            );
        }catch (\Exception $e) {
            $response = array(
                'message' => "Terjadi kesalahan saat mengambil data",
                'status' => true,
                'code' => 500,
                'data' => null
            );
        }

        return response()->json($response, $response['code']);
    }

    public function get_notification(Request $request) {
        $user = Auth::User();
        $count_petugas = VPermohonanPelayanan::select('id as notif_id', 'nop as notif_identity', 'type as notif_type')->where('UNIT', $user->kantorid)->count();
        $permohonan_list = DB::select("SELECT ID as notif_id, NOP as notif_identity, TYPE as notif_type, TGL_REKAM as notif_at FROM V_PERMOHONAN_PELAYANAN where UNIT = ? FETCH FIRST 10 ROWS ONLY", [$user->kantorid]);

        $query1 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT WHERE NIP_PEMBUAT_SURAT = ? AND STATUS_SURAT_ID IN (2,4)';
        $query2 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT A, K_SURAT_PEMARAF B WHERE B.M_SURAT_ID = A.M_SURAT_ID AND STATUS_SURAT_ID = 1 AND STATUS_PARAF IS NULL AND NIP_PEMARAF = ? ';
        $query3 = 'SELECT COUNT(*) jml FROM K_M_DATA_SURAT A WHERE (A.TGL_APPROVE IS NULL OR A.TGL_REJECT IS NULL) AND NIP_TTDE = ? AND STATUS_SURAT_ID = 3';

        $surat_buat     = DB::selectOne($query1, [$user->nik])->jml;
        $surat_paraf    = DB::selectOne($query2, [$user->nik])->jml;
        $surat_tte      = DB::selectOne($query3, [$user->nik])->jml;

        $count_surat = $surat_buat + $surat_paraf + $surat_tte;

        $query1 = "SELECT M_SURAT_ID as notif_id, NOMOR_SURAT as notif_identity, 'SURAT' as notif_type, tgl_rekam as notif_at FROM K_M_DATA_SURAT WHERE NIP_PEMBUAT_SURAT = ? AND STATUS_SURAT_ID IN (2,4)";
        $query2 = "SELECT A.M_SURAT_ID as notif_id, A.NOMOR_SURAT as notif_identity, 'SURAT' as notif_type, tgl_rekam as notif_at FROM K_M_DATA_SURAT A, K_SURAT_PEMARAF B WHERE B.M_SURAT_ID = A.M_SURAT_ID AND STATUS_SURAT_ID = 1 AND STATUS_PARAF IS NULL AND NIP_PEMARAF = ? ";
        $query3 = "SELECT A.M_SURAT_ID as notif_id, A.NOMOR_SURAT as notif_identity, 'SURAT' as notif_type, tgl_rekam as notif_at FROM K_M_DATA_SURAT A WHERE (A.TGL_APPROVE IS NULL OR A.TGL_REJECT IS NULL) AND NIP_TTDE = ? AND STATUS_SURAT_ID = 3";

        $surat_buat     = DB::select($query1, [$user->nik]);
        $surat_paraf    = DB::select($query2, [$user->nik]);
        $surat_tte      = DB::select($query3, [$user->nik]);

        $surat_list = array_merge($permohonan_list, $surat_paraf, $surat_tte, $surat_tte);
        $surat_list = array_unique($surat_list, SORT_REGULAR);

        usort($surat_list, function($a, $b) {
            return $b->notif_at <=> $a->notif_at;
        });

        $count = $count_petugas + $count_surat;
        if ($count > 0) {
            $tag_notif = '';
            foreach ($surat_list as $value) {
                $tag_notif .= '<li>
                                <a href="'.url('petugas/'.( $value->notif_type == 'SURAT' ? 'ttdsk?id='  : ($value->notif_type == 'PELAPORAN' ? 'pelaporan/' : ($value->notif_type ==  "PERMOHONAN" ? 'umum/' : 'pelayanan/' ))).$value->notif_id).'">
                                    <div class="menu-info">
                                        <h4>'.( $value->notif_type == 'SURAT' ? 'Permintaan TTE '  : ($value->notif_type == 'PELAPORAN' ? 'Pelaporan Pajak ' : ($value->notif_type ==  "PERMOHONAN" ? 'Pelayanan Umum ' : 'Pelayanan Khusus ' ))).$value->notif_identity.' </h4>
                                    </div>
                                </a>
                            </li>';
            }
        }
        return json_encode(array(
            'count' => $count_petugas + $count_surat,
            'list' => $tag_notif
        ));
    }

    public function get_notif_datatables(Request $request) {
        $columns = array(
            'no',
            'jenis_thread_id',
            'subject',
            'keterangan'
        );

        $model = new Thread;
        $totalPelayanan = $model
            ->where('kantor_id', auth()->user()->kantorid)
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        // if ($order == 'no') {
        //     $order = 'tanggal_rekam';
        //     $dir = 'desc';
        // }

        $query = $model
            ->with(['messages' => function($q) {
                $q->where('seen', 0)
                    ->whereRaw("(message.SENDER_TYPE!='PETUGAS')");
            }, "user", 'jenis_thread'])
            ->where('kantor_id', auth()->user()->kantorid)
            ->offset($start)
            ->limit($limit);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->with(['messages' => function($q) {
                    $q->where('seen', 0)
                        ->whereRaw("(message.SENDER_TYPE!='PETUGAS')");
                }, 'jenis_thread', "user"])
                ->where('kantor_id', auth()->user()->kantorid)
                ->where(function($query) use ($search) {
                    $query->whereRaw('lower(subject) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit);

            $totalFiltered = $querySearch->count();
        }
    }
}
