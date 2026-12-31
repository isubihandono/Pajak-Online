<?php

namespace App\Http\Controllers\wp;

use App\Helpers\VirtualAccountHelper;
use App\Http\Controllers\Controller;
use App\Model\BillPAT;
use App\Model\BillSP2D;
use App\Model\BillReklame;
use App\Model\BillPBB;
use App\Model\BillBPHTB;
use App\Model\JenisPajak;
use App\Model\KodeBayarWait;
use App\Model\RefCaraBayar;
use App\Model\RefPetunjukBayar;
use App\Model\VwBillPBBVa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Redirect;
use PDF;
use Throwable;

class VirtualAccountController extends Controller
{

    const BERDASARKAN_SKPD = 'skpd';
    const BERDASARKAN_KODEBAYAR = 'kodebayar';
    const STATUS_BLM_TERBAYARKAN = 'Belum Terbayarkan';
    const STATUS_TAGIHAN_BELUM_DIBAYAR = 'Tagihan Belum Dibayar';
    const JENIS_PEMBAYARAN_KODE_BAYAR = 'KODE BAYAR';

    private $_listBerdasarkan = [
        'kodebayar' => 'Berdasarkan Kode Bayar',
        'skpd' => 'Berdasarkan SKPD/STPD/SPPT'
    ];
    private $_listSumberTagihan = [
        'nik' => 'Terasosiasi dengan NIK',
        'skpd' => 'Pencarian dengan Nomor SKPD/STPD/NOPD'
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Format indonesia currency
     */
    private function _formatCurrency($amount){
        return 'Rp. '.fnumber($amount);
    }

    private function _parseDetailTagihanVa($details){
        $allJenisPajak = JenisPajak::all()->mapWithKeys(function($item) {
            return [$item['pajakrefid'] => $item['jenispajakid']];
        });

        return collect($details)->map(function($detail) use ($allJenisPajak) {
            $result =[
                "jenispajakid" => isset($allJenisPajak, $allJenisPajak[$detail->kd_jenis_pajak]) ? $allJenisPajak[$detail->kd_jenis_pajak] : '' ,
                "kodebayar" => empty($detail->kode_bayar) ? '-' : $detail->kode_bayar,
                "nopd" => $detail->nop,
                "jenispajak" => $detail->jenis_pajak,
                "noskpd" => empty($detail->no_skpd) ? '-' : $detail->no_skpd,
                "nilai" => $detail->jumlah_tagihan,
                "jumlah" => $this->_formatCurrency($detail->jumlah_tagihan),
                "status" => $detail->status,
                'berdasarkan' => $detail->jenis_pembayaran == strtoupper(self::JENIS_PEMBAYARAN_KODE_BAYAR) ? self::BERDASARKAN_KODEBAYAR : self::BERDASARKAN_SKPD ,
                "jatuh_tempo" => $detail->tanggal_jatuh_tempo,
            ];

            if (JenisPajak::PBB == $result['jenispajakid'] && self::BERDASARKAN_SKPD == $result['berdasarkan']){
                $tahunPajak = str_replace($detail->nop, '', $detail->kode_billing);
                $result['tahun_pajak'] = $tahunPajak ?? '';
                $result['noskpd'] = $detail->nop.'-'.$result['tahun_pajak'];
            }

            $result['id'] = $this->generateId($result);

            return $result;
        });
    }

    private function _getListBank(){
        return RefCaraBayar::where(['isparent' => 1, 'isaktif' => 1, 'type' => RefCaraBayar::TYPE_VIRTUAL_ACCOUNT ])->get()->keyBy('unique_key');
    }

    private function _getListCaraBayar($namaBank = null){
        $list = RefCaraBayar::where(['isparent' => 0, 'isaktif' => 1, 'type' => RefCaraBayar::TYPE_VIRTUAL_ACCOUNT ])
            ->with('petunjukBayar')
            ->orderBy('urutan', 'asc')
            ->get();

        $list = $list->map(function($item) {
            $child = $item->petunjukBayar->sortBy('nomor')->groupBy('parentid');
            $content = [];
            if ($child->get(""))
                $content = $child->get("")->map(function($item) use ($child) {
                    return [
                        'id' => $item->petunjukbayarid,
                        'name' => $item->deskripsi,
                        'content' => $child->get($item->petunjukbayarid)
                    ];
                });

            return [
                'id' => $item->carabayarid,
                'name' => $item->deskripsi,
                'unique_key' => $item->unique_key,
                'child' => $content,
            ];
        })->groupBy('unique_key');

        if (isset($list[$namaBank])){
            return $list[$namaBank];
        }
        return $list;
    }


    private function _getListActiveAndHistory(){
        $userId = $this->_getUserId();
        $params = [
            "user_id" => $userId,
        ];
        $response = VirtualAccountHelper::getHistory($params);

        $history = [];
        $active = [
            "dataSet" => [],
            "totalObjek" => 0,
            "maxObjek" => 10,
            "totalTagihan" => 0,
            "noVa" => '',
            "caraBayar" => [],
        ];

        if ($response['error'] == false){
            $history = collect($response['content']->history)->map(function($item){
            $adminFee = config('bprd.bayar.va.adminfee');
                return [
                    'id' => $item->id_dat_va,
                    'noVa' => $item->no_va,
                    'namaBank' => $item->nama_bank,
                    'totalObjek' => $item->total_data,
                    'totalTagihan' => $this->_formatCurrency($item->total_tagihan),
                    'biaya_administrasi' => $this->_formatCurrency($adminFee),
                    'biaya_administrasi_xbill' => $this->_formatCurrency($item->total_data * $adminFee),
                    'totalTagihan_jumlh_transaksi' => $this->_formatCurrency($item->total_tagihan + ($item->total_data * $adminFee)),
                    'tanggalBayar' => isset($item->tanggal_transaksi) ? VirtualAccountHelper::formatTanggalIndo($item->tanggal_transaksi) : '',
                    'channel' => isset($item->terminal_name) ? $item->terminal_name : '',
                    'status' => $item->status,
                    'masaBerlaku' => VirtualAccountHelper::formatTanggalIndo($item->expired_date),
                    'dataSet' => property_exists($item, 'details_va') ? $this->_parseDetailTagihanVa($item->details_va): [],
                ];
            });

            $tagihanPertama = $history->first();
            if ($tagihanPertama['status'] == self::STATUS_TAGIHAN_BELUM_DIBAYAR){
                $active = array_merge($active, $tagihanPertama);
                $active['caraBayar'] = $this->_getListCaraBayar($active['namaBank']);
            }
        }

        return [
            'history' => $history,
            'active' => $active
        ];
    }

    public function index()
    {
        $getListActiveHistory = $this->_getListActiveAndHistory();
        $active = $getListActiveHistory['active'];
        $history = $getListActiveHistory['history'];

        $listJenisPajak = $this->_getJenisPajak();
        // Jenis Pajak PBB ditiadakan dari list Jenis pajak berdasarkan NIK
        $listJenisPajakNik = $this->_getJenisPajak([13]);
        $listBerdasarkan = $this->_listBerdasarkan;
        $listSumberTagihan = $this->_listSumberTagihan;
        $listCaraBayar = $this->_getListCaraBayar();
        $listBank = $this->_getListBank();

        $estimasiMasaBerlaku = VirtualAccountHelper::estimasiMasaBerlaku([], 'd F Y');

        return view('wp.virtual-account', compact(
            'listJenisPajak',
            'listJenisPajakNik',
            'listBerdasarkan',
            'listSumberTagihan',
            'listBank',
            'listCaraBayar',
            'active',
            'history',
            'estimasiMasaBerlaku'
        ));
    }

    /**
     * Jenis pajak Virtual Account
     */
    private function _getJenisPajak($except = []){
        $listJenisPajak = collect(JenisPajak::virtualAccount())->mapWithKeys(function ($item) use ($except) {
            if (count($except) > 0 && in_array($item['jenispajakid'], $except)){
                return [];
            }
            return [$item['jenispajakid'] => $item['name']];
        })
        ->sortBy(function($item) {
            return $item;
        })->all();

        return $listJenisPajak;
    }

    /**
     * Validasi Cari Tagihan
     */
    private function _validasiSearch(Request $request){
        $typePajak = array_keys($this->_getJenisPajak());
        $listBerdasarkan = array_keys($this->_listBerdasarkan);
        $listSumberTagihan = array_keys($this->_listSumberTagihan);
        $rules = [
            'berdasarkan' => ['required', Rule::in($listBerdasarkan)],
            'sumber_tagihan' => ['required_if:berdasarkan,skpd',Rule::in($listSumberTagihan)],
            'jenis_pajak' => ['nullable', 'required_if:berdasarkan,skpd', Rule::in($typePajak)],
            'noskpd' => ['required_if:sumber_tagihan,skpd'],
            'start' => ['required_unless:validasi,1', 'integer'],
            'length' => ['required_unless:validasi,1', 'integer']
        ];

        $messages = [];
        $attributes = [
            'jenis_pajak' => 'Jenis Pajak',
            'sumber_tagihan' => 'Sumber Tagihan',
            'skpd' => 'SKPD',
            'noskpd' => 'No. SKPD/STPD/SPPT',
            'nopd' => 'NOPD',
            "kodebayar" => 'Kode Bayar'
        ];

        $validator = Validator::make($request->all(), $rules, $messages,  $attributes);
        if ($validator->fails()) {

            $listErrors = [];
            foreach ($validator->errors()->toArray() as $errors){
                if (count($errors)){
                    foreach ($errors as $err){
                        $listErrors[] = $err.'<br/>';
                    }
                }
            }

            throw new ValidationException($validator, response([
                'status' => false,
                'message' => $listErrors
            ]));
        }
    }

    /**
     * Cari Tagihan Berdasarkan SKPD/STPD/SPPT
     */
    private function _getBerdasarkanSkpdStpdSppt(Request $request){
        if ($request->jenis_pajak == 4){
            return $this->_getBillPat($request);
        } else if ($request->jenis_pajak == 13){
            return $this->_getBillPbb($request);
        } else if ($request->jenis_pajak == 8){
            return $this->_getBillReklame($request);
        } else if (in_array($request->jenis_pajak, JenisPajak::sp2d())){
            return $this->_getBillSp2d($request);
        } else if ($request->jenis_pajak == 11){
            return $this->_getBillBphtb($request);
        }
    }

    /**
     * Tagihan Berdasarkan SKPD PAT
     */
    private function _getBillPat(Request $request){

        $query = BillPAT::where('status_bayar', BillPAT::BELUM_DIBAYAR)
                ->orderBy('bulan_skpd', 'desc');

        if ($request->sumber_tagihan == 'nik'){
            $user = Auth::User();
            $query->with('refPAT');
            $query->whereHas('refPAT', function($sub) use ($user){
                $sub->where('no_ktp', $user->nik_npwp_nokehakiman);
                $sub->orWhere('npwp_pusat', $user->nik_npwp_nokehakiman);
            });
        } else {
            $query->where(function($sub) use ($request) {
                $sub->where('nomor_skpd', $request->noskpd);
                $sub->orWhere('nopd', $request->noskpd);
            });
        }

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) {
            $result = [
                'kodebayar' => '-',
                'nopd' => $item['nopd'],
                'jenispajakid' => 4,
                'jenispajak' => 'PAT',
                'noskpd' => $item['nomor_skpd'],
                'nilai' => $item['pajak_terutang'],
                'jumlah' => $this->_formatCurrency($item['pajak_terutang']),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_SKPD,
                'jatuh_tempo' => $item['tgl_jth_tempo_bayar'] ? date('Y-m-d', strtotime($item['tgl_jth_tempo_bayar'])) : '',
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];

    }

    /**
     * Tagihan Berdasarkan SKPD Reklame
     */
    private function _getBillReklame(Request $request){
        $query = BillReklame::where('status_bayar', BillReklame::BELUM_DIBAYAR);

        if ($request->sumber_tagihan == 'nik'){
            $user = Auth::User();
            $query->with('refReklame');
            $query->whereHas('refReklame', function($sub) use ($user){
                $sub->where('no_ktp', $user->nik_npwp_nokehakiman);
                $sub->orWhere('npwp_pusat', $user->nik_npwp_nokehakiman);
            });
        } else {
            $query->where(function($sub) use ($request) {
                $sub->where('no_skpd', $request->noskpd);
                $sub->orWhere('nopd', $request->noskpd);
            });
        }

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) {
            $result = [
                'kodebayar' => '-',
                'nopd' => $item['nopd'],
                'jenispajak' => 'Pajak Reklame',
                'jenispajakid' => 8,
                'noskpd' => $item['no_skpd'],
                'nilai' => $item['total_bayar'],
                'jumlah' => $this->_formatCurrency($item['total_bayar']),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_SKPD,
                'jatuh_tempo' => $item['batas_penyetoran'] ? date('Y-m-d', strtotime($item['batas_penyetoran'])) : '',
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];
    }

    /**
     * generate key identifier
     */
    private function generateId($params){
        return  $params['jenispajakid'].'-'.$params['nopd'].'-'.$params['kodebayar'].'-'.$params['noskpd'];
    }

    /**
     * Tagihan Berdasarkan SKPD SP2D
     */
    private function _getBillSp2d(Request $request){
        $query = BillSP2D::where('status', 'BLM LUNAS');
        $jenispajakid = $request->jenis_pajak;
        $jenisPajak = collect(JenisPajak::listSp2d())->firstWhere('jenispajakid', $jenispajakid);
        $query->with('refSP2D');
        if ($request->sumber_tagihan == 'nik'){
            $user = Auth::User();
            $query->whereHas('refSP2D', function($sub) use ($user, $jenisPajak){
                $sub->where('kdjenispajak', $jenisPajak['id']);
                $sub->where('no_ktp', $user->nik_npwp_nokehakiman);
                $sub->orWhere('npwp', $user->nik_npwp_nokehakiman);
            });
        } else {
            $query->where(function($sub) use ($request) {
                $sub->where('i_skpd', $request->noskpd);
                $sub->orWhere('kodeobjek', $request->noskpd);
            });
        }

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) use ($jenispajakid) {
            $jumlah = $item['pokok'] + $item['kenaikan'] + $item['bunga'] + $item['denda'];
            $result = [
                'kodebayar' => '-',
                'nopd' => $item['kodeobjek'],
                'jenispajak' => $item->refSP2D->jenis_pajak,
                'jenispajakid' => $jenispajakid,
                'noskpd' => $item['i_skpd'],
                'nilai' => $jumlah,
                'jumlah' => $this->_formatCurrency($jumlah),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_SKPD,
                'jatuh_tempo' => $item['d_jatuh_tempo'] ? date('Y-m-d', strtotime($item['d_jatuh_tempo'])) : '',
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];
    }

    /**
     * Tagihan Berdasarkan SPPT PBB
     */
    private function _getBillPbb(Request $request){
        // return  $params['jenispajakid'].'-'.$params['nopd'].'-'.$params['kodebayar'].'-'.$params['noskpd'];
        $query = VwBillPBBVa::where('status_pembayaran', '!=', 'LUNAS')
                ->selectRaw('ROWIDTOCHAR(rowid) as "rowid"')
                ->select('nop', 'thn_pajak_sppt', 'pbb_yg_harus_dibayar_sppt', 'tgl_jatuh_tempo_pembayaran')
                ->orderBy('thn_pajak_sppt', 'desc');

        if ($request->sumber_tagihan == 'nik'){
            $user = Auth::User();
            $query->with('refPbb');
            $query->whereHas('refPbb', function ($sub) use ($user){
                $sub->where('no_ktp', $user->nik_npwp_nokehakiman);
                $sub->orWhere('npwp', $user->nik_npwp_nokehakiman);
            });
        } else {
            $query->where(function($sub) use ($request) {
                $sub->where('nop', $request->noskpd);
            });
        }

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) {
            $result =  [
                'kodebayar' => '-',
                'nopd' => $item['nop'],
                'jenispajak' => 'PBB',
                'jenispajakid' => JenisPajak::PBB,
                'noskpd' => $item['nop'].'-'.$item['thn_pajak_sppt'],
                'nilai' => $item['pbb_yg_harus_dibayar_sppt'],
                'jumlah' => $this->_formatCurrency($item['pbb_yg_harus_dibayar_sppt']),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_SKPD,
                'tahun_pajak' => $item['thn_pajak_sppt'],
                'jatuh_tempo' => $item['tgl_jatuh_tempo_pembayaran'] ? date('Y-m-d', strtotime($item['tgl_jatuh_tempo_pembayaran'])) : ''
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];
    }


    /**
     * Tagihan Berdasarkan SKPD BPHTB
     */
    private function _getBillBphtb(Request $request){
        $query = BillBPHTB::where('status_bayar', '=', 'BELUM LUNAS');

        if ($request->sumber_tagihan == 'nik'){
            $user = Auth::User();
            $query->where(function($sub) use ($user){
                $sub->where('npwpd', $user->nik_npwp_nokehakiman);
            });
        } else {
            $query->where(function($sub) use ($request) {
                $sub->where('no_ketetapan', $request->noskpd);
                $sub->orWhere('nopd', $request->noskpd);
            });
        }

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) {
            $result = [
                'kodebayar' => '-',
                'nopd' => $item['nopd'],
                'jenispajak' => 'Pajak BPHTB',
                'jenispajakid' => 11,
                'noskpd' => $item['no_ketetapan'],
                'nilai' => $item['total_ketetapan'],
                'jumlah' => $this->_formatCurrency($item['total_ketetapan']),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_SKPD,
                'jatuh_tempo' => $item['tanggal_jatuh_tempo'] ? date('Y-m-d', strtotime($item['tanggal_jatuh_tempo'])) : '',
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];
    }

    /**
     * Validasi data tagihan
     */
    private function _validasiCreate(Request $request){
        $namaBank = $this->_getListBank()->keys()->toArray();
        $listBerdasarkan = array_keys($this->_listBerdasarkan);
        $rules = [
            'bank' => ['required', Rule::in($namaBank)],
            'list' => ['required'],
            'list.*.jenispajakid' => ['required'],
            'list.*.berdasarkan' => ['required', Rule::in($listBerdasarkan)],
            'list.*.noskpd' => ['required_if:type,skpd'],
            'list.*.nopd' => ['required'],
            'list.*.kodebayar' => ['required_if:type,kodebayar'],
            'list.*.jatuh_tempo' => ['required'],
        ];

        $messages = [];
        $attributes = [
            'bank' => 'Bank',
            'list' => 'List Tagihan',
            'list.*.jenispajakid' => 'Jenis Pajak',
            'list.*.berdasarkan' => 'Berdasarkan',
            'list.*.noskpd' => 'No. SKPD/STPD/SPPT',
            'list.*.nopd' => 'NOPD',
            'list.*.kodebayar' => 'Kodebayar',
            'list.*.jatuh_tempo' => 'Tanggal Jatuh Tempo',
        ];

        $validator = Validator::make($request->all(), $rules, $messages,  $attributes);
        if ($validator->fails()) {

            $listErrors = [];
            foreach ($validator->errors()->toArray() as $errors){
                if (count($errors)){
                    foreach ($errors as $err){
                        $listErrors[] = $err.'<br/>';
                    }
                }
            }

            throw new ValidationException($validator, response([
                'status' => false,
                'message' => $listErrors
            ]));
        }
    }

    /**
     * populate data yang akan dikirim ke virtual akun berdasarkan dokumen spek pos v1.2
     */
    private function _processDataVa($item){
        $jenisPajak = JenisPajak::where('jenispajakid', $item['jenispajakid'])->first();
        $result = [
            "kode_payment" => "2000",
            "kode_billing" => $item['kodebayar'],
            "kd_jenis_pajak" => $jenisPajak->pajakrefid,
            "nama_jenis_pajak" => $jenisPajak->jenispajak,
            "tanggal_jatuh_tempo" => $item['jatuh_tempo'],
            "nominal" => (float) $item['nilai'],
            "nop" => $item['jenispajakid'] == JenisPajak::PAT ? $item['nopd'] : str_replace('.','',$item['nopd']),
            "no_skpd" => $item['noskpd']
        ];
        if ($item['berdasarkan'] == 'skpd'){
            $result['kode_payment'] = "3000";
            $result['kode_billing'] = $item['noskpd'];
            if ($item['jenispajakid'] == JenisPajak::PBB){
                $result['kode_payment'] = "1000";
                $result['tahun_pajak'] = $item['tahun_pajak'];
                $result['kode_billing'] = $item['nopd'].$item['tahun_pajak'];
            }
        }

        return $result;
    }

    /**
     * Buat Virtual Account
     */
    public function create(Request $request){
        $this->_validasiCreate($request);

        $response = [
            'status' => false,
            'message' => ["Gagal Menyimpan Virtual Account."]
        ];

        try{
            $listTagihan = collect($request->list);

            $dataRequest = [
                "nama_bank" => $request->bank,
                "tanggal_request" => date("Y-m-d"),
                "user_id" => $this->_getUserId(),
                "total_amount" => $listTagihan->sum('nilai'),
                "data_billing" => $listTagihan->map(function($item) { return $this->_processDataVa($item); })->toArray()
            ];

            $result = VirtualAccountHelper::createBilling($dataRequest);

            if ($result['error'] == false){
                $history = $this->_getListActiveAndHistory();
                $response = [
                    'status' => true,
                    'message' => 'Virtual Account Berhasil disimpan.',
                    'active' => $history['active'],
                    'history' => $history['history'],
                ];
                session()->flash('success', 'Virtual Account Berhasil disimpan.');
            } else {
                $response['message']  = $result["response"];
                Log::error('Gagal Simpan Virtual Account', $result);
            }
        }catch(Throwable $ex){
            Log::error($ex);
        }

        return json_encode($response);
    }

    /**
     * Search Tagihan Berdasarkan Kodebayar
     */
    private function _getBerdasarkanKodebayar(Request $request){
        $query = KodeBayarWait::where([
                    ['userid', $this->_getUserId()],
                    ['nopd', 'like', $request->nopd ?? '%'],
                    ['jenispajakid', 'like', $request->jenis_pajak ?? '%'],
                    ['no_skpd', 'like', $request->noskpd ?? '%']
                ])
                ->orderBy('tglpermohonan', 'desc');

        $total = $query->count();

        $item = $query->offset($request->start)
                ->limit($request->length);

        $item = $query->get()->map(function($item) {
            $result = [
                'kodebayar' => $item['kodebayar'],
                'nopd' => $item['nopd'],
                'jenispajak' => $item['jenispajak'],
                'jenispajakid' => $item['jenispajakid'],
                'noskpd' => empty($item['no_skpd']) ? '-' : $item['no_skpd'],
                'nilai' => $item['nilai'],
                'jumlah' => $this->_formatCurrency($item['nilai']),
                'status' => self::STATUS_BLM_TERBAYARKAN,
                'berdasarkan' => self::BERDASARKAN_KODEBAYAR,
                'jatuh_tempo' => $item['tglpermohonan'] ? Carbon::createFromFormat('Y-m-d H:i:s', $item['tglpermohonan'])->addDays(config('bprd.kode_bayar_expiry_after'))->toDateString() : '',
            ];

            $result['id'] = $this->generateId($result);

            return $result;
        });

        return [
            'recordsTotal' => $item->count(),
            'recordsFiltered' => $total,
            'data' => $item,
        ];

    }

    /**
     * Cari Tagihan
     */
    public function search(Request $request){

        $this->_validasiSearch($request);

        if ($request->validasi){
            return json_encode([
                "status" => true,
            ]);
        }

        $result = [];
        if (isset($this->_listBerdasarkan[$request->berdasarkan])){
            if ($request->berdasarkan == self::BERDASARKAN_KODEBAYAR){
                $result = $this->_getBerdasarkanKodebayar($request);
            }
            else if ($request->berdasarkan == self::BERDASARKAN_SKPD){
                $result = $this->_getBerdasarkanSkpdStpdSppt($request);
            }
        }

        $result['draw'] = $request->draw;

        return json_encode($result);
    }

    private function _getUserId(){
        return Auth::user()->userid;
    }

     /**
     * Detail Tagihan Virtual Account
     */
    public function getDetail(Request $request, $id){

        $result = [
            'status' => false,
            'data' => [],
            'message' => 'Gagal Mendapatkan data Detail Tagihan.',
        ];
        if ($id){
            $response = VirtualAccountHelper::getDetail([
                "id_dat_va" => (int) $id,
            ]);

            if ($response['error'] == false){
                if ($response['content']->user_id == $this->_getUserId()){
                    $result = [
                        'status' => true,
                        'data' => $this->_parseDetailTagihanVa($response['content']->details_va),
                    ];
                }
            } else {
                Log::error($response);
                $result['message'] = $response["response"];
            }
        }

        return json_encode($result);
    }

    public function cetak_invoice($noVa)
    {
        $user = Auth::User();
        $petunjukbayarvirtual1 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 1)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual2 = RefPetunjukBayar::where('carabayarid', 2)->where('parentid', 9)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual3 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 16)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual4 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 24)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual5 = RefPetunjukBayar::where('carabayarid', 4)->where('parentid', 31)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual6 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 35)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual7 = RefPetunjukBayar::where('carabayarid', 3)->where('parentid', 42)->orderBy('nomor', 'ASC')->get();
        $petunjukbayarvirtual8 = RefPetunjukBayar::where('carabayarid', 5)->where('parentid', 51)->orderBy('nomor', 'ASC')->get();
        $carabayar1 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 1)->get();
        $carabayar2 = RefPetunjukBayar::where('carabayarid', 2)->where('petunjukbayarid', 9)->get();
        $carabayar3 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 16)->get();
        $carabayar4 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 24)->get();
        $carabayar5 = RefPetunjukBayar::where('carabayarid', 4)->where('petunjukbayarid', 31)->get();
        $carabayar6 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 35)->get();
        $carabayar7 = RefPetunjukBayar::where('carabayarid', 3)->where('petunjukbayarid', 42)->get();
        $carabayar8 = RefPetunjukBayar::where('carabayarid', 5)->where('petunjukbayarid', 51)->get();

        $history = $this->_getListActiveAndHistory();

        $pdf = PDF::loadView('pdf.cetak_invoice_va',compact('petunjukbayarvirtual1', 'petunjukbayarvirtual2', 'petunjukbayarvirtual3', 'petunjukbayarvirtual4', 'petunjukbayarvirtual5', 'petunjukbayarvirtual6', 'petunjukbayarvirtual7', 'petunjukbayarvirtual8', 'carabayar1', 'carabayar2', 'carabayar3', 'carabayar4', 'carabayar5', 'carabayar6', 'carabayar7', 'carabayar8', 'history'));

        return $pdf->stream('Cetak_Invoice_VA.pdf');
    }

    /**
     * Batal Virtual Account
     */
    public function cancel($noVa){

        // $response = [
        //     'response_code' => 01,
        //     'desc_code' => ["General Error"]
        // ];

        try{
            $dataRequest = [
                "no_va" => $noVa,
            ];

            $result = VirtualAccountHelper::cancelBilling($dataRequest);

            $response = [
                'response_code' => 00,
                'desc_code' => 'success',
            ];
        }catch(Throwable $ex){
            Log::error($ex);
        }

        if($response['response_code'] == 00) {
            session()->flash('success', 'Virtual Account Berhasil dibatalkan.');
            return Redirect::route('virtual-account');
        } else {
            session()->flash('danger', 'Virtual Account Gagal dibatalkan.');
            return Redirect::route('virtual-account');
        }
        // return json_encode($response);
    }
}
