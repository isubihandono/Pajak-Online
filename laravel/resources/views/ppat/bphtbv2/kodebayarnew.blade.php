@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">KODE BAYAR - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>PEMBAYARAN BPHTB</h2>
            </div>
            <div class="body">
                <div id="wizard_horizontal">
                    <h2>Data SSPD BPHTB</h2>
                    <section>
                        <h4>Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">NIK/NPWP</th>
                                <td id="nikwp">{{$bphtb->npwpd}}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td id="namawp">{{$bphtb->namawp}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatwp">{{$bphtb->alamatwp}}</td>
                            </tr>
                        </table>
                        <h4>Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Jenis Pajak</th>
                                <td id="jeniswp">BPHTB</td>
                            </tr>
                           
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <td id="nop">{{$bphtb->nop_pbb}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatop">{{$bphtb->jalan}}</td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td id="propinsiop">DKI JAKARTA</td>
                            </tr>
                            <tr>
                                <th>Kota/Kab</th>
                                <td id="kotaop">{{$bphtb->kota}}</td>
                            </tr>
                            <tr>
                                <th>Kecamatan</th>
                                <td id="kecamatanop">{{$bphtb->kecamatan}}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td id="kelurahanop">{{$bphtb->kelurahan}}</td>
                            </tr>
                            <tr>
                                <th>Luas Bumi</th>
                                <td id="luasbumi">{{fnumber($bphtb->luas_bumi)}} m<sup>2</sup></td>
                            </tr>
                            <tr>
                                <th>Luas Bangunan</th>
                                <td id="luasbangunan">{{fnumber($bphtb->luasbangunan)}} m<sup>2</sup></td>
                            </tr>
                        </table>
                        <h4>JUMLAH YANG HARUS DIBAYAR</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th>Total</th>
                                <td id="total">Rp {{fnumber($bphtb->bphtb_harus_dibayar_sspd)}}</td>
                            </tr>
                            <tr>
                                <th>Terbilang</th>
                                <td id="terbilang">{{terbilang($bphtb->bphtb_harus_dibayar_sspd, ' rupiah')}}</td>
                            </tr>
                        </table>
                    </section>

                    <h2>Metode Pembayaran</h2>
                    <section>
                        <form method="post" action="{{url('ppat/pembayaran/bphtbv2/bayarnew/'.$bphtb->id_nopd)}}">
                            @csrf
                            <table class="table table-bordered table-striped table-hover" id="pembayaran">
                                <tr>
                                    <th width="200">Pilih Metode Pembayaran</th>
                                    <td id="carabayar">
                                        <div class="input-group">
                                        @foreach($carabayar as $cara)               
                                            @if($cara->carabayarid != 80)
                                            <input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" onchange="checkBank('{{$cara->carabayarid}}', '{{$cara->deskripsi}}');">
                                            <label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
                                            @endif
                                        @endforeach
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <!-- JQuery Steps Plugin Js -->
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-steps/jquery.steps.js"></script>
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<script type="text/javascript">
    $(function () {
        //Horizontal form basic
        $('#wizard_horizontal').steps({
            headerTag: 'h2',
            bodyTag: 'section',
            transitionEffect: 'slideLeft',
            onInit: function (event, currentIndex) {
                setButtonWavesEffect(event);
            },
            onStepChanged: function (event, currentIndex, priorIndex) {
                setButtonWavesEffect(event);
            }
        });
    });
    function setButtonWavesEffect(event) {
        $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
        $(event.currentTarget).find('[role="menu"] li:not(.disabled) a').addClass('waves-effect');
    }

    function checkBank(id, deskripsi) {    
        $.ajax({
            url: "{{url('checkBank')}}",
            data: {_token: '{{ csrf_token() }}', id: id, deskripsi: deskripsi},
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
            data: {_token: '{{ csrf_token() }}', id: id},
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
</script>
@endpush