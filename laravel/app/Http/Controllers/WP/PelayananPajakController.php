<?php

namespace App\Http\Controllers\WP;

use Illuminate\Http\Request;
use Auth;

use App\Helpers\HCPHelper;

use App\Model\Kantor;
use App\Model\RefJenisPajakCT;
use App\Model\RefJenisPelayananCT;

use App\Model\RefJenisPelayananDetailCT;

use App\Model\MPermohonanPelayanan;
use App\Model\DPermohonanPelayanan;
use App\Model\PermohonanPetugas;
use App\Model\JenisPajak;

use Illuminate\Support\Facades\Validator;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PelayananPajakController extends PelayananController
{

    private function _getKantorPelayanan($condition){
        return  DB::selectOne(
            "SELECT * from TBL_REF_KANTOR trk JOIN VW_REF_KELURAHAN k ON k.KD_DATI2 = trk.KD_DATI2 AND k.KD_KECAMATAN = trk.KD_KECAMATAN
                    WHERE trk.KD_DATI2 = ? AND trk.KD_KECAMATAN = ? AND k.KD_KELURAHAN = ?", $condition
        );
    }

    public function get_kantor_pelayanan(Request $request, $jsonReturn = true) {
        $kantor = $this->_getKantorPelayanan([$request->kabkota, $request->kecamatan, $request->kelurahan]);

        echo json_encode($kantor);
    }

    public function detail_wp($id)
    {
        $user = auth()->user();
        $permohonan = MPermohonanPelayanan::where('M_PERMOHONAN_ID',$id)->first();
        $dataDetail = DPermohonanPelayanan::where('M_PERMOHONAN_ID', $id)->get();
        return view('wp.pelayanan.detail_wp', compact('$permohonan'));

    }

    public function get_jenis_pelayanan($jenis_pajak_id) {
        try {
            $jenis_pelayanan = RefJenisPelayananCT::where('id_jns_pajak', $jenis_pajak_id)
                ->where('status_aktif', 'Y')
                ->orderBy('urut', 'asc')->get();

            echo json_encode($jenis_pelayanan);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    // Get Jenis Sub Pelayanan
    public function get_jenis_sub_pelayanan($jenis_pelayanan_id) {
        try {
        	$data = explode('|',$jenis_pelayanan_id);
            $id_jns_pajak = intval($data[0]);
            $urut = intval($data[1]);
            $id_jns_pelayanan = intval($data[2]);

            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $id_jns_pelayanan)
                ->orderBy('urut', 'asc')->get();

            echo json_encode($jenis_sub_pelayanan);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    public function get_jenis_pelayanan_detail($jenis_pelayanan_id) {
        try {
            $jenis_pelayanan_detail = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $jenis_pelayanan_id)->orderBy('urut', 'asc')->orderBy('urut_detail_pelayanan', 'asc')->get();

            return response()->json($jenis_pelayanan_detail);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    /**
     * $condition array [id_jenis_pajak, urut_pelayanan, urut_sub_pelayanan]
     */
    private function _getDataPendukung($condition){
       return DB::select("SELECT
            A.ID_TEMPLATE_DOK_PEL DOKUMENID,
            A.LAMPIRAN_DOKUMEN|| ' ' || nm_sub_detail DOKUMEN,
            A.URUT_PELAYANAN PERSYARATANID,
            A.URUT_DOKUMEN,
            A.KET_OPTIONAL MANDATORY,
            '' LINK_DOKUMEN,
            '' KETERANGAN_DOKUMEN,
            D.ID_JNS_PELAYANAN, D.NM_PELAYANAN_DETAIL,
            D.URUT_DETAIL_PELAYANAN
            FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A,
            REF_JENIS_PELAYANAN_NEW C,
            REF_JENIS_PELAYANAN_DETAIL_NEW D
            WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
            AND C.URUT = A.URUT_PELAYANAN
            AND D.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
            AND A.URUT_DETAIL_PELAYANAN = D.URUT_DETAIL_PELAYANAN
            AND C.ID_JNS_PAJAK = :id_jns_pajak
            AND C.URUT = :urut_jns_pelayanan
            AND D.URUT_DETAIL_PELAYANAN = :urut_detail_pelayanan
            ORDER BY  A.URUT_DOKUMEN ", $condition);
    }

    /**
     * $condition array [id_permohonan, jenis_pajak_id, urut_pelayanan, urut_sub_pelayanan]
     */
    private function _getPrevDataPendukung($condition){
        return DB::select("
                    SELECT
                    A.ID_TEMPLATE_DOK_PEL DOKUMENID,
                    A.LAMPIRAN_DOKUMEN DOKUMEN,
                    A.URUT_PELAYANAN PERSYARATANID,
                    A.URUT_DOKUMEN,
                    A.KET_OPTIONAL MANDATORY,
                    '' LINK_DOKUMEN,
                    '' KETERANGAN_DOKUMEN,
                    C.ID_JNS_PAJAK ID_JENIS_PELAYANAN,
                    B.PATH_FILE,
                    B.NAMA_FILE LAMPIRAN_DOKUMEN,
                    B.FILETYPE,
                    E.URUT_DETAIL_PELAYANAN,
                    B.D_PERMOHONAN_ID,
                    B.M_PERMOHONAN_ID
                    FROM REF_TEMPLATE_DOKUMEN_PEL_NEW A, REF_JENIS_PELAYANAN_NEW C
                    ,TBL_D_PERMOHONAN_PELAYANAN B, TBL_M_PERMOHONAN_PELAYANAN D
                    , REF_JENIS_PELAYANAN_DETAIL_NEW E
                    WHERE A.ID_JNS_PAJAK = C.ID_JNS_PAJAK
                    AND C.URUT = A.URUT_PELAYANAN
                    AND B.ID_TEMPLATE_DOK_PEL = A.ID_TEMPLATE_DOK_PEL
                    AND C.ID_JNS_PAJAK = B.ID_JENIS_PAJAK
                    AND C.URUT = B.URUT_PELAYANAN
                    AND D.M_PERMOHONAN_ID = B.M_PERMOHONAN_ID
                    AND E.ID_JNS_PELAYANAN = C.ID_JNS_PELAYANAN
                    AND B.M_PERMOHONAN_ID = ?
                    AND C.ID_JNS_PAJAK = ?
                    AND C.URUT = ?
                    AND E.URUT_DETAIL_PELAYANAN = ?
                    ORDER BY A.URUT_DOKUMEN", $condition);
    }

    public function getJenisDokumen($namaJenisPajak, $pelayanan_id) {
        try {

            $data = explode('|',$pelayanan_id);
            $id_jns_pelayanan = intval($data[0]);
            $urut_detail_pelayanan = intval($data[1]);
            $id_jns_pajak = intval($data[2]);
            $urut_jns_pelayanan = intval($data[3]);

            $pendukungs = $this->_getDataPendukung(
                [
                    'id_jns_pajak' => $id_jns_pajak,
                    'urut_jns_pelayanan' => $urut_jns_pelayanan,
                    'urut_detail_pelayanan' =>  $urut_detail_pelayanan
                ]
            );

            // get last submitted Pelayanan
            $user = Auth::User();
            $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
                ->where('id_jenis_pajak', $id_jns_pajak)
                ->where('id_jenis_pelayanan', $id_jns_pelayanan)
                ->orderBy('tgl_permohonan', 'desc')
                ->first();

            // get last data pendukung
            $prevDataPendukung = NULL;
            if ($dataMPelayanan !== NULL) {
                $prevDataPendukung = $this->_getPrevDataPendukung([
                    $dataMPelayanan->m_permohonan_id,
                    $id_jns_pajak,
                    $urut_jns_pelayanan,
                    $urut_detail_pelayanan
                ]);
            }

            $data = [
                'pendukung' => $pendukungs,
                'prevDataPendukung' => $prevDataPendukung,
                'prevNoPermohonan' => $dataMPelayanan ? $dataMPelayanan->no_pelayanan : "",
                'noUser' => $user->nik_npwp_nokehakiman
            ];

            echo json_encode($data);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    public function get_dtpelayanan(Request $request, $namaJenisPajak = null)
    {
        $columns = array(
            0 => 'no',
            1 => 'no_pelayanan',
            2 => 'tgl_rekam',
            3 => 'tgl_kirim',
            4 => 'tgl_approve',
            5 => 'unit_kewenangan',
            6 => 'status_pelayanan',
            7 => 'keterangan'
        );

        $user = auth()->user();
        $limit = $request->input('length');
        $start = $request->input('start');
        $order = $columns[$request->input('order.0.column')];
        $dir = $request->input('order.0.dir');
        $pelayanan_id = $request->input('pelayanan_id');
        $pelayanan_detail_id = $request->input('pelayanan_detail_id');
        $jenis_pajak_id = $request->input('jenis_pajak_id');

        if ($order == 'no') {
            $order = 'tgl_rekam';
            $dir = 'desc';
        }

        if (empty($request->input('search.value'))) {
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->where('m_user_id', $user->userid)
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan') $permohonan = $permohonan->orderBy($order, $dir)->get();
            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::where('m_user_id', $user->userid)
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_id, $pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_id)->where('urut_sub_detail', intval(substr($pelayanan_detail_id, -2)));
                })
                ->count();

            $totalFiltered = $totalPermohonan;
        } else {
            $search = strtolower($request->input('search.value'));
            $permohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                 ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->offset($start)
                ->limit($limit);

            if($order != 'status_pelayanan' && $order != 'unit_kewenangan')
                $permohonan = $permohonan->orderBy($order, $dir)->get();

            else $permohonan = $permohonan->get();

            $totalPermohonan = MpermohonanPelayanan::with([
                    "status_pelayanan" => function($q) use($order, $dir) {
                        if($order == 'status_pelayanan')  $q->orderBy('keterangan_id', $dir);
                    },
                    "unit_kewenangan" => function($q) use($order, $dir) {
                        if($order == 'unit_kewenangan')  $q->orderBy('unitkerja', $dir);
                    }
                ])
                ->where(function($query) use ($search, $jenis_pajak_id, $pelayanan_id, $user) {
                    $query->whereRaw('lower(no_pelayanan) LIKE (?)', "%{$search}%");
                    $query->where('m_user_id', $user->userid);
                })
                ->when($jenis_pajak_id != 'ALL', function($q) use ($jenis_pajak_id) {
                    return $q->where('id_jenis_pajak', $jenis_pajak_id);
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id == 'ALL'), function($q) use ($pelayanan_id) {
                    return $q->where('id_jenis_pelayanan', 'like', '%' .$pelayanan_id .'%');
                })
                ->when(($jenis_pajak_id != 'ALL' && $pelayanan_id != 'ALL' && $pelayanan_detail_id != 'ALL'), function($q) use ($pelayanan_detail_id) {
                    return $q->where('id_jenis_pelayanan', $pelayanan_detail_id);
                })
                ->orWhereHas('status_pelayanan', function($q) use ($search) {
                    $q->whereRaw('lower(keterangan_id) LIKE (?)', "%{$search}%");
                })
                ->count();

            $totalFiltered = $totalPermohonan;
        }

        // Setup keterangan field
        $baseurl = ($namaJenisPajak != null) ? "wp/$namaJenisPajak/pelayanan" : "wp/pelayanan";
        foreach($permohonan as $object) {
            $object->keterangan .= '<div id="loader'.$object->m_permohonan_id.'" style="display: none;">
                <img src="'.asset('images/loads.gif').'">
                </div>
                <div id="action'.$object->m_permohonan_id.'">';
            if($object->status_permohonan == 1) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                 $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                // Edit
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/edit_pelayanan/'.$object->m_permohonan_id).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';
                // Kirim
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="request_otp('.$object->m_permohonan_id.')" title="Kirim Permohonan"><i class="glyphicon glyphicon-send"></i></a>';
                // Hapus
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
            } else if($object->status_permohonan == 2 || $object->status_permohonan == 3) {
                // Detail
                //  $object->keterangan .= '<a href="javascript:void(0);" title="Info Detil" onclick="detail_pelaporan(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-th-list"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                if($object->status_permohonan == 2) {
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="resend_otp('.$object->m_permohonan_id.')" title="Kirim Ulang Kode Verifikasi"><i class="glyphicon glyphicon-repeat"></i></a>';
                    $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="input_kode_otp('.$object->m_permohonan_id.')" title="Input Kode Verifikasi"><i class="glyphicon glyphicon-open"></i></a>';
                }
            } else if($object->status_permohonan == 4) {
               // Detail
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/edit_pelayanan/'.$object->m_permohonan_id).'"  title="Edit Pelayanan"><i class="glyphicon glyphicon-edit"></i></a>';
               // Hapus
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" onclick="return delete_pelayanan('.$object->m_permohonan_id.');" title="Hapus Permohonan"><i class="glyphicon glyphicon-trash"></i></a>';
               // Keterangan Petugas
               $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
            } else if($object->status_permohonan == 5) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
                // Cetak Tanda Permohonan
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("$baseurl.//cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
            } else if($object->status_permohonan == 6) {
                // Detail
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url($baseurl.'/details_pelayanan/'.$object->m_permohonan_id).'"  title="Detail Pelayanan" target="_blank"><i class="glyphicon glyphicon-th-list"></i></a>';
                // Keterangan Petugas
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0)" title="Keterangan Petugas"><i class="glyphicon glyphicon-envelope" onclick="get_pesan_petugas('.$object->m_permohonan_id.')"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="'.url("$baseurl.//cetak_permohonan_pelayanan/$object->m_permohonan_id").'" title="Cetak Tanda Terima" target="_blank"><i class="glyphicon glyphicon-print"></i></a>';
                $object->keterangan .= '&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="Cetak SK" onclick="detail_foto(\''.$object->m_permohonan_id.'\');"><i class="glyphicon glyphicon-file"></i></a>';
            }

            $object->keterangan .= '</div>';
        }

        $json_data = array(
            "draw" => intval($request->input('draw')),
            "recordsTotal" => intval($totalPermohonan),
            "recordsFiltered" => intval($totalFiltered),
            "data" => $permohonan,
        );

        echo json_encode($json_data);
    }

    public function get_pesan_petugas($m_permohonan_id) {
        try {
            $ket_petugas = PermohonanPetugas::where('id_m_permohonan', $m_permohonan_id)
                ->orderBy('id_his', 'desc')
                ->first();

            echo json_encode($ket_petugas);
        } catch(Exception $e) {
            echo json_encode($e);
        }
    }

    public function tambahPelayananJenisPajak($namaJenisPajak)
    {
        $dataMPelayanan = new MPermohonanPelayanan();
        return $this->_formPelayanan($namaJenisPajak, $dataMPelayanan);
    }

    public function tambahPelayananJenisPajakPost($namaJenisPajak, Request $request)
    {
        $idJenisPajak = $this->_isAllowedJenisPajak($namaJenisPajak);

        $request->merge(['jenispajakid' => $idJenisPajak]);
        $this->_validateInput($request);
        $this->_validateDataPendukung($request);

        return $this->_insertPermohonan($request, $namaJenisPajak);
    }

    /**
     * validasi request input
     */
    protected function _validateInput(Request $request){

        $v = Validator::make($request->all(),
            [
                'kriteria_wp' => 'required|in:0,1',
                'nama' => 'required',
                'alamat' => 'required',
                'rt' => 'required|max:3|digits_between:1,3',
                'rw' => 'required|max:3|digits_between:1,3',
                'propinsi_wp' => 'required',
                'kabkot_wp' => 'required',
                'kecamatan_wp' => 'required',
                'kelurahan_wp' => 'required',
                'nama_objek' => 'required',
                'alamat_objek' => 'required',
                'rt_objek' => 'required|max:3|digits_between:1,3',
                'rw_objek' => 'required|max:3|digits_between:1,3',
                'provinsi' => 'required|digits:2',
                'kabkot' => 'required|digits:2',
                'kecamatan' => 'required|digits:3',
                'kelurahan' => 'required|digits:3',
                'jenispajakid' => 'required',
                'pelayananid' => 'required',
                'pelayanansubid' => 'required',
                'jenis_dokumen' => 'required|in:1,2',
                'agree' => 'required',
                'imagedokumenpendukung.*' => 'sometimes|mimes:jpeg,png,jpg,pdf,xls,xlsx|max:1024'
            ],
            [
                'digits_between' => ':attribute harus :min sampai :max digit angka.',
                'required' => ':attribute harus diisi',
                'max' => ':attribute tidak boleh lebih dari :max karakter',
                'digits' => ':attribute harus numeric dan :digits karakter',
                'agree.required' => 'Persetujuan harus diceklis',
            ],
            [
                'rw' => 'RW',
                'rt' => 'RT',
                'rt_objek' => 'RT Objek',
                'rw_objek' => 'RW Objek',
                'kriteria_wp' => 'Kriteria',
                'nikpemohon' => 'Nomor Induk Kependudukan (NIK)',
                'npwppemohon' => 'Nomor Pokok WAJIB PAJAK (NPWP)',
                'nama' => 'Nama Wajib Pajak',
                'alamat' => 'Alamat Wajib Pajak',
                'propinsi_wp' => 'Provinsi',
                'kabkot_wp' => 'Kota/Kab. Adm',
                'kecamatan_wp' => 'Kecamatan',
                'kelurahan_wp' => 'Kelurahan',
                'npwpd' => 'NPWPD (Nomor Pokok Wajib Pajak Daerah)',
                'nopd' => 'NOPD (Nomor Objek Pajak Daerah)',
                'no_ketetapan' => 'Nomor Ketetapan Sebelumnya',
                'nama_objek' => 'Nama Objek Pajak',
                'alamat_objek' => 'Alamat Objek Pajak',
                'rt_objek' => 'RT Objek',
                'rw_objek' => 'RW Objek',
                'provinsi' => 'Provinsi Objek',
                'kabkot' => 'Kota/Kab. Adm Objek',
                'kecamatan' => 'Kecamatan',
                'kelurahan' => 'Kelurahan',
                'jenispajakid' => 'Jenis Pajak',
                'pelayananid' => 'Jenis Pelayanan',
                'pelayanansubid' => 'Jenis Sub Pelayanan',
                'jenis_dokumen' => 'Metode Penyampaian Data Pendukung',
                'imagedokumenpendukung' => 'File Data Pendukung',
            ]
        );
        $v->sometimes('nikpemohon', 'required', function ($input) {
            return $input->kriteria_wp == 0;
        });
        $v->sometimes('npwppemohon', 'required', function ($input) {
            return $input->kriteria_wp == 1;
        });
        $v->sometimes(['imagedokumenpendukung'], 'required|array', function ($input) {
            return $input->jenis_dokumen == 1 && $input->m_permohonan_id == null;
        });

        $v->validate();
    }

    private function _validateDataPendukung(Request $request){
        $pendukungs = $this->_getDataPendukung($this->_getConditionDataPendukung($request->pelayanansubid));

        $attributes = [];

        foreach ($pendukungs as $pendukung){
            $attributes['imagedokumenpendukung.'.$pendukung->dokumenid] = 'Dokumen '.trim($pendukung->dokumen);
        }

        $v = Validator::make($request->all(),[],[],$attributes);

        foreach ($pendukungs as $pendukung){
            if ($pendukung->mandatory == 1){
                $v->sometimes(['imagedokumenpendukung.'.$pendukung->dokumenid], 'required', function ($input) {
                    return $input->jenis_dokumen == 1;
                });
            }
        }

        $v->validate();
    }

    private function _getConditionDataPendukung($pelayanan_id){
        $data = explode('|',$pelayanan_id);
        $id_jns_pelayanan = intval($data[0]);
        $urut_detail_pelayanan = intval($data[1]);
        $id_jns_pajak = intval($data[2]);
        $urut_jns_pelayanan = intval($data[3]);

        return [
            'id_jns_pajak' => $id_jns_pajak,
            'urut_jns_pelayanan' => $urut_jns_pelayanan,
            'urut_detail_pelayanan' =>  $urut_detail_pelayanan
        ];
    }

    private function _insertPermohonan(Request $request, $namaJenisPajak){
        $user = auth()->user();

        $datapajak = explode('|',$request->pelayanansubid);
        $jenisDokumen = intval($request->jenis_dokumen);

        $id_jenis_pelayanan = intval($datapajak[0]);
        $urut_detail_pelayanan = intval($datapajak[1]);
        $id_jns_pajak = intval($datapajak[2]);
        $urut_jns_pelayanan = intval($datapajak[3]);
        $id_jns_pelayanan_det = intval($datapajak[4]);

        $MPermohonanPelayanan = new MPermohonanPelayanan;
        $MPermohonanPelayanan->id_jenis_pajak = $id_jns_pajak;
        $MPermohonanPelayanan->id_jenis_pelayanan = $id_jenis_pelayanan;
        $searchVal = array(".", "-");
        if ($request->kriteria_wp == 0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $nik;
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $MPermohonanPelayanan->nik_npwp_pemohon = $npwp;
        }

        $MPermohonanPelayanan->status_permohonan = 1;
        $MPermohonanPelayanan->jenis_dokumen = $jenisDokumen;
        $MPermohonanPelayanan->tgl_permohonan = date("Y-m-d H:i:s");
        $MPermohonanPelayanan->nama_pemohon = strtoupper($request->nama);
        $MPermohonanPelayanan->alamat_pemohon = strtoupper($request->alamat);
        $MPermohonanPelayanan->rt_pemohon = strtoupper($request->rt);
        $MPermohonanPelayanan->rw_pemohon = strtoupper($request->rw);
        $MPermohonanPelayanan->kel_pemohon = strtoupper($request->kelurahan_wp);
        $MPermohonanPelayanan->kec_pemohon = strtoupper($request->kecamatan_wp);
        $MPermohonanPelayanan->dati2_pemohon = strtoupper($request->kabkot_wp);
        $MPermohonanPelayanan->prop_pemohon = strtoupper($request->propinsi_wp);
        $MPermohonanPelayanan->npwpd_pemohon = strtoupper($request->npwpd);
        $MPermohonanPelayanan->nopd_pemohon = strtoupper($request->nopd);
        $MPermohonanPelayanan->no_ketetapan_pemohon = strtoupper($request->no_ketetapan);

        $MPermohonanPelayanan->kd_prop_op = $request->provinsi;
        $MPermohonanPelayanan->kd_dati2_op = $request->kabkot;
        $MPermohonanPelayanan->kd_kec_op = $request->kecamatan;
        $MPermohonanPelayanan->kd_kel_op = $request->kelurahan;

        $MPermohonanPelayanan->kode_wilayah = $request->provinsi.''.$request->kabkot.''.$request->kecamatan.''.$request->kelurahan;
        //$MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek).' RT '.strtoupper($request->rt_objek).' RW '.strtoupper($request->rw_objek);
        $MPermohonanPelayanan->alamat_objek = strtoupper($request->alamat_objek);
        $MPermohonanPelayanan->rt_op = strtoupper($request->rt_objek);
        $MPermohonanPelayanan->rw_op = strtoupper($request->rw_objek);

        $MPermohonanPelayanan->dati2_objek = kota($request->kabkot);
        $MPermohonanPelayanan->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $MPermohonanPelayanan->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);

        $MPermohonanPelayanan->nama_op = strtoupper($request->nama_objek);
        $MPermohonanPelayanan->jenis_pemohon = $request->kriteria_wp;
        $MPermohonanPelayanan->nik_npwp_m_user = $user->nik_npwp_nokehakiman;
        $MPermohonanPelayanan->m_user_id = $user->userid;

        $kantor = DB::selectOne("SELECT ID from TBL_REF_KANTOR WHERE KD_DATI2 = ?  AND  KD_KECAMATAN = ?", [$request->kabkot, $request->kecamatan]);

        $MPermohonanPelayanan->unit_kewenangan =$kantor->id;

        $nopel = $this->get_nopel($kantor->id,$id_jns_pajak,$urut_jns_pelayanan);
        $MPermohonanPelayanan->no_pelayanan = $nopel;
        $MPermohonanPelayanan->urut_sub_detail = $urut_detail_pelayanan;

        //prev layanan, need execute before $MPermohonanPelayanan->save() below
        $dataMPelayanan  = MPermohonanPelayanan::where('m_user_id', $user->userid)
            ->where('id_jenis_pajak', $id_jns_pajak)
            ->where('id_jenis_pelayanan', $id_jenis_pelayanan)
            ->orderBy('tgl_permohonan', 'desc')
            ->first();

        // get last data pendukung
        $prevDataPendukung = [];
        if ($dataMPelayanan !== NULL) {
            $prevDataPendukung = $this->_getPrevDataPendukung([
                $dataMPelayanan->m_permohonan_id, $id_jns_pajak, $urut_jns_pelayanan, $urut_detail_pelayanan
            ]);
        }

        DB::beginTransaction();
        $success = true;
        try {
            if($success == $MPermohonanPelayanan->save()) {
                $dataPendukung = $this->_getDataPendukung([
                    'id_jns_pajak' => $id_jns_pajak,
                    'urut_jns_pelayanan' => $urut_jns_pelayanan,
                    'urut_detail_pelayanan' =>  $urut_detail_pelayanan
                ]);

                // should inside if condition?
                $hcp = new HCPHelper([
                    'base_url' => config('bprd.hcp.pajakonline.api_url'),
                    'username' => config('bprd.hcp.pajakonline.api_username'),
                    'password' => config('bprd.hcp.pajakonline.api_password'),
                    'path' => config('bprd.hcp.pajakonline.api_path')
                ]);

                foreach($dataPendukung as $pendukung){

                    if($request->hasFile('imagedokumenpendukung.'.$pendukung->dokumenid)) {
                        $dokumen = $request->file('imagedokumenpendukung.'.$pendukung->dokumenid);
                        $folder = $user->nik_npwp_nokehakiman.'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;
                        //$filename = str_replace('/', '_', $pendukung->dokumen).date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                        $filename = 'add'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();

                        if (!config('bprd.hcp_upload')) {
                            $dokumen->move($destination, $filename);
                        } else {
                            // HCP upload
                            $hcp->uploadHCPFile($dokumen, $filename);
                            $filename = 'HCP://' . $filename;
                        }

                        $dPendukung = new DPermohonanPelayanan;
                        $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                        $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                        $dPendukung->id_jenis_pajak = $id_jns_pajak;
                        $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                        $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                        $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                        // Urut Detail Pelayanan
                        $dPendukung->urut_sub_detail  = $pendukung->urut_detail_pelayanan;

                        $dPendukung->ket_optional = $pendukung->mandatory;
                        $dPendukung->nama_file = $filename;
                        $dPendukung->path_file = $destination;
                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                        $success = $dPendukung->save() && $success;
                    } else {
                        $nama_file = NULL;
                        $path_file = NULL;
                        $filetype = NULL;

                        foreach($prevDataPendukung as $prevDocs) {
                            if ($prevDocs->dokumenid == $pendukung->dokumenid) {
                                $nama_file = $prevDocs->lampiran_dokumen;
                                $path_file = $prevDocs->path_file;
                                $filetype = $prevDocs->filetype;
                                break;
                            }
                        }

                        $dPendukung = new DPermohonanPelayanan;
                        $dPendukung->m_permohonan_id = $MPermohonanPelayanan->m_permohonan_id;
                        $dPendukung->id_template_dok_pel = $pendukung->dokumenid;
                        $dPendukung->id_jenis_pajak = $id_jns_pajak;
                        $dPendukung->urut_pelayanan = $urut_jns_pelayanan;
                        $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                        $dPendukung->lampiran_dokumen = $pendukung->dokumen;
                        $dPendukung->ket_optional = $pendukung->mandatory;
                        $dPendukung->nama_file = $nama_file;
                        $dPendukung->path_file = $path_file;
                        $dPendukung->filetype = $filetype;
                        $success = $dPendukung->save() && $success;
                    }
                }
            }

            if ($success){
                DB::commit();
                session()->flash('success', "Permohonan Pelayanan Berhasil Dibuat.");
                return redirect('wp/'.$namaJenisPajak);
            } else {
                throw new Exception("Gagal Simpan Permohonan");
            }
        }catch (Exception $ex){
            Log::error("Gagal Buat Permohonan Pelayanan", [$ex]);
            $success = false;
            DB::rollBack();
            session()->flash('error', "Permohonan Pelayanan Gagal Dibuat.");

            return redirect()->back()->withErrors(["Permohonan Pelayanan"])->withInput();
        }
    }

    public function getDataPelayanan($namaJenisPajak, request $request){
        return $this->get_dtpelayanan($request, $namaJenisPajak);
    }

    public function getDetailPelayanan($namaJenisPajak, $id){
        return $this->details_pelayanan($id);
    }

    private function _getPermohonanUserById($id){
        $user = auth('web')->user();
        if ($id !== null){
            $dataMPelayanan  = MPermohonanPelayanan::where('m_permohonan_id', $id)->where('m_user_id', $user->userid)->first();
            if (!$dataMPelayanan){
                abort('404');
            }
        }

        return $dataMPelayanan;
    }

    public function getEditPelayanan($namaJenisPajak, $id){
        $dataMPelayanan = $this->_getPermohonanUserById($id);
        return $this->_formPelayanan($namaJenisPajak, $dataMPelayanan);
    }

    public function postEditPelayanan($namaJenisPajak, $id, Request $request){
        $dataMPelayanan = $this->_getPermohonanUserById($id);
        $request->merge([
            'm_permohonan_id' => $dataMPelayanan->m_permohonan_id,
            'jenispajakid' => $dataMPelayanan->id_jenis_pajak,
            'jenis_dokumen' => $dataMPelayanan->jenis_dokumen,
            // To Skip validation
            'pelayananid' => '1',
            'pelayanansubid' => '1',
        ]);
        $this->_validateInput($request);

        return $this->_updatePelayanan($request, $namaJenisPajak, $dataMPelayanan);
    }

    public function _updatePelayanan(Request $request, $namaJenisPajak, $data_Detail){
        $user = auth()->user();
        $nopel = $data_Detail->no_pelayanan;
        $status = $data_Detail->status_permohonan;
        $urut_sub_detail = $data_Detail->urut_sub_detail;
        $urut_pelayanan = intval(str_replace($data_Detail->id_jenis_pajak,'',$data_Detail->id_jenis_pelayanan));

        $dataPendukung = $this->_getPrevDataPendukung([
            $data_Detail->m_permohonan_id,
            $data_Detail->id_jenis_pajak,
            $urut_pelayanan,
            $data_Detail->urut_sub_detail
        ]);
        //$Data Identitas Wajib Pajak

        $data_Detail->jenis_pemohon = $request->kriteria_wp;
        $searchVal = array(".", "-");
        //print_r(str_replace($searchVal,'',$request->npwppemohon));die();
        if ($request->kriteria_wp==0){
            $nik =str_replace($searchVal, '', $request->nikpemohon);
            $data_Detail->nik_npwp_pemohon = $nik;
        }else{
            $npwp = str_replace($searchVal, '', $request->npwppemohon);
            $data_Detail->nik_npwp_pemohon = $npwp;
        }
        if($status == 4){
            $data_Detail->status_permohonan = 3;
        }

        $data_Detail->nama_pemohon = $request->nama;
        $data_Detail->alamat_pemohon = $request->alamat;
        $data_Detail->rt_pemohon = $request->rt;
        $data_Detail->rw_pemohon = $request->rw;
        $data_Detail->prop_pemohon = $request->propinsi_wp;
        $data_Detail->dati2_pemohon = $request->kabkot_wp;
        $data_Detail->kec_pemohon = $request->kecamatan_wp;
        $data_Detail->kel_pemohon = $request->kelurahan_wp;

        //Data Objek Pajak
        $data_Detail->npwpd_pemohon = $request->npwpd;
        $data_Detail->nopd_pemohon = $request->nopd;
        $data_Detail->nama_op = $request->nama_objek;
        $data_Detail->no_ketetapan_pemohon = $request->no_ketetapan;
        //$data_Detail->alamat_objek = $request->alamat_objek;
        $data_Detail->alamat_objek = strtoupper($request->alamat_objek);
        $data_Detail->rt_op = strtoupper($request->rt_objek);
        $data_Detail->rw_op = strtoupper($request->rw_objek);

        $data_Detail->kode_wilayah = $request->provinsi.$request->kabkot.$request->kecamatan.$request->kelurahan;
        $data_Detail->kd_prop_op = $request->provinsi;
        $data_Detail->kd_dati2_op = $request->kabkot;
        $data_Detail->kd_kec_op = $request->kecamatan;
        $data_Detail->kd_kel_op = $request->kelurahan;
        $data_Detail->kel_objek = kelurahan($request->kabkot, $request->kecamatan, $request->kelurahan);
        $data_Detail->kec_objek = kecamatan($request->kabkot, $request->kecamatan);
        $data_Detail->dati2_objek = kota($request->kabkot);
        $unit_kewenangan = DB::selectOne("
                SELECT ID,UNITKERJA FROM TBL_REF_KANTOR WHERE KD_DATI2  = ? AND KD_KECAMATAN = ? ",
                [$request->kabkot, $request->kecamatan]
        );

        $data_Detail->unit_kewenangan = $unit_kewenangan->id;

        $success = true;
        try{
            DB::beginTransaction();
            if ($success = $data_Detail->save()){
                foreach ($dataPendukung as $pendukung) {
                    if($request->hasFile('imagedokumenpendukung.'.$pendukung->dokumenid)){
                        $dokumen = $request->file('imagedokumenpendukung.'.$pendukung->dokumenid);
                        //print_r()
                        $folder = $user->nik_npwp_nokehakiman.'depepe';
                        $pajakonlinefiles = config('bprd.pajakonlinefiles');
                        $destination = $pajakonlinefiles.'/pelayanan_general/'.$folder.'/'.$nopel;

                        //$filename = 'pel'.str_replace('/', '_', $pendukung->dokumen).$pendukung->d_permohonan_id.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                        $filename = 'pel'.$pendukung->dokumenid.$pendukung->urut_detail_pelayanan.date('dmyhis').'.'.$dokumen->getClientOriginalExtension();
                        $dokumen->move($destination, $filename);

                        $dPendukung = DPermohonanPelayanan::where('m_permohonan_id', $data_Detail->m_permohonan_id)
                            ->where('d_permohonan_id', $pendukung->d_permohonan_id)
                            ->orderBy('d_permohonan_id', 'desc')
                            ->firstOrNew();

                        $dPendukung->m_permohonan_id = $pendukung->m_permohonan_id;
                        $dPendukung->d_permohonan_id = $pendukung->d_permohonan_id;
                        $dPendukung->urut_dokumen = $pendukung->urut_dokumen;
                        $dPendukung->nama_file = $filename;
                        $dPendukung->path_file = $destination;
                        $dPendukung->urut_sub_detail = $pendukung->urut_detail_pelayanan;
                        $dPendukung->filetype = $dokumen->getClientOriginalExtension();
                        $success = $dPendukung->save() && $success;
                    }
                }
            }

            if ($success){
                DB::commit();
                session()->flash('success', 'Berhasil mengubah Data permohonan!');
                return redirect('wp/'.$namaJenisPajak);
            } else {
                throw new Exception("gagal proses");
            }
        }catch (Exception $ex) {
            Log::error("Gagal update permohonan pelayanan", [$ex]);
            session()->flash('error', 'Gagal mengubah data permohonan!');

            return redirect()->back()->withErrors(["Permohonan Pelayanan"])->withInput();
        }
    }

    private function _isAllowedJenisPajak($namaJenisPajak){
        $allowedListJenisPajak = ['bphtb' => JenisPajak::BPHTB];
        if (!isset($allowedListJenisPajak[$namaJenisPajak])){
            abort(404);
        }

        return $allowedListJenisPajak[$namaJenisPajak];
    }

    public function _formPelayanan($namaJenisPajak, $dataMPelayanan){
        $user = auth()->user();

        $idJenisPajak = $this->_isAllowedJenisPajak($namaJenisPajak);

        $jenisPajak = RefJenisPajakCT::select('jns_pajak', 'nama_pajak')->where('id_jenis_pajak', $idJenisPajak)->get();
        $jeniskantor = Kantor::select('id', 'unitkerja')->where('id', '<>', 0)->where('id', '<>', 99)->get();
        $jenis_pelayanan = RefJenisPelayananCT::getJenisPelayanan($idJenisPajak);
        $jenis_sub_pelayanan = [];

        $datalayanan = [
            'id_layanan' => $dataMPelayanan->id_jenis_pelayanan,
            'id_sub_layanan' => $dataMPelayanan->urut_sub_detail,
        ];
        if (!empty(old('pelayanansubid'))){
            $splitLayanan = explode('|',old('pelayanansubid'));
            if (isset($splitLayanan[0])){
                $datalayanan['id_layanan'] = $splitLayanan[0];
            }
            if (isset($dataLayanan[1])){
                $datalayanan['id_sub_layanan'] = $splitLayanan[1];
            }
        }

        if (!empty($datalayanan['id_layanan'])){
            $jenis_sub_pelayanan = RefJenisPelayananDetailCT::where('id_jns_pelayanan', $datalayanan['id_layanan'])->orderBy('urut', 'asc')->get();
        }

        $listkecamatan = [];
        $listkelurahan = [];

        $wilayah = [
            'kd_dati2' => old('kabkot', "71"),
            'kd_kecamatan' => old('kecamatan'),
            'kd_kelurahan' => old('kelurahan'),
        ];

        if (!empty($dataMPelayanan->kode_wilayah)){
            $wilayah = [
                'kd_dati2' => substr($dataMPelayanan->kode_wilayah, 2, 2),
                'kd_kecamatan' => substr($dataMPelayanan->kode_wilayah, 4, 3),
                'kd_kelurahan' => substr($dataMPelayanan->kode_wilayah, 7, 3),
            ];
        }

        if (!empty($wilayah['kd_dati2'])){
            $listkecamatan = list_kecamatan($wilayah['kd_dati2']);
            if (!empty($wilayah['kd_kecamatan'])){
                $listkelurahan = list_kelurahan($wilayah['kd_dati2'], $wilayah['kd_kecamatan']);
            }
        }

        $dataPendukung = [];
        $dataWilayah = null;
        $jenisDokumen = old('jenis_dokumen', $dataMPelayanan->jenis_dokumen);
        if ($jenisDokumen == config('constants.jenis_dokumen.upload_dokumen')){
            $urut_pelayanan = intval(str_replace($dataMPelayanan->id_jenis_pajak,'',$dataMPelayanan->id_jenis_pelayanan));

            $dataPendukung = $this->_getPrevDataPendukung(
            [
                $dataMPelayanan->m_permohonan_id,
                $dataMPelayanan->id_jenis_pajak,
                $urut_pelayanan,
                $dataMPelayanan->urut_sub_detail
            ]);
        } else if ($jenisDokumen == config('constants.jenis_dokumen.kurir')){
            if (!empty($wilayah['kd_dati2']) && !empty($wilayah['kd_kecamatan']) && !empty($wilayah['kd_kelurahan'])){
                $dataWilayah = $this->_getKantorPelayanan([$wilayah['kd_dati2'], $wilayah['kd_kecamatan'], $wilayah['kd_kelurahan']]);
            }
        }



        return view('wp.partials._form_pelayanan', compact(
            'wilayah',
            'datalayanan',
            'dataWilayah',
            'jenis_sub_pelayanan',
            'dataPendukung' ,
            'namaJenisPajak',
            'jenis_pelayanan',
            'dataMPelayanan',
            'listkecamatan',
            'listkelurahan',
            'selectedID',
            'user',
            'jenisPajak',
            'jeniskantor',
            'idSubLayanan'
        ));
    }
}
