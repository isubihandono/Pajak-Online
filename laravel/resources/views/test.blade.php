@extends('layouts.testlayout')



{{-- @section('content')
    <select>
        <option value selected> -- Pilih Jenis Pajak --</option>
        <option> Pajak Hotel </option>
        <option> Pajak Reklame </option>
    </select>
@endsection --}}

{{--
<input type="text" class="form-control show-tick" name="" value=""> --}}

{{--
@section('content') --}}

{{-- <style media="screen">
    table tr td {
        background: #eee !important;
    }
</style>


@for ($i=1; $i<=4; $i++)
  <h2>Data {{$i}}</h2>
    <input type="hidden" id="tarifPajak{{$i}}" value="5">
      <table class="table table-bordered table-striped table-hover">
          <tr>
              <th>Volume</th>
              <th>DPP</th>
              <th>PBB-KB</th>
          </tr>
          @for ($z=1; $z<=14; $z++)
              <tr>
                  <td>
                      <div class="input-group m-b-0">
                          <div class="form-line">
                              <input id="value-volume{{$i}}{{$z}}" class="form-control text-right" onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' onkeyup="sumVolume()" type="text">
                          </div>
                      </div>
                  </td>
                  <td>
                      <div class="input-group m-b-0">
                          <div class="form-line">
                              <input id="value-dpp{{$i}}{{$z}}" class="form-control currency"  onKeyPress="return isNumberKey(event);" onkeyup="sumDpp(this.value, $('#total-dpp{{$i}}').val(), {{$i}}, {{$z}})" type="text">
                          </div>
                      </div>
                  </td>
                  <td>
                      <div class="input-group m-b-0">
                          <div class="form-line">
                              <input id="value-pbbkb{{$i}}{{$z}}" class="form-control currency"  onKeyPress="return isNumberKey(event);" onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' onkeyup="totalPbbkb()" type="text">
                          </div>
                      </div>
                  </td>
              </tr>
            @endfor
            <tr>
                <td>
                    <div class="input-group m-b-0">
                        <div class="form-line">
                            <input id="total-volume{{$i}}" placeholder="Total Volume" class="form-control text-right"  onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                        </div>
                    </div>
                </td>
                <td>
                    <div class="input-group m-b-0">
                        <div class="form-line">
                            <input id="total-dpp{{$i}}" placeholder="Total DPP" class="form-control currency"  onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                        </div>
                    </div>
                </td>
                <td>
                    <div class="input-group m-b-0">
                        <div class="form-line">
                            <input id="total-pbbkb{{$i}}" placeholder="Total PBBKB" class="form-control currency"  onKeyPress="return isNumberKey(event);"  onblur='if(this.value=="") this.value="0"' onfocus='if(this.value=="0")this.value=""' type="text">
                        </div>
                    </div>
                </td>
            </tr>
    </table>
@endfor --}}

