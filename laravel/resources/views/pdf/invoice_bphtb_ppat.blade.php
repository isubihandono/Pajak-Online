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
</style>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<body>
    <htmlpageheader name="page-header">
        <table>
            <tr>
                <td>
                    Faktur Pembayaran [{{$mbayarpajak->kode}}]
                </td>
            </tr>
        </table>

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

    <htmlpagefooter name="page-footer">
        <hr>
        <small>Daftar Kode Bayar</small>
    </htmlpagefooter>
    <br>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4>
                <table>
                    <tr>
                        <td>
                            <p>
                                <strong>{{$objek_pajak->nama}}</strong><br>
                                <?php
                                $alamatwp = $objek_pajak->alamat;
                            if (!empty($objek_pajak->rt && !empty($objek_pajak->rw))) {
                                $kdposwp = !empty($objek_pajak->kd_pos) ? ' KODEPOS '.$objek_pajak->kd_pos : '';
                                $alamatwp = $objek_pajak->alamat;
                            }
                            ?>
                            <?php
                            if($wwp == 1){
                            ?>
                            {{$alamatwp}}<br>
                            KELURAHAN <strong>{{$objek_pajak->kelurahan_huni}}</strong><br>
                            KECAMATAN <strong>{{$objek_pajak->kecamatan_huni}}</strong><br>
                            KOTA <strong>{{$objek_pajak->kota_huni}}</strong>
                            </p><br>
                            <?php
                            }else{
                            ?>
                            {{$alamatwp}}<br>
                            KELURAHAN <strong>{{$objek_pajak->kelurahan_badan}}</strong><br>
                            KECAMATAN <strong>{{$objek_pajak->kecamatan_badan}}</strong><br>
                            KOTA <strong>{{$objek_pajak->kota_badan}}</strong>
                            </p><br>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                </table>

            </td>
            <td width="50%">
                <h4>Data Objek Pajak</h4>
                <table>
                    <tr>
                        <td width="30%">Nomor Objek Pajak</td> <td width="5%">:</td><td> {{$objek_pajak->nop_pbb}}</td>
                    </tr>
                    <tr>
                        <?php
                            $alamatop = $objek_pajak->alamat_op.', BLOK/NO. '.$objek_pajak->blok_no.', RT. '.$objek_pajak->rt.', RW. '.$objek_pajak->rw.', Kelurahan. '.$objek_pajak->kelurahan.', Kecamatan. '.$objek_pajak->kecamatan.', '.$objek_pajak->kota;
                            if (!empty($objek_pajak->rt && !empty($bphtbn->rw))) {
                                $kdposop = !empty($objek_pajak->kd_pos) ? ' KODEPOS '.$objek_pajak->kd_pos : '';
                                $alamatop = $mbayarpajak->bphtbn->alamat_op.' RT. '.$objek_pajak->rt.' RW. '.$objek_pajak->rw.$kdposop;
                            }
                        ?>
                        <td>Alamat Objek Pajak</td> <td>:</td><td> {{$alamatop}}</td>
                    </tr>

                </table>

            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td><h4>Data PPAT</h4></td>
                    </tr>
                    <tr>
                        <td><p>
                            <strong>{{$querys->nama_ppat}}</strong><br>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
            <td>
                <table>
                    <tr>
                        <td width="30%">Jenis Perolehan</td> <td width="5%">:</td><td>  {{$bphtb->jenisperolehan}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table>
                    <tr>
                        <td width="30%">Kode Bayar</td> <td width="5%">:</td><td><h4>{{$mbayarpajak->kodebayar}}</h4></td>
                    </tr>
                    <tr>
                        <td width="30%">Nomor Virtual Account</td> <td width="5%">:</td><td><h4>{{$history_va['noVa']}}</h4></td>
                    </tr>
                    <tr>
                        <td>Kanal Pembayaran</td> <td>:</td><td>{{$mbayarpajak->kodebayar}}</td>
                    </tr>
                    <tr>
                        <td>Nama Bank</td> <td>:</td><td>{{$mbayarpajak->carabayar->deskripsi}}</td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="color:red"><h4>Kode Bayar ini hanya berlaku sampai dengan tanggal {{$minggu_depan}}</h4></td>
                    </tr>
                </table>
            </td>
            <td>
                <table>
                    <tr>
                        <td width="30%">Nilai Pokok</td> <td width="5%">:</td><td>  {{fnumber($mbayarpajak->dbayarpajak->pokok)}}</td>
                    </tr>
                    <tr>
                        <td width="30%">Nilai Bunga</td> <td width="5%">:</td><td>  {{$mbayarpajak->dbayarpajak->bunga}}</td>
                    </tr>
                    <tr>
                        <td width="30%">Nilai Denda</td> <td width="5%">:</td><td>  {{$mbayarpajak->dbayarpajak->denda}}</td>
                    </tr>
                    <tr>
                        <td width="30%">Nilai Sanksi</td> <td width="5%">:</td><td>  {{$mbayarpajak->dbayarpajak->sanksi}}</td>
                    </tr>
                    @if($mbayarpajak->carabayarid == 84)
                    <tr>
                        <td width="30%">Biaya Administrasi Bank</td> <td width="5%">:</td><td>  {{fnumber($adminFee)}}</td>
                    </tr>
                    @endif
                </table>
            </td>
        </tr>
        <tr>
            <td style="text-align:right;">&nbsp;
            </td>
            <td style="text-align:right;">Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}<br>
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok)}}</h3>
                 @if($mbayarpajak->carabayarid == 84)
                    <br>
                    <h3>Total Transfer Termasuk Biaya Administrasi Bank:</h3>
                    <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok + $mbayarpajak->dbayarpajak->bunga + $mbayarpajak->dbayarpajak->denda + $mbayarpajak->dbayarpajak->sanksi + $adminFee)}}</h3>
                @endif
            </td>


        </tr>
        <tr>
            <td colspan="5">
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
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
                @endif
            </td>

        </tr>
    </table>
</body>
