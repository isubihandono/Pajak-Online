@php
use App\Helpers\MyHelper;
@endphp
@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        @php
            if ($url == 'hotel') {
                $urlRef = 'PBJT JASA PERHOTELAN';
            } elseif ($url == 'restoran'){
                $urlRef = 'PBJT JASA MAKANAN/MINUMAN';
            } elseif ($url == 'hiburan'){
                $urlRef = 'PBJT JASA KESENIAN DAN HIBURAN';
            } elseif ($url == 'parkir'){
                $urlRef = 'PBJT JASA PARKIR';
            } else {
                $urlRef = $url;
            }
        @endphp

    <h1 class="font-24">SURAT SETORAN PAJAK DAERAH (SSPD) - {{ strtoupper($urlRef) }} </h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3> PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;"> Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110 </span>
                </h3>
                <form action=<?= url("/wp/{$url}/pembayaran/batch/submit") ?> method="post" id="form-bulking-pembayaran">
                    @csrf
                    <input type="hidden" name="jenispajakid" id="jenispajakid" value="{!! $kodejenispajakref !!}" readonly required>
                    <hr>
                    <h4>I. Metode Pembayaran :</h4>
                    <hr>
                        <table class="table table-bordered table-striped table-hover" id="table-metode-pembayaran">
                            <tr id="metode-pembayaran">
                                <th width="25%">Pilih Metode Pembayaran<span class="col-red">*</span></th>
                                <td id="carabayar">
                                    <div class="input-group">
                                        @foreach($carabayar as $cara)
                                            <input name="carabayar" type="radio" id="cara{{$cara->carabayarid}}" class="with-gap radio-col-blue" value="{{$cara->carabayarid}}" required onchange="checkBank(`{{$cara->carabayarid}}`, `{{$cara->deskripsi}}`);">
                                            <label for="cara{{$cara->carabayarid}}">{{$cara->deskripsi}}</label>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        </table>
                    <hr>
                    <h4>II. Daftar Objek Pajak :</h4>
                    <hr>
                    <div class="row clearfix">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover" id="objek-pajak-table" width="100%">
                                <thead>
                                    <th width="2%">No.</th>
                                    <th width="18%">Objek</th>
                                    <th width="10%">Tahun Pajak</th>
                                    <th width="5%">Masa Pajak</th>
                                    <th width="15%">Pokok</th>
                                    <th width="15%">Bunga</th>
                                    <th width="15%">Denda</th>
                                    <th width="15%">Kenaikan</th>
                                    <th width="5%">Jumlah</th>
                                    <th width="2%">#</th>
                                </thead>
                                <tbody>
                                    @if (!empty($objects))
                                        @foreach ($objects as $item)
                                            <tr width="2%" class="item-objek-{{ $loop->index }}">
                                                <td>
                                                    {{ $loop->index + 1 }}.
                                                </td>
                                                <td width="18%">
                                                    <span class="font-12" title="NOPD">[{!! $item->nop !!}]</span>
                                                    <br>
                                                    <span class="font-12 font-bold" title="Nama Objek Pajak">{!! $item->nama_op !!}</span>
                                                    <br>
                                                    <span class="text-light font-10" title="Alamat Objek">{!! $item->alamat_op !!}</span>
                                                    <input type="hidden" name="nopd[]" id="nopd-{{ $loop->index }}" value="{!! $item->nop !!}">
                                                </td>
                                                <td width="10%">
                                                    <select name="tahun_pajak[]" class="form-control tahun-pajak" data-item="{{ $loop->index }}" id="tahun-pajak-{{ $loop->index }}" style="z-index:1">
                                                        <option value selected>Tahun Pajak</option>
                                                            @for($date = '2014'; $date <= date('Y'); $date++)
                                                                <option value="{{ $date }}"> {{ $date }} </option>
                                                            @endfor
                                                    </select>
                                                </td>
                                                <td width="5%">
                                                    <select name="masa_pajak[]" class="form-control masa-pajak" data-item="{{ $loop->index }}" id="masa-pajak-{{ $loop->index }}" style="z-index:1">
                                                        <option value selected>Masa Pajak</option>
                                                        @foreach(bulan() as $key => $value)
                                                        <option value="{{$key}}">{{$value}}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td width="15%">
                                                    <input type="text" maxlength="11" class="form-control only-number perhitungan" data-item="{{ $loop->index }}" value="0" name="pokok[]" id="pokok-{{ $loop->index }}" style="width:100% !important;" >
                                                </td>
                                                <td width="15%">
                                                    <input type="text" maxlength="11" class="form-control only-number perhitungan" data-item="{{ $loop->index }}" value="0" name="bunga[]" id="bunga-{{ $loop->index }}" style="width:100% !important;">
                                                </td>
                                                <td width="15%">
                                                    <input type="text" maxlength="11" class="form-control only-number perhitungan" data-item="{{ $loop->index }}" value="0" name="denda[]" id="denda-{{ $loop->index }}" style="width:100% !important;">
                                                </td>
                                                <td width="15%">
                                                    <input type="text" maxlength="11" class="form-control only-number perhitungan" data-item="{{ $loop->index }}" value="0" name="sanksi[]" id="sanksi-{{ $loop->index }}" style="width:100% !important;">
                                                </td>
                                                <td width="5%">
                                                    <span class="font-10 font-bold jml-{{ $loop->index }}">0</span>
                                                </td>
                                                <td width="3%">
                                                    <a href="javascript:;" title="Hapus Item" onclick="removeItem(`{{ $loop->index }}`)" style="cursor:pointer"><i class="fa fa-times text-danger"></i></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end;">
                        <a href="/wp/{{$url}}" class="btn btn-danger waves-effect"> Kembali </a>
                        &nbsp;&nbsp;
                        <input class="btn btn-primary waves-effect" type="submit" name="submit" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    <!-- Loader Modal -->
    <div class="modal fade" id="modal-loader" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{ asset('images/loader.gif') }}"><br>
                    Mohon Menunggu.. <br>
                    Sedang Memproses Data..
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
<style type="text/css">
    h3 {
        text-align: center;
        font-size: 25px;
        padding-bottom: 50px;
    }
    h5 {
        font-size: 30px;
    }

    .only-number {
        text-align:right !important;
    }
