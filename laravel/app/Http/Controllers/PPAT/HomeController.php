<?php

namespace App\Http\Controllers\PPAT;

use App\Http\Controllers\Controller;
use App\Model\Berita;
use App\Model\PPATException;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth:web_ppat');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $similar = true;
        $exception = PPATException::where('userid', auth()->id())->first();
        if(!$exception) {
            $jwQuery = DB::select("SELECT SYS.UTL_MATCH.JARO_WINKLER_SIMILARITY(UPPER(NAMA), UPPER(NAMA_BPN)) similarity FROM TBL_M_USER_PPAT tmup where userid=(?)", [auth()->id()])[0];
            
            $similar = $jwQuery->similarity >= 85;
        }
        
        $today = today()->format('Y-m-d H:i:s');
        $berita = Berita ::where('status_aktif', 1)
            ->where('tanggal_mulai', '<=', $today)
            ->where(function($query) use ($today) {
                $query->where('tanggal_berakhir', '>=', $today);
                $query->orWhereNull('tanggal_berakhir');
            })
            ->get();

        return view('ppat.homeppat', compact('similar', 'berita'));
    }

    public function edit_user(Request $request)
    { 
        $user = Auth::User();
       
        $user->nama = $request->nama;
        $user->alamat = $request->alamat;
        $user->telp = $request->telp;
        $user->nohp = $request->nohp;
        $user->alamat_kantor = $request->alamat_kantor;
        $user->wilayah_tugas = $request->wilayah_tugas;
        $user->alamatemail = $request->alamatemail;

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
}
