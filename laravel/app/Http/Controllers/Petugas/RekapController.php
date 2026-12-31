<?php

namespace App\Http\Controllers\Petugas;

use App\Exports\RekapPergub60;
use App\Exports\RekapDetailLhpPergub60;
use App\Exports\RekapDetailKompensasiPergub60;
use App\Exports\RekapDetilProgresPergub60Pajol;
use App\Exports\RekapDetilProgresPergub60Simpbb;
use App\Exports\RekapProgresPergub60Pajol;
use App\Exports\RekapProgresPergub60Simpbb;
use App\Exports\RekapSKExport;
use App\Exports\RekapSPTPDExport;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\MSPTPDSP2D;
use App\Model\MSurat;
use App\model\RefSP2D;
use App\Model\RefStatusPermohonan;
use App\Model\StatusSurat;
use App\Model\User;
use App\Model\VwPBBStatusProsesP60;
use App\Model\VSurat60LhpDetail;
use App\Model\VSurat60SkpdlbDetail;
use App\Model\VwP60SIMPBB;
use App\Model\VwP60SIMPBBReport;
use App\Model\VwP60Status;
use App\Model\VwP60StatusReport;
use Auth;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    private function getListSurat($request) {
        $user = Auth::User();

        $msurat = MSurat::with(['pembuatSurat'])->where(
            function($query) use ($user, $request) {
                $query->where(function($subquery) use ($user, $request) {
                    $subquery
                    ->when(($user->bidangid != 7), function($q) use ($user) {
                        $q->where('kantorid', $user->kantorid)->where('bidangid', $user->bidangid);
                    })
                    ->where('status_surat_id', StatusSurat::DITANDATANGANI_KAUNIT)
                    ->orWhereExists(function($q) use($user) {
                        $q->select(DB::raw(1))
                        ->from('k_surat_pemaraf')
                        ->where('nip_pemaraf', $user->nik)
                        ->whereRaw('k_surat_pemaraf.m_surat_id = k_m_data_surat.m_surat_id');
                    })
                    ->orWhere('nip_pembuat_surat', $user->nik)
                    ->orWhere('nip_ttde', $user->nik);
                });
                if($request->kategori_surat_id) $query->where('kategori_surat_id', $request->kategori_surat_id);
                if($request->tgl_surat) $query->whereDate('tgl_surat', '=', date('Y-m-d', strtotime($request->tgl_surat)));
                if($request->tipe_penerima_id) $query->where('tipe_penerima_id', $request->tipe_penerima_id);
                if($request->id) $query->where('m_surat_id', $request->id);
            }
        );
        $msurat->orderBy('tgl_rekam', 'desc');
        if (!in_array($request->valid_surat_id, ['', null])) $msurat->where('is_not_valid', $request->valid_surat_id);

        return $msurat->get();
    }

    public function index_sk(Request $request)
    {
        $user = Auth::User();

        $preload = [
            'kategori_surat_id' => !empty($request->kategori_surat_id) ? $request->kategori_surat_id : '',
            'tgl_surat' => !empty($request->tgl_surat) ? $request->tgl_surat : '',
            'tipe_penerima_id' => !empty($request->tipe_penerima_id) ? $request->tipe_penerima_id : '',
            'valid_surat_id' => !in_array($request->valid_surat_id, ['', null]) ? $request->valid_surat_id : 0,
        ];
        $list_surat = $this->getListSurat($request);
        // dd($request->all(), $list_surat);
    	return view('petugas.laporan.suratkeluar.index', compact('list_surat', 'preload', 'user'));
    }

    public function export_sk(Request $request)
    {
        $list_surat = $this->getListSurat($request);

        $is_csv = $request->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return (new RekapSKExport($list_surat))->download('Rekapitulasi SK.'.$ext, $type);
    }

	public function index_sptpd($id = null)
    {
        $arr = [
            "draw" => "2",
            "columns" => [
                0 => [
                    "data" => "nopd",
                    "name" => null,
                    "searchable" => "true",
                    "orderable" => "true",
                    "search" => [
                    "value" => null,
                    "regex" => "false"
                    ]
                ],
                1 => [
                    "data" => "nama_op",
                    "name" => null,
                    "searchable" => "true",
                    "orderable" => "true",
                    "search" => [
                    "value" => null,
                    "regex" => "false"
                    ]
                ],
                2 => [
                    "data" => "tahunpajak",
                    "name" => null,
                    "searchable" => "true",
                    "orderable" => "true",
                    "search" => [
                    "value" => null,
                    "regex" => "false"
                    ]
                ],
                3 => [
                    "data" => "masapajak",
                    "name" => null,
                    "searchable" => "true",
                    "orderable" => "true",
                    "search" => [
                    "value" => null,
                    "regex" => "false"
                    ]
                ],
                4 => [
                    "data" => "status",
                    "name" => null,
                    "searchable" => "true",
                    "orderable" => "true",
                    "search" => [
                    "value" => null,
                    "regex" => "false"
                    ]
                ]
            ],
            "order" => [
              0 => [
                "column" => "3",
                "dir" => "asc"
              ]
            ],
            "start" => "0",
            "length" => "10",
            "search" => [
              "value" => null,
              "regex" => "false"
            ],
            "_token" => "PpuzbYB0ygTMeVrEwnpnlgZ8LqOo7NspN4vdQ0Hv",
            "jenispajak" => "04"
        ];

        $jenispajaks = array(
            "03" => "Pajak Bahan Bakar Kendaraan Bermotor",
            "04" => "Pajak Hotel",
            "05" => "Pajak Restoran",
            "06" => "Pajak Hiburan",
            "08" => "Pajak Penerangan Jalan",
            "11" => "Pajak Parkir"
        );
        $jenisPajak = null;
        $nopd = null;
        if ($id) {
            $dataPelaporan = MSPTPDSP2D::find($id);
            if ($dataPelaporan) {
                $jenisPajak = $dataPelaporan->jenispajak;
                $nopd = $dataPelaporan->nopd;
            }
        }

        return view('petugas.laporan.sptpd', compact('jenispajaks', 'jenisPajak', 'nopd'));
    }
    private function querySptpd($jenispajak)
    {
        return MSPTPDSP2D::with(['refSP2D','statusPelaporan'])
            ->where('jenispajak', $jenispajak)
            ->where('status','>=', MSPTPDSP2D::STATUS_ONPROGRESS)
            ->whereIn('nopd', function($query) {
                $query->select('nop')->from('vw_ref_sp2d')->where('kodeunit', auth()->user()->kantor->kodeunit_sp2d);
            });
    }

	public function get_dtsptpd(Request $request)
	{
		$columns = array(
			0 => 'nopd',
			1 => 'tahunpajak',
			2 => 'masapajak',
			3 => 'status',
			4 => 'info',
		);

		$jenispajak = $request->input('jenispajak');

        $query = $this->querySptpd($jenispajak);
		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();
		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nopd', 'LIKE', "%{$search}%")
                    ->orWhere('tahunpajak', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

		$data = array();
		if (!empty($pelaporans)) {
			foreach ($pelaporans as $pelaporan)
			{
				$nestedData['nopd'] = $pelaporan->nopd;
				$nestedData['nama_op'] = $pelaporan->refSP2D->nama_op;
				$nestedData['tahunpajak'] = $pelaporan->tahunpajak;
				$nestedData['masapajak'] = $pelaporan->masapajak;
				$nestedData['status'] = $pelaporan->statusPelaporan->keterangan;

				$data[] = $nestedData;
			}
		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_sptpd()
    {
        $jenispajak = request()->jenispajak;
        if(!$jenispajak) return abort(404);

        $namapajak = jenispajak((int) $jenispajak);
        $data = $this->querySptpd($jenispajak)->get();
        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return (new RekapSPTPDExport($data))->download("Rekapitulasi SPTPD $namapajak.".$ext, $type);
    }

    public function index_pergub60()
    {
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        //19-01-2022 Penambahan Nama Kecamatan | w000lfg44n9
        $data = VwPBBStatusProsesP60::leftJoin('VW_REF_KECAMATAN', DB::RAW('SUBSTR(VW_PBB_STATUS_PROSES_P60.NOPD_PEMOHON, 1, 7)'), '=', DB::RAW('VW_REF_KECAMATAN.KD_PROPINSI || VW_REF_KECAMATAN.KD_DATI2 || VW_REF_KECAMATAN.KD_KECAMATAN'))->where('nopd_pemohon', 'like', "$wilayah%")->select('VW_PBB_STATUS_PROSES_P60.*', 'VW_REF_KECAMATAN.NM_KECAMATAN')->get();
        // return json_encode($data);

        $refStatus = RefStatusPermohonan::all();
        return view('petugas.laporan.pergub60.index', compact('data', 'refStatus'));
    }

	public function get_dtrekapp60(Request $request)
	{
		$columns = [
			'nopd_pemohon',
            'nm_kecamatan',
			'pajolstatus',
			'pelayanan',
			'lhp',
			'skpd',
			'pbk',
        ];

        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;

        // $query = VwPBBStatusProsesP60::where('nopd_pemohon', 'like', "$wilayah%");
        //19-01-2022 Penambahan Nama Kecamatan | w000lfg44n9
        if(!empty($request->tipe_pergub)){
            $query = VwPBBStatusProsesP60::leftJoin('VW_REF_KECAMATAN', DB::RAW('SUBSTR(VW_PBB_STATUS_PROSES_P60.NOPD_PEMOHON, 1, 7)'), '=', DB::RAW('VW_REF_KECAMATAN.KD_PROPINSI || VW_REF_KECAMATAN.KD_DATI2 || VW_REF_KECAMATAN.KD_KECAMATAN'))->where('nopd_pemohon', 'like', "$wilayah%")->select('VW_PBB_STATUS_PROSES_P60.*', 'VW_REF_KECAMATAN.NM_KECAMATAN')->where('pergub', "$request->tipe_pergub");
        }else{
            $query = VwPBBStatusProsesP60::leftJoin('VW_REF_KECAMATAN', DB::RAW('SUBSTR(VW_PBB_STATUS_PROSES_P60.NOPD_PEMOHON, 1, 7)'), '=', DB::RAW('VW_REF_KECAMATAN.KD_PROPINSI || VW_REF_KECAMATAN.KD_DATI2 || VW_REF_KECAMATAN.KD_KECAMATAN'))->where('nopd_pemohon', 'like', "$wilayah%")->select('VW_PBB_STATUS_PROSES_P60.*', 'VW_REF_KECAMATAN.NM_KECAMATAN');
        }

		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();
		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

        $data = [];
        $refStatus = RefStatusPermohonan::all();

        if (!empty($pelaporans)) {
            $check = '&#10003;';
			foreach ($pelaporans as $pelaporan) {
				$nestedData['nopd_pemohon'] = $pelaporan->nopd_pemohon;
				$nestedData['nm_kecamatan'] = $pelaporan->nm_kecamatan;

				$nestedData['stat_1'] = $pelaporan->stat_1 ? $check : "";
				$nestedData['stat_2'] = $pelaporan->stat_2 ? $check : "";
				$nestedData['stat_3'] = $pelaporan->stat_3 ? $check : "";
                $nestedData['stat_4'] = "";

                if($pelaporan->stat_4 && !$pelaporan->stat_5) {
                    $nestedData['stat_4'] = $check;
                }

				$nestedData['stat_5'] = $pelaporan->stat_5 ? $check : "";
				$nestedData['stat_7'] = $pelaporan->stat_7 ? $check : "";
				$nestedData['stat_6'] = $pelaporan->stat_6 ? $check : "";
				$nestedData['pelayanan'] = $pelaporan->pelayanan ? $check : "";
				$nestedData['lhp'] = $pelaporan->lhp ? $check : "";
				$nestedData['skpd'] = $pelaporan->skpd ? $check : "";
				$nestedData['pbk'] = $pelaporan->pbk ? $check : "";

                foreach ($refStatus as $status) {
                    if(!$pelaporan["stat_" . $status->status_id] && !$pelaporan->pelayanan) {
                        $nestedData['pajak_online'] = $status->keterangan_id;
                        break;
                    }
                }

                $data[] = $nestedData;
			}
		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_pergub60()
    {
        ini_set('memory_limit', '1024M');
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;

        // $data = VwPBBStatusProsesP60::where('nopd_pemohon', 'like', "$wilayah%");
        //19-01-2022 Penambahan Nama Kecamatan | w000lfg44n9
        $data = VwPBBStatusProsesP60::leftJoin('VW_REF_KECAMATAN', DB::RAW('SUBSTR(VW_PBB_STATUS_PROSES_P60.NOPD_PEMOHON, 1, 7)'), '=', DB::RAW('VW_REF_KECAMATAN.KD_PROPINSI || VW_REF_KECAMATAN.KD_DATI2 || VW_REF_KECAMATAN.KD_KECAMATAN'))->where('nopd_pemohon', 'like', "$wilayah%")->select('VW_PBB_STATUS_PROSES_P60.*', 'VW_REF_KECAMATAN.NM_KECAMATAN')->where('pergub', request()->tipe_pergub);
        $refStatus = RefStatusPermohonan::all();

        $search = request()->search;
        if($search) {
            $data = $data->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
        }

        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return (new RekapPergub60($data->get()))->download("Rekapitulasi Kompensasi Pergub ".request()->tipe_pergub.".".$ext, $type);
    }

    public function index_detail_lhp_pergub60()
    {
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $data = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%")->get();
        $refStatus = RefStatusPermohonan::all();

        return view('petugas.laporan.detail_lhp_pergub60.index', compact('data'));
    }

	public function get_detail_lhp_dtrekapp60(Request $request)
	{
		$columns = [
			'tgl_rekam',
			'nomor_surat',
			'tgl_surat',
			'nama_pembuat_surat',
			'nip_pembuat_surat',
			'nama_pemaraf',
            'nip_pemaraf',
            'tgl_paraf',
            'nama_ttde',
            'nip_ttde',
            'tgl_ttde',
            'nopd_pemohon',
            'thn_pajak',
        ];

        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;

        if(!empty($request->tipe_pergub)){
            $query = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%")->where('pergub', request()->tipe_pergub);
        }else{
            $query = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%");
        }
		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();

		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

        $data = [];
        if (!empty($pelaporans)) {
			foreach ($pelaporans as $pelaporan) {
               	$nestedData['tgl_rekam'] = $pelaporan->tgl_rekam;
                $nestedData['nomor_surat'] = $pelaporan->nomor_surat;
                $nestedData['tgl_surat'] = $pelaporan->tgl_surat;
                $nestedData['nama_pembuat_surat'] = $pelaporan->nama_pembuat_surat;
                $nestedData['nip_pembuat_surat'] = $pelaporan->nip_pembuat_surat;
                $nestedData['nama_pemaraf'] = $pelaporan->nama_pemaraf;
                $nestedData['nip_pemaraf'] = $pelaporan->nip_pemaraf;
                $nestedData['tgl_paraf'] = $pelaporan->tgl_paraf;
                $nestedData['nama_ttde'] = $pelaporan->nama_ttde;
                $nestedData['nip_ttde'] = $pelaporan->nip_ttde;
                $nestedData['tgl_ttde'] = $pelaporan->tgl_ttde;
                $nestedData['nopd_pemohon'] = $pelaporan->nopd_pemohon;
                $nestedData['thn_pajak'] = $pelaporan->thn_pajak;
                $data[] = $nestedData;
			}
		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_detail_lhp_pergub60()
    {
        ini_set('memory_limit', '1024M');
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;

        $data = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%")->where('pergub', request()->tipe_pergub);
        // $data = VwPBBStatusProsesP60::where('nopd_pemohon', '=', "317201000101402200");
        $refStatus = RefStatusPermohonan::all();

        $search = request()->search;
        if($search) {
            $data = $data->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
        }

        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return (new RekapDetailLhpPergub60($data->get()))->download("Rekapitulasi Detail LHP Pergub ".request()->tipe_pergub.".".$ext, $type);
    }

    public function index_detail_kompensasi_pergub60()
    {
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $data = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%")->get();
        $refStatus = RefStatusPermohonan::all();

        return view('petugas.laporan.detail_kompensasi_pergub60.index', compact('data', 'refStatus'));
    }

	public function get_detail_kompensasi_dtrekapp60(Request $request)
	{

		$columns = [
			'tgl_rekam',
			'nomor_surat',
			'tgl_surat',
			'nama_pembuat_surat',
			'nip_pembuat_surat',
			'nama_pemaraf',
            'nip_pemaraf',
            'tgl_paraf',
            'nama_ttde',
            'nip_ttde',
            'tgl_ttde',
            'nopd_pemohon',
            'thn_pajak',
        ];

        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        if(!empty(request()->tipe_pergub)){
            $query = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%")->where('pergub', request()->tipe_pergub);
        }else{
            $query = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%");
        }
		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();
		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

        $data = [];
        if (!empty($pelaporans)) {
			foreach ($pelaporans as $pelaporan) {
               	$nestedData['tgl_rekam'] = $pelaporan->tgl_rekam;
                $nestedData['nomor_surat'] = $pelaporan->nomor_surat;
                $nestedData['tgl_surat'] = $pelaporan->tgl_surat;
                $nestedData['nama_pembuat_surat'] = $pelaporan->nama_pembuat_surat;
                $nestedData['nip_pembuat_surat'] = $pelaporan->nip_pembuat_surat;
                $nestedData['nama_pemaraf'] = $pelaporan->nama_pemaraf;
                $nestedData['nip_pemaraf'] = $pelaporan->nip_pemaraf;
                $nestedData['tgl_paraf'] = $pelaporan->tgl_paraf;
                $nestedData['nama_ttde'] = $pelaporan->nama_ttde;
                $nestedData['nip_ttde'] = $pelaporan->nip_ttde;
                $nestedData['tgl_ttde'] = $pelaporan->tgl_ttde;
                $nestedData['nopd_pemohon'] = $pelaporan->nopd_pemohon;
                $nestedData['thn_pajak'] = $pelaporan->thn_pajak;
                $data[] = $nestedData;
			}
		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_detail_kompensasi_pergub60()
    {
        ini_set('memory_limit', '1024M');
        $kantorUser = auth()->user()->kantor;
        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;

        $data = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%")->where('pergub', request()->tipe_pergub);

        // $data = VwPBBStatusProsesP60::where('nopd_pemohon', '=', "317201000101402200");
        $refStatus = RefStatusPermohonan::all();

        $search = request()->search;
        if($search) {
            $data = $data->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
        }

        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return (new RekapDetailKompensasiPergub60($data->get()))->download("Rekapitulasi Detail Kompensasi Pergub ".request()->tipe_pergub.".".$ext, $type);
    }

    public function index_progres_pergub60(Request $request)
    {
        // dd($request->tipe);
        $kantorUser = auth()->user()->kantor;

        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $tipe = $request->tipe;
        // $data = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%")->get();
        // $refStatus = RefStatusPermohonan::all();

        return view($request->tipe == 'pajak-online' ? 'petugas.laporan.progres_pergub60.index' : 'petugas.laporan.progres_pergub60.index_simpbb', compact('tipe'));
    }

    public function get_progres_pergub60(Request $request)
	{
		$columns = ($request->tipe == 'pajak-online') ? [
            "nm_dati2",
            "nm_kecamatan",
            "permohonan_pajol",
            "permohonan_belum_dikirim_wp",
            "proses_input_kode_otp_email",
            "proses_verifikasi_petugas",
            "proses_berkas_ditolak",
            "belum_di_disposisi",
            "proses_permohonan_kedalam_sistem",
            "proses_permohonan_tidak_masuk_kesistem",
            "permohonan_tidak_valid",
            "proses_tanda_terima_di_simpbb",
            "proses_lhp_di_simpbb",
            "proses_skpdlb_di_simpbb",
            "proses_pbk_di_simpbb",
            "proses_pelayanan_selesai_di_pajak_online",
        ] : [
            "nm_dati2",
            "nm_kecamatan",
            "permohonan",
            "proses_tanda_terima_di_simpbb",
            "proses_lhp_di_simpbb",
            "proses_skpdlb_di_simpbb",
            "proses_pbk_di_simpbb",
        ];

        $kantorUser = auth()->user()->kantor;
        $wilayah = $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        //pajak-online  -> VwP60StatusReport
        if (empty($kantorUser->kd_dati2) && empty($kantorUser->kd_kecamatan)) {
            $where = [
                ['vdati2', '!=', null],
                ['pergub', $request->tipe_pergub]
            ];
        }else if (empty($kantorUser->kd_kecamatan)) {
            $where = array(
                'vdati2' => $kantorUser->kd_dati2,
                'pergub' => $request->tipe_pergub
            );
        }else{
            $where = array(
                'vkec' => $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan,
                'pergub' => $request->tipe_pergub
            );
        }

        if ($request->tipe == 'pajak-online') {
            $query = VwP60StatusReport::where($where);
        } else {
            $query = VwP60SIMPBBReport::where($where) ;
        }
        // $query = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%");
		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();

		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nm_kecamatan', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

        $data = [];
        if (!empty($pelaporans)) {
            if ($request->tipe == 'pajak-online') {
                foreach ($pelaporans as $pelaporan) {
                    $nestedData["nm_dati2"] = $pelaporan->nm_dati2;
                    $nestedData["nm_kecamatan"] = $pelaporan->nm_kecamatan;
                    $nestedData["permohonan_pajol"] = $pelaporan->permohonan_pajol;
                    $nestedData["permohonan_belum_dikirim_wp"] = $pelaporan->permohonan_belum_dikirim_wp;
                    $nestedData["proses_input_kode_otp_email"] = $pelaporan->proses_input_kode_otp_email;
                    $nestedData["proses_verifikasi_petugas"] = $pelaporan->proses_verifikasi_petugas;
                    $nestedData["proses_berkas_ditolak"] = $pelaporan->proses_berkas_ditolak;
                    $nestedData["belum_di_disposisi"] = $pelaporan->belum_di_disposisi;
                    $nestedData["proses_permohonan_kedalam_sistem"] = $pelaporan->proses_permohonan_kedalam_sistem;
                    $nestedData["proses_permohonan_tidak_masuk_kesistem"] = $pelaporan->proses_permohonan_tidak_masuk_kesistem;
                    $nestedData["permohonan_tidak_valid"] = $pelaporan->permohonan_tidak_valid;
                    $nestedData["proses_tanda_terima_di_simpbb"] = $pelaporan->proses_tanda_terima_di_simpbb;
                    $nestedData["proses_lhp_di_simpbb"] = $pelaporan->proses_lhp_di_simpbb;
                    $nestedData["proses_skpdlb_di_simpbb"] = $pelaporan->proses_skpdlb_di_simpbb;
                    $nestedData["proses_pbk_di_simpbb"] = $pelaporan->proses_pbk_di_simpbb;
                    $nestedData["proses_pelayanan_selesai_di_pajak_online"] = $pelaporan->proses_pelayanan_selesai_di_pajak_online;
                    $data[] = $nestedData;
                }
            }else{
                foreach ($pelaporans as $pelaporan) {
                    $nestedData["nm_dati2"] = $pelaporan->nm_dati2;
                    $nestedData["nm_kecamatan"] = $pelaporan->nm_kecamatan;
                    $nestedData["permohonan"] = $pelaporan->permohonan;
                    $nestedData["proses_tanda_terima_di_simpbb"] = empty($pelaporan->proses_tanda_terima_di_simpbb) ? 0 : $pelaporan->proses_tanda_terima_di_simpbb;
                    $nestedData["proses_lhp_di_simpbb"] = empty($pelaporan->proses_lhp_di_simpbb) ? 0 : $pelaporan->proses_lhp_di_simpbb;
                    $nestedData["proses_skpdlb_di_simpbb"] = empty($pelaporan->proses_skpdlb_di_simpbb) ? 0 : $pelaporan->proses_skpdlb_di_simpbb;
                    $nestedData["proses_pbk_di_simpbb"] = empty($pelaporan->proses_pbk_di_simpbb) ? 0 : $pelaporan->proses_pbk_di_simpbb;
                    $data[] = $nestedData;
                }
            }

		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_progres_pergub60(Request $request)
    {
        ini_set('memory_limit', '1024M');
        $kantorUser = auth()->user()->kantor;
        $wilayah = $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $search = request()->search;

        if (empty($kantorUser->kd_dati2) && empty($kantorUser->kd_kecamatan)) {
            //$where = null;
            $where = array(
                'pergub' => $request->tipe_pergub
            );
        }else if (empty($kantorUser->kd_kecamatan)) {
            $where = array(
                'vdati2' => $kantorUser->kd_dati2,
                'pergub' => $request->tipe_pergub
            );
        }else{
            $where = array(
                'vkec' => $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan,
                'pergub' => $request->tipe_pergub
            );
        }

        if ($request->tipe == 'pajak-online') {
            $data = VwP60StatusReport::where($where);
            if($search) {
                $data = $data->where(function($query) use ($search) {
                    $query->where('nm_kecamatan', 'LIKE', "%{$search}%");
                });
            }
        }else{
            $data = VwP60SIMPBBReport::where($where) ;
            if($search) {
                $data = $data->where(function($query) use ($search) {
                    $query->where('nm_kecamatan', 'LIKE', "%{$search}%");
                });
            }
        }

        // $data = VwPBBStatusProsesP60::where('nopd_pemohon', '=', "317201000101402200");
        // $refStatus = RefStatusPermohonan::all();



        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return ($request->tipe == 'pajak-online') ? (new RekapProgresPergub60Pajol($data->get()))->download("Rekapitulasi Progres Pergub ".$request->tipe_pergub." Pajak Online.".$ext, $type) : (new RekapProgresPergub60Simpbb($data->get()))->download("Rekapitulasi Progres Pergub ".$request->tipe_pergub." SIM-PBB.".$ext, $type);
    }

    public function index_detil_progres_pergub60(Request $request)
    {
        // dd($request->tipe);
        $kantorUser = auth()->user()->kantor;

        $wilayah = "31" . $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $tipe = $request->tipe;
        // $data = VSurat60SkpdlbDetail::where('nopd_pemohon', 'like', "$wilayah%")->get();
        // $refStatus = RefStatusPermohonan::all();

        return view($request->tipe == 'pajak-online' ? 'petugas.laporan.progres_pergub60.index_detil' : 'petugas.laporan.progres_pergub60.index_detil_simpbb', compact('tipe'));
    }

    public function get_detil_progres_pergub60(Request $request)
	{
		$columns = ($request->tipe == 'pajak-online') ? [
            "nopd_pemohon",
            "permohonan_pajol",
            "permohonan_belum_dikirim_wp",
            "proses_input_kode_otp_email",
            "proses_verifikasi_petugas",
            "proses_berkas_ditolak",
            "belum_di_disposisi",
            "proses_permohonan_kedalam_sistem",
            "proses_permohonan_tidak_masuk_kesistem",
            "permohonan_tidak_valid",
            "proses_tanda_terima_di_simpbb",
            "proses_lhp_di_simpbb",
            "proses_skpdlb_di_simpbb",
            "proses_pbk_di_simpbb",
            "proses_pelayanan_selesai_di_pajak_online",
        ] : [
            "nopd_pemohon",
            "sum(permohonan)",
            "sum(proses_tanda_terima_di_simpbb)",
            "sum(proses_lhp_di_simpbb)",
            "sum(proses_skpdlb_di_simpbb)",
            "sum(proses_pbk_di_simpbb)",
        ];

        $kantorUser = auth()->user()->kantor;
        $wilayah = $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        //pajak-online  -> VwP60StatusReport
        if (empty($kantorUser->kd_dati2) && empty($kantorUser->kd_kecamatan)) {
            $where = [
                ['nopd_pemohon', 'like', "31%"],
                ['pergub', $request->tipe_pergub]
            ];
        }else if (empty($kantorUser->kd_kecamatan)) {
            $where = [
                ['nopd_pemohon', 'like', "31".$kantorUser->kd_dati2."%"],
                ['pergub', $request->tipe_pergub]
            ];
        }else{
            $where = [
                ['nopd_pemohon', 'like', "31".$kantorUser->kd_dati2.$kantorUser->kd_kecamatan."%"],
                ['pergub', $request->tipe_pergub]
            ];
        }

        if ($request->tipe == 'pajak-online') {
            $query = VwP60Status::where($where);
        } else {
            $query = VwP60SIMPBB::where($where) ;
        }
        // $query = VSurat60LhpDetail::where('nopd_pemohon', 'like', "$wilayah%");
		$totalPelaporan = $query->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = $query
                        ->offset($start)
                        ->limit($limit)
                        ->orderBy($order, $dir)
                        ->get();

		} else {
			$search = $request->input('search.value');
            $querySearch = $query
            ->where(function($query) use ($search) {
                $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
            });
			$pelaporans = $querySearch
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = $querySearch->count();
		}

        $data = [];
        if (!empty($pelaporans)) {
            if ($request->tipe == 'pajak-online') {
                foreach ($pelaporans as $pelaporan) {
                    $nestedData["nopd_pemohon"] = $pelaporan->nopd_pemohon;
                    $nestedData["permohonan_pajol"] = $pelaporan->permohonan_pajol;
                    $nestedData["permohonan_belum_dikirim_wp"] = $pelaporan->permohonan_belum_dikirim_wp;
                    $nestedData["proses_input_kode_otp_email"] = $pelaporan->proses_input_kode_otp_email;
                    $nestedData["proses_verifikasi_petugas"] = $pelaporan->proses_verifikasi_petugas;
                    $nestedData["proses_berkas_ditolak"] = $pelaporan->proses_berkas_ditolak;
                    $nestedData["belum_di_disposisi"] = $pelaporan->belum_di_disposisi;
                    $nestedData["proses_permohonan_kedalam_sistem"] = $pelaporan->proses_permohonan_kedalam_sistem;
                    $nestedData["proses_permohonan_tidak_masuk_kesistem"] = $pelaporan->proses_permohonan_tidak_masuk_kesistem;
                    $nestedData["permohonan_tidak_valid"] = $pelaporan->permohonan_tidak_valid;
                    $nestedData["proses_tanda_terima_di_simpbb"] = $pelaporan->proses_tanda_terima_di_simpbb;
                    $nestedData["proses_lhp_di_simpbb"] = $pelaporan->proses_lhp_di_simpbb;
                    $nestedData["proses_skpdlb_di_simpbb"] = $pelaporan->proses_skpdlb_di_simpbb;
                    $nestedData["proses_pbk_di_simpbb"] = $pelaporan->proses_pbk_di_simpbb;
                    $nestedData["proses_pelayanan_selesai_di_pajak_online"] = $pelaporan->proses_pelayanan_selesai_di_pajak_online;
                    $data[] = $nestedData;
                }
            }else{
                foreach ($pelaporans as $pelaporan) {
                    $nestedData["nopd_pemohon"] = $pelaporan->nopd_pemohon;
                    $nestedData["permohonan"] = $pelaporan->permohonan;
                    $nestedData["proses_tanda_terima_di_simpbb"] = empty($pelaporan->proses_tanda_terima_di_simpbb) ? 0 : $pelaporan->proses_tanda_terima_di_simpbb;
                    $nestedData["proses_lhp_di_simpbb"] = empty($pelaporan->proses_lhp_di_simpbb) ? 0 : $pelaporan->proses_lhp_di_simpbb;
                    $nestedData["proses_skpdlb_di_simpbb"] = empty($pelaporan->proses_skpdlb_di_simpbb) ? 0 : $pelaporan->proses_skpdlb_di_simpbb;
                    $nestedData["proses_pbk_di_simpbb"] = empty($pelaporan->proses_pbk_di_simpbb) ? 0 : $pelaporan->proses_pbk_di_simpbb;
                    $data[] = $nestedData;
                }
            }

		}

		$json_data = array(
			"draw" => intval($request->input('draw')),
			"recordsTotal" => intval($totalPelaporan),
			"recordsFiltered" => intval($totalFiltered),
			"data" => $data,
		);
		echo json_encode($json_data);
	}

    public function export_detil_progres_pergub60(Request $request)
    {
        ini_set('memory_limit', '1024M');
        $kantorUser = auth()->user()->kantor;
        $wilayah = $kantorUser->kd_dati2 . $kantorUser->kd_kecamatan;
        $search = request()->search;

        if (empty($kantorUser->kd_dati2) && empty($kantorUser->kd_kecamatan)) {
            $where = [
                ['nopd_pemohon', 'like', '31%'],
                ['pergub', $request->tipe_pergub]
            ];
        }else if (empty($kantorUser->kd_kecamatan)) {
            $where = [
                ['nopd_pemohon', 'like', '31'.$kantorUser->kd_dati2.'%'],
                ['pergub', $request->tipe_pergub]
            ];
        }else{
            $where = [
                ['nopd_pemohon', 'like', '31'.$kantorUser->kd_dati2.$kantorUser->kd_kecamatan.'%'],
                ['pergub', $request->tipe_pergub]
            ];
        }

        if ($request->tipe == 'pajak-online') {
            $data = VwP60Status::where($where);
            if($search) {
                $data = $data->where(function($query) use ($search) {
                    $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
                });
            }
        }else{
            $data = VwP60SIMPBB::where($where) ;
            if($search) {
                $data = $data->where(function($query) use ($search) {
                    $query->where('nopd_pemohon', 'LIKE', "%{$search}%");
                });
            }
        }

        // $data = VwPBBStatusProsesP60::where('nopd_pemohon', '=', "317201000101402200");
        // $refStatus = RefStatusPermohonan::all();



        $is_csv = request()->download_type == 'csv' ? true : false;
        $ext = $is_csv ? "csv" : "xlsx";
        $type = $is_csv ? \Maatwebsite\Excel\Excel::CSV : \Maatwebsite\Excel\Excel::XLSX;

        return ($request->tipe == 'pajak-online') ? (new RekapDetilProgresPergub60Pajol($data->get()))->download("Rekapitulasi Detil Progres Pergub ".$request->tipe_pergub." Pajak Online.".$ext, $type) : (new RekapDetilProgresPergub60Simpbb($data->get()))->download("Rekapitulasi Detil Progres Pergub ".$request->tipe_pergub." SIM-PBB.".$ext, $type);
    }

    public function index_wp(Request $request) {
        return view('petugas/laporan/index_wp');
    }

    public function get_recap_wp(Request $request)
    {
        $columns = array(
            'no',
            'nik_npwp_nokehakiman',
            'userid',
            'nama',
            'alamatemail',
            'status',
        );
        $totalPelayanan = User::count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'nama';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = User::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  User::where(function ($query) use ($search) {
                $query->whereRaw('userid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nik_npwp_nokehakiman) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamatemail) LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = User::where(function ($query) use ($search) {
                $query->whereRaw('userid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nik_npwp_nokehakiman) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamatemail) LIKE (?)', "%{$search}%");
            })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->userid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/edituser/' . $object->userid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->userid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
                $object->status = $object->jeniswp == 1 ? "Perorangan" : "Badan Usaha";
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
}
