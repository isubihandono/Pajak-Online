<?php

namespace App\Http\Controllers\Superadmin;

use App\Exports\PetugasExport;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB, Carbon\Carbon, Hash;
use Illuminate\Support\Str;

use App\Model\MDokumen;
use App\Model\MDokumenHistory;
use App\Model\Pelayanan;
use App\Model\PelayananHistory;
use App\Model\Persyaratan;
use App\Model\PersyaratanHistory;
use App\Model\JenisPajak;
use App\Model\DPersyaratan;

use App\Model\JenisWajibPajak;
use App\Model\User;
use App\Model\UserHistory;
use App\Model\CaraBayar;
use App\Model\PetunjukBayar;
use App\Model\PNAListPenerima;
use App\Model\PNARefKdnegara;
use App\Model\Petugas;
use App\Model\PetugasHistory;
use App\Model\PPAT;
use App\Model\PPATHistory;
use App\Model\RefInfoSPTPD;
use App\Model\RefInfoSPTPDHistory;
use App\Model\Kantor;
use App\Model\RefBank;
use App\Model\Is_Oc;
use App\Model\PetugasSuperadmin;
use App\Model\PetugasRole;
use App\Model\PetugasAktif;
use App\Model\PetugasJabatan;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananDetailCT;
use App\Model\RefJenisPelayananCT;
use App\Model\RefTemplateDokumenPelayanan;
use Maatwebsite\Excel\Facades\Excel;

class SuperController extends Controller
{
    private $jenis;
    private $model;

    public function __construct()
    {
        $this->jenis = request()->segment(2);
        switch ($this->jenis) {

            case 'dokumen':
                $this->model = new MDokumen;
                break;

            case 'pelayanan':
                $this->model = new Pelayanan;
                break;

            case 'persyaratan':
                $this->model = new Persyaratan;
                break;

            case 'petugas':
                $this->model = new Petugas;
                break;

            case 'ppat':
                $this->model = new PPAT;
                break;

            case 'sptpd':
                $this->model = new RefInfoSptpd;
                break;

            case 'user':
                $this->model = new User;
                break;

            case 'infoperwakilannegaraasing':
                $this->model = new PNAListPenerima;
                break;

            case 'kanalpembayaran':
                $this->model = new CaraBayar;
                break;


            case 'bankpembayaran':
                $this->model = new CaraBayar;
                break;

            case 'jpelayanandetail':
                $this->model = new RefJenisPelayananDetailCT;
                break;

            case 'petunjukpembayaran':
                $this->model = new PetunjukBayar;
                break;
            default:

                break;
        }
        $this->middleware('auth:web_petugas');
    }

    public function index()
    {
        return view('petugas.homepetugas');
    }

    public function indexreferensi()
    {
        $pna_list_penerima = DB::select(
            'SELECT
            ROWNUM,
            A.IDLIST,
            B.NAMANEGARA,
            UPPER(A.NAMAPNA) NAMAPNA,
            A.NOIDCARD,
            A.JABATANPNA,
            A.URLPDF
            FROM
            PNA_LIST_PENERIMA A,
            PNA_REF_KDNEGARA B
            WHERE
            A.KDNEGARA = B.KODENEGARA'
        );

        $ref_bank = DB::select(
            'SELECT A.* , (SELECT DESKRIPSI
            FROM TBL_REF_CARA_BAYAR B
            WHERE A.PARENTID = B.CARABAYARID AND B.ISPARENT = 1) KANAL
            FROM TBL_REF_CARA_BAYAR A
            WHERE ISPARENT = 0'
        );

