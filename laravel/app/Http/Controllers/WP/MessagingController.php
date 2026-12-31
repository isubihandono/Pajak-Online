<?php

namespace App\Http\Controllers\WP;

use App\Events\MessageSent;
use App\Events\SendChatToKantor;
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
use Illuminate\Support\Facades\DB;

class MessagingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('wp.messaging.index');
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

            // ->withCount([
            //     'messages',
            //     'messages as msg_count' => function ($query) {
            //         $query->where('message.seen', 0);
            // }])
            ->where('user_id', auth()->id())
            ->offset($start)
            ->limit($limit);

        $search = strtolower($request->input('search.value'));
        if (!empty($search)) {
            $querySearch = $model
                ->with(['messages' => function($q) {
                    $q->where('seen', 0)
                        ->whereRaw("(message.sender_name = 'SYSTEM' OR message.SENDER_TYPE='PETUGAS')");
                }, 'kantor', "user"])
                // ->withCount([
                //     'messages',
                //     'messages as msg_count' => function ($query) {
                //         $query->where('message.seen', 0);
                // }])
                ->where('user_id', auth()->id())
                ->whereRaw("lower(subject) LIKE '%".$search."%'");
                // ->Where(function($query) use ($search) {
                //     $query->whereRaw('lower(subject) LIKE (?)', "%{$search}%");
                // });

            $query = $querySearch->offset($start)
                ->limit($limit);

            $totalFiltered = $querySearch->count();
        }

        $query = $query->leftJoin(DB::RAW("(SELECT THREAD_ID, ROW_NUMBER() OVER (PARTITION BY THREAD_ID ORDER BY SEEN ASC, CREATED_AT DESC) AS LAST_ACT_RN, CREATED_AT AS LAST_ACTIVITY_DATE, SEEN FROM MESSAGE WHERE sender_name = 'SYSTEM' OR message.SENDER_TYPE='PETUGAS' ) LAST_ACTIVITY"), 'thread.id', '=', 'last_activity.thread_id')
        // ->select('thread.*', DB::RAW('NVL(LAST_ACTIVITY.LAST_ACT_RN, 1) as message_number'))
            ->where('last_activity.LAST_ACT_RN', 1)
            ->orderBy('last_activity.seen', 'ASC')
            ->orderBy('last_activity.last_activity_date', 'desc');

        $data = $query->get();

        // dd($data,DB::getQueryLog());

        if (!empty($data)) {
            foreach($data as $object){
                $countUnread = count($object->messages);

                $object->status = "$countUnread Unread";
                $object->unitkerja = $object->kantor ? $object->kantor->unitkerja : "SYSTEM";
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="'.url('wp/messaging/'. $object->id).'"  title="Edit"><i class="fas fa-envelope-open" title="Baca Pesan"></i></a>';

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
        // $message = new Message;
        // $message->message = "TEst";
        // $message->thread_id = 14;
        // $message->sender_id = 77466;
        // $message->sender_name = "MAS BAYU ASMORO";
        // $message->sender_type = "WP";
        // $message->created_at = "2021-08-04 10:59:10";
        // dd(event(new SendChatToKantor($message->toArray()))); // to kantor

        // $message = new Message;
        // $message->message = "TEst";
        // $message->thread_id = 14;
        // $message->sender_id = 1443;
        // $message->sender_name = "Bayu Asmoro, S.Kom";
        // $message->sender_type = "PETUGAS";
        // $message->jabatan_petugas = "TESTING DOANG";
        // $message->created_at = "2021-08-04 10:59:10";
        // $message->created_at = date('d-m-Y H:i', strtotime($message->created_at));
        // dd(event(new SendWPChat($message->toArray())));

        $message = [
            "message" => "wtest",
            "thread_id" => "14",
            "sender_id" => 1443,
            "sender_type" => "PETUGAS",
            "sender_name" => "Bayu Asmoro, S.Kom",
            "nip_petugas" => "199010282014031001",
            "jabatan_petugas" => "Kepala Suku Badan Pendapatan Daerah Kota Jakarta Pusat",
            "updated_at" => "2021-08-06 11:21:32",
            "created_at" => "2021-08-06 11:21:32",
            "id" => 146,
            "created" => "06-08-2021 11:21",
            "userid" => "77466"
         ];
        dd(event(new SendWPChat($message)));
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

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $message = new Message;
            $message->message = $request->message;
            $message->thread_id = $request->thread_id;
            $message->sender_id = auth()->id();
            $message->sender_name = auth()->user()->nama;
            $message->sender_type = "WP";
            $user = auth()->user();
            if ($request->hasFile('attachment_path')) {
                // return response()->json(["data" => 'isset file']);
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

            //     $filename = 'pesan'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            //     $hcp->uploadFile($attachment, "/Pesan-Layanan/$request->thread_id", $filename);
            //     $filename = "Pesan-Layanan/$request->thread_id/$filename";

            //     $message->attachment_path = $filename;
            // }

            if($message->save()) {
                $message->created = $message->created_at->format('d-m-Y H:i');
                event(new SendChatToKantor($message->toArray()));
                // broadcast(new MessageSent($user, 'Hallo'))->toOthers();

                return response()->json(["data" => $message]);
            }
        } catch (\Exception $e) {
            //throw $th;
            return response()->json(["msg" => $e->getMessage(), "code" => 500]);
        }

    }

    public function storeThread(Request $request)
    {
        $masterdata = $this->findMasterData($request->jenis, $request->master_id);
        $thread = Thread::firstOrCreate([
            "user_id" => $masterdata->user_id,
            "kantor_id" => $masterdata->kantor_id,
            "subject" => $masterdata->subject,
            "jenis_thread_id" => $masterdata->jenis_thread_id,
            "master_id" => $request->master_id
        ]);

        if(!$thread->wasRecentlyCreated) { // if existing
            return response()->json([
                "success" => false,
                "message" => "Pesan layanan ini sudah ada!",
                "link" => url("wp/messaging/$thread->id")
            ]);
        }

        $message = new Message;
        $message->message = $request->pesanTextarea;
        $message->thread_id = $thread->id;
        $message->sender_id = auth()->id();
        $message->sender_type = "WP";
        $message->sender_name = auth()->user()->nama;

        if($message->save()) {
            event(new SendChatToKantor($message->toArray()));
            return response()->json([
                "success" => true,
                "message" => "Pesan berhasil dibuat!",
                "link" => url("wp/messaging/$thread->id"),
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

            case 'pbb':
                $data = MPermohonanPelayanan::with(['jenis_pajak', 'jenis_pelayanan'])->where('m_permohonan_id', $master_id)->firstOrFail();

                $result->user_id = auth()->id();
                $result->data = $data;
                $result->jenis_thread_id = 6;
                $result->kantor_id = $data->unit_kewenangan;
                $result->subject = "Pelayanan Khusus PBB Nomor: $data->no_pelayanan";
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

        return view('wp.messaging.messages', compact('thread', 'user_id'));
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
