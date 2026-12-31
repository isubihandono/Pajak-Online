@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">{{$title}} | Buat Kode Bayar</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>PEMBAYARAN {{$title}}</h2>
            </div>
            <div class="body">
                <div id="wizard_horizontal">
                    <h2>Data SSPD {{$title}}</h2>
                    <section>
                        <h4>Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">NIK/NPWP</th>
                                @if($object->no_ktp != 0)
                                <td id="nikwp">
                                    {{$object->no_ktp}}
                                </td>
                                @else
                                <td id="nikwp">
                                    {{$object->npwp}}
                                </td>
                                @endif
                            </tr>
                            <tr>
                                <th>Nama</th>
                                <td id="namawp">
                                    {{$object->nama_wp}}
                                </td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td id="alamatwp">
                                    {{$object->alamat_wp}}
                                </td>
                            </tr>
                        </table>
                        <h4>Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="240">Jenis Pajak</th>
                                <td id="jeniswp">{{ $object->jenis_pajak }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Objek Pajak</th>
                                <td id="nop">
                                    {{$object->nop}}
                                </td>
                            </tr>
                            <tr>
                                <th>Alamat Objek Pajak</th>
                                <td id="alamat_op">
                                    {{$object->alamat_op}}
                                </td>
                            </tr>
                            <tr>
                                <th>NPWPD</th>
                                <td id="npwp">
                                    {{$object->npwp}}
                                </td>
                            </tr>
                            <tr>
                                <th>Klasifikasi</th>
                                <td id="klasifikasi">
                                    {{$object->klasifikasi}}
                                </td>
                            </tr>
                            <tr>
                                <th>Kantor Tempat Pelayanan Verifikasi</th>
                                <td id="unit-kerja">
                                    {{$object->kantor->unitkerja}}
                                </td>
                            </tr>
                        </table>
                        <h4>JUMLAH YANG HARUS DIBAYAR</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th>Pokok</th>
                                <td>
                                {{fnumber($bill_sp2d->pokok)}}
                                </td>
                            </tr>
                             <tr>
                                <th>Sanksi</th>
                                <td>
                                {{fnumber($bill_sp2d->kenaikan)}}
                                </td>
                            </tr>
                            <tr>
                                <th>Denda</th>
                                <td>
                                 {{fnumber($bill_sp2d->denda)}}
                                </td>
                            </tr>
                            <tr>
                                <th>Bunga</th>
                                <td>
                                {{fnumber($bill_sp2d->bunga)}}
                                </td>
                            </tr>
                             <tr>
                                <th>Total</th>
                                <td>
                                {{fnumber($bill_sp2d->pokok + $bill_sp2d->kenaikan + $bill_sp2d->denda + $bill_sp2d->bunga)}}
                                </td>
                            </tr>
                            <tr>
                                <th>Terbilang</th>
                                <td id="terbilang">
                                {{terbilang($bill_sp2d->pokok + $bill_sp2d->kenaikan + $bill_sp2d->denda + $bill_sp2d->bunga, ' rupiah')}}
                                </td>
                            </tr>
                        </table>
                    </section>

                    <h2>Metode Pembayaran</h2>
                    <section>
                        <form method="post" action="{{url('/wp/'.$slug.'/bayar/'.$object->nop.'/'.$bill_sp2d->kode)}}" id="metode-pembayaran">
                            @csrf
                            <table class="table table-bordered table-striped table-hover" id="pembayaran">
                                <tr>
                                    <th width="200">Pilih Metode Pembayaran</th>
                                    <td id="carabayar">
                                        <div class="input-group">
                                        @foreach(carabayar() as $cara)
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
