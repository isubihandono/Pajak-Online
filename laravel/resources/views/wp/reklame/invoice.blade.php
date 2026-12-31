<style type="text/css">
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

    @page {
        header: page-header;
        footer: page-footer;
        margin-top: 3.6cm;
        margin-bottom: 2cm;
        margin-left: 2cm;
        margin-right: 2cm;
    }

    table {
        width: 100%;
        text-align: left;
        vertical-align: top;
    }

    th {
        font-weight: bold;
        font-size: 11px;
        text-align: left;
        padding: 0;
    }

    td {
        font-size: 11px;
        padding: 0;
    }

    .table {
        width: 100%;
        max-width: 100%;
        margin-bottom: 20px;
    }

    .table tr td,
    .table tr th {
        padding: 10px;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }
    .qris-image {
      /* position: absolute; */
      left:20;
      right: 0;
      top: 20;
      bottom: 0;
      /* left:15;
      right: 20;
      top: 500;
      bottom: 100; */
      background-image: url({{ public_path('images/informasi_sppt_qris.jpeg') }});
      background-size: contain;
      background-position: bottom center;
      z-index: 1;
    }

    .qris-qr-image {
      position: absolute;
      margin-top: -270px;
      z-index: 2;
    }



    .logo-qris {
            width: 200px; /* Sesuaikan dengan ukuran yang diinginkan */
            height: auto;
        }

        .qris-image {
            width: 200px; /* Sesuaikan dengan ukuran yang diinginkan */
            height: auto;
        }

        .pemprov_bdki_bapenda-qris {
            width: 200px; /* Sesuaikan dengan ukuran yang diinginkan */
            height: auto;
        }

        .qris-not {
            /* margin-right: 10px; */
            width: 200px; /* Sesuaikan dengan ukuran yang diinginkan */
            height: auto;
        }
        .qris-container {
            /* display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;  */
            /* Sesuaikan dengan tinggi yang diinginkan */

            margin-left : 200px;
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
                    <h5 class="col-black">PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h5>
                    <p>Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</p>
                </td>
            </tr>
        </table>
        <hr>
    </htmlpageheader>

    <htmlpagefooter name="page-footer">
        <hr>
        <small>Tagihan Pembayaran [{{$mbayarpajak->kode}} - {{$mbayarpajak->kodebayar}}]</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong>{{$dataWp->pemilik ?? '-'}}</strong><br>
                {{ $dataWp->alamat_pemilik }} RT. {{ Auth::user()->rt }} RW. {{ Auth::user()->rw }} <br>
                KELURAHAN {{ strtoupper(Auth::user()->kelurahan) }} <br>
                KECAMATAN {{ strtoupper(Auth::user()->kecamatan) }}
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="145">Nomor Objek Pajak Daerah</th>
                        <th>{{$dataWp->nopd}}</th>
                    </tr>
                    <tr>
                        <th width="145">Nomor Penetapan</th>
                        <th>{{$dataWp->nomorpenetapan}}</th>
                    </tr>
                    <tr>
                        <th>Alamat Objek Pajak</th>
                        <td>{{$dataWp->alamat_pasang}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <hr>
            </td>
        </tr>
        <tr>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th width="140">Kode Bayar</th>
                        <th>{{$mbayarpajak->kodebayar}}</th>
                    </tr>
                    {{-- <tr>
                        <th>Nomor Virtual Account</th>
                        <th>{{$history_va['noVa']}}</th>
                    </tr> --}}
                    <tr>
                        <th>Kanal Pembayaran</th>
                        <td>{{$mbayarpajak->carabayar->parent->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th>Nama Bank</th>
                        <td>{{$mbayarpajak->carabayar->deskripsi}}</td>
                    </tr>
                    <tr>
                        <th style="color: red;" colspan="2">Kode Bayar ini hanya berlaku selama 14 Hari terhitung sejak tanggal Kode Bayar dibuat</th>
                    </tr>
                </table>
            </td>
            <td>
                <br>
                <table class="table">
                    <tr>
                        <th>Pokok Pajak</th>
                        <td id="total">Rp. {{fnumber($vw_bill->total_pajak)}}</td>
                    </tr>
                    <tr>
                        <th>Denda Telat Daftar</th>
                        <td id="total">Rp. {{fnumber($vw_bill->tambahan_denda)}}</td>
                    </tr>
                    <tr>
                        <th>Denda Telat Bayar</th>
                        <td id="total">Rp. {{fnumber($vw_bill->bunga_tlb)}}</td>
                    </tr>
                    <tr>
                        <th>Total</th>
                        <td id="total">Rp. {{fnumber($vw_bill->total_bayar)}}</td>
                    </tr>
                    {{-- <tr>
                        <th>Nilai Pokok</th>
                        <th>{{fnumber($dbayarpajak->pokok)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Bunga</th>
                        <th>{{fnumber($dbayarpajak->bunga)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Denda</th>
                        <th>{{fnumber($dbayarpajak->denda)}}</th>
                    </tr> --}}

                    @if($mbayarpajak->carabayarid == 84)
                    <tr>
                        <th>Biaya Administrasi Bank</th>
                        <th>{{fnumber($adminFee)}}</th>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($dbayarpajak->nilai)}}</h3>
                @if($mbayarpajak->carabayarid == 84)
                    <br>
                    <h3>Total Transfer Termasuk Biaya Administrasi Bank:</h3>
                    <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi + $adminFee)}}</h3>
                @endif
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br>
                <hr>
                <h4>Cara Pembayaran</h4>
                @if($mbayarpajak->carabayarid == 84)
                @foreach($carabayar4 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual4 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar5 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual5 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar2 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual2 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar1 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual1 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar3 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual3 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar6 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual6 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar7 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual7 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                <br>
                @foreach($carabayar8 as $cara)
                <b>{{$cara->deskripsi}}</b><br>
                @endforeach
                @foreach($petunjukbayarvirtual8 as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                @else
                @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                {!!$petunjuk->nomor!!}. {!!$petunjuk->deskripsi!!}<br>
                @endforeach
                @endif
            </td>
        </tr>
    </table>
    @if($mbayarpajak->carabayarid == 83)
        @if(isset($qrisResponse) && $qrisResponse[39] == "00")
        <div class="qris-image" style="width: 189.37mm; height: 100mm;">
        <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(400)->generate(explode(';',$qrisResponse['61'])[1])) !!} " style="margin-left: 412px; padding-top:155px; width: 119px;">
      </div>
        <div>
        @endif
      </div>
      @endif
</body>
