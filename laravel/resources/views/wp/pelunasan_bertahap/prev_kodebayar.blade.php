@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">Permohonan Pelunasan Bertahap PBB-P2</h1>
    </div>
</div>
@endsection
@section('content')

@push('style')
    <style>
        .sparator {
            padding-top: 6px;
            float: left;
            margin-right: 10px;
        }

        .input-cicilan {
            padding: 10px;
            float: left;
            width: 220px;
        }

        .cicilans{
            float: left;
            width: 'auto';
            padding: 10px;
            margin-right: 10px;
        }

        .desc-cicilan{
            font-size: 95% !important;
            font-style: italic;
            color: #777;
        }

        .desc-cicilan li{
            display: list-item !important;
            list-style-type: disc  !important;
            margin-left: 20px !important;
        }
    </style>
@endpush

@php
    $disc = [];
    $descr = [];
    if($tahun_pajak == 2023){
        $descr_mar = "Pembayaran Cicilan Di Bulan Maret - Juni mendapat diskon sebesar 10%.";
        $descr_jul = "Pembayaran Cicilan Di Bulan Juli - September mendapat diskon sebesar 5%.";
        $foot = "Pembayaran Seluruh Cicilan Dibulan Maret-Juni mendapat Diskon 10% Manfaatkan Segera";
        $disc = array(0.1, 0.1, 0.05, 0.05, 0.05, 0.05, 0, 0, 0);
        $discTxt = array('10%', '10%', '5%', '5%', '5%', '5%', '0%', '0%', '0%');
        $descr[] = 'Pembayaran Cicilan Di Bulan Maret - Juni mendapat diskon sebesar 10%.';
        $descr[] = 'Pembayaran Cicilan Di Bulan Juli - September mendapat diskon sebesar 5%.';
        //$descr[] = 'Pembayaran Cicilan Di Bulan Oktober - Desember mendapat diskon sebesar 0%.';
    } else {
        $descr_mar = "Pembayaran Cicilan Di Bulan Maret - Juni mendapat diskon sebesar 20%.";
        $descr_jul = "Pembayaran Cicilan Di Bulan Juli - September mendapat diskon sebesar 10%.";
        $foot = "Pembayaran Seluruh Cicilan Dibulan Maret-Juni mendapat Diskon 20% dan Penghapusan Sanksi Manfaatkan Segera";
        $disc = array(0.2, 0.2, 0.1, 0.1, 0.1, 0.1, 0, 0, 0);
        $discTxt = array('20%', '20%', '10%', '10%', '10%', '10%', '0%', '0%', '0%');
        $descr[] = 'Pembayaran Cicilan Di Bulan Maret - Juni mendapat diskon sebesar 20%.';
        $descr[] = 'Pembayaran Cicilan Di Bulan Juli - September mendapat diskon sebesar 10%.';
        //$descr[] = 'Pembayaran Cicilan Di Bulan Oktober - Desember mendapat diskon sebesar 0%.';
    };
    $discJSONStr = json_encode($disc, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT);
@endphp

