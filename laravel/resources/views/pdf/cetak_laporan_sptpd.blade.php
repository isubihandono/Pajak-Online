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

<body>
    <htmlpageheader name="page-header">
        <table class="noborder">
            <tr>
                <td> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive"> </td>
                <td class="t-center">
                    <h3>PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH</h3>
                    JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85  Fax. 3865580 JAKARTA 10110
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
                 <span style="padding: 5px 0;"> Pajak {{ $title }} </span>
                <br>
                <br><span class="f-normal">Masa Pajak : {{ bulan($msptpdsp2d->masapajak) }}</span>
                <br><span class="f-normal">Tahun Pajak : {{ $msptpdsp2d->tahunpajak }}</span>
             </th>
             <th class="f-normal" style="width: 50%;">
                <span>Kepada</span><br>
                Yth. {{$object->kantor->unitkerja}}<br>
                di Jakarta
             </th>
        </tr>
        <tr>
            <td colspan="2" class="t-left">I. Identitas Wajib Pajak</td>
        </tr>
        <tr>
            <td colspan="2" class="t-left f-normal">
                <table class="noborder">
                    <tr>
                        <td>a. Nama Wajib Pajak</td>
                        <td>: {{$object->nama_wp}}</td>
                    </tr>
                    <tr>
                        <td>b. Alamat</td>
                        <td>: {{$object->alamat_wp}}</td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>&nbsp;&nbsp;RT. {{$object->rt_wp}} &nbsp;&nbsp;&nbsp;RW. {{$object->rw_wp}} &nbsp;&nbsp;&nbsp;Kode POS. {{$object->kodepos_wp}}</td>
                    </tr>
                    <tr>
                        <td>c. NPWPD</td>
                        <td>: {{$object->npwp}}</td>
                    </tr>
                    <tr>
                        <td>d. NOPD</td>
                        <td>: {{$object->nop}}</td>
                    </tr>
                    <tr>
                        <td>e. Nama Objek / Usaha</td>
                        <td>: {{$object->nama_op}}</td>
                    </tr>
                    <tr>
                        <td>f. Alamat Objek / Usaha</td>
                        <td>: {{$object->alamat_op}}</td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td class="t-left f-bold" colspan="2">II. Diisi oleh pengusaha Hotel : </td>
        </tr>
        <tr>
            <td class="t-left f-normal" style="padding-left: 25px;" colspan="2"> a. Klasifikasi Usaha : {{ $object->klasifikasi }}  </td>
        </tr>
        <tr>
            <td class="t-left f-normal" style="padding-left: 25px;"> b. Data Pembayaran :  </td>
            <th> Dalam Rupiah </th>
        </tr>
        <tr>
            <td class="t-left f-bold" style="padding-left: 40px;" colspan="2">1). Pembayaran Dari</td>
        </tr>

        @foreach ($msptpdsp2d->bayarSPTPD as $bayar)
        @if($bayar->jumlah > 0)
        <tr>
            <td class="t-left f-normal" style="padding-left: 60px;">- {{$bayar->fasilitas->nama}}</td>
            <td class="t-right f-normal">{{fnumber($bayar->jumlah)}}</td>
        </tr>
        @endif
        @endforeach
        <tr>
            <td class="f-bold t-left" style="padding-left: 40px;" colspan="2">2). Dasar Pengenaan Pajak</td>
        </tr>
        <tr>
            <td class="f-normal t-left" style="padding-left: 60px;">Jumlah 1</td>
            <td class="t-right f-normal"> {{ fnumber($msptpdsp2d->dpp) }} </td>
        </tr>
        <tr>
            <td class="f-normal t-left" style="padding-left: 40px;">3). Pajak Terutang ({{$object->tarifpajak->tarifpajak}}% x DPP)</td>
            <?php $terutang = ($object->tarifpajak->tarifpajak * $msptpdsp2d->dpp) / 100; ?>
            <td class="t-right f-normal">{{fnumber($terutang)}}</td>
        </tr>
        <tr>
            <td class="f-normal t-left" style="padding-left: 40px;">4). Sanksi Administrasi </td>
            <td class="t-right f-normal"> {{ fnumber($msptpdsp2d->sanksiadministrasi) }} </td>
        </tr>
        <tr>
            <td class="f-normal t-left" style="padding-left: 40px;">5). Pajak Yang Telah Dibayar </td>
            <td class="t-right f-normal"> {{ fnumber($msptpdsp2d->pajaksudahbayar) }} </td>
        </tr>
        <tr>
            <?php
                $textkuranglebih = $msptpdsp2d->pajakkurangbayar > 0 ? 'Pajak Kurang Bayar' : $msptpdsp2d->pajaklebihbayar > 0 ? 'Pajak Lebih Bayar' : 'Pajak Kurang Atau Lebih Bayar';
                $pajakkuranglebih = $msptpdsp2d->pajakkurangbayar > 0 ? $msptpdsp2d->pajakkurangbayar : $msptpdsp2d->pajaklebihbayar > 0 ? $msptpdsp2d->pajaklebihbayar : 0;
            ?>
            <td class="f-normal t-left" style="padding-left: 40px;">6). {{$textkuranglebih}} </td>
            <td class="t-right f-normal"> {{ fnumber($pajakkuranglebih) }} </td>
        </tr>
        <tr>
            <td class="t-left f-bold">III. Diisi oleh pengusaha Hotel : </td>
            <td style="border-left: none;">Lampiran *)</td>
        </tr>

        @foreach ($data_pendukungs as $key => $value)
        <tr style="border: none; border-left: 0.5px solid black; border-right: 0.5px solid black;">
            <td  class="f-normal t-left" style="padding-left: 25px; border-bottom: none; border-right: none;"> {{ $value->deskripsi }}</td>
            @if ($value->filelampiran)
                <td class="f-normal" style="border-bottom: none; border-top: none; border-left: none;"> Ada <del> Tidak ada </del> </td>
            @else
                <td class="f-normal" style="border-bottom: none; border-top: none; border-left: none;"> <del> Ada  </del>  Tidak ada</td>
            @endif
        </tr>
        @endforeach
        <tr>
            <th colspan="3" class="f-normal" style="text-align: left; padding: 10px; border-bottom: none;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Demikian formulir ini diisi dengan sebenar-benarnya dan apabila terdapat ketidak benaran dalam memenuhi kewajiban pengisian SPTPD ini, saya bersedia dikenakan sanksi sesuai Peraturan Daerah yang berlaku.</th>
        </tr>
        <tr style="border-bottom: none;">
            <th class="f-normal" style="padding: 10px; border-top: none; border-right: none; border-bottom: none;">
                Diterima oleh Petugas,<br>
                {{fdate($msptpdsp2d->tglentri)}}
            </th>
            <th class="f-normal" style="border-top: none; border-left: none; border-bottom: none; padding: 0 0 40px 0;">
                Jakarta, {{fdate(!empty($petugas->tgl) ? $petugas->tgl : '')}}<br>
                WP/Penanggung Pajak/Kuasa,
            </th>
        </tr>
        <tr>
            <th class="f-normal" style="border-top: none; border-right: none;"> {{ !empty($petugas->dpetugas->nama) ? strtoupper($petugas->dpetugas->nama) : '' }} <br>
                 NIP. {{ !empty($petugas->petugas) ? $petugas->petugas : '' }}
            </th>
            <th class="f-normal" style="border-top: none; border-left: none;">
                {{strtoupper($object->nama_wp)}}<br>
                Nama Jelas/Cap/Stempel
            </th>
        </tr>
    </table>
    <pagebreak>
    <table>
        <tr>
            <th>
                <h1>TANDA TERIMA SPTPD<br>PAJAK {{$title}}</h1>
                <h3>No : {{$object->nop.'/'.$msptpdsp2d->tahunpajak.$msptpdsp2d->masapajak.'/2/'.$msptpdsp2d->id}}</h3>
            </th>
        </tr>
        <tr>
            <td>
                <table class="noborder">
                    <tr>
                        <td width="200">1) Nama Wajib Pajak</td>
                        <td>: {{$object->nama_wp}}</td>
                    </tr>
                    <tr>
                        <td>2) Alamat Wajib Pajak</td>
                        <td>: {{$object->alamat_wp}}</td>
                    </tr>
                    <tr>
                        <td>3) Nama Objek / Usaha</td>
                        <td>: {{$object->nama_op}}</td>
                    </tr>
                    <tr>
                        <td>4) Alamat Objek / Usaha</td>
                        <td>: {{$object->alamat_op}}</td>
                    </tr>
                    <tr>
                        <td colspan="2">5) Periode</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 30px;">Tahun</td>
                        <td>: {{$msptpdsp2d->tahunpajak}}</td>
                    </tr>
                    <tr>
                        <td style="padding-left: 30px;">Bulan</td>
                        <td>: {{bulan($msptpdsp2d->masapajak)}}</td>
                    </tr>
                    <tr>
                        <td>6) Nomor Objek Pajak</td>
                        <td>: {{$object->nop}}</td>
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
                            {{fdate($msptpdsp2d->tglentri)}}<br><br><br><br>
                        </td>
                        <td class="t-center">
                            Jakarta, {{fdate( !empty($petugas->tgl) ? $petugas->tgl : '')}}<br>
                            WP/Penanggung Pajak/Kuasa,<br><br><br><br>
                        </td>
                    </tr>
                    <tr>
                        <td class="t-center"> {{ !empty($petugas->dpetugas->nama) ? strtoupper($petugas->dpetugas->nama) : '' }} <br>
                             NIP. {{ !empty($petugas->petugas) ? $petugas->petugas : '' }}
                        </td>
                        <td class="t-center">
                            {{strtoupper($object->nama_wp)}}<br>
                            Nama Jelas/Cap/Stempel
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
