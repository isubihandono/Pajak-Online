<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Berita;
use Validator;

class BeritaController extends Controller
{
    protected $viewpath = 'petugas.superadmin.berita';

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index()
    {
        return view($this->viewpath.'.index');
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
            ->where('is_popup', 0);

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
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/berita/'.$object->id).'"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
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

    public function create()
    {
        $data = new Berita;

        return view($this->viewpath.'.form', compact('data'));
    }

    public function store(Request $request)
    {
        $rules = [
            'judul_berita' => 'required|max:300',
            'berita' => 'required|max:3000',
            'attachment_path' => 'file|max:3000',
            'tanggal_mulai' => 'required',
        ];
        $messages = [
            'judul_berita.required' => 'Judul berita tidak boleh kosong!',
            'berita.required' => 'Berita tidak boleh kosong!',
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
            return back()->withErrors($validator)->withInput();
        }

        $berita = new Berita;
        $berita->judul_berita = $request->judul_berita;
        $berita->tanggal_mulai = $request->tanggal_mulai;
        $berita->tanggal_berakhir = $request->tanggal_berakhir;
        $berita->link_url = $request->link_url;
        if($request->attachment_path) {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $attachment = $request->attachment_path;

            $filename = 'berita'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Berita', $filename);
            $filename = "Berita/$filename";

            $berita->attachment_path = $filename;
        }
        $berita->status_aktif = $request->status_aktif;
        $berita->berita = $request->berita;
        $berita->nip_pembuat = auth()->user()->nik;

        if($berita->save()) {
            return redirect('superadmin/berita');
        }
    }

    public function show($id)
    {
        $data = Berita::findOrFail($id);

        return request()->ajax() ? response()->json($data) : view($this->viewpath.'.form', compact('data'));
    }


    public function update(Request $request, $id)
    {

        $rules = [
            'judul_berita' => 'required|max:300',
            'berita' => 'required|max:3000',
            'attachment_path' => 'file|max:3000',
            'tanggal_mulai' => 'required',
        ];
        $messages = [
            'judul_berita.required' => 'Judul berita tidak boleh kosong!',
            'berita.required' => 'Berita tidak boleh kosong!',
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
            return back()->withErrors($validator)->withInput();
        }
        $berita = Berita::findOrFail($id);

        $berita->judul_berita = $request->judul_berita;
        $berita->tanggal_mulai = $request->tanggal_mulai;
        $berita->tanggal_berakhir = $request->tanggal_berakhir;
        $berita->link_url = $request->link_url;
        if($request->attachment_path) {
            $attachment = $request->attachment_path;
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $filename = 'berita'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Berita', $filename);
            $filename = "Berita/$filename";

            $berita->attachment_path = $filename;
        }
        $berita->status_aktif = $request->status_aktif;
        $berita->berita = $request->berita;

        if($berita->save()) {
            return redirect('superadmin/berita');
        }
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);
        $berita->delete();

        return response()->json(["status" => true]);
    }

    public function upload(Request $request) {
        $response = [
            "error" => [
                "message" => "Upload file failed",
                "number" => 400
            ],
            "fileName" => "",
            "uploaded" => 0,
            "url" => ""
        ];

        if($request->upload) {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $attachment = $request->upload;

            $filename = 'berita'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Berita', $filename);
            $path = "Berita/$filename";
            $response = [
                "fileName" => $filename,
                "uploaded" => 1,
                "url" => route('get_file', ['file' => $path])
            ];
        }

        return response()->json($response);
    }
}
