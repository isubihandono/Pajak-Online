<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Berita;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Validator;

class PopupController extends Controller
{
    protected $viewpath = 'petugas.superadmin.popup';

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index()
    {
        return view('petugas.superadmin.popup.index');
    }

    public function get_datatables(Request $request)
    {
        $columns = array(
            'no',
            'berita',
            'tanggal_mulai',
            'tanggal_berakhir',
            'status_aktif',
            'keterangan'
        );

        $model = new Berita;
        $totalFiltered = $model->count();
        $total = $totalFiltered;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'tanggal_rekam';
            $dir = 'desc';
        }

        $query = $model
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir)
            ->where('is_popup', 1);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->where(function($query) use ($search) {
                    $query->whereRaw('lower(berita) LIKE (?)', "%{$search}%");
                        // ->whereRaw("TO_CHAR(tanggal_mulai,'YYYY-mm-dd HH:ii:ss') LIKE (?)", "%{$search}%")
                        // ->whereRaw("TO_CHAR(tanggal_berakhir,'YYYY-mm-dd HH:ii:ss') LIKE (?)", "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();
        }
        $data = $query->get();

        if (!empty($data)) {
            foreach($data as $object){
                $object->tanggal_mulai = $object->tanggal_mulai ? date('Y-m-d', strtotime($object->tanggal_mulai)) : $object->tanggal_mulai;
                $object->tanggal_berakhir = $object->tanggal_berakhir ? date('Y-m-d', strtotime($object->tanggal_berakhir)) : $object->tanggal_berakhir;
                $object->status_aktif = $object->status_aktif ? "Aktif" : "Tidak Aktif";
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail('.$object->id.');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/popup/form/'.$object->id).'"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus('.$object->id.');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($total),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );
        echo json_encode($json_data);
    }

    public function form(Request $request)
    {
        $data = (!empty($request->id)) ? Berita::findOrFail($request->id) : new Berita;
        return view('petugas.superadmin.popup.form', compact('data'));
    }

    public function createPopup(Request $request)
    {
        Log::info('Create Popup');
        DB::beginTransaction();
        try {
            $rules = [
                'judul_berita' => 'required|max:300',
                'attachment_path' => 'file|max:3000',
                'tanggal_mulai' => 'required',
                'tanggal_berakhir' => 'required',
            ];
            $messages = [
                'judul_berita.required' => 'Judul berita tidak boleh kosong!',
                'judul_berita.max' => 'Judul berita maximal 300 Karakter',
                'attachment_path.max' => 'Maximal size attachment adalah 3MB',
                'berita.max' => 'Berita maximal 3000 karakter',
            ];
            $validator = Validator::make($request->all(), $rules, $messages);
            if($validator->fails()) {
                $failed = $validator->failed();
                if(isset($failed['berita'])) {
                    $maxStr = substr($request->berita, 2900, 100);
                    $validator->errors()->add('berita', 'Maximal character: '. $maxStr);
                }
                // return redirect('superadmin/popup/form')->withErrors($validator)->withInput();
            }
            Log::info(json_encode($validator));
            Log::info($request->all());

        //     //check aftif popup

            if (!empty($request->id)) {
                $check_active = Berita::where([
                    ['tanggal_berakhir', '>=', $request->tanggal_berakhir],
                    ['is_popup', '=', 1],
                    ['status_aktif', '=', 1],
                    ['id', '!=', $request->id]
                ])->first();
            }else{
                $check_active = Berita::where([
                    ['tanggal_berakhir', '>=', $request->tanggal_berakhir],
                    ['is_popup', '=', 1]
                ])->first();
            }

            if (!empty($check_active)) {
                // return redirect('superadmin/popup/form')->withErrors('Sedang ada popup yang aktif pada rentan tanggal tersebut')->withInput();
                throw new Exception("Sedang ada popup yang aktif pada rentan tanggal tersebut");
            }

            $berita = (!empty($request->id)) ? Berita::findOrFail($request->id) : new Berita;

            $berita->judul_berita = $request->judul_berita;
            $berita->tanggal_mulai = $request->tanggal_mulai;
            $berita->tanggal_berakhir = $request->tanggal_berakhir;
            $berita->link_url = $request->link_url;
            if($request->hasFile('attachment_path')) {
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);

                $dokumen = $request->file('attachment_path');

                $filename = 'popup/popup'.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                // $hcp_status = $hcp->uploadFile($request->file('attachment_path'), '/Popup', $filename);
                $upload_hcp = $hcp->uploadHCPFile($dokumen, str_replace(' ', '_', $filename));
                if (in_array($upload_hcp['code'], array('200', '201', '409'))) {
                    $berita->attachment_path = $filename;
                } else {
                    throw new Exception("gagal memproses dokumen ke HCP");
                }
                // $filename = "Popup/$filename";

                $berita->attachment_path = $filename;
            }
            $berita->status_aktif = $request->status_aktif;
            $berita->berita = $request->berita;
            $berita->is_popup = 1;
            $berita->nip_pembuat = auth()->user()->nik;
            $berita->save();
        //     // if($berita->save()) {
        //     //     return redirect('superadmin/popup');
        //     // }

            DB::commit();
            session()->flash('success', "Penambahan popup berhasil");
        //     // return redirect('wp/reklame');
            return response()->json(array(
                'code' => 200,
                'message' => 'Penambahan popup berhasil'
            ));
        } catch (\Exception $e) {
            //throw $th;
            Log::error('Error Popup');
            Log::error($request->all());
            Log::error($e->getMessage());
            Log::error($e);
            DB::rollBack();
            return response()->json(array(
                'code' => 500,
                'message' => 'Terjadi kesalahan saat memproses data. Silahkan hubungi UPPD terkait.'
            ));

        }

    }

    public function detail(Request $request)
    {
        $data = Berita::findOrFail($request->id);
        return response()->json($data);
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json(["status" => true]);
    }

    public function active(Request $request)
    {
        $data = Berita::where([
            ['is_popup', '=', 1],
            ['tanggalmulai', '<=', Carbon::now()->startOfDay()],
            ['tanggal_berakhir', '>=', Carbon::now()->endOfDay()]
        ])->first();

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return json_encode($hcp->hcp_file_get($data->attachment_path));
        // $resp = array('status' => 200, 'message' => 'berhasil mengambil data..', 'data' => (!empty($data)) ? $data : null);
        // return response()->json($resp);
    }
}
