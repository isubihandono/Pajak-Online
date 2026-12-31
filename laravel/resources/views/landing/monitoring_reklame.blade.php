@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
    <div class="signup-box">
        <div class="logo text-center p-t-35 p-b-30">
            <img src="{{ asset('images/bprd_logo_white.png') }}" height="100">
        </div>

        <div class="col-md-offset-1 col-lg-offset-1 col-lg-10 col-md-10 col-sm-12 col-xs-12">
            @include('common.status')
            @include('common.errors')
            <div class="row" id="div-stats-monitoring">
                <div class="col-md-12 col-lg-12 p-r-0 p-l-0">
                    <div class="col-md-5 col-lg-5">
                        <div class="card card-border-rounded">
                            <div class="header card-header-red card-border-rounded-top">
                                <h2 class="section-title wow fadeInDown">Rekap Permohonan Pelayanan Reklame Online</h2>
                            </div>
                            <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                                <div class="body">
                                    <div class="row preloader-stats-panel panel-chart">
                                        <div class="preloader pl-size-l preload">
                                            <div class="spinner-layer pl-orange">
                                                <div class="circle-clipper left">
                                                    <div class="circle"></div>
                                                </div>
                                                <div class="circle-clipper right">
                                                    <div class="circle"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <canvas id="pie_chart" height="150"></canvas>
                                    </div>
                                    <div class="mt-n12 position-relative zindex-0 m-t-15">
                                        <div class="d-flex align-items-center m-b-15">
                                            <div
                                                class="symbol symbol-circle symbol-40 symbol-light-green mr-3 flex-shrink-0">
                                                <div class="symbol-label">
                                                    <i class="material-icons">add_to_queue</i>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="#"
                                                    class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">Permohonan
                                                    Pendaftaran Baru</a>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">
                                                    <span id="count-pendaftaran-baru" class="text-info text-weight-bold">-</span> permonohan pelayanan
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-circle symbol-40 symbol-teal mr-3 flex-shrink-0">
                                                <div class="symbol-label">
                                                    <i class="material-icons">loop</i>
                                                </div>
                                            </div>
                                            <div>
                                                <a href="#"
                                                    class="font-size-h6 text-dark-75 text-hover-primary font-weight-bolder">Permohonan
                                                    Perpanjangan</a>
                                                <div class="font-size-sm text-muted font-weight-bold mt-1">
                                                    <span id="count-perpanjangan" class="text-warning text-weight-bold">-</span> permohonan pelayanan
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-7 col-lg-7">
                        <div class="row preloader-stats-panel">
                            <div class="preloader pl-size-l preload">
                                <div class="spinner-layer pl-orange">
                                    <div class="circle-clipper left">
                                        <div class="circle"></div>
                                    </div>
                                    <div class="circle-clipper right">
                                        <div class="circle"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="div-stats-panel">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;" id="div-table-monitoring-uppd">
                <div class="header">
                    <h2 class="section-title text-center wow fadeInDown">Informasi Permohonan Pelayanan Reklame Online per
                        UPPPD</h2>
                </div>
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                    <div class="row p-r-10 p-l-10 p-t-15">
                        <div class="col-md-12">
                            <div class="row preloader-stats-panel panel-chart">
                                <div class="preloader pl-size-l preload">
                                    <div class="spinner-layer pl-orange">
                                        <div class="circle-clipper left">
                                            <div class="circle"></div>
                                        </div>
                                        <div class="circle-clipper right">
                                            <div class="circle"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-responsive table-hover table-bordered" id="table-monitoring-reklame-online-uppd">
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card m-b-40" style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">
                <div class="header">
                    <h2 class="section-title text-center wow fadeInDown">Informasi Permohonan Pelayanan Reklame Online</h2>
                    <p class="text-center wow fadeInDown">Monitoring Progress Reklame Online</p>
                </div>
                <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                    <div class="row clearfix p-t-15">
                        <div class="col-md-12 col-lg-12">
                            <div class="col-md-4 col-lg-4">
                                <p>
                                    <b>Unit Pelayanan :</b>
                                </p>
                                <select class="form-control show-tick" id="filter-monitoring-upppd" name="filter-monitoring-upppd" placeholder="Silahkan pilih Unit Pelayanan" data-live-search="true">
                                    @if (!empty($list_upppd))
                                        <option value=""></option>
                                        @foreach ($list_upppd as $item)
                                            <option value="{{ $item->unit_kewenangan_reklame }}">{{ $item->unitkerja }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            {{-- <div class="col-md-4 col-lg-4">
                                <p>
                                    <b>Status :</b>
                                </p>
                                <select class="form-control show-tick">
                                    <option>Mustard</option>
                                    <option>Ketchup</option>
                                    <option>Relish</option>
                                </select>
                            </div> --}}
                        </div>
                    </div>
                    <div class="row p-r-10 p-l-10 p-t-15">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table table-responsive table-bordered table-hover" id="table-monitoring-reklame-online">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>NOP</th>
                                            <th>No. Ketetapan Lama</th>
                                            <th>No. Ketetapan Baru</th>
                                            <th>Tanggal</th>
                                            <th>UPPPD</th>
                                            <th>Status</th>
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
                    <img src="{{ asset('images/logo_bsre.png') }}" height="50">
                </p>
            </div>
            <div class="col-md-3 p-t-15 font-28 hidden-sm hidden-xs">
                <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fa fa-facebook-square"></i></a>
                <a href="https://www.instagram.com/humaspajakjakarta" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fa fa-instagram"></i></a>
                <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fa fa-twitter-square"></i></a>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style type="text/css">
        body {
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

        .wrap-text {
            display: block; /* Fallback for non-webkit */
            display: -webkit-box;
            /* max-width: 400px; */
            height: 36px; /* Fallback for non-webkit */
            margin: 0 auto;
            font-size: 12px;
            line-height: 1.4;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        table#table-monitoring-reklame-online-uppd td {
            font-size: 8px !important;
        }

        table#table-monitoring-reklame-online-uppd th {
            font-size: 8px !important;
        }
    </style>
    <link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js">
    </script>
    <script src="{{ asset('template/adminbsb/plugins/momentjs/moment-with-locales.js') }}"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/chartjs/Chart.bundle.js"></script>
    {{-- <script src="{{ asset('template/adminbsb') }}/js/pages/charts/chartjs.js"></script> --}}

    <script type="text/javascript">
        $(function() {

            // $('#div-table-monitoring-uppd').hide();
            // $('#div-stats-monitoring').hide();

            //get status permohonan
            $.ajax({
                url: "{{ url('reklame/monitoring/status/data') }}",
                type:'get',
                success: function(result) {
                    var resp = JSON.parse(result);
                    $('#div-table-monitoring-uppd').show();
                    $('#table-monitoring-reklame-online-uppd').DataTable({
                        dom: '<"col-md-6"l><"col-md-6 text-right"f><"col-md-12"rt><"col-md-6"i><"col-md-6 text-right"p>',
                        processing: true,
                        'destroy':true,
                        "language": {
                            "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                            "zeroRecords": "Tidak ada data",
                            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                            "infoEmpty": "Tidak ada data",
                            "search": "Pencarian (Unit Kerja / UPPPD):",
                            "paginate": {
                                "previous": "Halaman Sebelumnya",
                                "next": "Halaman Selanjutnya",
                            },
                            "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
                        },
                        ajax: {
                            url: "{{ url('reklame/monitoring/uppd/data') }}",
                            dataType: "json",
                            type: "POST",
                            data: function(d) {
                                d._token = "{{ csrf_token() }}";
                            }
                        },
                        "columnDefs": resp.column_defs,
                        columns: resp.columns
                    });
                }
            });

            $.ajax({
                url: "{{ url('reklame/monitoring/stats/data') }}",
                type:'get',
                success: function(result) {
                    $('#div-stats-monitoring').show();
                    var resp = JSON.parse(result);

                    var total_stat = 0;
                    var total_st = [];
                    var dt = resp.stats_total.find(item => item.id_pelayanan == 25);
                        total_stat += dt.jml_permohonan;
                        total_st.push(dt.jml_permohonan);
                        $('#count-pendaftaran-baru').text(dt.jml_permohonan);
                        dt = resp.stats_total.find(item => item.id_pelayanan == 26);
                        total_stat += dt.jml_permohonan;
                        total_st.push(dt.jml_permohonan);

                        $('#count-perpanjangan').text(dt.jml_permohonan);

                    new Chart(document.getElementById("pie_chart").getContext("2d"), {
                        type: 'pie',
                        data: {
                            datasets: [{
                                data: total_st,
                                backgroundColor: [
                                    "rgb(139, 195, 74)",
                                    "rgb(0, 150, 136)"
                                ],
                            }],
                            labels: [
                                "Pendaftaran Baru",
                                "Perpanjangan"
                            ]
                        },
                        options: {
                            responsive: true,
                            legend: true,
                            title: {
                                display: true,
                                fontsize: 14,
                                text: 'Rekapitulasi Permohonan Pelayanan Reklame Online'
                            },
                            legend: {
                                display: true,
                                position: 'bottom',
                            }
                        }
                    });

                    var list_stats_panel = '';
                    var colors = ['bg-blue-grey', 'bg-grey', 'bg-light-green', 'bg-green', 'bg-light-blue', 'bg-indigo', 'bg-amber', 'bg-cyan']
                    resp.stats_status.forEach((element, index) => {
                        list_stats_panel += '<div class="col-xl-4 col-md-4 col-lg-4"><div class="card card-custom '+colors[index]+' card-stretch gutter-b card-border-rounded" title="'+element.keterangan+'"><div class="card-body"><i class="material-icons">touch_app</i><span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6  d-block" id="ticket-count-tiket-di-cancel">'+element.jumlah_permohonan+'</span><span class="font-weight-bold text-white wrap-text">'+element.keterangan+'</span></div></div></div>';
                    });
                    $('.preloader-stats-panel').remove();
                    $('#div-stats-panel').html(list_stats_panel);

                }
            });
            var tablePelayanan = $('#table-monitoring-reklame-online').DataTable({
                dom: '<"col-md-6"l><"col-md-6 text-right"f><"col-md-12"rt><"col-md-6"i><"col-md-6 text-right"p>',
                // responsive: true,
                serverSide: true,
                processing: true,
                "language": {
                    "lengthMenu": "Menampilkan _MENU_ Per Halaman",
                    "zeroRecords": "Tidak ada data",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data",
                    "search": "Pencarian (No Pelayanan / Status):",
                    "paginate": {
                        "previous": "Halaman Sebelumnya",
                        "next": "Halaman Selanjutnya",
                    },
                    "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
                },
                ajax: {
                    url: "{{ url('reklame/monitoring/progress/data') }}",
                    dataType: "json",
                    type: "POST",
                    data: function(d) {
                        d._token = "{{ csrf_token() }}";
                    }
                },
                "columnDefs": [{
                        "width": "5%",
                        "targets": 0
                    },
                    {
                        "width": "12%",
                        "targets": 1
                    },
                    {
                        "width": "15%",
                        "targets": 2
                    },
                    {
                        "width": "15%",
                        "targets": 3
                    },
                    {
                        "width": "13%",
                        "targets": 4
                    },
                    {
                        "width": "20%",
                        "targets": 5
                    },
                    {
                        "width": "20%",
                        "targets": 6
                    }
                ],
                columns: [{
                        data: "rn",
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: "nop",
                        render: function(data, type, row, meta) {
                            return '<span class="label bg-light-blue">' + (row['id_pelayanan'] ==
                                '26' ? 'PERPANJANGAN' : 'PENDAFTARAN BARU') + '</span><br>' + (
                                row['id_pelayanan'] == '26' ? data : '-');
                        }
                    },
                    {
                        data: "no_ketetapan_lama"
                    },
                    {
                        data: "no_ketetapan_baru"
                    },
                    {
                        data: "tgl_entri",
                        render: function(data, type, row, meta) {
                            return data ? moment(data).format('DD MMMM YYYY') : data;
                        }
                    },
                    {
                        data: "unitkerja"
                    },
                    {
                        data: "status_keterangan",
                        orderable: false,
                        className: "text-center"
                    }
                ]
            });

            // $('#filter-monitoring-upppd').on

            $( "#filter-monitoring-upppd" ).change(function() {
                // alert($(this).find("option:selected").text());
                tablePelayanan.column(5).search($(this).val()).draw();
                // search("^" + $(this).find("option:selected").text() + "$", true, true, false)
            });
        });

        function getChartJs(type) {
            var config = null;

            if (type === 'line') {
                config = {
                    type: 'line',
                    data: {
                        labels: ["January", "February", "March", "April", "May", "June", "July"],
                        datasets: [{
                            label: "My First dataset",
                            data: [65, 59, 80, 81, 56, 55, 40],
                            borderColor: 'rgba(0, 188, 212, 0.75)',
                            backgroundColor: 'rgba(0, 188, 212, 0.3)',
                            pointBorderColor: 'rgba(0, 188, 212, 0)',
                            pointBackgroundColor: 'rgba(0, 188, 212, 0.9)',
                            pointBorderWidth: 1
                        }, {
                            label: "My Second dataset",
                            data: [28, 48, 40, 19, 86, 27, 90],
                            borderColor: 'rgba(233, 30, 99, 0.75)',
                            backgroundColor: 'rgba(233, 30, 99, 0.3)',
                            pointBorderColor: 'rgba(233, 30, 99, 0)',
                            pointBackgroundColor: 'rgba(233, 30, 99, 0.9)',
                            pointBorderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        legend: false
                    }
                }
            } else if (type === 'bar') {
                config = {
                    type: 'bar',
                    data: {
                        labels: ["January", "February", "March", "April", "May", "June", "July"],
                        datasets: [{
                            label: "My First dataset",
                            data: [65, 59, 80, 81, 56, 55, 40],
                            backgroundColor: 'rgba(0, 188, 212, 0.8)'
                        }, {
                            label: "My Second dataset",
                            data: [28, 48, 40, 19, 86, 27, 90],
                            backgroundColor: 'rgba(233, 30, 99, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        legend: false
                    }
                }
            } else if (type === 'radar') {
                config = {
                    type: 'radar',
                    data: {
                        labels: ["January", "February", "March", "April", "May", "June", "July"],
                        datasets: [{
                            label: "My First dataset",
                            data: [65, 25, 90, 81, 56, 55, 40],
                            borderColor: 'rgba(0, 188, 212, 0.8)',
                            backgroundColor: 'rgba(0, 188, 212, 0.5)',
                            pointBorderColor: 'rgba(0, 188, 212, 0)',
                            pointBackgroundColor: 'rgba(0, 188, 212, 0.8)',
                            pointBorderWidth: 1
                        }, {
                            label: "My Second dataset",
                            data: [72, 48, 40, 19, 96, 27, 100],
                            borderColor: 'rgba(233, 30, 99, 0.8)',
                            backgroundColor: 'rgba(233, 30, 99, 0.5)',
                            pointBorderColor: 'rgba(233, 30, 99, 0)',
                            pointBackgroundColor: 'rgba(233, 30, 99, 0.8)',
                            pointBorderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        legend: false
                    }
                }
            } else if (type === 'pie') {
                config = {
                    type: 'pie',
                    data: {
                        datasets: [{
                            data: [225, 50, 100, 40],
                            backgroundColor: [
                                "rgb(233, 30, 99)",
                                "rgb(255, 193, 7)",
                                "rgb(0, 188, 212)",
                                "rgb(139, 195, 74)"
                            ],
                        }],
                        labels: [
                            "Pink",
                            "Amber",
                            "Cyan",
                            "Light Green"
                        ]
                    },
                    options: {
                        responsive: true,
                        legend: false
                    }
                }
            }
            return config;
        }
    </script>
@endpush
