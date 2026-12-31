@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
<div class="signup-box">

    <div class="logo text-center p-t-35 p-b-30">
        <img src="{{asset('images/bprd_logo_white.png')}}" height="100">
    </div>
    <div class="col-lg-offset-4 col-md-offset-2 col-lg-4 col-md-8 col-sm-12 col-xs-12">
        <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
        @include('common.status')
        @include('common.errors')

            <form id="register_wp" method="post" action="{{url('/esppt/cekTunggakan')}}">
            @csrf
            <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                    <li role="presentation" class="active" style="width: 100%;">
                        <a href="#home" data-toggle="tab" style="border-radius: 10px 10px 0 0; height: 60px; color: #5E5E5F;">
                        Informasi SPPT PBB-P2
                        </a>
                    </li>

                </ul>
                <div class="tab-content p-b-20 p-t-20 p-l-20 p-r-20">
                    <div role="tabpanel" class="tab-pane fade in active" id="home">
                        <div class="input-group">
                            <label class="form-label">NOP PBB-P2 (Sesuai SPPT)</label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="nop" id="nop" placeholder="Contoh: 317301000100100100" style="padding: 10px;">
                                </div>
                            </div>
                            <label class="form-label">NIK E-KTP Pengguna</label>
                            <div class="input-group">
                                <div class="form-line">
                                    <input type="text" class="form-control" name="nik" id="nik" placeholder="16 Digit NIK pengguna, Contoh: 3271051706890001" style="padding: 10px;">
                                </div>
                            </div>
                            <div class="input-group">
                            <label for="captcha">Captcha</label>
                            {!! NoCaptcha::renderJs() !!}
                            {!! NoCaptcha::display() !!}
                            </div>



                            <div class="row">
                                <div class="col-sm-12">
                                    <button class="btn btn-block bg-green waves-effect" style="border-radius: 10px;" type="submit">Cari</button>
                                </div>
                            </div>
                            <div class="row">
                                <div class="text-center col-sm-12">
                                    <a href="{{url('/esppt')}}"><em>Kembali ke Halaman E-SPPT</em></a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            </form>
        </div>
    </div>
</div>


@if(!empty($validasi))
<div class="clearfix"></div>
<div class="col-xs-12 p-t-20">
    <div class="container text-center">
    <div class="card"  style="border-radius: 10px;">
        <div class="header">
            <h2>
            Daftar Nilai SPPT (Surat Pemberitahuan Pajak Terutang) PBB-P2 (Pajak Bumi Bangunan Perdesaan Perkotaan)
            <br>
            per Tanggal : {{ date('d F Y') }}
            <p>
            {{$reg}}
            <br>
            {{$vld}}
            <br>
            <span>Nilai Yang Tertera Belum Termasuk Sanksi Administrasi (Bila Ada)</span>
            </h2>
        </div>
        <div class="body">
            <div class="row clearfix">
                    <div class="table-responsive">
                        <!-- DATA TABLE PELAYANAN -->

                        <div id="tunggakan">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table">
                                <thead>
                                    <tr>
                                        <th><center>NOP</center></th>
                                        <th><center>Tahun SPPT</center></th>
                                        <th><center>Nilai Tunggakan</center></th>
                                        {{-- <th><center>Tanggal Pembayaran</center></th> --}}
                                        <th><center>Status Pembayaran</center></th>
                                        <th><center>Keterangan</center></th>
                                        <!-- <th><center>Cetak Tungakan</center></th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($validasi as $valid)
                                    <tr>
                                        <td class="text-center">{{ $valid->nop }}</td>
                                        <td class="text-center">{{ $valid->thn_pajak_sppt }}</td>
                                        <td>Rp. {{ number_format($valid->piutang) }}</td>

                                        {{-- @if(date('d-m-Y',strtotime($valid->tgl_last_bayar)) == '01-01-1970')
                                        <td>---</td>
                                        @else
                                        <td>{{date('d-m-Y',strtotime($valid->tgl_last_bayar))}}</td>
                                        @endif --}}


                                        @if($valid->status_pembayaran == 'LUNAS')
                                            <td class="bg-blue">{{ $valid->status_pembayaran }}</td>
                                        @else
                                            <td class="bg-red">{{ $valid->status_pembayaran }}</td>
                                        @endif
                                        <?php /*
                                        @if($valid->status_pembayaran != 'LUNAS')
                                        <td class="bg-yellow">
                                        <a href="{{url('get/sppt/')}}/{{$valid->nop}}/{{$valid->thn_pajak_sppt}}"><i class="fas fa-check-circle text-danger"></i>Cetak</a>
                                        </td>
                                        @else
                                        <td></td>
                                        @endif
                                        */
                                        ?>
                                        <td align="center"><button type="button" class="btn btn-info" onclick="cek_detail_sppt('{{$valid->nop}};{{$valid->thn_pajak_sppt}}')">Cek Detail</button></td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="text-center col-sm-12">
                            <a href="{{url('/esppt/cetakTunggakan')}}/{{$valid->nop}}" target="_blank"><button type="button" class="btn btn-info"><em>Print Semua Tunggakan</em> <i class="fas fa-print"></i></button></a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
    </div>

