<?php

namespace App\Http\Controllers\PPAT;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BPHTB;
use App\Model\MasterPelayanan;
use App\Model\Message;
use App\Model\MPermohonanPelayanan;
use App\Model\MSPTPDSP2D;
use App\Model\Thread;
use Illuminate\Support\Facades\DB;

class MessagingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web_ppat');
    }

    public function index()
    {
        return view('ppat.messaging.index');
    }

    public function get_thread_datatables(Request $request)
    {
        $columns = array(
            'no',
            'subject',
            'user.nama',
            'status',
            'keterangan'
        );
        
        $model = new Thread;
        $totalPelayanan = $model
            ->with(['messages', "user"])
            ->where('user_id', auth()->id())
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'msg_count';
            $dir = 'desc';
        }
        DB::enableQueryLog();
        $query = $model
            ->with(['messages' => function($q) {
                $q->where('seen', 0)
                    ->whereRaw("(message.sender_name = 'SYSTEM' OR message.SENDER_TYPE='PETUGAS')");
            }, "kantor"])
            ->withCount([
                'messages', 
                'messages as msg_count' => function ($query) {
                    $query->where('message.seen', 0);
            }])
            ->where('user_type', "PPAT")
            ->where('user_id', auth()->id())
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->with(['messages' => function($q) {
                    $q->where('seen', 0)
                        ->whereRaw("(message.sender_name = 'SYSTEM' OR message.SENDER_TYPE='PETUGAS')");
                }, 'kantor', "user"])
                ->withCount([
                    'messages', 
                    'messages as msg_count' => function ($query) {
                        $query->where('message.seen', 0);
                }])
                ->where('user_id', auth()->id())
                ->orWhere(function($query) use ($search) {
                    $query->whereRaw('lower(subject) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();   
        }
        $data = $query->get();
        // dd($data,DB::getQueryLog());

        if (!empty($data)) {
            foreach($data as $object){
                $countUnread = count($object->messages);

                $object->status = "$countUnread Unread";
                $object->unitkerja = $object->kantor ? $object->kantor->unitkerja : "SYSTEM";
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="'.url('ppat/messaging/'. $object->id).'"  title="Edit"><i class="fas fa-envelope-open" title="Baca Pesan"></i></a>';

                if($countUnread > 0) { //bold casting
                    $object->status = "<b>$object->status</b>";
                    $object->unitkerja = "<b>$object->unitkerja<b>";
                    $object->subject = "<b>$object->subject<b>";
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

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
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

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $message = new Message;
        $message->message = $request->message;
        $message->thread_id = $request->thread_id;
        $message->sender_id = auth()->id();
        $message->sender_name = auth()->user()->nama;
        $message->sender_type = "PPAT";
        
        if($message->save()) {
            return back();
        }
    }

    public function storeThread(Request $request)
    {
        $masterdata = $this->findMasterData($request->jenis, $request->master_id);
        // dd($masterdata);
        $thread = Thread::firstOrCreate([   
            "user_id" => $masterdata->user_id,
            "user_type" => "PPAT",
            "kantor_id" => $masterdata->kantor_id,
            "subject" => $masterdata->subject,
            "jenis_thread_id" => $masterdata->jenis_thread_id,
            "master_id" => $request->master_id
        ]);

        if(!$thread->wasRecentlyCreated) { // if existing
            return response()->json([
                "success" => false,
                "message" => "Pesan layanan ini sudah ada!",
                "link" => url("ppat/messaging/$thread->id")
            ]);
        }

        $message = new Message;
        $message->message = $request->pesanTextarea;
        $message->thread_id = $thread->id;
        $message->sender_id = auth()->id();
        $message->sender_type = "PPAT";
        $message->sender_name = auth()->user()->nama;
        
        if($message->save()) {
            return response()->json([
                "success" => true,
                "message" => "Pesan berhasil dibuat!",
                "link" => url("ppat/messaging/$thread->id"),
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
                $data = MPermohonanPelayanan::with(['jenis_pajak', 'jenis_pelayanan'])->where('m_permohonan_id', $master_id)->firstOrFail();
                
                $result->user_id = auth()->id();
                $result->data = $data;
                $result->jenis_thread_id = 1;
                $result->kantor_id = $data->unit_kewenangan;
                $result->subject = "Pelayanan Umum Nomor: $data->no_pelayanan";
            break;
            
            case 'pelaporan sptpd':
            case 2:
                $data = MSPTPDSP2D::with('refSP2D.kantor')->findOrFail($master_id);

                $result->data = $data;
                $result->user_id = auth()->id();
                $result->jenis_thread_id = 2;
                $result->kantor_id = $data->refSP2D->kantor->id;
                $result->subject = "Pelaporan SPTPD NOPD: $data->nopd Tahun: $data->tahunpajak Masa Pajak: ".bulan($data->masapajak);
            break;
            
            case 'reklame':
            case 3:
                $data = MasterPelayanan::with('pemohonWP')->findOrFail($master_id);
                
                $result->data = $data;
                $result->user_id = auth()->id();
                $result->jenis_thread_id = 3;
                $result->kantor_id = $data->unit_kewenangan;
                $result->subject = "Perpanjangan Reklame Nomor: $data->no_ketetapan_lama";
            break;

            case 'laporjual':
            case 4:
                $data = MasterPelayanan::with(['pemohonWP', 'pelayananlaporjual'])->findOrFail($master_id);
                $dataLaporJual = $data->pelayananlaporjual;

                $result->data = $data;
                $result->user_id = auth()->id();
                $result->jenis_thread_id = 4;
                $result->kantor_id = $data->unit_kewenangan;
                $result->subject = "Lapor Jual NOPOL: $dataLaporJual->nopol atas nama $dataLaporJual->nama_pelapor";
            break;

            case 'bphtb':
            case 5:
                $data = BPHTB::findOrFail($master_id);

                $result->data = $data;
                $result->user_id = auth()->id();
                $result->jenis_thread_id = 5;
                $result->kantor_id = $data->kantorid;
                $result->subject = "BPHTB kode daftar : $data->kodedaftar";
            break;


            default:
                # code...
                break;
        }

        return $result;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $thread = Thread::with(['messages' => function ($q) {
            $q
            ->with(['petugas.petugas_role', 'user'])
            // ->offset(2)
            // ->limit(1)
            ->orderBy('created_at', 'asc');
        }, 'kantor'])->where('id', $id)->firstOrFail();

        $user_id = auth()->id();
        if($thread->user_id != $user_id) return abort(403);
        $thread->readMessages(["PETUGAS"]);

        return view('ppat.messaging.messages', compact('thread', 'user_id'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
