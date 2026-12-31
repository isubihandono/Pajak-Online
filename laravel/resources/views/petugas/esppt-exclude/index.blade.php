@extends('layouts.homebsbpetugas')
@section('title', 'Pelayanan ESPPT yang di kecualikan')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <div class="row">
                    <div class="col-md-6">
                        <h2>List Esppt yang di kecualikan</h2>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url('/petugas/template-exclude-esppt') }}" style="display: {{ $ableToCreate ? '' : 'none'}}">
                            <button class="btn btn-warning waves-effect pull-right m-r-30" > Download template tambah massal</button>
                        </a>
                    </div>
                </div>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">
                            <button class="btn btn-info waves-effect pull-right m-r-30" data-toggle="modal" data-target="#createModal"> Tambah Pengecualian</button>
                        </label>
                    </div>
                    <div class="col-md-6" style="display: {{ $ableToCreate ? '' : 'none'}}">
                        <form action="{{ url('/petugas/mass-exclude-esppt') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" name="file" required class="form-control pull-right">
                                </div>
                                <div class="col-md-6">
                                    <button class="btn btn-info waves-effect pull-right m-r-30" type="submit"> Tambah Massal</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="esppt-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>NOP</th>
                                <th>Tanggal Input</th>
                                <th>No. Surat</th>
                                <th>Keterangan</th>
                                <th>Tanggal Surat</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
</div>

<!-- DETAIL OBJECT -->
<div class="modal fade" id="detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL NOP</h4>
            </div>
            <div class="modal-body">
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th>NOP</th>
                            <td id="nop"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Input</th>
                            <td id="tgl_input"></td>
                        </tr>
                        <tr>
                            <th>No Surat</th>
                            <td id="no_surat"></td>
                        </tr>
                        <tr>
                            <th>Unit</th>
                            <td id="unit_id"></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td id="keterangan"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Surat</th>
                            <td id="tgl_surat"></td>
                        </tr>
                        <tr>
                            <th>NIP Penginput</th>
                            <td id="nip_input"></td>
                        </tr>
                    </table>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

{{-- CREATE --}}
<div class="modal fade" id="createModal" role="dialog" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="createModalLabel">Tambah Pengecualian</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ url('/petugas/exclude-esppt') }}" method="POST">
            @csrf
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <td>NOP <label style="color:red">*</label></td>
                        <td>
                          <input type="text" class="form-control" name="nop" id="nopinput" onchange="return checkNop()"
                          maxlength="20" onkeypress="return isNumberKey(event);" required>
                        </td>
                    </tr>
                    <tr id="noplabel" style=" display:none">
                        <td colspan="2">
                            <label style="color:red;" id="textnop">NOP yang anda cari tidak ditemukan</label>
                        </td>
                    </tr>
                    <tr>
                        <td>No Surat <label style="color:red">*</label></td>
                        <td>
                          <input type="text" class="form-control" name="no_surat" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Keterangan <label style="color:red">*</label></td>
                        <td><textarea name="keterangan" cols="45" rows="10" required></textarea></td>
                    </tr>
                    <tr>
                        <td>Tanggal Surat <label style="color:red">*</label></td>
                        <td>
                          <input type="text" class="form-control datepicker" name="tgl_surat" required>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="submit" disabled>Tambah data</button>
            </div>
        </form>
      </div>
    </div>
</div>


{{-- HAPUS --}}
<div class="modal fade" id="hapusModal" role="dialog" aria-labelledby="hapusModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="hapusModalLabel">Buka Pengecualian</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ url('petugas/open-exclude-esppt') }}" method="POST">
            @csrf
            <input type="hidden" class="form-control" name="nop_id" id="nop_id">
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <td>No Surat Hapus <label style="color:red">*</label></td>
                        <td>
                          <input type="text" class="form-control" name="no_surat_hapus" required>
                        </td>
                    </tr>
                    <tr>
                        <td>Tanggal Surat <label style="color:red">*</label></td>
                        <td>
                          <input type="text" class="form-control datepicker" name="tgl_surat_hapus" required>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="submit">Hapus data</button>
            </div>
        </form>
      </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('ext/select2/css/select2.min.css') }}">
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<script src="{{ asset('ext/select2/js/select2.full.min.js') }}"></script>
{{-- DATE PICKER --}}
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<script type="text/javascript">

    var esppt = $('#esppt-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: {
                _token: "{{csrf_token()}}"
            }
        },
        columns: [
            {
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            {
                data: "nop"
            },
            {
                data: "tgl_input"
            },
            {
                data: "no_surat"
            },
            {
                data: "keterangan"
            },
            {
                data: "tgl_surat"
            },
            {
                data: "action",
                searchable: true,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    $(document).ready(() => {
        esppt.ajax.url("{{url('petugas/get_dtexclude')}}/").load();
        $('.select2').select2();
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false,
            lang: 'id-ID'
        });

    })

    function isNumberKey(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;

        return true;
    }

    function detail(nop_id) {
        $.ajax({
            url: "{{url('petugas/exclude_detail')}}",
            type: 'POST',
            data: {
                nop_id: nop_id,
				_token : '{{ csrf_token() }}'
            }
        })
        .done(function(data) {
            console.log(data);
            $('#nop').html(data.nop);
            $('#tgl_input').html(data.tgl_input);
            $('#no_surat').html(data.no_surat);
            $('#unit_id').html(data.unit && data.unit.unitkerja);
            $('#keterangan').html(data.keterangan);
            $('#tgl_surat').html(data.tgl_surat);
            $('#nip_input').html(data.nip_input);

            $('#detail').modal('show');
        })
		.fail(function(data) {
            console.log(data);
        })
    }

    function checkNop() {
        let input = $('#nopinput').val();

        $.ajax({
            url: "{{url('/petugas/check_nop')}}",
            data: {_token: '{{ csrf_token() }}', nop:input},
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                console.log(res);
                $('#submit').prop("disabled", res.valid ? false : true);
                res.valid ? $('#noplabel').hide() : $('#noplabel').show()
                $('#textnop').html(res.message)
            },
            error: function(data) {
                $('#submit').prop("disabled", true);
                $('#noplabel').show()
            }
        });
    }

    function buka(nop) {
        $('#hapusModal').modal('show');
        $('#nop_id').val(nop);
    }
</script>
@endpush