</style>
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">

@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script src="{{ asset('js/bulking-kodebayar.js') }}"></script>
<script type="text/javascript">

    $(function() {

        var $validate_perpanjangan = $('#form-bulking-pembayaran').validate({
            ignore: [],
            highlight: function(input) {
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function(input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function(error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            invalidHandler: function(event, validator) {
                swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!",
                    "error");

                console.log(validator);
                console.log(event);

            },
            submitHandler: function(form, event) {
                event.preventDefault();
                console.log('ready submit');
                // console.log(valid_to_submit);

                var post_data = new FormData($('#form-bulking-pembayaran')[0]);


                $.ajax({
                    url: $('#form-bulking-pembayaran').attr("action"),
                    type: 'POST',
                    data: post_data,
                    processData: false,
                    contentType: false,
                    dataType: "JSON",
                    beforeSend: function() {
                        // block_page('Data sedang di proses . . ');
                        $('#modal-loader').modal({
                            backdrop: 'static',
                            keyboard: false
                        });
                    },
                    success: function(data) {
                        // console.log(data);
                        if (data.status == true) {
                            var zipData = atob(data.data);
                            var buffer = new ArrayBuffer(zipData.length);
                            var view = new Uint8Array(buffer);
                            for (var i = 0; i < zipData.length; i++) {
                                view[i] = zipData.charCodeAt(i);
                            }

                            var blob = new Blob([buffer], { type: 'application/zip' });

                            var url = window.URL.createObjectURL(blob);

                            var link = document.createElement('a');
                            link.href = url;
                            link.download = data.filename != null ? data.filename : 'folder.zip';
                            document.body.appendChild(link);
                            link.click();

                            window.location.href = "{{ url('wp/restoran') }}";
                        } else {
                            swal("Perhatian", data.message, "error");
                            $('#modal-loader').modal('hide');
                        }
                    },
                    error: function(data) {
                        $('#modal-loader').modal('hide');
                    },
                    complete: function() {
                        $('#modal-loader').modal('hide');
                    }
                });
            }
        });
        $('.perhitungan').on('keyup keypress blur change', function(e) {
            console.log($(this).data('item'));
            var idx = $(this).data('item');
            var pokok = $('#pokok-'+idx).val() == "" ? 0 : $('#pokok-'+idx).val();
            var denda = $('#denda-'+idx).val() == "" ? 0 : $('#denda-'+idx).val();
            var bunga = $('#bunga-'+idx).val() == "" ? 0 : $('#bunga-'+idx).val();
            var sanksi = $('#sanksi-'+idx).val() == "" ? 0 : $('#sanksi-'+idx).val();

            $('.jml-'+idx).html(parseFloat(parseFloat(pokok) + parseFloat(denda) + parseFloat(bunga) + parseFloat(sanksi)).toLocaleString('id'));
        });
    });

</script>
@endpush
