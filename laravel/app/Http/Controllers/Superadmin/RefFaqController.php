<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\RefFaq;
use Validator;

class RefFaqController extends Controller
{
    protected $viewpath = 'petugas.superadmin.ref_faq';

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
            'nama',
            'icon',
            'status_aktif',
            'keterangan'
        );
        
        $model = new RefFaq;
        $totalFiltered = $model->count();
        $total = $totalFiltered;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'nama';
            $dir = 'asc';
        }

        $query = $model
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->where(function($query) use ($search) {
                    $query->whereRaw('lower(nama) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();   
        }
        $data = $query->get();

        if (!empty($data)) {
            foreach($data as $object){
                $object->status_aktif = $object->status_aktif ? "Aktif" : "Tidak Aktif";
                $object->icon = $object->icon ? '<a href="'.route('get_file', ['file' => $object->icon]).'"  title="Lihat Icon" target="_blank">Lihat Icon</a>' : '-';
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/ref_faq/'.$object->id.'/faq').'" title="Lihat Daftar Artikel"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/ref_faq/'.$object->id).'"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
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
        $data = new RefFaq;
        
        return view($this->viewpath.'.form', compact('data'));
    }

    public function store(Request $request)
    {
        $rules = [
            'nama' => 'required|max:3000',
            'attachment_path' => 'file|max:3000',
        ];
        $messages = [
            'nama.required' => 'Berita tidak boleh kosong!',
            'nama.max' => 'Judul berita maximal 300 Karakter',
            'attachment_path.max' => 'Maximal size attachment adalah 3MB',
        ];
        Validator::make($request->all(), $rules, $messages)->validate();

        $data = new RefFaq();
        $data->nama = $request->nama;
        if($request->icon) {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            
            $attachment = $request->icon;

            $filename = 'faq'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Faq', $filename);
            $filename = "Faq/$filename";

            $data->icon = $filename;
        }
        $data->status_aktif = $request->status_aktif;

        if($data->save()) {
            return redirect('superadmin/ref_faq');
        }
    }

    public function show($id)
    {
        $data = RefFaq::findOrFail($id);

        return request()->ajax() ? response()->json($data) : view($this->viewpath.'.form', compact('data'));
    }

    
    public function update(Request $request, $id)
    {
        
        $rules = [
            'nama' => 'required|max:3000',
            'attachment_path' => 'file|max:3000',
        ];
        $messages = [
            'nama.required' => 'Berita tidak boleh kosong!',
            'nama.max' => 'Judul berita maximal 300 Karakter',
            'attachment_path.max' => 'Maximal size attachment adalah 3MB',
        ];

        Validator::make($request->all(), $rules, $messages)->validate();

        $data = RefFaq::findOrFail($id);

        $data->nama = $request->nama;
        if($request->icon) {
            $attachment = $request->icon;
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $filename = 'faq'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Faq', $filename);
            $filename = "Faq/$filename";

            $data->icon = $filename;
        }
        $data->status_aktif = $request->status_aktif;

        if($data->save()) {
            return redirect('superadmin/ref_faq');
        }
    }

    public function destroy($id)
    {
        $berita = RefFaq::findOrFail($id);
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
