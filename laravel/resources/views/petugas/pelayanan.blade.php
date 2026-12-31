@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">PELAYANAN PAJAK</h1>
    </div>
</div>
@endsection
@section('content')
@include('common.status')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    PELAYANAN PAJAK
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-6">
                        <label class="form-label" for="user-group">Jenis Pajak</label>
                        <div class="form-group">
                            <div class="form-line">
                                {{-- Form::select('jenispajak', [null=>"-- Pilih Jenis Pajak --"]+jenispajak(), $jenisPajak, ['class'=>'form-control show-tick', 'id'=>'jenispajak', 'onchange'=>'update_pelayanan(this.value);update_status_permohonan();']) --}}
                                {{ Form::select('jenispajak', [null=>"-- Pilih Jenis Pajak --"] + $allowedJenisPajak->toArray(), $jenisPajak, ['class'=>'form-control show-tick', 'id'=>'jenispajak', 'onchange'=>'update_pelayanan(this.value);update_status_permohonan();']) }}
                            </div>
                            <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:none" id="loadingState">
                        </div>
                        <label class="form-label" for="user-group">Jenis Pelayanan</label>
                        <div class="form-group">
                            <div class="form-line">
                                {{ Form::select('jenispelayanan', [null=>"-- Pilih Jenis Pelayanan --"] , null, ['class'=>'form-control show-tick', 'id'=>'pelayanan', 'onchange'=>'update_table(this.value);']) }}
                            </div>
                        </div>
                        <div style="display: none" id="status_permohonan">
                            <label class="form-label" for="user-group">Status</label>
                            <div class="form-group">
                                <div class="form-line">
                                    <select class="js-example-basic-multiple" multiple="multiple" id="ref_status" onchange="update_table()">
                                        {{-- <option value="AL">Alabama</option>
                                        <option value="WY">Wyoming</option> --}}
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div style="display: none" id="status_permohonan_bphtb">
                            <label class="form-label" for="user-group">Status BPHTB</label>
                            <div class="form-group">
                                <div class="form-line">
                                    {{ Form::select('ref_status_bphtb', [null=>"-- Pilih Status --"] , null, ['class'=>'form-control show-tick', 'id'=>'ref_status_bphtb', 'onchange'=>'update_table();']) }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row clearfix">
                    <div class="table-responsive">
                        <!-- DATA TABLE PELAYANAN -->
                        <div id="dt-pelayanan">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table">
                                <thead>
                                    <tr>
                                        <th>NOP</th>
                                        <th>No Ketetapan</th>
                                        <th>Tanggal Input</th>
                                        <th>Tanggal Kirim</th>
                                        <th>Jenis Permohonan</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <!-- END DATA TABLE PELAYANAN -->
                        <!-- DATA TABLE PENELITIAN VALIDASI BPHTB -->
                        <div id="dt-bphtb" style="display: none;">
                            <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>NOPD</th>
                                        <th>Nama Wajib Pajak</th>
                                        <th>No Objek Pajak</th>
                                        <th>Tanggal Input</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                        <!-- END DATA TABLE PENELITIAN VALIDASI BPHTB -->
                         <!-- DATA TABLE PENGURANGAN PBB -->
                         <div id="dt-pbb" style="display: none;">
                            <table class="table table-bordered table-striped table-hover dataTable" id="pbb-table" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th>No Pelayanan</th>
                                        <th>NOP PBB</th>
                                        <th>Tgl Permohonan</th>
                                        <th>Tgl Kirim</th>
                                        <th>NIK/NPWP</th>
                                        <th>Nama Pemohon</th>
                                        <th>Status</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                            <tbody>
                            </tbody>
                            </table>
                        </div>
                        <!-- END DATA TABLE PENGURANGAN PBB -->


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL SK-->
<div class="modal fade" id="foto-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Dokumen Hasil  </h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-foto" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-foto">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                    <hr>
                    <p>
                        <h4>I. Identitas Wajib Pajak :</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">No Pelayanan</th>
                                <td id ="no_pelayanan_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Jenis Pajak</th>
                                <td id ="nama_pajak_sk" ></td>
                            </tr>



                            <tr>
                                <th width="200">Jenis Pelayanan</th>
                                <td id ="nama_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Jenis Sub Pelayanan</th>
                                <td id ="nm_pelayanan_detail" ></td>
                            </tr>

                            <tr>
                                <th width="200">NIK/NPWP Wajib Pajak</th>
                                <td id ="nik_npwp_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Nama Wajib Pajak</th>
                                <td id ="nama_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Wajib Pajak</th>
                                <td id ="alamat_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">RT </th>
                                <td id ="rt_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">RW </th>
                                <td id ="rw_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan </th>
                                <td id ="kec_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan </th>
                                <td id ="kel_pemohon_sk" ></td>
                            </tr>
                        </table>
                        <h4>II. Data Objek :</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">


                            <tr>
                                <th width="200">Nama Objek Pajak </th>
                                <td id ="nama_op_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Objek </th>
                                <td id ="alamat_objek_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Provinsi </th>
                                <td> DKI Jakarta</td>
                            </tr>

                            <tr>
                                <th width="200">Kab/Kota </th>
                                <td  id=dati2_objek_sk> </td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan </th>
                                <td  id=kec_objek_sk> </td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan </th>
                                <td  id=kel_objek_sk> </td>
                            </tr>

                            <tr>
                                <th width="200">NPWPD </th>
                                <td id ="npwpd_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">NOPD </th>
                                <td id ="nopd_pemohon_sk" ></td>
                            </tr>



                            <tr>
                                <th width="200">No Ketetapan </th>
                                <td id ="no_ketetapan_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">NIP Petugas Upload </th>
                                <td id ="nip_upload" ></td>
                            </tr>

                            <tr>
                                <th width="200">Tanggal Approve </th>
                                <td id ="tgl_approve_sk" ></td>
                            </tr>

                        </table>


                         <h4>III. Dokumen / SK :</h4>
                        <hr>
                        <div id="datapendukung_sk"></div>
                    </p>
                </div>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        {{-- <button center id="tombol-tutup">CLOSE</button> --}}
        </div>

        </div>
    </div>
</div>


<p style="color: red"></p>

<!-- Pesan Petugas -->
<div class="modal fade" id="pesan-petugas-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title">Pesan Petugas</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_petugas"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Respon</th>
                        <td id="pesan_tgl_respon"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Approve</th>
                        <td id="pesan_tgl_approve"></td>
                    </tr>
                    <tr>
                        <th>NIP Pemroses</th>
                        <td id="pesan_nip_pemroses"></td>
                    </tr>
                </table>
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
               Please Wait... <br>
                Loading Data...
            </div>
        </div>
    </div>
</div>

@include('petugas.modalpelayanan')
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
{{-- TAMBAH UNTUK SELECT 2  --}}
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">
    // SCRIPT JS SELECT 2
    $(".js-example-basic-multiple").select2();

    $('#pelayanan-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });
    $('#bphtb-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });
    $('#pbb-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });
    $(document).ready(function() {
        var jenispajak = $('#jenispajak').val();
        if (jenispajak > 0) {
            update_pelayanan(jenispajak);
        }
    })
    var pelayanan = $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        search: {
            "search": "{{ $pelayanan && $pelayanan->nop ? $pelayanan->nop : '' }}"
        },
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "nop"},
            {data: "no_ketetapan_lama"},
            {data: "tgl_entri"},
            {data: "tglkirimkode"},
            {data: "jenispermohonan"},
            {data: "status", searchable: false},
            {data: "info", searchable: false, orderable: false}
        ],
        "aaSorting": []
    });

    var bphtb = $('#bphtb-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ordering: true,
        search: {
            "search": "{{ $bphtb && $bphtb->nop ? $bphtb->nop : '' }}"
        },
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "nopd"},
            {data: "NAMA"},
            {data: "nop_pbb"},
            {data: "tgl_rekam"},
            {data: "keterangan"},
            {data: "info", searchable: false, orderable: false}
        ],
        order: [[ 3, "desc" ], [ 4, "asc" ]]
    });

    var pbb = $('#pbb-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        serverSide: true,
        processing: true,
        ajax:{
            url: "{{url('petugas/pelayanan/get_dtempty')}}",
            dataType: "json",
            type: "POST",
            data:{ _token: "{{csrf_token()}}"}
        },
        columns: [
            {data: "no_pelayanan"},
            {data: "nopd_pemohon"},
            {data: "tgl_permohonan"},
            {data: "tgl_kirim"},
            {data: "nik_npwp_pemohon"},
            {data: "nama_pemohon"},
            {data: "status"},
            {data: "info", searchable: false, orderable: false}
        ]
    });

    var update_pelayanan = function(jenispajakid) {
        // alert(jenispajakid)
        $('#loadingState').show();
        $.get('{{ url("ref/pelayanan") }}?jenispajakid=' + jenispajakid, function(data) {
            console.log(data)
            $('#pelayanan').html(data);
            $('#pelayanan').selectpicker('refresh');
            update_table(jenispajakid);
            $('#loadingState').hide();
        });
    }

    function update_status_permohonan(){

        var jenispajak = $('#jenispajak').val();

        if (jenispajak == 11) {
            $('#loadingState').show();
            $.ajax({
                type: "get",
                url: "{{ url('petugas/pelayanan/get_status_permohonan_bphtb') }}",
                success: function(data) {
                    console.log(data)
                $('#ref_status_bphtb').html(data);
                $('#ref_status_bphtb').selectpicker('refresh');
                //update_table(jenispajak);
                $('#loadingState').hide();
                },
                error: function(data) {
                    console.log(data);
                    $('#load'+id).hide();
                    $('#info'+id).show();
                }
            });
        }else{
            $('#loadingState').show();
            $.ajax({
                type: "get",
                url: "{{ url('petugas/pelayanan/get_status_permohonan') }}",
                success: function(data) {
                    console.log(data)
                $('#ref_status').html(data);
                // $('#pelayanan').selectpicker('refresh');
                // update_table(jenispajakid);
                $('#loadingState').hide();
                },
                error: function(data) {
                    console.log(data);
                    $('#load'+id).hide();
                    $('#info'+id).show();
                }
            });
        }


    }

    function update_table(jenispajak) {
        var jenispajak = $('#jenispajak').val();
        var pelayananid = $('#pelayanan').val();
        var ref_status;

        if (jenispajak == 11) {
            let cek_status = $('#ref_status_bphtb').val();

            if(cek_status == ''){
                ref_status = 'x';
            } else {
                ref_status = cek_status;
            }
        }else{
            let cek_status = $('#ref_status').val();
            if(cek_status == null){
                ref_status = 'x';
            } else {
                ref_status = cek_status;
            }
        }

        if (pelayananid != null) {
            if (pelayananid == 18) {
                $('#dt-bphtb').show();
                $('#dt-pbb').hide();
                $('#status_permohonan_bphtb').show();
                $('#status_permohonan').hide();
                $('#dt-pelayanan').hide();
                bphtb.ajax.url("{{url('petugas/pelayanan/get_dtbphtbnew')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
                // bphtb.ajax.url("{{url('petugas/pelayanan/get_dtbphtb')}}").load();

            } else if (pelayananid == 31) {
                $('#dt-bphtb').show();
                $('#dt-pbb').hide();
                $('#status_permohonan').hide();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                bphtb.ajax.url("{{url('petugas/pelayanan/get_dtbphtbnew/pembebasan')}}").load();
            } else if (pelayananid == 162) {
                $('#dt-bphtb').show();
                $('#dt-pbb').hide();
                $('#status_permohonan').hide();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                bphtb.ajax.url("{{url('petugas/pelayanan/get_dtbphtbnew/pengurangan')}}").load();
            } else if (pelayananid == 14007) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 21) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 14018) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 14005) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 14013) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 14015) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            } else if (pelayananid == 14002) {
                $('#dt-bphtb').hide();
                $('#dt-pbb').show();
                $('#status_permohonan').show();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').hide();
                pbb.ajax.url("{{url('petugas/pelayanan/get_dtpbb/')}}/"+jenispajak+"/"+pelayananid+"/"+ref_status).load();
            }
             else {
                $('#dt-bphtb').hide();
                $('#dt-pbb').hide();
                $('#status_permohonan').hide();
                $('#status_permohonan_bphtb').hide();
                $('#dt-pelayanan').show();
                pelayanan.ajax.url("{{url('petugas/pelayanan/get_dtpelayanan/')}}/"+jenispajak+"/"+pelayananid).load();
            }
        }
    }
    //PEMINDAHBUKUAN
    function pemindahbukuan(id){
        $('#load'+id).show();
        $('#info'+id).hide();
        $('#verif').hide();
        $('#verif2').hide();
        $('#verif3').hide();
        $('#verif4').hide();
        $('#verif5').hide();
        $('#verif6').hide();
        $('#bphtb_tujuan').empty();
        $('#id_nopd_tujuan').empty();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/bphtb/pemindahanbukuan_cek') }}",
            success: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                $('#id_wil_sumber').html(data.id_wil);
                $('#nop').html(data.nopd);
                $('#bphtb_sumber').html(data.bphtb_harus_dibayar_sspd);
                $('#id_nopd_sumber').html(data.id_nopd);
                $('#pemindahbukuan').modal('show');
            },
            error: function(data) {
                console.log(data);
                $('#load'+id).hide();
                $('#info'+id).show();
            }
        });
    }

    //SAAT KLIK CEK
    function cekbphtb(id) {
        $('#loadingpbk').show();
        $('#load'+id).show();
        $('#info'+id).hide();
        var cek = $('#bphtb_tujuan1').val();
        var ceksumber = $('#nop').text();
        if(cek==ceksumber){
            $('#verif2').show();
        }else{
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', cek:cek},
                url: "{{ url('petugas/pelayanan/bphtb/pemindahanbukuan') }}",
                success: function(data){
                    $('#verif3').hide();
                    var id_wil_sumber = $('#id_wil_sumber').text();
                    var id_wil_tujuan = data.id_wil;
                    if(id_wil_sumber != id_wil_tujuan){
                        $('#verif5').show();
                        $('#loadingpbk').hide();
                    }
                    if(data.id_status_sspd == 2 || data.id_status_sspd == 4) {
                        $('#sspdtujuan').html(data.id_status_sspd);
                        $('#bphtb_tujuan').html(data.bphtb_harus_dibayar_sspd);
                        $('#id_nopd_tujuan').html(data.id_nopd);
                        $('#id_wil_tujuan').html(data.id_wil);
                        $('#verif4').hide();
                        $('#loadingpbk').hide();
                    } else {
                        $('#verif4').show();
                        $('#loadingpbk').hide();
                    }
                },
                error: function(){
                    $('#verif3').show();
                    $('#id_nopd_tujuan').empty();
                    $('#bphtb_tujuan').empty();
                    $('#loadingpbk').hide();
                }
            });
        }
    }

    //SAAT KLIK PROSES
    function cekjumlah(id){
        $('#loadingpbk').show();
        var sumber = $('#bphtb_sumber').text();
        var tujuan = $('#bphtb_tujuan').text();
        var sspdtujuan = $('#sspdtujuan').text();
        var id_nopd_sumber = $('#id_nopd_sumber').text();
        var id_nopd_tujuan = $('#id_nopd_tujuan').text();
        let inputan_nopd = $('#bphtb_tujuan1').val();
        let id_wilayah_sumber = $('#id_wil_sumber').text();
        let id_wilayah_tujuan = $('#id_wil_tujuan').text();
        if(sumber != tujuan){
            $('#verif').show();
            $('#id_nopd_tujuan').empty();
            $('#bphtb_tujuan').empty();
            $('#loadingpbk').hide();
        }
        else if(sumber.length == 0 || tujuan.length == 0){
            $('#verif6').show();
            $('#id_nopd_tujuan').empty();
            $('#bphtb_tujuan').empty();
            $('#loadingpbk').hide();
        }
        else if(id_wilayah_sumber != id_wilayah_tujuan){
            $('#verif5').show();
            $('#loadingpbk').hide();
        }
        else if(inputan_nopd.length == 0){
            $('#verif6').show();
            $('#loadingpbk').hide();
        }
        else {
            update_pembukuan(id_nopd_sumber , id_nopd_tujuan, sspdtujuan);
        }
    }

    //PROSES UPDATE PEMINDAHBUKUAN
    function update_pembukuan(id_nopd_sumber, id_nopd_tujuan, sspdtujuan){
        $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', id_nopd_sumber:id_nopd_sumber , id_nopd_tujuan:id_nopd_tujuan, sspdtujuan:sspdtujuan},
                url: "{{ url('petugas/pelayanan/bphtb/updatepemindahbukuan') }}",
                success: function(data){
                    if (data.status == 'success') {
                        $('#loadingpbk').show();
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
                    } else {
                        $('#loadingpbk').hide();
                        swal("Gagal!", data.message, "error");
                    }
                },
                error: function(){
                    $('#loadingpbk').hide();
                    console.log(data);
                    swal("Gagal!", data.message, "error");
                }
            });

    }

    function detail_bphtb(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/bphtb/detail') }}",
            success: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                // A
                if(data.id_npwpd_op != null){
                $('#namawp').html(data.nama);
                $('#nikwp').html(data.npwpd_new);
                $('#npwpwp').html(data.npwp);
                $('#alamatwp').html(data.alamat);
                $('#telpwp').html(data.telepon);
                $('#emailwp').html(data.emailwp);
                $('#kebangsaan').html(data.kebangsaan);
                $('#negara_asal').html(data.negara_asal);
                $('#no_paspor').html(data.no_paspor);
                $('#propinsiwp').html(data.propinsi_huni);
                $('#kotawp').html(data.kota_huni);
                $('#kecamatanwp').html(data.kecamatan_huni);
                $('#kelurahanwp').html(data.kelurahan_huni);
                $('#namapenjual').html(data.nama_penjual);
                $('#alamatpenjual').html(data.alamat_penjual);
                }
                else {
                $('#namawp').html(data.nama);
                $('#nikwp').html(data.npwpd_new);
                $('#npwpwp').html(data.npwpd_new);
                $('#alamatwp').html(data.alamat);
                $('#telpwp').html(data.telepon);
                $('#emailwp').html(data.emailwp);
                $('#propinsiwp').html(data.propinsi_badan);
                $('#kotawp').html(data.kota_badan);
                $('#kecamatanwp').html(data.kecamatan_badan);
                $('#kelurahanwp').html(data.kelurahan_badan);
                $('#namapenjual').html(data.nama_penjual);
                $('#alamatpenjual').html(data.alamat_penjual);
                }
                // B
                $('#nop').html(data.nop);
                $('#alamatop').html(data.alamatop);
                $('#propinsiop').html(data.propinsiop);
                $('#kotaop').html(data.kotaop);
                $('#kecamatanop').html(data.kecamatanop);
                $('#kelurahanop').html(data.kelurahanop);
                $('#jenisperolehan').html(data.jenisperolehan);
                $('#nosertifikat').html(data.no_sertipikat);
                $('#tglsertifikat').html(data.tgl_sertipikat);
                $('#nm_ppat').html(data.nm_ppat);
                // C
                $('#nilaipasar').html(data.nilaipasar);
                $('#luastanah').html(data.luastanah);
                // $('#luasbangunan').html(data.luasbangunan);
                $('#luastanah1').html(data.luastanah);
                // $('#luasbangunan1').html(data.luasbangunan);
                $('#njoptanah').html(data.njoptanah);
                // $('#njopbangunan').html(data.njopbangunan);
                $('#luasnjoptanah').html(data.luasnjoptanah);
                // $('#luasnjopbangunan').html(data.luasnjopbangunan);
                $('#luastanah').html(data.luas_bumi);
                $('#luasbangunan').html(data.luasbangunan);
                $('#luastanah1').html(data.luas_bumi);
                $('#luasbangunan1').html(data.luasbangunan);
                $('#luastanahbersama1').html(data.luasbumibersama);
                $('#luasbangunanbersama1').html(data.luasbangunanbersama);
                $('#njopbumim2').html(data.njopbumim2);
                $('#njopbangunan').html(data.njopbangunan);
                $('#njopbangunanbersamam2').html(data.njopbangunanbersamam2);
                $('#njopbumibersamam2').html(data.njopbumibersamam2);
                $('#njopbumi').html(data.njopbumi);
                $('#njopbangunanm2').html(data.njopbangunanm2);
                $('#njopbumibersama').html(data.njopbumibersama);
                $('#njopbangunanbersama').html(data.njopbangunanbersama);
                $('#njoptotal').html(data.njop_total);
                $('#aphb').html(data.aphb);
                $('#pembagi_aphb').html(data.pembagi_aphb);
                $('#nilai_aphb').html(data.nilai_aphb);
                $('#npop').html(data.npop);
                $('#npopkp').html(data.npopkp);
                $('#npoptkp').html(data.npoptkp);
                $('#bphtb_terutang').html(data.bphtb_terutang);
                $('#nilai_pengenaan').html(data.nilai_pengenaan_sspd);
                $('#persen_pengurangan').html(data.persen_pengurangan);
                $('#nilai_pengurangan').html(data.nilai_pengurangan);
                $('#persen_pembebasan').html(data.persen_pembebasan);
                $('#nilai_pembebasan').html(data.nilai_pembebasan);
                $('#nilaibphtb').html(data.bphtb_harus_dibayar_sspd);
                $('#nilaibphtb1').html(data.bphtb_harus_dibayar_sspd);
                $('#terbilangbphtb').html(data.terbilangbphtb);
                $('#dokumen').html(data.dokumen);
                $('#jenisobjek').html(data.jenisobjek);
                $('#bphtb-detail').modal('show');
            },
            error: function(data) {
                console.log(data);
                $('#load'+id).hide();
                $('#info'+id).show();
            }
        });
    }


    function detail_pelayanan(id) {
        $('#loadingState-'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/master/detail') }}",
            success: function(data) {
                $("#kuasa").html(data.pelayananreklame.kuasa);

                // WAJIB PAJAK
                $('#pelayanannamawp').html(data.pelayananreklame.namawp);
                $('#pelayanannikwp').html(data.pelayananreklame.niknpwp);
                $('#pelayananalamatwp').html(data.pelayananreklame.alamatwp);
                $('#pelayananrtwp').html(data.pelayananreklame.rtwp);
                $('#pelayananrwwp').html(data.pelayananreklame.rwwp);
                $('#pelayanankelurahanwp').html(data.pelayananreklame.kelwp);
                $('#pelayanankecamatanwp').html(data.pelayananreklame.kecwp);
                $('#pelayanankotawp').html(data.pelayananreklame.dati2wp);
                $('#pelayanantelpwp').html(data.pelayananreklame.telpwp);
                $('#pelayananemailwp').html(data.pelayananreklame.email);

                // TIANG
                $('#pelayanannamatiang').html(data.pelayananreklame.namapemilik);
                $('#pelayananniktiang').html(data.pelayananreklame.niknptiang);
                $('#pelayananalamattiang').html(data.pelayananreklame.alamatpemilik);
                $('#pelayananrttiang').html(data.pelayananreklame.rtpemilik);
                $('#pelayananrwtiang').html(data.pelayananreklame.rwpemilik);
                $('#pelayanankodepostiang').html(data.pelayananreklame.kodepospemilik);
                $('#pelayanankelurahantiang').html(data.pelayananreklame.kelpemilik);
                $('#pelayanankecamatantiang').html(data.pelayananreklame.kecpemilik);
                $('#pelayanankotatiang').html(data.pelayananreklame.dati2pemilik);
                $('#pelayanantelptiang').html(data.pelayananreklame.telppemilik);

                // PRODUK
                $('#pelayanannamaproduk').html(data.pelayananreklame.namapemilikprod);
                $('#pelayanannikproduk').html(data.pelayananreklame.niknptiangprod);
                $('#pelayananalamatproduk').html(data.pelayananreklame.alamatpemilikprod);
                $('#pelayananrtproduk').html(data.pelayananreklame.rtpemilikprod);
                $('#pelayananrwproduk').html(data.pelayananreklame.rwpemilikprod);
                $('#pelayanankodeposproduk').html(data.pelayananreklame.kodepospemilikprod);
                $('#pelayanankelurahanproduk').html(data.pelayananreklame.kelpemilikprod);
                $('#pelayanankecamatanproduk').html(data.pelayananreklame.kecpemilikprod);
                $('#pelayanankotaproduk').html(data.pelayananreklame.dati2pemilikprod);
                $('#pelayanantelpproduk').html(data.pelayananreklame.telppemilikprod);

                // REKLAME
                $('#pelayananteksreklame').html(data.pelayananreklame.teksreklame);
                $('#pelayanannamajenis').html(data.pelayananreklame.jenisreklame);
                $('#pelayanannamabadanhukum').html(data.pelayananreklame.namabadanhukum);
                $('#pelayananalamatbadanhukum').html(data.pelayananreklame.alamatbadanhukum);
                $('#pelayananrtbadanhukum').html(data.pelayananreklame.rtbadanhukum);
                $('#pelayananrwbadanhukum').html(data.pelayananreklame.rwbadanhukum);
                $('#pelayanankodeposbadanhukum').html(data.pelayananreklame.kodeposbadanhukum);
                $('#pelayanankelurahanbadanhukum').html(data.pelayananreklame.kelbadanhukum);
                $('#pelayanankecamatanbadanhukum').html(data.pelayananreklame.kecbadanhukum);
                $('#pelayanankotabadanhukum').html(data.pelayananreklame.dati2badanhukum);
                $('#pelayanantelpbadanhukum').html(data.pelayananreklame.telpbadanhukum);
                $('#pelayanantempatpasangreklame').html(data.pelayananreklame.tempatpasang);
                $('#pelayananalamatpasangreklame').html(data.pelayananreklame.alamatpasang);
                $('#pelayananrtreklame').html(data.pelayananreklame.rtpasang);
                $('#pelayananrwreklame').html(data.pelayananreklame.rwpasang);
                $('#pelayanankelurahanreklame').html(data.pelayananreklame.kelpasang);
                $('#pelayanankecamatanreklame').html(data.pelayananreklame.kecpasang);
                $('#pelayanankotareklame').html(data.pelayananreklame.dati2pasang);

                $('#pelayanankelasjalan').html(data.pelayananreklame.kelasjalan);
                $('#pelayananletakreklame').html(data.letakreklame.nama_letak);
                $('#pelayanantinggireklame').html(data.pelayananreklame.tinggireklame);
                $('#pelayananlokasipemasangan').html(data.lokasipasang.nama_lokasi);
                $('#pelayananketinggianreklame').html(data.pelayananreklame.ketinggianreklame);
                $('#pelayananrabreklame').html(data.pelayananreklame.rab);
                $('#pelayanansempadanreklame').html(data.pelayananreklame.lebihsempadan);
                $('#pelayananmukareklame').html(data.pelayananreklame.jumlahmuka);
                $('#pelayananpemasanganreklame').html(data.pelayananreklame.jumlahpemasangan);
                $('#pelayananmasapajakreklame').html(data.pelayananreklame.masapajak);
                $('#pelayananketerangan').html(data.pelayananreklame.keterangan);
                $('#loadingState-'+id).hide();

                $('#pelayanan-detail').modal('show');
            },
            error: function(data) {
                $('#loadingState-'+id).hide();
                console.log(data);
            }
        });
    }

    function detail_info(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/bphtb/detail') }}",
            success: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                $('#pesan_verifikasi').html(data.pesan_verifikasi);
                $('#tgl_verifikasi').html(data.tgl_verifikasi);
                $('#nip_approve').html(data.nip_approve);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
                $('#load'+id).hide();
                $('#info'+id).show();
            }
        });
    }

    var approve = function(id) {
        swal({
            title: "Terima Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='approveTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menerima Berkas Pelayanan ini?'></textarea>`,
            html: true,
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#approveTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan},
                url: "{{ url('petugas/pelayanan/bphtb/approve') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.text,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var reject = function(id) {
        swal({
            title: "Tolak Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='rejectTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menolak Berkas Pelayanan ini?'></textarea>`,
            html: true,
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#rejectTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', sspdbphtbid: id, keterangan},
                url: "{{ url('petugas/pelayanan/bphtb/reject') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.text,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
                    } else {
                        swal("Yaaaahh!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function sign_bphtb(id) {
        $('#load'+id).show();
        $('#info'+id).hide();
        $.ajax({
            type: "POST",
            dataType: "json",
            data: {_token: '{{ csrf_token() }}', sspdbphtbid: id},
            url: "{{ url('petugas/pelayanan/bphtb/sign_request') }}",
            success: function(data) {
                if (data.status == 'success') {
                    $('#load'+id).hide();
                    $('#info'+id).show();
                    swal({
                        title: "Passphrase!",
                        text: "Silahkan masukkan Passphrase Anda:",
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
                            swal.showInputError("Passphrase harus diisi!"); return false
                        }
                        $.ajax({
                            type: "POST",
                            dataType: "json",
                            // data: {_token: '{{ csrf_token() }}', file: data.file, sspdbphtbid: id, token: data.token, passphrase: inputValue, id_signed:data.id_signed},
                            data: {_token: '{{ csrf_token() }}', file: data.file, sspdbphtbid: id, passphrase: inputValue},
                            url: "{{ url('petugas/pelayanan/bphtb/sign_document') }}",
                            success: function(dt) {
                                console.log(dt.status);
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
                } else {
                    $('#load'+id).hide();
                    $('#info'+id).show();
                    swal("Yaaaahh!", data.message, "error");
                }
            },
            error: function(data) {
                $('#load'+id).hide();
                $('#info'+id).show();
                console.log(data);
            }
        });
    }

    var masterapprove = function(id) {
        swal({
            title: "Terima Berkas!",
            text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
                url: "{{ url('petugas/pelayanan/reklame/approve') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var masterreject = function(id) {
        swal({
            title: "Tolak Berkas!",
            text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, keterangan: inputValue},
                url: "{{ url('petugas/pelayanan/reklame/reject') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
                    } else {
                        swal("Yaaaahh!", data.message, "error");
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    function master_message(id) {
        // $('#pelaporan-info').modal('show');
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('petugas/pelayanan/reklame/message') }}",
            success: function(data) {
                console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                // $('#loader-detail-info').hide();
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    //GENERIC PELAYANAN
    var pelayanan_approve = function(jenis_pajak_id,id) {
        swal({
            title: "Terima Berkas Pelayanan",
            text: "Apakah Anda yakin akan menerima berkas pelayanan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }

            var vUrlA = "{{ url('petugas/pelayanan') }}/"+jenis_pajak_id+"/approve";

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
                url: vUrlA,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var pelayanan_reject = function(jenis_pajak_id,id) {
        swal({
            title: "Tolak Berkas Pelayanan",
            text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }

            var vUrlR = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/reject";

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
                url: vUrlR,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    var pelayanan_approve_skp = function(jenis_pajak_id,id) {
        setTimeout(() => {
            $('#placeholder-uploadskp').append(`<input style='display: block' type='file' id='input-file-skp'>`)
        }, 100);
        swal({
            title: "Upload File SKP (Gambar / PDF)",
            html: true,
            text: "<div id='placeholder-uploadskp'></div>",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Upload!",
            showLoaderOnConfirm: true,
        }, function (upload_skp) {
            var upload_skp = $('#input-file-skp').prop('files')[0];
            var formData = new FormData();
            formData.append('upload_skp', upload_skp);
            formData.append('id', id);

            var vUrlA = "{{ url('petugas/pelayanan') }}/"+jenis_pajak_id+"/approve_skp";

            $.ajax({
                headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                type: "POST",
                data: formData,
                url: vUrlA,
                contentType: false,
                processData: false,
                success: function(data) {
                    if (data.status == 'error') {
                        swal("Gagal!", data.message, "error");
                    } else {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
                        })
                    }
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    var pelayanan_reject_skp = function(jenis_pajak_id,id) {
        swal({
            title: "Tolak Berkas Pelayanan",
            text: "Apakah Anda yakin akan menolak berkas pelayanan ini?",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }

            var vUrlR = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/reject_skp";

            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id, jenis_pajak_id: jenis_pajak_id, keterangan: inputValue},
                url: vUrlR,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    function pelayanan_message(jenis_pajak_id, id) {
        // $('#pelaporan-info').modal('show');
        var vUrlM = "{{ url('petugas/pelayanan/') }}/"+jenis_pajak_id+"/message";

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id, jenis_pajak_id: jenis_pajak_id},
            url: vUrlM,
            success: function(data) {
                console.log(data)
                $('#pesan_verifikasi').html(data.keterangan);
                $('#tgl_verifikasi').html(data.tgl);
                $('#nip_approve').html(data.petugas);
                $('#message-info').modal('show');
            },
            error: function(data) {
                console.log(data);
            }
        });
    }

    var input_sipkb = function(jenis_pajak_id,id) {
        swal({
            title: "Tandai input SI-PKB",
            text: "Apakah Anda yakin data ini sudah di input ke SI-PKB?",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
        }, function(inputValue) {
            if (inputValue === false) return false;
            var vUrlA = "{{ url('petugas/pelayanan') }}/input_sipkb";
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', id: id},
                url: vUrlA,
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal({
                            title: "Berhasil!",
                            text: data.message,
                            type: "success",
                        }, function() {
                            window.location.replace("{{url('petugas/pelayanan')}}/");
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

    const sendChat = function(id, jenis) {
        swal({
            title: "Anda akan kirim pesan terkait pelayanan ini",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Kirim!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Isi Pesan",
            animation: "slide-from-top",
            text: `<textarea id='pesanTextarea' style='width:100%;height:15vh' maxlength="100" placeholder='Isi pesan ...'></textarea>`,
            html: true,
        }, function (inputValue) {
            const pesanTextarea = $('#pesanTextarea').val();
            if (inputValue === false) return false;
            if (pesanTextarea === "") {
                swal.showInputError("Isi pesan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', master_id: id, pesanTextarea, jenis},
                url: "{{ url('petugas/messaging/thread') }}",
                success: function(data) {
                    swal({
                        // title: data.success ? "Berhasil!" : "Gagal",
                        title: data.message,
                        icon: data.success ? "success" : "error",
                        text: "Apakah anda mau melanjutkan ke halaman pesan?",
                        showCancelButton: true,
                    }, function(input) {
                        if (input) {
                            window.location.href = data.link;
                        }
                    })
                },
                error: function(data) {
                    console.log(data);
                }
            });
        });
    }

    var approvePbb = function(m_permohonan_id) {
        swal({
            title: "Terima Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='approveTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menerima Berkas Pelayanan ini?'></textarea>`,
            html: true
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#approveTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', m_permohonan_id: m_permohonan_id, keterangan: keterangan},
                url: "{{ url('petugas/pelayanan/approve_pelayanan_pbb') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal("Berhasil!", data.message, "success");
                        update_table();
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data: ${err.responseJSON.message}`, 'error');
                    console.log(err);
                }
            });
        });
    }

    var rejectPbb = function(m_permohonan_id) {
        swal({
            title: "Tolak Berkas!",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Ya, Saya yakin!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Keterangan",
            animation: "slide-from-top",
            text: `<textarea id='rejectTextArea' style='width:100%;height:15vh' maxlength="1999" placeholder='Apakah Anda yakin akan menolak Berkas Pelayanan ini?'></textarea>`,
            html: true,
        }, function (inputValue) {
            if (inputValue === false) return false;
            const keterangan = $('#rejectTextArea').val();
            if (keterangan === "") {
                swal.showInputError("Keterangan harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', m_permohonan_id: m_permohonan_id, keterangan: keterangan},
                url: "{{ url('petugas/pelayanan/reject_pelayanan_umum') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal("Berhasil!", data.message, "success");
                        update_table();
                    } else {
                        swal("Gagal!", data.message, "error");
                    }
                },
                error: function(err) {
                    swal("Oops", `Gagal mengambil data: ${err.responseJSON.message}`, 'error');
                    console.log(err);
                }
            });
        });
    }

    function get_pesan_petugas(m_permohonan_id) {
        $('#action'+m_permohonan_id).hide();
        $('#loader'+m_permohonan_id).show();

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('petugas/pelayanan/get_keterangan_petugas/${m_permohonan_id}') }}`,
            success: function(data) {
                if(data) {
                    $('#pesan_petugas').html(data.keterangan);
                    $('#pesan_tgl_respon').html(data.tgl_rekam);
                    $('#pesan_tgl_approve').html(data.tgl_approve);
                    $('#pesan_nip_pemroses').html(data.nip_petugas);
                }
                $('#pesan-petugas-modal').modal('show');

                $('#action'+m_permohonan_id).show();
                $('#loader'+m_permohonan_id).hide();
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data: ${err.responseJSON.message}`, 'error');
                $('#action'+m_permohonan_id).show();
                $('#loader'+m_permohonan_id).hide();
            }
        });
    }

    function delete_pelayanan(m_permohonan_id) {
        swal({
            title: "Apakah Anda yakin ingin menghapus Permohonan Pelayanan ini?",
            text: "",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function isDelete() {
            if (!isDelete) return;
            $.ajax({
                url: '{{url("/petugas/pelayanan/delete")}}' +`/${m_permohonan_id}`,
                type: 'DELETE',
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(data) {
                    swal("Laporan Berhasil Dihapus!", "", "success");
                    update_table();
                },
                error: function(err) {
                    swal("Oops", `Gagal menghapus permohonan: ${err.responseJSON.message}`, 'error');
                }
            });
        });
    }

    function detail_pbb(m_permohonan_id)
    {
        console.log('coba')
        $('#loader-detail-pelaporan').show();
        $('#data-detail-pelaporan').hide();
        $('#pelaporan-detail').modal('show');
        // clean up previous data
        $('#no_pelayanan').html('');
        $('#nama').html('');
        $('#nama_pajak').html('');
        $('#nama_pemohon').html('');
        $('#alamat_pemohon').html('');
        $('#rt_pemohon').html('');
        $('#rw_pemohon').html('');
        $('#kel_pemohon').html('');
        $('#kec_pemohon').html('');
        $('#telp_pemohon').html('');
        $('#email_pemohon').html('');
        $('#dati2_pemohon').html('');
        $('#alamat_objek').html('');
        $('#nopd_pemohon').html('');
        $('#no_ketetapan_pemohon').html('');
        $('#npwpd_pemohon').html('');
        $('#nik_npwp_pemohon').html('');
        $('#nama_op').html('');
        $('#sub_jenis').html('');
        $('#dati2_objek').html('');
        $('#kec_objek').html('');
        $('#kel_objek').html('');
        $('#datapendukung').html('');
        $('#status_disposisi').html('');
        $('#status_wp').html('');
        $('#no_sk_wp').html('');
        $('#nama_yang_tertera_pada_sk').html('');
        $('#esppt').html('');
        $('#pernyataan').html('');
        $('#permohonan').html('');
        $('#degradasi').html('');
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                    _token: '{{ csrf_token() }}',
                    m_permohonan_id: m_permohonan_id
            },
            url: "{{ url('petugas/pelayanan/pbb/get_detail_pbb') }}",
            success: function(data) {
                // console.log(data);
                if(data.disposisi.length > 0) {
                    $('#status_disposisi').append('<h4 class="modal-title">Status Permohonan : Disposisi Pimpinan / ' + data.disposisi[0].satuan + '</h4>');
                    console.log(data.disposisi[0].satuan);
                }
                // I
                $('#no_pelayanan').html(data.no_pelayanan);
                $('#nama').html(data.nama);
                $('#nama_pajak').html(data.nama_pajak);
                $('#nama_pemohon').html(data.nama_pemohon);
                $('#alamat_pemohon').html(data.alamat_pemohon);
                $('#rt_pemohon').html(data.rt_pemohon);
                $('#rw_pemohon').html(data.rw_pemohon);
                $('#kel_pemohon').html(data.kel_pemohon);
                $('#kec_pemohon').html(data.kec_pemohon);
                $('#dati2_pemohon').html(data.dati2_pemohon);
                $('#telp_pemohon').html(data.nohp);
                $('#email_pemohon').html(data.alamatemail);
                $('#alamat_objek').html(data.alamat_objek);
                $('#nopd_pemohon').html(data.nopd_pemohon);
                $('#no_ketetapan_pemohon').html(data.no_ketetapan_pemohon);
                $('#npwpd_pemohon').html(data.npwpd_pemohon);
                $('#dati2_objek').html(data.dati2_objek);
                $('#kec_objek').html(data.kec_objek);
                $('#kel_objek').html(data.kel_objek);
                $('#nama_op').html(data.nama_op);
                $('#sub_jenis').html(data.sub_jenis);
                $('#status_wp').html(data.status_wp);
                $('#no_sk_wp').html(data.no_sk_wp);
                $('#nama_yang_tertera_pada_sk').html(data.nama_sk_wp);
                $('#tahun_pajak_pemohon_sk').html(data.tahun_pajak);
                $('#nik_npwp_pemohon').html(data.nik_npwp_pemohon);
                $('#degradasi').html(data.objek_ke);
                if(data.jenis_dokumen == 1 || data.jenis_dokumen == null) {
                    $('#datapendukung').html(data.dokumen);
                } else if(data.jenis_dokumen == 2 ) {
                    $('#datapendukung').append('<div> <b><p style="color: red">Lampiran Data Pendukung Dikirim Melalui Kurir / Pos </p></b></div>');
                }
                $('#esppt').append('<a href="'+data.link+'"/" class="btn btn-primary btn-sm" target="_blank">Cetak E-SPPT PBB</a>');
                if(data.cek_pyt != 'kosong'){
                    $('#pernyataan').append(('<a href="'+data.link_pernyataan+'"/" class="btn btn-primary btn-sm" target="_blank">Cetak Surat Pernyataan</a>'));
                }
                if(data.cek_prm != 'kosong'){
                    $('#permohonan').append(('<a href="'+data.link_permohonan+'"/" class="btn btn-primary btn-sm" target="_blank">Cetak Surat Permohonan</a>'));
                }
                if(data.id_jenis_pelayanan == 14015){
                    $('#pembebasan1').show();
                    $('#pembebasan2').show();
                    $('#pembebasan3').show();
                } else {
                    $('#pembebasan1').hide();
                    $('#pembebasan2').hide();
                    $('#pembebasan3').hide();
                }
                $('#loader-detail-pelaporan').hide();
                $('#data-detail-pelaporan').show();
                $('#tombol-tutup').click(function(){
                $('#modal-kotak , #bg').fadeOut("slow");
            });
            },
            error: function(data) {
                console.log(data);
                alert("error");
            }
        });
    }

    function detail_foto(m_permohonan_id)
    {
        $('#loader-detail-foto').show();
        $('#data-detail-foto').hide();
        $('#foto-detail').modal('show');
        // clean up previous data
        $('#no_pelayanan_sk').html('');
        $('#nama_dokumen_sk').html('');
        //$('#link').html('');

        $('#nama_pemohon').html('');
        $('#nama_sk').html('');
        $('#nama_pajak_sk').html('');
        $('#nama_pemohon_sk').html('');
        $('#alamat_pemohon_sk').html('');
        $('#rt_pemohon_sk').html('');
        $('#rw_pemohon_sk').html('');
        $('#kel_pemohon_sk').html('');
        $('#kec_pemohon_sk').html('');
        $('#dati2_pemohon_sk').html('');
        $('#alamat_objek_sk').html('');
        $('#nopd_pemohon_sk').html('');
        $('#no_ketetapan_pemohon_sk').html('');
        $('#npwpd_pemohon_sk').html('');
        $('#nik_npwp_pemohon_sk').html('');
        $('#nama_op_sk').html('');

        $('#nip_upload').html('');
        $('#tgl_approve_sk').html('');
        //$('#kel_objek').html('');
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                    _token: '{{ csrf_token() }}',
                    m_permohonan_id: m_permohonan_id
            },
            url: "{{ url('petugas/pelayanan/get_berkas_sk') }}",
            //url: "{{url("/petugas/pelayanan/get_detail_layanan_umum")}}' +`/${m_permohonan_id}",
            success: function(data) {
                console.log("masuk disini");
                // I
                $('#no_pelayanan_sk').html(data.no_pelayanan_sk);
                $('#nama_dokumen_sk').html(data.nama_dokumen_sk);
                //$('#link').html(data.link);
                //console.log(data.link);
                $('#nama_sk').html(data.nama_sk);
                $('#nama_pajak_sk').html(data.nama_pajak_sk);
                $('#nama_pemohon').html(data.nama_pemohon_sk);
                $('#nama_pemohon_sk').html(data.nama_pemohon_sk);

                $('#alamat_pemohon_sk').html(data.alamat_pemohon_sk);
                $('#rt_pemohon_sk').html(data.rt_pemohon_sk);
                $('#rw_pemohon_sk').html(data.rw_pemohon_sk);
                $('#kel_pemohon_sk').html(data.kel_pemohon_sk);
                $('#kec_pemohon_sk').html(data.kec_pemohon_sk);
               $('#dati2_pemohon_sk').html(data.dati2_pemohon_sk);
                $('#alamat_objek_sk').html(data.alamat_objek_sk);
               $('#nopd_pemohon_sk').html(data.nopd_pemohon_sk);
               $('#no_ketetapan_pemohon_sk').html(data.no_ketetapan_pemohon_sk);
                $('#npwpd_pemohon_sk').html(data.npwpd_pemohon_sk);
                $('#dati2_objek_sk').html(data.dati2_objek_sk);
                $('#kec_objek_sk').html(data.kec_objek_sk);
                $('#kel_objek_sk').html(data.kel_objek_sk);
                $('#nama_op_sk').html(data.nama_op_sk);
                $('#nip_upload').html(data.nip_upload);
                $('#tgl_approve_sk').html(data.tgl_approve_sk);

                $('#nik_npwp_pemohon_sk').html(data.nik_npwp_pemohon_sk);
                $('#datapendukung_sk').html(data.dokumen_sk);
                $('#loader-detail-foto').hide();
                $('#data-detail-foto').show();
            },
            error: function(data) {
                console.log(data);
                alert("error");
            }
        });
    }

</script>
@endpush
