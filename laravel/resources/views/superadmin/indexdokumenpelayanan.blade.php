@extends('layouts.homebsbpetugas')
@section('title', 'Referensi Template Dokumen Pelayanan')

@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    List Template Dokumen Pelayanan
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                    	<label class="form-label" for="user-group">Template Dokumen Pelayanan</label>
                    </div>
                    <a href="{{ url('superadmin/dokumenpelayanan/create') }}" class="btn btn-info waves-effect pull-right m-r-30"> Tambah </a>
                </div>
                <div class="row clearfix m-b-30">
                    <div class="col-md-4">
                        <select name="id_jns_pajak" id="id_jns_pajak" class="form-control" onchange="handleChangePajak()">
                            <option value="" selected disabled>-- PILIH JENIS PAJAK --</option>
                            @foreach($pajak as $value)
                                <option value="{{$value->id_jenis_pajak}}">
                                    {{$value->nama_pajak}}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="id_jns_pelayanan" id="id_jns_pelayanan" class="form-control" onchange="handleChangePelayanan()">
                        </select>
                    </div>

                    <div class="col-md-4">
                        <select name="id_jns_pelayanan_det" id="id_jns_pelayanan_det" class="form-control" onchange="handleChangeDetail()">
                        </select>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover table-responsive dataTable" id="user-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Lampiran Dokumen</th>
                                <th>Urutan</th>
                                <th>Nama Sub Detail</th>
                                <th>Optional</th>
                                <th style="width: 80px">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">

    let id_jns_pajak;
    let id_jns_pelayanan;
    let id_jns_pelayanan_det;
    let table = $('#user-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax: {
            url: "{{url('get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
                d.id_jns_pelayanan_det = id_jns_pelayanan_det;
            }
        },
        columns: [{
                data: "no",
                searchable: false,
                orderable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: "lampiran_dokumen" },
            { data: "urut_dokumen" },
            { data: "nm_sub_detail" },
            { data: "ket_optional" },
            {
                data: "action",
                searchable: false,
                orderable: false
            }
        ]
    });

    const handleChangePajak = () => {
        let id = $('#id_jns_pajak').find(":selected").val();
        id_jns_pajak = id;
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getPelayanan')}}"
        })
        .done(function(res) {
            $("#id_jns_pelayanan").empty();
            $("#id_jns_pelayanan_det").empty().selectpicker('refresh');
            $("#id_jns_pelayanan").append($("<option />").val("").text("--- PILIH ---"))
            res.map((item) => {
                $("#id_jns_pelayanan").append($("<option />").val(item.id_jns_pelayanan).text(item.nama))
            })
            $("#id_jns_pelayanan").selectpicker('refresh');

        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }

    const handleChangePelayanan = () => {
        let id = $('#id_jns_pelayanan').find(":selected").val();
        id_jns_pelayanan = id;
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getDetail')}}"
        })
        .done(function(res) {
            $("#id_jns_pelayanan_det").empty();
            $("#id_jns_pelayanan_det").append($("<option />").val("").text("--- PILIH ---"))
            let sid;
            res.map((item) => {
                var str = "" + 1
                var pad = "000"
                var ans = pad.substring(0, pad.length - item.id_jns_pelayanan.length) + item.id_jns_pelayanan + '0' + item.urut_detail_pelayanan
                console.log(sid);
                $("#id_jns_pelayanan_det").append($("<option />").val(ans).text(`${item.nm_pelayanan_detail}`))
            })
            $("#id_jns_pelayanan_det").selectpicker('refresh');
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }

    const handleChangeDetail = () => {
        let id = $('#id_jns_pelayanan_det').find(":selected").val();
        id_jns_pelayanan_det = id;
        if(id_jns_pelayanan_det) {
            table.ajax.url("{{url('superadmin/get_dtdokumenpelayanan')}}/").load();
        }
    }

    function hapus(id){
        swal({
            title: "Delete Berkas.",
            text: "Apakah anda yakin menghapus nya?",
            showCancelButton: true,
            closeOnConfirm: false,
            buttons: true,
            type: "warning",
            showLoaderOnConfirm: true,
        }, function(inputValue) {
            if (inputValue === false) return false;
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    id: id,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('superadmin/dokumenpelayanan/delete')}}"
            })
            .done(function(res) {
                swal({
                    title: res.title,
                    text: res.text,
                    type: res.type,
                }, function() {
                    window.location.replace("{{url('superadmin/dokumenpelayanan')}}/");
                })
            })
            .error(function(res) {
                swal("Oops", "Gagal terkoneksi dengan server!", "error");
            });
        });
    }

    function detail(id) {
        // $('#waitingState-' + id).hide();
        // $('#loadingState-' + id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/user/detail')}}",
            success: function(data) {
                $('#userid').html(data.userid);
                $('#grupid').html(data.grupid);
                $('#nama').html(data.nama);
                $('#alamatemail').html(data.alamatemail);

                $('#jeniswp').html(data.npwp == 1 ? 'Pribadi' : "Badan" );
                $('#npwplabel').html(data.npwp == 1 ? "NIK" : "NPWP Pusat");
                $('#nik_npwp').html(data.nik_npwp_nokehakiman);
                $('#npwp').html(data.npwp);
                $('#no_id').html(data.no_id);
                $('#no_sk').html(data.no_sk);
                $('#alamat_kantor').html(data.alamat_kantor);
                $('#wilayah_tugas').html(data.wilayah_tugas);
                $('#nama').html(data.nama);
                $('#nama_bpn').html(data.nama_bpn);
                $('#alamat').html(data.alamat);
                $('#rt').html(data.rt);
                $('#rw').html(data.rw);
                $('#kdpos').html(data.kdpos);
                $('#alamatemail').html(data.alamatemail);
                $('#tglregistrasi').html(data.tglregistrasi);
                $('#tglaktivasi').html(data.tglaktivasi);
                $('#nohp').html(data.nohp);
                $('#kelurahan').html(data.kelurahan);
                $('#kecamatan').html(data.kecamatan);
                $('#kabkot').html(data.kabkot);
                $('#provinsi').html(data.provinsi);
                $('#aktif').html(data.aktif);
                $('#srcfoto').attr('src', @json(asset('images/no-image.jpg')));
                if(data.srcfoto) {
                    $('#srcfoto').attr('src', data.srcfoto);
                }
                $('#detail').modal('show');
                // $('#waitingState-' + id).show();
                // $('#loadingState-' + id).hide();
            },
            error: function(data) {
                console.log(data);
            }
        });
    }
</script>
@endpush
