@extends('layouts.homebsbpetugas')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 col-white m-b-10">
            <h1 class="font-24"> Tanda Tangan Elektronik</h1>
            <span class="font-15"> Cetak Salinan ESPPT</span>
        </div>
    </div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                    <div role="tabpanel" @if(request()->get('tahun') || request()->get('kelurahan') || request()->get('nop')) class="tab-pane fade in active" @else class="tab-pane fade in" @endif id="history">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12 m-b-0">
                                        <h4>Data </h4><hr>
                                    </div>
                                    <input type="hidden" class="form-control" name="nop_filter" id="id_salinan" placeholder="NOP" value="{{$detail->id}}" readonly >
                                    <div class="col-md-3 m-b-0">
                                        <label class="form-label">NOP</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nop_filter" id="nop_filter" placeholder="NOP" value="{{$detail->nop}}" readonly >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 m-b-0">
                                        <label class="form-label">Tahun</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="nop_filter" id="nop_filter" placeholder="NOP" value="{{$detail->thn_pajak_sppt}}" readonly >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 m-b-0">
                                        <label class="form-label">Status</label>
                                        <div class="input-group">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="tahun" id="tahun" placeholder="tahun" value="{{$detail->status==0 ? 'Belum TTE' : 'Sudah TTE'}}" readonly >
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <div class="col-md-12 m-b-0">
                                        <h4>Data Informasi Log </h4><hr>
                                    </div>
                                    <table class="table table-bordered table-striped table-hover dataTable" id="history-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>Tgl Proses</th>
                                                <th>NIP TTE</th>
                                                <th>Nama TTE</th>
                                                <th>Keterangan Error</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                {{-- </div> --}}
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
                url: "{{url('petugas/tte/salinan_esppt/history-data-log')}}",
                data: function (data) {
                    delete data.columns;
                    data.id_salinan = $("#id_salinan").val(),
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
                    data: "tgl_proses",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "nip_tte",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "nama_tte",
                    searchable: false,
                    orderable: false,
                },
                {
                    data: "keterangan_error",
                    searchable: false,
                    orderable: false,
                }
            ]
        });

        $("#form-history-tte").on("submit", function(event){
            event.preventDefault();
            historyTable.ajax.reload();

        });
    });
</script>
@endpush
