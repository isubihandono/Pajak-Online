<?php

namespace App\Model;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\DB;
use Ixudra\Curl\Facades\Curl;
use yajra\Oci8\Eloquent\OracleEloquent as Eloquent;

class Petugas extends Authenticatable
{
    use Notifiable;

    protected $table = 'TBL_M_USER_PETUGAS';
    protected $primaryKey = 'userid';
    public $timestamps = false;
    public $sequence = "SEQ_TBL_M_USER_PETUGAS";

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    public function kantor() {
        return $this->belongsTo('App\Model\Kantor','kantorid');
    }
    public function is_oc() {
        return $this->belongsTo('App\Model\Is_Oc', 'is_oc');
    }
    public function petugas_role() {
        return $this->belongsTo('App\Model\PetugasRole', 'role_jabatan');
    }
    public function petugas_aktif()
    {
        return $this->belongsTo('App\Model\PetugasAktif','aktif');
    }
    public function petugas_jabatan()
    {
        return $this->belongsTo('App\Model\PetugasJabatan','jabatanid');
    }
    public function petugas_superadmin()
    {
        return $this->belongsTo('App\Model\PetugasSuperadmin','superadmin');
    }

    public function isKaUnit(){
        if ($this->petugas_role){
            return strpos($this->petugas_role->keterangan, 'Kepala Unit Pelayanan Pemungutan Pajak Daerah');
        }
        return false;
    }

    public function isKaBadan(){
        if ($this->petugas_role){
            return strpos($this->petugas_role->keterangan, 'Kepala Suku Badan');
        }
        return false;
    }

    public function getStatusEsign($strictMode = false)
    {
        $this->status_tte = "NOT REGISTERED";
        $this->keterangan_tte = "User belum terdaftar";
        if($strictMode){
            if(strlen($this->noktp) < 16) return $this;
        }

        $request = Curl::to(config('services.tte_bsre.url') . '/api/user/status/' . $this->noktp)
                ->withHeader('Authorization: ' . config('services.tte_bsre.auth'))
                ->returnResponseObject()
                ->asJson()
                ->get();

        if($request->status == 200 && $request->content) {
            $this->status_tte = ucfirst(str_replace('_', ' ', $request->content->status));
            $this->keterangan_tte = $request->content->message;
        }

        return $this;
    }

    public function unreadMessageCounter()
    {
        if(!auth()->guard('web_petugas')->check()) return 0;

        $counter = 0;

        $counter = DB::table('thread')
            ->join('message', 'thread.id', '=', 'message.thread_id')
            ->where('message.seen', 0)
            ->where('message.sender_type', "!=", "PETUGAS")
            ->where('thread.kantor_id', auth()->user()->kantorid)
            ->count();

        return $counter;
    }
}
