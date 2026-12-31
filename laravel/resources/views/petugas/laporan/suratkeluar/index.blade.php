@extends('layouts.homebsbpetugas')
@section('title', 'Tanda Tangan Digital Surat Keluar')

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <div class="row clearfix">
                    <div class="col-xs-12 col-sm-6">
                        <h2>Rekapitulasi Surat Keluar</h2>
                    </div>
                </div>
            </div>
            <div class="body">
                <div class="row">
                    <div class="col-md-12 m-b-0">
                        <h4>Filter Berdasarkan</h4><hr>
                    </div>
                    <form>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Kategori Surat</label>
                            <div class="input-group">
                                {{ Form::select('kategori_surat_id', [null=>'-- Pilih Kategori Surat --']+kategorisurat(), $preload['kategori_surat_id'], ['class'=>'form-control show-tick', 'id'=>'kategori_surat_id']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tanggal Surat</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="text" class="datepicker form-control" name="tgl_surat" id="tgl_surat" placeholder="Tanggal Surat" value="{{$preload['tgl_surat']}}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Tipe Penerima Surat</label>
                            <div class="input-group">
                                {{ Form::select('tipe_penerima_id', [null=>'-- Pilih Tipe Penerima Surat --']+tipepenerimasurat(), $preload['tipe_penerima_id'], ['class'=>'form-control show-tick', 'id'=>'tipe_penerima_id']) }}
                            </div>
                        </div>
                        <div class="col-md-3 m-b-0">
                            <label class="form-label">Status Valid</label>
                            <div class="input-group">
                                {{ Form::select('valid_surat_id', [null=>'-- Pilih Status Valid Surat --']+statusvalidsurat(), $preload['valid_surat_id'], ['class'=>'form-control show-tick', 'id'=>'valid_surat_id']) }}
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label">Tipe File Download</label>
                                    <select name="download_type" id="download_type" class="form-control show-tick">
                                        <option value="xlsx">Excel</option>
                                        <option value="csv">CSV</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <div class="row">
                                        <div class="col-md-6" style="margin-top: 20px">
                                            <button onclick="handlerExport()" type="button" class="btn btn-primary waves-effect pull-right">Export</button>
                                        </div>
                                        <div class="col-md-6" style="margin-top: 20px">
                                            <button type="submit" class="btn btn-primary waves-effect pull-right">Submit Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="row">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover dataTable" id="ttdsk-table">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th>Tanggal Surat</th>
                                    <th>Pembuat Surat</th>
                                    <th>Tipe Penerima</th>
                                    <th>Nomor Surat</th>
                                    <th>Perihal</th>
                                    <th>BIDANG</th>
                                    <th>Kevalidan Surat</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list_surat as $surat)
                                <tr class="row-surat">
                                    <td>{{$surat->kategori->keterangan_kategori}}</td>
                                    <td><span style="display:none;">{{$surat->tgl_surat}}</span>{{date("d-m-Y", strtotime($surat->tgl_surat))}}</td>
                                    <td>{{$surat->pembuatSurat->nama}} ({{$surat->pembuatSurat->username}})</td>
                                    <td>{{$surat->tipePenerima->keterangan_penerima}}</td>
                                    <td>{{$surat->nomor_surat}}</td>
                                    <td>{{$surat->perihal_surat}}</td>
                                    <td>{{$surat->bidangid}}</td>
                                    <td>{{$surat->is_not_valid == '0' ? 'Valid' : 'Tidak Valid'}}</td>
                                    <td>
                                        <a href="javascript:void(0);" title="Detail Surat" onclick="detail_surat('{{$surat->m_surat_id}}')"><i class="glyphicon glyphicon-th-list"></i></a>
                                        &nbsp;<a href="javascript:void(0);" title="Update Penerima Surat" onclick="get_file('{{$surat->nip_pembuat_surat}}')"><i class="glyphicon glyphicon-envelope"></i></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="row">
                    <div class="row clearfix">
                        <div class="col-xs-12">
                            <form id="ttdsk-button" style="margin-top: 15px">
                                <button type="submit" id="ttd-btn" class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px" disabled>Tanda Tangani Surat</button>
                                <button type="submit" id="reject-btn" class="btn btn-lg btn-primary waves-effect pull-right" style="margin-right: 10px" disabled>Reject Surat</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Surat -->
<div class="modal fade" id="modal-detail" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Surat Keluar</h4>
            </div>
            <div class="modal-body">
                <div class="text-center">
                    <img src="{{asset('images/loader.gif')}}" id="detail-loader"><br>
                </div>
                <div id="detail-content">
                    <h5>Penerima Surat</h5>
                    <table id="detail-penerima" class="table table-bordered table-hover table-striped"></table>
                    <h5>Pemaraf Serta</h5>
                    <table id="detail-pemaraf" class="table table-bordered table-hover table-striped"></table>
                    <h5>Penandatangan</h5>
                    <table>
                        <tr>
                            <th>NIP</th>
                            <td id="detail-nip_ttde"></td>
                        </tr>
                        <tr>
                            <th>Nama</th>
                            <td id="detail-nama_ttde"></td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td id="detail-jabatan_ttde"></td>
                        </tr>
                        <tr>
                            <th>Posisi Tanda Tangan Elektronik</th>
                            <td id="detail-posisi-ttd"></td>
                        </tr>
                        <tr>
                            <th>Status Surat</th>
                            <td id="detail-status_surat"></td>
                        </tr>
                        <tr>
                            <th>Status Valid Surat</th>
                            <td id="detail-status_valid_surat"></td>
                        </tr>
                    </table>
                    <br>
                    <hr>
                    <table class="table table-hover table-striped table-bordered">
                        <tr>
                            <th>Tanggal Rekam</th>
                            <td id="detail-tgl_rekam"></td>
                        </tr>
                        <tr>
                            <th>NIP Pembuat</th>
                            <td id="detail-nip_pembuat_surat"></td>
                        </tr>
                        <tr>
                            <th>Kategori Surat</th>
                            <td id="detail-kategori_surat"></td>
                        </tr>
                        <tr>
                            <th>Nomor Surat</th>
                            <td id="detail-nomor_surat"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Surat</th>
                            <td id="detail-tgl_surat"></td>
                        </tr>
                        <tr>
                            <th>Perihal</th>
                            <td id="detail-perihal_surat"></td>
                        </tr>
                        <tr>
                            <th>Tipe Penerima</th>
                            <td id="detail-tipe_penerima"></td>
                        </tr>
                        <tr>
                            <th>File Dokumen</th>
                            <td id="detail-nama_file"></td>
                        </tr>
                        <tr>
                            <th>Jenis Pajak</th>
                            <td id="detail-jenis_pajak"></td>
                        </tr>
                        <tr>
                            <th>NOPD</th>
                            <td id="detail-nopd"></td>
                        </tr>
                        <tr>
                            <th>NPWPD</th>
                            <td id="detail-npwpd"></td>
                        </tr>
                        <tr>
                            <th>Nomor Ketetapan</th>
                            <td id="detail-nomor_ketetapan"></td>
                        </tr>
                        <tr>
                            <th>Nilai Ketetapan</th>
                            <td id="detail-nilai_ketetapan"></td>
                        </tr>
                        <tr>
                            <th>Pesan Reject</th>
                            <td id="detail-rejector"></td>
                        </tr>
                        <tr>
                            <th>Keterangan</th>
                            <td id="detail-keterangan"></td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link waves-effect pull-right" data-dismiss="modal">CLOSE</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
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
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Moment Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- Bootstrap Material Datetime Picker Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
<!-- Custom JS -->
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {
        $('.datepicker').bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            clearButton: true,
            weekStart: 1,
            time: false,
            lang: 'id-ID'
        });

        $('#ttdsk-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [],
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
        });
    })

    function detail_surat(id) {
        $('#modal-detail').modal('show');
        $('#detail-loader').show();
        $('#detail-content').hide();
        //$('#detail-content').empty(); 
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/ttdsk/detail') }}",
            success: function(data) {
                if(data.status_surat_id == "2" || (parseInt(data.m_surat_id_reject) == data.m_surat_id) ){
                  $('#detail-rejector').html('<a href="javascript:void(0);"  class="btn btn-danger btn-xs" '+'title="Detail Rejector" onclick="detail_rejector('+ data.m_surat_id +')">'+
                   'Detail Rejector</a>');
                }else{
                    $('#detail-rejector').html('');
                }

               

                $('#detail-tgl_rekam').html(data.tgl_rekam);
                $('#detail-nip_pembuat_surat').html(data.nip_pembuat_surat);
                $('#detail-kategori_surat').html(data.kategori_surat);
                $('#detail-tgl_surat').html(data.tgl_surat);
                $('#detail-nomor_surat').html(data.nomor_surat);
                $('#detail-perihal_surat').html(data.perihal_surat);
                $('#detail-tipe_penerima').html(data.penerima_tipe);
                $('#detail-nama_file').html(data.file_surat);
                $('#detail-jenis_pajak').html(data.jenis_pajak);
                $('#detail-nopd').html(data.nopd);
                $('#detail-npwpd').html(data.npwpd);
                $('#detail-nomor_ketetapan').html(data.nomor_ketetapan);
                $('#detail-nilai_ketetapan').html(data.nilai_ketetapan);
                $('#detail-keterangan').html(data.keterangan);
                $('#detail-penerima').html(data.penerima);
                $('#detail-pemaraf').html(data.pemaraf);
                $('#detail-nip_ttde').html(data.nip_ttde);
                $('#detail-nama_ttde').html(data.nama_ttde);
                $('#detail-jabatan_ttde').html(data.jabatan_ttde);
                $('#detail-status_surat').html(data.status_surat);
                $('#detail-status_valid_surat').html(data.status_valid);
                $('#detail-content').show();
                $('#detail-loader').hide();
            },
            error: function(data) {
                console.log(data);
                $('#detail-loader').hide();
            }
        });
    }

    const handlerExport = () => {
        let kategori_surat_id = $('#kategori_surat_id').val();
        let tgl_surat = $('#tgl_surat').val();
        let tipe_penerima_id = $('#tipe_penerima_id').val();
        let valid_surat_id = $('#valid_surat_id').val();
        let kantor_id = $('#kantor_id').val();
        let download_type = $('#download_type').val();

        window.open(`{{ url("petugas/rekap/sk/export") }}?kategori_surat_id=${kategori_surat_id}&tgl_surat=${tgl_surat}&valid_surat_id=${valid_surat_id}&kantor_id=${kantor_id}&tipe_penerima_id=${tipe_penerima_id}&download_type=${download_type}`, '_blank')
    }

    const get_file = (nip) => {
        window.open(`{{ url("petugas/rekap/sk/get_file_sk") }}/${nip}`, '_blank')
    }

    var oTable = $('#ttdsk-table').dataTable({
        stateSave: true
    });

    var allPages = oTable.fnGetNodes();

    $.fn.dataTable.ext.errMode = 'none';

    $('#select-all').on('click', function(){
        if ($(this).hasClass('allChecked')) {
            $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', false);
        } else {
            $('input[type="checkbox"]:not(:disabled)', allPages).prop('checked', true);
        }
        $(this).toggleClass('allChecked');
        updateCheckbox()
    });

    $("form button[type=submit]").click(function() {
        $("button[type=submit]", $(this).parents("form")).removeAttr("clicked");
        $(this).attr("clicked", "true");
    });

    $('#ttdsk-table tbody').on('change', 'input[type="checkbox"]', function() {
        updateCheckbox()
    });

    $('#ttdsk-button').on('submit', function(e){
        var button = $("button[type=submit][clicked=true]").attr("id");
        var data = []
        $('input[type="checkbox"][id^="dt-row-"]:not(:disabled)', allPages).each(function() {
            if (this.checked) {
               data.push(this.id.replace('disabled', '').replace('dt-row-', ''))
            }            
        });
        if (button === 'ttd-btn') {
            swal({
                title: "Tanda Tangani Surat!",
                text: "Masukkan Passphrase TTE Anda.",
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
                    swal.showInputError("Isi dong Passphrase-nya!"); return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {_token: '{{ csrf_token() }}', data: data, passphrase: inputValue},
                    url: "{{ url('petugas/ttdsk/ttde_surat_bulk') }}",
                    success: function(data) {
                        if (data.success) {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: "success",
                            }, function() {
                                location.reload();
                            })
                        } else {
                            swal("Gagal!", data.message, "error");
                        }
                    },
                    error: function(data) {
                        console.log(data);
                        swal.showInputError("Koneksi Gagal! Silahkan coba lagi."); return false
                    }
                });
            });
        } else {
            swal({
                title: "Tolak Surat!",
                text: "Surat ini mau ditolak?",
                type: "input",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                closeOnConfirm: false,
                confirmButtonText: "Ya",
                cancelButtonText: "Batal",
                showLoaderOnConfirm: true,
                inputPlaceholder: "Alasan ditolak?"
            }, function (inputValue) {
                if (inputValue === false) return false;
                if (inputValue === "") {
                    swal.showInputError("Alasan ditolaknya kenapa?"); return false
                }
                $.ajax({
                    type: "POST",
                    dataType: "json",
                    data: {_token: '{{ csrf_token() }}', data: data, keterangan: inputValue},
                    url: "{{ url('petugas/ttdsk/reject_ttde_surat_bulk') }}",
                    success: function(data) {
                        if (data.success) {
                            swal({
                                title: "Berhasil!",
                                text: data.message,
                                type: "success",
                            }, function() {
                                location.reload();
                            })
                        } else {
                            swal("Gagal!", data.message, "error");
                        }
                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            });
        }
        e.preventDefault();
    });

</script>
@endpush