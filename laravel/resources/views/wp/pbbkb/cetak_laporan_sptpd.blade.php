<style>
    body {
        font-family: 'DejaVuSans';
    }

    p {
        font-size: 11px;
    }

    small {
        font-size: 9px;
    }

    h4 {
        font-size: 14px;
    }

    h5 {
        font-size: 13px;
    }

    .p-left-10 {
        padding-left: 10px;
    }

    .f-normal {
        font-weight: normal;
    }

    .f-bold {
        font-weight: bold;
    }

    .t-left {
        text-align: left;
    }

    @page {
        header: page-header;
        footer: page-footer;
        margin-top: 3.6cm;
        margin-bottom: 1cm;
        margin-left: 1cm;
        margin-right: 1cm;
    }


    table {
        width: 100%;
        max-width: 100%;
        border-collapse: collapse;
        padding: 10px;
    }

    table tr th {
        border: 0.5px solid black;
        font-size: 12px;
        padding: 2px;
    }
</style>

<body>
    <htmlpageheader name="page-header">
        <table>
            <tr>
                <td>
                    <img src="{{public_path('images/logo.png')}}" style="height:70px;" class="img-responsive">
                </td>
                <td style="text-align: right; padding-top: 20px;">
                    <h5 class="col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h5>
                    <p>Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</p>
                </td>
            </tr>
        </table>
        <hr>
    </htmlpageheader>


    <table>
        <tr>
             <th style="width: 50%; padding-top: 10px;">
                SURAT PEMBERITAHUAN PAJAK DAERAH <br>
                ( SPTPD )
                <br>
                 <span style="padding: 5px 0;"> Pajak PBB-KB </span>
                <br>
                <br> <span class="f-normal"> Masa Pajak &nbsp;&nbsp;&nbsp;: {{ $msptpdsp2d->tahunpajak }} </span>
                <br> <span class="f-normal"> Tahun Pajak : {{ bulan($msptpdsp2d->masapajak) }} &nbsp;&nbsp;&nbsp; </span>
             </th>
             <th class="f-normal" style="width: 50%;">
                <span>Kepada</span><br>
                Yth. UPPRD Johar Baru Kota Administrasi Jakarta Pusat<br>
                di Jakarta
             </th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal"> I. Identitas Wajib Pajak </th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;a. Nama Wajib Pajak &nbsp;&nbsp; : &nbsp;&nbsp;&nbsp;&nbsp;{{$object->nama_wp}}</th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;b. Alamat &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;&nbsp;&nbsp;{{$object->alamat_wp}}
             <br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{auth()->user()->rt}} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;{{auth()->user()->rw}}&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Kode Pos {{auth()->user()->kdpos}}
            </th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;c. NPWPD &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;&nbsp;{{$object->npwp}}
            </th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;d. NOPD &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;&nbsp;{{$object->nop}}
        </th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;e. Nama Objek/Usaha &nbsp;: &nbsp;&nbsp;&nbsp;{{$object->nama_op}}</th>
        </tr>
        <tr>
            <th colspan="3" class="t-left f-normal" style="border-top: none; border-bottom: none;">&nbsp;&nbsp;f. &nbsp;Alamat &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: &nbsp;&nbsp;&nbsp;{{$object->alamat_op}}
        </th>
        </tr>
        <tr>
            <th class="t-left f-bold" colspan="2">II. Diisi oleh pengusaha PBB-KB : </th>
        </tr>
        <tr>
            <th class="t-left p-left-10 f-normal" style="padding-left: 25px;" colspan="2"> a. Klasifikasi Usaha : {{ $object->klasifikasi }}  </th>
        </tr>
            <tr>
                <th class="t-left p-left-10 f-normal" style="padding-left: 25px;" colspan="2"> b. Data Pembayaran :  </th>
            </tr>
            <tr style="border: 0.5px solid black;">
              <th class="t-left" style="border: none; padding: 10px 0 10px 25px;">
                  1). Pembayaran Dari
                  @foreach ($get_detail_objects_pelaporan as $object)
                   <div class="f-normal">
                      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; - {{$object->nama}}
                   </div>
                  @endforeach
              </th>
              <th style="border: none; padding-left: 25px;">
                <p>Dalam Rupiah</p>
                @php
                    $jumlah = 0;
                @endphp
                 @foreach ($get_detail_objects_pelaporan as $object)
                    <div class="f-normal">
                        &nbsp;&nbsp;&nbsp;&nbsp; {{fnumber($object->jumlah)}}
                    </div>
                    @php
                        $jumlah += $object->jumlah;
                    @endphp
                @endforeach
              </th>
            </tr>
            <tr>
                <th class="f-bold t-left" style="padding-left: 25px;">2). Dasar Pengenaan Pajak</th>
                <th> Dalam Rupiah </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 50px;">Jumlah 1 ( a + b + c + d )</th>
                <th> {{ fnumber($jumlah) }} </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 25px;">3). Pajak Terutang ({{$object->tarifpajak->tarifpajak}}% x DPP)</th>
                <th> </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 25px;">4). Sanksi Administrasi </th>
                <th> {{ $msptpdsp2d->sanksiadministrasi }} </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 25px;">5). Pajak Yang Telah Dibayar </th>
                <th> {{ $msptpdsp2d->pajaksudahbayar }} </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 25px;">6). Pajak Kurang Atau Lebih Bayar </th>
                <th> {{ $msptpdsp2d->pajakkurangbayar }} </th>
            </tr>
            <tr>
                <th class="f-normal t-left" style="padding-left: 25px;">7). Jumlah Pajak Yang Telah Dibayar </th>
                <th> </th>
            </tr>

    <tr>
        <th class="t-left" style="padding-left: 25px; border-right: none;">Data Pendukung</th>
        <th style="border-left: none;">Lampiran *)</th>
    </tr>

    @foreach ($data_pendukungs as $key => $value)
        <tr style="border: none; border-left: 0.5px solid black; border-right: 0.5px solid black;">
            <th  class="f-normal t-left" style="padding-left: 25px; border-bottom: none; border-right: none;"> {{ $value->deskripsi }}</th>
            @if ($value->filelampiran)
                <th class="f-normal" style="border-bottom: none; border-top: none; border-left: none;"> Ada <del> Tidak ada </del> </th>
            @else
                <th class="f-normal" style="border-bottom: none; border-top: none; border-left: none;"> <del> Ada  </del>  Tidak ada</th>
            @endif
        </tr>
    @endforeach

        <tr>
            <th colspan="3" class="f-normal" style="text-align: left; padding: 10px; border-bottom: none;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Demikian formulir ini diisi dengan sebenar-benarnya dan apabila terdapat ketidak benaran dalam memenuhi kewajiban pengisian SPTPD ini, saya bersedia dikenakan sanksi sesuai Peraturan Daerah yang berlaku.</th>
        </tr>
        <tr style="border-bottom: none;">
            <th class="f-normal" style="padding: 10px; border-top: none; border-right: none; border-bottom: none;">
                Diterima oleh Petugas,<br>
                tanggal Rabu, 17 April 2019
            </th>
            <th class="f-normal" style="border-top: none; border-left: none; border-bottom: none; padding: 0 0 40px 0;">
                Jakarta, Rabu, 17 April 2019 <br>
                WP/Penanggung Pajak/Kuasa,
            </th>
        </tr>
        <tr>
            <th class="f-normal" style="border-top: none; border-right: none;"> ............................ <br>
                 NIP........................
            </th>
            <th class="f-normal" style="border-top: none; border-left: none;">
                THAM MUK FI <br>
                Nama Jelas/Cap/Stempel
            </th>
        </tr>
    </table>
