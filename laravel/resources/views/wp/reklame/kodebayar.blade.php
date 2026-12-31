@extends('layouts.homebsb')
@section('title', 'Pembayaran Reklame')

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>PEMBAYARAN REKLAME</h2>
            </div>
            <div class="body">
                <div id="wizard_horizontal">
                    <h2>Data SSPD REKLAME</h2>
                    <section>
                        <h4>Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">NPWP Daerah</th>
                                <td id="nikwp">{{$dataWp->npwpd}}</td>
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td id="namawp">{{$dataWp->pemilik}}</td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatwp">{{$dataWp->alamat_pemilik}}</td>
                            </tr>
                        </table>
                        <h4>Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Jenis Pajak</th>
                                <td>REKLAME</td>
                            </tr>
                            <tr>
                                <th>Nomor SKPD</th>
                                <td>{{$dataWp->nomorpenetapan}}</td>
                            </tr>
                            @if(isset($vw_bill->jenis_surat) && $vw_bill->jenis_surat == "STPD")
                            <tr>
                                <th>Nomor STPD</th>
                                <td>{{$vw_bill->no_skpd}}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Alamat Pasang</th>
                                <td>{{$dataWp->alamat_pasang}}</td>
                            </tr>
                            <tr>
                                <th>Pasang Awal</th>
                                <td>{{$dataWp->pasang_awal}}</td>
                            </tr>
                            <tr>
                                <th>Pasang Akhir</th>
                                <td>{{$dataWp->pasang_akhir}}</td>
                            </tr>
                            <tr>
                                <th>Luas</th>
                                <td>{{$dataWp->luas}}</td>
                            </tr>

                        </table>
                        <h4>JUMLAH YANG HARUS DIBAYAR</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th>Pokok Pajak</th>
                                <td id="total">Rp. {{fnumber($vw_bill->total_pajak)}}</td>
                            </tr>
                            <tr>
                                <th>Bunga Telat Daftar</th>
                                <td id="total">Rp. {{fnumber($vw_bill->tambahan_denda)}}</td>
                            </tr>
                            <tr>
                                <th>Bunga Telat Bayar</th>
                                <td id="total">Rp. {{fnumber($vw_bill->bunga_tlb)}}</td>
                            </tr>
                            <tr>
                                <th>Total</th>
                                <td id="total">Rp. {{fnumber($vw_bill->total_bayar)}}</td>
                            </tr>
                            <tr>
                                <th>Terbilang</th>
                                <td id="terbilang">{{ucwords(terbilang($vw_bill->total_bayar, 'rupiah'))}}</td>
                            </tr>
                        </table>
                    </section>

                    <h2>Metode Pembayaran</h2>
                    <section>
                    @if(isset($vw_bill->jenis_surat) && $vw_bill->jenis_surat == "STPD")
                        <form method="post" action="{{url('wp/reklame/pembayaran/generatekodebayar/'.$dataWp->nopd.'/'.$vw_bill->no_skpd)}}" id="metode-pembayaran">
                        <input type="hidden" name="jenis_surat" value="STPD" />
                    @else
                        <form method="post" action="{{url('wp/reklame/pembayaran/generatekodebayar/'.$dataWp->nopd.'/'.$detailPembayaran->nomorpenetapan)}}" id="metode-pembayaran">
                    @endif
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
        var form = $('#metode-pembayaran');
        $('#wizard_horizontal').steps({
            headerTag: 'h2',
            bodyTag: 'section',
            transitionEffect: 'slideLeft',
            onInit: function (event, currentIndex) {
                setButtonWavesEffect(event);
            },
            onStepChanged: function (event, currentIndex, priorIndex) {
                setButtonWavesEffect(event);
            },
            // onFinishing: function(event, currentIndex) {
            //     $('#metode-pembayaran').validate().settings.ignore = ':disabled';
            //     return $('#metode-pembayaran').valid();
            // },
            onFinished: function(event, currentIndex) {
                $('#metode-pembayaran').submit();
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
                $('.carabayarva').remove();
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
                $('.carabayarva').remove();
                $('#pembayaran tr:last').after(data);
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
