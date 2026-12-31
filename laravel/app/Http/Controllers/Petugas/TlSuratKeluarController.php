<?php

namespace App\Http\Controllers\Petugas;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\MSurat;
use App\Model\TlSurat;
use Auth, Mail, DB, Curl, PDF, File;


class TlSuratKeluarController extends Controller
{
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
        ];
		$msurat = MSurat::where('status_surat_id', 5)->where('kantorid', Auth::User()->kantorid)->orderBy('tgl_rekam', 'desc');
		
        if (!empty($request->kategori_surat_id)) {
            $msurat = $msurat->where('kategori_surat_id', $request->kategori_surat_id);
            $preload['kategori_surat_id'] = $request->kategori_surat_id;
        }
        if (!empty($request->tgl_surat)) {
            $msurat = $msurat->where('tgl_surat', $request->tgl_surat);
            $preload['tgl_surat'] = $request->tgl_surat;
        }
        if (!empty($request->tipe_penerima_id)) {
            $msurat = $msurat->where('tipe_penerima_id', $request->tipe_penerima_id);
            $preload['tipe_penerima_id'] = $request->tipe_penerima_id;
        }
        if (!empty($request->status_surat_id)) {
            $msurat = $msurat->whereHas('tlSurat', function($query) use ($request) {
            	$query->where('status_surat_id', $request->status_surat_id);
            });
            $preload['status_surat_id'] = $request->status_surat_id;
		}
		
		$list_surat = $msurat->get();
		// $list_surat = $msurat->toSql();
		// echo Auth::User()->kantorid;
		// var_dump($list_surat); die;
    	return view('tlsk.index', compact('list_surat', 'preload', 'user'));
    }

    public function update(Request $request)
    {
    	$user = Auth::User();
    	$tlSurat = TlSurat::where('m_surat_id', $request->m_surat_id)->first();
    	if (!$tlSurat) {
    		$tlSurat = new TlSurat;
    		$tlSurat->m_surat_id = $request->m_surat_id;
    		$tlSurat->nip_rekam = $user->username;
    	} else {
    		$tlSurat->tgl_edit = date('Y-m-d');
    		$tlSurat->nip_edit = $user->username;
    	}
	    $tlSurat->status_surat_id = $request->status_surat_id;
    	$tlSurat->tgl_kirim = null;
    	$tlSurat->nama_pengirim = null;
    	$tlSurat->nip_pengirim = null;
    	$tlSurat->nama_penerima = null;
    	$tlSurat->status_penerima = null;
    	$tlSurat->no_kontak_penerima = null;
    	$tlSurat->tgl_diterima = null;
    	if ($request->status_surat_id == 1) {
	    	$tlSurat->tgl_kirim = $request->tgl_kirim;
	    	$tlSurat->nama_pengirim = $request->nama_pengirim;
	    	$tlSurat->nip_pengirim = $request->nip_pengirim;
	    	$tlSurat->nama_penerima = $request->nama_penerima;
	    	$tlSurat->status_penerima = $request->status_penerima;
	    	$tlSurat->no_kontak_penerima = $request->no_kontak_penerima;
	    	$tlSurat->tgl_diterima = $request->tgl_diterima;
	    	$tlSurat->keterangan = $request->keterangan;
    	} else if ($request->status_surat_id == 4) {
	    	$tlSurat->keterangan = $request->keterangan;
    	} else {
	    	$tlSurat->tgl_kirim = $request->tgl_kirim;
	    	$tlSurat->nama_pengirim = $request->nama_pengirim;
	    	$tlSurat->nip_pengirim = $request->nip_pengirim;
	    	$tlSurat->keterangan = $request->keterangan;
    	}
    	if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            $destination = dirname(base_path(), 1).'/monitoringfiles/photo_tl';
            $filename = 'tl_surat_keluar_'.date('dmyhis').'.'.$foto->getClientOriginalExtension();
            if ($foto->isValid()) {
                $foto->move($destination, $filename);
                $tlSurat->foto = $filename;
            }
        }
        if ($tlSurat->save()) {
        	session()->flash('success', 'Status TL Surat berhasil diperbaharui.');
        } else {
        	session()->flash('error', 'Status TL Surat gagal diperbaharui.');
        }
		return redirect('tlsk');
    }

    public function detail(Request $request)
    {
        $surat = MSurat::findOrFail($request->id);
        $data = '';
        if ($surat->tlSurat) {
        	if ($surat->tlSurat->statusTlSurat->status_surat_id == 1) {
        		$data .= '<tr><th>Status TL Surat</th><td>'.$surat->tlSurat->statusTlSurat->nama_status.'</td></tr>';
        		$data .= '<tr><th>Tanggal Kirim</th><td>'.$surat->tlSurat->tgl_kirim.'</td></tr>';
        		$data .= '<tr><th>Nama Pengirim</th><td>'.$surat->tlSurat->nama_pengirim.'</td></tr>';
        		$data .= '<tr><th>NIP Pengirim</th><td>'.$surat->tlSurat->nip_pengirim.'</td></tr>';
        		$data .= '<tr><th>Nama Penerima</th><td>'.$surat->tlSurat->nama_penerima.'</td></tr>';
        		$data .= '<tr><th>Status Penerima</th><td>'.$surat->tlSurat->status_penerima.'</td></tr>';
        		$data .= '<tr><th>Tanggal Diterima</th><td>'.$surat->tlSurat->tgl_diterima.'</td></tr>';
        		$data .= '<tr><th>Nomor Kontak Penerima</th><td>'.$surat->tlSurat->no_kontak_penerima.'</td></tr>';
        		$data .= '<tr><th>Keterangan</th><td>'.$surat->tlSurat->keterangan.'</td></tr>';
        		$data .= '<tr><th>Foto</th><td><img src="'.url('files/photo_tl/'.$surat->tlSurat->foto).'"></td></tr>';
        	} else if ($surat->tlSurat->statusTlSurat->status_surat_id == 4) {
        		$data .= '<tr><th>Status TL Surat</th><td>'.$surat->tlSurat->statusTlSurat->nama_status.'</td></tr>';
        		$data .= '<tr><th>Keterangan</th><td>'.$surat->tlSurat->keterangan.'</td></tr>';
        	} else {
        		$data .= '<tr><th>Status TL Surat</th><td>'.$surat->tlSurat->statusTlSurat->nama_status.'</td></tr>';
        		$data .= '<tr><th>Tanggal Kirim</th><td>'.$surat->tlSurat->tgl_kirim.'</td></tr>';
        		$data .= '<tr><th>Nama Pengirim</th><td>'.$surat->tlSurat->nama_pengirim.'</td></tr>';
        		$data .= '<tr><th>NIP Pengirim</th><td>'.$surat->tlSurat->nip_pengirim.'</td></tr>';
        		$data .= '<tr><th>Keterangan</th><td>'.$surat->tlSurat->keterangan.'</td></tr>';
        		$data .= '<tr><th>Foto</th><td><img src="'.url('files/photo_tl/'.$surat->tlSurat->foto).'"></td></tr>';
        	}
        }
        return $data;
    }
}
