<?php

namespace App\Http\Controllers\wp;

use App\Http\Controllers\Controller;
use App\Http\Requests\ValidateDetailPelaporan;
use App\Model\Berita;
use Illuminate\Http\Request;

use Session;

use App\Model\BPHTB;
use App\Model\User;
use App\Model\MBayarPajak;
use App\Model\PembayaranSP2D;
use App\Model\RefSP2D;
use App\Model\MSPTPDSP2D;
use App\Model\DBayarSPTPDSP2D;
use App\Model\PdkgSPTPDSP2D;
use App\Model\BillSP2D;
use App\Model\MSPTPDBulk;
use App\Model\RefPDKGSPTPD;

use Auth, DB, PDF, Validator, Zip, Importer;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $today = today()->format('Y-m-d H:i:s');
        $berita = Berita::where('status_aktif', 1)
            ->where('tanggal_mulai', '<=', $today)
            ->where(function($query) use ($today) {
                $query->where('tanggal_berakhir', '>=', $today);
                $query->orWhereNull('tanggal_berakhir');
            })
            ->orderBy('tanggal_rekam', 'desc')
            ->get();

        return view('wp.homewp', compact('berita'));
    }

    public function aktivasi()
    {
        return view('wp.aktivasi');
    }

    public function edit($userid)
    {
        $user = User::where('userid', $userid)->first();

        return view('wp.profile_edit', compact('user'));
    }

    public function edit_user(Request $request, $userid)
    {
        $user = User::where('userid', $userid)->first();

        $user->nama = $request->nama;
        $user->alamat = $request->alamat;
        $user->rt = $request->rt;
        $user->rw = $request->rw;
        $user->kelurahan = $request->kelurahan;
        $user->kecamatan = $request->kecamatan;
        $user->kdpos = $request->kdpos;
        $user->kabkot = $request->kabkot;
        $user->provinsi = $request->provinsi;
        $user->nohp = $request->nohp;
        if($request->alamatemail != $user->alamatemail) {
            $user->alamatemail = $request->alamatemail;
        }

        if ($user->save()) {
            session()->flash('success', 'Data Profile berhasil diupdate.');
            return redirect('/');
        } else {
            session()->flash('error', 'Data Profile gagal diupdate.');
            return redirect('/');
        }
    }

    public function change_password(Request $request)
    {
        $user = Auth::User();
        if (crypt($request->old_password, $user->password) == $user->password) {
            $user->password = crypt($request->new_password, '');
            if ($user->save()) {
                $data['success'] = true;
                $data['message'] = "Password berhasil diganti!";
            } else {
                $data['success'] = false;
                $data['message'] = "Password gagal diganti!";
            }
        } else {
            $data['success'] = false;
            $data['message'] = "Password lama tidak sesuai!";
        }
        echo json_encode($data);
    }

    public function detailObject(Request $request)
    {
        $objects = DB::select("SELECT p.USERID, p.DOKUMEN, k.UNITKERJA UNITKERJA,
                    v.* FROM VW_REF_SP2D v
                    LEFT JOIN TBL_D_PAJAK_USER p ON v.NOP = p.NOOBJEKPAJAK
                    LEFT JOIN TBL_REF_KANTOR k ON v.KODEUNIT = k.KODEUNIT_SP2D
                    WHERE v.NOP = '". $request->nop."'")[0];

        return json_encode($objects);
    }

    public function getDataTablePelaporan(Request $request, $slug, $nop)
    {
        $columns = array(
            0 => 'no',
            1 => 'tglentri',
            2 => 'nopd',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'status',
            6 => 'keterangan'
        );

        // OPTIONAL 1
        $totalDetailObjectPelaporan = DB::table('tbl_m_sptpd_sp2d a')
            ->select('a.*', 'b.keterangan')
            ->leftJoin('tbl_ref_status_sptpd b', 'b.id', '=', 'a.status')
            ->where('nopd', $nop)
            ->count();

        // OPTIONAL
        $totalFiltered = $totalDetailObjectPelaporan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $detailObjectPelaporans = DB::table('tbl_m_sptpd_sp2d a')
                    ->select('a.*', 'b.keterangan')
                    ->leftJoin('tbl_ref_status_sptpd b', 'b.id', '=', 'a.status')
                    ->where('nopd', $nop)
                    ->offset($start)
                    ->limit($limit)
                    ->get();
            } else {
                $detailObjectPelaporans =  DB::table('tbl_m_sptpd_sp2d a')
                    ->select('a.*', 'b.keterangan')
                    ->leftJoin('tbl_ref_status_sptpd b', 'b.id', '=', 'a.status')
                    ->where('nopd', $nop)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $detailObjectPelaporan = DB::table('tbl_m_sptpd_sp2d a')
                ->select('a.*', 'b.keterangan')
                ->leftJoin('tbl_ref_status_sptpd b', 'b.id', '=', 'a.status')
                ->where('nopd', $nop)
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tanggalinput) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(nomorobjekpajak) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                            ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%");
            });

            $totalFiltered = $detailObjectPelaporan->count();

            if ($order == 'no') {
                $detailObjectPelaporans = $detailObjectPelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $detailObjectPelaporans = $detailObjectPelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }

        }

        $nopHasQoute = '\''.$nop.'\'';

        $data = array();
        if (!empty($detailObjectPelaporans)) {
            foreach ($detailObjectPelaporans as $detailObjectPelaporan) {

                $nestedData['tglentri'] = $detailObjectPelaporan->tglentri;
                $nestedData['nopd'] = $detailObjectPelaporan->nopd;
                $nestedData['masapajak'] = bulan($detailObjectPelaporan->masapajak);
                $nestedData['tahunpajak'] = $detailObjectPelaporan->tahunpajak;
                $nestedData['status'] = $detailObjectPelaporan->keterangan;

                switch ($detailObjectPelaporan->status) {
                    case 0:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" onclick="triggerKirimBerkas('.$detailObjectPelaporan->id.')" title="kirim berkas" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-ok"></i> </a>'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" title="edit" href="/wp/'.$slug.'/'.$detailObjectPelaporan->nopd.'/'.$detailObjectPelaporan->id.'/'.$detailObjectPelaporan->masapajak.'/'.$detailObjectPelaporan->tahunpajak.'/edit_pelaporan_sptpd"><i class="glyphicon glyphicon-edit"></i></a>'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" onclick="triggerHapusLaporan('.$detailObjectPelaporan->id.')" title="delete"> <i class="glyphicon glyphicon-trash"></i> </a>';
                    break;
                    case 1:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" onclick="triggerHapusLaporan('.$detailObjectPelaporan->id.')" title="delete"> <i class="glyphicon glyphicon-trash"></i> </a>';
                    break;
                    case 2:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank"> <i class="glyphicon glyphicon-envelope"></i> </a>'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" href="/wp/'.$slug.'/'.$detailObjectPelaporan->id.'/'.$detailObjectPelaporan->nopd.'/'.$detailObjectPelaporan->masapajak.'/'.$detailObjectPelaporan->tahunpajak.'/cetak_pelaporan_sptpd"> <i class="glyphicon glyphicon-print"></i> </a>';
                    break;
                    case 3:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" title="edit" href="/wp/'.$slug.'/'.$detailObjectPelaporan->nopd.'/'.$detailObjectPelaporan->id.'/'.$detailObjectPelaporan->masapajak.'/'.$detailObjectPelaporan->tahunpajak.'/edit_pelaporan_sptpd"><i class="glyphicon glyphicon-edit"></i></a>'.
                            '<a style="margin: 0 15px 0 0;" target="_blank"> <i class="glyphicon glyphicon-envelope"></i>  </a>';
                    break;
                    case 4:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank"> <i class="glyphicon glyphicon-envelope"></i> </a>';
                    break;
                    case 5:
                        $nestedData['keterangan'] = '<a style="margin: 0 15px 0 0;" target="_blank" title="detail" onclick="triggerDetailPelaporanModal('.$nopHasQoute.','.$detailObjectPelaporan->id.','.$detailObjectPelaporan->masapajak.','.$detailObjectPelaporan->tahunpajak.')" id="waitingStateDetailPelaporan-'.$detailObjectPelaporan->id.'"> <i class="glyphicon glyphicon-th-list"></i> </a>'.
                            '<img style="margin: 0 15px 0 0; display: none;" src="'.asset('images/loads.gif').'" alt="Loading" id="loadingStateDetailPelaporan-'.$detailObjectPelaporan->id.'">'.
                            '<a style="margin: 0 15px 0 0;" target="_blank"> <i class="glyphicon glyphicon-envelope"></i>  </a>'.
                            '<a style="margin: 0 15px 0 0;" target="_blank" href="/wp/'.$slug.'/'.$detailObjectPelaporan->nopd.'/'.$detailObjectPelaporan->masapajak.'/'.$detailObjectPelaporan->tahunpajak.'/cetak_pelaporan_sptpd"> <i class="glyphicon glyphicon-print"></i> </a>';
                    break;
                    default:

                    break;
                }
                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalDetailObjectPelaporan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function get_dtpembayaran(Request $request, $slug, $nop)
    {
        $columns = array(
            0 => 'no',
            1 => 'sspdid',
            2 => 'jenissetoran',
            3 => 'masapajak',
            4 => 'tahunpajak',
            5 => 'jatuh_tempo',
            6 => 'jumlah',
            7 => 'status',
            8 => 'keterangan'
        );

        $totalPembayaran = PembayaranSP2D::where('kodeobjek', $nop)->count();
        $totalFiltered = $totalPembayaran;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $pembayarans = PembayaranSP2D::where('kodeobjek', $nop)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pembayarans = PembayaranSP2D::where('kodeobjek', $nop)
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $pembayaran = PembayaranSP2D::where('kodeobjek', $nop)->where(function ($query) use ($search) {
                $query->whereRaw('lower(jenissetoran) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(jatuh_tempo) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(sspdid) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(jumlah) LIKE (?)', "%{$search}%")
                    ->orWhereRaw('lower(status) LIKE (?)', "%{$search}%");
            });

            $totalFiltered = $pembayaran->count();

            if ($order == 'no') {
                $pembayarans = $pembayaran
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pembayarans = $pembayaran
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $data = array();
        if (!empty($pembayarans)) {
            foreach ($pembayarans as $pembayaran) {
                $kodebayarHasQoute = '\''.$pembayaran->kodebayar.'\'';
                $jenissetoranHasQoute = '\''.$pembayaran->jenissetoran.'\'';
                $kodeobjekHasQoute = '\''.$pembayaran->kodeobjek.'\'';
                $sspdidHasQoute = '\''.$pembayaran->sspdid.'\'';
                $ntpdHasQoute = '\''.$pembayaran->ntpd.'\'';

                $nestedData['sspdid'] = $pembayaran->sspdid;
                $nestedData['jenissetoran'] = $pembayaran->jenissetoran;
                $nestedData['masapajak'] = $pembayaran->masapajak > 0 ? bulan($pembayaran->masapajak) : '';
                $nestedData['tahunpajak'] = $pembayaran->tahunpajak;
                $nestedData['jatuh_tempo'] = fdate($pembayaran->jatuh_tempo);
                $nestedData['jumlah'] = fnumber($pembayaran->jumlah);
                $nestedData['status'] = $pembayaran->status;
                if ($pembayaran->status == "SUDAH BAYAR") {
                    $nestedData['keterangan'] = '<a target="_blank" href="'.url('wp/'.$slug.'/buktibayar/'.$pembayaran->sspdid.'/'.$pembayaran->jenissetoran).'" title="bukti" class="btn btn-block btn-success">BUKTI LUNAS</a>';
                } elseif ($pembayaran->status == 'BLM LUNAS' || $pembayaran->status == "BELUM LUNAS") {
                    $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/kodebayar/'.$pembayaran->kodeobjek.'/'.$pembayaran->sspdid.'" title="bayar" class="btn btn-block btn-primary">BUAT KODE BAYAR</a>';
                 } else {
                    if($pembayaran->carabayarid == '4') {
                        $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/cetak_kodebayar/'. $pembayaran->kodebayar.'" title="cetak kode bayar" class="btn btn-block btn-warning">CETAK KODE BAYAR</a>
                            <a class="btn btn-block btn-primary" onclick="triggerCekNtpdModal('.$kodebayarHasQoute.','.$kodeobjekHasQoute.','.$ntpdHasQoute.','.$jenissetoranHasQoute.','.$pembayaran->masapajak.','.$pembayaran->tahunpajak.','.$pembayaran->jumlah.','.$sspdidHasQoute.')"> CEK NTPD </a>';
                    } else {
                      $nestedData['keterangan'] = '<a href="/wp/'.$slug.'/cetak_kodebayar/'. $pembayaran->kodebayar.'" title="cetak kode bayar" class="btn btn-block btn-warning">CETAK KODE BAYAR</a>';
                    }
                }
                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPembayaran),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function buktibayar($nop, $masapajak, $tahunpajak, $i_skpd, $jenissetoran)
    {
        if ($i_skpd == '0') {
            $buktibayar = DB::select("select * from vw_bill_sp2d where kodeobjek = '".$nop."' and substr(PERIODE,'2','4') = '".$tahunpajak."' and substr(PERIODE,'6','2') = '".$masapajak."' and jenis = '".$jenissetoran."' ");
        } else {
            $buktibayar = DB::select("select * from vw_bill_sp2d where kodeobjek = '".$nop."' and i_skpd = '".$i_skpd."' ");
        }

        $npwp = DB::table('VW_REF_SP2D')->where('nop', $nop)->first();

        foreach ($buktibayar as $bayar)
        {
            $pokok = $bayar->pokok;
            $jenis = $bayar->jenis;
        }

        $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('pokok', 'masapajak', 'npwp', 'tahunpajak', 'buktibayar', 'nop', 'jenis', 'i_skpd'));
        return $pdf->stream('bukti_pembayaran.pdf');
    }


    public function buktibayarKetetapan($nop, $jenissetoran, $sspdid)
    {
        if ($sspdid == '0') {
            $buktibayar = DB::select("select * from vw_bill_sp2d where kodeobjek = '".$nop."' and i_skpd = '".$sspdid."' ");
        } else {
            $buktibayar = DB::select("select * from vw_bill_sp2d where kodeobjek = '".$nop."' and i_skpd = '".$sspdid."' ");
        }

        $npwp = DB::table('VW_REF_SP2D')->where('nop', $nop)->first();

        if ($jenissetoran == "SETORAN MASA") {
            foreach ($buktibayar as $bayar) {
                $pokok = $bayar->pokok;
                $masapajak = $bayar->masapajak;
                $vtahunpajak = $bayar->tahunpajak;
                $jenis = $bayar->jenis;
            }
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('pokok', 'npwp', 'masapajak', 'vtahunpajak', 'buktibayar', 'nop', 'jenis'));
        } else {
            foreach ($buktibayar as $bayar) {
                $pokok = $bayar->pokok;
                $jenis = $bayar->jenis;
            }
            $pdf = PDF::loadView('pdf.bukti_pembayaran', compact('pokok', 'npwp', 'buktibayar', 'nop', 'jenis', 'sspdid'));
        }

        return $pdf->stream('bukti_pembayaran.pdf');
    }


    public function get_pembayaran_setoran_masa($url, $nop)
    {
        $object = DB::select("SELECT p.USERID, p.DOKUMEN, k.UNITKERJA UNITKERJA,
                    v.* FROM VW_REF_SP2D v
                    LEFT JOIN TBL_D_PAJAK_USER p ON v.NOP = p.NOOBJEKPAJAK
                    LEFT JOIN TBL_REF_KANTOR k ON v.KODEUNIT = k.KODEUNIT_SP2D
                    WHERE v.NOP = '".$nop."'")[0];

        $title = "HOTEL";

        return view('wp/global/pembayaran_setoran_masa', compact('object','title','url'));
    }

    public function import(Request $request){
        set_time_limit(0); //Menghapus limit execution time saat function berjalan
        $rules = [
            'dataLaporan' => 'required|file|mimes:xlx,xlsx',
            'dataLampiran'=> 'required|file|mimes:zip'];
        $messages = [
            'dataLaporan.required' => 'Data Laporan tidak boleh kosong!',
            'dataLampiran.required' => 'Data Lampiran tidak boleh kosong!',
            'dataLaporan.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx',
            'dataLampiran.mimes' => 'Data Lampiran yang di upload hanya boleh dengan extensi zip',
        ];
        $validator = Validator::make($request->all(), $rules, $messages)->validate();
        $fileLaporan=$request->dataLaporan;

        $fileLampiran=$request->dataLampiran;
        $zipContent = Zip::open($fileLampiran);
        $listFiles = $zipContent->listFiles();

        foreach($listFiles as $content){
            $contentExtension = substr(strrchr($content, '.'), 1);
            if($contentExtension != 'jpeg' && $contentExtension != 'jpg' && $contentExtension != 'png' && $contentExtension != 'pdf'){
                session()->flash('error', "Maaf isi file zip hanya boleh berekstensi .jpeg, .jpg, .png, .pdf");
                return redirect('wp/'.$request->segment(2).'/mass_insert');
            }
        }

        // Unload data persheet
        $data = Importer::make('Excel');
        $data->load($fileLaporan)->hasHeader(true);
        $data->setSheet(1);
        $dataDetail = $data->getCollection();
        $data->setSheet(2);
        $dataPendukung = $data->getCollection();

        // Validate the nopd if exist
        unset($dataDetail[0], $dataPendukung[0]);
        $nopd = [];
        foreach($dataDetail as $detail) {
            $findNopdDetail = RefSP2D::where('nop', $detail['nopd'])->count();
            if($findNopdDetail == 1){
                if(is_numeric($detail['jumlahbayar'])){
                    if(!empty($detail['nopd']) && !empty($detail['masapajak']) && !empty($detail['tahunpajak']) && !empty($detail['idfasilitas'])){
                        $nopd['detail'][] = $detail['nopd'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['nopd'] = $detail['nopd'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['masapajak'] = $detail['masapajak'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['tahunpajak'] = $detail['tahunpajak'];
                        $collection[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']]['dataDetail'][] = $detail;
                    }
                } else{
                    session()->flash('error', "Maaf Jumlah bayar ".$detail['jumlahbayar']." tidak valid!");
                    return redirect('wp/'.$request->segment(2).'/mass_insert');
                }
            } else{
                session()->flash('error', "Maaf NOPD ".$detail['nopd']." yang anda masukan di Sheet Detail tidak valid!");
                return redirect('wp/'.$request->segment(2).'/mass_insert');
            }
        }
        foreach($dataPendukung as $pendukung) {
            $findNopdPendukung = RefSP2D::where('nop', $pendukung['nopd'])->count();
            if($findNopdPendukung == 1){
                if(!empty($pendukung['nopd']) && !empty($pendukung['masapajak']) && !empty($pendukung['tahunpajak']) && !empty($pendukung['idpendukung'])){
                    if(in_array($pendukung['namafile'], $listFiles)){
                        $findIdPendukung = RefPDKGSPTPD::where('idpendukung',$pendukung['idpendukung'])->where('jenispajak',$request->koderef)->first();
                        if(!empty($findIdPendukung)){
                            $nopd['pendukung'][] = $pendukung['nopd'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['nopd'] = $pendukung['nopd'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['masapajak'] = $pendukung['masapajak'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['tahunpajak'] = $pendukung['tahunpajak'];
                            $collection[$pendukung['nopd']."-".$pendukung['masapajak']."-".$pendukung['tahunpajak']]['dataPendukung'][] = $pendukung;
                        }else{
                            session()->flash('error', "Maaf ID Pendukung ".$pendukung['idpendukung']." yang anda masukan di Sheet Pendukung tidak valid/tidak ditemukan!");
                            return redirect('wp/'.$request->segment(2).'/mass_insert');
                        }
                    }
                }
            }else{
                session()->flash('error', "Maaf NOPD ".$pendukung['nopd']." yang anda masukan di Sheet Pendukung tidak valid!");
                return redirect('wp/'.$request->segment(2).'/mass_insert');
            }
        }
        $generatedSequence= sequences('SEQ_M_SPTPD_BULK');

        // Staging process
        foreach($collection as $keyLaporan => $data) {
            $objek= RefSp2d::select('npwp','kdjenispajak','kdklasifikasi','nama_op','alamat_op')
                ->where('nop',$data['nopd'])->first();

            $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar")
                ->where("kodeobjek", $data['nopd'])
                ->whereRaw("substr(periode,2,4) = '".$data['tahunpajak']."'")
                ->whereRaw("substr(periode,6,2) = '".$data['masapajak']."'")
                ->where("status", "SUDAH BAYAR")
                ->where("jenis","SETORAN MASA")
                ->first();

            $getTarif= DB::select("select tarifpajak from vw_ref_tarifpajak where kode in (select kdklasifikasi from vw_ref_sp2d where nop='".$data['nopd']."')")[0]->tarifpajak;
            $tarif = $getTarif/100;

            // $laporanDB[$keyLaporan] = new MSPTPDSP2D;
            $laporanDB[$keyLaporan]['npwpd'] = $objek['npwp'];
            $laporanDB[$keyLaporan]['jenispajak'] = $objek['kdjenispajak'];
            $laporanDB[$keyLaporan]['idklasifikasi'] = $objek['kdklasifikasi'];
            $laporanDB[$keyLaporan]['sanksiadministrasi'] = 0;
            $laporanDB[$keyLaporan]['pajaksudahbayar'] = $BillSP2D->jumlah_telah_dibayar;
            $laporanDB[$keyLaporan]['nopd']=$data['nopd'];
            $laporanDB[$keyLaporan]['masapajak']=$data['masapajak'];
            $laporanDB[$keyLaporan]['tahunpajak']=$data['tahunpajak'];
            $laporanDB[$keyLaporan]['jumlahcetak']=0;

            $jumlahOmset[$keyLaporan]=0;
            if(isset($data['dataDetail'])){
                foreach($data['dataDetail'] as $keyDetail => $detail){
                    // $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']] = new DBayarSPTPDSP2D;
                    // $detailDB[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']."-".$detail['idfasilitas']]->idsptpd = $vidsptpd;
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idfasilitas'] = $detail['idfasilitas'];
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['fasilitaslain'] = 0;
                    $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['jumlah'] = $detail['jumlahbayar'];
                    $jumlahOmset[$keyLaporan] += $detail['jumlahbayar'];
                }
            }

            $pajakTerutang = $jumlahOmset[$keyLaporan] * $tarif;
            $pajakLebihBayar = (intval($laporanDB[$keyLaporan]['pajaksudahbayar']) - (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])));
            $pajakKurangBayar = (intval($pajakTerutang) + intval($laporanDB[$keyLaporan]['sanksiadministrasi'])) - intval($laporanDB[$keyLaporan]['pajaksudahbayar']);
            $laporanDB[$keyLaporan]['pajaklebihbayar'] = max(0, $pajakLebihBayar);
            $laporanDB[$keyLaporan]['pajakkurangbayar'] = max(0, $pajakKurangBayar);
            $laporanDB[$keyLaporan]['dpp'] = $jumlahOmset[$keyLaporan];
            $laporanDB[$keyLaporan]['tarifpajak'] = $getTarif;
            $laporanDB[$keyLaporan]['status'] = 0;
            $laporanDB[$keyLaporan]['entriby'] = "BULK".$generatedSequence;
            if(isset($data['dataPendukung'])){
                foreach($data['dataPendukung'] as $keyPendukung => $pendukung){
                    $explodeExt=explode('.',$pendukung['namafile']);
                    $ext=end($explodeExt);
                    // $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']] = new PdkgSPTPDSP2D;
                    // $pendukungDB[$keyLaporan][$keyPendukung]->idsptpd = $vidsptpd;
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['idpendukung'] = $pendukung['idpendukung'];
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['islampiran'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['pdkglain'] = "0";
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filetype'] = $ext;
                    $laporanDB[$keyLaporan]['pendukung'][$pendukung['idpendukung']]['filelampiran'] = $pendukung['namafile'];
                }
            }
        }

        $folder= Auth::user()->nik_npwp_nokehakiman."depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles.'/Data-Wajib-Pajak/'.$folder;
        // Saving process
        foreach($laporanDB as $laporan){
            $dblaporan = $laporan;
            unset($dblaporan['detail'], $dblaporan['pendukung']);
            $msptpd = MSPTPDSP2D::create($dblaporan);
            if (isset($laporan['detail'])) {
                foreach ($laporan['detail'] as $detail) {
                    $detail['idsptpd'] = $msptpd->id;
                    DBayarSPTPDSP2D::create($detail);
                }
            }
            if (isset($laporan['pendukung'])) {
                foreach ($laporan['pendukung'] as $pendukung) {
                    $pendukung['idsptpd'] = $msptpd->id;
                    $zipContent->extract($destination, $pendukung['filelampiran']);
                    $ref = RefPDKGSPTPD::where('idpendukung',$pendukung['idpendukung'])->where('jenispajak',$request->koderef)->first();
                    $oldName = $destination."/".$pendukung['filelampiran'];
                    $newFileName = str_replace('/', '_', $ref->deskripsi).date('dmyhis').'.'.$pendukung['filetype'];
                    $newPath = $destination."/".$newFileName;
                    $rename = rename($oldName, $newPath);
                    if($rename){
                        $pendukung['filelampiran'] = $newFileName;
                    }
                    PdkgSPTPDSP2D::create($pendukung);
                }
            }
        }

        $laporanNameFile= "Laporan-".$generatedSequence.".".$fileLaporan->extension();
        $lampiranNameFile= "Laporan-".$generatedSequence.".".$fileLampiran->extension();
        $fileLaporan->move($destination."/berkas/", $laporanNameFile);
        $fileLampiran->move($destination."/berkas/", $lampiranNameFile);

        $msptpd=new MSPTPDBulk;
        $msptpd->id=$generatedSequence;
        $msptpd->entriby=Auth::user()->nik_npwp_nokehakiman;
        $msptpd->filelaporan=$laporanNameFile;
        $msptpd->filependukung=$lampiranNameFile;
        $msptpd->status=1;
        $msptpd->keterangan="Tambah massal telah berhasil.";
        $msptpd->save();

        session()->flash('success', "Tambah massal telah berhasil");
        return redirect('wp/'.$request->segment(2).'/mass_insert');
    }


    public function saveNtpd(Request $request)
    {
        $nop = str_replace('.', '', $request->nop);

        if($request->jenissetoran == "SETORAN MASA" || $request->jenissetoran == "SETORAN PERBAIKAN") {
             $cekPengesahan = DB::table('PEMBAYARAN_SSPD_TESTING')->selectRaw("count(*) AS total")
                ->where('KD_PENGESAHAN', $request->ntpdValue)
                ->where('NOPD', $nop)
                ->where('THN_PAJAK', $request->tahunpajak)
                ->whereRaw('MASA_PAJAK = LPAD('.$request->masapajak.',2,0)')
                ->where('JML_SSPD_YG_DIBAYAR', $request->jumlah)
                ->where('TGL_REV', null)
                ->where('REV_FLAG', null)->first();
            } else {
              $cekPengesahan = DB::table("PEMBAYARAN_SKPD_DBLINK")->selectRaw("count(*) AS Total")
                    ->where('KD_PENGESAHAN', $request->ntpdValue)
                    ->where('NO_SK', $request->sspdid)
                    ->where('JML_SSPD_YG_DIBAYAR', $request->jumlah)
                    ->where('TGL_REV', null)
                    ->where('REV_FLAG', null)->first();
             }

                if($cekPengesahan->total == 1) {
                    $mbayarpajak = MBayarPajak::where('kodebayar', $request->kodebayar)->first();
                    $mbayarpajak->ntpd = $request->ntpdValue;
                    $mbayarpajak->save();
                    return json_encode(["message" => "NTPD valid!",
                                        "status" => "success"]);
                } else {
                    return json_encode(["message" => "NTPD tidak valid atau pembayaran belum masuk!",
                                        "status" => "error"]);
                }

       }

    // public function cekPengesahan(Request $request)
    // {
    //     // SELECT KD_PENGESAHAN, A.* FROM PEMBAYARAN_SSPD_DBLINK A
    //     // WHERE
    //     // KD_PENGESAHAN='0914202901201683' AND
    //     // NOPD='1041005021009' AND THN_PAJAK='2015' AND MASA_PAJAK='12' AND JML_SSPD_YG_DIBAYAR='49230527'
    //     // AND TGL_REV IS NULL AND REV_FLAG IS NULL
    //
    //
    // }

    public function detailBulking(Request $request)
    {
        $master = MSPTPDSP2D::select('id', 'nopd', 'tahunpajak', 'masapajak')->where('entriby', "BULK".$request->id)->get();
        if(!$master->isEmpty()){
            $detail = [];
            $pendukung = [];
            foreach($master as $mbayar){
                $queryDetail = DBayarSPTPDSP2D::where('idsptpd', $mbayar->id)->with('msptpd')->get();
                $queryPendukung = PdkgSPTPDSP2D::where('idsptpd', $mbayar->id)->with('msptpd')->get();
                if(count($queryDetail)>0){
                    foreach($queryDetail as $detil){
                        array_push($detail,$detil);
                    }
                }
                if(count($queryPendukung)>0){
                    foreach($queryPendukung as $pdkg){
                        array_push($pendukung,$pdkg);
                    }
                }
            }
            $data = [
                'master' => $master,
                'detail' => $detail,
                'pendukung' => $pendukung
            ];
            return json_encode($data);
        }
        return redirect()->back()->with('alert','Sorry we dont found any data.');
    }

    public function get_detail_pna_list_penerima(Request $request) {
        $data = \App\Model\PNAListPenerima::with('kodenegara')->where('idlist', $request->idlist)->first();
        $data->isvalid = $data->isvalid == "Y" ? "Aktif":"Tidak Aktif";
        if(!empty($data->kodenegara)) $data->kdnegara = $data->kodenegara->namanegara;
        $data->tglsk = date('d-m-Y', strtotime($data->tglsk));
        if(!empty($data->berlakusampai)) $data->berlakusampai = date('d-m-Y', strtotime($data->berlakusampai));
        // dd($data, $request->all());
        return response()->json($data);
    }

    public function download_manual_book() {
        return response()->download(public_path().'/user_manual_book.pdf');
    }

}
