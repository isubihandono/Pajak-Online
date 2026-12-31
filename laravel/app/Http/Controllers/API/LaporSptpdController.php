<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Model\MBayarPajak;
use App\Model\DBayarPajak;
use App\Model\CaraBayar;
use App\Model\MSSPD;
use App\Model\DSSPD;
use App\Model\BillPBB;
use App\Model\RefReklame;
use App\Model\RefReklameObj;
use App\Model\Thread;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class LaporSptpdController extends Controller
{
    /**
     * List Jenis Pajak
     * @type    Jenis Pajak
     * @id      SPPD KDJENISPAJAK
     * @key     Jenis Pajak Id
     */
    private $_listPajak = array(
        // '1' => array(
        //     'type' => 'PKB',
        //     'id' => 1,
        // ),
        // '2' => array(
        //     'type' => 'BBNKB',
        // ),
        '3' => array(
            'name' => 'PBBKB',
            'type' => 'SP2D',
            'id' => '03',
            'koderef' => '03'
        ),
        '4' => array(
            'type' => 'PAT',
        ),
        '5' => array(
            'name' => 'Pajak Hotel',
            'type' => 'SP2D',
            'id' => '04',
            'koderef' => '05',
        ),
        '6' => array(
            'name' => 'Pajak Restoran',
            'type' => 'SP2D',
            'id' => '05',
            'koderef' => '06',
        ),
        '7' => array(
            'name' => 'Pajak Hiburan',
            'type' => 'SP2D',
            'id' => '06',
            'koderef' => '07'

        ),
        '8' => array(
            'type' => 'Reklame',
            'name' => 'Pajak Reklame',
            'id' => '8'
        ),
        '9' => array(
            'name' => 'Pajak Penerangan Jalan',
            'type' => 'SP2D',
            'id' => '08',
            'koderef' => '09'
        ),
        '10' => array(
            'name' => 'Pajak Parkir',
            'type' => 'SP2D',
            'id' => '11',
            'koderef' => '10'
        ),
        // '11' => array(
        //     'type' => 'BPHTB',
        // ),
        // '12' => array(
        //     'name' => 'Pajak Rokok',
        //     'type' => 'Rokok',
        // ),
        '13' => array(
            'type' => 'PBB',
        ),
    );

    public function __construct()
    {
        $this->middleware('auth:api');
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

        $model = MSPTPDSP2D::where('nopd', $nop);

        $totalPelaporan = $model->count();
        $totalFiltered = $totalPelaporan;

        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $search = $request->input('search.value');

        if (empty($search)) {
            if ($order == 'no') {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tglentri', 'desc')
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $model
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        } else {
            $pelaporan = $model
                ->where(function ($query) use ($search) {
                    $query->whereRaw('lower(tglentri) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(nomorobjekpajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(masapajak) LIKE (?)', "%{$search}%")
                        ->orWhereRaw('lower(tahunpajak) LIKE (?)', "%{$search}%");
                });

            $totalFiltered = $pelaporan->count();

            if ($order == 'no') {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy('tahunpajak', 'desc')
                    ->orderBy('masapajak', 'desc')
                    ->get();
            } else {
                $pelaporans = $pelaporan
                    ->offset($start)
                    ->limit($limit)
                    ->orderBy($order, $dir)
                    ->get();
            }
        }

        $data = array();
        if (!empty($pelaporans)) {
            foreach ($pelaporans as $pelaporan) {
                $nestedData['tglentri'] = $pelaporan->tglentri;
                $nestedData['nopd'] = $pelaporan->nopd;
                $nestedData['masapajak'] = bulan($pelaporan->masapajak);
                $nestedData['tahunpajak'] = $pelaporan->tahunpajak;
                $nestedData['status'] = $pelaporan->statusPelaporan->keterangan;
                $nestedData['keterangan'] = '<div id="loader' . $pelaporan->id . '" style="display: none;">
                                    <img src="' . asset('images/loads.gif') . '">
                                </div>
                                <div id="action' . $pelaporan->id . '">
                                <a href="javascript:void(0)" onclick="detailPelaporan(' . $pelaporan->id . ');" title="Detail Pelaporan"><i class="glyphicon glyphicon-th-list"></i></a>';
                // if ($pelaporan->status == 2) {
                //     $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas('.$pelaporan->id.');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>';
                // }
                if ($pelaporan->status == 0) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimPelaporan(' . $pelaporan->id . ');" title="Kirim Data Pelaporan"><i class="glyphicon glyphicon-send"></i></a>';
                }
                if ($pelaporan->status == 3) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimBerkas(' . $pelaporan->id . ');" title="Kirim Berkas"><i class="glyphicon glyphicon-ok"></i></a>&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(\'' . $pelaporan->id . '\')"><i class="glyphicon glyphicon-envelope"></i></a>';
                }
                if ($pelaporan->status == 1) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="kirimUlangKode(' . $pelaporan->id . ');" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="inputKode(' . $pelaporan->id . ');" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
                if (in_array($pelaporan->status, [0, 3])) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/edit_pelaporan/' . $pelaporan->id) . '"  title="Edit Pelaporan"><i class="glyphicon glyphicon-edit"></i></a>';
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)"  title="Hapus Pelaporan" onclick="hapusPelaporan(' . $pelaporan->id . ');"><i class="glyphicon glyphicon-trash"></i></a>';
                }
                if ($pelaporan->status == 4) {
                    $nestedData['keterangan'] .= '&nbsp;&nbsp;&nbsp;<a href="' . url('wp/' . $slug . '/cetak_pelaporan_sptpd/' . $pelaporan->id) . '"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }
                $nestedData['keterangan'] .= '</div>';

                $data[] = $nestedData;
            }
        }

        $jsonData = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPelaporan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $data,
        );

        return response()->json($jsonData);
    }

    public function kirim_berkas_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 2;
        $msptpdsp2d->save();

        return json_encode([
            "message" => "sukses kirim!"
        ]);
    }

    public function kirim_data_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->status = 1;
        $msptpdsp2d->tglpelaporan = date('Y-m-d H:i:s');
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);
        $msptpdsp2d->save();
        $user = Auth::User();
        
        $jenispajak = refJenisPajakSP2D($msptpdsp2d->jenispajak);
        $message = "
        Kode Verifikasi untuk SPTPD $jenispajak Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        
        Thread::generateMessageBySystem($message); 

        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email/ halaman pesan Anda!"
        ]);
    }

    public function kirim_ulang_kode_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::findOrFail($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->tglkirimkode = date('Y-m-d H:i:s');
        $msptpdsp2d->kodeverifikasi = generateKodeVerifikasi(5);;
        $msptpdsp2d->save();
        $user = Auth::User();

        $jenispajak = refJenisPajakSP2D($msptpdsp2d->jenispajak);
        $message = "
        Kode Verifikasi untuk SPTPD $jenispajak Anda dengan NOP $msptpdsp2d->nopd, Nama Objek ".$msptpdsp2d->refSP2D->nama_op." yang beralamat di ".$msptpdsp2d->refSP2D->alamat_op." Periode Bulan bulan($msptpdsp2d->masapajak) Tahun $msptpdsp2d->tahunpajak adalah <br><br><strong>$msptpdsp2d->kodeverifikasi</strong><br><br>Silahkan input kode ini di menu pelaporan.<br>
        Kode ini berlaku selama 5 menit setelah $msptpdsp2d->tglkirimkode
        <br /><br />
        Dikelola oleh Badan Pendapatan Daerah Pemprov. DKI Jakarta.";
        
        Thread::generateMessageBySystem($message); 

        Mail::to($user->alamatemail)->send(new SPTPDOTP($msptpdsp2d));

        return json_encode([
            "message" => "Kode Verifikasi sudah dikirim, silahkan cek email/ halaman pesan Anda!"
        ]);
    }

    public function input_kode_verifikasi_pelaporan(Request $request, $id)
    {
        $msptpdsp2d = MSPTPDSP2D::where('id', $id)->where('kodeverifikasi', $request->kodeverifikasi)->first();
        if ($msptpdsp2d) {
            $object = ref_sp2d($msptpdsp2d->nopd);
            $expired = strtotime("+5 minutes", strtotime($msptpdsp2d->tglkirimkode));
            $now = strtotime(date('Y-m-d H:i:s'));
            if ($now > $expired) {
                $data['status'] = 'error';
                $data['message'] = 'Kode sudah tidak berlaku! Silahkan kirim ulang Kode Verifikasi!';
            } else {
                $data['status'] = 'success';
                $data['message'] = 'Berhasil! SPTPD Akan diverifikasi oleh Petugas!';
                $msptpdsp2d->status = 2;
                $msptpdsp2d->save();
            }
        } else {
            $data['status'] = 'error';
            $data['message'] = 'Kode Verifikasi anda tidak cocok!';
        }

        return json_encode($data);
    }

    public function detail_pelaporan($id)
    {
        $user = Auth::User();
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $msptpdsp2d->pajakterutang = fnumber(($msptpdsp2d->dpp * $object->tarifpajak->tarifpajak / 100));
        $msptpdsp2d->dpp = fnumber($msptpdsp2d->dpp);
        $msptpdsp2d->sanksiadministrasi = fnumber($msptpdsp2d->sanksiadministrasi);
        $msptpdsp2d->pajaksudahbayar = fnumber($msptpdsp2d->pajaksudahbayar);
        $msptpdsp2d->pajakkurangbayar = fnumber($msptpdsp2d->pajakkurangbayar);
        $msptpdsp2d->pajaklebihbayar = fnumber($msptpdsp2d->pajaklebihbayar);

        $fasilitas = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        $tr = "";
        $key = 1;
        foreach ($data_pembayarans as $data_pembayaran) {
            $tr .=  "<tr>" .
                "<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->jumlah) . "</td>" .
                "</tr>";
            $key++;
        }

        $trFasilitas = '';
        foreach ($fasilitas as $fasilitas_object) {
            if ($fasilitas_object->refInfo->tipe == "TEXT") {
                $nilaiFasilitas = $fasilitas_object->nilai;
            } else {
                $nilaiFasilitas = fnumber($fasilitas_object->nilai);
            }
            $trFasilitas .= "<tr>" .
                "<td>" . $fasilitas_object->refInfo->nama . "</td>" .
                "<td>" . $nilaiFasilitas . "</td>" .
                "<td>" . $fasilitas_object->refInfo->satuan . "</td>" .
                "</tr>";
        }

        $pendukungs = pendukung($this->kodejenispajakref, $id);

        $div = '';
        $folder = $user->nik_npwp_nokehakiman . 'depepe';
        foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->filelampiran) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                } else {
                    $src = $href = url('images/WP/' . $folder . '/' . $pendukung->filelampiran);
                }
                $filelampiran = '<a href="' . $href . '" target="_blank"><img src="' . $src . '" class="img-responsive thumbnail" id="display-image-dokumen-pendukung' . $pendukung->id . '" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            } else {
                $filelampiran = '<img src="' . asset('/images/no-image.jpg') . '" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $div .= '<div class="row clearfix data-pendukung">' .
                '<div class="col-xs-3">' .
                $filelampiran .
                '<input type="file" name="imagedokumenpendukung' . $pendukung->id . '" id="imagedokumenpendukung' . $pendukung->id . '" style="display: none;" accept="image/*;capture=camera" />' .
                '</div>' .
                '<div class="col-xs-9">' .
                '<p class="m-b-10 font-bold">' . $pendukung->deskripsi . '</p>' .
                '<span id="filename-dokumen-pendukung' . $pendukung->idpendukung . '"><a href="' . $href . '" target="_blank">' . $pendukung->filelampiran . '</a></span>' .
                '</div>' .
                '</div>';
        }

        return response()->json([
            "object" => $object,
            "klasifikasis" => klasifikasi($this->kodejenispajaksp2d),
            "trFasilitas"  => $trFasilitas,
            "checkFasilitas" => $fasilitas,
            "dataPembayarans" => $tr,
            "msptpdsp2d" => $msptpdsp2d,
            "dataPendukungs" => $div,
            "tarifPajak" => $object->tarifpajak->tarifpajak
        ]);
    }

    public function hapus_pelaporan($id)
    {
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);

        $infos = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        if ($infos) {
            foreach ($infos as $info) {
                InfoSPTPDSP2DHist::create($info->toArray());
                $info->delete();
            }
        }
        $pdkgs = PdkgSPTPDSP2D::where('idsptpd', $id)->get();
        if ($pdkgs) {
            foreach ($pdkgs as $pdkg) {
                PdkgSPTPDSP2DHist::create($pdkg->toArray());
                $pdkg->delete();
            }
        }
        $dbayars = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        if ($dbayars) {
            foreach ($dbayars as $dbayar) {
                DBayarSPTPDSP2DHist::create($dbayar->toArray());
                $dbayar->delete();
            }
        }
        MSPTPDSP2DHist::create($msptpdsp2d->toArray());
        $msptpdsp2d->delete();

        return json_encode([
            "message" => "sukses menghapus laporan!"
        ]);
    }

    public function add_detail_pelaporan($nop)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $object = ref_sp2d($nop);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpd = infosptpd($this->kodejenispajakref);
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref);

        return view('wp/global/add_detail_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpd', 'fasilitases', 'tarifpajak', 'pendukungs'));
    }

    public function store_pelaporan(Request $request, $nop)
    {
        $user = Auth::User();
        $object = ref_sp2d($nop);
        $msptpdsp2d = new MSPTPDSP2D;
        $msptpdsp2d->npwpd = $object->npwp;
        $msptpdsp2d->jenispajak = $this->kodejenispajaksp2d;
        $msptpdsp2d->idklasifikasi = $request->klasifikasiusaha;
        $msptpdsp2d->sanksiadministrasi = preg_replace("/[^0-9]/", "", $request->sanksiadministrasi);
        $msptpdsp2d->pajaksudahbayar = preg_replace("/[^0-9]/", "", $request->jumlahpajakyangtelahdibayar);
        $msptpdsp2d->pajaklebihbayar = preg_replace("/[^0-9]/", "", $request->pajaklebihbayar);
        $msptpdsp2d->pajakkurangbayar = preg_replace("/[^0-9]/", "", $request->pajakkurangbayar);
        $msptpdsp2d->nopd = $nop;
        $msptpdsp2d->masapajak = $request->masapajak;
        $msptpdsp2d->tahunpajak = $request->tahunpajak;
        $msptpdsp2d->jumlahcetak = 0;
        $msptpdsp2d->entriby = $user->id;
        $msptpdsp2d->dpp = preg_replace("/[^0-9]/", "", $request->dasarpengenaanpajak);
        $msptpdsp2d->tarifpajak = $request->tarifpajak;
        $msptpdsp2d->save();

        if ($msptpdsp2d->save()) {
            foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                $v_pembayaran = "datapembayaran" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                $d_bayar_sptpd_sp2d = new DBayarSPTPDSP2D;
                $d_bayar_sptpd_sp2d->idsptpd = $msptpdsp2d->id;
                $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
                $d_bayar_sptpd_sp2d->fasilitaslain = 0;
                $d_bayar_sptpd_sp2d->jumlah = preg_replace("/[^0-9]/", "", $request->$v_pembayaran);
                $d_bayar_sptpd_sp2d->save();
            }

            foreach (pendukung($this->kodejenispajakref) as $data_pendukung) {
                if (!empty($request->file('imagedokumenpendukung' . $data_pendukung->idpendukung))) {
                    if ($request->hasFile('imagedokumenpendukung' . $data_pendukung->idpendukung)) {
                        $dokumen = $request->file('imagedokumenpendukung' . $data_pendukung->idpendukung);
                        $folder = $user->nik_npwp_nokehakiman . 'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                        $filename = str_replace('/', '_', $data_pendukung->deskripsi) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
                        $dokumen->move($destination, $filename);
                    }
                    $sptpd_sp2d = new PdkgSPTPDSP2D;
                    $sptpd_sp2d->idsptpd = $msptpdsp2d->id;
                    $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
                    $sptpd_sp2d->islampiran = "0";
                    $sptpd_sp2d->pdkglain = "0";
                    $sptpd_sp2d->filelampiran = $filename;
                    $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
                    $sptpd_sp2d->save();
                }
            }

            foreach (infosptpd($this->kodejenispajakref) as $fasilitas_object) {
                $v_fasilitas = "kodeinfo" . $fasilitas_object->id;
                $info_sptpd = new InfoSPTPDSP2D;
                $info_sptpd->idsptpd  = $msptpdsp2d->id;
                $info_sptpd->kodeinfo = $fasilitas_object->kodeinfo;
                if ($fasilitas_object->tipe == "NUMBER") {
                    $info_sptpd->nilai = intval(str_replace(".", "", $request->$v_fasilitas));
                } else {
                    $info_sptpd->nilai = $request->$v_fasilitas;
                }
                $info_sptpd->save();
            }
            session()->flash('success', 'Berhasil menambahkan Pelaporan!');
            return redirect('/wp/' . $this->slug);
        }
    }

    public function edit_pelaporan($id)
    {
        $title = $this->jenispajak;
        $slug = $this->slug;
        $user = Auth::User();
        $m_sptpd_sp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($m_sptpd_sp2d->nopd);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $fasilitases = InfoSPTPDSP2D::where('idsptpd', $id)->first();
        $data_pembayarans = DBayarSPTPDSP2D::where('idsptpd', $id)->get();
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $klasifikasis = klasifikasi($this->kodejenispajaksp2d);
        $infosptpds = InfoSPTPDSP2D::where('idsptpd', $id)->get();
        $fasilitases = fasilitas($this->kodejenispajaksp2d);
        $tarifpajak = tarifpajak($object->kdklasifikasi);
        $pendukungs = pendukung($this->kodejenispajakref, $id);
        return view('wp/global/edit_pelaporan', compact('title', 'slug', 'object', 'klasifikasis', 'infosptpds', 'fasilitases', 'tarifpajak', 'pendukungs', 'm_sptpd_sp2d', 'data_pembayarans'));
    }

    public function update_pelaporan(Request $request, $id)
    {
        $user = Auth::User();
        $m_sptpd_sp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($m_sptpd_sp2d->nopd);
        $m_sptpd_sp2d->npwpd = $object->npwp;
        $m_sptpd_sp2d->jenispajak = $this->kodejenispajaksp2d;
        $m_sptpd_sp2d->idklasifikasi = $request->klasifikasiusaha;
        $m_sptpd_sp2d->sanksiadministrasi = preg_replace("/[^0-9]/", "", $request->sanksiadministrasi);
        $m_sptpd_sp2d->pajaksudahbayar = preg_replace("/[^0-9]/", "", $request->jumlahpajakyangtelahdibayar);
        $m_sptpd_sp2d->pajaklebihbayar = preg_replace("/[^0-9]/", "", $request->pajaklebihbayar);
        $m_sptpd_sp2d->pajakkurangbayar = preg_replace("/[^0-9]/", "", $request->pajakkurangbayar);
        $m_sptpd_sp2d->masapajak = $request->masapajak;
        $m_sptpd_sp2d->tahunpajak = $request->tahunpajak;
        $m_sptpd_sp2d->jumlahcetak = 0;
        $m_sptpd_sp2d->dpp = preg_replace("/[^0-9]/", "", $request->dasarpengenaanpajak);
        $m_sptpd_sp2d->tarifpajak = $request->tarifpajak;
        $m_sptpd_sp2d->save();

        if ($m_sptpd_sp2d->save()) {
            foreach (fasilitas($this->kodejenispajaksp2d) as $data_pembayaran) {
                $v_pembayaran = "datapembayaran" . str_replace('.', '_', $data_pembayaran->kdfasilitas);
                $d_bayar_sptpd_sp2d = DBayarSPTPDSP2D::where('idsptpd', $id)->where('idfasilitas', $data_pembayaran->kdfasilitas)->first();
                $d_bayar_sptpd_sp2d->idfasilitas = $data_pembayaran->kdfasilitas;
                $d_bayar_sptpd_sp2d->fasilitaslain = 0;
                $d_bayar_sptpd_sp2d->jumlah = preg_replace("/[^0-9]/", "", $request->$v_pembayaran);
                $d_bayar_sptpd_sp2d->save();
            }

            foreach (pendukung($this->kodejenispajakref) as $data_pendukung) {
                if (!empty($request->file('imagedokumenpendukung' . $data_pendukung->idpendukung))) {
                    $dokumen = $request->file('imagedokumenpendukung' . $data_pendukung->idpendukung);
                    $folder = $user->nik_npwp_nokehakiman . 'depepe';
                    $pajakonlinefiles = config('bprd.pajakonlinefiles');
                    $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
                    $filename = str_replace('/', '_', $data_pendukung->deskripsi) . date('dmyhis') . '.' . $dokumen->getClientOriginalExtension();
                    $dokumen->move($destination, $filename);

                    $sptpd_sp2d = PdkgSPTPDSP2D::where('idsptpd', $id)->where('idpendukung', $data_pendukung->idpendukung)->first();
                    if (empty($sptpd_sp2d)) {
                        $sptpd_sp2d = new PdkgSPTPDSP2D;
                    }
                    $sptpd_sp2d->idsptpd = $id;
                    $sptpd_sp2d->idpendukung = $data_pendukung->idpendukung;
                    $sptpd_sp2d->islampiran = "0";
                    $sptpd_sp2d->pdkglain = "0";
                    $sptpd_sp2d->filelampiran = $filename;
                    $sptpd_sp2d->filetype = $dokumen->getClientOriginalExtension();
                    $sptpd_sp2d->save();
                }
            }

            foreach (infosptpd($this->kodejenispajakref) as $fasilitas_object) {
                $v_fasilitas = "kodeinfo" . $fasilitas_object->id;
                $info_sptpd = InfoSPTPDSP2D::where('idsptpd', $id)->where('kodeinfo', $fasilitas_object->kodeinfo)->first();
                if ($fasilitas_object->tipe == "NUMBER") {
                    $info_sptpd->nilai = intval(str_replace(".", "", $request->$v_fasilitas));
                } else {
                    $info_sptpd->nilai = $request->$v_fasilitas;
                }
                $info_sptpd->save();
            }
        }

        session()->flash('success', 'Berhasil mengubah Pelaporan!');
        return redirect('/wp/' . $this->slug);
    }

    public function cetak_pelaporan_sptpd($id)
    {
        $title = $this->jenispajak;
        $msptpdsp2d = MSPTPDSP2D::find($id);
        $object = ref_sp2d($msptpdsp2d->nopd);
        $user = Auth::User();
        $petugas = SPTPDPetugas::where('idsptpd', $id)->orderBy('id', 'desc')->first();
        $data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD = $id) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = $this->kodejenispajakref ORDER BY R.IDPENDUKUNG");

        $pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d'));
        return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
    }

    public function detailMessage(Request $request)
    {
        $data = SPTPDPetugas::where('idsptpd', $request->id)->orderBy('id', 'desc')->first();
        return json_encode($data);
    }

    public function mass_insert()
    {

        $title = $this->slug;
        $url = $this->slug;
        $kode = $this->kodejenispajakref;
        $path = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $path;
        $objects = MSPTPDBulk::where('entriby', Auth::user()->nik_npwp_nokehakiman)->get();
        foreach ($objects as $object) {
            $object->filelaporan = '<a href="' . url('images/WP/' . $path . "/" . $object->filelaporan) . '" title="File Laporan">' . $object->filelaporan . '</a>';
            $object->filependukung = '<a href="' . url('images/WP/' . $path . "/" . $object->filependukung) . '" title="File Laporan">' . $object->filependukung . '</a>';
        }

        return view('wp.global.mass_insert', compact('title', 'url', 'objects', 'kode'));
    }

    public function template()
    {

        $pendukungs = RefPDKGSPTPD::where('jenispajak', $this->kodejenispajakref)->orderBy('idpendukung', 'asc')->get();
        $details = Fasilitas::where('kdjenispajak',  $this->kodejenispajaksp2d)->orderBy('kdfasilitas', 'asc')->get();
        return (new TemplateExport($pendukungs, $details))->download('Template SP2D - ' . $this->jenispajak . '.xlsx');
    }

    public function import(Request $request)
    {
        set_time_limit(0); //Menghapus limit execution time saat function berjalan
        $rules = [
            'dataLaporan' => 'required|file|mimes:xlx,xlsx|max:3000',
            'dataLampiran' => 'required|file|mimes:zip|max:3000'
        ];
        $messages = [
            'dataLaporan.required' => 'Data Laporan tidak boleh kosong!',
            'dataLampiran.required' => 'Data Lampiran tidak boleh kosong!',
            'dataLaporan.file' => 'Data Lampiran bukan sebuah file!',
            'dataLampiran.file' => 'Data Lampiran bukan sebuah file!',
            'dataLaporan.mimes' => 'Data Laporan yang di upload hanya boleh dengan extensi xlx,xlsx',
            'dataLampiran.mimes' => 'Data Lampiran yang di upload hanya boleh dengan extensi zip',
            'dataLaporan.max' => 'Data yang di upload maximal berukuran 3 Mb',
            'dataLampiran.max' => 'Data yang di upload maximal berukuran 3 Mb',
        ];
        $validator = Validator::make($request->all(), $rules, $messages)->validate();
        $fileLaporan = $request->dataLaporan;
        $fileLampiran = $request->dataLampiran;
        $zipContent = Zip::open($fileLampiran);
        $listFiles = $zipContent->listFiles();

        foreach ($listFiles as $content) {
            $contentExtension = substr(strrchr($content, '.'), 1);
            if ($contentExtension != 'jpeg' && $contentExtension != 'jpg' && $contentExtension != 'png' && $contentExtension != 'pdf') {
                session()->flash('error', "Maaf isi file zip hanya boleh berekstensi .jpeg, .jpg, .png, .pdf");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        }

        // Unload data persheet
        $check = Excel::toCollection(new CollectionImport, $fileLaporan);
        if (isset($check[1])) {
            if ((count($check[0][0]) != 5) || (count($check[1][0]) != 5)) {
                session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
                return redirect('wp/' . $request->segment(2) . '/mass_insert');
            }
        } else {
            session()->flash('error', "Ada masalah dengan file excel Anda, silahkan download dan gunakan template excel yang baru!");
            return redirect('wp/' . $request->segment(2) . '/mass_insert');
        }
        $data = Importer::make('Excel');
        $data->load($fileLaporan)->hasHeader(true);
        $data->setSheet(1);
        $dataDetail = $data->getCollection();
        $data->setSheet(2);
        $dataPendukung = $data->getCollection();

        // Validate the nopd if exist
        unset($dataDetail[0], $dataPendukung[0]);
        $nopd = [];
        foreach ($dataDetail as $detail) {
            if (!empty($detail['nopd'])) {
                $findNopdDetail = RefSP2D::where('nop', $detail['nopd'])->count();
                if ($findNopdDetail == 1) {
                    if (is_numeric($detail['jumlahbayar'])) {
                        if (!empty($detail['nopd']) && !empty($detail['masapajak']) && !empty($detail['tahunpajak']) && !empty($detail['idfasilitas'])) {
                            $nopd['detail'][] = $detail['nopd'];
                            $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['nopd'] = $detail['nopd'];
                            $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['masapajak'] = $detail['masapajak'];
                            $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['tahunpajak'] = $detail['tahunpajak'];
                            $collection[$detail['nopd'] . "-" . $detail['masapajak'] . "-" . $detail['tahunpajak']]['dataDetail'][] = $detail;
                        }
                    } else {
                        session()->flash('error', "Maaf Jumlah bayar " . $detail['jumlahbayar'] . " tidak valid!");
                        return redirect('wp/' . $request->segment(2) . '/mass_insert');
                    }
                } else {
                    session()->flash('error', "Maaf NOPD " . $detail['nopd'] . " yang anda masukan di Sheet Detail tidak valid!");
                    return redirect('wp/' . $request->segment(2) . '/mass_insert');
                }
            }
        }
        foreach ($dataPendukung as $pendukung) {
            if (!empty($pendukung['nopd'])) {
                $findNopdPendukung = RefSP2D::where('nop', $pendukung['nopd'])->count();
                if ($findNopdPendukung == 1) {
                    if (!empty($pendukung['nopd']) && !empty($pendukung['masapajak']) && !empty($pendukung['tahunpajak']) && !empty($pendukung['idpendukung'])) {
                        if (in_array($pendukung['namafile'], $listFiles)) {
                            $findIdPendukung = RefPDKGSPTPD::where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                            if (!empty($findIdPendukung)) {
                                $nopd['pendukung'][] = $pendukung['nopd'];
                                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['nopd'] = $pendukung['nopd'];
                                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['masapajak'] = $pendukung['masapajak'];
                                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['tahunpajak'] = $pendukung['tahunpajak'];
                                $collection[$pendukung['nopd'] . "-" . $pendukung['masapajak'] . "-" . $pendukung['tahunpajak']]['dataPendukung'][] = $pendukung;
                            } else {
                                session()->flash('error', "Maaf ID Pendukung " . $pendukung['idpendukung'] . " yang anda masukan di Sheet Pendukung tidak valid/tidak ditemukan!");
                                return redirect('wp/' . $request->segment(2) . '/mass_insert');
                            }
                        }
                    }
                } else {
                    session()->flash('error', "Maaf NOPD " . $pendukung['nopd'] . " yang anda masukan di Sheet Pendukung tidak valid!");
                    return redirect('wp/' . $request->segment(2) . '/mass_insert');
                }
            }
        }
        $generatedSequence = sequences('SEQ_M_SPTPD_BULK');

        // Staging process
        foreach ($collection as $keyLaporan => $data) {
            $objek = RefSp2d::select('npwp', 'kdjenispajak', 'kdklasifikasi', 'nama_op', 'alamat_op')
                ->where('nop', $data['nopd'])->first();

            $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar, SUM(bunga) AS jumlah_sanksi")
                // $BillSP2D = BillSP2D::selectRaw("SUM(pokok)+SUM(kenaikan)+SUM(denda)+SUM(bunga) AS jumlah_telah_dibayar")
                ->where("kodeobjek", $data['nopd'])
                ->whereRaw("substr(periode,2,4) = '" . $data['tahunpajak'] . "'")
                ->whereRaw("substr(periode,6,2) = LPAD('" . $data['masapajak'] . "',2,0)")
                // ->whereRaw("substr(periode,6,2) = '".$data['masapajak']."'")
                ->where("status", "SUDAH BAYAR")
                ->where("jenis", "SETORAN MASA")
                ->first();

            $getTarif = DB::select("select tarifpajak from vw_ref_tarifpajak where kode in (select kdklasifikasi from vw_ref_sp2d where nop='" . $data['nopd'] . "')")[0]->tarifpajak;
            $tarif = $getTarif / 100;

            // $laporanDB[$keyLaporan] = new MSPTPDSP2D;
            $laporanDB[$keyLaporan]['npwpd'] = $objek['npwp'];
            $laporanDB[$keyLaporan]['jenispajak'] = $objek['kdjenispajak'];
            $laporanDB[$keyLaporan]['idklasifikasi'] = $objek['kdklasifikasi'];
            $laporanDB[$keyLaporan]['sanksiadministrasi'] = $BillSP2D->jumlah_sanksi;
            $laporanDB[$keyLaporan]['pajaksudahbayar'] = $BillSP2D->jumlah_telah_dibayar;
            $laporanDB[$keyLaporan]['nopd'] = $data['nopd'];
            $laporanDB[$keyLaporan]['masapajak'] = $data['masapajak'];
            $laporanDB[$keyLaporan]['tahunpajak'] = $data['tahunpajak'];
            $laporanDB[$keyLaporan]['jumlahcetak'] = 0;

            $jumlahOmset[$keyLaporan] = 0;
            if (isset($data['dataDetail'])) {
                foreach ($data['dataDetail'] as $keyDetail => $detail) {
                    $findIdFasilitas = Fasilitas::where('kdfasilitas', $detail['idfasilitas'])->count();
                    if ($findIdFasilitas == 1) {
                        // $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']] = new DBayarSPTPDSP2D;
                        // $detailDB[$detail['nopd']."-".$detail['masapajak']."-".$detail['tahunpajak']."-".$detail['idfasilitas']]->idsptpd = $vidsptpd;
                        $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['idfasilitas'] = $detail['idfasilitas'];
                        $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['fasilitaslain'] = 0;
                        $laporanDB[$keyLaporan]['detail'][$detail['idfasilitas']]['jumlah'] = $detail['jumlahbayar'];
                        $jumlahOmset[$keyLaporan] += $detail['jumlahbayar'];
                    } else {
                        session()->flash('error', "Maaf ID Fasilitas yang anda masukan di Sheet Pendukung tidak valid!");
                        return redirect('wp/' . $request->segment(2) . '/mass_insert');
                    }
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
            $laporanDB[$keyLaporan]['entriby'] = "BULK" . $generatedSequence;
            if (isset($data['dataPendukung'])) {
                foreach ($data['dataPendukung'] as $keyPendukung => $pendukung) {
                    $explodeExt = explode('.', $pendukung['namafile']);
                    $ext = end($explodeExt);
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

        $folder = Auth::user()->nik_npwp_nokehakiman . "depepe";
        $pajakonlinefiles = config('bprd.pajakonlinefiles');
        $destination = $pajakonlinefiles . '/Data-Wajib-Pajak/' . $folder;
        // Saving process
        foreach ($laporanDB as $laporan) {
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
                    $ref = RefPDKGSPTPD::where('idpendukung', $pendukung['idpendukung'])->where('jenispajak', $request->koderef)->first();
                    $oldName = $destination . "/" . $pendukung['filelampiran'];
                    // $newFileName = str_replace('/', '_', $ref->deskripsi).date('dmyhis').'.'.$pendukung['filetype'];
                    $newFileName = str_replace('/', '_', $ref->deskripsi) . date('dmyhis') . $laporan['nopd'] . $laporan['tahunpajak'] . $laporan['masapajak'] . '.' . $pendukung['filetype'];
                    $newPath = $destination . "/" . $newFileName;
                    $rename = rename($oldName, $newPath);
                    if ($rename) {
                        $pendukung['filelampiran'] = $newFileName;
                    }
                    PdkgSPTPDSP2D::create($pendukung);
                }
            }
        }

        $laporanNameFile = "Laporan-" . $generatedSequence . "." . $fileLaporan->extension();
        $lampiranNameFile = "Laporan-" . $generatedSequence . "." . $fileLampiran->extension();
        $fileLaporan->move($destination, $laporanNameFile);
        $fileLampiran->move($destination, $lampiranNameFile);

        $msptpd = new MSPTPDBulk;
        $msptpd->id = $generatedSequence;
        $msptpd->entriby = Auth::user()->nik_npwp_nokehakiman;
        $msptpd->filelaporan = $laporanNameFile;
        $msptpd->filependukung = $lampiranNameFile;
        $msptpd->status = 1;
        $msptpd->keterangan = "Mass Insert telah berhasil.";
        $msptpd->save();

        session()->flash('success', "Mass Insert telah berhasil");
        return redirect('wp/' . $request->segment(2) . '/mass_insert');
    }

    public function validate_masa_pajak($nop, $masapajak, $tahunpajak)
    {
        $validate_masa_pajak = DB::select("SELECT count(*) AS LAPORAN FROM TBL_M_SPTPD_SP2D WHERE nopd='" . $nop . "' AND masapajak=$masapajak AND tahunpajak=$tahunpajak")[0];

        return json_encode($validate_masa_pajak);
    }

    public function jumlah_pajak_telah_dibayar($nop, $masapajak, $tahunpajak)
    {
        $jumlah_pajak_telah_dibayar = DB::select("SELECT sum(pokok+kenaikan+denda+bunga) jumlahbayar, sum(bunga) jumlahbunga FROM vw_bill_sp2d
                                                   WHERE kodeobjek='" . $nop . "'
                                                   AND substr(periode,2,4)=$tahunpajak AND substr(periode,6,2)=$masapajak
                                                   AND status='SUDAH BAYAR'")[0];
        return json_encode($jumlah_pajak_telah_dibayar);
    }
}