{{-- <div class="panel-group" id="accordion_1" role="tablist" aria-multiselectable="true">
    <div class="panel panel-primary">
        <div class="panel-heading" role="tab" id="headingOne_1">
            <h4 class="panel-title">
                <a role="button" data-toggle="collapse" data-parent="#accordion_1" href="#collapseOne_1" aria-expanded="false" aria-controls="collapseOne_1" class="collapsed">
                    Collapsible Group Item #1
                </a>
            </h4>
        </div>
        <div id="collapseOne_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne_1" aria-expanded="false" style="height: 0px;">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute,
                non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh
                helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table,
                raw denim aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading" role="tab" id="headingTwo_1">
            <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion_1" href="#collapseTwo_1" aria-expanded="false" aria-controls="collapseTwo_1">
                    Collapsible Group Item #2
                </a>
            </h4>
        </div>
        <div id="collapseTwo_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo_1" aria-expanded="false" style="height: 0px;">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute,
                non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh
                helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table,
                raw denim aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
    <div class="panel panel-primary">
        <div class="panel-heading" role="tab" id="headingThree_1">
            <h4 class="panel-title">
                <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion_1" href="#collapseThree_1" aria-expanded="false" aria-controls="collapseThree_1">
                    Collapsible Group Item #3
                </a>
            </h4>
        </div>
        <div id="collapseThree_1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree_1" aria-expanded="false" style="height: 0px;">
            <div class="panel-body">
                Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute,
                non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid
                single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh
                helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident.
                Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table,
                raw denim aesthetic synth nesciunt you probably haven't heard of them
                accusamus labore sustainable VHS.
            </div>
        </div>
    </div>
</div>
<div class="row clearfix">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="card">
             <div class="body">

               <div class="row clearfix">
                     <div class="col-md-6">
                         <p>
                             PEMERINTAH PROPINSI DKI JAKARTA <br>
                             DINAS PENDAPATAN DAERAH <br>
                             Propinsi DKI Jakarta <br>
                             Jl. Abdul Muis No 66 Lt. 12
                             Jakarta Pusat
                         </p>
                     </div>

                     <div class="col-md-6">
                        <h1 class="text-center"> S S P D</h1> <p class="text-center">( SURAT SETORAN PAJAK DAERAH )<br> Tahun : 2019</p>
                     </div>
                </div>

                 <table id="table-without-border" class="table table-bordered table-striped table-hover">
                     <tr>
                         <th>Nama</th>
                         <td>: PT PERTAMINA ( PERSERO ) MOR III</td>
                     </tr>
                     <tr>
                         <th>Alamat</th>
                         <td>: Jl. Kramat Raya No. 59 Jakarta 10450</td>
                     </tr>
                     <tr>
                         <th>N P W P D </th>
                         <td>: 11.3.01.04.0.2191</td>
                     </tr>
                     <tr>
                         <th>Menyetor berdasarkan</th>
                         <td>:
                             <ol style="padding-left: 12px;">
                                 <li>SPTPD</li>
                                 <li>SK. Pembetulan</li>
                                 <li>SK. Keberatan</li>
                                 <li>Lain-lain</li>
                             </ol>
                         </td>
                     </tr>
                </table>

                <table class="table table-bordered table-striped table-hover">
                     <tr>
                         <th>Nomor</th>
                         <th>Ayat</th>
                         <th>Jenis Pajak<br>(PBB-KB)</th>
                         <th>Jumlah</th>
                     </tr>
                     <tr>
                     <td class="text-center">1</td>
                     <td></td>

                         <td>PAJAK BAHAN BAKAR KENDARAAN BERMOTOR MASA MARET 2019
                             <ul style="list-style: none;">
                                 <li>BIO SOLAR</li>
                                 <li>SOLAR</li>
                                 <li>PREMIUM</li>
                                 <li>PERTALITE</li>
                                 <li>PERTAMAX</li>
                                 <li>PERTAMAX PLUS</li>
                                 <li>PERTAMAX DEX</li>
                                 <li>PERTAMAX RACING</li>
                                 <li>DEXLITE</li>
                                 <li>BBG</li>
                                 <li>PERTAMAX TURBO</li>
                             </ul>
                          </td>
                          <td>
                              <ul style="margin-top: 18px; list-style: none;">
                                  <li>21,826,790,762</li>
                                  <li>1,514,108,825</li>
                                  <li>19,651,224,813</li>
                                  <li>29,104,227,180</li>
                                  <li>16,395,697,289</li>
                                  <li>-</li>
                                  <li>2,327,350,984</li>
                                  <li>-</li>
                                  <li>727,344,591</li>
                                  <li>419,300,860</li>
                                  <li>2,237,683,715</li>
                              </ul>
                          </td>
                     </tr>
                     <tr>
                         <td style="visibility: hidden;"></td>
                         <td style="visibility: hidden;"></td>
                         <td>Jumlah</td>
                         <td>94,203,728,319</td>
                     </tr>
                 </table>


                 <span>Dengan Huruf :<p class="font-italic">Sembilan Puluh Empat Milyar Dua Ratus Tiga Juta Tujuh Ratus Dua Puluh Delapan Ribu Tiga Ratus Sembilan Belas Rupiah</p></span>

                 <table class="table table-bordered table-striped table-hover">
                     <tr>
                         <th height="150"><p>Ruang untuk Teraan <br> Kas Register/ Tanda Tangan <br> Petugas Penerima</th>
                         <th height="150"><p>Diterima oleh <br> Petugas Tempat Pembayaran <br><br> Tanggal &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;:<br><br>Tanda Tangan  &nbsp; &nbsp; &nbsp;: <br><br>Nama Terang &nbsp; &nbsp; &nbsp;&nbsp;:</p></th>
                         <th height="150"><p class="text-center">JAKARTA, 15/04/2019 <br> Penyetor <br><br><br>Ismid</p></th>
                     </tr>
                 </table>

             </div>
         </div>
     </div>
 </div> --}}

