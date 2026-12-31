@extends('layouts.homebsbpetugas')

@section('content')
    <div class="container-fluid">

    @php
        $option = '';
        foreach (jenispajak() as $key => $value) {
            $option .= '<option value='.$key.'>'.$value.'</option>';
        }
    @endphp

    <!-- FILTER PAJAK & FILTER TANGGAL -->

    <div class="card">
        <div class="row clearfix">
            <div class="col-md-12">

                <div style="background: #fff; margin-bottom: 30px;">

                    <div class="col-md-4 col-filter-jenis-pajak">
                        <div class="card card-filter-jenis-pajak">
                            <div class="header">FILTER JENIS PAJAK</div>
                            <div class="body">
                                <select class="form-control show-tick" id="jenis-pajak">
                                    <option value="all" selected> SEMUA JENIS PAJAK </option>
                                    {!! $option !!}
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8 col-filter-tanggal">
                        <div class="card card-filter-tanggal">
                            <div class="header">FILTER TANGGAL</div>
                            <div class="body">
                                <div class="row clearfix">
                                    <div class="col-md-6 show-tick">
                                        <label for="awal-tanggal">Awal Tanggal</label>  {{-- onchange="get_awal_tanggal(this.value)" --}}
                                        <input type="text" class="datepicker form-control" placeholder="Pilih Tanggal" id="awal-tanggal"  required>
                                    </div>
                                    <div class="col-md-6 show-tick">
                                        <label for="akhir-tanggal">Akhir Tanggal</label> {{-- onchange="get_akhir_tanggal(this.value)" --}}
                                        <input type="text" class="datepicker form-control" placeholder="Pilih Tanggal" id="akhir-tanggal" name="" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <button id="filter-btn" class="btn btn-block btn-primary waves-effect m-b-10" type="button" name="button">SUBMIT FILTER</button>
                    </div>
                </div>

                <br> <br>
            </div>
        </div>
    </div>

    <!-- Widgets -->
    <div class="row clearfix">
        <div class="col-md-2 container-total-transaksi">
            <div class="info-box bg-pink hover-expand-effect">
                <div class="icon">
                    <i class="material-icons">shopping_cart</i>
                </div>
                <div class="text">
                    <div id="total-transaksi" style="margin-bottom: 5px;"></div>
                    <span style="font-size: 11px;">TOTAL TRANSAKSI</span>
                </div>
            </div>
        </div>
        <div class="col-md-2 container-total-pembayaran">
            <div class="info-box bg-cyan hover-expand-effect">
                <div class="icon">
                    <i class="material-icons">attach_money</i>
                </div>
                <div class="text">
                    <div id="total-pembayaran" style="margin-bottom: 5px;"></div>
                    <span style="font-size: 11px;">TOTAL PEMBAYARAN</span>
                </div>
            </div>
        </div>
        <div class="col-md-2 container-total-dilaporkan">
            <div class="info-box bg-light-green hover-expand-effect">
                <div class="icon">
                    <i class="material-icons">report</i>
                </div>
                <div class="text">
                    <div id="total-dilaporkan" style="margin-bottom: 5px;"></div>
                    <span style="font-size: 11px;">TOTAL YANG DILAPORKAN</span>
                </div>
            </div>
        </div>
        <div class="col-md-2 container-total-pelayanan-selesai">
            <div class="info-box bg-light-green hover-expand-effect">
                <div class="icon">
                    <i class="material-icons">report</i>
                </div>
                <div class="text">
                    <div id="total-pelayanan-selesai" style="margin-bottom: -5px;"></div>
                    <span style="font-size: 11px; overflow-y: scroll;">TOTAL PELAYANAN SELESAI</span>
                </div>
            </div>
        </div>
        <div class="col-md-2 container-total-pelayanan-belum-selesai">
            <div class="info-box bg-orange hover-expand-effect">
                <div class="icon">
                    <i class="material-icons">report_problem</i>
                </div>
                <div class="text">
                    <div id="total-pelayanan-belum-selesai" style="margin-bottom: -5px;"></div>
                    <span style="font-size: 11px;">TOTAL PELAYANAN BELUM SELESAI</span>
                </div>
            </div>
        </div>
    </div>
    <!-- #END# Widgets -->

    <!-- OMSET PENJUALAN PER OUTLET -->
    <div class="row clearfix container-omset-pembayaran">
        <div class="col-md-12">
            <div class="card">
                <div class="header"> OMSET PEMBAYARAN </div>
                <div class="body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td>Jenis Pembayaran</td>
                                <td>Jumlah</td>
                            </tr>
                            <tbody id="tbody"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AREA CHART -->
    <div class="row clearfix">
        <div class="col-md-6 container-statistik-penjualan-barang-harian">
            <div class="card">
                <div class="header">
                    <h2>STATISTIK PENJUALAN BARANG HARIAN</h2>
                </div>
                <div class="body">
                    <div id="statistik-penjualan-barang-harian" class="graph"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 container-statistik-omzet-harian">
            <div class="card">
                <div class="header">
                    <h2>STATISTIK OMZET HARIAN</h2>
                </div>
                <div class="body">
                    <div id="statistik-omzet-harian" class="graph"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- LINE CHART -->
    <div class="row clearfix">
        <div class="col-md-12">
            <div class="card">
                <div class="header">
                    <h2>Line Chart</h2>
                </div>
                <div class="body">
                    <div style="position: relative; margin: auto;">
                        <canvas id="line-chart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <!-- Bar Chart -->
            {{-- <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="header">
                            <h2>CHART REGISTRASI</h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="javascript:void(0);">Registrasi</a></li>
                                        <li><a href="javascript:void(0);">Pembayaran</a></li>
                                        <li><a href="javascript:void(0);">Pendaftaran Objek Pajak</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <canvas id="bar_chart" height="150"></canvas>
                        </div>
                    </div>
                </div>
            </div> --}}
            <!-- #END# Bar Chart -->

            {{-- <div class="row clearfix">
                <!-- Task Info -->
                <div class="col-xs-12 col-sm-12 col-md-8 col-lg-8">
                    <div class="card">
                        <div class="header">
                            <h2>TASK INFOS</h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another action</a></li>
                                        <li><a href="javascript:void(0);">Something else here</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <div class="table-responsive">
                                <table class="table table-hover dashboard-task-infos">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Task</th>
                                            <th>Status</th>
                                            <th>Manager</th>
                                            <th>Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>1</td>
                                            <td>Task A</td>
                                            <td><span class="label bg-green">Doing</span></td>
                                            <td>John Doe</td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-green" role="progressbar" aria-valuenow="62" aria-valuemin="0" aria-valuemax="100" style="width: 62%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Task B</td>
                                            <td><span class="label bg-blue">To Do</span></td>
                                            <td>John Doe</td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-blue" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>3</td>
                                            <td>Task C</td>
                                            <td><span class="label bg-light-blue">On Hold</span></td>
                                            <td>John Doe</td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-light-blue" role="progressbar" aria-valuenow="72" aria-valuemin="0" aria-valuemax="100" style="width: 72%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>4</td>
                                            <td>Task D</td>
                                            <td><span class="label bg-orange">Wait Approvel</span></td>
                                            <td>John Doe</td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-orange" role="progressbar" aria-valuenow="95" aria-valuemin="0" aria-valuemax="100" style="width: 95%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>5</td>
                                            <td>Task E</td>
                                            <td>
                                                <span class="label bg-red">Suspended</span>
                                            </td>
                                            <td>John Doe</td>
                                            <td>
                                                <div class="progress">
                                                    <div class="progress-bar bg-red" role="progressbar" aria-valuenow="87" aria-valuemin="0" aria-valuemax="100" style="width: 87%"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- #END# Task Info -->

                <!-- Pie Chart -->
                <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="card">
                        <div class="header">
                            <h2>SUMMARY</h2>
                            <ul class="header-dropdown m-r--5">
                                <li class="dropdown">
                                    <a href="javascript:void(0);" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
                                        <i class="material-icons">more_vert</i>
                                    </a>
                                    <ul class="dropdown-menu pull-right">
                                        <li><a href="javascript:void(0);">Action</a></li>
                                        <li><a href="javascript:void(0);">Another action</a></li>
                                        <li><a href="javascript:void(0);">Something else here</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="body">
                            <canvas id="pie_chart" height="150"></canvas>
                        </div>
                    </div>
                </div>
                <!-- #END# Pie Chart -->

            </div> --}}



    <!-- Loader Modal -->
    <div class="modal fade" id="modal-loader" role="dialog">
        <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                    Mohon Menunggu... <br>
                    Sedang Memproses Data...
                </div>
            </div>
        </div>
    </div>

