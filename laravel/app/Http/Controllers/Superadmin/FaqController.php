<?php

namespace App\Http\Controllers\Superadmin;

use App\Helpers\HCPHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Faq;
use App\Model\RefFaq;
use Validator;

class FaqController extends Controller
{
    protected $viewpath = 'petugas.superadmin.faq';

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index($ref_id)
    {
        return view($this->viewpath.'.index', compact('ref_id'));
    }

    public function get_datatables(Request $request)
    {
        $columns = array(
            'no',
            'judul',
            'views',
            'nip_pembuat',
            'status_aktif',
            'keterangan'
        );
        
        $model = new Faq();
        $totalFiltered = $model->count();
        $total = $totalFiltered;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'judul';
            $dir = 'desc';
        }

        $query = $model
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->where(function($query) use ($search) {
                    $query->whereRaw('lower(judul) LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('nip_pembuat LIKE (?)', "%{$search}%");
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
                $object->attachment_path = $object->attachment_path ? '<a href="'.route('get_file', ['file' => $object->attachment_path]).'"  title="Lihat Attachment" target="_blank">Lihat Attachment</a>' : '-';
                // $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail('.$object->id.');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/ref_faq/'.$object->ref_id.'/faq/'.$object->id).'"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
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

    public function create($ref_id)
    {
        $data = new RefFaq;
        
        return view($this->viewpath.'.form', compact('data', 'ref_id'));
    }

    public function store(Request $request, $ref_id)
    {
        // dd($request->all(), $ref_id);
        $rules = [
            'judul' => 'required|max:300',
            'isi' => 'required|max:3000',
            'attachment_path' => 'file|max:4000',
        ];
        $messages = [
            'judul.required' => 'Judul tidak boleh kosong!',
            'isi.required' => 'Isi FAQ tidak boleh kosong!',
            'judul.max' => 'Judul maximal 300 Karakter',
            'attachment_path.max' => 'Maximal size attachment adalah 4MB',
            'isi.max' => 'Isi FAQ maximal 3000 karakter',
        ];
        Validator::make($request->all(), $rules, $messages)->validate();

        $data = new Faq;
        $data->ref_id = $request->ref_id;
        $data->judul = $request->judul;
        if($request->attachment_path) {
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);
            
            $attachment = $request->attachment_path;

            $filename = 'faq'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Faq', $filename);
            $filename = "Faq/$filename";

            $data->attachment_path = $filename;
        }
        $data->status_aktif = $request->status_aktif;
        $data->isi = $request->isi;
        $data->nip_pembuat = auth()->user()->nik;

        if($data->save()) {
            return redirect("superadmin/ref_faq/$ref_id/faq");
        }
    }

    public function show($ref_id, $id)
    {
        $data = Faq::findOrFail($id);

        return request()->ajax() ? response()->json($data) : view($this->viewpath.'.form', compact('data', 'ref_id'));
    }

    
    public function update(Request $request, $ref_id, $id)
    {
        $rules = [
            'judul' => 'required|max:300',
            'isi' => 'required|max:3000',
            'attachment_path' => 'file|max:4000',
        ];
        $messages = [
            'judul.required' => 'Judul tidak boleh kosong!',
            'isi.required' => 'Isi FAQ tidak boleh kosong!',
            'judul.max' => 'Judul maximal 300 Karakter',
            'attachment_path.max' => 'Maximal size attachment adalah 4MB',
            'isi.max' => 'Isi FAQ maximal 3000 karakter',
        ];
                
        Validator::make($request->all(), $rules, $messages)->validate();

        $data = Faq::findOrFail($id);

        $data->judul = $request->judul;
        if($request->attachment_path) {
            $attachment = $request->attachment_path;
            $hcp = new HCPHelper([
                'base_url' => config('bprd.hcp.pajakonline.api_url'),
                'username' => config('bprd.hcp.pajakonline.api_username'),
                'password' => config('bprd.hcp.pajakonline.api_password'),
                'path' => config('bprd.hcp.pajakonline.api_path')
            ]);

            $filename = 'faq'.date('dmyhis').'.'.$attachment->getClientOriginalExtension();
            $hcp->uploadFile($attachment, '/Faq', $filename);
            $filename = "Faq/$filename";

            $data->attachment_path = $filename;
        }
        $data->status_aktif = $request->status_aktif;
        $data->isi = $request->isi;

        if($data->save()) {
            return redirect("superadmin/ref_faq/$data->ref_id/faq");
        }
    }

    public function destroy($ref_id, $id)
    {
        $data = Faq::findOrFail($id);
        $data->delete();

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
