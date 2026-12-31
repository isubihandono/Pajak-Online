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
    .table tr td, .table tr th {
        padding: 10px;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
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

    <htmlpagefooter name="page-footer">
        <hr>
        <small>Faktur Pembayaran [{{$mbayarpajak->kode}} - {{$mbayarpajak->kodebayar}}]</small>
    </htmlpagefooter>
    <table>
        <tr>
            <td width="50%">
                <h4>Data Wajib Pajak</h4><br>
                <strong>{{$mbayarpajak->bphtb->namawp}}</strong><br>
                <?php
                $alamatwp = $mbayarpajak->bphtb->alamatwp;
                if (!empty($mbayarpajak->bphtb->rtwp && !empty($mbayarpajak->bphtb->rwwp))) {
                    $kdposwp = !empty($mbayarpajak->bphtb->kdposwp) ? ' KODEPOS '.$mbayarpajak->bphtb->kdposwp : '';
                    $alamatwp = $mbayarpajak->bphtb->alamatwp.' RT. '.$mbayarpajak->bphtb->rtwp.' RW. '.$mbayarpajak->bphtb->rwwp.$kdposwp;
                }
                ?>
                {{$alamatwp}}<br>
                KELURAHAN <strong>{{$mbayarpajak->bphtb->kelurahanwp}}</strong><br>
                KECAMATAN <strong>{{$mbayarpajak->bphtb->kecamatanwp}}</strong>
                <br><br><br>
                @if(!empty($mbayarpajak->bphtb->ppat))
                <h4>Data PPAT</h4><br>
                <strong>{{$mbayarpajak->bphtb->namaPPAT->nama_bpn}}</strong><br>
                [{{$mbayarpajak->bphtb->namaPPAT->no_sk}}]
                @endif
            </td>
            <td>
                <h4>Data Objek Pajak</h4><br>
                <table class="table">
                    <tr>
                        <th width="145">Nomor Objek Pajak</th>
                        <th>{{$mbayarpajak->bphtb->nop}}</th>
                    </tr>
                    <tr>
                        <?php
                        $alamatop = $mbayarpajak->bphtb->alamatop;
                        if (!empty($mbayarpajak->bphtb->rtop && !empty($bphtb->rwop))) {
                            $kdposop = !empty($mbayarpajak->bphtb->kdposop) ? ' KODEPOS '.$mbayarpajak->bphtb->kdposop : '';
                            $alamatop = $mbayarpajak->bphtb->alamatop.' RT. '.$mbayarpajak->bphtb->rtop.' RW. '.$mbayarpajak->bphtb->rwop.$kdposop;
                        }
                        ?>
                        <th>Alamat Objek Pajak</th>
                        <td>{{$alamatop}}</td>
                    </tr>
                    <tr>
                        <th>Jenis Perolehan</th>
                        <td>{{jenisperolehan($mbayarpajak->bphtb->jenisperolehanbphtbid)}}</td>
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
                        <th>Nilai Pokok</th>
                        <th>{{fnumber($mbayarpajak->dbayarpajak->pokok)}}</th>
                    </tr>
                    <tr>
                        <th>Nilai Bunga</th>
                        <td>{{$mbayarpajak->dbayarpajak->bunga}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Denda</th>
                        <td>{{$mbayarpajak->dbayarpajak->denda}}</td>
                    </tr>
                    <tr>
                        <th>Nilai Sanksi</th>
                        <td>{{$mbayarpajak->dbayarpajak->sanksi}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: right;">
                Tanggal Buat Kode Bayar : {{$mbayarpajak->tglpermohonan}}
                <h3>Total:</h3>
                <h3>Rp. {{fnumber($mbayarpajak->dbayarpajak->pokok)}}</h3>
            </td>
        </tr>
        <tr>
            <td colspan="2">
                <br><hr>
                <h4>Cara Pembayaran</h4>
                @foreach($mbayarpajak->carabayar->petunjukbayar as $petunjuk)
                {{$petunjuk->nomor}}. {{$petunjuk->deskripsi}}<br>
                @endforeach
            </td>
        </tr>
    </table>
</body>