        $petunjuk_bayar_bank = DB::select(
            'SELECT A.CARABAYARID, A.DESKRIPSI NAMA_BANK, C.DESKRIPSI PETUNJUK_BAYAR, (SELECT DESKRIPSI
            FROM TBL_REF_CARA_BAYAR B
            WHERE A.PARENTID = B.CARABAYARID AND B.ISPARENT = 1) KANAL
            FROM TBL_REF_CARA_BAYAR A, TBL_REF_PETUNJUK_BAYAR C
            WHERE ISPARENT = 0 AND C.CARABAYARID = A.CARABAYARID ORDER BY C.NOMOR'
        );

        $kanal_pembayaran = CaraBayar::where('isparent', 1)->get();
        $compact = compact('pna_list_penerima', 'kanal_pembayaran');
        if ($this->jenis == 'dokumenpelayanan' || $this->jenis == "jpelayanandetail" || $this->jenis == "jenispelayanan") {
            $pajak = RefJenisPajakCT::all();
            $compact = compact('pajak');
        }

        $view = "superadmin.index" . $this->jenis;
        return view($view, $compact);
    }

    public function createreferensi(Request $request)
    {
        $view = "superadmin.form" . $this->jenis;

        if ($this->jenis == 'persyaratan') {
            $dataPelayanan = Pelayanan::all();
            $dataJenis = JenisPajak::all();
            $dataDokumen = MDokumen::all();
            return view($view, compact('dataPelayanan', 'dataJenis', 'dataDokumen'));
        } else if ($this->jenis == 'petugas') {
            $dataKantor = Kantor::all();
            $data_is_oc = Is_Oc::all();
            $data_petugas_superadmin = PetugasSuperadmin::all();
            $data_petugas_role = PetugasRole::all();
            $data_petugas_aktif = PetugasAktif::all();
            $data_petugas_jabatan = PetugasJabatan::all();

            return view($view, compact('dataKantor', 'data_is_oc', 'data_petugas_superadmin', 'data_petugas_role', 'data_petugas_aktif', 'data_petugas_jabatan'));
        } else if ($this->jenis == "sptpd") {
            $dataJenis = JenisPajak::all();

            return view($view, compact('dataJenis'));
        } else if ($this->jenis == "user") {
            $dataJenis = JenisWajibPajak::all();

            return view($view, compact('dataJenis'));
        } else if ($this->jenis == 'infoperwakilannegaraasing') {
            $data = PNAListPenerima::all();
            $pna_ref_kdnegara = PNARefKdnegara::all();
            return view($view, compact($data, 'pna_ref_kdnegara'));
        } else if ($this->jenis == 'kanalpembayaran') {
            $data = CaraBayar::where('isparent', 1)->get();
            return view($view, compact($data));
        } else if ($this->jenis == 'bankpembayaran') {
            $data = CaraBayar::where('isparent', 0)->get();
            return view($view, compact($data));
        } else if ($this->jenis == 'petunjukpembayaran') {
            $carabayar = $request->carabayar;
            $bank = $request->bank;
            $nomor = $request->nomor;

            $increment = $nomor + 1;

            return view($view, compact('carabayar', 'bank', 'increment'));
        } else if ($this->jenis == 'jpelayanandetail') {
            $pajak = RefJenisPajakCT::all();

            return view($view, compact('pajak'));
        } else if ($this->jenis == 'dokumenpelayanan') {
            $pajak = RefJenisPajakCT::all();

            return view($view, compact('pajak'));
        } else if ($this->jenis == 'jenispelayanan') {
            $pajak = RefJenisPajakCT::all();


            return view($view, compact('pajak'));
        }

        return view($view);
    }

    public function storedokumen(Request $request)
    {
        $model = new MDokumen;
        $model->dokumen = $request->dokumen;
        // $model->inputby = auth()->user()->nik;
        $model->inputtime = Carbon::now()->format('Y-m-d');
        if ($model->save()) {
            session()->flash('success', 'Tambah dokumen berhasil!');
        }

        return redirect("superadmin/dokumen");
    }

    public function editdokumen($id)
    {
        $data = MDokumen::findOrFail($id);

        return view("superadmin.formdokumen", compact('data'));
    }

    public function detaildokumen(Request $request)
    {
        $data = $this->model->where('dokumenid', $request->id)->first();

        echo json_encode($data);
    }

    public function updatedokumen(Request $request, $id)
    {
        $model = MDokumen::find($id);
        $model->dokumen = $request->dokumen;
        // $model->inputby = auth()->user()->nik;
        if ($model->save()) {
            session()->flash('success', 'Edit dokumen berhasil!');
        }

        return redirect("superadmin/dokumen");
    }

    public function deletedokumen(Request $request)
    {
        $data = MDokumen::find($request->id);

        $relationship = DPersyaratan::where('dokumenid', $data->dokumenid)->get();

        if ($relationship->count() > 0) {
            foreach ($relationship as $relation) {
                $response['text'] = "Data gagal di hapus, karna memiliki constraint dengan PersyaratanID: ";
                $response['text'] .= $relation->persyaratanid . " ";
            }
            $response['title'] = "Gagal!";
            $response['type'] = "error";
            $response['constraint'] = true;
        } else {

            $response['title'] = "Berhasil!";
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
            $response['constraint'] = false;
            $history = new MDokumenHistory;
            $history->dokumen = $data->dokumen;
            // $history->inputby = auth()->user()->nik;
            $history->inputtime = $data->inputtime;
            if ($history->save()) {
                $data->delete();
            }
        }

        echo json_encode($response);
    }

    public function get_dtdokumen(Request $request)
    {
        $columns = array(
            'no',
            'dokumenid',
            'dokumen',
            'inputtime',
        );

        $totalPelayanan = MDokumen::all()->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'dokumenid';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = MDokumen::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  MDokumen::where(function ($query) use ($search) {
                $query->whereRaw('lower(dokumenid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(dokumen) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(inputtime) LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = MDokumen::where(function ($query) use ($search) {
                $query->whereRaw('lower(dokumenid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(dokumen) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(inputtime) LIKE (?)', "%{$search}%");
            })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->inputtime = date('Y-m-d', strtotime($object->inputtime));
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->dokumenid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editdokumen/' . $object->dokumenid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->dokumenid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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

    public function storepelayanan(Request $request)
    {
        $model = new Pelayanan;
        $model->pelayanan = $request->pelayanan;
        $model->statusaktif = $request->statusaktif;
        // $model->inputby = auth()->user()->nik;
        $model->inputtime = Carbon::now()->format('Y-m-d');
        if ($model->save()) {
            session()->flash('success', 'Tambah pelayanan berhasil!');
        }

        return redirect("superadmin/pelayanan");
    }

    public function editpelayanan($id)
    {
        $data = Pelayanan::findOrFail($id);

        return view("superadmin.formpelayanan", compact('data'));
    }

    public function detailpelayanan(Request $request)
    {
        $data = $this->model->where('pelayananid', $request->id)->first();

        echo json_encode($data);
    }

    public function deletepelayanan(Request $request)
    {
        $data = Pelayanan::find($request->id);

        $relationship = Persyaratan::where('pelayananid', $data->pelayananid)->get();

        if ($relationship->count() > 0) {
            foreach ($relationship as $relation) {
                $response['text'] = "Data gagal di hapus, karna memiliki constraint dengan PersyaratanID: ";
                $response['text'] .= $relation->persyaratanid . " ";
            }
            $response['title'] = "Gagal!";
            $response['type'] = "error";
            $response['constraint'] = true;
        } else {
            $history = new PelayananHistory;
            $history->pelayanan = $data->pelayanan;
            $history->statusaktif = $data->statusaktif;
            // $history->inputby = auth()->user()->nik;
            $history->inputtime = $data->inputtime;
            if ($history->save()) {
                $data->delete();
                $response['title'] = "Berhasil!";
                $response['text'] = "Data berhasil di hapus!";
                $response['type'] = "success";
                $response['constraint'] = false;
            }
        }

        echo json_encode($response);
    }

    public function updatepelayanan(Request $request, $id)
    {
        $model = Pelayanan::find($id);
        $model->pelayanan = $request->pelayanan;
        $model->statusaktif = $request->statusaktif;
        // $model->inputby = auth()->user()->nik;
        if ($model->save()) {
            session()->flash('success', 'Edit pelayanan berhasil!');
        }

        return redirect("superadmin/pelayanan");
    }

    public function get_dtpelayanan(Request $request)
    {
        $columns = array(
            'no',
            'pelayananid',
            'pelayanan',
            'inputtime',
            'statusaktif',
        );

        $totalPelayanan = Pelayanan::count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'pelayananid';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = Pelayanan::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  Pelayanan::where(function ($query) use ($search) {
                $query->whereRaw('lower(pelayananid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pelayanan) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('statusaktif LIKE (?)', "%{$search}%")
                    ->orWhereRaw('inputtime LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = Pelayanan::where(function ($query) use ($search) {
                $query->whereRaw('lower(pelayananid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(pelayanan) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('statusaktif LIKE (?)', "%{$search}%")
                    ->orWhereRaw('inputtime LIKE (?)', "%{$search}%");
            })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->inputtime = date('Y-m-d', strtotime($object->inputtime));
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->pelayananid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editpelayanan/' . $object->pelayananid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->pelayananid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
                if ($object->statusaktif == 0) {
                    $object->statusaktif = "Tidak Aktif";
                } else {
                    $object->statusaktif = "Aktif";
                }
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

    public function get_dtpersyaratan(Request $request)
    {
        $columns = array(
            'no',
            'persyaratanid',
            'jenispersyaratan',
            'pelayananid',
            'waktupelayanan',
            'inputtime',
        );

        $totalPelayanan = Persyaratan::all()->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'pelayananid';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = Persyaratan::with('jenispajak')->with('pelayanan')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  Persyaratan::with('jenispajak')->with('pelayanan')->where(function ($query) use ($search) {
                $query->whereRaw('pelayananid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('jenispersyaratan LIKE (?)', "%{$search}%")
                    ->orWhereRaw('inputtime LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(waktupelayanan) LIKE (?)', "%{$search}%");
            })
                ->orWhereHas('jenispajak', function ($query) use ($search) {
                    $query->whereRaw('lower(jenispajak) LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('pelayanan', function ($query) use ($search) {
                    $query->whereRaw('lower(pelayanan) LIKE (?)', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = Persyaratan::with('jenispajak')->with('pelayanan')->where(function ($query) use ($search) {
                $query->whereRaw('pelayananid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('jenispersyaratan LIKE (?)', "%{$search}%")
                    ->orWhereRaw('inputtime LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(waktupelayanan) LIKE (?)', "%{$search}%");
            })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->inputtime = date('Y-m-d', strtotime($object->inputtime));
                $object->keterangan .= '&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->persyaratanid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;<a href="' . url('superadmin/editpersyaratan/' . $object->persyaratanid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->persyaratanid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
                if (empty($object->jenispajak)) {
                    $object->namajenispajak  = "Not found.";
                } else {
                    $object->namajenispajak = $object->jenispajak->jenispajak;
                }
                if (empty($object->pelayanan)) {
                    $object->namapelayanan  = "Not found.";
                } else {
                    $object->namapelayanan = $object->pelayanan->pelayanan;
                }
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

    public function storepersyaratan(Request $request)
    {
        $dokumens = $request->dokumenid;
        $model = new Persyaratan;
        $model->pelayananid = $request->pelayananid;
        $model->jenispersyaratan = $request->jenispersyaratan;
        $model->waktupelayanan = $request->waktupelayanan;
        $model->inputtime = Carbon::now()->format('Y-m-d');
        if ($model->save()) {
            foreach ($dokumens as $dokumenid) {
                $detail = new DPersyaratan;
                $detail->persyaratanid = $model->persyaratanid;
                $detail->dokumenid = $dokumenid;
                $mandatory = !empty($request->mandatoryid) ? (array_key_exists($dokumenid, $request->mandatoryid) ? 1 : 0) : 0;
                $detail->mandatory = $mandatory;
                $detail->save();
            }
            session()->flash('success', 'Tambah persyaratan berhasil!');
        }

        return redirect("superadmin/persyaratan");
    }

    public function editpersyaratan($id)
    {
        $data = Persyaratan::findOrFail($id);

        $dataDokumen = DB::select("SELECT b.DOKUMENID AS idpersyaratan, b.MANDATORY, a.* FROM TBL_M_DOKUMEN a LEFT JOIN TBL_D_PERSYARATAN b ON a.DOKUMENID=b.DOKUMENID AND b.PERSYARATANID='$data->persyaratanid'");
        $dataPelayanan = Pelayanan::all();
        $dataJenis = JenisPajak::all();

        return view("superadmin.formpersyaratan", compact('data', 'dataPelayanan', 'dataJenis', 'dataDokumen'));
    }

    public function updatepersyaratan(Request $request, $id)
    {
        $dokumens = $request->dokumenid;
        $model = Persyaratan::findOrFail($id);
        $model->pelayananid = $request->pelayananid;
        $model->jenispersyaratan = $request->jenispersyaratan;
        $model->waktupelayanan = $request->waktupelayanan;

        if ($model->save()) {
            $existing = DPersyaratan::where('persyaratanid', $id)->get();
            foreach ($existing as $exist) {
                $exist->delete();
            }
            foreach ($dokumens as $dokumenid) {
                $detail = new DPersyaratan;
                $detail->persyaratanid = $model->persyaratanid;
                $detail->dokumenid = $dokumenid;
                $mandatory = array_key_exists($dokumenid, $request->mandatoryid) ? 1 : 0;
                $detail->mandatory = $mandatory;
                $detail->save();
            }
        }
        session()->flash('success', 'Edit persyaratan berhasil!');

        return redirect("superadmin/persyaratan");
    }

    public function deletepersyaratan(Request $request)
    {
        $persyaratan = $this->model->find($request->id);
        $DPersyaratan = DPersyaratan::where('persyaratanid', $persyaratan->persyaratanid)->get();
        foreach ($DPersyaratan as $persyaratan) {
            $persyaratan->delete();
        }

        $history = new PersyaratanHistory;
        $history->persyaratanid = $persyaratan->persyaratanid;
        $history->pelayananid = $persyaratan->pelayananid;
        $history->jenispersyaratan = $persyaratan->jenispersyaratan;
        $history->inputtime = $persyaratan->inputtime;
        $response['text'] = "Data gagal di hapus. silakan kontak administrator!";
        $response['type'] = "error";
        if ($history->save()) {
            $persyaratan->delete();
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
        }

        echo json_encode($response);
    }

    public function detailpersyaratan(Request $request)
    {
        $data = $this->model->with('jenispajak')->with('pelayanan')->where('persyaratanid', $request->id)->first();
        if (empty($data->jenispajak)) {
            $data->namajenispajak  = "Not found.";
        } else {
            $data->namajenispajak = $data->jenispajak->jenispajak;
        }
        if (empty($data->pelayanan)) {
            $data->namajenispelayanan  = "Not found.";
        } else {
            $data->namajenispelayanan = $data->pelayanan->pelayanan;
        }
        // dd($data);
        echo json_encode($data);
    }

    public function exportpetugas()
    {
        return Excel::download(new PetugasExport, 'Data Petugas.xlsx');
    }

    public function get_dtpetugas(Request $request)
    {
        $columns = array(
            'no',
            'username',
            'email',
            'nama',
            'role_jabatan',
            'kantor'
        );

        $totalPelayanan = Petugas::count();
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
            $datas = Petugas::with('kantor', 'petugas_role')->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  Petugas::with('kantor', 'petugas_role')->where(function ($query) use ($search) {
                $query->whereRaw('lower(username) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('nik LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamatemail) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('superadmin LIKE (?)', "%{$search}%");
            })
                ->orWhereHas('kantor', function ($query) use ($search) {
                    $query->whereRaw('lower(unitkerja) LIKE (?)', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = Petugas::with('kantor', 'petugas_role')->where(function ($query) use ($search) {
                $query->whereRaw('lower(username) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('nik LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamatemail) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('superadmin LIKE (?)', "%{$search}%");
            })
                ->orWhereHas('kantor', function ($query) use ($search) {
                    $query->whereRaw('lower(unitkerja) LIKE (?)', "%{$search}%");
                })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->inputtime = date('Y-m-d', strtotime($object->inputtime));
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->userid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editpetugas/' . $object->userid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->userid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
                // if($object->superadmin){
                //     $object->superadmin  = "True";
                // } else {
                //     $object->superadmin = "False";
                // }
                $object->unitkerja = "";
                if ($object->kantor) {
                    $object->unitkerja = $object->kantor->unitkerja;
                }
                $object->aktif = $object->aktif ? "Aktif" : "Tidak Aktif";
                // $object->getStatusEsign(true);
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

    public function detailpetugas(Request $request)
    {
        $data = $this->model::with('kantor', 'is_oc', 'petugas_role', 'petugas_aktif', 'petugas_jabatan', 'petugas_superadmin')->where('userid', $request->id)->first();

        echo json_encode($data->getStatusEsign());
    }

    public function detailuser(Request $request)
    {
        $data = $this->model->where('userid', $request->id)->first();
        if ($data->srcfoto) {
            $data->srcfoto = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $data->srcfoto);
        }
        echo json_encode($data);
    }

    public function storepetugas(Request $request)
    {
        $model = new Petugas;
        $model->username = $request->username;
        $model->nik = $request->nik;
        $model->noktp = $request->noktp;
        $model->nohp = $request->nohp;
        $model->nama = $request->nama;
        $model->kantorid = $request->kantorid;
        $model->superadmin = $request->superadmin;
        $model->aktif = $request->aktif;
        $model->is_oc = $request->is_oc;
        $model->role_jabatan  = $request->role;
        $model->alamatemail = $request->alamatemail;
        $model->password = crypt($request->password, '');
        $model->jabatanid = isset($request->esignable) ? 1 : 0;
        $model->last_password_update_date = Carbon::now();

        if ($model->save()) {
            session()->flash('success', 'Tambah petugas berhasil!');
        }

        return redirect("superadmin/petugas");
    }

    public function editpetugas($id)
    {
        $data = Petugas::with('kantor')->findOrFail($id);
        $dataKantor = Kantor::all();
        $data_is_oc = Is_Oc::all();
        $data_petugas_superadmin = PetugasSuperadmin::all();
        $data_petugas_role = PetugasRole::all();
        $data_petugas_aktif = PetugasAktif::all();
        $data_petugas_jabatan = PetugasJabatan::all();

        return view("superadmin.formpetugas", compact('dataKantor', 'data_is_oc', 'data_petugas_superadmin', 'data_petugas_role', 'data_petugas_aktif', 'data_petugas_jabatan', 'data'));
    }

    public function updatepetugas(Request $request, $id)
    {

        $model = Petugas::find($id);
        $model->username = $request->username;
        $model->nik = $request->nik;
        $model->noktp = $request->noktp;
        $model->nohp = $request->nohp;
        $model->nama = $request->nama;
        $model->kantorid = $request->kantorid;
        $model->superadmin = $request->superadmin;
        $model->aktif = $request->aktif;
        $model->is_oc = $request->is_oc;
        $model->role_jabatan  = $request->role;
        $model->alamatemail = $request->alamatemail;
        $model->jabatanid = isset($request->esignable) ? 1 : 0;
        $model->last_password_update_date = Carbon::now();

        if (!empty($request->password)) $model->password = crypt($request->password, '');
        if ($model->save()) {
            session()->flash('success', 'Edit petugas berhasil!');
        }

        return redirect("superadmin/petugas");
    }

    public function deletepetugas(Request $request)
    {
        $data = Petugas::find($request->id);

        $history = new PetugasHistory;
        $history->userid = $data->userid;
        $history->username = $data->username;
        $history->nik = $data->nik;
        $history->nama = $data->nama;
        $history->kantorid = $data->kantorid;
        $history->superadmin = $data->superadmin;
        $history->aktif = $data->aktif;
        $history->alamatemail = $data->alamatemail;
        $history->password = $data->password;
        $history->nip_hapus = auth()->user()->nik;
        if ($history->save()) {
            $data->delete();
            $response['title'] = "Berhasil!";
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
            $response['constraint'] = false;
        }

        echo json_encode($response);
    }

    public function get_dtuser(Request $request)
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

    public function edituser($id)
    {
        $dataJenis = JenisWajibPajak::all();
        $data = User::find($id);

        return view("superadmin.formuser", compact('dataJenis', 'data'));
    }

    public function updateuser(Request $request, $id)
    {
        DB::beginTransaction();
        // dd($request->all());
        try {
            $model = User::findOrFail($id);

            $model->nik_npwp_nokehakiman = $request->nik_npwp_nokehakiman;
            $model->jeniswp = $request->jeniswp;
            $model->grupid = 3;
            $model->nama = $request->nama;
            $model->namatengah = $request->namatengah;
            $model->namaakhir = $request->namaakhir;
            $model->alamat = $request->alamat;
            $model->rt = $request->rt;
            $model->rw = $request->rw;
            $model->kdpos = $request->kdpos;
            $model->srcfoto = $request->srcfoto;
            $model->alamatemail = $request->alamatemail;
            $model->nohp = $request->nohp;
            $model->telp = $request->telp;
            if (!empty($request->password)) {
                $new_password = crypt($request->password, '');

                $history = new UserHistory;
                $history->userid = $model->userid;
                $history->alamat_email = $model->alamatemail;
                $history->old_password = $model->password;
                $history->new_password = $new_password;
                $history->nip_ubah = auth()->user()->nik;

                $model->password = $new_password;
                $model->tglresetpassword = now();

                $history->save();
            }

            if ($model->save()) {
                session()->flash('success', 'Edit User berhasil!');
            }
            DB::commit();
            return redirect("superadmin/user");

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors([Str::contains($e->getMessage(), 'REGISTRASI.IDX_UNX_EMAIL') ? 'Email telah digunakan' : 'Terjadi kesalahan saat memparsing data']);
        }
    }

    public function deleteuser(Request $request)
    {
        $data = User::find($request->id);
        $data->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";
        $response['constraint'] = false;

        echo json_encode($response);
    }

    public function get_dtppat(Request $request)
    {
        $columns = array(
            'no',
            'userid',
            'nama',
            'nama_bpn',
            'alamat_kantor',
            'nik',
            'alamatemail',
        );

        $totalPelayanan = PPAT::all()->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'nama_bpn';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = PPAT::offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  PPAT::where(function ($query) use ($search) {
                $query->whereRaw('userid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama_bpn) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nik) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamatemail) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat_kantor) LIKE (?)', "%{$search}%");
            })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = PPAT::where(function ($query) use ($search) {
                $query->whereRaw('userid LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(nama_bpn) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(alamat_kantor) LIKE (?)', "%{$search}%");
            })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->userid . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editppat/' . $object->userid) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->userid . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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

    public function detailppat(Request $request)
    {
        $data = $this->model->where('userid', $request->id)->first();
        if ($data->srcfoto) {
            $data->srcfoto = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $data->srcfoto);
        }
        echo json_encode($data);
    }

    public function storeppat(Request $request)
    {
        $model = new PPAT;
        $model->nik = $request->nik;
        $model->npwp = $request->npwp;
        $model->no_id = $request->no_id;
        $model->no_sk = $request->no_sk;
        $model->alamat_kantor = $request->alamat_kantor;
        $model->wilayah_tugas = $request->wilayah_tugas;
        $model->nama = $request->nama;
        $model->nama_bpn = $request->nama_bpn;
        $model->alamat = $request->alamat;
        $model->rt = $request->rt;
        $model->rw = $request->rw;
        $model->kdpos = $request->kdpos;
        $model->kelurahan = $request->kelurahan;
        $model->kecamatan = $request->kecamatan;
        $model->kabkot = $request->kabkot;
        $model->provinsi = $request->provinsi;
        $model->alamatemail = $request->alamatemail;
        $model->tglregistrasi = $request->tglregistrasi;
        $model->tglaktivasi = $request->tglaktivasi;
        $model->nohp = $request->nohp;
        $model->telp = $request->telp;
        $model->aktif = $request->aktif;
        $model->alamatemail = $request->alamatemail;
        $model->srcfoto = $request->srcfoto;
        $model->password = crypt($request->password, '');

        if ($model->save()) {
            session()->flash('success', 'Tambah PPAT berhasil!');
        }

        return redirect("superadmin/ppat");
    }

    public function editppat($id)
    {
        $data = PPAT::findOrFail($id);

        return view("superadmin.formppat", compact('data'));
    }

    public function updateppat(Request $request, $id)
    {
        $model = PPAT::findOrFail($id);
        $model->nik = $request->nik;
        $model->npwp = $request->npwp;
        $model->no_id = $request->no_id;
        $model->no_sk = $request->no_sk;
        $model->alamat_kantor = $request->alamat_kantor;
        $model->wilayah_tugas = $request->wilayah_tugas;
        $model->nama = $request->nama;
        $model->nama_bpn = $request->nama_bpn;
        $model->alamat = $request->alamat;
        $model->rt = $request->rt;
        $model->rw = $request->rw;
        $model->kdpos = $request->kdpos;
        $model->kelurahan = $request->kelurahan;
        $model->kecamatan = $request->kecamatan;
        $model->kabkot = $request->kabkot;
        $model->provinsi = $request->provinsi;
        $model->alamatemail = $request->alamatemail;
        $model->tglregistrasi = $request->tglregistrasi;
        $model->tglaktivasi = $request->tglaktivasi;
        $model->nohp = $request->nohp;
        $model->telp = $request->telp;
        $model->aktif = $request->aktif;
        $model->alamatemail = $request->alamatemail;
        $model->srcfoto = $request->srcfoto;
        if (!empty($request->password)) $model->password = crypt($request->password, '');

        if ($model->save()) {
            session()->flash('success', 'Edit PPAT berhasil!');
        }

        return redirect("superadmin/ppat");
    }

    public function deleteppat(Request $request)
    {
        $data = PPAT::find($request->id);

        $history = new PPATHistory;
        $history->userid = $data->userid;
        $history->nik = $data->nik;
        $history->npwp = $data->npwp;
        $history->no_id = $data->no_id;
        $history->no_sk = $data->no_sk;
        $history->alamat_kantor = $data->alamat_kantor;
        $history->wilayah_tugas = $data->wilayah_tugas;
        $history->nama = $data->nama;
        $history->nama_bpn = $data->nama_bpn;
        $history->alamat = $data->alamat;
        $history->rt = $data->rt;
        $history->rw = $data->rw;
        $history->kdpos = $data->kdpos;
        $history->kelurahan = $data->kelurahan;
        $history->kecamatan = $data->kecamatan;
        $history->kabkot = $data->kabkot;
        $history->provinsi = $data->provinsi;
        $history->alamatemail = $data->alamatemail;
        $history->tglregistrasi = $data->tglregistrasi;
        $history->tglaktivasi = $data->tglaktivasi;
        $history->nohp = $data->nohp;
        $history->telp = $data->telp;
        $history->aktif = $data->aktif;
        $history->alamatemail = $data->alamatemail;
        $history->password = crypt($data->password, '');
        if ($history->save()) {
            $data->delete();
            $response['title'] = "Berhasil!";
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
            $response['constraint'] = false;
        }

        echo json_encode($response);
    }

    public function get_dtsptpd(Request $request)
    {
        $columns = array(
            'no',
            'jenispajak',
            'kodeinfo',
            'nama',
            'satuan',
            'tipe',
            'mandatory',
        );

        $totalPelayanan = RefInfoSptpd::all()->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'kodeinfo';
            $dir = 'asc';
        }
        if (empty($request->input('search.value'))) {
            $datas = RefInfoSptpd::with('jenispajak')
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();
        } else {
            $search = $request->input('search.value');
            $datas =  RefInfoSptpd::with('jenispajak')
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(kodeinfo) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(satuan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tipe) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('mandatory LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('jenispajak', function ($query) use ($search) {
                    $query->whereRaw('lower(jenispajak) LIKE (?)', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir)
                ->get();

            $totalFiltered = RefInfoSptpd::with('jenispajak')
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(kodeinfo) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nama) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(satuan) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tipe) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('mandatory LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('jenispajak', function ($query) use ($search) {
                    $query->whereRaw('lower(jenispajak) LIKE (?)', "%{$search}%");
                })
                ->count();
        }
        $data = array();
        if (!empty($datas)) {
            foreach ($datas as $object) {
                $object->keterangan = '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return detail(' . $object->id . ');" title="Lihat Detail"><i class="glyphicon glyphicon-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editsptpd/' . $object->id) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->id . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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

    public function detailsptpd(Request $request)
    {
        $data = $this->model->with('jenispajak')->where('id', $request->id)->first();
        $data->jenispajak;

        echo json_encode($data);
    }

    public function storesptpd(Request $request)
    {
        $model = new RefInfoSptpd;
        $model->jenispajak = $request->jenispajak;
        $model->kodeinfo = $request->kodeinfo;
        $model->nama = $request->nama;
        $model->satuan = $request->satuan;
        $model->tipe = $request->tipe;
        $model->mandatory = $request->mandatory;
        if ($model->save()) {
            session()->flash('success', 'Tambah info SPTPD berhasil!');
        }

        return redirect("superadmin/sptpd");
    }

    public function editsptpd($id)
    {
        $data = RefInfoSPTPD::findOrFail($id);
        $dataJenis = JenisPajak::all();

        return view("superadmin.formsptpd", compact('dataJenis', 'data'));
    }

    public function updatesptpd(Request $request, $id)
    {
        $model = RefInfoSPTPD::findOrFail($id);
        $model->jenispajak = $request->jenispajak;
        $model->kodeinfo = $request->kodeinfo;
        $model->nama = $request->nama;
        $model->satuan = $request->satuan;
        $model->tipe = $request->tipe;
        $model->mandatory = $request->mandatory;

        if ($model->save()) {
            session()->flash('success', 'Edit Info SPTPD berhasil!');
        }

        return redirect("superadmin/sptpd");
    }

    public function deletesptpd(Request $request)
    {
        $data = RefInfoSPTPD::findOrFail($request->id);

        $history = new RefInfoSPTPDHistory;
        $history->id = $data->id;
        $history->jenispajak = $data->jenispajak;
        $history->kodeinfo = $data->kodeinfo;
        $history->nama = $data->nama;
        $history->satuan = $data->satuan;
        $history->nosk = $request->nosk;
        $history->tipe = $data->tipe;
        $history->mandatory = $data->mandatory;
        if ($history->save()) {
            $data->delete();
            $response['title'] = "Berhasil!";
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
            $response['constraint'] = false;
        }

        echo json_encode($response);
    }

    public function updateinfoperwakilannegaraasing(Request $request, $idlist)
    {
        $model = PNAListPenerima::where('idlist', $idlist)->first();
        $model->kdnegara = $request->kdnegara;
        $model->noidcard = $request->noidcard;
        $model->namapna = $request->namapna;
        $model->jabatanpna = $request->jabatanpna;
        $model->alamatpna = $request->alamatpna;
        $model->isvalid = $request->isvalid;
        $model->nosk = $request->nosk;
        $model->tglsk = $request->tglsk;
        $model->nipinput = auth()->user()->nik;
        $model->berlakusampai = $request->berlakusampai;

        if ($request->hasFile('pdf')) {
            $dokumen = $request->file('pdf');
            $folder = 'data-pna';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            $filename = date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
            $dokumen->move($destination, $filename);
            $model->urlpdf = $filename;
        }

        if ($model->save()) {
            session()->flash('success', 'Ubah Info Perwakilan Negara Asing berhasil!');
        }

        return redirect("superadmin/infoperwakilannegaraasing");
    }

    public function storeinfoperwakilannegaraasing(Request $request)
    {
        $model = new PNAListPenerima;
        $model->kdnegara = $request->kdnegara;
        $model->noidcard = $request->noidcard;
        $model->namapna = $request->namapna;
        $model->jabatanpna = $request->jabatanpna;
        $model->alamatpna = $request->alamatpna;
        $model->isvalid = $request->isvalid;
        $model->tglsk = $request->tglsk;
        $model->nipinput = auth()->user()->nik;
        $model->nosk = $request->nipinput;
        $model->berlakusampai = $request->berlakusampai;

        if ($request->hasFile('pdf')) {
            $dokumen = $request->file('pdf');
            $folder = 'data-pna';
            $pajakonlinefiles = config('bprd.pajakonlinefiles');
            $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
            $filename = date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
            $dokumen->move($destination, $filename);
            $model->urlpdf = $filename;
        }

        if ($model->save()) {
            session()->flash('success', 'Tambah Info Perwakilan Negara Asing berhasil!');
        }

        return redirect("superadmin/infoperwakilannegaraasing");
    }

    public function editinfoperwakilannegaraasing($idlist)
    {
        $data = PNAListPenerima::where('idlist', $idlist)->first();

        return view("superadmin/forminfoperwakilannegaraasing", compact('data'));
    }

    function detailinfoperwakilannegaraasing(Request $request)
    {
        $data = $this->model->where('idlist', $request->idlist)->first();

        return response()->json($data);
    }

    function deleteinfoperwakilannegaraasing(Request $request)
    {
        $this->model->where('idlist', $request->idlist)->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";
        $response['constraint'] = false;

        echo json_encode($response);
    }

    public function editkanalpembayaran($id)
    {
        $data = CaraBayar::findOrFail($id);

        return view("superadmin/formkanalpembayaran", compact('data'));
    }

    public function storekanalpembayaran(Request $request)
    {
        $cara_bayar = new CaraBayar;
        $cara_bayar->deskripsi = $request->deskripsi;
        $cara_bayar->isparent = 1;

        if ($cara_bayar->save()) {
            session()->flash('success', 'Tambah Kanal Pembayaran berhasil!');
        }

        return redirect("superadmin/kanalpembayaran");
    }

    public function updatekanalpembayaran(Request $request, $carabayarid)
    {
        $cara_bayar = CaraBayar::findOrFail($carabayarid);
        $cara_bayar->deskripsi = $request->deskripsi;
        $cara_bayar->isparent = 1;

        if ($cara_bayar->update()) {
            session()->flash('success', 'Ubah Kanal Pembayaran berhasil!');
        }

        return redirect("superadmin/kanalpembayaran");
    }

    public function deletekanalpembayaran(Request $request)
    {
        $this->model->where('carabayarid', $request->carabayarid)->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";
        $response['constraint'] = false;

        echo json_encode($response);
    }

    public function editbankpembayaran($id)
    {
        $data = CaraBayar::findOrFail($id);

        return view("superadmin/formbankpembayaran", compact('data'));
    }

    public function storebankpembayaran(Request $request)
    {
        $cara_bayar = new CaraBayar;
        $cara_bayar->deskripsi = $request->deskripsi;
        $cara_bayar->isparent = 0;
        $cara_bayar->isaktif = $request->isaktif;
        $cara_bayar->parentid = $request->carabayar;

        if ($cara_bayar->save()) {
            session()->flash('success', 'Tambah Bank Pembayaran berhasil!');
        }

        return redirect("superadmin/bankpembayaran");
    }

    public function updatebankpembayaran(Request $request, $carabayarid)
    {
        $cara_bayar = CaraBayar::findOrFail($carabayarid);
        $cara_bayar->deskripsi = $request->deskripsi;
        $cara_bayar->isparent = 0;
        $cara_bayar->isaktif = $request->isaktif;
        $cara_bayar->parentid = $request->carabayar;

        if ($cara_bayar->update()) {
            session()->flash('success', 'Ubah Kanal Pembayaran berhasil!');
        }

        return redirect("superadmin/bankpembayaran");
    }

    public function deletebankpembayaran(Request $request)
    {
        $this->model->where('carabayarid', $request->carabayarid)->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";
        $response['constraint'] = false;

        echo json_encode($response);
    }

    public function get_datatable_nama_bank(Request $request, $carabayarid)
    {
        $columns = [
            0 => 'no',
            1 => 'deskripsi',
            2 => 'status',
            3 => 'option'
        ];

        $total_get_datatable_nama_bank = CaraBayar::where('parentid', $carabayarid)->count();

        $total_filtered = $total_get_datatable_nama_bank;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $get_datatable_nama_banks = CaraBayar::where('parentid', $carabayarid)
                    ->offset($start)
                    ->limit($limit)
                    ->get();
            } else {
                $get_datatable_nama_banks = CaraBayar::where('parentid', $carabayarid)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $get_datatable_nama_bank = CaraBayar::where('parentid', $carabayarid)
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(deskripsi) LIKE (?)', "%{$search}%");
                });

            $total_filtered = $get_datatable_nama_bank->count();

            if ($order == 'no') {
                $get_datatable_nama_banks = $get_datatable_nama_bank
                    ->offset($start)
                    ->limit($limit)
                    ->get();
            } else {
                $get_datatable_nama_banks = $get_datatable_nama_bank
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $data = [];

        if (!empty($get_datatable_nama_banks)) {
            foreach ($get_datatable_nama_banks as $get_datatable_nama_bank) {
                $nestedData['deskripsi'] = $get_datatable_nama_bank->deskripsi;
                if ($get_datatable_nama_bank->isaktif == 1) {
                    $nestedData['status'] = 'Ya';
                }
                if ($get_datatable_nama_bank->isaktif == 0) {
                    $nestedData['status'] = 'Tidak';
                }
                $nestedData['option'] = '&nbsp;&nbsp; <a href="javascript:void(0)" onclick="hapus(' . $get_datatable_nama_bank->carabayarid . ')"><i class="glyphicon glyphicon-trash"></i></a>
                                         &nbsp;&nbsp; <a href="/superadmin/editbankpembayaran/' . $get_datatable_nama_bank->carabayarid . '"><i class="glyphicon glyphicon-edit"></i></a>';
                $data[] = $nestedData;
            }
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($total_get_datatable_nama_bank),
            "recordsFiltered" => intval($total_filtered),
            "data" => $data,
        );

        return response()->json($json_data);
    }

    public function storepetunjukpembayaran(Request $request)
    {
        $petunjukbayar = new PetunjukBayar;
        $petunjukbayar->carabayarid = $request->bank;
        $petunjukbayar->deskripsi = $request->petunjukbayar;
        $petunjukbayar->nomor = $request->nomor;

        if ($petunjukbayar->save()) {
            session()->flash('success', 'Tambah Petunjuk Pembayaran berhasil!');
        }

        return redirect("superadmin/petunjukpembayaran");
    }

    public function updatepetunjukpembayaran(Request $request, $id)
    {
        $petunjukbayar = PetunjukBayar::findOrFail($id);
        $petunjukbayar->deskripsi = $request->petunjukbayar;
        $petunjukbayar->save();

        if ($petunjukbayar->save()) {
            session()->flash('success', 'Update Petunjuk Pembayaran berhasil!');
        }

        return redirect("superadmin/petunjukpembayaran");
    }

    public function deletepetunjukpembayaran(Request $request)
    {
        $this->model->where('petunjukbayarid', $request->petunjukbayarid)->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";
        $response['constraint'] = false;

        echo json_encode($response);
    }


    public function editpetunjukpembayaran($id)
    {
        $data = PetunjukBayar::findOrFail($id);

        return view("superadmin/formpetunjukpembayaran", compact('data'));
    }

    public function petunjuk_bayar(Request $request)
    {
        $carabayar = CaraBayar::where('carabayarid', $request->id)->first();
        $html  = '<tr class="tr-pembayaran">
                    <th>No</th>
                    <th>Cara Pembayaran</th>
                    <th></th>
                 </tr>';

        $nomor = 0;
        foreach ($carabayar->petunjukbayar as $caranya) {
            $nomor = $caranya->nomor;
            $html .= '<tr class="tr-pembayaran">' .
                '<td>' . $caranya->nomor . '</td>' .
                '<td>' . $caranya->deskripsi . '</td>' .
                '<td>
                            <a href="javascript:void(0)" onclick="hapus(' . $caranya->petunjukbayarid . ')"><i class="glyphicon glyphicon-trash"></i></a>
                            &nbsp;&nbsp;<a href="/superadmin/editpetunjukpembayaran/' . $caranya->petunjukbayarid . '"><i class="glyphicon glyphicon-edit"></i></a>
                        </td>' .
                '</tr>';
        }
        $html .= '<tr class="tr-pembayaran">' .
            '<td> <input type="hidden" name="nomor" value=' . $nomor . '> </td>' .
            '</tr>';

        return $html;
    }

    public function get_dtjpelayanandetail(Request $request)
    {
        $columns = array(
            'no',
            'nm_pelayanan_detail',
            'urut_detail_pelayanan',
            'max_persen',
            'status_aktif',
            'nama_pergub',
        );

        $model = new RefJenisPelayananDetailCT;
        $totalPelayanan = $model
            ->where('id_jns_pelayanan', $request->id_jns_pelayanan)
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'max_persen';
            $dir = 'asc';
        }

        $query = $model->with('jenis_pelayanan')
            ->where('id_jns_pelayanan', $request->id_jns_pelayanan)
            ->orderBy('id_jns_pajak', 'asc')
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->with('jenis_pelayanan')
                ->where('id_jns_pelayanan', $request->id_jns_pelayanan)
                ->orderBy('id_jns_pajak', 'asc')
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(nm_pelayanan_detail) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('urut_detail_pelayanan LIKE (?)', "%{$search}%")
                        ->orWhereRaw('max_persen LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nama_pergub) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('status_aktif LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();
        }
        $data = $query->get();

        if (!empty($data)) {
            foreach ($data as $object) {
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editjpelayanandetail/' . $object->id_jns_pelayanan_det) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->id_jns_pelayanan_det . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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

    public function storejpelayanandetail(Request $request)
    {
        $urut_detail_pelayanan = str_pad($request->urut_detail_pelayanan, 2, "0", STR_PAD_LEFT);
        $id = (string) $request->id_jns_pelayanan . $urut_detail_pelayanan;
        $model = new RefJenisPelayananDetailCT;

        $model->id_jns_pelayanan = $request->id_jns_pelayanan;
        $model->id_jns_pelayanan_det = $id;
        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->urut = $request->urut;
        $model->nama = $request->nama;
        $model->urut_detail_pelayanan = $request->urut_detail_pelayanan;
        $model->nm_pelayanan_detail = $request->nm_pelayanan_detail;
        $model->status_aktif = $request->status_aktif;
        $model->nama_pergub = $request->nama_pergub;
        $model->max_persen = $request->max_persen;

        if ($model->save()) {
            session()->flash('success', 'Tambah  jenis pelayanan detail berhasil!');
        }

        return redirect("superadmin/jpelayanandetail");
    }

    public function editjpelayanandetail($id)
    {
        $data = RefJenisPelayananDetailCT::with('jenis_pajak')->findOrFail($id);
        $pajak = RefJenisPajakCT::all();

        return view("superadmin.formjpelayanandetail", compact('data', 'pajak'));
    }

    public function updatejpelayanandetail(Request $request, $id)
    {
        $id_jns_pelayanan_det = (string) $request->id_jns_pelayanan . '0' . (string) $request->urut_detail_pelayanan;
        $model = RefJenisPelayananDetailCT::find($id);

        $model->id_jns_pelayanan = $request->id_jns_pelayanan;
        $model->id_jns_pelayanan_det = $id_jns_pelayanan_det;
        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->urut = $request->urut;
        $model->nama = $request->nama;
        $model->urut_detail_pelayanan = $request->urut_detail_pelayanan;
        $model->nm_pelayanan_detail = $request->nm_pelayanan_detail;
        $model->status_aktif = $request->status_aktif;
        $model->nama_pergub = $request->nama_pergub;
        $model->max_persen = $request->max_persen;

        if ($model->save()) {
            session()->flash('success', 'Update jenis pelayanan detail berhasil!');
        }

        return redirect('superadmin/jpelayanandetail');
    }

    public function deletejpelayanandetail(Request $request)
    {
        $model = $this->model->findOrFail($request->id);
        $dokumen = RefTemplateDokumenPelayanan::where('id_jns_pajak', $model->id_jns_pajak)
            ->where('urut_pelayanan', $model->urut)
            ->where('urut_detail_pelayanan', $model->urut_detail_pelayanan)
            ->get();
        foreach ($dokumen as $dok) {
            $dok->delete();
        }
        $model->delete();
        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";

        echo json_encode($response);
    }

    public function getPelayanan(Request $request)
    {
        $pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $request->id);
        if (!$request->withNonactive) {
            $pelayanan = $pelayanan->where('status_aktif', 'Y');
        }
        $pelayanan = $pelayanan->get();

        return response()->json($pelayanan);
    }

    public function getDetail(Request $request)
    {
        $detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $request->id)->where('status_aktif', 'Y')->get();
        return response()->json($detail);
    }

    public function getNoUrutDokumen(Request $request)
    {
        $detail_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id)->first();
        $dokumen = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $detail_pelayanan->urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->orderBy('urut_dokumen', 'asc')
            ->get();

        return response()->json($dokumen);
    }

    public function get_dtdokumenpelayanan(Request $request)
    {
        $columns = array(
            'no',
            'lampiran_dokumen',
            'urut_dokumen',
            'nm_sub_detail',
            'optional',
        );

        $detail_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id_jns_pelayanan_det)->first();
        $model = new RefTemplateDokumenPelayanan;
        $totalPelayanan = $model
            ->where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $detail_pelayanan->urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->orderBy('urut_dokumen', 'asc')
            ->get()->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'urut_dokumen';
            $dir = 'asc';
        }

        $query = $model
            ->where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
            ->where('urut_pelayanan', $detail_pelayanan->urut)
            ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
            ->orderBy('urut_dokumen', 'asc')
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->where('id_jns_pajak', $detail_pelayanan->id_jns_pajak)
                ->where('urut_pelayanan', $detail_pelayanan->urut)
                ->where('urut_detail_pelayanan', $detail_pelayanan->urut_detail_pelayanan)
                ->orderBy('urut_dokumen', 'asc')
                ->orWhere(function ($query) use ($search) {
                    $query->whereRaw('lower(nama_pelayanan) LIKE (?)', "%{$search}%")
                        ->orwhereRaw('lower(lampiran_dokumen) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('urut_dokumen LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nm_sub_detail) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(ket_optional) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();
        }
        $data = $query->get();
        if (!empty($data)) {
            foreach ($data as $object) {
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editdokumenpelayanan/' . $object->id_template_dok_pel) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->id_template_dok_pel . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
                $object->ket_optional = $object->ket_optional == 1 ? "Mandatory" : $object->ket_optional;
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

    public function storedokumenpelayanan(Request $request)
    {
        $model = new RefTemplateDokumenPelayanan;
        $detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id_jns_pelayanan_det)->firstOrFail();
        $urut = str_pad($detail->urut, 2, "0", STR_PAD_LEFT);
        $urut_detail_pelayanan = str_pad($detail->urut_detail_pelayanan, 2, "0", STR_PAD_LEFT);
        $urut_dokumen = str_pad($request->urut_dokumen, 2, "0", STR_PAD_LEFT);

        $id = $request->id_jns_pajak . $urut . $urut_detail_pelayanan . $urut_dokumen . $request->urut_sub_detail;

        $model->id_template_dok_pel = $id;
        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->nama_pelayanan = $request->nama_pelayanan;
        $model->urut_pelayanan = $detail->urut;
        $model->nm_pelayanan_detail = $detail->nm_pelayanan_detail;
        $model->urut_detail_pelayanan = $detail->urut_detail_pelayanan;
        $model->urut_dokumen = $request->urut_dokumen;
        $model->lampiran_dokumen = $request->lampiran_dokumen;
        $model->urut_sub_detail = $request->urut_sub_detail;
        $model->nm_sub_detail = $request->nm_sub_detail;
        $model->ket_optional = $request->ket_optional;
        // $model->id_jenis_dokumen = 9999;

        if ($model->save()) {
            session()->flash('success', 'Tambah dokumen pelayanan berhasil!');
        }

        return redirect("superadmin/dokumenpelayanan");
    }

    public function editdokumenpelayanan($id)
    {
        $pajak = RefJenisPajakCT::all();
        $data = RefTemplateDokumenPelayanan::where('id_template_dok_pel', $id)->first();

        return view("superadmin.formdokumenpelayanan", compact('pajak', 'data'));
    }


    public function updatedokumenpelayanan(Request $request, $id)
    {
        $model = RefTemplateDokumenPelayanan::findOrFail($id);
        $detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan_det', $request->id_jns_pelayanan_det)->firstOrFail();

        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->nama_pelayanan = $request->nama_pelayanan;
        $model->urut_pelayanan = $detail->urut;
        $model->nm_pelayanan_detail = $detail->nm_pelayanan_detail;
        $model->urut_detail_pelayanan = $detail->urut_detail_pelayanan;
        $model->urut_dokumen = $request->urut_dokumen;
        $model->lampiran_dokumen = $request->lampiran_dokumen;
        $model->urut_sub_detail = $request->urut_sub_detail;
        $model->nm_sub_detail = $request->nm_sub_detail;
        $model->ket_optional = $request->ket_optional;
        $model->id_jenis_dokumen = 9999;

        if ($model->save()) {
            session()->flash('success', 'Update dokumen pelayanan berhasil!');
        }

        return redirect("superadmin/dokumenpelayanan");
    }

    public function deletedokumenpelayanan(Request $request)
    {
        RefTemplateDokumenPelayanan::findOrFail($request->id)->delete();

        $response['title'] = "Berhasil!";
        $response['text'] = "Data berhasil di hapus!";
        $response['type'] = "success";

        echo json_encode($response);
    }

    public function get_dtjenispelayanan(Request $request)
    {
        $columns = array(
            'no',
            'nama',
            'urut',
            'status_aktif',
        );

        $model = new RefJenisPelayananCT;
        $totalPelayanan = $model
            ->where('id_jns_pajak', $request->id)
            ->count();
        $totalFiltered = $totalPelayanan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');

        if ($order == 'no') {
            $order = 'urut';
            $dir = 'asc';
        }

        $query = $model
            ->where('id_jns_pajak', $request->id)
            ->offset($start)
            ->limit($limit)
            ->orderBy($order, $dir);

        $search = $request->input('search.value');
        if (!empty($search)) {
            $querySearch = $model
                ->where('id_jns_pajak', $request->id)
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(nm_pelayanan_detail) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('urut_detail_pelayanan LIKE (?)', "%{$search}%")
                        ->orWhereRaw('max_persen LIKE (?)', "%{$search}%")
                        ->orWhereRaw('status_aktif LIKE (?)', "%{$search}%");
                })
                ->orWhereHas('jenis_pelayanan', function ($query) use ($search) {
                    $query->whereRaw('lower(nama) LIKE (?)', "%{$search}%");
                });

            $query = $querySearch->offset($start)
                ->limit($limit)
                ->orderBy($order, $dir);

            $totalFiltered = $querySearch->count();
        }
        $data = $query->get();

        if (!empty($data)) {
            foreach ($data as $object) {
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="' . url('superadmin/editjenispelayanan/' . $object->id_jns_pelayanan) . '"  title="Edit"><i class="glyphicon glyphicon-edit"></i></a>';
                $object->action .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return hapus(' . $object->id_jns_pelayanan . ');" title="Hapus"><i class="glyphicon glyphicon-trash"></i></a>';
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

    public function storejenispelayanan(Request $request)
    {
        $urut = str_pad($request->urut, 3, "0", STR_PAD_LEFT);
        $id = (string) $request->id_jns_pajak . $urut;
        $model = new RefJenisPelayananCT;

        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->id_jns_pelayanan = $id;
        $model->urut = $request->urut;
        $model->nama = $request->nama;
        $model->status_aktif = $request->status_aktif;

        if ($model->save()) {
            session()->flash('success', 'Tambah jenis pelayanan berhasil!');
        }

        return redirect("superadmin/jenispelayanan");
    }

    public function editjenispelayanan($id)
    {
        $data = RefJenisPelayananCT::with('jenis_pajak')->findOrFail($id);
        $pajak = RefJenisPajakCT::all();

        return view("superadmin.formjenispelayanan", compact('data', 'pajak'));
    }

    public function updatejenispelayanan(Request $request, $id)
    {
        $urut = str_pad($request->urut, 3, "0", STR_PAD_LEFT);
        $id = (string) $request->id_jns_pajak . $urut;
        $model = RefJenisPelayananCT::find($id);

        $model->id_jns_pajak = $request->id_jns_pajak;
        $model->id_jns_pelayanan = $id;
        $model->urut = $request->urut;
        $model->nama = $request->nama;
        $model->status_aktif = $request->status_aktif;

        if ($model->save()) {
            session()->flash('success', 'Update jenis pelayanan detail berhasil!');
        }

        return redirect('superadmin/jenispelayanan');
    }

    public function deletejenispelayanan(Request $request)
    {
        DB::beginTransaction();
        try {
            $model = RefJenisPelayananCT::with('jenis_pelayanan_detail')->findOrFail($request->id);
            foreach ($model->jenis_pelayanan_detail as $detail) {
                $dokumen = RefTemplateDokumenPelayanan::where('id_jns_pajak', $detail->id_jns_pajak)
                    ->where('urut_pelayanan', $detail->urut)
                    ->where('urut_detail_pelayanan', $detail->urut_detail_pelayanan)
                    ->get();
                foreach ($dokumen as $dok) {
                    $dok->delete();
                }
                $detail->delete();
            }
            $model->delete();
            $response['title'] = "Berhasil!";
            $response['text'] = "Data berhasil di hapus!";
            $response['type'] = "success";
            echo json_encode($response);

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollback();
        }
    }
}
