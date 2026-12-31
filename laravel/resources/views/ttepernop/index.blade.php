@extends('layouts.homebsbpetugas')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 col-white m-b-10">
            <h1 class="font-24"> Tanda Tangan Elektronik</h1>
            <span class="font-15"> Cetak ESPPT perNOP</span>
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
                    <li @if(!request()->get('tahun') && !request()->get('kelurahan') && !request()->get('nop')) class="active" @endif><a href="#cetak-massal" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Cetak NOP ESPPT</a></li>
                    <li @if(request()->get('tahun') || request()->get('kelurahan') || request()->get('nop')) class="active" @endif><a  href="#history" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;History</a></li>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" @if(!request()->get('tahun')  && !request()->get('kelurahan') && !request()->get('nop')) class="tab-pane fade in active" @else class="tab-pane fade in" @endif id="cetak-massal">
                        @include('common.errors')
                       <div class="row">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">

                            <div class="page-loader-wrapper" id="page-loader-wrapper" hidden>
                                <div class="loader">
                                    <div class="preloader">
                                        <div class="spinner-layer pl-red">
                                            <div class="circle-clipper left">
                                                <div class="circle"></div>
                                            </div>
                                            <div class="circle-clipper right">
                                                <div class="circle"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <p>Tunggu Sebentar...</p>
                                </div>
                            </div>

                               <form method="post" enctype="multipart/form-data" action="{{url('petugas/tte/pernop')}}" id="form_input_nop">

                                @csrf
                                   <div class="form-group">
                                       <label for="type_pencetakan">Type Pencetakan</label>
                                       <select class="form-control" id="type_pencetakan" name="type_pencetakan" required>
                                         <option selected>--Please Selected--</option>
                                         <option value="0">Satuan</option>
                                         <option value="1">Bulk</option>
                                       </select>
                                   </div>
                                   <div class="form-group" id="insert_nop" hidden>
                                       <label for="nop">Insert NOP</label>
                                       <div class="input-group">
                                           <div class="form-line">
                                               <input type="text" class="form-control" name="nop" id="nop" placeholder="NOP" required>
                                           </div>
                                       </div>
                                   </div>

                                   <div class="form-group" id="upload_nop" hidden>
                                       <label for="nop">Upload NOP</label>
                                       <div class="input-group">
                                           <div class="form-line">
                                               <input type="file" class="form-control" name="file_nop" id="file_nop" placeholder="NOP Bulk" multiple>
                                           </div>
                                           <a href="{{url('petugas/tte/pernop/template')}}">Download Template</a>
                                       </div>
                                   </div>
                                   <button type="submit" id="btn-submit" class="btn btn-lg btn-primary waves-effect pull-right" >Submit</button>
                               </form>
                            </div>
                        </div>

                        {{-- <div class="table-responsive">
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
                                <th>
                                    <td>1</td>
                                    <td>2</td>
                                    <td>3</td>
                                    <td>4</td>
                                    <td>5</td>
                                    <td>6</td>
                                    <td>7</td>
                                    <td>8</td>
                                    <td>9</td>
                                </th>
                                </tbody>
                            </table>
                        </div> --}}

                        <br>
                        <hr>

                        {{-- <form method="post" action="{{url('petugas/tte/massal')}}" id="create-ttdsk" enctype="multipart/form-data">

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
                                    <button type="submit" id="submit-btn" disabled class="btn btn-lg btn-primary waves-effect pull-right" value="submit">Cetak perNop</button>
                                    <button type="submit" id="retry-btn" disabled class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px">Retry Cetak perNop</button>
                                </div>
                            </div>
                        </form> --}}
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
                                            <label class="form-label">NOP</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="nop_filter" id="nop_filter" placeholder="NOP" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3 m-b-0">
                                            <label class="form-label">STATUS</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <Select class="form-control" name="satuan" id="status">
                                                        <option value="">-- Pilih Status --</option>
                                                        <?php foreach ($listStatus as $key => $status) { ?>
                                                            <option value="<?php echo $key; ?>"><?php echo $status; ?></option>
                                                        <?php } ?>
                                                    </Select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3 m-b-0">
                                            <label class="form-label">NIK</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="nik" id="nik" placeholder="nik" >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-3 m-b-0">
                                            <label class="form-label">TAHUN</label>
                                            <div class="input-group">
                                                <div class="form-line">
                                                    <input type="text" class="form-control" name="tahun" id="tahun" placeholder="tahun" >
                                                </div>
                                            </div>
                                        </div>


                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary waves-effect pull-right" id="btn-filter">Submit Filter</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="history-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>NOP</th>
                                                <th>Status</th>
                                                <th>Tgl Proses</th>
                                                <th>NIK</th>
                                                <th>Tahun</th>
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

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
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
                url: "{{url('petugas/tte/pernop/history-data')}}",
                data: function (data) {
                    delete data.columns;
                    data.nop = $("#nop_filter").val(),
                    data.status = $("#status").val(),
                    data.nik = $("#nik").val(),
                    data.tahun = $("#tahun").val(),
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
                    data: "nop",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "status",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "insert_date",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "nik",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "thn_pajak",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "url",
                    searchable: false,
                    orderable: false,
                    render: function (data) {
                        return data == "" ? "" : `<a class="btn btn-primary" target="_blank" href="${data}">Download</a>`;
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

{{-- <script type="text/javascript">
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
            lengthChange: false,
            searching: false,
            "language": {
               "lengthMenu": "Menampilkan _MENU_ Per Halaman",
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
            }, function (inputValue) {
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
</script>  --}}

<script type="text/javascript">

    $(document).ready(function() {

        $("#type_pencetakan").change(function() {

           let type = $('#type_pencetakan').val()
           if (type == 0) {
               $('#insert_nop').show()
               $('#upload_nop').hide()
           } else if (type ==1) {
               $('#insert_nop').hide()
               $('#upload_nop').show()
           } else {
               $('#insert_nop').hide()
               $('#upload_nop').hide()
           }
        })

        $('#btn-submit').on('click', async function(e) {
            // $('#page-loader-wrapper').show()
            e.preventDefault()

            let token = "{{csrf_token()}}"
            let inputType = $('#type_pencetakan').val()
            let nop = $('#nop').val()
            let file = $('#file_nop').val()

            var formData = new FormData();
            var files = $('#file_nop')[0].files;
            formData.append('file',files[0]);
            formData.append('_token', token);
            formData.append('nop', nop);
            formData.append('inputType', inputType);

            if (inputType == '1') {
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

                    formData.append('passphrase',inputValue);

                    if (inputValue.length < 6) {
                        swal.showInputError("Minimum passphrase 6 karakter");
                        return false
                    }

                    // $('#modal-loader').modal("show")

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
                        method: "POST",
                        url: "{{ url('petugas/tte/pernop') }}",
                        data:formData,
                        enctype: 'multipart/form-data',
                        processData: false,
                        contentType: false,
                    })
                    .done(function(data) {
                        console.log(data);
                        // $('#modal-loader').modal("hide")
                        if (data.status == 'success') {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: 'success',
                            }, function() {
                                location.reload();
                            });
                        } else {
                            swal({
                                title: "failed",
                                text: data.message,
                                type: 'error',
                            }, function() {
                                location.reload();
                            });
                        }
                    })
                });
            } else {
                $('#modal-loader').modal("show");

                $.ajax({
                    method: "POST",
                    url: "{{ url('petugas/tte/pernop') }}",
                    data:formData,
                    enctype: 'multipart/form-data',
                    processData: false,
                    contentType: false,
                })
                .done(function(data) {
                    console.log(data.status);
                $('#page-loader-wrapper').hide()
                    console.log(data);
                $('#modal-loader').modal("hide")
                    if (data.status == 'success') {
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: 'success',
                        }, function() {
                            location.reload();
                        });

                    } else {
                        let data_nop = data[data.length-1]

                        if (data.length == 0) {
                            swal('No data', 'NOP tidak sesuai unit anda');
                        } else {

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
                                        data: data_nop,
                                        passphrase: inputValue,
                                    },
                                    url: "{{ url('petugas/tte/pernop/insert') }}",
                                    success: function(dt) {
                                        console.log(dt,'ini dt');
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
                        }
                    }
                })

            }



        })
    })
</script>

@endpush
