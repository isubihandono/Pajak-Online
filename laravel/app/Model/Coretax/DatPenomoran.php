<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPenomoran extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PENOMORAN';

    public $timestamps = false;

    protected $primaryKey = null;

    public $incrementing = false;

    protected $fillable = array('jenis', 'format', 'nomor');

    public static function generateNomor($jenis, $format, $length)
    {
        // Format Nomor Pelayanan :
        // Ref Unit : 4 Digit
        // Jns Pajak : 2 Digit
        // Jenis Pelayanan : 2 Digit
        // Tahun Pelayanan : 2 Digit
        // Bulan Pelayanan : 2 Digit
        // Nourut : 4 Digit

        // FORMAT NOPD:
        // 1. kode jenis pajak : 2
        // 2. kode kota administrasi : 2
        // 3. kode kecamatan : 3
        // 4. kode kelurahan : 3
        // 5. tahun daftar : 2
        // 6. bulan daftar : 2
        // 7. no urut : 4

        //Pemeriksaan
        // jenis Modul : 01 -- Pemeriksaan
        // Ref Unit : 4 Digit
        // Jns Pajak : 2 Digit
        // Jenis Pelayanan : 2 Digit
        // Tahun Pelayanan : 2 Digit
        // Bulan Pelayanan : 2 Digit
        // Nourut : 4 Digit

        // Ketetapan
        // Ref Unit : 4 Digit
        // Jns Pajak : 2 Digit
        // Jenis ketetapan : 2 Digit --REF PARAM
        // Tahun terbit : 2 Digit
        // Bulan terbit : 2 Digit
        // Nourut : 6 Digit

        //Penagihan
        // jenis Modul : 06 -- LOOKUP_ID REF PARAM PENAGIHAN
        // Ref Unit : 4 Digit
        // Jns Pajak : 2 Digit
        // Jenis Stpd : 2 Digit
        // Tahun Bulan : 2 Digit
        // Nourut : 4 Digit

        $nomor = "";
        $getData = DatPenomoran::whereRaw("jenis='$jenis' AND format='$format'")->first();
        if ($getData) {
            $no = $getData->nomor + 1;
            DatPenomoran::whereRaw("jenis='$jenis' AND format='$format'")->update(['nomor' => $no]);
            $nomor = $format . str_pad($no, $length, 0, STR_PAD_LEFT);
        } else {
            $data = array(
                'jenis' => $jenis,
                'format' => $format,
                'nomor' => 1
            );
            DatPenomoran::create($data);
            $nomor = $format . str_pad(1, $length, 0, STR_PAD_LEFT);
        }

        return $nomor;
    }
}
