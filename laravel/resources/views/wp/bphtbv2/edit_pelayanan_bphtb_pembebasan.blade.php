@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-20">Formulir Tambah Permohonan Pelayanan</h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;">BADAN PENDAPATAN DAERAH PROVINSI DKI JAKARTA</span>
                </h3>
                <h4 style="text-align: center;">Nomor Pelayanan : {{ $nopel }}
                    <span style="text-align: center; font-size: 18px; margin-top: 10px; display: inline-block;" name="no_pelayanan" id="no_pelayanan"></span>
                
                </h4>
                <hr>

                <form action="{{url('wp/pelayanan/edit_pelayanan/pembebasan')}}" method="post" enctype="multipart/form-data" id="form-pelayanan">
                    @csrf
                    <div>
  
                        <input type="number" id="id_npwpd" name="id_npwpd" hidden="true" readonly>
                        <input type="number" id="id_nopd" name="id_nopd" hidden="true" readonly>
                        <input type="number" id="nopel" name="nopel" hidden="true" readonly>
                        <input type="number" id="id_pelayanan" name="id_pelayanan" hidden="true" readonly>
                        <input type="number" id="id_pelayanan_detail" name="id_pelayanan_detail" hidden="true" readonly>


                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Tanggal Pelayanan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="date" class="form-control" id="tgl_pelayanan" name="tgl_pelayanan" value="{{ $tmp_reg->tgl_pelayanan }}" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jenis Pajak <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <select class="form-control" name="id_jenis_pajak" id="id_jenis_pajak">
                                    <option selected value="11">BEA PEROLEHAN HAK ATAS TANAH DAN BANGUNAN</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jenis Pelayanan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <select class="form-control" name="id_jenis_pelayanan" id="id_jenis_pelayanan">
                                    <option selected value="11018">PENGENAAN</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jenis Sub Pelayanan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <select class="form-control" name="id_jenis_pelayanan_det" id="id_jenis_pelayanan_det">
                                    <option selected value="1101800">PENGENAAN 0% (PERGUB 126 TAHUN 2017)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jenis Permohonan</label>
                            </div>
                            <div class="col-md-8">
                                <select class="form-control" name="jenis_permohonan" id="jenis_permohonan">
                                    <option selected value="14003001">INDIVIDU</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Tanggal Permohonan <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="date" class="form-control" id="tgl_permohonan" name="tgl_permohonan" value="{{ $tmp_reg->tgl_surat_permohonan }}" readonly>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">No.Surat Permohonan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="no_surat" name="no_surat" value="{{ $tmp_reg->no_surat_permohonan }}" readonly>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Keterangan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="keterangan" rows="4" name="keterangan" value="{{ $tmp_reg->keterangan }}" readonly></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Catatan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="catatan" rows="4" name="catatan" readonly><?php echo htmlspecialchars($tmp_reg->catatan_pelayanan); ?></textarea>
                            </div>
                        </div>
                        <hr>
                    </div>

                    <div>
                        <h4>Subjek Pajak :</h4>
                        <br>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik">NIK <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="cek_nik_wp" name="cek_nik_wp" onKeyPress="return isNumberKey(event);" required readonly>
                                <img src="{{asset('images/loads.gif')}}" id="loadnik_wp" style="display: none;">
                            </div>
                            <!-- {{-- <div class="col-sm-4">
                                <div class="form-group">
                                    <button class="btn btn-primary waves-effect" type="button" onclick="checkIdentitasWP('cek_nik_wp');">CARI</button>
                                </div>
                            </div> --}} -->
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nama</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nama_subjek" name="nama_subjek" readonly>
                            </div>
                        </div>
    
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Alamat</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="alamat_subjek" rows="4" name="alamat_subjek" readonly></textarea>
                            </div>
                        </div>
                        <hr>
                    </div>

                    <div>
                        <h4>Objek Pajak :</h4>
                        <br>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik">NOP PBB <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="cek_no_pbb" name="cek_no_pbb" onKeyPress="return isNumberKey(event);" required readonly>
                                <img src="{{asset('images/loads.gif')}}" id="loadno_pbb" style="display: none;">
                            </div>
                            {{-- <div class="col-sm-4">
                                <div class="form-group">
                                    <button class="btn btn-primary waves-effect" type="button" onclick="checkObjectPajak('cek_no_pbb');">CARI</button>
                                </div>
                            </div> --}}
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Nama</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nama_objek" name="nama_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kawasan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kawasan_object" name="kawasan_object" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Jalan</label>
                            </div>
                            <div class="col-md-8">
                                <textarea class="form-control" id="jalan_objek" rows="2" name="jalan_objek" readonly></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for=""></label>
                            </div>
                            <div class="row">
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">Blok/No</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="blok_objek" name="blok_objek" readonly>
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RT</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rt_objek" name="rt_objek" readonly>
                                </div>
                                <div class="col-md-1" style="text-align: right;">
                                    <label for="">RW</label>
                                </div>
                                <div class="col-md-1">
                                    <input type="text" class="form-control" id="rw_objek" name="rw_objek" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kota</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kota_objek" rows="2" name="kota_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kecamatan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kecamatan_objek" rows="2" name="kecamatan_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">Kelurahan</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="kelurahan_objek" rows="2" name="kelurahan_objek" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label for="">NOPD</label>
                            </div>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="nopd_objek" rows="2" name="nopd_objek" readonly>
                            </div>
                        </div>
                    </div>
                    <hr>
                    
                    @if(empty($data_tmp->nik_ppat) || empty($data_tmp->npwp_ppat) || empty($data_tmp->nama_ppat))
                    <div>
                        <h4>PPAT :</h4>
                        <br>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik_ppat">NIK PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nik_ppat" id="nik_ppat"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label npwp_ppat">NPWP PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="npwp_ppat" id="npwp_ppat"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nama_ppat">Nama PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nama_ppat" id="nama_ppat"
                                    required>
                            </div>
                        </div>
                    </div>
                    
                    <hr>

                    @elseif($data_tmp->nik_ppat != null || $data_tmp->npwp_ppat != null || $data_tmp->nama_ppat != null)
                    <div>
                        <h4>PPAT :</h4>
                        <br>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nik_ppat">NIK PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nik_ppat" id="nik_ppat" value="{{ $data_tmp->nik_ppat }}"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label npwp_ppat">NPWP PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="npwp_ppat" id="npwp_ppat" value="{{ $data_tmp->npwp_ppat }}"
                                onKeyPress="return isNumberKey(event);" onpaste="validateNumberInput(this)" maxlength=16 readonly required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-2">
                                <label class="form-label nama_ppat">Nama PPAT <span class="col-red">*</span></label>
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control" name="nama_ppat" id="nama_ppat" value="{{ $data_tmp->nama_ppat }}"
                                    readonly required>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    @endif
                    <a href="/wp/pelayanan" class="btn btn-lg bg-red waves-effect">Kembali</a>
                    <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="Simpan">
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
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Mengunggah Dokumen dan Menyimpan Data..
            </div>
        </div>
    </div>