@endsection



@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- Bootstrap Material Datetime Picker Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}" rel="stylesheet" />
<!-- noUISlider Css -->
<link href="{{ asset('template/adminbsb/plugins/nouislider/nouislider.min.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Editable Table Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/editable-table/mindmup-editabletable.js') }}"></script>
<!-- Moment js -->
<script src="{{asset('template/adminbsb/plugins/momentjs/moment.js')}}"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
<!-- Chart Js -->
<script src="{{asset('template/adminbsb/plugins/chartjs/Chart.js')}}"></script>
<!-- Morris Plugin Js -->
<script src="{{asset('template/adminbsb/plugins/raphael/raphael.min.js') }}"></script>
<script src="{{asset('template/adminbsb/plugins/morrisjs/morris.js') }}"></script>

<script type="text/javascript">

    new Chart(document.getElementById('line-chart'), {
    type: 'line',
    data: {
        labels: ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'],
        datasets: [
            {
                label: 'Data 1',
                data: [12, 19, 3, 5, 2, 3],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 1
            },
            {
                label: 'Data 2',
                data: [10, 13, 1, 4, 1, 2],
                backgroundColor: [
                    'rgba(65, 0, 194, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)'
                ],
                borderColor: [
                    'rgba(65, 0, 194, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 1
            },
        ]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                        beginAtZero: false
                    }
                }]
            }
        }
    });

    function resetFormPassword() {
        $('#password-form')[0].reset();
        $('#password-form').find('div.form-line').removeClass('focused');
    }

    $(function () {
        // new Chart(document.getElementById("bar_chart").getContext("2d"), getChartJs('bar'));
        // new Chart(document.getElementById("pie_chart").getContext("2d"), getChartJs('pie'));
        $('#awal-tanggal').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        }).bootstrapMaterialDatePicker('setDate', new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate() - 7));


        $('#akhir-tanggal').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false
        }).bootstrapMaterialDatePicker('setDate', new Date());
    });

    // function getChartJs(type) {
    //     var config = null;
    //
    //     if (type === 'bar') {
    //         config = {
    //             type: 'bar',
    //             data: {
    //                 labels: ["January", "February", "March", "April", "May", "June", "July"],
    //                 datasets: [{
    //                     label: "Terverifikasi",
    //                     data: [65, 59, 80, 81, 56, 55, 40],
    //                     backgroundColor: 'rgba(0, 188, 212, 0.8)'
    //                 }, {
    //                         label: "Tidak Terverifikasi",
    //                         data: [28, 48, 40, 19, 86, 27, 90],
    //                         backgroundColor: 'rgba(233, 30, 99, 0.8)'
    //                     }]
    //             },
    //             options: {
    //                 responsive: true,
    //                 legend: false
    //             }
    //         }
    //     }
    //     else if (type === 'pie') {
    //         config = {
    //             type: 'pie',
    //             data: {
    //                 datasets: [{
    //                     data: [225, 50, 100, 40],
    //                     backgroundColor: [
    //                         "rgb(233, 30, 99)",
    //                         "rgb(255, 193, 7)",
    //                         "rgb(0, 188, 212)",
    //                         "rgb(139, 195, 74)"
    //                     ],
    //                 }],
    //                 labels: [
    //                     "Pink",
    //                     "Amber",
    //                     "Cyan",
    //                     "Light Green"
    //                 ]
    //             },
    //             options: {
    //                 responsive: true,
    //                 legend: false
    //             }
    //         }
    //     }
    //
    //     return config;
    // }

    function get_area_chart_statistik_penjualan_barang_harian(data) {
        Morris.Area({
            element: 'statistik-penjualan-barang-harian',
            data: JSON.parse(data),
            xkey :'tanggal',
            ykeys: ['pokok', 'bunga', 'denda', 'total'],
            labels: ['Pokok','Bunga', 'Denda', 'Total'],
            pointSize: 2,
            resize: true,
            hideHover: 'auto',
            lineColors: ['rgb(233, 30, 99)', 'rgb(0, 188, 212)', 'rgb(0, 150, 136)', 'rgb(233, 132, 30)']
        });
    }

    function get_area_chart_statistik_omzet_harian(data) {
        Morris.Area({
            element: 'statistik-omzet-harian',
            data: JSON.parse(data),
            xkey: 'tanggal',
            ykeys: ['jumlah'],
            labels: ['Jumlah'],
            behaveLikeLine: true,
            xLabels: "day", // INTERVAL BASED ON DAY
            pointSize: 2,
            resize: true,
            padding: 40, // IF DATA CANNOT SHOW ONLY 2
            // xLabelAngle: 40,
            hideHover: true,
            lineColors: ['rgb(233, 30, 99)'],
            xLabelFormat: function(d) {

             return  d.getFullYear() + '-' +
                    ("0" + (d.getMonth() + 1)).slice(-2) + '-' +
                    ("0" + (d.getDate())).slice(-2);
            }
        })
    }

    // function get_awal_tanggal(val) {
    //     var awal_tanggal = moment(val).format('YYYY-MM-DD');
    //     var akhir_tanggal = $('#akhir-tanggal').val();
    //
    //     // if (awal_tanggal > moment(Date.now()).format('DD-MMM-YYYY')) {
    //     //     swal('', 'Tanggal Awal tidak bisa lebih dari Tanggal Sekarang', 'warning');
    //     //     $('#awal-tanggal').val("").bootstrapMaterialDatePicker('update');
    //     // }
    // }

    // function get_akhir_tanggal(val) {
    //     var awal_tanggal =  $('#awal-tanggal').val();
    //     var akhir_tanggal = moment(val).format('YYYY-MM-DD');
    //
    //     // if (akhir_tanggal > moment(Date.now()).format('DD-MMM-YYYY')) {
    //     //     swal('', 'Tanggal Akhir tidak bisa lebih dari Tanggal Sekarang', 'warning');
    //     //     $('#akhir-tanggal').val("").bootstrapMaterialDatePicker('update');
    //     // }
    // }

    $("#filter-btn").click(function() {
        $('#modal-loader').modal({backdrop: 'static', keyboard: false});

        var awal_tanggal = $('#awal-tanggal').val();
        var akhir_tanggal = $('#akhir-tanggal').val();

        var awal_tanggal_convert = moment(awal_tanggal).format('YYYY-MM-DD');
        var akhir_tanggal_convert = moment(akhir_tanggal).format('YYYY-MM-DD');

        var jenis_pajak = $('#jenis-pajak').val();

        $.ajax({
            url: '/petugas/filter-awal-akhir-tanggal',
            type: 'GET',
            data: {
                awal_tanggal: awal_tanggal_convert,
                akhir_tanggal: akhir_tanggal_convert,
                awal_tanggal_semua_jenis_pajak: $('#awal-tanggal').val(),
                akhir_tanggal_semua_jenis_pajak: $('#akhir-tanggal').val(),
                jenis_pajak: jenis_pajak,
            }
        }).done(function(data) {
            $('#statistik-penjualan-barang-harian').empty();
            $('#statistik-omzet-harian').empty();
            $('#modal-loader').modal('hide');
            if(data.exists) {
                $('.container-omset-pembayaran').css('display','block');

                $('.container-total-dilaporkan').css('display','block');
                $('.container-total-pembayaran').css('display','block');
                $('.container-total-transaksi').css('display','block');
                $('.container-total-pelayanan-belum-selesai').css('display','block');
                $('.container-total-pelayanan-selesai').css('display','block');

                $('.container-statistik-penjualan-barang-harian').css('display', 'block');
                $('.container-statistik-omzet-harian').css('display', 'block');

                $('#tbody').html(data.tr);
                $('#total-transaksi').html(data.total_transaksi);
                $('#total-pembayaran').html(data.total_pembayaran);
                $('#total-dilaporkan').html(data.total_dilaporkan);
                $('#total-pelayanan-selesai').html(data.total_pelayanan_selesai);
                $('#total-pelayanan-belum-selesai').html(data.total_pelayanan_belum_selesai);

                if(data.data_statistik_array_json.length == 2) {
                    $('.container-statistik-penjualan-barang-harian').css('display', 'none');
                } else {
                    $('.container-statistik-penjualan-barang-harian').css('display', 'block');
                    get_area_chart_statistik_penjualan_barang_harian(data.data_statistik_array_json);
                }

                if(data.data_statistik_msptpd_sp2d_array_json.length == 2) {
                    $('.container-statistik-omzet-harian').css('display', 'none');
                } else {
                    $('.container-statistik-omzet-harian').css('display', 'block');
                    get_area_chart_statistik_omzet_harian(data.data_statistik_msptpd_sp2d_array_json);
                }

                swal('', 'Data ditemukan!', 'success');
            } else {
                $('.container-omset-pembayaran').css('display','none');

                $('.container-total-dilaporkan').css('display','none');
                $('.container-total-pembayaran').css('display','none');
                $('.container-total-transaksi').css('display','none');
                $('.container-total-pelayanan-selesai').css('display','none');
                $('.container-total-pelayanan-belum-selesai').css('display','none');

                $('.container-statistik-penjualan-barang-harian').css('display', 'none');
                $('.container-statistik-omzet-harian').css('display', 'none');

                swal('', 'Data tidak ada!', 'error');
            }
        }).fail(function(data) {
            $('.container-omset-pembayaran').css('display','none');

            $('.container-total-dilaporkan').css('display','none');
            $('.container-total-pembayaran').css('display','none');
            $('.container-total-transaksi').css('display','none');
            $('.container-total-pelayanan-selesai').css('display','none');
            $('.container-total-pelayanan-belum-selesai').css('display','none');

            $('.container-statistik-penjualan-barang-harian').css('display', 'none');
            $('.container-statistik-omzet-harian').css('display', 'none');

            $('#modal-loader').modal('hide');
            swal('', 'Data tidak ada!', 'error');
        })
    })

    if($("#jenis-pajak").val() === "all") {
        $.ajax({
            url: '/petugas/filter-all',
            type: 'GET'
        })
        .done(function(data) {
            $('.container-omset-pembayaran').css('display','block');

            $('.container-total-dilaporkan').css('display','block');
            $('.container-total-pembayaran').css('display','block');
            $('.container-total-transaksi').css('display','block');
            $('.container-total-pelayanan-belum-selesai').css('display','block');
            $('.container-total-pelayanan-selesai').css('display','block');

            $('.container-statistik-penjualan-barang-harian').css('display', 'block');
            $('.container-statistik-omzet-harian').css('display', 'block');

            $('#tbody').html(data.tr);
            $('#total-transaksi').html(data.total_transaksi);
            $('#total-pembayaran').html(data.total_pembayaran);
            $('#total-dilaporkan').html(data.total_dilaporkan);
            $('#total-pelayanan-selesai').html(data.total_pelayanan_selesai);
            $('#total-pelayanan-belum-selesai').html(data.total_pelayanan_belum_selesai);

            get_area_chart_statistik_penjualan_barang_harian(data.data_statistik_array_json);
            get_area_chart_statistik_omzet_harian(data.data_statistik_msptpd_sp2d_array_json);
        })
        .fail(function(data) {
            $('.container-omset-pembayaran').css('display','none');

            $('.container-total-dilaporkan').css('display','none');
            $('.container-total-pembayaran').css('display','none');
            $('.container-total-transaksi').css('display','none');
            $('.container-total-pelayanan-selesai').css('display','none');
            $('.container-total-pelayanan-belum-selesai').css('display','none');

            $('.container-statistik-penjualan-barang-harian').css('display', 'none');
            $('.container-statistik-omzet-harian').css('display', 'none');
        });
    }

</script>
@endpush
