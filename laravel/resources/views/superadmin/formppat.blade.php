@extends('layouts.homebsbpetugas')

@section('content')
    <!-- Basic Examples -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">
                <div class="header">
                    <h2>
                        PPAT
                    </h2>
                </div>
                <div class="body">
                    <div class="row clearfix">
                        <div class="col-md-12">
                            @if (isset($data))
                                <form action="{{ url('superadmin/updateppat/' . $data->userid) }}" method="post">
                                @else
                                    <form action="{{ url('superadmin/storeppat') }}" method="post">
                            @endif
                            @csrf
                            <div class="col-sm-6">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nik"
                                            value="{{ isset($data) ? $data->nik : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">NIK</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="npwp"
                                            value="{{ isset($data) ? $data->npwp : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">NPWP</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_id"
                                            value="{{ isset($data) ? $data->no_id : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">No. ID</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">

                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_sk"
                                            value="{{ isset($data) ? $data->no_sk : '' }}">
                                        <label class="form-label">No. SK</label>
                                    </div>
                                </div>

                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat_kantor"
                                            value="{{ isset($data) ? $data->alamat_kantor : '' }}">
                                        <label class="form-label">Alamat Kantor</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="wilayah_tugas"
                                            value="{{ isset($data) ? $data->wilayah_tugas : '' }}">
                                        <label class="form-label">Wilayah Tugas</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama"
                                            value="{{ isset($data) ? $data->nama : '' }}">
                                        <label class="form-label">Nama PPAT</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama_bpn"
                                            value="{{ isset($data) ? $data->nama_bpn : '' }}">
                                        <label class="form-label">Nama BPN</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamat"
                                            value="{{ isset($data) ? $data->alamat : '' }}">
                                        <label class="form-label">Alamat</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rt"
                                            value="{{ isset($data) ? $data->rt : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">RT</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="rw"
                                            value="{{ isset($data) ? $data->rw : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">RW</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kdpos" maxlength="5"
                                            value="{{ isset($data) ? $data->kdpos : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">Kode Pos</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kelurahan"
                                            value="{{ isset($data) ? $data->kelurahan : '' }}">
                                        <label class="form-label">Kelurahan</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kecamatan"
                                            value="{{ isset($data) ? $data->kecamatan : '' }}">
                                        <label class="form-label">Kecamatan</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="kabkot"
                                            value="{{ isset($data) ? $data->kabkot : '' }}">
                                        <label class="form-label">Kabupaten/ Kota</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="provinsi"
                                            value="{{ isset($data) ? $data->provinsi : '' }}">
                                        <label class="form-label">Provinsi</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="alamatemail"
                                            value="{{ isset($data) ? $data->alamatemail : '' }}">
                                        <label class="form-label">Alamat Email</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="password" class="form-control" name="password">
                                        <label class="form-label">Password</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nohp"
                                            value="{{ isset($data) ? $data->nohp : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">No Hp</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="telp"
                                            value="{{ isset($data) ? $data->telp : '' }}"
                                            onkeypress="return isNumberKey(event);">
                                        <label class="form-label">Telp</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="tglaktivasi"
                                            value="{{ isset($data) ? $data->tglaktivasi : '' }}" readonly>
                                        <label class="form-label">Tanggal Aktivasi</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xs-3">
                                <?php
                                $src = asset('images/no-image.jpg');
                                ?>
                                @if (isset($data) && ($data->srcfoto != null))
                                    <?php $src = $href = url('images/WP/' . auth()->user()->nik_npwp_nokehakiman . 'depepe/' . $data->srcfoto); ?>
                                @endif
                                <img src="{{ $src }}" class="img-responsive thumbnail" id="display-image"
                                    style="max-width: 80%; max-height: 80px; cursor: pointer;"
                                    onclick="upload_dokumen();">
                                <input type="file" name="srcfoto" id="srcfoto" style="display: none;"
                                    accept="image/*;capture=camera" />
                            </div>
                            <?php
                            $selectedAktif = isset($data) ? ($data->aktif != 1 ? 'selected' : '') : '';
                            ?>
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="aktif" class="form-control show-tick">
                                            <option value="1" selected>Aktif</option>
                                            <option value="0" {{ $selectedAktif }}>Tidak Aktif</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="submit" value="Submit" class="btn btn-primary waves-effect">
                                <input type="reset" value="Reset" class="btn btn-warning waves-effect">
                                <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect"> Kembali </a>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============== MODAL DIALOGUE ==================== -->
@endsection

@push('style')
    <!-- JQuery DataTable Css -->
    <link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
        rel="stylesheet">
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- DateTime Picker -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
@endpush

@push('script')
    <!-- Jquery DataTable Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}">
    </script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>

    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <!-- DateTime Picker -->
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>

    <script type="text/javascript">
        function isNumberKey(evt) {
            var charCode = (evt.which) ? evt.which : evt.keyCode
            if (charCode > 31 && (charCode < 48 || charCode > 57))
                return false;

            return true;
        }

        $('.datetime').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD HH:mm:ss',
            clearButton: true,
            weekStart: 1
        });

        function upload_dokumen() {
            $("#srcfoto").trigger("click");
            $("#srcfoto").change(function() {
                readURL(this)
            })
        }

        function readURL(input, id) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    filename = $('#srcfoto').val();
                    var parts = filename.split('.');
                    var ext = parts[parts.length - 1];
                    if (!isImage(ext)) {
                        alert('file yang di input tidak betul.')
                        $('#srcfoto').val('');
                        $('#display-image').attr('src', "{{ asset('images/no-image.jpg') }}");
                    } else {
                        if (input.files[0].size > 3145728) {
                            swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                        } else {
                            $('#display-image').attr('src', e.target.result);
                            filename = $('#srcfoto' + id).val();
                            $('#filename').html(filename);
                        }
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function isImage(ext) {
            switch (ext.toLowerCase()) {
                case 'jpg':
                case 'jpeg':
                    // case 'gif':
                    // case 'bmp':
                case 'png':
                case 'pdf':
                case 'xls':
                case 'xlsx':
                    //etc
                    return true;
            }
            return false;
        }
    </script>
@endpush
