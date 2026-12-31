<?php

namespace App\Http\Controllers\Petugas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\MSPTPDSP2D;
use App\Model\SPTPDPetugas;
use App\Model\JenisPajak;
use App\Model\RefSP2D;
use App\Model\PdkgSPTPDSP2D;
use App\Model\DBayarSPTPDSP2D;
use App\Model\DBayarSPTPDPenerangan;
use App\Mail\SPTPDApproved;
use App\Mail\SPTPDRejected;
use Auth,DB,Mail,PDF;

class PelaporanController extends Controller
{
	const STATUS_ONPROGRESS = 2;
	const STATUS_APPROVE = 4;
	const STATUS_REJECT = 3;

	public function __construct()
	{
		$this->middleware('auth:web_petugas');
	}

	public function index($id = null)
    {
        //$user = Auth::User();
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

        return view('petugas.pelaporan', compact('jenispajaks', 'jenisPajak', 'nopd'));
    }

	public function get_dtpelaporan(Request $request)
	{
		$columns = array(
			0 => 'nopd',
			1 => 'tahunpajak',
			2 => 'masapajak',
			3 => 'status',
			4 => 'info',
		);

		$kantor = Auth::User()->kantor->kodeunit_sp2d;
		$nops = $this->getNopdFromRef($kantor);

		$jenispajak = $request->input('jenispajak');

		$totalPelaporan = MSPTPDSP2D::with(['refSP2D','statusPelaporan'])
						->where('jenispajak', $jenispajak)
						->where('status','>=',self::STATUS_ONPROGRESS)
						->whereIn('nopd', function($query) use ($kantor) {
							$query->select('nop')->from('vw_ref_sp2d')->where('kodeunit', $kantor);
						})
						->count();
		$totalFiltered = $totalPelaporan;

		$limit = $request->input('length');
		$start = $request->input('start');
		$order = $columns[$request->input('order.0.column')];
		$dir = $request->input('order.0.dir');

		if (empty($request->input('search.value'))) {
			$pelaporans = MSPTPDSP2D::with(['refSP2D','statusPelaporan'])
							->where('jenispajak', $jenispajak)
							->where('status','>=',self::STATUS_ONPROGRESS)
							->whereIn('nopd', function($query) use ($kantor) {
								$query->select('nop')->from('vw_ref_sp2d')->where('kodeunit', $kantor);
							})
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();
		} else {
			$search = $request->input('search.value');
			$pelaporans = MSPTPDSP2D::with(['refSP2D','statusPelaporan'])
							->where('jenispajak', $jenispajak)
							->where('status','>=',self::STATUS_ONPROGRESS)
							->whereIn('nopd', function($query) use ($kantor) {
								$query->select('nop')->from('vw_ref_sp2d')->where('kodeunit', $kantor);
							})
							->where(function($query) use ($search) {
								$query->where('nopd', 'LIKE', "%{$search}%")
										->orWhere('tahunpajak', 'LIKE', "%{$search}%");
							})
							->offset($start)
							->limit($limit)
							->orderBy($order, $dir)
							->get();

			$totalFiltered = MSPTPDSP2D::with('statusPelaporan')
							->where('jenispajak', $jenispajak)
							->where('status','>=',self::STATUS_ONPROGRESS)
							->whereIn('nopd', function($query) use ($kantor) {
								$query->select('nop')->from('vw_ref_sp2d')->where('kodeunit', $kantor);
							})
							->where(function($query) use ($search) {
								$query->where('nopd', 'LIKE', "%{$search}%")
									->orWhere('tahunpajak', 'LIKE', "%{$search}%");
							})
							->count();
		}

		$data = array();
		// dd($pelaporans);
		if (!empty($pelaporans)) {
			foreach ($pelaporans as $pelaporan)
			{
				$nestedData['nopd'] = $pelaporan->nopd;
				$nestedData['nama_op'] = $pelaporan->refSP2D->nama_op;
				$nestedData['tahunpajak'] = $pelaporan->tahunpajak;
				$nestedData['masapajak'] = $pelaporan->masapajak;
				$nestedData['status'] = $pelaporan->statusPelaporan->keterangan;

				$nestedData['info'] = '<div class="text-center">';
				$nestedData['info'] .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$pelaporan->id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
				// <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingStateSp2d-{{$object->rn}}">
				if($pelaporan->status == self::STATUS_ONPROGRESS)
				{
					$nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Terima Berkas" onclick="approve('.$pelaporan->id.')"><i class="glyphicon glyphicon-ok"></i></a>';
					$nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Tolak Berkas" onclick="reject('.$pelaporan->id.')"><i class="glyphicon glyphicon-remove"></i></a>';
					$nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
				} else {
					$nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Detail Info" onclick="detail_info(\''.$pelaporan->id.'\')"><i class="glyphicon glyphicon-envelope"></i></a>';
					$nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Kirim Pesan" onclick="sendChat(' . $pelaporan->id . ', \' pelaporan sptpd\')"><i class="glyphicon glyphicon-comment"></i></a>';
				}

                if ($pelaporan->status == SELF::STATUS_APPROVE) {
                    $nestedData['info'] .= '&nbsp;&nbsp;&nbsp;<a href="'.url('petugas/pelaporan/cetak_sptpd/'.$pelaporan->id.'/'.$jenispajak).'"  title="Cetak SPTPD" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                }
				$nestedData['info'] .= '</div>';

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

	public function detail(Request $request)
	{
		$pelaporan = MSPTPDSP2D::with(['refSP2D.user', 'bayarSPTPD' => function($query){
			$query->has('fasilitas');
		}])->find($request->id);
		$detilWp = $pelaporan->refSP2D;

		$detilbayars = $pelaporan->bayarSPTPD;

		// if($request->jenispajak == '08'){
		// 	$bayarHtml = '<h4>&nbsp;Data Pembayaran</h4>'.
		// 					'<table class="table table-bordered table-striped table-hover">'.
		// 						'<thead>'.
		// 							'<tr>'.
		// 								'<th width="500">Pembayaran Dari</th>'.
		// 								'<th width="200">Jumlah</th>'.
		// 							'</tr>'.
		// 						'</thead>'.
		// 						'<tbody id="data-pembayaran"></tbody>'.
		// 					'</table>';
		// }else{
		// 	$bayarHtml = '<tr><th colspan="2">Data Pembayaran</th></tr>'.
		// 				'<tr><th width="200">Pembayaran Dari:</th><td>Dalam Rupiah (Rp.)</td></tr>';
		// 	foreach ($detilbayars as $bayar) {
		// 		$bayarHtml .= '<tr><th>'. $bayar->fasilitas->nama .'</th><td id="klasifikasi">'. fnumber($bayar->jumlah) .'</td></tr>';
		// 	}
		// }

		if($request->jenispajak == '08'){
			$bayarHtml = '<h4>&nbsp;Data Pembayaran</h4>'.
							'<table class="table table-bordered table-striped table-hover">'.
								'<thead>'.
									'<tr>'.
										'<th width="500">Pembayaran Dari</th>'.
										'<th width="200" style="text-align: center">Volume Penjualan(KWH)</th>'.
										'<th width="200" style="text-align: center">Harga Jual</th>'.
										'<th width="200" style="text-align: center">Tarif</th>'.
										'<th width="200">Pajak Terhutang</th>'.
									'</tr>'.
								'</thead>'.
								'<tbody id="data-pembayaran"></tbody>'.
							'</table>';
		}else{
			$bayarHtml = '<tr><th colspan="2">Data Pembayaran</th></tr>'.
						'<tr><th width="200">Pembayaran Dari:</th><td>Dalam Rupiah (Rp.)</td></tr>';
			foreach ($detilbayars as $bayar) {
				$bayarHtml .= '<tr><th>'. $bayar->fasilitas->nama .'</th><td id="klasifikasi">'. fnumber($bayar->jumlah) .'</td></tr>';
			}
		}

		$ref_tarif_pajak = kdklasifikasi($pelaporan->idklasifikasi);
		$pct_pajak = $ref_tarif_pajak->tarifpajak;
		$dpp = ($pelaporan->dpp == null) ? 0 : intval($pelaporan->dpp);
		$pajakterutang = ( intval($ref_tarif_pajak->tarifpajak) * $dpp)  / 100;

		$tr = "";
        if($request->jenispajak == '08'){
			$sumPajakTerutangPPJ = 0;
            $data_pembayarans = DBayarSPTPDPenerangan::where('idsptpd', $request->id)->get();
            foreach($data_pembayarans as $bayar){
                $sumPajakTerutangPPJ += $bayar->volume * $bayar->harga_jual * $bayar->tarif / 100;
            }
			$pajakterutang = $sumPajakTerutangPPJ;

			$key = 1;
			foreach ($data_pembayarans as $data_pembayaran) {
				$tr .= "<tr>" .
				"<td>" . $key . ' ) ' . $data_pembayaran->fasilitas->nama . "</td>" .
				"<td style='text-align: center'>" . $data_pembayaran->volume . "</td>" .
                "<td style='text-align: center'>" . fnumber($data_pembayaran->harga_jual) . "</td>" .
                "<td style='text-align: center'>" . $data_pembayaran->tarif .' %'. "</td>" .
                "<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual * $data_pembayaran->tarif /100) . "</td>" .
				//"<td style='text-align: right;' class='data-pembayaran'>" . fnumber($data_pembayaran->volume * $data_pembayaran->harga_jual) . "</td>" .
					"</tr>";
				$key++;
			}
			
        }

		$dokHtml = '';
		$jenispajak = convertJenisPajak($request->jenispajak);
		$pendukungs = pendukung($jenispajak, $request->id);
        $folder = $pelaporan->refSP2D->no_ktp.'depepe';

		foreach ($pendukungs as $pendukung) {
            $href = 'javascript:void(0);';
            if ($pendukung->filelampiran) {
                if ($pendukung->filetype == 'pdf') {
                    $src = url('images/pdf.png');
                    $href = url('images/WP/'.$folder.'/' . $pendukung->filelampiran);
                } else if ($pendukung->filetype == 'xls' || $pendukung->filetype == 'xlsx') {
                    $src = url('images/excel.png');
                    $href = url('images/WP/'.$folder.'/' . $pendukung->filelampiran);
                } else {
                    $src = $href = url('images/WP/'.$folder.'/' . $pendukung->filelampiran);
                }
                $filelampiran ='<a href="'.$href.'" target="_blank"><img src="'.$src.'" class="img-responsive thumbnail" id="display-image-dokumen-pendukung'.$pendukung->id.'" style="max-width: 80%; max-height: 80px; cursor: pointer;"></a>';
            } else {
                $filelampiran ='<img src="'.asset('/images/no-image.jpg').'" class="img-responsive thumbnail" style="max-width: 80%; max-height: 80px;">';
            }

            $dokHtml .= '<div class="row clearfix data-pendukung">'.
                '<div class="col-xs-3">'.
                     $filelampiran.
                    '<input type="file" name="imagedokumenpendukung'.$pendukung->id.'" id="imagedokumenpendukung'.$pendukung->id.'" style="display: none;" accept="image/*;capture=camera" />'.
                '</div>'.
                '<div class="col-xs-9">'.
                    '<p class="m-b-10 font-bold">'. $pendukung->deskripsi .'</p>'.
                    '<span id="filename-dokumen-pendukung'.$pendukung->idpendukung.'"><a href="'.$href.'" target="_blank">'.$pendukung->filelampiran.'</a></span>'.
                '</div>'.
            '</div>';
        }

		$details = array();
		$details['nama_wp'] = $detilWp->nama_wp;
		$details['alamat_wp'] = $detilWp->alamat_wp;
		$details['nop'] = $detilWp->nop;
		$details['npwp'] = $detilWp->npwp;
		$details['nama_op'] = $detilWp->nama_op;
		$details['alamat_op'] = $detilWp->alamat_op;
		$details['alamatemail'] = optional($detilWp->user)->alamatemail;
		$details['telp'] = optional($detilWp->user)->telp;
		$details['alamat_op'] = $detilWp->alamat_op;
		$details['klasifikasi'] = $detilWp->klasifikasi;
		$details['detilbayar'] = $bayarHtml;
		$details['dpp'] = fnumber($dpp);
		$details['pajakterutang'] = fnumber($pajakterutang);
		//fnumber($pelaporan->pajaksudahbayar - $pelaporan->sanksiadministrasi);
		$details['sanksiadministrasi'] = fnumber($pelaporan->sanksiadministrasi);
		$details['pajaksudahbayar'] = fnumber($pelaporan->pajaksudahbayar);
		$details['pajaklebihbayar'] = fnumber($pelaporan->pajaklebihbayar);
		$details['pajakkurangbayar'] = fnumber($pelaporan->pajakkurangbayar);
		$details['dokumen'] = $dokHtml;
		$details['dataPembayarans'] = $tr;

		return json_encode($details);
	}

	public function approve(Request $request)
	{
		$approveSuccess = 'Berkas pelaporan berhasil diterima!';
		$approveFail = 'Berkas pelaporan gagal diterima!';

		$data = array();
		$pelaporan = MSPTPDSP2D::find($request->id);
		if($pelaporan->status != self::STATUS_ONPROGRESS)
		{
			$data['status'] = 'error';
			$data['message'] = 'Status berkas telah berubah';
			return json_encode($data);
		}

		DB::beginTransaction();
		$data['status'] = 'error';
		$data['message'] = $approveFail;

		$pelaporan->status = self::STATUS_APPROVE;
		if($pelaporan->save()) {
			$approval = new SPTPDPetugas;
			$approval->idsptpd = $request->id;
			$approval->tgl = date('Y-m-d H:i:s');
			$approval->status = self::STATUS_APPROVE;
			$approval->petugas = Auth::User()->username;
			$approval->keterangan = $request->keterangan;
			if($approval->save()) {
            	Mail::to($pelaporan->refSP2D->user->alamatemail)->send(new SPTPDApproved($pelaporan));
				$data['status'] = 'success';
				$data['message'] = $approveSuccess;
				DB::commit();
			} else {
				DB::rollBack();
			}
		} else {
			DB::rollBack();
		}

		return json_encode($data);
	}

	public function reject(Request $request)
	{
		$rejectSuccess = 'Berkas pelaporan berhasil ditolak!';
		$rejectFail = 'Berkas pelaporan gagal ditolak!';

		$data = array();
		$pelaporan = MSPTPDSP2D::find($request->id);
		if($pelaporan->status != self::STATUS_ONPROGRESS)
		{
			$data['status'] = 'error';
			$data['message'] = 'Status berkas telah berubah';
			return json_encode($data);
		}

		DB::beginTransaction();
		$data['status'] = 'error';
		$data['message'] = $rejectFail;

		$pelaporan->status = self::STATUS_REJECT;
		if($pelaporan->save()) {
			$approval = new SPTPDPetugas;
			$approval->idsptpd = $request->id;
			$approval->tgl = date('Y-m-d H:i:s');
			$approval->status = self::STATUS_REJECT;
			$approval->petugas = Auth::User()->username;
			$approval->keterangan = $request->keterangan;
			if($approval->save()) {
            	Mail::to($pelaporan->refSP2D->user->alamatemail)->send(new SPTPDRejected($pelaporan));
				$data['status'] = 'success';
				$data['message'] = $rejectSuccess;
				DB::commit();
			} else {
				DB::rollBack();
			}
		} else {
			DB::rollBack();
		}

		return json_encode($data);
	}

	private function getNopdFromRef($kodeunit_sp2d)
	{
		$nop = RefSP2D::select('nop')->where('kodeunit',$kodeunit_sp2d)->get();
		return $nop;
	}

	public function detailMessage(Request $request){
		$data = SPTPDPetugas::where('idsptpd', $request->id)->orderBy('id', 'desc')->first();
		return json_encode($data);
	}

	public function cetakSptpd($id,$jenispajak)
    {
		$msptpdsp2d = MSPTPDSP2D::find($id);
	    $object = RefSP2D::where('nop', $msptpdsp2d->nopd)->first();
        $user = Auth::User();
        $petugas = SPTPDPetugas::where('idsptpd', $id)->orderBy('id', 'desc')->first();
		$data_pendukungs = DB::select("SELECT * FROM TBL_REF_PDKG_SPTPD R LEFT JOIN (SELECT IDPENDUKUNG, FILELAMPIRAN, ROWNUM FROM TBL_D_PDKG_SPTPD_SP2D WHERE IDSPTPD = $id) D ON R.IDPENDUKUNG = D.IDPENDUKUNG WHERE R.JENISPAJAK = '$jenispajak' ORDER BY R.IDPENDUKUNG");
		$title = str_replace("Pajak ", "", $object->jenis_pajak);
		$fasilitases = fasilitas($jenispajak);
		$bayars = DBayarSPTPDPenerangan::where('idsptpd', $id)->get();

		if($jenispajak == '08'){
            $pdf = PDF::loadView('pdf/cetak_laporan_sptpd_ppj', compact('object', 'petugas', 'user', 'title', 'data_pendukungs', 'msptpdsp2d', 'bayars', 'fasilitases'));
            return $pdf->stream('pdf/cetak_laporan_sptpd_ppj.pdf');
        }else{
        	$pdf = PDF::loadView('pdf/cetak_laporan_sptpd', compact('object', 'petugas', 'user', 'data_pendukungs', 'msptpdsp2d', 'title'));
        	return $pdf->stream('pdf/cetak_laporan_sptpd.pdf');
		}
    }
	
}
?>