</div>
@endif
<div class="clearfix"></div>
<div class="col-xs-12 p-t-20" id="footer-register">
    <div class="container text-center">
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <i class="fas fa-phone col-green"></i> 1500-177
        </div>
        <div class="col-md-6 p-t-15 font-14">
            <p class="text-muted small mb-4 mb-lg-0 col-black">
                &copy; Badan Pendapatan Daerah<br>
                Gedung Dinas Teknis Jl. Abdul Muis No.66<br>
                Jakarta Pusat - Daerah Khusus Ibukota Jakarta 10110
            </p>
            <p class="text-muted small mb-4 mb-lg-0 col-black"> Sertifikat elektronik dijamin oleh<br>
                <img src="{{asset('images/logo_bsre.png')}}" height="50">
            </p>
        </div>
        <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
            <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
            <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
            <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-twitter-square"></i></a>
        </div>
    </div>
</div>
@endsection

<!-- ============== MODAL DIALOGUE ==================== -->
<div class="modal fade" id="detail-sppt" tabindex="-1" role="dialog" style="overflow-y: auto">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">Detail SPPT
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <td width="140">Nomor Objek Pajak</td>
                        <td id="det_nop"></td>
                    </tr>
                    <tr>
                        <td>Tahun Pajak</td>
                        <td id="det_thn_pajak"></td>
                    </tr>
                    <tr>
                        <td>Luas Bumi</td>
                        <td id="det_luas_bumi"></td>
                    </tr>
                    <tr>
                        <td>Luas Bangunan</td>
                        <td id="det_luas_bangunan"></td>
                    </tr>
                    <tr>
                        <td>NJOP Bumi</td>
                        <td id="det_njop_bumi"></td>
                    </tr>
                    <tr>
                        <td>NJOP Bangunan</td>
                        <td id="det_njop_bangunan"></td>
                    </tr>
                    <tr>
                        <td>Luas Bumi Beban</td>
                        <td id="det_luas_bumi_beban"></td>
                    </tr>
                    <tr>
                        <td>Luas Bangunan Beban</td>
                        <td id="det_luas_bangun_beban"></td>
                    </tr>
                    <tr>
                        <td>NJOP Bumi Beban</td>
                        <td id="det_njop_bumi_beban"></td>
                    </tr>
                    <tr>
                        <td>NJOP Bangunan Beban</td>
                        <td id="det_njop_bangun_beban"></td>
                    </tr>
                    <tr>
                        <td>NJOP</td>
                        <td id="det_njop"></td>
                    </tr>
                    <tr>
                        <td>NJOPTKP</td>
                        <td id="det_njoptkp"></td>
                    </tr>
                    {{-- <tr>
                        <td>Tarif</td>
                        <td id="det_tarif"></td>
                    </tr> --}}
                    <tr>
                        <td>PBB Terhutang</td>
                        <td id="det_terhutang"></td>
                    </tr>
                    <tr>
                        <td>PBB Yang Harus Dibayar</td>
                        <td id="det_harus_dibayar"></td>
                    </tr>
                    <tr>
                        <td>Tanggal Jatuh Tempo</td>
                        <td id="det_jatuh_tempo"></td>
                    </tr>
                </table>
                <a id="qris-pembayaran" href="" target="_blank"><button type="button" class="btn btn-info" style="margin: 0 auto; display: block"><em>Download QR Pembayaran&nbsp;&nbsp;&nbsp;</em><i class="fas fa-download"></i></button></a>
            </div>
        </div>
    </div>