</body>


<table style="width: 100%; border: 1px solid #000;">
    <tr>
        <th style="text-align: left;">PEMERINTAH PROVINSI DKI JAKARTA <br>
            DINAS PENDAPATAN DAERAH <br>
            Jl. Abdul Muis No. 66 Lt. 12 Jakpus
        </th>
        <td>
            <table>
                <tr>
                    <th style="text-align: left;">No SPTPD</th>
                    <td>: /F13400/2019-54</td>
                </tr>
                <tr>
                    <th style="text-align: left;">Masa Pajak</th>
                    <td>: Maret</td>
                </tr>
                <tr>
                    <th style="text-align: left;">Tahun Pajak</th>
                    <td>: 2019</td>
                </tr>
            </table>
        </td>
    </tr>
</table>

<table style="width: 100%; border: 1px solid #000;">
    <tr>
        <th>S P T P D <br> ( SURAT PEMBERTIAHUAN PAJAK DAERAH) <br> PAJAK BAHAN BAKAR KENDARAAN BERMOTOR</th>
    </tr>
</table>

<table style="width: 100%; border: 1px solid #000;">
    <tr>
        <th style="text-align: left; font-weight: normal;">Nama Wajib Pajak</th>
        <td>:PT. PERTAMINA (PERSERO) MOR III</td>
    </tr>
    <tr>
        <th style="text-align: left; font-weight: normal;">Alamat</th>
        <td>:Jl. Kramat Raya No. 59 Jakarta 10450</td>
    </tr>
    <tr>
        <th style="text-align: left; font-weight: normal;">NPWPD</th>
        <td>:11.3.01.04.0.2191</td>
    </tr>
    <tr>
        <th style="text-align: left; font-weight: normal;">Masa Pajak</th>
        <td>: 01 Maret 2019 s.d 31 Maret 2019</td>
    </tr>
</table>


{!! $trCollapse !!}

<table style='width: 100%; padding: 10px; border: 1px solid #000; margin-top: 40px;'>
    <tr>
        <td>JUMLAH PEMUNGUTAN PBBKB {{$idIncrementPbbkb}}</td>
        <td style="text-align: right;">{{ fnumber($grandTotalPembayaranPbbkb) }}</td>
    </tr>
</table>

<p>Demikianlah laporan SPTPD beserta Lampiran, kami sampaikan dengan benar, lengkap dan jelas.</p>


<p style="text-align: right;">
    JAKARTA, 15/04/2019<br>
    PT. Pertamina (Persero) MOR III <br>
    Finance Marketing Operation Region III <br>
    Pjs. Manager
    <br>
    <br>
    <br>
    <br>
    Ismid
</p>
