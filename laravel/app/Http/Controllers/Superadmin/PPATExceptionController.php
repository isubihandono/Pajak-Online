<?php

namespace App\Http\Controllers\Superadmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\PPAT;
use App\Model\PPATException;

class PPATExceptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('superadmin.ppat-exception.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data = new PPATException();
        $ppats = PPAT::all();

        return view('superadmin.ppat-exception.form', compact('data', 'ppats'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $exist = PPATException::find($request->userid);
        if($exist) {
            return redirect()->back()->withErrors(["PPAT Sudah di kecualikan"]);
        }
        $data = new PPATException();
        $data->userid = $request->userid;
        $data->nik = $request->nik;
        $data->npwp = $request->npwp;
        $data->save();

        return redirect('superadmin/ppat-exception');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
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
        $data = PPATException::findOrFail($id);
        $data->delete();
        return response()->json(['success' => true]);
    }

    public function get_datatables(Request $request)
    {
        $columns = array(
            'no',
            'ppat.nama',
            'ppat.nama_bpn',
            'nik',
            'npwp',
            'keterangan'
        );
        
        $model = new PPATException;
        $totalFiltered = $model->with('ppat')->count();
        $total = $totalFiltered;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'nik';
            $dir = 'asc';
        }

        $query = $model
            ->with('ppat')
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);
        // dd($query->get());
        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->with('ppat')
                ->where(function($query) use ($search) {
                    $query->whereRaw('nik LIKE (?)', "%{$search}%");
                    $query->orWhereRaw('npwp LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('ppat', function ($q) use ($search) {
                    $q->whereRaw('lower(nama) LIKE (?)', "%{$search}%");
                    $q->orWhereRaw('lower(nama_bpn) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();   
        }
        $data = $query->get();

        if (!empty($data)) {
            foreach($data as $object){
                // $object->tanggal_mulai = $object->tanggal_mulai ? date('Y-m-d', strtotime($object->tanggal_mulai)) : $object->tanggal_mulai;
                // $object->tanggal_berakhir = $object->tanggal_berakhir ? date('Y-m-d', strtotime($object->tanggal_berakhir)) : $object->tanggal_berakhir;
                // $object->status_aktif = $object->status_aktif ? "Aktif" : "Tidak Aktif";
                // $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail('.$object->id.');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                // $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url('superadmin/ppat-exception/'.$object->userid).'"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus('.$object->userid.');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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
}
