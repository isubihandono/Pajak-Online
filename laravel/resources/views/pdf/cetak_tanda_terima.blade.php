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

    .t-right {
        text-align: right;
        padding-right: 10px;
    }

    .t-center {
        text-align: center;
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

    table th, td {
        border: 0.5px solid black;
        font-size: 12px;
        padding: 2px;
    }

    table.noborder td {
        border: none !important;
        font-size: 12px;
    }
</style>

<script>
    function generateBarCode()
            {
                var nric = $('#text').val();
                var url = 'https://api.qrserver.com/v1/create-qr-code/?data=' + nric + '&amp;size=50x50';
                $('#barcode').attr('src', url);
            }
        </script>

<body>
    <htmlpageheader name="page-header">
        <table class="noborder">
            <tr>
                <td> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive"> </td>
                <td class="t-center">
                    <h3>PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    {{$detail_pelayanan->unitkerja}}</h3>
                    {{$detail_pelayanan->alamat}}
                </td>
            </tr>
        </table>
        <hr>
    </htmlpageheader>
    <table>
        <tr>
            <th>
                <h1>TANDA TERIMA PELAYANAN<br> {{$detail_pelayanan->nama_pajak}}</h1>
                <h3>No : {{$detail_pelayanan->no_pelayanan}}</h3>
            </th>
        </tr>
        <tr>
            <td>
                <table class="noborder">
                    <tr>
                        <td width="200">1) Nama Pemohon</td>
                        <td>: {{$detail_pelayanan->nama_pemohon}}</td>
                    </tr>
                    <tr>
                        <td>2) Alamat Pemohon</td>
                        <td>: {{$detail_pelayanan->alamat_pemohon}}</td>
                    </tr>
                    <tr>
                        <td>3) No. Telp / HP</td>
                        <td>: {{$detail_pelayanan->nohp}}</td>
                    </tr>
                    <tr>
                        <td>4) Email</td>
                        <td>: {{$detail_pelayanan->alamatemail}}</td>
                    </tr>
                    <tr>
                        <td>5) Jenis Pajak</td>
                        <td>: {{$detail_pelayanan->nama_pajak}}</td>
                    </tr>
                    <tr>
                        <td>6) Jenis Pelayanan</td>
                        <td>: {{$detail_pelayanan->nama}}</td>
                    </tr>

                    <tr>
                        <td>7) Jenis Sub Pelayanan</td>
                        <td>: {{$detail_pelayanan->nm_pelayanan_detail}}</td>
                    </tr>
                    
                    <tr>
                        <td>8) No. Ketetapan</td>
                        <td>: {{$detail_pelayanan->no_ketetapan_pemohon}}</td>
                    </tr>
                    <tr>
                        <td>9) NOPD</td>
                        <td>: {{$detail_pelayanan->nopd_pemohon}}</td>
                    </tr>
                    <tr>
                        <td>10) Tahun Pajak</td>
                        <td>: {{$detail_pelayanan->tahun_pajak}}</td>
                    </tr>
                    <tr>
                        <td>11) Nama Objek</td>
                        <td>: {{$detail_pelayanan->nama_op}}</td>
                    </tr>

                    <tr>
                        <td>12) Provinsi</td>
                        <td>: DKI JAKARTA</td>
                    </tr>

                    <tr>
                        <td>13) Dati2</td>
                        <td>: {{strtoupper($detail_pelayanan->dati2_objek)}}</td>
                    </tr>

                    <tr>
                        <td>14) Kecamatan</td>
                        <td>: {{strtoupper($detail_pelayanan->kec_objek)}}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td>
                <table class="noborder">
                    <tr style="border-top: 0.5px solid black;">
                        <td class="t-center"><br>
                            Diterima oleh Petugas,<br>
                            <br><br><br><br>
                        </td>
                        <td class="t-center">
                            Jakarta, {{fdate( !empty($detail_pelayanan->tgl_approve) ? $detail_pelayanan->tgl_approve : '')}} <br>
                            WP/Penanggung Pajak/Kuasa,<br><br><br><br>
                        </td>
                    </tr>
                    <tr>
                        <td class="t-center">  <br>
                             {{ !empty($petugas->nama) ? strtoupper($petugas->nama) : '' }} <br>
                             NIP. {{ !empty($petugas->username) ? $petugas->username : '' }}
                        </td>
                        <td class="t-center">
                            {{strtoupper($detail_pelayanan->nama_pemohon)}}<br>
                            Nama Jelas/Cap/Stempel
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
    <br><br>
    <pagebreak>
    <table>
        <tr>
            <th>
                <h2>Daftar Dokumen yang dilampirkan</h2>
            </th>
        </tr>
        <tr>
            <td>
                <table class="noborder" style="border-collapse: separate; border-spacing: 0 3px;">
                    @foreach($allDocs as $all) 
                        @php($checked='')
                        @foreach($pelayananDocs as $pelayanan)
                            <?php
                                if($all->id_template_dok_pel == $pelayanan->id_template_dok_pel && $pelayanan->nama_file != 'NULL' && $pelayanan->path_file != 'NULL') {
                                    $checked = 'checked="checked"';
                                }
                            ?>
                        @endforeach
                        <tr>
                            <td width='65%'>{{$loop->index+1}}. {{$all->lampiran_dokumen}} {{ $all->urut_sub_detail > 0 ? $all->nm_sub_detail : '' }}</td>
                            <td>: 
                                <input type="checkbox" {{ $checked }} /> {{ $checked ? 'Dilampirkan' : 'Tidak Dilampirkan'}}
                            </td>
                        </tr>
                    @endforeach
                </table>
            </td>
        </tr>
    </table>
</body>
