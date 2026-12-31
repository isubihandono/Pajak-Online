<?php

namespace App\Http\Controllers\Petugas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\RefPAT;
use App\Model\RefPBB;
use App\Model\RefReklame;
use App\Model\RefSP2D;
use App\Model\TcPAT;
use App\Model\TcReklame;
use App\Model\BillPBB;
use App\Model\BillSP2D;
use App\Model\TcBPHTB;
use App\Model\MSurat;
use App\Model\DSurat;
use App\Model\Penerima;
use App\Model\Pemaraf;
use App\Model\MSuratHistory;
use App\Model\DSuratHistory;
use App\Model\PenerimaHistory;
use App\Model\PemarafHistory;
use App\Model\Petugas;
use App\Model\Rejector;
use App\Model\RejectorHistory;
use App\Model\PNAListPenerima;
use App\Model\LogEmail;
use mikehaertl\pdftk\Pdf as PDFTK;
use setasign\Fpdi\Fpdi;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Model\MPelunasanBertahap;
use App\Model\DPelunasanBertahap;
use App\Helpers\HCPHelper;
use App\Mail\ReklameSkpdApproved;
//Mail
use App\Mail\SuratKeluar;
use App\Model\MasterPelayanan;
use App\Model\MPermohonanPelayanan;
use App\Model\RefJenisPelayananCT;
use App\Mail\SKPBBSend;
use Auth, Mail, DB, Curl, PDF, File, Log, Exception;
use phpDocumentor\Reflection\Types\Null_;

class TtdSuratKeluarController extends Controller
{
    const STATUS_PERMOHONAN_PNA_DISETUJUI = 2;
    const SUMBER_SURAT_PNA = 'PNA';
    const SUMBER_SURAT_NJKB = 'Pengajuan_NJKB';

    public function __construct()
    {
        $this->middleware('auth:web_petugas');
    }

    public function index(Request $request)
    {
        $user = Auth::User();

        $preload = [
            'kategori_surat_id' => '',
            'tgl_surat' => '',
            'tipe_penerima_id' => '',
            'status_surat_id' => '',
            'valid_surat_id' => '0'
        ];

        !empty($request->kategori_surat_id) ? $preload['kategori_surat_id'] = $request->kategori_surat_id : '';
        !empty($request->tgl_surat) ? $preload['tgl_surat'] = $request->tgl_surat : '';
        !empty($request->tipe_penerima_id) ? $preload['tipe_penerima_id'] = $request->tipe_penerima_id : '';
        !empty($request->status_surat_id) ? $preload['status_surat_id'] = $request->status_surat_id : '';

        if ($request->valid_surat_id != '' || $request->valid_surat_id == null) {
            $request->valid_surat_id == null ? $request->valid_surat_id = '0' : '';
            $preload['valid_surat_id'] = $request->valid_surat_id;
        }

        return view('ttdsk.index', compact('preload', 'user'));
    }