<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>TAHAPAN PEMBAYARAN</h2>
            </div>
            <div class="body">
            <!-- <form id="register_wp" onSubmit="return validate()" method="post" action="{{url('wp/pelunasan_bertahap/newgeneratekodebayar/'.$dataWp->nop.'/'.$dataWp->thn_pajak_sppt)}}" target="_blank"> -->
            <!--form id="register_wp" onSubmit="return validate()" method="post" action="{{url('wp/pelunasan_bertahap/newgeneratekodebayar/'.$dataWp->nop.'/'.$dataWp->thn_pajak_sppt)}}" -->
            <form id="register_wp" onSubmit="return validate()" method="post" action="{{url('wp/pelunasan_bertahap/newgeneratekodebayar/'.$dataWp->nop.'/'.$tahun_pajak)}}" >
                <input type="hidden" name="nik_pemohon" value="{{$wp['nik_pemohon']}}" />
                <input type="hidden" name="pemohon" value="{{$wp['pemohon']}}" />
                <input type="hidden" name="hubungan" value="{{$wp['hubungan']}}" />
                <input type="hidden" name="lbm" value="{{$wp['lbm']}}" />
                <input type="hidden" name="lbb" value="{{$wp['lbb']}}" />
                <input type="hidden" name="hp" value="{{$wp['hp']}}" />
                <input type="hidden" name="email" value="{{$wp['email']}}" />
                <div id="wizard_horizontal">
                    <h2>Data Nilai Pembayaran </h2>
                    <section>
                        <h4>Data Pemohon</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">ID Pemohon</th>
                                <td id="namawp">{{$wp['nik_pemohon']}}</td>
                            </tr>
                            <tr>
                                <th>Nama Pemohon</th>
                                <td id="alamatwp">{{$wp['pemohon']}}</td>
                            </tr>
                            <tr>
                                <th>Email Pemohon</th>
                                <td id="alamatwp">{{$wp['email']}}</td>
                            </tr>
                            <tr>
                                <th>Nomor HP Pemohon</th>
                                <td id="alamatwp">{{$wp['hp']}}</td>
                            </tr>
                        </table>
                        <h4>Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Nama</th>
                                <td id="namawp">{{$dataWp->nm_wp_sppt}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatwp">{{$dataWp->jln_wp_sppt}}</td>
                            </tr>
                        </table>
                        <h4>Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Jenis Pajak</th>
                                <td id="jeniswp">PBB</td>
                            </tr>
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <td id="nop">{{$dataWp->nop}}</td>
                            </tr>
                            <tr>
                                <th>Tahun Pajak</th>
                                <td id="nop">{{$tahun_pajak}}</td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td id="propinsiop">{{$dataWp->jalan_op}}</td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td id="propinsiop">DKI JAKARTA</td>
                            </tr>
                            <tr>
                                <th>Kota/Kab</th>
                                <td id="kotaop">{{$dataWp->nama_dati2}}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td id="kecamatanop">{{$dataWp->nama_kec}}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td id="kelurahanop">{{$dataWp->nama_kel}}</td>
                            </tr>
                            <tr>
                                <th>Luas Bumi</th>
                                <td id="luasbumi">{{fnumber($dataWp->total_luas_bumi)}} m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <th>Luas Bangunan</th>
                                <td id="luasbangunan">{{fnumber($dataWp->total_luas_bang)}} m<sup>2</sup></td>
                            </tr>
                        </table>
                        <h4>Jumlah Angsuran</h4>
                        <hr>
                        <!--span class="col-red">*</span>&nbsp;Nilai angsuran tiap tahap adalah nilai minimal angsuran<br>
                        &nbsp;&nbsp;Pemohon dapat menyesuaikan nilai setiap tahap selama lebih besar dari 10% nilai total setelah keringanan<br-->
                        <table class="table table-bordered table-striped table-hover">
                            <!--tr>
                                <th>Potongan Pajak <br>(Potongan sebesar 10% dari nilai pajak)</th>
                                <td><span></span></td>
                                <td><input type="text" class="form-control text-right currency" name="potongan" id="potongan1" placeholder="Pembayaran Sisa" value="{{round($totalPotongan)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly></td>
                            </tr-->
                            <tr>
                                <th>Total Angsuran</th>
                                <td><span>Rp.</span></td>
                                <td style="text-align: right;"><h4 id="totalTxt">{{fnumber($total)}}</h4></td>
                            </tr>
                            @if($banyakangsuran == 1)
                                <tr>
                                    <th width="440"><th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 2)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                            <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th>Angsuran Tahap 2 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);"  readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 3)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 2
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency"
                                        id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 3 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);"  readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 4)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 2
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 3
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 4 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Sisa" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_4" value="{{$discTxt[4]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_4" value="{{fnumber(round($angsuran4-($angsuran4*$disc[4])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 5)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 2
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 3
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 4
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_4" value="{{$discTxt[4]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_4" value="{{fnumber(round($angsuran4-($angsuran4*$disc[4])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 5 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Sisa" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_5" value="{{$discTxt[5]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_5" value="{{fnumber(round($angsuran5-($angsuran5*$disc[5])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 6)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 2
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 3
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 4
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_4" value="{{$discTxt[4]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_4" value="{{fnumber(round($angsuran4-($angsuran4*$disc[4])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 5
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Kelima" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_5" value="{{$discTxt[5]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_5" value="{{fnumber(round($angsuran5-($angsuran5*$disc[5])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 6 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_6"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran6" placeholder="Pembayaran Sisa" value="{{round($angsuran6)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 7)
                                <tr>
                                    <th width="440">Angsuran Tahap 1
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td width="50"><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 2
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 3
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 4
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_4" value="{{$discTxt[4]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_4" value="{{fnumber(round($angsuran4-($angsuran4*$disc[4])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 5
                                        <ul class="desc-cicilan">
                                        <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                            <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Kelima" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_5" value="{{$discTxt[5]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_5" value="{{fnumber(round($angsuran5-($angsuran5*$disc[5])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 6
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_6"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran6" placeholder="Pembayaran Sisa" value="{{round($angsuran6)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                    </td>
                                </tr>
                                <tr>
                                    <th width="440">Angsuran Tahap 7 (Sisa pelunasan)
                                        <ul class="desc-cicilan">
                                            <li>Jatuh tempo pada <span class="tglJT_7"></span>.</li>
                                            @foreach($descr as $ket)
                                                <li>{{$ket}}</li>
                                            @endforeach
                                        </ul>
                                    </th>
                                    <td><span>Rp.</span></td>
                                    <td>
                                        <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran7" placeholder="Pembayaran Sisa" value="{{round($angsuran7)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                        <!--label class="sparator">-</label>
                                        <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                        <label  class="sparator">=</label>
                                        <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                    </td>
                                </tr>
                            @endif
                            @if($banyakangsuran == 8)
                            <tr>
                                <th width="440">Angsuran Tahap 1
                                    <ul class="desc-cicilan">
                                    <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                        <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td width="50"><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_1" value="{{$discTxt[1]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_1" value="{{fnumber(round($angsuran1-($angsuran1*$disc[1])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 2
                                    <ul class="desc-cicilan">
                                    <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                        <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_2" value="{{$discTxt[2]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_2" value="{{fnumber(round($angsuran2-($angsuran2*$disc[2])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 3
                                    <ul class="desc-cicilan">
                                    <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                        <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_3" value="{{$discTxt[3]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_3" value="{{fnumber(round($angsuran3-($angsuran3*$disc[3])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 4
                                    <ul class="desc-cicilan">
                                    <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                        <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_4" value="{{$discTxt[4]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_4" value="{{fnumber(round($angsuran4-($angsuran4*$disc[4])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 5
                                    <ul class="desc-cicilan">
                                    <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                        <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Kelima" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_5" value="{{$discTxt[5]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_5" value="{{fnumber(round($angsuran5-($angsuran5*$disc[5])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 6
                                    <ul class="desc-cicilan">
                                        <li>Jatuh tempo pada <span class="tglJT_6"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran6" placeholder="Pembayaran Sisa" value="{{round($angsuran6)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 7
                                    <ul class="desc-cicilan">
                                        <li>Jatuh tempo pada <span class="tglJT_7"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran7" placeholder="Pembayaran Sisa" value="{{round($angsuran7)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                </td>
                            </tr>
                            <tr>
                                <th width="440">Angsuran Tahap 8 (Sisa pelunasan)
                                    <ul class="desc-cicilan">
                                        <li>Jatuh tempo pada <span class="tglJT_8"></span>.</li>
                                        @foreach($descr as $ket)
                                            <li>{{$ket}}</li>
                                        @endforeach
                                    </ul>
                                </th>
                                <td><span>Rp.</span></td>
                                <td>
                                    <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran8" placeholder="Pembayaran Sisa" value="{{round($angsuran8)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>

                                    <!--label class="sparator">-</label>
                                    <input type="text" class="discount form-control text-right" id="disc_6" value="{{$discTxt[6]}}" style="padding: 10px; float: left; width: 70px; margin-right: 10px;" disabled>
                                    <label  class="sparator">=</label>
                                    <input name="angsuran[]" type="text" class="input-cicilan form-control text-right" id="result_angsuran_6" value="{{fnumber(round($angsuran6-($angsuran6*$disc[6])))}}" readonly-->
                                </td>
                            </tr>
                        @endif
                        @if($banyakangsuran == 9)
                        <tr>
                            <th width="440">Angsuran Tahap 1
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td width="50"><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 2
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 3
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 4
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 5
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Kelima" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 6
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_6"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran6" placeholder="Pembayaran Sisa" value="{{round($angsuran6)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 7
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_7"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran7" placeholder="Pembayaran Sisa" value="{{round($angsuran7)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 8
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_8"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran8" placeholder="Pembayaran Sisa" value="{{round($angsuran8)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 9 (Sisa pelunasan)
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_9"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran9" placeholder="Pembayaran Sisa" value="{{round($angsuran9)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>
                            </td>
                        </tr>
                        @endif
                        @if($banyakangsuran == 10)
                        <tr>
                            <th width="440">Angsuran Tahap 1
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_1"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td width="50"><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran1" placeholder="Pembayaran Pertama" value="{{round($angsuran1)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 2
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_2"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran2"  placeholder="Pembayaran Kedua" value="{{round($angsuran2)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 3
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_3"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran3"  placeholder="Pembayaran Ketiga" value="{{round($angsuran3)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 4
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_4"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran4"  placeholder="Pembayaran Keempat" value="{{round($angsuran4)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 5
                                <ul class="desc-cicilan">
                                <li>Bayar Cicilan Lebih Cepat Untuk Diskon Lebih Besar</li>
                                    <li>Jatuh tempo pada <span class="tglJT_5"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran5"  placeholder="Pembayaran Kelima" value="{{round($angsuran5)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" >
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 6
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_6"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran6" placeholder="Pembayaran Sisa" value="{{round($angsuran6)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 7
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_7"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran7" placeholder="Pembayaran Sisa" value="{{round($angsuran7)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 8
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_8"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran8" placeholder="Pembayaran Sisa" value="{{round($angsuran8)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 9
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_9"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran9" placeholder="Pembayaran Sisa" value="{{round($angsuran9)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);">
                            </td>
                        </tr>
                        <tr>
                            <th width="440">Angsuran Tahap 10 (Sisa pelunasan)
                                <ul class="desc-cicilan">
                                    <li>Jatuh tempo pada <span class="tglJT_10"></span>.</li>
                                    @foreach($descr as $ket)
                                        <li>{{$ket}}</li>
                                    @endforeach
                                </ul>
                            </th>
                            <td><span>Rp.</span></td>
                            <td>
                                <input type="text" name="angsuran[]" class="cicilans form-control text-right currency" id="angsuran10" placeholder="Pembayaran Sisa" value="{{round($angsuran10)}}" oninput="setTahapan();" onchange="setTahapan();" onKeyPress="return isNumberKey(event);" readonly>
                            </td>
                        </tr>
                        @endif

                            <tr>
                                <th>Terbilang</th>
                                <td id="terbilang" colspan="2"><i>{{strtoupper(terbilang($total, ' Rupiah'))}}</i></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="">
                                    <label class="form-label">Ketentuan Khusus<span class="col-red">*</span></label>
                                    <div style="height: 100px; overflow-y: scroll; font-size: 12px; text-align: left;padding: 5px;">
                                        <p>
                                            <ol>
                                                <li>Permohonan angsuran PBB-P2 ini telah diisi dengan benar;</li>
                                                <li>Data Pemohon yang diisikan dapat digunakan untuk pemutakhiran data WP PBB-P2; dan</li>
                                                <li>Dengan mengisi dan mengirimkan permohonan ini, kami mengetahui, menyetujui, dan bertanggung jawab atas informasi dan ketentuan yang berlaku serta siap diperiksa terkait perpajakan daerah.</li>
                                            </ol>
                                        </p>
                                    </div>

                                    <div class="form-group" >
                                        <b>Jatuh tempo pada 31 Desember 2023.</b><br>
                                        <b>{{$descr_mar}}</label></b><br>
                                        <b>{{$descr_jul}}</label></b>
                                    </div>

                                    <div class="form-group">
                                        <input type="checkbox" name="terms" id="terms" class="filled-in chk-col-red">
                                        <label for="terms">Saya setuju dengan ketentuan khusus diatas.</label>
                                    </div>
                                </td>
                                </tr>

                        </table>
                    </section>

                    <h2>Metode Pembayaran </h2>
                    <section>

                            @csrf
                            <table class="table table-bordered table-striped table-hover" id="pembayaran">

                                <tr>
                                    <th width="200">Pilih Metode Pembayaran</th>
                                    <td id="carabayar">
                                        <div class="input-group">
                                        @foreach($carabayar as $cara)
                                            <input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" onchange="checkBank('{{$cara->carabayarid}}', '{{$cara->deskripsi}}');">
                                            <label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
                                        @endforeach
                                        </div>
                                    </td>
                                </tr>

                            </table>

                    </section>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Select2 -->
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
@endpush

@push('script')

<!-- JQuery Steps Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-steps/jquery.steps.js"></script>

<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Select2 -->
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>


<script type="text/javascript">
    var cutOffYr = new Date().getFullYear(); //'{{$tahun_pajak}}';
    var cutOffMt = 3; //juli
    var jmlAngsuran = '{{$banyakangsuran}}';
    var JT;
    var bln = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    for(var i = 1; i <= 10; i++){
        JT = new Date(cutOffYr, cutOffMt + i, 0);
        // $('.tglJT_'+i).html(JT.getDate()+' '+bln[JT.getMonth()]+' '+JT.getFullYear());//JT per bulan
        $('.tglJT_'+i).html('31 Desember 2023');
    };
    var discJSONStr = '{{$discJSONStr}}';
    var disc = $.parseJSON($.parseHTML(discJSONStr)[0].data);

    var totTxt = 0;
    $('.input-cicilan').each(function(i, obj) {
        var tmp = $('#'+obj.id).val().replace(/\./g, '');
        if(!isNaN(tmp))
            totTxt += parseInt(tmp);
    });
    ////$('#totalTxt').html(formatNumber(totTxt, 'currency')); awg
    //$('#terbilang').html(terbilang(totTxt)); awg

//remove masking currency
function clean_number(numb) {
    var x = parseInt(String(numb).replace(/\./gi, ""));
    return x;
}

//allow number only
function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

    return true;
}

$(function() {
    //Horizontal form basic
    $('#wizard_horizontal').steps({
        headerTag: 'h2',
        bodyTag: 'section',
        transitionEffect: 'slideLeft',
        onInit: function(event, currentIndex) {
            setButtonWavesEffect(event);
        },
        onStepChanged: function(event, currentIndex, priorIndex) {
            setButtonWavesEffect(event);
        },
        onFinished: function() {
            bodyTag: "fieldset"
            //alert("Finish button was clicked");
            $("#register_wp").submit();
        }
    });

    $('.currency').inputmask('decimal', {
        'alias': 'numeric',
        'groupSeparator': '.',
        'autoGroup': true,
        'digits': 0,
        'radixPoint': ",",
        'digitsOptional': false,
        'allowMinus': false,
        'rightAlign': false
    });
});

$('#register_wp').validate({
    rules: {
        'terms': {
            required: true
        }

    },
    highlight: function(input) {
        console.log(input);
        $(input).parents('.form-line').addClass('error');
    },
    unhighlight: function(input) {
        $(input).parents('.form-line').removeClass('error');
    },
    errorPlacement: function(error, element) {
        $(element).parents('.input-group').append(error);
        $(element).parents('.form-group').append(error);
    },
});

function validate() {
    var angsuran = <?php echo $banyakangsuran; ?>;

    if (angsuran == 1) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var total = <?php echo $total; ?>;

        var tahapan1 = total;
        var totalTahapan = satu;

        if (tahapan1 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

    } else if (angsuran == 2) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var total = <?php echo $total; ?>;

        var tahapan1 = Math.round(total * (1 / 2));
        var tahapan2 = Math.round(total * (1 / 2));
        var totalTahapan = (satu + dua);

        if (tahapan1 == 0 || tahapan2 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

    } else if (angsuran == 3) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var total = <?php echo $total; ?>;

        var tahapan1 = Math.round(total * (1 / 3));
        var tahapan2 = Math.round(total * (1 / 3));
        var tahapan3 = Math.round(total * (1 / 3));
        var totalTahapan = (satu + dua + tiga);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

    } else if (angsuran == 4) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var total = <?php echo $total; ?>;

        var tahapan1 = Math.round(total * (1 / 4));
        var tahapan2 = Math.round(total * (1 / 4));
        var tahapan3 = Math.round(total * (1 / 4));
        var tahapan4 = Math.round(total * (1 / 4));
        var totalTahapan = (satu + dua + tiga + empat);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

    } else if (angsuran == 5) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var total = <?php echo $total; ?>;

        var tahapan1 = Math.round(total * (1 / 5));
        var tahapan2 = Math.round(total * (1 / 5));
        var tahapan3 = Math.round(total * (1 / 5));
        var tahapan4 = Math.round(total * (1 / 5));
        var tahapan5 = Math.round(total * (1 / 5));
        var totalTahapan = (satu + dua + tiga + empat + lima);

        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }
        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }

    } else if (angsuran == 6) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var enam = parseInt(clean_number(document.getElementById("angsuran6").value));
        var total = <?php echo $total; ?>;
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

        var tahapan1 = Math.round(total * (1 / 6));
        var tahapan2 = Math.round(total * (1 / 6));
        var tahapan3 = Math.round(total * (1 / 6));
        var tahapan4 = Math.round(total * (1 / 6));
        var tahapan5 = Math.round(total * (1 / 6));
        var tahapan6 = Math.round(total * (1 / 6));
        var totalTahapan = (satu + dua + tiga + empat + lima + enam);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0 || tahapan6 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
    } else if (angsuran == 7) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var enam = parseInt(clean_number(document.getElementById("angsuran6").value));
        var tujuh = parseInt(clean_number(document.getElementById("angsuran7").value));
        var total = <?php echo $total; ?>;
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

        var tahapan1 = Math.round(total * (1 / 7));
        var tahapan2 = Math.round(total * (1 / 7));
        var tahapan3 = Math.round(total * (1 / 7));
        var tahapan4 = Math.round(total * (1 / 7));
        var tahapan5 = Math.round(total * (1 / 7));
        var tahapan6 = Math.round(total * (1 / 7));
        var tahapan7 = Math.round(total * (1 / 7));
        var totalTahapan = (satu + dua + tiga + empat + lima + enam + tujuh);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0 || tahapan6 == 0 || tahapan7 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
    }else if (angsuran == 8) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var enam = parseInt(clean_number(document.getElementById("angsuran6").value));
        var tujuh = parseInt(clean_number(document.getElementById("angsuran7").value));
        var delapan = parseInt(clean_number(document.getElementById("angsuran8").value));
        var total = <?php echo $total; ?>;
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

        var tahapan1 = Math.round(total * (1 / 8));
        var tahapan2 = Math.round(total * (1 / 8));
        var tahapan3 = Math.round(total * (1 / 8));
        var tahapan4 = Math.round(total * (1 / 8));
        var tahapan5 = Math.round(total * (1 / 8));
        var tahapan6 = Math.round(total * (1 / 8));
        var tahapan7 = Math.round(total * (1 / 8));
        var tahapan8 = Math.round(total * (1 / 8));
        var totalTahapan = (satu + dua + tiga + empat + lima + enam + tujuh + delapan);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0 || tahapan6 == 0 || tahapan7 == 0 || tahapan8 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
    }else if (angsuran == 9) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var enam = parseInt(clean_number(document.getElementById("angsuran6").value));
        var tujuh = parseInt(clean_number(document.getElementById("angsuran7").value));
        var delapan = parseInt(clean_number(document.getElementById("angsuran8").value));
        var sembilan = parseInt(clean_number(document.getElementById("angsuran9").value));
        var total = <?php echo $total; ?>;
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

        var tahapan1 = Math.round(total * (1 / 9));
        var tahapan2 = Math.round(total * (1 / 9));
        var tahapan3 = Math.round(total * (1 / 9));
        var tahapan4 = Math.round(total * (1 / 9));
        var tahapan5 = Math.round(total * (1 / 9));
        var tahapan6 = Math.round(total * (1 / 9));
        var tahapan7 = Math.round(total * (1 / 9));
        var tahapan8 = Math.round(total * (1 / 9));
        var tahapan9 = Math.round(total * (1 / 9));
        var totalTahapan = (satu + dua + tiga + empat + lima + enam + tujuh + delapan + sembilan);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0 || tahapan6 == 0 || tahapan7 == 0 || tahapan8 == 0 || tahapan9 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
    }else if (angsuran == 10) {
        var satu = parseInt(clean_number(document.getElementById("angsuran1").value));
        var dua = parseInt(clean_number(document.getElementById("angsuran2").value));
        var tiga = parseInt(clean_number(document.getElementById("angsuran3").value));
        var empat = parseInt(clean_number(document.getElementById("angsuran4").value));
        var lima = parseInt(clean_number(document.getElementById("angsuran5").value));
        var enam = parseInt(clean_number(document.getElementById("angsuran6").value));
        var tujuh = parseInt(clean_number(document.getElementById("angsuran7").value));
        var delapan = parseInt(clean_number(document.getElementById("angsuran8").value));
        var sembilan = parseInt(clean_number(document.getElementById("angsuran9").value));
        var sepuluh = parseInt(clean_number(document.getElementById("angsuran10").value));
        var total = <?php echo $total; ?>;
        var sepuluhPersen = Math.round(total * ((10 / 100)));
        // if (satu <= sepuluhPersen) {
        //     window.alert("Nilai Angsuran 1 harus minimal 10%");
        //     return false;
        // }

        var tahapan1 = Math.round(total * (1 / 10));
        var tahapan2 = Math.round(total * (1 / 10));
        var tahapan3 = Math.round(total * (1 / 10));
        var tahapan4 = Math.round(total * (1 / 10));
        var tahapan5 = Math.round(total * (1 / 10));
        var tahapan6 = Math.round(total * (1 / 10));
        var tahapan7 = Math.round(total * (1 / 10));
        var tahapan8 = Math.round(total * (1 / 10));
        var tahapan9 = Math.round(total * (1 / 10));
        var tahapan10 = Math.round(total * (1 / 10));
        var totalTahapan = (satu + dua + tiga + empat + lima + enam + tujuh + delapan + sembilan + sepuluh);

        if (tahapan1 == 0 || tahapan2 == 0 || tahapan3 == 0 || tahapan4 == 0 || tahapan5 == 0 || tahapan6 == 0 || tahapan7 == 0 || tahapan8 == 0 || tahapan9 == 0 || tahapan10 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }
    }



    var ter = document.getElementById("terms");
    if (totalTahapan != total) {
        window.alert("Nilai Total Pelunasan tidak sesuai dengan Jumlah Total Pajak");
        return false;
    } else if (!ter.checked) {
        window.alert("Silakan klik persetujuan Ketentuan Khusus terlebih dahulu");
        return false;
    } else {
        return true;
    }

}

function setButtonWavesEffect(event) {
    $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
    $(event.currentTarget).find('[role="menu"] li:not(.disabled) a').addClass('waves-effect');
}


function formatNumber(value, formatType) {
    if ($.trim(value) == "") value = 0;

    if (isNaN(value)) {
        value = value.replace(/[^0-9\.]/g, "");
        if (value.split(".").length > 2) value = value.replace(/\.+$/, "");
    }

    var neg = false;
    if (value < 0) {
        neg = true;
        value = Math.abs(value);
    }

    if (formatType == "currency")
        return (
            (neg ? "-" : "") +
            parseFloat(value)
                .toString()
                //.replace(/\B(?=(\d{3})+(?!\d))/g, ",")
                .replace(/\B(?=(\d{3})+(?!\d))/g, ".")
        );
    else return (neg ? "-" : "") + parseInt(value).toFixed(0).toString();
}

function checkBank(id, deskripsi) {
    $.ajax({
        url: "{{url('checkBank')}}",
        data: {
            _token: '{{ csrf_token() }}',
            id: id,
            deskripsi: deskripsi
        },
        type: 'POST',
        success: function(data) {
            console.log(data);
            $('#bank').remove();
            $('#caranya').remove();
            $('#konfirmasi').remove();
            $('#pembayaran tr:last').after(data);
        },
        error: function(data) {
            console.log(data);
        }
    });
}

function checkCaranya(id) {
    $.ajax({
        url: "{{url('checkCaranya')}}",
        data: {
            _token: '{{ csrf_token() }}',
            id: id
        },
        type: 'POST',
        success: function(data) {
            console.log(data);
            $('#caranya').remove();
            $('#konfirmasi').remove();
            $('#pembayaran tr:last').after(data);
        },
        error: function(data) {
            console.log(data);
        }
    });
}


function setTahapan() {
    var angsuran = <?php echo $banyakangsuran; ?>;

    if (angsuran == 1) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var total = <?php echo $total; ?>;

        var sepuluhPersen = Math.round(total * (10 / 100));

        if (angsuran1 == 0) {
            window.alert("Nilai input angsuran harus lebih dari 0");
            return false;
        }

        if (angsuran1 <= sepuluhPersen) {
            window.alert("Nilai tahapan 1 harus minimal 10%");
            return false;
        }

        var angsuran1 = total;

        $('#angsuran1').val(angsuran1);

        //$('#result_angsuran_1').val(Math.round(angsuran1 - (angsuran1 * disc[1])));
        ////$('#totalTxt').html(formatNumber(Math.round(angsuran1 - (angsuran1 * disc[1]))));

    } else if (angsuran == 2) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));

        var result_total = result_ang_1 + result_ang_2;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran2 = total - angsuran1;
        $('#angsuran2').val(angsuran2);

    } else if (angsuran == 3) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran3 = total - (angsuran1 + angsuran2);
        $('#angsuran3').val(angsuran3);

    } else if (angsuran == 4) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran4 = total - (angsuran1 + angsuran2 + angsuran3);
        $('#angsuran4').val(angsuran4);

    } else if (angsuran == 5) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran5 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4);
        $('#angsuran5').val(angsuran5);

    } else if (angsuran == 6) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());
        var angsuran6 = clean_number($('#angsuran6').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));
        var result_ang_6 = Math.round(angsuran6 - (angsuran6 * disc[6]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));
        //$('#result_angsuran_6').val(formatNumber(result_ang_6, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5 + result_ang_6;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran6 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4 + angsuran5);
        $('#angsuran6').val(angsuran6);
    } else if (angsuran == 7) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());
        var angsuran6 = clean_number($('#angsuran6').val());
        var angsuran7 = clean_number($('#angsuran7').val());


        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));
        var result_ang_6 = Math.round(angsuran6 - (angsuran6 * disc[6]));
        var result_ang_7 = Math.round(angsuran7 - (angsuran7 * disc[7]));


        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));
        //$('#result_angsuran_6').val(formatNumber(result_ang_6, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5 + result_ang_6 + result_ang_7;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran7 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4 + angsuran5 + angsuran6);
        $('#angsuran7').val(angsuran7);
    } else if (angsuran == 8) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());
        var angsuran6 = clean_number($('#angsuran6').val());
        var angsuran7 = clean_number($('#angsuran7').val());
        var angsuran8 = clean_number($('#angsuran8').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));
        var result_ang_6 = Math.round(angsuran6 - (angsuran6 * disc[6]));
        var result_ang_7 = Math.round(angsuran7 - (angsuran7 * disc[7]));
        var result_ang_8 = Math.round(angsuran8 - (angsuran8 * disc[8]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));
        //$('#result_angsuran_6').val(formatNumber(result_ang_6, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5 + result_ang_6 + result_ang_7 + result_ang_8;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran8 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4 + angsuran5 + angsuran6 + angsuran7);
        $('#angsuran8').val(angsuran8);
    } else if (angsuran == 9) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());
        var angsuran6 = clean_number($('#angsuran6').val());
        var angsuran7 = clean_number($('#angsuran7').val());
        var angsuran8 = clean_number($('#angsuran8').val());
        var angsuran9 = clean_number($('#angsuran9').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));
        var result_ang_6 = Math.round(angsuran6 - (angsuran6 * disc[6]));
        var result_ang_7 = Math.round(angsuran7 - (angsuran7 * disc[7]));
        var result_ang_8 = Math.round(angsuran8 - (angsuran8 * disc[8]));
        var result_ang_9 = Math.round(angsuran9 - (angsuran9 * disc[9]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));
        //$('#result_angsuran_6').val(formatNumber(result_ang_6, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5 + result_ang_6 + result_ang_7 + result_ang_8 + result_ang_9;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran9 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4 + angsuran5 + angsuran6 + angsuran7 + angsuran8);
        $('#angsuran9').val(angsuran9);
    }else if (angsuran == 10) {
        var angsuran1 = clean_number($('#angsuran1').val());
        var angsuran2 = clean_number($('#angsuran2').val());
        var angsuran3 = clean_number($('#angsuran3').val());
        var angsuran4 = clean_number($('#angsuran4').val());
        var angsuran5 = clean_number($('#angsuran5').val());
        var angsuran6 = clean_number($('#angsuran6').val());
        var angsuran7 = clean_number($('#angsuran7').val());
        var angsuran8 = clean_number($('#angsuran8').val());
        var angsuran9 = clean_number($('#angsuran9').val());
        var angsuran10 = clean_number($('#angsuran10').val());

        var result_ang_1 = Math.round(angsuran1 - (angsuran1 * disc[1]));
        var result_ang_2 = Math.round(angsuran2 - (angsuran2 * disc[2]));
        var result_ang_3 = Math.round(angsuran3 - (angsuran3 * disc[3]));
        var result_ang_4 = Math.round(angsuran4 - (angsuran4 * disc[4]));
        var result_ang_5 = Math.round(angsuran5 - (angsuran5 * disc[5]));
        var result_ang_6 = Math.round(angsuran6 - (angsuran6 * disc[6]));
        var result_ang_7 = Math.round(angsuran7 - (angsuran7 * disc[7]));
        var result_ang_8 = Math.round(angsuran8 - (angsuran8 * disc[8]));
        var result_ang_9 = Math.round(angsuran9 - (angsuran9 * disc[9]));
        var result_ang_10 = Math.round(angsuran9 - (angsuran10 * disc[10]));

        //$('#result_angsuran_1').val(formatNumber(result_ang_1, 'currency'));
        //$('#result_angsuran_2').val(formatNumber(result_ang_2, 'currency'));
        //$('#result_angsuran_3').val(formatNumber(result_ang_3, 'currency'));
        //$('#result_angsuran_4').val(formatNumber(result_ang_4, 'currency'));
        //$('#result_angsuran_5').val(formatNumber(result_ang_5, 'currency'));
        //$('#result_angsuran_6').val(formatNumber(result_ang_6, 'currency'));

        var result_total = result_ang_1 + result_ang_2 + result_ang_3 + result_ang_4 + result_ang_5 + result_ang_6 + result_ang_7 + result_ang_8 + result_ang_9 + result_ang_10;
        //$('#totalTxt').html(formatNumber(result_total, 'currency'));

        var total = <?php echo $total; ?>;
        var angsuran10 = total - (angsuran1 + angsuran2 + angsuran3 + angsuran4 + angsuran5 + angsuran6 + angsuran7 + angsuran8 + angsuran9);
        $('#angsuran10').val(angsuran10);
    }
}

function CapitaliseFirstLetter(txt) {
    var txtCapFirst = txt.replace(/^(.)|\s(.)/g, function($1) {
        return $1.toUpperCase();
    });

    return txtCapFirst;
};

function terbilang(val){
    if(val > 0){
        sayNum = new Array('Nol', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan');
        sayGrand = new Array('', '', 'Ribu', 'Juta', 'Milyar');
        sayPos = new Array('Ratus', 'Puluh', '');
        sayIt = new Array();
        var x = val.toString();
        var xArr = x.split(".");
        var pecahan = '';
        if(xArr.length > 1) pecahan = xArr[1];
        x = xArr[0];
        var grand = Math.floor(x.length/3);
        if(x.length % 3 > 0) {
            grand++;
            x = x.padStart((grand*3), "0");
        };

        var pos = 0, n = 0;
        for(var i = 0; i < x.length; i++){
            if(x[i] != '0') {
                if(sayIt[sayIt.length-1] != 'Belas')
                    sayIt.push(sayNum[x.substr(i, 1)]);

                if(sayPos[pos] == 'Ratus' && parseInt(x.substr(i, 1)) == 1){
                    sayIt[sayIt.length-1] = 'Se';
                    sayIt.push(sayPos[pos]);
                } else if(sayPos[pos] == 'Puluh' && parseInt(x.substr(i, 1)) == 1){
                    if(parseInt(x.substr(i+1, 1)) == 1){
                        sayIt[sayIt.length-1] = 'Se';
                        sayIt.push('Belas');
                    } else if(parseInt(x.substr(i+1, 1)) > 1) {
                        sayIt[sayIt.length-1] = sayNum[x.substr(i+1, 1)];
                        sayIt.push('Belas');
                    } else {
                        sayIt[sayIt.length-1] = 'Se';
                        sayIt.push('Puluh');
                    };
                } else sayIt.push(sayPos[pos]);
            };

            n += parseInt(x.substr(i, 1));
            pos++;
            if(pos>2) pos = 0;
            if((i+1) % 3 == 0){
                if(n > 0)
                    sayIt.push(sayGrand[grand]);
                grand--;
                n = 0;
            };
        };

        var tmp = new Array();
        $.each(sayIt, function(k, v){
            if(v != '') tmp.push(v);
        });
        tmp = tmp.join(' ');
        tmp = tmp.replace(/Se /g, 'Se');
        var capF = CapitaliseFirstLetter(tmp.toLowerCase());
    } else if(val == 0) capF = 'Nol';
    return(capF);
}
</script>
@endpush
