@extends('layouts.homebsbpetugas')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 col-white m-b-10">
            <h1 class="font-24"> Tanda Tangan Elektronik</h1>
            <span class="font-15"> Cetak Massal ESPPT</span>
        </div>
    </div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist">
                    <li @if(!request()->get('tahun') && !request()->get('kelurahan') && !request()->get('nop')) class="active" @endif><a href="#cetak-massal" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Cetak Massal</a></li>
                    <li @if(request()->get('tahun') || request()->get('kelurahan') || request()->get('nop')) class="active" @endif><a  href="#history" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;History</a></li>
                    {{-- <li><a href="#kewajiban" data-toggle="tab" class="col-blue"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;Pelaporan</a></li>
                    <li><a href="#pelayanan" data-toggle="tab" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li> --}}
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" @if(!request()->get('tahun')  && !request()->get('kelurahan') && !request()->get('nop')) class="tab-pane fade in active" @else class="tab-pane fade in" @endif id="cetak-massal">
                        @include('common.errors')
                        <div class="table-responsive">
                            <table width="100%" class="table table-bordered table-striped table-hover dataTable" id="sppt-list-table">
                                <thead>
                                    <tr>
                                        <th style="width: 65px; padding: 10px 0 0 6px;">
                                            <div class="checkbox">
                                                <label>
                                                    <input name="select_all" value="1" id="select-all" type="checkbox" class="filled-in chk-col-blue" />
                                                    <label for="select-all"></label>
                                                </label>
                                            </div>
                                        </th>
                                        <th width="20">No</th>
                                        <th>Kelurahan</th>
                                        <th>Tarif</th>
                                        <th>Total ESPPT</th>
                                        <th>Berhasil</th>
                                        <th>Gagal</th>
                                        <th>Versi Cetakan</th>
                                        <th>Cek Gagal ESPPT</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                        <form method="post" action="{{url('petugas/tte/massal')}}" id="create-ttdsk" enctype="multipart/form-data">

                            @csrf
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" name="disclaimer" id="esignable" class="filled-in chk-col-green">
                                    <label for="esignable">
                                        <b></b>
                                        <em><ol>
                                            <li>
                                                Sistem Tanda Tangan Elektronik - Masal adalah Sistem untuk melakukan tanda tangan elektronik secara Online pada Sistem Pajak Online Petugas.
                                            </li>
                                            <li>
                                                Sistem akan secara otomatis menandatangani seluruh SPPT pada Keluarahan dan Tarif yang anda pilih.
                                            </li>
                                            <li>
                                                Dengan Menggunakan Sistem ini anda telah Menyetujui untuk menandatangani SPPT PBB secara elektronik  pada Kelurahan dan tarif yang pilih diatas.
                                            </li>
                                            <li>
                                                dokument Elektronik SPPT yang telah ditanda tangan merupakan dokument elektronik yang sah dan dapat dipertanggungjawabkan, serta menjadi tanggung jawab dari penanda tangan.
                                            </li>
                                            </ol>
                                        </em>
                                    </label>
                                </label>
                              </div>
                            <hr>
                            <div class="row clearfix">
                                <div class="col-xs-12">
                                    <button type="submit" id="submit-btn" disabled class="btn btn-lg btn-primary waves-effect pull-right" value="submit">Cetak Massal</button>
                                    <button type="submit" id="retry-btn" disabled class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px">Retry Cetak Massal</button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div role="tabpanel" @if(request()->get('tahun') || request()->get('kelurahan') || request()->get('nop')) class="tab-pane fade in active" @else class="tab-pane fade in" @endif id="history">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12 m-b-0">
                                        <h4>Filter Berdasarkan</h4><hr>
                                    </div>
                                    <form id="form-history-tte">
                                        <div class="col-md-3 m-b-0">
                                            <label class="form-label">Tahun</label>
                                            <div class="input-group">
                                                <select name="tahun" id="tahun" class="form-control show-tick">
                                                    <option value="">Pilih Tahun</option>
                                                    @for($r=2019;$r<=date('Y');$r++ )
                                                        <option @if(request()->get('tahun')==$r) selected @endif  value="{{ $r }}">{{ $r }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-3 m-b-0">
                                            <label class="form-label">Kelurahan</label>
                                            <div class="input-group">
                                                <select  name="kelurahan" id="kelurahan" class="show-tick" style="width: auto !important">
                                                    <option value="">Pilih Kelurahan</option>
                                                    @foreach ($kelurahan as $kel)
                                                    <option value="{{ $kel->kd_kelurahan }}">{{ $kel->nm_kelurahan }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3 m-b-0">
                                            @php $nop=str_replace('+','',request()->get('nop'));@endphp
                                            <label class="form-label">NOP</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="nop" id="nop" placeholder="NOP" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary waves-effect pull-right">Submit Filter</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="history-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>Tahun Pajak</th>
                                                <th>Kelurahan</th>
                                                <th>Tarif</th>
                                                <th>Versi Cetakan</th>
                                                <th>NOP</th>
                                                <th>File</th>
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
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/material-components-web/4.0.0/material-components-web.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/1.10.22/css/dataTables.material.min.css" rel="stylesheet"> -->

<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet" />


@endpush

@push('script')
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- <script src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.22/js/dataTables.material.min.js"></script> -->
<!-- Moment Plugin Js -->
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Custom JS -->

<script type="text/javascript">
    $( document ).ready(function() {
        const historyTable =  $('#history-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            pagingType: 'numbers',
            pageLength: 10,
            responsive: true,
            order: [],
            searching: false,
            "language": {
               "lengthMenu": "_MENU_ data per halaman",
               "zeroRecords": "Tidak ada data",
               "info": "Halaman ke _PAGE_ dari _PAGES_",
               "infoEmpty": "Tidak ada data",
               "search": "Pencarian:",
               "paginate": {
                   "previous": "Sebelumnya",
                   "next": "Selanjutnya",
               },
           },
           ajax: {
                url: "{{url('petugas/tte/massal/history-data')}}",
                data: function (data) {
                    delete data.columns;
                    data.tahun = $("#tahun").val(),
                    data.kelurahan = $("#kelurahan").val(),
                    data.nop = $("#nop").val(),
                    data._token = "{{csrf_token()}}";
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $('.dataTables_processing').hide();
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
                    data: "thn_pajak",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "nm_kelurahan",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "tarif",
                    searchable: false,
                    orderable: false,
                    render: function (data, type, row) {
                        return data ? parseFloat(data) : '0';
                    }
                },
                {
                    data: "versi_cetakan",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "nop",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "url",
                    searchable: false,
                    orderable: false,
                    render: function (data) {
                        return `<a class="btn btn-primary" target="_blank" href="${data}">Download</a>`;
                    }
                }
            ]
        });

        $("#form-history-tte").on("submit", function(event){
            historyTable.ajax.reload();
            event.preventDefault();
        });
    });
</script>

<script type="text/javascript">
    $(function() {
        let table = $('#sppt-list-table').DataTable({
            // dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            dom: '<""l><"col-md-6"f><"col-md-12"rt><""i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            pagingType: 'numbers',
            pageLength: 10,
            info: false,
            processing: true,
            lengthChange: true,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            searching: false,
            "language": {
               "lengthMenu": "Menampilkan  _MENU_  Per Halaman",
               "zeroRecords": "Tidak ada data",
               "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
               "infoEmpty": "Tidak ada data",
               "search": "Pencarian:",
               "processing": "Memproses...",
           },
            ajax: {
                url: "{{url('petugas/tte/massal/data')}}",
                data: function (data) {
                    delete data.columns;
                    data._token = "{{csrf_token()}}";
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $('.dataTables_processing').hide();
                }
            },
            select: {
                style: 'os',
                selector: 'td:not(:last-child)'
            },
            createdRow: function(row, data, dataIndex){
                $(row).attr("id", "tblRow_" + data.kd_kelurahan + "_" + data.tarif);
            },
            columns: [
                {
                    data: null,
                    searchable: false,
                    orderable: false,
                    render: function ( data, type, row, meta ) {
                        if ( type === 'display' ) {
                            const disabled = row.status == "On Progress" ? "disabled='disabled'" : "";
                            // return '<input type="checkbox" class="form-check-input editor-active">';
                            return '<div class="checkbox"><label><input type="checkbox" name="id[]" id="dt-row-' + meta.row + '" class="editor-active filled-in chk-col-blue" value="' + meta.row + '" '+disabled+'><label for="dt-row-' + meta.row + '"></label></label></div>'
                        }
                        return data;
                    },
                    className: "dt-body-center"
                },
                {
                    data: "no",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: "nama_kel",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "tarif",
                    searchable: false,
                    orderable: false,
                    render: function (data, type, row) {
                        return data ? parseFloat(data) : '0';
                    }
                },
                {
                    data: "total",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "berhasil",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return data ? parseFloat(data) : 0;
                    }
                },
                {
                    data: "gagal",
                    searchable: false,
                    orderable: false,
                    render: function(data, type, row, meta) {
                        return data ? parseFloat(data) : 0;
                    }
                },
                {
                    data: "cetakan",
                    searchable: false,
                    orderable: false,
                    render: function (data, type, row) {
                        return data ? parseFloat(data) : 0;
                    }
                },
                {
                    data: "gagal",
                    searchable: false,
                    orderable: false,
                    render: function ( data, type, row, meta ) {
                        if ( type === 'display' ) {
                            return data ? '<div class="col-md-12"><button id="button-row-' + meta.row + '" class="cekGagalESPPT btn btn-primary waves-effect pull-right">Cek ESPPT Gagal</button></div>' : '';
                        }
                        return data;
                    },
                    className: "dt-body-center"
                },
                {
                    data: "status",
                    searchable: false,
                    orderable: false,
                },
            ]
        });


        $('body').on('click', '.cekGagalESPPT', function(){
            let id = $(this).attr("id").replace('button-row-', '')
            let data = table.rows(id).data()[0];
            $.ajax({
                    type: "GET",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        data: data
                    },
                    url: "{{ url('petugas/tte/massal/cekgagal') }}",
                    success: function(data) {
                        const dt = data.data
                        let htmlstr = ''
                        dt.forEach((val, idx) => {
                            htmlstr += '<tr>'
                            htmlstr += '<td>' +  (parseInt(idx) + 1) + '</td>'
                            htmlstr += '<td>' + val.reasons + '</td>'
                            htmlstr += '<td>' + val.total + '</td>'
                            htmlstr += '</tr>'
                        });
                        var swal_html = `<div class="panel" style="background:aliceblue;font-weight:bold"><div class="panel-heading panel-info text-center btn-info"> <b>Gagal Cetak ESPPT</b> </div> <div class="panel-body">
                            <div class='table-responsive'>
                                <table width='100%' class='swal-gagal-esppt-table table table-bordered table-striped table-hover dataTable' id='gagal-sppt-list-table' style="overflow-y:scroll">
                                    <thead>
                                        <tr>
                                            <th width='20' class="text-center">No</th>
                                            <th class="text-center">Gagal Cetak</th>
                                            <th class="text-center">Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    ` + htmlstr + `
                                    </tbody>
                                </table>
                            </div>
                        </div></div>`;
                        swal({title:"", html: true, text: swal_html, customClass: 'swal-gagal-esppt'});
                    },
                    error: function(dt) {
                        swal.showInputError("Koneksi Gagal! Silahkan coba lagi."); return false
                    }
            });
        });


        $('#select-all').on('click', function(){
            var rows = table.rows({ 'search': 'applied' }).nodes();
            $('input[type="checkbox"]', rows).prop('checked', this.checked);
        });

        $("form button[type=submit]").click(function() {
            $("button[type=submit]", $(this).parents("form")).removeAttr("clicked");
            $(this).attr("clicked", "true");
        });

        $('#sppt-list-table tbody').on('change', 'input[type="checkbox"]', function(){
            if (!this.checked){
                var el = $('#select-all').get(0);
                if (el && el.checked && ('indeterminate' in el)){
                    el.indeterminate = true;
                }
            }
        });

        $('#esignable').on('change', function(){
            if (this.checked){
                $('#submit-btn').prop("disabled", false);
                $('#retry-btn').prop("disabled", false);
            } else {
                $('#submit-btn').prop("disabled", true);
                $('#retry-btn').prop("disabled", true);
            }
        });

        $('#create-ttdsk').on('submit', function(e){
            var selected = $("button[type=submit][clicked=true]").attr("id");
            var form = this;
            var checkedItem = 0;

            table.$('input[type="checkbox"]').each(function(){
                if (this.checked){
                    checkedItem++;
                }
            });

            if (checkedItem == 0){
                swal({
                    title: 'Data belum dipilih',
                    text: "Silakan pilih data yang ingin dicetak",
                    icon: 'warning',
                    confirmButtonText: 'Oke'
                })
                e.preventDefault();
                return
            }

            swal({
                title: "Passphrase!",
                text: "Silakan masukkan Passphrase Anda:",
                type: "input",
                inputType: "password",
                showCancelButton: true,
                closeOnConfirm: false,
                confirmButtonText: "Submit!",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Passphrase"
            }, async function (inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Passphrase harus diisi");
                    return false
                }

                if (inputValue.length < 6) {
                    swal.showInputError("Minimum passphrase 6 karakter");
                    return false
                }

                let data = [];
                table.$('input[type="checkbox"]').each(function(){
                    if (this.checked){
                        checkedItem++;
                        data = [
                            ...data,
                            table.rows(this.value).data()[0]
                        ];
                    }
                });

                let res = await fetch("{{ url('petugas/tte/massal/verifypassword') }}", {
                    method: "POST",
                    headers: {
                        "content-type": "application/json"
                    },
                    body: JSON.stringify({
                        _token: "{{ csrf_token() }}",
                        passphrase: inputValue
                    })
                });

                if(res.ok === false) {
                    res = await res.text();

                    try {
                        res = JSON.parse(res);
                        swal.showInputError(res.message);
                        return false;
                    } catch(err) {
                        swal.showInputError(`Error when parsing JSON response: ${res}`);
                        return false;
                    }
                }

                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {
                        _token: '{{ csrf_token() }}',
                        data: data,
                        passphrase: inputValue,
                        disclaimer:  $('#esignable').checked,
                        retry: selected === "retry-btn" ? 1 : 0,
                    },
                    url: "{{ url('petugas/tte/massal') }}",
                    success: function(dt) {
                        if (dt.status == 'success') {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: 'success',
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal.showInputError(dt.message); return false
                        }
                    },
                    error: function(dt) {
                        swal.showInputError("Koneksi Gagal! Silahkan coba lagi."); return false
                    }
                });
            });

            e.preventDefault();
        });

    })
</script>

@endpush