</div>

<!-- Alert Hack -->
<div class="modal fade" id="modal-alert" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/warning.png')}}"><br>
                <h3>Perhatian!</h3>
                <p>"Kolom bertanda (<span class="col-red">*</span>) harus diisi!"</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush


@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script>

$('#nikpemohon').inputmask('9999999999999999');
$('#npwppemohon').inputmask('99.999.999.9-999.999', { placeholder: '__.___.___._-___.___' });

   
$(document).ready(function() {
    document.getElementById('tgl_pelayanan').value = moment().format('YYYY-MM-DD');
    document.getElementById('tgl_permohonan').value = moment().format('YYYY-MM-DD');
    $('#cek_no_pbb').val("{{ $data_tmp->nop_pbb }}");
    $('#cek_nik_wp').val("{{ $data_tmp->npwpd_new }}");
    $('#nama_subjek').val("{{ $data_tmp->nama }}");
    $('#nama_objek').val("{{ $data_tmp->nama_op }}");
    $('#alamat_subjek').val("{{ str_replace("\r\n", "", $data_tmp->alamat) }}");
    $('#jalan_objek').val("{{ $data_tmp->jalan }}");
    $('#kawasan_object').val("{{ $data_tmp->kawasan }}");
    $('#blok_objek').val("{{ $data_tmp->blok_no }}");
    $('#rt_objek').val("{{ $data_tmp->rt }}");
    $('#rw_objek').val("{{ $data_tmp->rw }}");
    $('#kota_objek').val("{{ $data_tmp->kota }}");
    $('#kecamatan_objek').val("{{ $data_tmp->kecamatan }}");
    $('#kelurahan_objek').val("{{ $data_tmp->kelurahan }}");
    $('#nopd_objek').val("{{ $data_tmp->nopd }}")
    //hidden data
    $('#id_npwpd').val("{{ $data_tmp->id_npwpd }}")
    $('#nopel').val("{{ $nopel }}")
    $('#id_nopd').val("{{ $data_tmp->id_nopd }}")
    $('#id_pelayanan').val("{{ $tmp_reg->id_pelayanan }}")
    $('#id_pelayanan_detail').val("{{ $tmp_reg_detail->id_pelayanan_detail }}")

    //exist data
    $('#keterangan').val("{{ $tmp_reg->keterangan }}")
})

//allow number only
function isNumberKey(evt)
{
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
    return false;

    return true;
}

function validateNumberInput(input) {
    var pastedValue = event.clipboardData.getData('Text');
    if (isNaN(pastedValue)) {
        event.preventDefault();
    }
}

</script>
@endpush