    public function getDataSurat(Request $request) {
        // return json_encode($request->all());
        $user = Auth::User();
        $columns = array(
            0 => 'no',
            1 => 'kategori_surat_id',
            2 => 'username_pembuat_surat',
            3 => 'tipe_penerima_id',
            4 => 'nomor_surat',
            5 => 'perihal_surat',
            6 => 'status_surat_id',
            7 => 'is_not_valid'
        );

        $msurat = MSurat::with(['pembuatSurat', 'kategori','tipePenerima','statusSurat']);

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        $msurat = $msurat->where(
            function ($query) use ($user, $request) {
                $query->where(function ($subquery) use ($user, $request) {
                    $subquery->where('kantorid', Auth::User()->kantorid)
                        ->when(($user->kantorid == 0 &&  $user->bidangid != null), function ($q) use ($user) {
                            $q->where(function ($q) use ($user) {
                                $q->where('bidangid', $user->bidangid);
                            });
                        })
                        ->orWhereExists(function ($q) use ($user) {
                            $q->select(DB::raw(1))
                                ->from('k_surat_pemaraf')
                                //->where('nip_pemaraf', $user->username)
                                ->where('nip_pemaraf', $user->nik)
                                ->whereRaw('k_surat_pemaraf.m_surat_id = k_m_data_surat.m_surat_id');
                        })
                        ->orWhere('nip_pembuat_surat', $user->nik)
                        ->orWhere('username_ttde', $user->username)
                        ->orWhere(function ($q) use ($user) {
                            $q->where(['nip_ttde' => $user->nik, 'sumber' => 'PNA']);
                        });

                    // ->orWhere('nip_ttde', $user->nik);
                });
                !empty($request->kategori_surat_id) ? $query->where('kategori_surat_id', $request->kategori_surat_id) : '';
                !empty($request->tgl_surat) ? $query->where('tgl_surat', $request->tgl_surat) : '';
                !empty($request->tipe_penerima_id) ? $query->where('tipe_penerima_id', $request->tipe_penerima_id) : '';
                !empty($request->status_surat_id) ? $query->where('status_surat_id', $request->status_surat_id) : '';
                !empty($request->id) ? $query->where('m_surat_id', $request->id) : '';
            }
        );

        if (!empty($request->input('search.value'))) {
            $search = strtolower($request->input('search.value'));
            $msurat = $msurat->where(
                function ($query) use ($search) {
                    $query->orWhereRaw('lower(nomor_surat) LIKE (?)', "{$search}%")
                          ->orWhereRaw('lower(username_pembuat_surat) LIKE (?)', "{$search}%")
                          ->orWhereRaw('lower(perihal_surat) LIKE (?)', "%{$search}%")
                          ->orWhereRaw('lower(nip_ttde) LIKE (?)', "{$search}%")
                          ->orWhereRaw('lower(nama_ttde) LIKE (?)', "%{$search}%");
                }
            );
        }

        if (!empty($request->kategori_surat_id)) {
            $msurat = $msurat->where('kategori_surat_id', $request->kategori_surat_id);
        }

        if (!empty($request->tgl_surat)) {
            $msurat = $msurat->whereRaw('TO_DATE(tgl_surat) = (?)', "{$request->tgl_surat}");
        }

        if (!empty($request->tipe_penerima_id)) {
            $msurat = $msurat->where('tipe_penerima_id', $request->tipe_penerima_id);
        }

        if (!empty($request->status_surat_id)) {
            $msurat = $msurat->where('status_surat_id', $request->status_surat_id);
        }



        // !empty($request->kategori_surat_id) ? $preload['kategori_surat_id'] = $request->kategori_surat_id : '';
        // !empty($request->tgl_surat) ? $preload['tgl_surat'] = $request->tgl_surat : '';
        // !empty($request->tipe_penerima_id) ? $preload['tipe_penerima_id'] = $request->tipe_penerima_id : '';
        // !empty($request->status_surat_id) ? $preload['status_surat_id'] = $request->status_surat_id : '';

        if ($request->valid_surat_id != '' || $request->valid_surat_id == null) {
            $request->valid_surat_id == null ? $request->valid_surat_id = '0' : '';
            $msurat = $msurat->where('is_not_valid', $request->valid_surat_id);
            // $preload['valid_surat_id'] = $request->valid_surat_id;
        }
        $total_surat = $msurat->count();
        if ($user->isKaUnit() == true) {
            $msurat->orderBy(DB::raw("CASE WHEN status_surat_id = '3' THEN 1 ELSE 2 END"))->orderBy('tgl_rekam', 'desc');
        }else{
            $msurat->orderBy('tgl_rekam', 'desc')->orderBy($order, $dir);
        }
        $msurat->offset($start)->limit($limit);
        $list_surat = $msurat->get();

        if (!empty($list_surat)) {
            foreach ($list_surat as $surat) {
                $action = '<a href="javascript:void(0);" title="Detail Surat" onclick="detail_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-th-list"></i></a>';

                if ((in_array($surat->status_surat_id, [1, 2, 4])) && ($user->nik == $surat->nip_pembuat_surat)) {
                    $action .= '&nbsp;<a href="'.url('petugas/ttdsk/edit/' . $surat->m_surat_id).'" title="Edit Surat"><i class="glyphicon glyphicon-edit"></i></a>
                    &nbsp;<a href="javascript:void(0);" title="Hapus Surat" onclick="hapus_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-trash"></i></a>';
                }

                if (($surat->status_surat_id == 1) && (in_array($user->username, $surat->pemarafSerta->pluck('username_pemaraf')->toArray()) && belum_paraf($user->username, $surat->m_surat_id))) {
                    $action .= '&nbsp;<a href="javascript:void(0);" title="Paraf Surat" onclick="paraf_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-ok"></i></a>
                    &nbsp;<a href="javascript:void(0);" title="Reject Surat" onclick="reject_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-remove"></i></a>';
                }

                if ($surat->nip_ttde == $user->nik && $surat->status_surat_id == 3) {
                    $action .= '<a href="javascript:void(0);" title="Tanda Tangani Surat" onclick="ttde_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-ok-sign"></i></a>
                    &nbsp;<a href="javascript:void(0);" title="Reject Surat" onclick="reject_ttde_surat(`'.$surat->m_surat_id.'`)"><i class="glyphicon glyphicon-remove-sign"></i></a>';
                }

                if ($surat->status_surat_id == 5) {
                    $action .= '&nbsp;<a href="javascript:void(0);" title="Update Penerima Surat" onclick="open_modal_update_penerima_surat(`'. $surat->m_surat_id.'`)"><i class="glyphicon glyphicon-envelope"></i></a>';
                }

                $surat->action = $action;
                # code...
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($total_surat),
            "recordsFiltered" => intval($total_surat),
            "data" => $list_surat,
        );
        echo json_encode($json_data);
    }

    public function create()
    {
        return view('ttdsk.create');
    }

    public function list_nopd($jenis_pajak_id, $nop_selected = null)
    {
        $user = Auth::User();
        //echo $jenis_pajak_id;
        $nopd = [];
        $list_nopd = '<option value="">--Pilih NOPD--</option>';
        if ($jenis_pajak_id == '04') {
            if ($user->kantorid == 0) {
                $nopd = RefPAT::groupBy('nopd')->pluck('nopd')->toArray();
            } else {
                $nopd = RefPAT::where('unit_id', $user->kantor->kodeunit_pat)->groupBy('nopd')->pluck('nopd')->toArray();
            }
        } else if ($jenis_pajak_id == 13) {
            // echo $user->kantorid;
            // echo "<br>". $jenis_pajak_id;
            if ($user->kantorid == 0) {
                $nopd = RefPBB::groupBy('nop')->pluck('nop')->toArray();
            } else {
                // echo $user->kantor->kd_dati2 ."--". $user->kantor->kd_kecamatan;
                $nopd = RefPBB::where('kd_dati2', $user->kantor->kd_dati2)->where('kd_kecamatan', $user->kantor->kd_kecamatan)->groupBy('nop')->pluck('nop')->toArray();
                // print_r($nopd);
                // $nopd1 = RefPBB::where('kd_dati2', $user->kantor->kd_dati2)->where('kd_kecamatan', $user->kantor->kd_kecamatan)->groupBy('nop')->pluck('nop')->toSql();
                // var_dump($nopd1);
            }
        } else if ($jenis_pajak_id == '08') {
            if ($user->kantorid == 0) {
                $nopd = RefReklame::groupBy('nopd')->pluck('nopd')->toArray();
            } else {
                $nopd = RefReklame::where('unit_kewenangan', $user->kantor->unit_kewenangan_reklame)->groupBy('nopd')->pluck('nopd')->toArray();
                //$anjir = RefReklame::where('unit_kewenangan', $user->kantor->unit_kewenangan_reklame)->groupBy('nopd')->pluck('nopd')->toSql();
                //  return "ganteng";die();
            }
        } else if (in_array($jenis_pajak_id, ['05', '06', '07', '09', '10'])) {
            $kdjenispajak = convertJenisPajak($jenis_pajak_id);
            if ($user->kantorid == 0) {
                $nopd = RefSP2D::where('kdjenispajak', $kdjenispajak)->groupBy('nop')->pluck('nop')->toArray();
            } else {
                $nopd = RefSP2D::where('kdjenispajak', $kdjenispajak)->where('kodeunit', $user->kantor->kodeunit_sp2d)->groupBy('nop')->pluck('nop')->toArray();
            }
        } else if ($jenis_pajak_id == '11') {
            if ($user->kantorid == 0) {
                $nopd = TcBPHTB::groupBy('nopd')->pluck('nopd')->toArray();
            } else {
                $nopd = TcBPHTB::where('kd_uppd', $user->kantor->kodeunit_bphtb)->groupBy('nopd')->pluck('nopd')->toArray();
            }
        }
        if (count($nopd) > 0) {
            foreach ($nopd as $nop) {
                $selected = (!empty($nop_selected) && $nop_selected == $nop) ? ' selected' : '';
                $list_nopd .= '<option value="' . $nop . '"' . $selected . '>' . $nop . '</option>';
            }
        }
        return $list_nopd;
    }

    protected function list_ketetapan($jenis_pajak_id, $nopd, $nomor_ketetapan = null)
    {
        $ketetapan = '<option value="">--Pilih No Ketetapan--</option>';
        if ($jenis_pajak_id == '04') {
            $ketetapans = TcPAT::where('nopd', $nopd)->pluck('nomor_skpd')->toArray();
        } else if ($jenis_pajak_id == '14') {
            $ketetapans = BillPBB::where('nop', $nopd)->pluck('kode')->toArray();
        } else if ($jenis_pajak_id == '08') {
            $ketetapans = TcReklame::where('nopd', $nopd)->pluck('no_ketetapan')->toArray();
        } else if (in_array($jenis_pajak_id, ['05', '06', '07', '09', '10'])) {
            $ketetapans = BillSP2D::where('kodeobjek', $nopd)->pluck('kode')->toArray();
        } else if ($jenis_pajak_id == '11') {
            $ketetapans = TcBPHTB::where('nopd', $nopd)->pluck('no_ketetapan')->toArray();
        }
        if (isset($ketetapans)) {
            foreach ($ketetapans as $no_ketetapan) {
                $selected = (!empty($nomor_ketetapan) && $nomor_ketetapan == $no_ketetapan) ? ' selected' : '';
                $ketetapan .= '<option value"' . $no_ketetapan . '"' . $selected . '>' . $no_ketetapan . '</option>';
            }
        }
        return $ketetapan;
    }

    protected function nilai_ketetapan(Request $request)
    {
        $nilai = '';
        if ($request->jenispajak == '04') {
            $nilai = TcPAT::where('nomor_skpd', $request->ketetapan)->first()->nilai_tunggakan;
        } else if ($request->jenispajak == '14') {
            $nilai = BillPBB::where('kode', $request->ketetapan)->first()->piutang_pokok;
        } else if ($request->jenispajak == '08') {
            $nilai = TcReklame::where('no_ketetapan', $request->ketetapan)->first()->nilai_tunggakan;
        } else if (in_array($jenis_pajak_id, ['05', '06', '07', '09', '10'])) {
            $bill = BillSP2D::where('kode', $request->ketetapan)->first();
            $nilai = $bill->pokok + $bill->kenaikan + $bill->bunga + $bill->denda;
        } else if ($request->jenispajak == '11') {
            $nilai = TcBPHTB::where('no_ketetapan', $request->ketetapan)->first()->nilai_tunggakan;
        }
        return $nilai;
    }

    public function pemilik_nopd(Request $request)
    {
        $data['nama'] = '';
        $data['alamat'] = '';
        $data['npwpd'] = '';
        $data['ketetapan'] = $this->list_ketetapan($request->jenispajak, $request->nopd);
        if ($request->jenispajak == 4) {
            $nopd = RefPAT::where('nopd', $request->nopd)->first();
            if ($nopd) {
                $data['nama'] = $nopd->nama_wp;
                $data['alamat'] = $nopd->alamat_op;
                $data['npwpd'] = $nopd->npwpd;
            }
        } else if ($request->jenispajak == 13) {
            $nopd = RefPBB::where('nop', $request->nopd)->first();
            if ($nopd) {
                $data['nama'] = $nopd->nama_wp;
                $data['alamat'] = $nopd->jalan_wp;
                $data['npwpd'] = $nopd->npwp;
            }
        } else if ($request->jenispajak == 8) {
            $nopd = RefReklame::where('nopd', $request->nopd)->first();
            if ($nopd) {
                $data['nama'] = $nopd->pemilik;
                $data['alamat'] = $nopd->alamat_pemilik;
                $data['npwpd'] = $nopd->npwpd;
            }
            // } else if (in_array($request->jenispajak, [5, 6, 7, 10, 9])) {
        } else if (in_array($request->jenispajak, ['05', '06', '07', '10', '09'])) {
            $nopd = RefSP2D::where('nop', $request->nopd)->first();
            if ($nopd) {
                $data['nama'] = $nopd->nama_wp;
                $data['alamat'] = $nopd->alamat_wp;
                $data['npwpd'] = $nopd->npwp;
            }
        } else if ($request->jenispajak == 11) {
            $nopd = TcBPHTB::where('nopd', $request->nopd)->first();
            if ($nopd) {
                $data['nama'] = $nopd->nama_wp;
                $data['alamat'] = $nopd->alamat_op;
            }
        }
        return json_encode($data);
    }

    public function add(Request $request)
    {
        $document_path = '';
        try {
            $rules = [
                "ka_unit" => "required",
                "nomor_surat" => "required",
                "tgl_surat" => "required",
                "kategori_penerima" => ["required", Rule::in([1, 2])],
                "perihal_surat" => "required",
                "pemaraf" => "required|array|min:1",
                "pemaraf.*.nama" => "required|string|max:100",
                "pemaraf.*.username" => "required|string|max:25",
                "penerima" => "required|array|min:1",
                "penerima.*.nama" => "required|string|max:100",
                "penerima.*.alamat" => "required|string|max:1000",
                'file_surat' => 'required|mimes:pdf',
                "posisi_ttd" => 'required|numeric'
            ];

            $attributes = [
                "ka_unit" => "KA Unit",
                "pemaraf.*.nama" => "Nama Pemaraf",
                "pemaraf.*.username" => "Username Pemaraf",
                "penerima.*.nama" => "Nama Penerima",
                "penerima.*.alamat" => "Alamat Penerima",
                "kategori_surat_wp" => "Kategori Surat",
                "jenis_pajak_id" => "Jenis Pajak"
            ];

            $validator = Validator::make($request->all(), $rules, [], $attributes);
            $validator->sometimes(['jenis_pajak_id', 'kategori_surat_wp'], ["required"], function ($input) {
                return $input->kategori_penerima == 1;
            });
            $validator->sometimes(['kategori_surat'], ["required"], function ($input) {
                return $input->kategori_penerima == 2;
            });

            if ($validator->fails()) {
                return redirect('petugas/ttdsk/create')
                    ->withErrors($validator)->withInput();
            }

            DB::beginTransaction();
            $user = Auth::User();
            $datetime = date('dmYHis');
            $ka_unit = Petugas::where('username', $request->ka_unit)->first();
            //$ka_unit = Petugas::where('nik', $request->ka_unit)->first();

            $msurat = new MSurat;
            $msurat->username_pembuat_surat = $user->username;
            $msurat->nip_pembuat_surat = $user->nik;
            $msurat->kantorid = $user->kantorid;
            if (!empty($request->kategori_surat_wp)) {
                $msurat->kategori_surat_id = $request->kategori_surat_wp;
                $key = $request->kategori_surat_wp;
            } else {
                $msurat->kategori_surat_id = $request->kategori_surat;
                $key = $request->kategori_surat;
            }
            // echo    $msurat->kategori_surat_id; die;
            // $msurat->nomor_surat = preg_replace('/[^A-Za-z0-9_-]/', '', $request->nomor_surat);
            $msurat->nomor_surat = $request->nomor_surat;
            $msurat->tgl_surat = $request->tgl_surat;
            $msurat->perihal_surat = $request->perihal_surat;
            $msurat->tipe_penerima_id = $request->kategori_penerima;
            $msurat->username_ttde = $ka_unit->username;
            $msurat->nip_ttde = $ka_unit->nik;
            $msurat->nama_ttde = $ka_unit->nama;
            $msurat->jenis_pajakid = $request->jenis_pajak_id;
            $msurat->jabatan_ttde = $ka_unit->petugas_role->keterangan;
            $msurat->status_surat_id = 0; // Handler event observer update default value 0
            $msurat->posisi_ttd = $request->posisi_ttd;
            $msurat->bidangid = $user->bidangid;
            $kategoriSurat = get_kategorisurat($key);
            if ($request->hasFile('file_surat')) {
                $file_surat = $request->file('file_surat');

                $pajakonlinefiles = config('bprd.pajakonlinefiles');
                // $destination = dirname(base_path(), 1).'/monitoringfiles/suratkeluar';
                //$pajakonlinefiles = dirname(base_path(), 1).'/pajakonlinefiles';
                $destination = $pajakonlinefiles . '/SURATKELUAR/' . $msurat->nip_ttde . '/' . $kategoriSurat->keterangan_kategori . '/';
                // echo $destination;
                $filename = 'EDokumen_Bapenda_' . preg_replace('/[^A-Za-z0-9_-]/', '', $msurat->nomor_surat) . '_' . date('dmyhis') . '.' . $file_surat->getClientOriginalExtension();
                if ($file_surat->isValid()) {
                    $file_surat->move($destination, $filename);
                    $document_path = $destination . $filename;
                    $pdf = new FPDI();
                    $pdf->setSourceFile($destination . $filename);
                    //Restu : 2021-11-03 Validate PDF Version
                    // if ($this->pdfVersion($destination.$filename) > '1.5') {
                    //     unlink($destination.$filename);
                    //     return back()
                    //         ->withErrors(['Versi pdf tidak didukung, gunakan versi pdf 1.5!'])->withInput();
                    // }
                    $msurat->file_path = $destination . $filename;
                    $msurat->nama_file = $filename;
                    //  die();
                }
            }



            if ($berhasil = $msurat->save()) {
                foreach ($request->penerima as $input_penerima) {
                    $penerima = new Penerima;
                    $penerima->m_surat_id = $msurat->m_surat_id;
                    $penerima->nama_kepada = $input_penerima['nama'];
                    $penerima->alamat_kepada = $input_penerima['alamat'];
                    $berhasil = $berhasil && $penerima->save();
                }

                foreach ($request->pemaraf as $input_pemaraf) {
                    $par = Petugas::where('username', $input_pemaraf['username'])->first();
                    $pemaraf = new Pemaraf;
                    $pemaraf->m_surat_id = $msurat->m_surat_id;
                    $pemaraf->nip_pemaraf = $par->nik;
                    $pemaraf->nama_pemaraf = $input_pemaraf['nama'];
                    $pemaraf->username_pemaraf = $par->username;
                    $berhasil = $berhasil && $pemaraf->save();
                    //$par = Petugas::where('username', $input_pemaraf['nip'])->first();
                }
                $msurat->status_surat_id = 1; //to handle update method send email
                $berhasil = $berhasil && $msurat->save();
            }

            if ($berhasil) {
                DB::commit();
                session()->flash('success', 'Data Surat berhasil ditambahkan.');
                return redirect('petugas/ttdsk');
            } else {
                throw ("Data Surat gagal ditambahkan");
            }
        } catch (Exception $error) {
            DB::rollBack();

            if (strpos($error->getMessage(), 'compression technique') !== false) {
                unlink($document_path);
                // session()->flash('error', 'File PDF yang anda sertakan tidak didukung aplikasi ini, silahkan gunakan konversi PDF menggunakan Microsoft Word');
                return redirect('petugas/ttdsk/create')
                    ->withErrors(['File PDF yang anda sertakan tidak didukung aplikasi ini, silahkan gunakan konversi PDF menggunakan Microsoft Word'])->withInput();
            } else {
                Log::error('TTD Surat Keluar ', [$error->getMessage(), $request->all()]);
                session()->flash('error', 'Data Surat gagal ditambahkan.');
                return redirect('petugas/ttdsk');
            }
        }
    }

    public function detail(Request $request)
    {
        $surat = MSurat::findOrFail($request->id);
        $surat->kategori_surat = $surat->kategori->keterangan_kategori;
        $surat->penerima_tipe = $surat->tipePenerima->keterangan_penerima;
        // $surat->file_surat = '<a href="'.url('files/suratkeluar/'.$surat->nama_file).'" target="_blank">'.$surat->nama_file.'</a>';

        // $surat->file_surat = (str_contains($surat->file_path, 'HCP://')) ? '<a href="' . url('petugas/ttdsk/get_file_hcp/' .  $surat->nama_file) . '" target="_blank">' . $surat->nama_file . '</a>' : "<a href='https://bprd.jakarta.go.id/api/pdf/suratkeluar/$surat->nip_ttde/$surat->kategori_surat/$surat->nama_file' target='_blank'>$surat->nama_file</a>";

        $nama_surat = (str_contains($surat->file_path, 'pajakonlinefiles')) ? str_replace('/pajakonlinefiles', '', $surat->file_path) : $surat->file_path  ;
        $surat->file_surat = (str_contains($surat->file_path, 'HCP://')) ? '<a href="' . url('petugas/ttdsk/get_file_hcp/' .  $surat->nama_file) . '" target="_blank">' . $surat->nama_file . '</a>' : "<a href='https://bprd.jakarta.go.id/api/pdf/$nama_surat' target='_blank'>$surat->nama_file</a>";


        // $surat->file_surat = (strpos($surat->nama_file, 'HCP://') !== false);


        $surat->jenis_pajak = $surat->dSurat ? $surat->dSurat->jenisPajak->jenispajak : '';
        $surat->nopd = $surat->dSurat ? $surat->dSurat->nopd : '';
        $surat->npwpd = $surat->dSurat ? $surat->dSurat->npwpd : '';
        $surat->nomor_ketetapan = $surat->dSurat ? $surat->dSurat->nomor_ketetapan : '';
        $surat->nilai_ketetapan = $surat->dSurat ? $surat->dSurat->nilai_ketetapan : '';
        $surat->penerima = '<tr><th>Nama Penerima</th><th>Alamat Penerima</th></tr>';
        foreach ($surat->penerimaSurat as $penerima) {
            $surat->penerima .= '<tr><td>' . $penerima->nama_kepada . '</td><td>' . $penerima->alamat_kepada . '</td></tr>';
        }
        $surat->pemaraf = '<tr><th>NIP Pemaraf</th><th>Nama Pemaraf</th><th>Paraf</th></tr>';
        foreach ($surat->pemarafSerta as $pemaraf) {
            $status_paraf = $pemaraf->status_paraf != null ? status_paraf($pemaraf->status_paraf) : '';
            $tgl_paraf = $pemaraf->status_paraf == 1 ? $pemaraf->tgl_paraf : '';
            $surat->pemaraf .= '<tr><td>' . $pemaraf->nip_pemaraf . '</td><td>' . $pemaraf->nama_pemaraf . '</td><td>' . $status_paraf . ' ' . $tgl_paraf . '</td></tr>';
        }
        $surat->status_surat = $surat->status_surat_id == 4 ? $surat->statusSurat->nama_status . ' pada ' . $surat->tgl_reject : ($surat->status_surat_id == 5 ? $surat->statusSurat->nama_status . ' pada ' . $surat->tgl_approve : $surat->statusSurat->nama_status);
        $surat->is_not_valid == '0' ? $surat->status_valid .=  '<span class="btn-success waves-effect" style="padding: 0 3px 0 3px">Valid</span>' : $surat->status_valid .= '<span class="btn-danger waves-effect" style="padding: 0 3px 0 3px">Tidak Valid</span>';
        $surat->m_surat_id_reject =  $surat->dreject ? $surat->dreject->m_surat_id : '';
        return json_encode($surat);
    }


    public function detail_penerima(Request $request)
    {
        $penerima = Penerima::where('M_SURAT_ID', $request->id);
        $list_penerima = $penerima->get();
        $callback = array(
            "draw" => 1,
            "recordsTotal"    => 5,        // total number of records
            "recordsFiltered" => 1,    // total number of records after searching, if there is no searching then totalFiltered = totalData

            'data' => $list_penerima
        );
        echo json_encode($callback);
    }

    public function add_penerima(Request $request)
    {
        // var_dump($_POST);
        // var_dump($request);
        // die;
        $penerima = Penerima::find($request->id_surat);
        $penerima->nama_penerima = $request->nama_penerima;
        $penerima->no_telp_penerima = $request->telp_penerima;
        $penerima->status = $request->status_surat;
        if ($penerima->save()) {
            return redirect('petugas/ttdsk');
        } else {
            echo "error";
        }
    }

    public function edit($surat_id)
    {
        $surat = MSurat::findOrFail($surat_id);
        $list_nopd = '<option value="">--Pilih NOPD--</option>';
        $list_ketetapan = '<option value="">--Pilih No Ketetapan--</option>';
        $jenis_pajak_id = '';
        $nilai_ketetapan = '';
        $nomor_ketetapan = '';
        $npwpd = '';
        $masa_pajak = '';
        $tahun_pajak = '';

        $kategori_surat = $surat->kategori->keterangan_kategori;
        $file_path = "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$surat->nip_ttde/$kategori_surat/$surat->nama_file";
        if ($surat->tipe_penerima_id == 1) {
            //   $jenis_pajak_id = $surat->dSurat->jenis_pajak_id;
            //  $nilai_ketetapan = $surat->dSurat->nilai_ketetapan;
            //  $nopd = $surat->dSurat->nopd;
            //  $npwpd = $surat->dSurat->npwpd;
            //  $masa_pajak = $surat->dSurat->masa_pajak;
            //  $tahun_pajak = $surat->dSurat->tahun_pajak;
            //  $nomor_ketetapan = $surat->dSurat->nomor_ketetapan;
            // $list_nopd = !empty($jenis_pajak_id) ? $this->list_nopd($jenis_pajak_id, $nopd) : '';
            // $list_ketetapan = !empty($nopd) ? $this->list_ketetapan($jenis_pajak_id, $nopd, $nomor_ketetapan) : '';
        }
        return view('ttdsk.edit', compact('surat', 'file_path'));
    }

    public function update(Request $request, $surat_id)
    {
        DB::beginTransaction();
        $user = Auth::User();
        $ka_unit = Petugas::where('username', $request->ka_unit)->first();
        $msurat = MSurat::findOrFail($surat_id);

        $msurat->nip_pembuat_surat = $user->nik;
        $msurat->status_surat_id = 1;
        $msurat->username_edit = $user->username;
        $msurat->nip_edit = $user->nik;
        $msurat->tgl_edit = date('Y-m-d H:i:s');
        if ($request->hasFile('file_surat')) {
            $file_surat = $request->file('file_surat');
            // $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // // $destination = dirname(base_path(), 1).'/monitoringfiles/suratkeluar';
            // $destination = $pajakonlinefiles.'/suratkeluar';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            // $destination = dirname(base_path(), 1).'/monitoringfiles/suratkeluar';
            $key = $msurat->kategori_surat_id;
            $kategoriSurat = get_kategorisurat($key);
            $destination = $pajakonlinefiles . '/SURATKELUAR/' . $msurat->nip_ttde . '/' . $kategoriSurat->keterangan_kategori . '/';
            $filename = 'EDokumen_Bapenda_' . preg_replace('/[^A-Za-z0-9_-]/', '', $msurat->nomor_surat) . '_' . date('dmyhis') . '.' . $file_surat->getClientOriginalExtension();
            if ($file_surat->isValid()) {
                $file_surat->move($destination, $filename);
                $msurat->file_path = $destination . $filename;
                $msurat->nama_file = $filename;
            }
        }
        if ($msurat->save()) {
            DB::commit();
            $pemaraf = Pemaraf::where('m_surat_id', $request->id)->update(['status_paraf' => NULL]);
            session()->flash('success', 'Data Surat berhasil diperbaharui.');
            return redirect('petugas/ttdsk');
        } else {
            DB::rollback();
            session()->flash('error', 'Data Surat gagal diperbaharui.');
            return redirect('petugas/ttdsk');
        }
    }

    public function paraf_surat(Request $request)
    {
        $user = Auth::User();
        $pemaraf = Pemaraf::where('username_pemaraf', $user->username)->where('m_surat_id', $request->id)->first();
        $return = [
            'success' => false,
            'message' => 'Surat Gagal diparaf'
        ];
        if ($pemaraf) {
            $pemaraf->tgl_paraf = date('Y-m-d H:i:s');
            $pemaraf->status_paraf = 1;
            if ($pemaraf->save()) {
                $check = Pemaraf::where('m_surat_id', $request->id)->whereNull('status_paraf')->count();
                if ($check == 0) {
                    $surat = MSurat::findOrFail($request->id);
                    $surat->status_surat_id = 3;
                    $surat->save();
                }
                $return = [
                    'success' => true,
                    'message' => 'Surat Berhasil diparaf'
                ];
            }
        }
        return json_encode($return);
    }

    public function reject_surat(Request $request)
    {
        $user = Auth::User();
        $pemaraf = Pemaraf::where('username_pemaraf', $user->username)->where('m_surat_id', $request->id)->first();
        $return = [
            'success' => false,
            'message' => 'Surat Gagal ditolak'
        ];
        if ($pemaraf) {
            $pemaraf->tgl_reject = date('Y-m-d H:i:s');
            $pemaraf->status_paraf = NULL;
            if ($pemaraf->save()) {
                $rejector = new Rejector;
                $rejector->m_surat_id = $request->id;
                $rejector->username_rejector = $user->username;
                $rejector->nama_rejector = $user->nama;
                $rejector->tgl_reject = $pemaraf->tgl_reject;
                $rejector->keterangan_reject = $request->keterangan;

                if ($rejector->save()) {
                    $surat = MSurat::findOrFail($request->id);
                    $surat->status_surat_id = 2;
                    $surat->keterangan = $request->keterangan;
                    if ($surat->save()) {
                        $return = [
                            'success' => true,
                            'message' => 'Surat Berhasil ditolak'
                        ];
                    }
                }
            }
        }
        return json_encode($return);
    }

    public function hapus_surat(Request $request)
    {
        $user = Auth::User();
        $return = [
            'success' => false,
            'message' => 'Surat Gagal dihapus'
        ];
        $surat = MSurat::where('nip_pembuat_surat', $user->nik)->where('m_surat_id', $request->id)->first();
        if ($surat) {
            DB::beginTransaction();
            $pemarafs = Pemaraf::where('m_surat_id', $request->id)->get();
            if ($pemarafs) {
                foreach ($pemarafs as $pemaraf) {
                    if (PemarafHistory::create($pemaraf->toArray())) {
                        $pemaraf->delete();
                    }
                }
            }
            $penerimas = Penerima::where('m_surat_id', $request->id)->get();
            if ($penerimas) {
                foreach ($penerimas as $penerima) {
                    if (PenerimaHistory::create($penerima->toArray())) {
                        $penerima->delete();
                    }
                }
            }

            $rejectors = Rejector::where('m_surat_id', $request->id)->get();
            if ($rejectors) {
                foreach ($rejectors as $rejector) {
                    if (RejectorHistory::create($rejector->toArray())) {
                        $rejector->delete();
                    }
                }
            }

            if (MSuratHistory::create($surat->toArray())) {
                if ($surat->delete()) {
                    $return = [
                        'success' => true,
                        'message' => 'Surat Berhasil dihapus'
                    ];
                    DB::commit();
                } else {
                    DB::rollback();
                }
            } else {
                DB::rollback();
            }
        }
        return json_encode($return);
    }


    public function detail_rejector(Request $request)
    {
        $return = [
            'success' => false,
            'message' => 'Detail rejector tidak ada'
        ];
        $rejector = Rejector::where('m_surat_id', $request->id)->orderBy('tgl_reject', 'DESC')->get();

        if ($rejector) {
            $return = json_encode($rejector->toArray());
        }

        return $return;
    }

    private function reject_ttde_surat_id(Request $request, $user, $id)
    {
        try {
            $return = [
                'success' => false,
                'message' => 'Surat Gagal ditolak'
            ];
            $surat = MSurat::where('username_ttde', $user->username)->where('m_surat_id', $id)->first();

            if ($surat) {
                $surat->status_surat_id = 4;
                $surat->tgl_reject = date('Y-m-d H:i:s');
                $surat->keterangan = $request->keterangan;
                if ($surat->save()) {
                    $rejector = new Rejector;
                    $rejector->m_surat_id = $request->id;
                    $rejector->username_rejector = $user->username;
                    $rejector->nama_rejector = $user->nama;
                    $rejector->tgl_reject = $surat->tgl_reject;
                    $rejector->keterangan_reject = $surat->keterangan;

                    if ($rejector->save()) {
                        $return = [
                            'success' => true,
                            'message' => 'Surat Berhasil ditolak'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            $return['success'] = false;
            $return['message'] = $e->getMessage();
        }

        return $return;
    }

    public function reject_ttde_surat(Request $request)
    {
        $user = Auth::User();
        // return json_encode($request->all());
        return json_encode($this->reject_ttde_surat_id($request, $user, $request->id));
    }

    public function reject_ttde_surat_bulk(Request $request)
    {
        $user = Auth::User();
        $return = [
            'success' => false,
            'message' => 'Surat Gagal ditolak'
        ];
        foreach ($request->data as $id) {
            $return = $this->reject_ttde_surat_id($request, $user, $id);
        }

        return json_encode($return);
    }

    public function send_email_pbb($nopel){
        $cekpelayanan = DB::select("SELECT  A.NOPEL_PBB,
        A.NTPD,
        C.SSPD_INPUT,
        (CASE WHEN SSPD_INPUT = 'WP' THEN D.NAMA ELSE E.NAMA END) NAMA_USER,
        (CASE WHEN SSPD_INPUT = 'WP' THEN D.ALAMATEMAIL ELSE E.ALAMATEMAIL END) EMAIL_USER
        FROM    BPHTB_TBL_EBPHTB_PELAYANAN_PBB_MAPPING A
        INNER JOIN BPHTB_TBL_DAT_OBJEK_BPHTB B
              ON B.NTPD = A.NTPD
        INNER JOIN TMP_DAT_SSPD_BPHTB C
              ON C.ID_NOPD = B.ID_NOPD
        LEFT JOIN TBL_M_USER D
              ON D.NIK_NPWP_NOKEHAKIMAN = C.NIK_WP
        LEFT JOIN TBL_M_USER_PPAT E
              ON E.NIK = C.NIK_PPAT
        WHERE   A.NOPEL_PBB = '$nopel'");

        if(empty($cekpelayanan)){
            $permohonan = MPermohonanPelayanan::where('nopel_sync', $nopel)->first();
            if (!empty($permohonan)){
                if($permohonan->jenis_user == 'PPAT'){
                    $wajibPajak = DB::table('tbl_m_user_ppat')->where('userid', $permohonan->user_id_ppat)->first();
                } else {
                    $wajibPajak = DB::table('tbl_m_user')->where('userid', $permohonan->m_user_id)->first();
                }
                $jpermohonan = RefJenisPelayananCT::where('id_jns_pelayanan', $permohonan->id_jenis_pelayanan)->first();
                $jnspermohonan = $jpermohonan->nama;
                $path_dokumen_sk = str_replace('/pajakonlinefiles','', $permohonan->path_dokumen_sk);
                $nama_dokumen_sk = $permohonan->nama_dokumen_sk;
                $m_permohonan_id = $permohonan->m_permohonan_id;
                $no_pelayanan = $permohonan->no_pelayanan;
                try {
                    Mail::to($wajibPajak->alamatemail)->send(new SKPBBSend($nopel, $jnspermohonan, $nama_dokumen_sk, $path_dokumen_sk, $m_permohonan_id, $no_pelayanan, $wajibPajak->alamatemail));

                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = $permohonan->id_jenis_pajak;
                    $logEmail->keterangan = 'Email Berhasil Dikirim';
                    $logEmail->email = $wajibPajak->alamatemail;
                    $logEmail->status = 200;
                    $logEmail->id_jenis_pelayanan = $permohonan->id_jenis_pelayanan;
                    $logEmail->id_pelayanan = $m_permohonan_id;
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();
                } catch (\Exception $e) {
                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = $permohonan->id_jenis_pajak;
                    $logEmail->keterangan = 'Email Gagal Dikirim';
                    $logEmail->email = $wajibPajak->alamatemail;
                    $logEmail->status = 400;
                    $logEmail->id_jenis_pelayanan = $permohonan->id_jenis_pelayanan;
                    $logEmail->id_pelayanan = $m_permohonan_id;
                    $logEmail->message = $e->getMessage();
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();
                }
            }
        } else {
            $surat = MSurat::where('nopel_sync', $nopel)->first();
            if(!empty($surat)){
                $jnspermohonan = 'SK Mutasi PBB';
                $nama_dokumen_sk = $surat->nama_file;
                $path_dokumen_sk = $surat->file_path;
                $m_permohonan_id = $surat->m_surat_id;
                $no_pelayanan = $surat->nopel_sync;

                try{
                    Mail::to($cekpelayanan[0]->email_user)->send(new SKPBBSend($nopel, $jnspermohonan, $nama_dokumen_sk, $path_dokumen_sk, $m_permohonan_id, $no_pelayanan, $cekpelayanan[0]->email_user));

                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = 0;
                    $logEmail->keterangan = 'SK Mutasi PBB Email Berhasil Dikirim';
                    $logEmail->email = $email_user[0]->email_user;
                    $logEmail->status = 200;
                    $logEmail->id_jenis_pelayanan = 0;
                    $logEmail->id_pelayanan = '';
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();

                } catch (\Exception $e) {
                    $logEmail = new LogEmail();
                    $logEmail->id_jenis_pajak = 0;
                    $logEmail->keterangan = 'SK Mutasi PBB Email Gagal Dikirim';
                    $logEmail->email = $email_user[0]->email_user;
                    $logEmail->status = 400;
                    $logEmail->id_jenis_pelayanan = 0;
                    $logEmail->id_pelayanan = '';
                    $logEmail->message = $e->getMessage();
                    $logEmail->no_pelayanan = $no_pelayanan;
                    $logEmail->save();
                }

            }

        }
    }


    private function ttde_surat_id(Request $request, $user, $id)
    {
        $surat = MSurat::where('nip_ttde', $user->nik)->where('m_surat_id', $id)->first();

        try {
            $return = [
                'success' => false,
                'message' => 'Surat Gagal ditandatangani'
            ];

            // throw new Exception('Mohon maaf E-Sign sedang dinonaktifkan. Untuk Informasi Lebih Lanjut Hub. PUSDATIN');
            // return json_encode($surat);

            $kategori_surat = $surat->kategori->keterangan_kategori;
            $petugas = $user->userid;
            if ($surat) {
                // $file = public_path('uploads/documents/'.$surat->nama_file);

                if (str_contains($surat->file_path, 'HCP://')) {
                    Log::info('doc hcp loaded');
                    $hcp = new HCPHelper([
                        'base_url' => config('bprd.hcp.pajakonline.api_url'),
                        'username' => config('bprd.hcp.pajakonline.api_username'),
                        'password' => config('bprd.hcp.pajakonline.api_password'),
                        'path' => config('bprd.hcp.pajakonline.api_path')
                    ]);

                    $file_hcp = $hcp->getHCPFileGlobal(str_replace("HCP://", "", $surat->file_path));
                    $file = "SURATKELUAR/$surat->nip_ttde/$kategori_surat/" . $surat->nama_file;
                    // $file->move($destination_new, $surat->nama_file);
                    if (!is_dir("SURATKELUAR/$surat->nip_ttde/$kategori_surat/")) {
                        File::makeDirectory(public_path() . '/' . "SURATKELUAR/$surat->nip_ttde/$kategori_surat", 0777, true);
                        Log::info('set file to :'.public_path() . '/' . "SURATKELUAR/$surat->nip_ttde/$kategori_surat");
                    }

                    if (file_exists($file)) {
                        unlink($file);
                    }
                    $resp_put = file_put_contents($file, $file_hcp);
                    Log::info($resp_put);
                } else {
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    // $file = "$pajakonlinefiles/SURATKELUAR/$surat->nip_ttde/$kategori_surat/$surat->nama_file";

                    $nama_surat = (str_contains($surat->file_path, 'pajakonlinefiles')) ? str_replace('/pajakonlinefiles', '', $surat->file_path) : $surat->file_path;

                    $file = "$pajakonlinefiles/$nama_surat";

                }
                // return json_encode(fileowner($file));
                if (file_exists($file)) {
                    //   if ($this->pdfVersion($file) > 1.5) {
                    //     throw new \Exception('Versi pdf tidak didukung, gunakan versi pdf 1.5!');
                    //   }
                    // Create temp document in case sign document process fail, so the document can be reverted to original content before stamping process
                    if (!str_contains($surat->file_path, 'HCP://')) {
                        copy($file, $file . "bak");
                    }
                    // Stamp Document to include Electronic Sign Information
                    //$this->stampPDF($file, public_path() ."/Stamp_TTE_Template.pdf", $file, $surat->posisi_ttd);

                    // return json_encode($pdf);

                    // Sign Document
                    Log::info($surat);

                    if ($surat->jenis_pajakid == 8) {
                        Log::info('TTE SKPD Reklame NEW FORMAT');
                        $pdf = $this->stampReklamePDF($file, $file, $surat->posisi_ttd);

                        $pdf = $this->stampTextTTe($file, $file, $surat->posisi_ttd, $surat->nip_ttde);

                        // $status = $this->esign_reklame($request->passphrase, $file, $surat->nama_file, $surat->nip_ttde, $kategori_surat, $surat->posisi_ttd, $pdf, ((!str_contains($surat->file_path, 'HCP://')) ? false : true) );
                        $status = $this->esign_api_baru($request->passphrase, $file, $surat->nama_file, $surat->nip_ttde, $kategori_surat, $surat->posisi_ttd, $pdf, ((!str_contains($surat->file_path, 'HCP://')) ? false : true) );
                    }else{
                        // Log::info('TTE WITH STAMP');
                        $pdf = $this->stampPDF($file, $file, $surat->posisi_ttd);
                        $pdf = $this->stampTextTTe($file, $file, $surat->posisi_ttd, $surat->nip_ttde);
                        $status = $this->esign_api_baru($request->passphrase, $file, $surat->nama_file, $surat->nip_ttde, $kategori_surat, $surat->posisi_ttd, $pdf, ((!str_contains($surat->file_path, 'HCP://')) ? false : true) );
                    }
                    // $status = 'berhasil';
                    Log::info('TTD SURAT '.$surat->nomor_surat );
                    Log::info($status);

                    if ($status == 'berhasil') {
                        $nopel_sync=$surat->nopel_sync;
                        $nama_file=$surat->nama_file;
                        $path=$surat->file_path;
                        $tipe=(explode('.',$nama_file));
                        $filepath = substr($path, 0, (int) strrpos($path, $nama_file));
                        if (!empty($nopel_sync) && $nopel_sync != NULL){
                            $ceknopel = MPermohonanPelayanan::where('nopel_sync', $nopel_sync)->where('id_jenis_pelayanan', '14013')->first();
                            if (!empty($ceknopel)){
                                MPermohonanPelayanan::where('m_permohonan_id', $ceknopel->m_permohonan_id)
                                ->where('id_jenis_pelayanan', '14013')
                                ->update(['status_permohonan' => '6', 'nama_dokumen_sk' => $nama_file, 'path_dokumen_sk' => $filepath, 'file_type_sk' => $tipe[1]]);
                                $this->send_email_pbb($nopel_sync);
                            } else {
                                $this->send_email_pbb($nopel_sync);
                            }
                         }
                        $surat->tgl_approve = date('Y-m-d H:i:s');
                        $surat->status_surat_id = 5;
                        if ($surat->sumber == self::SUMBER_SURAT_PNA) {
                            $this->_ubahStatusPermohonanPna($petugas, $surat, self::STATUS_PERMOHONAN_PNA_DISETUJUI);
                            Log::info('$surat->m_surat_id: ' . $surat->m_surat_id);
                            //update nipinput & tglinput
                            $updatedIDPnaListPenerima = PNAListPenerima::where('m_surat_id', '=', $surat->m_surat_id)->pluck('idlist');
                            if (count($updatedIDPnaListPenerima)) {
                                Log::info('Updating PNA List Penerima with idlist in ' . json_encode($updatedIDPnaListPenerima) . ' set NIPINPUT: ' . $surat->nip_ttde . ' and TGLINPUT: ' . $surat->tgl_approve);
                                PNAListPenerima::whereIn('IDLIST', $updatedIDPnaListPenerima)->update(array('NIPINPUT' => $surat->nip_ttde, 'TGLINPUT' => $surat->tgl_approve));
                            }

                            //update nipupdate & tglupdate for invalid data (isvalid=N)
                            $updatedPLP = PNAListPenerima::where('m_surat_id', '=', $surat->m_surat_id)->get();
                            Log::info('updatedPLP: ' . json_encode($updatedPLP) . '| count: ' . count($updatedPLP));
                            if (count($updatedPLP)) {
                                foreach ($updatedPLP as $row) {
                                    $invalid = DB::table('PNA_LIST_PENERIMA')
                                        ->where('isvalid', '=', 'N')
                                        ->whereNull('tglupdate')
                                        ->whereNull('nipupdate')
                                        ->where(DB::raw('lower(namapna)'), 'like', '%' . strtolower($row->namapna) . '%')
                                        ->where(DB::raw('trim(upper(kdnegara))'), '=', trim(strtoupper($row->kdnegara)))
                                        ->first();
                                    Log::info('invalid: ' . json_encode($invalid));
                                    if ($invalid) {
                                        $inv = PNAListPenerima::find($invalid->idlist);
                                        if ($inv) {
                                            $inv->update(['tglupdate' => date('Y-m-d H:i:s'), 'nipupdate' => $surat->nip_ttde]);
                                            Log::info('changed tglupdate and nipupdate invalid data : ' . json_encode($inv));
                                        }
                                    }
                                }
                            }
                            Log::info("Update Surat", [$surat]);
                        }

                        if ($surat->sumber == self::SUMBER_SURAT_NJKB) {
                            Log::info("Update Surat NJKB nomor sk " . $surat->nomor_surat);
                            $this->_kirimNotifikasiNjkb($surat->nomor_surat);
                        }

                        if ($surat->sumber == 'PELUNASAN') {
                            $update_status_pelunasan = $this->updateStatusPelunasan($surat, 1);
                            if ($update_status_pelunasan != null) {
                                Log::info("Update Pelunasan", [$surat]);
                                Mail::to($update_status_pelunasan->email)->send(new SuratKeluar($surat->nomor_surat));
                            }
                        }

                        if ($surat->save()) {
                            $return['success'] = true;
                            $return['message'] = 'Surat berhasil ditandatangani';
                            //$return['signedfile'] = url('images/petugas/suratkeluar/'.pathinfo($file, PATHINFO_FILENAME) .' SIGNED.pdf');

                            //kirim email ke wp jika surat berhasil di ttd
                            if ($surat->sumber == 'SIMR' && $surat->kategori_surat_id == 8) {
                                $pelayananReklame = MasterPelayanan::join('tbl_m_user', 'tbl_master_pelayanan.entri_by', '=', 'tbl_m_user.nik_npwp_nokehakiman')->where([
                                    ['tbl_master_pelayanan.no_ketetapan_baru', '=', $surat->nomor_surat]
                                ])->first();

                                if (!empty($pelayananReklame)) {
                                    Log::info("Send mail sumber simr ");
                                    Log::info($pelayananReklame);
                                    $path_attachment = (str_contains($surat->file_path, 'HCP://')) ? url('dokumen/download/' . str_replace('HCP://', '', $surat->nama_file)) : url($surat->file_path);
                                    if (!empty($pelayananReklame->alamatemail)) {
                                        Mail::to($pelayananReklame->alamatemail)->send(new ReklameSkpdApproved($surat->nomor_surat, $path_attachment));
                                    }
                                }
                            }
                        }

                        if (!str_contains($surat->file_path, 'HCP://')) {
                            if (file_exists($file . "bak")) {
                                unlink($file . "bak"); // delete temp document
                            }
                        } else {
                            //upload kembali file HCP yg telah di TTE
                            $file_path = "suratkeluar/$surat->nip_ttde/$kategori_surat";

                            Log::info('File need to upload : '.$file);

                            $file_new = file_get_contents($file);
                            // Log::info('content file');
                            // Log::info($file_new);

                            $delete_hcp = $hcp->deleteHCPFileGlobal(str_replace("HCP://", "", $surat->file_path));
                            Log::info('delete HCP file '.$surat->file_path);
                            // dd($delete_hcp);
                            if ($delete_hcp['http_code'] == 200) {
                                if ($surat->sumber == 'SIMR' && $surat->kategori_surat_id == 8) {
                                    $upload_hcp = $hcp->uploadHCPFileGlobal($file_new, $surat->nama_file, $file_path, '08', true);
                                }else{
                                    $upload_hcp = $hcp->uploadHCPFileGlobal($file_new, $surat->nama_file, $file_path, $surat->kategori_surat_id, true);
                                }

                                if (!in_array($upload_hcp['code'], array('200', '201', '409'))) {
                                    throw new Exception("gagal memproses dokumen ke HCP ");
                                }

                                MSurat::where('nip_ttde', $user->nik)->where('m_surat_id', $id)->update([
                                    'FILE_PATH' => 'HCP://'.$file_path.'/'.(($surat->sumber == 'SIMR' && $surat->kategori_surat_id == 8) ? '08' : $surat->kategori_surat_id ).'/'.preg_replace('/\s+|[,\/]/', '_',$surat->nama_file)
                                ]);

                                if (file_exists($file)) {
                                    Log::info('Delete temp file ttde');
                                    unlink($file); // delete temp document
                                }
                                // unlink($file);
                            }else{
                                throw new Exception("gagal memproses dokumen ke HCP ");
                            }

                        }
                    } else {
                        $return['success'] = false;
                        $return['message'] = $status;

                        if (!str_contains($surat->file_path, 'HCP://')) {
                            copy($file . "bak", str_replace('bak', '', $file)); // revert document to original (before stamp)

                            if (file_exists($file . "bak")) {
                                unlink($file . "bak"); // delete temp document
                            }
                        }
                        // unlink($file."bak");

                        throw new Exception($status);


                    }


                    // if ($surat->sumber == 'PELUNASAN') {
                    //     $this->updateStatusPelunasan($surat->nomor_surat, 1, $surat->file_path);
                    //     Log::info("Update Pelunasan", [$surat]);
                    // }

                    // if ($surat->save()) {
                    //     $return['success'] = true;
                    //     $return['message'] = 'Surat berhasil ditandatangani';
                    //     //$return['signedfile'] = url('images/petugas/suratkeluar/'.pathinfo($file, PATHINFO_FILENAME) .' SIGNED.pdf');
                    // }
                    // if (file_exists($file . "bak")) {
                    //     unlink($file . "bak"); // delete temp document
                    // }
                } else {
                    $return['success'] = false;
                    $return['message'] = "File tidak ditemukan";
                }
            }
        } catch (\Exception $e) {
            if (str_contains($surat->file_path, 'HCP://')) {
                if (file_exists($file)) {
                    Log::info('Delete temp file ttde');
                    unlink($file); // delete temp document
                }
            }
            $return['success'] = false;
            $return['message'] = (strpos($e->getMessage(), 'compression technique') !== false) ? 'Kompresi dokumen yang digunakan tidak didukung' : $e->getMessage();
        }
        return $return;
    }

    private function _ubahStatusPermohonanPna($petugas, $mSurat, $status)
    {
        try {
            $noSRT = trim($mSurat->nomor_surat);
            // $statusUpdatePermohonan = DB::statement(
            //     "UPDATE PNA_M_PERMOHONAN@DBLINK_PKB SET STATUS = ? WHERE TRIM(NOSURAT) = ?",
            //     [$status, trim($mSurat->nomor_surat)]
            // );

            $statusUpdatePermohonan = DB::statement(
                "UPDATE tbl_status_permohonan@DBLINK_PKBDIGITAL SET IS_LAST = 'F' WHERE ID_M_PEMBEBASAN_PAJAK IN
                (SELECT id FROM TBL_M_PEMBEBASAN_PAJAK@DBLINK_PKBDIGITAL WHERE no_surat = '$noSRT')"
            );

            $statusUpdatePermohonan = DB::statement(
                "INSERT INTO TBL_STATUS_PERMOHONAN@DBLINK_PKBDIGITAL (ID_M_PEMBEBASAN_PAJAK , ID_STATUS_TAHAPAN , ID_PENGGUNA_PETUGAS, TANGGAL_ENTRY ,IS_LAST)
                VALUES ( (SELECT id FROM TBL_M_PEMBEBASAN_PAJAK@DBLINK_PKBDIGITAL WHERE no_surat = '$noSRT' AND ROWNUM = 1),
                CASE (SELECT id_tahapan FROM TBL_M_PEMBEBASAN_PAJAK@DBLINK_PKBDIGITAL WHERE no_surat = '$noSRT' AND ROWNUM = 1)
                WHEN 1 THEN 14 WHEN 2 THEN 28 WHEN 3 THEN 44 ELSE 56 END , '$petugas', SYSDATE, 'T')"
            );

            $url = 'https://bapenda.jakarta.go.id/ebbnkb/send_email_pajak_online?no_surat=' . $noSRT;
            $curl = curl_init($url);
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "GET",
                CURLOPT_HTTPHEADER => array(
                    "cache-control:no-cache"
                )
            ));
            $result = curl_exec($curl);
            curl_close($curl);
            return $statusUpdatePermohonan;
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }
    }

    private function _kirimNotifikasiNjkb($nomorSurat)
    {

        $noSRT = trim($nomorSurat);
        $url = config('bprd.bapenda_digital_url') . '/api/njkb/notif_ttde_njkb?no_surat=' . $noSRT;
        $curl = curl_init($url);
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => array(
                "cache-control:no-cache"
            )
        ));
        $result = curl_exec($curl);
        Log::info('_kirimNotifikasiNjkb call api ' . $url . ' result: ' . $result);
        curl_close($curl);
    }

    private function updateStatusPelunasan($mSurat, $status)
    {
        $updatePelunasan = MPelunasanBertahap::where("nomor_surat", $mSurat->nomor_surat)->update([
            "status" => $status,
            "path_sk" => $mSurat->file_path,
            "file_name" => $mSurat->nama_file,
        ]);

        if ($updatePelunasan == 1) {
            $getPelunasan = MPelunasanBertahap::where("nomor_surat", $mSurat->nomor_surat)->first();
        } else {
            $getPelunasan = null;
        }

        return $getPelunasan;
    }

    public function ttde_surat(Request $request)
    {
        $user = Auth::User();
        return json_encode($this->ttde_surat_id($request, $user, $request->id));
    }

    public function ttde_surat_bulk(Request $request)
    {
        // return json_encode($request->all());

        $user = Auth::User();
        $return = [
            'success' => false,
            'message' => 'Surat Gagal ditandatangani'
        ];
        foreach ($request->data as $id) {
            $return = $this->ttde_surat_id($request, $user, $id);
        }

        return json_encode($return);
    }

    function pdfVersion($filename)
    {
        $fp = @fopen($filename, 'rb');
        if (!$fp) {
            return 0;
        }
        fseek($fp, 0);
        preg_match('/\d\.\d/', fread($fp, 20), $match);
        fclose($fp);
        if (isset($match[0])) {
            return $match[0];
        } else {
            return 0;
        }
    }

    public function stampPDF($oriPath, $resultPath, $posisi_ttd, $need_stamp = TRUE)
    {
        $stampPath_portrait =  public_path() . "/Stamp_TTE_Template_Portrait.pdf";
        $stampPath_landscape =  public_path() . "/Stamp_TTE_Template_Landscape.pdf";

        $pdf = new FPDI();

        // Form
        $pagecount = $pdf->setSourceFile($oriPath); // Specify which file to import

        // Support for old values where $posisi_ttd = pertama or terakhir
        if ($posisi_ttd == "pertama") {
            $posisi_ttd = 1;
        } else if ($posisi_ttd == "terakhir") {
            $posisi_ttd = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($oriPath, $posisi_ttd);
        $stampPath = ($detect['orientation'] == "P") ? $stampPath_portrait : $stampPath_landscape;
        $height    = $detect['height'];
        $width    = $detect['width'];

        for ($i = 0; $i < $pagecount; $i++) {

            $pdf->addPage();
            $tplidx = $pdf->importPage($i + 1); // Import first page
            $pdf->useTemplate($tplidx, null, null, null, null, true); // Position at 0,0 and use original page size

            if ($posisi_ttd - 1 == $i) {
                $pdf->setSourceFile($stampPath); // Specify which file to import
                $tplidx2 = $pdf->importPage(1); // Import first page
                $pdf->useTemplate($tplidx2, 0, 0, $width, $height);
                $pdf->setSourceFile($oriPath);
            }
        }

        $pdf->Output($resultPath, 'F');
        return $pdf;
    }

    public function stampReklamePDF($oriPath, $resultPath, $posisi_ttd, $need_stamp = TRUE)
    {
        $stampPath_portrait =  public_path() . "/Stamp_TTE_Template_Reklame_Portrait_V2.pdf";
        $stampPath_landscape =  public_path() . "/Stamp_TTE_Template_Landscape.pdf";

        $pdf = new FPDI();

        // Form
        $pagecount = $pdf->setSourceFile($oriPath); // Specify which file to import

        // Support for old values where $posisi_ttd = pertama or terakhir
        if ($posisi_ttd == "pertama") {
            $posisi_ttd = 1;
        } else if ($posisi_ttd == "terakhir") {
            $posisi_ttd = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($oriPath, $posisi_ttd);
        $stampPath = ($detect['orientation'] == "P") ? $stampPath_portrait : $stampPath_landscape;
        $height    = $detect['height'];
        $width    = $detect['width'];

        for ($i = 0; $i < $pagecount; $i++) {

            $pdf->addPage();
            $tplidx = $pdf->importPage($i + 1); // Import first page
            $pdf->useTemplate($tplidx, null, null, null, null, true); // Position at 0,0 and use original page size

            if ($posisi_ttd - 1 == $i) {
                $pdf->setSourceFile($stampPath); // Specify which file to import
                $tplidx2 = $pdf->importPage(1); // Import first page
                $pdf->useTemplate($tplidx2, 0, 0, $width, $height);
                $pdf->setSourceFile($oriPath);
            }
        }

        $pdf->Output($resultPath, 'F');
        return $pdf;
    }

    public function stampTextTTe($oriPath, $resultPath, $posisi_ttd, $nip)
    {
        $user = Auth::User();
        $pdf = new FPDI();
        $petugas = Petugas::with(['petugas_role'])->where('username', $user->username)->first();
        $pagecount = $pdf->setSourceFile($oriPath);

        $pages = [$posisi_ttd];
        switch ($posisi_ttd) {
            case 'pertama':
                $pages = [1];
                break;
            case 'terakhir':
                $pages = [$pagecount];
                break;
        }

        for ($i = 1; $i <= $pagecount; $i++) {
            $template = $pdf->importPage($i);
            $size = $pdf->getTemplateSize($template);
            $pdf->AddPage($size['orientation'], array($size['width'], $size['height']));
            $pdf->useTemplate($template);
            $pdf->SetFont("Arial", "B", 6);
            $pdf->SetTextColor(0, 0, 0);

            // Calculate top and left positions
            $top = ($size['orientation'] == "P") ? ($size['height'] - ($size['height'] / 8)) : ($size['height'] - ($size['height'] / 5));
            $left = ($size['orientation'] == "P") ? ($size['width'] / 2.8) : ($size['width'] / 2.8);

            // Conditionally add the MultiCell based on the position
            if (in_array($i, $pages)) {
                $text = "Dokumen ini telah ditanda tangani secara elektronik oleh:\n" . strtoupper($petugas->petugas_role->keterangan) . "\n\n" . $petugas->nama . "\n" . "NIP. " . $petugas->nik;
                $pdf->SetXY($left, $top);
                $pdf->MultiCell(100, 2.5, $text, 0, 'J');
            }
        }

        $pdf->Output($resultPath, 'F');
        return $pdf;
    }

    public function esign_api_baru($passphrase, $file, $nama_file, $nip_ttde, $kategori_surat, $halaman_tte, $pdf, $is_hcp)
    {
        $user = Auth::User();

        // Ge;t petugas jabatan
        $petugas = Petugas::with(['petugas_role'])->where('username', $user->username)->first();

        // Support for old values where $posisi_ttd = pertama or terakhir
        $pagecount = $pdf->setSourceFile($file); // Specify which file to import
        if ($halaman_tte == "pertama") {
            $halaman_tte = 1;
        } else if ($halaman_tte == "terakhir") {
            $halaman_tte = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($file, $halaman_tte);
        $stampPath = $detect['orientation'];
        $xAxis = ($stampPath == "P") ? -250 : -50;
        $width = 630;
        $height = 110;
        $yAxis = ($stampPath == "P") ? 60 : 50;


        $curl_fields = array(
            "file" => new \CurlFile($file, "application/pdf"),
            "nik" => $user->noktp,
            "passphrase" => $passphrase,
            "tampilan" => "visible",
            "image" => "false",
            "linkQR" => $is_hcp ? url('dokumen/download/'.$nama_file) : "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$nip_ttde/$kategori_surat/$nama_file",
            "xAxis" => $xAxis,
            "width" => $width,
            "height" => $height,
            "yAxis" => $yAxis,
            "reason" => "Dokumen ditandatangani secara elektronik",
            "text" => "\nDokumen ini telah ditanda tangani secara elektronik oleh:\n" . strtoupper($petugas->petugas_role->keterangan) . "\n\n" . $user->nama . "\n" . "NIP. " . $user->nik,
        );
        Log::info('TTE for ');
        Log::info($curl_fields);

        if (is_numeric($halaman_tte)) {
            $curl_fields["page"] = $halaman_tte;
        } else {
            $curl_fields["halaman"] = $halaman_tte;
        }

        $curl = curl_init();

        // $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=$signConfig->tampilan&halaman=$signConfig->halaman&image=$signConfig->image&linkQR=$signConfig->linkQR&xAxis=$signConfig->xAxis&width=$signConfig->width&height=$signConfig->height&yAxis=$signConfig->yAxis&reason=$signConfig->reason&text=$signConfig->text";
        $signApiURL = config('services.tte_bsre.url') . "/api/sign/pdf";

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') . ":" . config('services.tte_bsre.password'),
            CURLOPT_URL => $signApiURL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $curl_fields,
            CURLOPT_HTTPHEADER => array(
                "cache-control:no-cache"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        unset($curl_fields['passphrase']); // Remove passphrase from curl_fields so when error happens it not being saved in the log

        if ($err) {
            $status = $err;
            Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $err));
        } else {
            $status = json_decode($response);
            if (isset($status->error)) {
                if (property_exists($status, "message")) {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error . $status->message));
                    $status = $status->error . $status->message;
                } else {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error));
                    $status = $status->error;
                }
            } else if ($http_status_code != '200') {
                $status = $http_status_code;
                Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $http_status_code));
            } else {
                //Add Text Stamp For TTE
                // dd($sspdbphtbid);
                header('Cache-Control: public');
                header('Content-type: application/pdf');
                header('Content-Disposition: attachment; filename="new.pdf"');
                file_put_contents($file, $response);
                header_remove('Cache-Control');
                header_remove('Content-type');
                header_remove('Content-Disposition');
                $status = 'berhasil';
            }
        }

        return $status;
    }

    public function esign_reklame($passphrase, $file, $nama_file, $nip_ttde, $kategori_surat, $halaman_tte, $pdf, $is_hcp)
    {
        $user = Auth::User();

        // Ge;t petugas jabatan
        $petugas = Petugas::where('username', $user->username)->first();

        // Support for old values where $posisi_ttd = pertama or terakhir
        $pagecount = $pdf->setSourceFile($file); // Specify which file to import
        if ($halaman_tte == "pertama") {
            $halaman_tte = 1;
        } else if ($halaman_tte == "terakhir") {
            $halaman_tte = $pagecount;
        }

        $detect = $this->detect_orientation_pdf($file, $halaman_tte);
        $stampPath = $detect['orientation'];
        $xAxis = ($stampPath == "P") ? -250 : -50;
        $width = 120;
        $height = 120;
        $yAxis = ($stampPath == "P") ? 60 : 50;


        $curl_fields = array(
            "file" => new \CurlFile($file, "application/pdf"),
            "nik" => $user->noktp,
            "passphrase" => $passphrase,
            "tampilan" => "visible",
            "image" => "false",
            "linkQR" => $is_hcp ? url('dokumen/download/'.$nama_file) : "https://bprd.jakarta.go.id/api/pdf/suratkeluar/$nip_ttde/$kategori_surat/$nama_file",
            "xAxis" => $xAxis,
            "width" => $width,
            "height" => $height,
            "yAxis" => $yAxis,
            "reason" => "Dokumen ditandatangani secara elektronik",
            "text" => "",
        );
        Log::info('TTE for ');
        Log::info($curl_fields);

        if (is_numeric($halaman_tte)) {
            $curl_fields["page"] = $halaman_tte;
        } else {
            $curl_fields["halaman"] = $halaman_tte;
        }

        $curl = curl_init();

        // $signApiURL = config('services.tte_bsre.url') ."/api/sign/pdf?nik=$user->noktp&passphrase=$passphrase&tampilan=$signConfig->tampilan&halaman=$signConfig->halaman&image=$signConfig->image&linkQR=$signConfig->linkQR&xAxis=$signConfig->xAxis&width=$signConfig->width&height=$signConfig->height&yAxis=$signConfig->yAxis&reason=$signConfig->reason&text=$signConfig->text";
        $signApiURL = config('services.tte_bsre.url') . "/api/sign/pdf";

        curl_setopt_array($curl, array(
            CURLOPT_USERPWD => config('services.tte_bsre.username') . ":" . config('services.tte_bsre.password'),
            CURLOPT_URL => $signApiURL,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $curl_fields,
            CURLOPT_HTTPHEADER => array(
                "cache-control:no-cache"
            ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);
        $http_status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        unset($curl_fields['passphrase']); // Remove passphrase from curl_fields so when error happens it not being saved in the log

        if ($err) {
            $status = $err;
            Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $err));
        } else {
            $status = json_decode($response);
            if (isset($status->error)) {
                if (property_exists($status, "message")) {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error . $status->message));
                    $status = $status->error . $status->message;
                } else {
                    Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $status->error));
                    $status = $status->error;
                }
            } else if ($http_status_code != '200') {
                $status = $http_status_code;
                Log::info("e-sign log", array('request_url' => $signApiURL, 'data' => $curl_fields, 'context' => $http_status_code));
            } else {
                // dd($sspdbphtbid);
                header('Cache-Control: public');
                header('Content-type: application/pdf');
                header('Content-Disposition: attachment; filename="new.pdf"');
                file_put_contents($file, $response);
                header_remove('Cache-Control');
                header_remove('Content-type');
                header_remove('Content-Disposition');
                $status = 'berhasil';
            }
        }

        return $status;
    }

    protected function build_data_files($boundary, $fields, $files)
    {
        $data = '';
        $eol = "\r\n";

        $delimiter = '-------------' . $boundary;

        foreach ($files as $name => $content) {
            $data .= "--" . $delimiter . $eol
                . 'Content-Disposition: form-data; name="file"; filename="' . $name . '"' . $eol
                . 'Content-Type: application/pdf' . $eol;

            $data .= $eol;
            $data .= $content . $eol;
        }
        $data .= "--" . $delimiter . "--" . $eol;

        return $data;
    }

    public function detect_orientation_pdf($file_pdf, $halaman_tte)
    {

        $data = array();
        $page = new FPDI();
        $page->setSourceFile($file_pdf);
        $tplidx = $page->importPage($halaman_tte);
        $size = $page->getTemplateSize($tplidx);
        $data['orientation'] = ($size['height'] > $size['width']) ? 'P' : 'L';
        $data['height']    = (int)$size['height'];
        $data['width']    = (int)$size['width'];

        $page->cleanUp();

        return $data;
    }

    public function pelunasan_bertahap(Request $request)
    {
        $kantorid = Auth::User()->kantorid;

        $preload = [
            'id' => '',
            'nop' => '',
            'thn_pajak' => '',
            'nik_npwp_pemohon' => '',
            'nama_pemohon' => '',
            'alamat_objek' => '',
            'tgl_permohonan' => '',
            'jumlah_nilai_pajak' => '',
            'keterangan' => ''
        ];

        $master_data = DB::table('tbl_m_pelunasan_bertahap_2020')
            ->select(
                'id',
                'alamat_objek',
                'user_id',
                'nop',
                'nik_npwp_pemohon',
                'nama_pemohon',
                'tgl_permohonan',
                'jenis_pemohon',
                'wilayah_pemohon',
                'luas_bumi',
                'luas_bangunan',
                'thn_pajak',
                'jumlah_nilai_pajak',
                'status_permohonan',
                'nomor_surat',
                'alasan',
                'status',
                'tgl_pemroses',
                'nip_pemroses'
            )
            ->where('id_kantor', $kantorid)
            ->whereYear('tgl_permohonan', '=', date('Y'))
            ->orderBy('id', 'DESC')
            ->get();

        $totalPembayaran = $master_data->count();
        $totalFiltered = $totalPembayaran;

        foreach ($master_data as $object) {
            $object->tgl_permohonan =  ($object->tgl_permohonan);
            $object->jumlah_nilai_pajak =  number_format($object->jumlah_nilai_pajak, 0, '', '.');

            $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);"  title="Detail Permohonan" onclick="details(\'' . $object->id . '\');"  ><i class="glyphicon glyphicon-th-list"></i></a>';

            $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url("wp/pelunasan_bertahap/cetak_invoice/$object->nop") . '" title="Cetak Kode Bayar" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
        }

        return view('ttdsk.pelunasan_bertahap', compact('master_data', 'preload', 'kantorid'));
    }

    public function pelunasan_bertahap_details(Request $request)
    {
        $master_data = DB::table('tbl_m_pelunasan_bertahap_2020')
            ->select('id', 'alamat_objek', 'user_id', 'nop', 'thn_pajak', 'nik_npwp_pemohon', 'nama_pemohon', 'tgl_permohonan', 'jenis_pemohon', 'wilayah_pemohon', 'luas_bumi', 'luas_bangunan', 'jumlah_nilai_pajak', 'status_permohonan')
            ->where('id', $request->id)
            ->first();

        $nop = $master_data->nop;
        $kd_dati2 = substr($nop, 2, 2);
        $kd_kecamatan = substr($nop, 4, 3);
        $id_kantor = DB::table('TBL_REF_KANTOR')->where('kd_dati2', $kd_dati2)->where('kd_kecamatan', $kd_kecamatan)->first();

        $q_ka_unit = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b
        WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.KELOMPOK_JABATAN LIKE '%Kepala Unit Pelayanan Pemungutan Pajak Daerah%' AND AKTIF = 1 order by USERID DESC");

        if (sizeof($q_ka_unit) > 0) {
            $ka_unit = $q_ka_unit[0];
        } else {
            $details = array();
            $details['error'] = "ka_unit not found";

            return json_encode($details);
        }

        // $q_ka_sub = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.ID= 67");

        $q_ka_sub = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.KETERANGAN LIKE '%Kepala Subbagian Tata Usaha%' AND AKTIF = 1");


        if (sizeof($q_ka_sub) > 0) {
            $ka_sub = $q_ka_sub[0];
        } else {
            $details = array();
            $details['error'] = "ka_sub not found";

            return json_encode($details);
        }

        $details = array();
        $details['id_surat'] = $master_data->id;
        $details['nop'] = $master_data->nop;
        $details['thn_pajak'] = $master_data->thn_pajak;
        $details['nama_pemohon'] = $master_data->nama_pemohon;
        $details['alamat_objek'] = $master_data->alamat_objek;
        $details['tgl_permohonan'] = $master_data->tgl_permohonan;
        $details['luas_bumi'] =  number_format($master_data->luas_bumi, 0, '', '.'); //$master_data->luas_bumi;
        $details['luas_bangunan'] = number_format($master_data->luas_bangunan, 0, '', '.');
        $details['jumlah_nilai_pajak'] = "Rp " . number_format($master_data->jumlah_nilai_pajak, 0, '', '.'); //$master_data->jumlah_nilai_pajak;
        $details['status_permohonan'] = $master_data->status_permohonan;
        $details['ka_unit_nik'] = $ka_unit->nik;
        $details['ka_unit_nama'] = $ka_unit->nama;
        $details['ka_sub_nik'] = $ka_sub->nik;
        $details['ka_sub_nama'] = $ka_sub->nama;


        return json_encode($details);
    }

    public function pelunasan_bertahap_edit(Request $request)
    {
        $user = Auth::User();
        $master_data_edit = DB::table('tbl_m_pelunasan_bertahap_2020')->where('id', $request->id_surat_pelusanan)->update([
            "nomor_surat" => $request->no_surat
        ]);
        $data_nop = DB::table('tbl_m_pelunasan_bertahap_2020')->where('id', $request->id_surat_pelusanan)->first();

        $nop = $request->nop_pelunasan;
        $kd_propinsi = substr($nop, 0, 2);
        $kd_dati2 = substr($nop, 2, 2);
        $kd_kecamatan = substr($nop, 4, 3);
        $id_kantor = DB::table('TBL_REF_KANTOR')->where('kd_dati2', $kd_dati2)->where('kd_kecamatan', $kd_kecamatan)->first();

        $ka_unit = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b
        WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.KELOMPOK_JABATAN LIKE '%Kepala Unit Pelayanan Pemungutan Pajak Daerah%' AND AKTIF = 1 order by USERID DESC")[0];

        // $ka_sub = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b
        // WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.ID = 67")[0];

        $ka_sub = DB::Select("SELECT * FROM TBL_M_USER_PETUGAS a, TBL_REF_PETUGAS_ROLE b
        WHERE a.ROLE_JABATAN = b.ID AND a.KANTORID = $id_kantor->id AND b.KETERANGAN LIKE '%Kepala Subbagian Tata Usaha%' AND AKTIF = 1")[0];

        $kantor = DB::select("SELECT * FROM TBL_REF_KANTOR
        WHERE KD_DATI2 = $kd_dati2 AND KD_KECAMATAN = $kd_kecamatan")[0];

        $propinsi = DB::select("SELECT * FROM DMP_VW_REF_PROPINSI
        WHERE KD_PROPINSI = $kd_propinsi")[0];

        $dataWp = DB::table('V_PBB_SAL')->where('NOP', $data_nop->nop)->where('thn_pajak_sppt', $data_nop->thn_pajak)->first();

        $mpelunasan = MPelunasanBertahap::where('id', $request->id_surat_pelusanan)->firstOrFail();

        $dpelunasan = DPelunasanBertahap::where('id_m', $mpelunasan->id)->orderBy('tahapan_ke', 'asc')->get();
        $array = $dpelunasan->toArray();
        $sumpelunasan = array_sum(array_column($array, "jumlah_nilai"));
        $countpelunasan = sizeof($array);

        $i = 1;
        $bln1 = array('', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des');
        foreach ($dpelunasan as $detail) {
            $dTmp = date('d-m-Y', strtotime($detail->tgl_jatuh_tempo));
            $dTmpArr = explode('-', $dTmp);
            $tglJT = $dTmpArr[0] . ' ' . $bln1[intval($dTmpArr[1])] . ' ' . $dTmpArr[2];

            $DATA_ANGSURAN[$i] = [
                "TAHAPAN_KE" => $detail->tahapan_ke,
                "KD_BAYAR" => $detail->kode_bayar,
                "PBB_TERHUTANG" => $detail->jumlah_nilai,
                "TGL_MAX_BAYAR" => $tglJT
            ];
            $i++;
        }

        $bln2 = array('', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');
        $today = date('d-m-Y');
        $todayArr = explode('-', $today);
        $hrIni = $todayArr[0] . ' ' . $bln2[intval($todayArr[1])] . ' ' . $todayArr[2];

        $data = new \stdClass;
        $data->NM_KANTOR = $kantor->unitkerja;
        $data->NM_KANTOR3 = $kantor->namalokasi;
        $data->AL_KANTOR = $kantor->alamat;
        $data->NM_PROVINSI = $propinsi->nm_propinsi;
        $data->NOMOR_SURAT = $request->no_surat;
        $data->NAMA_WP = $dataWp->nm_wp_sppt;
        $data->NOP_PBB_P2 = $data_nop->nop;
        $data->ALAMAT_WP = $dataWp->jalan_op;
        $data->KELURAHAN_WP = $dataWp->nama_kel;
        $data->KOTA_WP = $dataWp->nama_dati2;

        $data->NOP_PEMOHON = $data_nop->nop;
        $data->NO_SRT_PERMOHONAN = $request->no_surat;
        $data->TGL_SURAT_PERMOHONAN2 = $hrIni;
        $data->THN_PAJAK_PERMOHONAN = $data_nop->thn_pajak;
        $data->TOTAL_BAYAR = $sumpelunasan;
        $data->TENOR = $countpelunasan;
        $data->DATA_ANGSURAN = $DATA_ANGSURAN;
        $data->TGL_SURAT2 = $hrIni;
        $data->NM_KANTOR2 = $kantor->namalokasi;
        $data->NOP_PEMOHON = $data_nop->nop;
        $data->NAMA_KAKAP = $ka_unit->nama;
        $data->NIP_KAKAP = $ka_unit->nik;

        // // pembuat surat = yg login
        // // pemaraf  = kepala TU
        // // Generate PDF
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $rands = rand(0, 66);
        $counter = date("YmdHis") . "_" . $rands;
        $nosur = str_replace("/", "_", $request->no_surat);
        $filename = "SuratKeputusan_" . $counter . ".pdf";
        $destination = "$pajakonlinefiles/suratkeluar/{$ka_unit->nik}/KEPUTUSAN/$filename";

        $pdf = PDF::loadView('wp.pelunasan_bertahap.sk_pembayaran_angsuran_view', compact('data'), [], [
            'title' => 'Surat Keputusan Angsuran',
            'format' => [210, 330]
        ]);

        if (!file_exists("$pajakonlinefiles/suratkeluar/{$ka_unit->nik}/KEPUTUSAN/")) {
            mkdir("$pajakonlinefiles/suratkeluar/{$ka_unit->nik}/KEPUTUSAN/", 0755, true);
        }

        $pdf->save($destination);

        // Insert to TTE table
        DB::beginTransaction();
        $msurat = new MSurat;
        $msurat->username_pembuat_surat = $user->username;
        $msurat->nip_pembuat_surat = $user->nik;
        $msurat->kantorid = $id_kantor->id;
        $msurat->nomor_surat = $request->no_surat;
        $msurat->tgl_surat = date('Y-m-d H:i:s');
        $msurat->perihal_surat = "SK_PEMBAYARAN_ANGSURAN {$data_nop->nop}/{$data_nop->thn_pajak} ";
        $msurat->tipe_penerima_id = 1; //Wajib Pajak
        $msurat->username_ttde = $ka_unit->username;
        $msurat->nip_ttde = $ka_unit->nik;
        $msurat->nama_ttde = $ka_unit->nama;
        $msurat->jenis_pajakid = 14; // PBB
        $msurat->jabatan_ttde = $ka_unit->keterangan;
        $msurat->status_surat_id = 3; // Handler event observer update
        $msurat->posisi_ttd = 2;
        // $msurat->bidangid = 0; ####unit ga perlu diisi ini
        $msurat->kategori_surat_id = 9; // Keputusan
        $msurat->file_path = $destination;
        $msurat->nama_file = $filename;
        $msurat->sumber = "PELUNASAN";
        if ($msurat->save()) {
            $penerima = new Penerima;
            $penerima->m_surat_id = $msurat->m_surat_id;
            $penerima->nama_kepada = "Wajib Pajak";
            $penerima->alamat_kepada = "DKI Jakarta";
            $penerima->save();

            $pemaraf = new Pemaraf;
            $pemaraf->m_surat_id = $msurat->m_surat_id;
            $pemaraf->nama_pemaraf = $ka_sub->nama;
            $pemaraf->nip_pemaraf = $ka_sub->nik;
            $pemaraf->username_pemaraf = $ka_sub->username;
            $pemaraf->status_paraf = 1;
            $pemaraf->save();

            // $msurat->status_surat_id = 1; //Menunggu approval ka unit
            $msurat->save();

            DB::commit();
            return redirect('petugas/ttdsk');
        } else {
            DB::rollback();
            Log::info("cetak_sk_angsuran log", array('data' => $data));
            unlink($destination);

            return response()->json([
                "status" => false,
                "message" => "failed when save surat to database"
            ], 400);
        }

        return redirect('petugas/ttdsk');
    }

    public function pelunasan_bertahap_tolak(Request $request)
    {
        $response = array(
            'status' => false,
            'message' => 'Proses penolakan permohonan gagal'
        );
        try {
            $check_permohonan = DB::table('tbl_m_pelunasan_bertahap_2020')
                ->where('id', $request->id)
                ->first();

            if (empty($check_permohonan)) {
                throw new Exception("Permohonan tidak ditemukan");
            }

            DB::table('tbl_m_pelunasan_bertahap_2020')
                ->where('id', $request->id)
                ->update(array(
                    'status' => 2,
                    'alasan' => $request->alasan,
                    'nip_pemroses' => auth()->user()->username,
                    'tgl_pemroses' => date('Y-m-d')
                ));

            $response = array(
                'status' => true,
                'message' => 'Proses penolakan permohonan berhasil'
            );
        } catch (\Exception $e) {
            $response = array(
                'status' => false,
                'message' => $e->getMessage()
            );
        }


        return json_encode($response);
    }

    public function get_file_hcp(Request $request)
    {
        $filename = $request->filename;
        if (!$filename) abort(404);

        $surat = MSurat::where('nama_file', $filename)->first();

        if (empty($surat)) {
            abort(404);
        }

        $hcp = new HCPHelper([
            'base_url' => config('bprd.hcp.pajakonline.api_url'),
            'username' => config('bprd.hcp.pajakonline.api_username'),
            'password' => config('bprd.hcp.pajakonline.api_password'),
            'path' => config('bprd.hcp.pajakonline.api_path')
        ]);

        return  $hcp->getHCPFileGlobal(str_replace("HCP://", "", $surat->file_path));
    }


}