</div>

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
               Please Wait... <br>
                Loading Data...
            </div>
        </div>
    </div>
</div>

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Sweetalert Css -->
<link href="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" />

<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb')}}/plugins/jquery-validation/localization/messages_id.js"></script>
<!-- SweetAlert Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>
<style type="text/css">
    body
    {
        position: relative;
        margin: 0;
        padding-bottom: 165px;
        min-height: 100vh;
    }
    #footer-register {
        background: white;
        padding: 15px;
        font-size: 18px;
        line-height: 1;
        position: absolute;
        bottom: 0;
    }
</style>
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>

<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script type="text/javascript">
    // window.scrollTo(0,document.body.scrollHeight);
    if($('#pelayanan-table')[0]) $('#pelayanan-table')[0].scrollIntoView({ behavior: 'smooth' });
    $('#nik').inputmask('9999999999999999', { placeholder: '________________', removeMaskOnSubmit: true });
    $('#nop').inputmask('99.99.999.999.999-9999.9', { placeholder: '__________________', removeMaskOnSubmit: true });
    $('#cek_nop').validate({
        rules: {
            'nop': {
                required: true
            },
            'nik': {
                required: true,
                exactlength: 16
            }
        },
        highlight: function (input) {
            console.log(input);
            $(input).parents('.form-line').addClass('error');
        },
        unhighlight: function (input) {
            $(input).parents('.form-line').removeClass('error');
        },
        errorPlacement: function (error, element) {
            $(element).parents('.input-group').append(error);
            $(element).parents('.form-group').append(error);
        }
    });
    $("#register_wp").submit(function() {
        $("#nop").unmask();
    });

    function cek_detail_sppt(nop_thnpajak) {
        let nop = nop_thnpajak.split(';')[0];
        let thn_pajak = nop_thnpajak.split(';')[1];

        $('#modal-loader').modal({backdrop: true});

        $.get("{{url('/esppt/get_sppt_detail')}}" +'/' +nop +'/' +thn_pajak)
            .then(data => {
                $('#modal-loader').modal('hide');

                $('#det_nop').text(nop);
                $('#det_thn_pajak').text(thn_pajak);
                $('#det_luas_bumi').text(data.luas_bumi_sppt);
                $('#det_luas_bangunan').text(data.luas_bng_sppt);
                $('#det_njop_bumi').text(parseInt(data.njop_bumi_sppt || '0').toLocaleString());
                $('#det_njop_bangunan').text(parseInt(data.njop_bng_sppt || '0').toLocaleString());
                $('#det_luas_bumi_beban').text(parseInt(data.luas_bumi_beban_sppt || '0').toLocaleString());
                $('#det_luas_bangun_beban').text(parseInt(data.luas_bng_beban || '0').toLocaleString());
                $('#det_njop_bumi_beban').text(parseInt(data.njop_bumi_beban || '0').toLocaleString());
                $('#det_njop_bangun_beban').text(parseInt(data.njop_bng_beban_sppt || '0').toLocaleString());
                $('#det_njop').text(parseInt(data.njop_sppt || '0').toLocaleString());
                $('#det_njoptkp').text(parseInt(data.njoptkp_sppt || '0').toLocaleString());
                // $('#det_tarif').text((parseFloat('0' +data.tarif)) +' %');
                $('#det_terhutang').text(parseInt(data.pbb_terhutang_sppt || '0').toLocaleString());
                $('#det_harus_dibayar').text(parseInt(data.pbb_yg_harus_dibayar_sppt || '0').toLocaleString());
                $('#det_jatuh_tempo').text(moment(data.tgl_jatuh_tempo_sppt.date).format('DD MMM YYYY'));

                if(data.isQrisAllowed) {
                    $('a#qris-pembayaran').attr('href', data.urlQris);
                    $('a#qris-pembayaran').show();
                } else {
                    $('a#qris-pembayaran').attr('href', '');
                    $('a#qris-pembayaran').hide();
                }

                $('#detail-sppt').modal('show');
            })
            .fail(err => {
                $('#modal-loader').modal('hide');
                swal("Oops", `Gagal mengambil data jenis layanan: `, 'error');
            });

    }
</script>
@endpush
