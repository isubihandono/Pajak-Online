    <!DOCTYPE html>
    <html>

    <head>
        <title> Salinan SPPT PBB - {{$data->nop}} </title>
        <style type="text/css">
            body {
                font-family: sans-serif;
                font-weight: normal;
            }

            ul {
                list-style: none;
            }

            @page {
                sheet-size: 210mm 360mm;
            }

            .table-body {
                font-size: 12px;
                width: 100%;
                vertical-align: top;
            }

            .table-body tr td,
            .table-body tr th {
                border: 1px solid black;
                border-collapse: collapse;
            }

            .table-body .special {
                height: 150px;
            }

            .font {
                font-size: 12px;
                left: 8%
            }
        </style>
    </head>

    <body>
        <table>
            <thead>
                <tr>
                    <th style="padding-right: 90px;"> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;" class="img-responsive"> </th>
                    <th>
                        PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br> <br>
                        BADAN PENDAPATAN DAERAH <br> <br>
                        <span style="font-size: 12px; font-weight: normal; text-align: center;">
                            JALAN ABDUL MUIS NO. 66 Telp. 3865580 - 85 Fax. 3865580
                            JAKARTA 10110
                        </span>
                    </th>
                </tr>
            </thead>
        </table>
        <div style="border: 2px solid transparent; background: black; margin-top: 10px; margin-bottom: 20px;"></div>


        <table class="table-body" cellspacing="0">
            <tr>
                <td class="special" style="width:100%;padding-top:3px;height:100px;text-align: center;" colspan="10">
                    SURAT PEMBERITAHUAN PAJAK TERUTANG <br />
                    PAJAK BUMI DAN BANGUNAN PERDESAAN DAN PERKOTAAN TAHUN {{$data->thn_pajak_sppt}} <br><br><br>
                    <p style="position:absolute;top:16%;" class="font">NOP : {{$data->nop}}</p>
                </td>
            </tr>
        </table>
        <table class="table-body" cellspacing="0">
            <tr>
                <td style="width:50%;padding-top:3px;text-align: center;border-bottom:none;">
                    <b>LETAK OBJEK PAJAK</b> <br><br>
                </td>
                <td class="font" style="width:50%;padding-top:3px;text-align: center;border-bottom:none;">
                    <b>NAMA DAN ALAMAT WAJIB PAJAK</b> <br><br>
                </td>
            </tr>
            <tr>
                <td style="padding-left:4px;border-top:none;"><br>
                    <p class="font">
                        {{$data->jalan_op}} <br>
                        Kel. {{$data->nama_kel}}, Kec. {{$data->nama_kec}} <br>
                        Kota. {{$data->nama_dati2}} Provinsi. {{$data->nama_propinsi}}
                    </p><br><br>
                </td>
                <td style="padding-left:4px;border-top:none;"><br>
                    {{$data->nm_wp_sppt}} <br>
                    {{$data->jln_wp_sppt." ".$data->blok_kav_no_wp_sppt}} <br>
                    Rt. {{$data->rt_wp_sppt."/".$data->rw_wp_sppt}}<br>
                    Kel. {{$data->kelurahan_wp_sppt}} Kota. {{$data->kota_wp_sppt." ".$data->kd_pos_wp_sppt}}
                </td><br><br>
            </tr>
        </table>
        <table class="table-body" cellspacing="0">
            <thead>
                <tr style="padding-bottom: 0px;">
                    <th colspan="2">
                        OBJEK PAJAK
                    </th>
                    <th colspan="2">
                        LUAS (M<sup>2</sup>)
                    </th>
                    <th colspan="1">
                        KELAS
                    </th>
                    <th colspan="3">
                        NJOP PER M2 (RP)
                    </th>
                    <th colspan="2">
                        TOTAL NJOP (RP)
                    </th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="2" style="text-align:left">
                        Bangunan
                    </td>
                    <td colspan="2" style="text-align:center">
                        {{$data->total_luas_bang}}
                    </td>
                    <td colspan="1" style="text-align:center">
                        {{$data->kelas_bang}}
                    </td>
                    <td colspan="3" style="text-align:right">
                        {{fnumber($data->njop_bang_m2)}}
                    </td>
                    <td colspan="2" style="text-align:right">
                        {{fnumber($data->njop_bang_total)}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left">
                        Bumi
                    </td>
                    <td colspan="2" style="text-align:center">
                        {{$data->total_luas_bumi}}
                    </td>
                    <td colspan="1" style="text-align:center">
                        {{$data->kelas_bumi}}
                    </td>
                    <td colspan="3" style="text-align:right">
                        {{fnumber($data->njop_bumi_m2)}}
                    </td>
                    <td colspan="2" style="text-align:right">
                        {{fnumber($data->njop_bumi_total)}}
                    </td>
                </tr>
                @if($data->total_luas_bumi_bersama!=null)
                <tr>
                    <td colspan="2" style="text-align:left">
                        Bumi Bersama
                    </td>
                    <td colspan="2" style="text-align:center">
                        {{$data->total_luas_bumi_bersama}}
                    </td>
                    <td colspan="1" style="text-align:center">
                        {{$data->kelas_bumi_bersama}}
                    </td>
                    <td colspan="3" style="text-align:right">
                        {{fnumber($data->njop_bumi_bersama_m2)}}
                    </td>
                    <td colspan="2" style="text-align:right">
                        {{fnumber($data->njop_bumi_bersama_total)}}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:left">
                        Bangunan Bersama
                    </td>
                    <td colspan="2" style="text-align:center">
                        {{$data->total_luas_bang_bersama}}
                    </td>
                    <td colspan="1" style="text-align:center">
                        {{$data->kelas_bang_bersama}}
                    </td>
                    <td colspan="3" style="text-align:right">
                        {{fnumber($data->njop_bang_bersama_m2)}}
                    </td>
                    <td colspan="2" style="text-align:right">
                        {{fnumber($data->njop_bang_bersama_total)}}
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
        <table class="table-body" cellspacing="0">
            <tr>
                <td class="special" style="text-align:left;padding: 10px 5px;">
                    <p>
                        NJOP Sebagai dasar pengenaan PBB - PB &emsp;&nbsp;= Rp. {{fnumber($data->njop_sppt)}}<br />
                        NJOPTKP (NJOP Tidak Kena Pajak) &emsp;&emsp;&emsp;&emsp;&ensp;&nbsp;&thinsp;= Rp. {{fnumber($data->njoptkp_sppt)}}<br />
                        NJOP Untuk Penghitungan PBB - P2 &emsp;&emsp;&ensp;&ensp;&ensp;&nbsp;&thinsp;&thinsp;= Rp. {{fnumber($data->njop_sppt-$data->njoptkp_sppt)}} <br />
                        PBB - P2 yang Terutang &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;&nbsp;= Rp. {{fnumber($data->pbb_terhutang_sppt)}}<br />
                        Faktor Pengurang &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&ensp;&thinsp;= Rp. {{fnumber($data->faktor_pengurang_sppt)}} <br />
                    </p>
                </td>
            </tr>
        </table>
        <table class="table-body" cellspacing="0">
            <tr>
                <td class="special" style="text-align:left;padding: 3px 5px;height:70px;">
                    PAJAK BUMI DAN BANGUNAN - P2 YANG HARUS DIBAYAR (Rp) <b>{{fnumber($data->pbb_yg_harus_dibayar_sppt)}}</b> <br>
                    <b>{{terbilang($data->pbb_yg_harus_dibayar_sppt, ' rupiah')}}</b>
                </td>
            </tr>
        </table>
        <table class="table-body" cellspacing="0">
            <tr>
                <td style="text-align:left;padding: 3px 5px;height:70px;">
                    TGL. JATUH TEMPO&emsp;&emsp;&emsp;&ensp;&nbsp;: {{$data->tgl_jatuh_tempo_sppt->format('d-M-Y')}} <br />
                    <div class="overflow-wrap: break-word">TEMPAT PEMBAYARAN&emsp;&emsp;: {{$data->nm_tp}}</div>
                    <table style="text-align:center;font-size: 8px;margin-top:20px;">
                        <tr>
                            <td>SPPT PBB-P2 BUKAN MERUPAKAN BUKTI PEMILIKAN HAK INFORMASI PADA SPPT INI ADALAH
                        KONDISI OBJEK PAJAK PAJAK PER 1 JANUARI TAHUN PAJAK NJOP DIGUNAKAN UNTUK TUJUAN PERPAJAKAN</td>
                        </tr>
                    </table>
                </td>
                <td class="special" style="width:66%;padding-top:5px;text-align: center;">
                    KEPALA <br><br><br><br><br>
                    <b><u>{{$data->nama_kepala}}</u></b> <br>
                    NIP. {{$data->nip_kepala}}
                </td>
            </tr>
        </table>
        @if($data->isJatuhTempo == false && isset($qrisResponse) && $qrisResponse[39] == "00")
        <!-- BR untuk ganti ke halaman ke 2 -->
        <pagebreak></pagebreak>
        <table cellpading=7 cellspacing=0 style="page-break-before: always">
            <tr valign=TOP>
                <td height=245 style="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
                    <p lang="id-ID" style="margin-bottom: 0in"><b>TATACARA PEMBAYARAN MELALUI QRIS</b></p>
                    <ol>
                        <li>Wajib Pajak melakukan scan dengan aplikasi uang elektronik.</li>
                        <li>Maksimal pembayaran yang dapat dilakukan melalui QRIS paling Banyak Rp. 2.000.000,- (dua juta rupiah).</li>
                        <li>Pembayaran melalui QRIS dapat dilakukan sebelum tanggal jatuh tempo.</li>
                        <li>Setelah melewati jatuh tempo pembayaran dapat dilakukan melalui channel ATM/e-Banking/Teller.</li>
                        <li>Bukti pembayaran dan NTPD (Nomor Transaksi Penerimaan Daerah) dapat dicetak melalui pajakonline.jakarta.go.id</li>
                        <li>jika gagal maka hubungi operator dari aplikasi keuangan yang digunakan.</li>
                    </ol>
                    *Pembayaran dikenakan biaya admin sebesar Rp. 5,000
                    <P lang="id-ID" align=JUSTIFY style="margin-left: 0.28in; margin-bottom: 0in">
                    <br />
                    </P>
                    <P lang="id-ID" style="margin-left: 0.5in"><BR>
                    </P>
                </td>
                <td  style="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
                    <p lang="id-ID" style="margin-bottom: 0in"><b>HASIL KOLABORASI DAERAH</b></p>
                    <br />
                    <img style="width: 200px" src="{{asset('images/qris/pemprov_bdki_bapenda.png')}}"/>
                    <br />
                    <img style="margin-left: auto; margin-right: auto; display: block; width: 30%" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(150)->generate(explode(';',$qrisResponse['61'])[1])) !!} ">
                    <br />
                    <img width="30%" height="8%" src="{{asset('images/qris/logo_qris.png')}}">
                    <BR>
                    </P>
                </td>
            </tr>
            <tr>
                <td colspan=2 width=636 height=128 valign=TOP style="border: 1px solid #00000a; padding-top: 0in; padding-bottom: 0in; padding-left: 0.08in; padding-right: 0.08in">
                    <P LANG="id-ID" CLASS="western"><FONT SIZE=2><B>PENYEDIA JASA SISTEM PEMBAYARAN MELALUI APLIKASI DI BAWAH INI :</B></FONT>
                    <IMG SRC="{{asset('images/qris/pjsp.PNG')}}" ALIGN=LEFT></P>
                    * dan aplikasi-aplikasi lain yang menerima QRIS
                </td>
            </tr>
        </table>
        @endif
    </body>

    </html>