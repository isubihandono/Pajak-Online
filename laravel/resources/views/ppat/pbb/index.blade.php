@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">{{$title}}</h1>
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
                    <li class="active"><a href="#objekpajak" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;Objek Pajak</a></li>
                    <li><a href="#pembayaran" data-toggle="tab" class="col-blue"><i class="fas fa-hand-holding-usd"></i>&nbsp;&nbsp;Pembayaran</a></li>
                    <li><a href="#esppt" data-toggle="tab" class="col-blue"><i class="fas fa-clock"></i>&nbsp;&nbsp;Riwayat Pengunduhan e-SPPT</a></li>
                    <li><a href="{{url('ppat/pbb/index')}}" class="col-blue"><i class="far fa-comments"></i>&nbsp;&nbsp;Pelayanan</a></li>
                    {{-- <li><a href="#kewajiban" data-toggle="tab" class="col-blue"><i class="fas fa-file-alt"></i>&nbsp;&nbsp;Pelaporan</a></li>--}}
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active" id="objekpajak">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pbb-table">
                                <thead>
                                    <tr>
                                        <th width="20">No</th>
                                        <th>Nomor Objek Pajak</th>
                                        <th>Alamat Objek Pajak</th>
                                        <th width="80">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(count($objects))
                                    @foreach($objects as $object)
                                    <tr>
                                        <td></td>
                                        <td>{{$object->nop}}</td>
                                        <td>{{$object->jalan_op}} {{$object->blok_kav_no_op}} Rt. {{$object->rt_op}} / {{$object->rw_op}} Kel. {{$object->kelurahan_op}} Kec. {{$object->kecamatan_op}}</td>

                                        <td class="text-center">
                                            <a href="javascript:void(0);" title="detail" onclick="detail_object('{{ $object->nop }}');" id="waitingState-{{$object->nop}}"><i class="glyphicon glyphicon-th-list"></i></a>
                                            <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none;" id="loadingState-{{$object->nop}}">
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="pembayaran">
                        <div class="row clearfix">
                            <div class="col-md-12">
                                <label class="form-label" for="user-group">Nama Objek Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="nop" class="form-control show-tick" data-live-search="true" id="nop" onchange="update_dtpembayaran();">
                                            <option selected="selected" disabled>-- Pilih Objek --</option>
                                            @if(count($objects))
                                            @foreach($objects as $object)
                                            <option value="{{$object->nop}}">{{$object->nop}} - {{$object->nm_wp}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pembayaran-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th>Nomor Objek Pajak</th>
                                                <th>Alamat Objek Pajak</th>
                                                <th>Tahun Pajak</th>
                                                <th>Nilai Ketetapan</th>
                                                <th>Status Bayar</th>
                                                <th>Cetak Salinan SPPT</th>
                                                <th width="80">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane fade in active" id="kewajiban">
                        </div>
                        <div role="tabpanel" class="tab-pane fade in active" id="pelayanan">
                        </div>
                    </div>
                    <div role="tabpanel" class="tab-pane fade in" id="esppt">
                        <span style="float: right"><a href="{{ url('/esppt/input') }}" target="blank" class="btn btn-lg btn-info waves-effect">Input e-SPPT Baru</a></span>
                        <div class="clearfix" style="margin-bottom: 30px"></div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover dataTable" width="100%" id="riwayat-esppt-table">
                                <thead>
                                    <tr>
                                    <th width="20">No</th>
                                    <th>Nomor Objek Pajak</th>
                                    <th>Tahun Pajak</th>
                                    <th>Tanggal Unduh</th>
                                    <th>Aksi</th>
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

    <!-- ============== MODAL DIALOGUE ==================== -->

    <!-- DETAIL OBJECT -->
    <div class="modal fade" id="reklame-detail" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOD) - PAJAK BUMI DAN BANGUNAN </h4>
                </div>
                <div class="modal-body">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">JALAN ABDUL MUIS NO.66 TELP. 3865580-85 Fax. 3865788 Jakarta 10160</h4>
                    <hr>
                    <p>
                        <h4>I. Data Wajib Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="140">Nama Wajib Pajak</th>
                                <td> {{ $user->nama }} </td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td> {{ $user->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Kodya/Kabupaten</th>
                                <td {{ $user->kabkot }}</td> </tr> <tr>
                                <th>Kecamatan</th>
                                <td> {{ $user->kecamatan }}</td>
                            </tr>
                            <tr>
                                <th>Kelurahan</th>
                                <td> {{ $user->kelurahan }}</td>
                            </tr>
                            <tr>
                                <th>No. Telp/Fax</th>
                                <td> {{ $user->telp }}</td>
                            </tr>
                            <tr>
                                <th>NIK / NPWP</th>
                                <td> {{ $user->nik_npwp_nokehakiman }}</td>
                            </tr>
                        </table>
                        <h4>II. Data Objek Pajak </h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                            <tr>
                                <th width="30%">Nomor Objek Pajak</th>
                                <td id="nopmodal"></td>
                            </tr>
                            <tr>
                                <th width="30%">Jalan Objek Pajak</th>
                                <td id="jalan_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Blok/Kavling Objek Pajak</th>
                                <td id="blok_kav_no_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Rt</th>
                                <td id="rt_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Rw</th>
                                <td id="rw_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Kelurahan</th>
                                <td id="kelurahan_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Kecamatan</th>
                                <td id="kecamatan_op"></td>
                            </tr>
                            <tr>
                                <th width="30%">Kota Objek Pajak</th>
                                <td id="kota_op"></td>
                            </tr>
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

    <!-- Modal Riwayat Detail e-SPPT -->
    <div class="modal fade" id="riwayat-pengunduhan-modal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title">Riwayat Pengunduhan</h4>
                </div>
                <div class="modal-body">
                    <div id="loading-modal-riwayat-pengunduhan">Harap tunggu.... Sedang memuat data</div>
                    <table id="tbl-riwayat-pengunduhan" width="100%" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Nama Pengunduh</th>
                                <th>Tanggal Unduh</th>
                            </tr>
                        </thead>
                    </table>
                </div>
                <div class="modal-footer">
                    <p align="center">Jika dirasa ada yang seharusnya tidak melakukan pengunduhan, dapat menghubungi call center Bapenda di 1500-177 atau email ke callcenter.pajakdki@jakarta.go.id</p>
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
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
    <!-- Select Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
    <!-- Custom JS -->


    <script type="text/javascript">
        $(function() {
            var t = $('#pbb-table').DataTable({
                dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
                responsive: true,
                columnDefs: [{
                    searchable: false,
                    orderable: false,
                    targets: 0
                }],
                "language": {
                   "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                   "zeroRecords": "Tidak ada data",
                   "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                   "infoEmpty": "Tidak ada data",
                   "search": "Pencarian:",
                   "paginate": {
                       "previous": "Halaman Sebelumnya",
                       "next": "Halaman Selanjutnya",
                   },
               },
            });
            t.on('order.dt search.dt', function() {
                t.column(0, {
                    search: 'applied',
                    order: 'applied'
                }).nodes().each(function(cell, i) {
                    cell.innerHTML = i + 1;
                });
            }).draw();
            update_dtpembayaran();
        })

        var table = $('#pembayaran-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            "language": {
               "lengthMenu": "Menampilkan _MENU_ Per Halaman",
               "zeroRecords": "Tidak ada data",
               "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
               "infoEmpty": "Tidak ada data",
               "search": "Pencarian:",
               "paginate": {
                   "previous": "Halaman Sebelumnya",
                   "next": "Halaman Selanjutnya",
               },
           },
            ajax: {
                url: "{{url('get_dtempty')}}",
                dataType: "json",
                type: "POST",
                data: {
                    _token: "{{csrf_token()}}"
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
                {
                    data: "nop"
                },
                {
                    data: "alamat_op"
                },
                {
                    data: "thn_pajak_sppt"
                },
                {
                    data: "pbb_yg_harus_dibayar_sppt"
                },
                {
                    data: "status_pembayaran"
                },
                {
                    data: "cetak_sppt",
                    searchable: false,
                    orderable: false
                },
                {
                    data: "keterangan",
                    searchable: false,
                    orderable: false
                }
            ]
        });

        function update_dtpembayaran() {
            nop = $('#nop').val();
            table.ajax.url("{{url('ppat/pbb/get_dtpembayaran/')}}/" + nop).load();
        }

        function detail_object(nop) {
            $('#waitingState-' + nop).hide();
            $('#loadingState-' + nop).show();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    nop: nop,
                    _token: '{{ csrf_token() }}',
                },
                url: "{{url('ppat/pbb/detail')}}",
                success: function(data) {
                    $('#nopmodal').html(data.nop);
                    $('#jalan_op').html(data.jalan_op);
                    $('#blok_kav_no_op').html(data.blok_kav_no_op);
                    $('#rt_op').html(data.rt_op);
                    $('#rw_op').html(data.rw_op);
                    $('#kelurahan_op').html(data.kelurahan_op);
                    $('#kecamatan_op').html(data.kecamatan_op);
                    $('#kota_op').html(data.kota_op);
                    $('#reklame-detail').modal('show');
                    $('#waitingState-' + nop).show();
                    $('#loadingState-' + nop).hide();
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }
        
        let riwayat_esppt_table = $('#riwayat-esppt-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            serverSide: true,
            processing: true,
            language: {
               lengthMenu: "Menampilkan _MENU_ Per Halaman",
               zeroRecords: "Tidak ada data",
               info: "Menampilkan halaman _PAGE_ dari _PAGES_",
               infoEmpty: "Tidak ada data",
               search: "Pencarian:",
               paginate: {
                   "previous": "Halaman Sebelumnya",
                   "next": "Halaman Selanjutnya",
               },
               processing: '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span> '
           },
           ajax: {
                url: "{{url('ppat/pbb/get_riwayat_esppt/')}}",
                dataType: "json",
                type: "POST",
                data: {
                    _token: "{{csrf_token()}}"
                },
                error: function(err) {
                    swal("Oops", `Error when fetching e-SPPT data`, 'error');
                }
            },
            columns: [
                { data: "rn", orderable: false },
                { data: "nop" },
                { data: "thn_pajak" },
                { data: "tgl_kirim" },
                {
                    searchable: false,
                    orderable: false,
                    className: 'text-center',
                    render: function(data, type, row, meta) {
                        return `
                            <a href="" onclick="show_esppt_history_detail(event)" data-id="${row.encrypted_nop_thn_pajak}" target="blank"><i class="fas fa-clock"></i>&nbsp;&nbsp;Riwayat Detail</a><a> &nbsp;&nbsp;&nbsp;&nbsp;
                            <a href="${row.link_download}" target="blank"><i class="fas fa-download"></i>&nbsp;&nbsp;Unduh</a><a>
                            `;
                    }
                }
            ]
        });


        let riwayat_pengunduhan_esppt_table= $('#tbl-riwayat-pengunduhan').DataTable({
            data: [],
            searching: false,
            order: [],
            columns: [
                { data: "nama_pengunduh" },
                { data: "tgl_kirim" }
            ]
        });

        function show_esppt_history_detail(e) {
            e.preventDefault();
            
            $('#loading-modal-riwayat-pengunduhan').show()
            $('#riwayat-pengunduhan-modal').modal('show');
            
            $.get("{{ url('/ppat/pbb/get_detail_riwayat_esppt/') }}" +"/" +e.target.dataset.id)
                .then(function(result) {
                    riwayat_pengunduhan_esppt_table.clear();
                    riwayat_pengunduhan_esppt_table.rows.add(result);
                    riwayat_pengunduhan_esppt_table.draw();
                    
                    $('#loading-modal-riwayat-pengunduhan').hide();
                }, function(err) {
                    $('#riwayat-pengunduhan-modal').modal('hide');
                    swal("Oops", `Error when fetching historical data`, 'error');
                });
        }
    </script>
    @endpush
