@extends('layouts.registerbsb2')
@section('title', 'DAFTAR')
@section('content')
    <div class="signup-box">

        <div class="logo text-center p-t-35 p-b-30">
            <img src="{{ asset('images/bprd_logo_white.png') }}" height="100">
        </div>
        <div class="col-lg-offset-1 col-md-offset-1 col-lg-10 col-md-10 col-sm-12 col-xs-12">
            <div class="card m-b-40"
                style="background-color:#ffffff;box-shadow: 0px 6px 10px 3px rgba(0,0,0,0.3),0px -1px 5px 3px rgba(0,0,0,0.2);border-radius: 10px;">

                <form id="register_wp" method="post" action="#">
                    @csrf
                    <div class="body p-t-0 p-b-0 p-l-0 p-r-0">
                        <ul class="nav nav-tabs tab-col-none tab-nav-right text-center" role="tablist">
                            <li role="presentation" class="active" style="width: 100%;">
                                <a href="#home" data-toggle="tab"
                                    style="border-radius: 10px 10px 0 0; height: 60px; color: #5E5E5F;">
                                    Informasi Detail Reklame
                                </a>
                            </li>

                        </ul>
                        <div class="tab-content p-b-20 p-t-20 p-l-20 p-r-20">
                            <div role="tabpanel" class="tab-pane fade in active" id="home">
                                <div class="input-group">
                                    <label class="form-label">NOPD</label>

                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nopd" id="nopd" placeholder="No NOPD" style="padding: 10px;" value="{{ $dataDetail->nopd }}" readonly>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">NO SKPD</label>

                                    <div class="form-line">
                                        <input type="text" class="form-control" name="no_skpd" id="no_skpd" placeholder="No SKPD" style="padding: 10px;" value="{{ $dataDetail->no_skpd }}" readonly>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">Alamat Objek</label>
                                    <div class="form-line">
                                        <textarea class="form-control" name="alamat_pasang" id="alamat_pasang" placeholder="Alamat pasang" style="padding: 10px;" readonly>{{ $dataDetail->alamat_pasang.', '.$dataDetail->namakelurahan.', '.$dataDetail->namakecamatan.', '.$dataDetail->namawilayah }}</textarea>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">Tanggal Awal - Tanggal Akhir</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="tanggal_awal" id="tanggal_awal" placeholder="Tanggal pasang awal" style="padding: 10px;" value="{{ \Carbon\Carbon::parse($dataDetail->pasang_awal)->format('Y-m-d') }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-line">
                                                <input type="text" class="form-control" name="tanggal_akhir" id="tanggal_akhir" placeholder="Tanggal pasang awal" style="padding: 10px;" value="{{ \Carbon\Carbon::parse($dataDetail->pasang_akhir)->format('Y-m-d') }}" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">Teks Reklame</label>
                                    <div class="form-line">
                                        <textarea class="form-control" name="teks_reklame" id="teks_reklame" placeholder="Reks Reklame" style="padding: 10px;" readonly>{{ $dataDetail->teks }}</textarea>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">Luas</label>
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="luas_reklame" id="luas_reklame" placeholder="Luas Reklame" style="padding: 10px;" value="{{ $dataDetail->luas }}" readonly>
                                    </div>
                                </div>
                                <div class="input-group">
                                    <label class="form-label">Status Bayar</label>
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="status_bayar" id="status_bayar" placeholder="Luas Reklame" style="padding: 10px;" value="{{ $dataDetail->status_bayar }}" readonly>
                                    </div>
                                </div>

                                <h4>Histori Objek Pajak </h4>
                                <hr>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="histori-table" width="100%">
                                        <thead>
                                            <tr>
                                                {{-- <th>Kode Daftar</th> --}}
                                                <th>No Penetapan</th>
                                                <th>Tanggal Terbit</th>
                                                <th>Text</th>
                                                <th>Pasang Awal</th>
                                                <th>Pasang Akhir</th>
                                                <th>Luas</th>
                                                <th>Muka</th>
                                            </tr>
                                        </thead>
                                        @if (!empty($list_penetapan))
                                            <tbody>
                                                @foreach ($list_penetapan as $item)
                                                    <tr>
                                                        {{-- <td>{{ $item->kodedaftar }}</td> --}}
                                                        <td>{{ $item->nomorpenetapan }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->tglterbit)->format('d M Y') }}</td>
                                                        <td>{{ $item->teks }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->pasang_awal)->format('d M Y') }}</td>
                                                        <td>{{ \Carbon\Carbon::parse($item->pasang_akhir)->format('d M Y') }}</td>
                                                        <td>{{ $item->luas }}</td>
                                                        <td>{{ $item->muka }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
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
                <a href="https://www.facebook.com/Humaspajakjakarta" target="_blank"
                    class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-facebook-square"></i></a>
                <a href="https://www.instagram.com/humaspajakjakarta" target="_blank"
                    class="p-t-15 p-l-15 p-r-15 p-b-15"><i class="fa fa-instagram"></i></a>
                <a href="https://twitter.com/humaspajakjkt" target="_blank" class="p-t-15 p-l-15 p-r-15 p-b-15"><i
                        class="fa fa-twitter-square"></i></a>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- Sweetalert Css -->
    <link href="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet" />
    <!-- JQuery DataTable Css -->
    <link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
    <!-- Bootstrap Select Css -->
    <link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
    <!-- Bootstrap Material Datetime Picker Css -->
    <link
        href="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet" />
    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery/jquery.min.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-validation/localization/messages_id.js"></script>
    <!-- SweetAlert Plugin Js -->
    <script src="{{ asset('template/adminbsb/plugins/sweetalert/sweetalert.min.js') }}"></script>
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
    </style>
@endpush

@push('script')
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>

    <!-- Moment Plugin JS -->
    <script src="{{ asset('template/adminbsb') }}/plugins/momentjs/moment.js"></script>
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
    <script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
    <script
        src="{{ asset('template/adminbsb') }}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js">
    </script>
    <script type="text/javascript">
        $(function() {
            var t = $('#histori-table').DataTable({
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
            }
            });
            // update_dtpembayaran();
            // update_dtpelayanan();
        })
    </script>
@endpush
