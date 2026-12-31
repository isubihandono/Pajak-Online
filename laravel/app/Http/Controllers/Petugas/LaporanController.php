<?php

namespace App\Http\Controllers\petugas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\BPHTB;
use App\Model\JenisPajak;
use App\Exports\BPHTBExport;
use Auth;
use Excel;

class LaporanController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index()
    {
    	$user = Auth::User();
    	$jenispajaks = JenisPajak::all();
    	return view('petugas.laporan', compact('jenispajaks'));
    }

    public function get_dtbphtb(Request $request)
    {
        $columns = array(
            0 => 'kodedaftar',
            1 => 'sspd_input',
            2 => 'namawp',
            3 => 'nop',
            4 => 'status',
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
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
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
            $bphtbs =  BPHTB::where('kdpropinsiop', 31)
        					->where('kddati2op', $kantor->kd_dati2)
        					->where('kdkecamatanop', $kantor->kd_kecamatan)
        					->where('status', '<>', 0)
			                ->where(function($query) use ($search) {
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
                            ->where('status','<>', 0)
                            ->where(function($query) use ($search) {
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
                $nestedData['sspd_input'] = $bphtb->sspd_input;
                $nestedData['namawp'] = $bphtb->namawp;
                $nestedData['nop'] = $bphtb->nop;
                $nestedData['status'] = $bphtb->statusBPHTB->keterangan;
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

    public function export_bphtb($status)
    {
        $user = Auth::User();
    	return Excel::download(new BPHTBExport('petugas', $status), 'BPHTB Petugas '.$user->nik.' '.date('YmdHis').'.xlsx');
    }
}