{{-- ################### --}}

 {{-- <div class="row clearfix">
     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
         <div class="card">
             <div class="body">

               <div class="row clearfix">

                     <div class="col-md-6">
                         <p>
                             PEMERINTAH PROPINSI DKI JAKARTA <br>
                             DINAS PENDAPATAN DAERAH <br>
                             Propinsi DKI Jakarta <br>
                             Jl. Abdul Muis No 66 Lt. 12
                             Jakarta Pusat
                         </p>
                     </div>

                     <div class="col-md-6">
                         <div class="row clearfix">
                             <div class="col-md-3">
                                 No SPTPD
                             </div>
                             <div class="col-md-3">
                                : 12345678
                             </div>
                         </div>
                         <div class="row clearfix">
                             <div class="col-md-3">
                                 Masa Pajak
                             </div>
                             <div class="col-md-3">
                                : Maret
                             </div>
                         </div>
                         <div class="row clearfix">
                             <div class="col-md-3">
                                 Tahun Pajak
                             </div>
                             <div class="col-md-3">
                                : 2019
                             </div>
                         </div>
                     </div>

                </div>

                <div class="row clearfix">
                     <h1 class="text-center"> S P T P D </h1>
                     <p class="text-center">( SURAT PEMBERTIAHUAN PAJAK DAERAH )</p>
                     <p class="text-center">PAJAK BAHAN BAKAR KENDARAAN</p>
                </div>

                <table id="table-without-border" class="table table-bordered table-striped table-hover">
                    <tr>
                        <th>Nama Wajib Pungut</th>
                        <td>: PT. PERTAMINA ( PERSERO ) MOR III</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: Jl. Kramat Raya No.59 Jakarta 10450</td>
                    </tr>
                    <tr>
                        <th>N P W P D</th>
                        <td>: 11.3.01.04.0.2191</td>
                    </tr>
                    <tr>
                        <th>Masa Pajak</th>
                        <td>: 01 Maret 2019 s.d Maret 2019</td>
                    </tr>
                </table>

                <table class="table table-bordered table-striped table-hover">
                    <h4>I. PEMUNGUTAN PBB-KB KEPADA SETOR TRANSPORTASI & KONTRAKTOR JALAN :</h3>
                    <span>Tarif PBB-KB 5%</span>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Volume (Lt)</th>
                        <th>DPP (Rupiah)</th>
                        <th>PBB-KB (Rupiah)</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>BIO SOLAR</td>
                        <td>72.637.023</td>
                        <td>368.718.594.815</td>
                        <td>18.435.928.497</td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Total</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                    </tr>
                </table>

                <table class="table table-bordered table-striped table-hover">
                    <h4>II. PEMUNGUTAN PBB-KB KEPADA SETOR PERTAMBANGAN & KEHUTANAN :</h3>
                    <span>Tarif PBB-KB 4,5%</span>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Volume (Lt)</th>
                        <th>DPP (Rupiah)</th>
                        <th>PBB-KB (Rupiah)</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>BIO SOLAR</td>
                        <td>72.637.023</td>
                        <td>368.718.594.815</td>
                        <td>18.435.928.497</td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Total</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                    </tr>
                </table>

                <table class="table table-bordered table-striped table-hover">
                    <h4>III. PEMUNGUTAN PBB-KB KEPADA SETOR INDUSTRI :</h3>
                    <span>Tarif PBB-KB 0,86%</span>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Volume (Lt)</th>
                        <th>DPP (Rupiah)</th>
                        <th>PBB-KB (Rupiah)</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>BIO SOLAR</td>
                        <td>72.637.023</td>
                        <td>368.718.594.815</td>
                        <td>18.435.928.497</td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Total</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                    </tr>
                </table>


                <table class="table table-bordered table-striped table-hover">
                    <h4>IV. PENYERAHAN KEPADA PEMUNGUT LAIN (WAPU PBB-KB) :</h3>
                    <span>Tarif PBB-KB 0%</span>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Volume (Lt)</th>
                        <th>DPP (Rupiah)</th>
                        <th>PBB-KB (Rupiah)</th>
                    </tr>
                    <tr>
                        <td>1</td>
                        <td>BIO SOLAR</td>
                        <td>72.637.023</td>
                        <td>368.718.594.815</td>
                        <td>18.435.928.497</td>
                    </tr>
                    <tr>
                        <td class="text-center" colspan="2">Total</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                        <td>18.435.928.497</td>
                    </tr>
                </table>


                <table class="table table-bordered table-striped table-hover">
                    <th>V. JUMLAH PEMUNGUTAN PBBKB (I + II + III + IV)</th>
                    <td>18.435.928.497</td>
                </table>

             </div>
         </div>
     </div>
 </div> --}}

 {{-- ########################## --}}

    {{-- <table style="width: 100%; border: 1px solid black;">
         <tr>
             <th style="text-align: left; padding: 5px;">
                 PEMERINTAH PROPINSI DKI JAKARTA <br>
                 DINAS PENDAPATAN DAERAH <br>
                 Propinsi DKI Jakarta <br>
                 Jl. Abdul Muis No 66 Lt. 12
                 Jakarta Pusat
             </th>
             <td style="text-align: center;  padding: 5px;">
                 S S P D <br>
                 ( SURAT SETORAN PAJAK DAERAH ) <br>
                 Tahun :2019
             </td>
         </tr>
    </table>

    <table style="width: 100%; border: 1px solid black;">
          <tr>
              <th style="text-align: left; padding: 5px;">Nama</th>
              <td>: PT PERTAMINA ( PERSERO ) MOR III</td>
          </tr>
          <tr>
              <th style="text-align: left; padding: 5px;">Alamat</th>
              <td>: Jl. Kramat Raya No. 59 Jakarta 10450</td>
          </tr>
          <tr>
              <th style="text-align: left; padding: 5px;">N P W P D </th>
              <td>: 11.3.01.04.0.2191</td>
          </tr>
          <tr>
              <th style="text-align: left; padding: 5px;">Menyetor berdasarkan :</th>
              <td><br><br><br>
                  <ol>
                    <li>SPTPD</li>
                    <li>SK. Pembetulan</li>
                    <li>SK. Keberatan</li>
                    <li>Lain-lain</li>
                  </ol>
              </td>
          </tr>
      </table>

      <p> Dengan Huruf : <span style="font-style: italic;"> Sembilan Puluh Empat Milyar Dua Ratus Tiga Juta Tujuh Ratus Dua Puluh Delapan Ribu Tiga Ratus Sembilan Belas Rupiah</span> </p>

        <table style="width: 100%; border: 1px solid #000;">
          <tr>
            <th><p>Ruang untuk Teraan <br> Kas Register/ Tanda Tangan <br> Petugas Penerima</th>
            <th><p>Diterima oleh <br> Petugas Tempat Pembayaran <br><br> Tanggal &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;:<br><br>Tanda Tangan  &nbsp; &nbsp; &nbsp;: <br><br>Nama Terang &nbsp; &nbsp; &nbsp;&nbsp;:</p></th>
            <th><p>JAKARTA, 15/04/2019 <br> Penyetor <br><br><br>Ismid</p></th>
          </tr>
        </table> --}}

        {{-- <table style="width: 100%; border: 1px solid #000;">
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
                <th style="text-align: left;">Nama Wajib Pajak</th>
                <td>:PT. PERTAMINA (PERSERO) MOR III</td>
            </tr>
            <tr>
                <th style="text-align: left;">Alamat</th>
                <td>:Jl. Kramat Raya No. 59 Jakarta 10450</td>
            </tr>
            <tr>
                <th style="text-align: left;">NPWPD</th>
                <td>:11.3.01.04.0.2191</td>
            </tr>
            <tr>
                <th style="text-align: left;">Masa Pajak</th>
                <td>: 01 Maret 2019 s.d 31 Maret 2019</td>
            </tr>
        </table>

        <table>
            <tr>

            </tr>
        </table> --}}

{{-- @endsection --}}
{{--
@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

    <script type="text/javascript">

    $(function() {
        $('.currency').inputmask('decimal', {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false
        });
    })
    function sumVolume()
    {
         var total = []
         for (var i = 1; i<=4; i++) {
             total[i] = 0
             for (var z = 1; z<=14; z++) {
                 total[i] +=+ $("#value-volume"+i+z).val()
             }
         }
        for (var i = 1; i<=4; i++) {
             $("#total-volume"+i).val(total[i])
         }
    }
    function sumDpp(thisVal, totalDpp, i, z)
     {
         var sumDpp = cleanNumber(thisVal) + cleanNumber(totalDpp)
         var tarifPajak = $("#tarifPajak"+i).val()
         var pbbkb = cleanNumber(thisVal) * tarifPajak / 100
         var pbbkbVal = cleanNumber($("#value-pbbkb"+i+z).val(Math.ceil(pbbkb)));

         var total = []
         for (var i = 1; i<=4; i++) {
             total[i] = 0
             for (var z = 1; z<=14; z++) {
                 total[i] += cleanNumber($("#value-dpp"+i+z).val())
             }
         }
        for (var i = 1; i<=4; i++) {
            $("#total-dpp"+i).val(total[i])
         }
         totalPbbkb()
    }

    function totalPbbkb()
     {
         var total = []
         for (var i = 1; i<=4; i++) {
             total[i] = 0
             for (var z = 1; z<=14; z++) {
                 total[i] += cleanNumber($("#value-pbbkb"+i+z).val())
             }
         }

         for (var i = 1; i<=4; i++) {
             $("#total-pbbkb"+i).val(total[i])
          }
    }

    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;

        return true;
    }

    function cleanNumber(num)
    {
        var x = parseInt(String(num).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }
    </script>
@endpush --}}
