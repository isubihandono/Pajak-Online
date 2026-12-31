@extends('layouts.homebsbpetugas')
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
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane fade in active"  id="pelayanan">
                        <span id="container-button-add-detail-pelayanan"></span>

                        <div class="row clearfix">
                            <div class="col-md-4">
                                <label class="form-label" for="user-group">Jenis Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                    <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if($jenisPajak && count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}" {{$permohonan && $permohonan->id_jenis_pajak == $pajak->jns_pajak ? "selected='selected'" : "bbb"}}>{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="user-group">Jenis Pelayanan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control show-tick" id="pelayananid" onchange="jenis_pelayanan_change_handler(this);">

                                        <!-- @if($jenis_pelayanan && count($jenis_pelayanan))
                                            {{-- <option value="">--- Pilih Jenis Pelayanan ---</option> --}}
                                            @foreach($jenis_pelayanan as $pelayanan)
                                                <option value="{{$pelayanan->id_jns_pelayanan}}" {{$permohonan && $permohonan->id_jenis_pelayanan == $pelayanan->id_jns_pelayanan ? "selected='selected'" : ""}}>{{$pelayanan->nama}}</option>
                                            @endforeach
                                        @endif -->
                                            <option value="">Semua Jenis Pelayanan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="user-group">Sub Pelayanan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control show-tick" id="pelayanandetailid" onchange="update_dtpelayanan()">
                                            <!-- @if($sub_pelayanan && count($sub_pelayanan))
                                            {{-- <option value="">--- Pilih Jenis Pelayanan ---</option> --}}
                                                @foreach($sub_pelayanan as $pelayanan)
                                                    <option value="{{$pelayanan->id_jns_pelayanan_det}}" {{$permohonan && $permohonan->urut_sub_detail == $pelayanan->urut_detail_pelayanan ? "selected='selected'" : ""}}>{{$pelayanan->nm_pelayanan_detail}}</option>
                                                @endforeach
                                            @endif -->
                                            <option value="">Semua Jenis Sub Pelayanan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped table-hover dataTable" id="pelayanan-table" width="100%">
                                        <thead>
                                            <tr>
                                                <th width="20">No</th>
                                                <th width="80">Nomor Pelayanan</th>
                                                <th width="80">NOPD</th>
                                                <th width="130">Tanggal Input</th>
                                                <th width="130">Tanggal Kirim</th>
                                                <th width="130">Tanggal Verifikasi</th>
                                                <th>NIP Verifikator</th>
                                                <th width="200">Status</th>
                                                <th width="120">Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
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

<!-- ============== MODAL DIALOGUE ==================== -->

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
<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL PELAYANAN-->
<div class="modal fade" id="pelaporan-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">FORMULIR PERMOHONAN PELAYANAN</h4>
            </div>
            <div class="modal-header" id="status_disposisi"></div>
            <div class="modal-body">
                <div id="loader-detail-pelaporan" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-pelaporan">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                    <hr>
                    <p>
                        <h4>I. Identitas Wajib Pajak :</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">No Pelayanan</th>
                                <td id ="no_pelayanan" ></td>
                            </tr>



                            <tr>
                                <th width="200">Nik/Npwp Wajib Pajak</th>
                                <td id ="nik_npwp_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">Nama Wajib Pajak</th>
                                <td id ="nama_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Wajib Pajak</th>
                                <td id ="alamat_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">RT </th>
                                <td id ="rt_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">RW </th>
                                <td id ="rw_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan </th>
                                <td id ="kec_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan </th>
                                <td id ="kel_pemohon" ></td>
                            </tr>
                            <tr>
                                <th width="200">No. Telp </th>
                                <td id ="telp_pemohon"></td>
                            </tr>
                            <tr>
                                <th width="200">Email </th>
                                <td id ="email_pemohon"></td>
                            </tr>
                        </table>
                        <h4>II. Data Objek :</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">


                            <tr>
                                <th width="200">Nama Objek Pajak </th>
                                <td id ="nama_op" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Objek </th>
                                <td id ="alamat_objek" ></td>
                            </tr>

                            <tr>
                                <th width="200">Provinsi </th>
                                <td> DKI Jakarta</td>
                            </tr>

                            <tr>
                                <th width="200">Kab/Kota </th>
                                <td  id=dati2_objek> </td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan </th>
                                <td  id=kec_objek> </td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan </th>
                                <td  id=kel_objek> </td>
                            </tr>

                            <tr>
                                <th width="200">NPWPD </th>
                                <td id ="npwpd_pemoho
                                n" ></td>
                            </tr>

                            <tr>
                                <th width="200">NOPD </th>
                                <td id ="nopd_pemohon" ></td>
                            </tr>

                            <tr>
                                <th width="200">No Ketetapan </th>
                                <td id ="no_ketetapan_pemohon" ></td>
                            </tr>

                        </table>

                        <h4>III. Jenis Pajak :</h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">Jenis Pajak  </th>
                                <td id ="nama_pajak" ></td>
                            </tr>
                        </table>

                        <h4>IV. Jenis Pelayanan Pajak :</h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">Jenis Pelayanan  </th>
                                <td id ="nama" ></td>
                            </tr>
                            <tr>
                                <th width="200">Sub Jenis Pelayanan  </th>
                                <td id ="sub_jenis" ></td>
                            </tr>
                        </table>


                        <h4>V. Data Pendukung :</h4>
                        <hr>
                        <div id="datapendukung"></div>
                    </p>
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
 
    $('#pelayanan-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

    var tablePelayanan = $('#pelayanan-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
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
       },
       ajax: {
            url: "{{url('petugas/pelayanan/get_dtpelayanan_umum')}}",
            dataType: "json",
            type: "POST",
            data: function(d) {
                d._token = "{{csrf_token()}}";
                d.pelayanan_id = $("#pelayananid").val();
                d.pelayanan_detail_id = $("#pelayanandetailid").val();
                d.jenis_pajak_id = $("#jenispajakid").val();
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
                data: "no_pelayanan"
            },
            {
                data: "nopd_pemohon"
            },
            {
                data: "tgl_rekam"
            },
            {
                data: "tgl_kirim"
            },
            {
                data: "tgl_approve"
            },
            {
                data: "nip_approve"
            },
            {
                data: "status_pelayanan.keterangan_id"
            },
            {
                data: "keterangan",
                searchable: true,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    //data: "status_pelayanan.keterangan_id"

    function update_dtpelayanan() {
        tablePelayanan.ajax.url("{{url('petugas/pelayanan/get_dtpelayanan_umum')}}").load();
        
    }

    $(document).ready(function (){

    });



    function jenis_pelayanan_change_handler(obj) {
        let pelayananDropdown = $("#pelayanandetailid");
        pelayananDropdown.empty();
        pelayananDropdown.append($("<option />").val("ALL").text("Semua Jenis Sub Pelayanan"));
        pelayananDropdown.selectpicker('refresh');

        if(obj.value === 'ALL') {
            // console.log(obj.value)
            let pelayananDropdown = $("#pelayananid");
            
            // pelayananDropdown.empty();
            pelayananDropdown.selectpicker('refresh');
            update_dtpelayanan();
            return;
        }
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('petugas/pelayanan/get_list_layanan_detail/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayanandetailid");

                pelayananDropdown.empty();

                data.map((pelayanan, idx) => {
                    if(idx === 0) pelayananDropdown.append($("<option selected='true' />").val(pelayanan.id_jns_pelayanan_det).text(pelayanan.nm_pelayanan_detail || pelayanan.nama));
                    else pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan_det).text(pelayanan.nm_pelayanan_detail));
                });
                pelayananDropdown.selectpicker('refresh');
                update_dtpelayanan();
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    function jenis_pajak_change_handler(obj) {
        // Reset dropdown
        let pelayananDropdown = $("#pelayananid");
        let pelayananDetailDropdown = $("#pelayanandetailid");

        pelayananDropdown.empty();
        pelayananDropdown.append($("<option />").val("ALL").text("Semua Jenis Pelayanan"));
        pelayananDropdown.selectpicker('refresh');
        
        pelayananDetailDropdown.empty();
        pelayananDetailDropdown.append($("<option />").val("ALL").text("Semua Jenis Sub Pelayanan"));
        pelayananDetailDropdown.selectpicker('refresh');
        console.log('aaa', pelayananDropdown)
        if(obj.value === 'ALL') {
            update_dtpelayanan();
            return;
        }

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('petugas/pelayanan/get_list_layanan/${obj.value}') }}`,
            success: function(data) {
                let pelayananDropdown = $("#pelayananid");

                pelayananDropdown.empty();

                data.map((pelayanan, idx) => {
                    if(idx === 0) pelayananDropdown.append($("<option selected='true' />").val(pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                    else pelayananDropdown.append($("<option />").val(pelayanan.id_jns_pelayanan).text(pelayanan.nama));
                });
                pelayananDropdown.selectpicker('refresh');
                update_dtpelayanan();
            },
            error: function(err) {
                swal("Oops", `Gagal mengambil data jenis layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    var approve = function(m_permohonan_id) {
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
                url: "{{ url('petugas/pelayanan/approve_pelayanan_general') }}",
                success: function(data) {
                    if (data.status == 'success') {
                        console.log(data);
                        swal("Berhasil!", data.message, "success");
                        update_dtpelayanan();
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

    var reject = function(m_permohonan_id) {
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
                        update_dtpelayanan();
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
                    update_dtpelayanan();
                },
                error: function(err) {
                    swal("Oops", `Gagal menghapus permohonan: ${err.responseJSON.message}`, 'error');
                }
            });
        });
    }

    function request_otp(m_permohonan_id) {
        swal({
            title: "Apakah Anda Yakin",
            text: "Kirim Data Permohonan ini?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Ya, Kirim!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function confirm() {
            if (!confirm) return;
            $.ajax({
                url: '{{url("/wp/pelayanan/request_otp")}}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    m_pelayanan_id: m_permohonan_id
                },
                dataType: 'json',
                success: function(data) {
                    swal("Data Berhasil Dikirim, silahkan cek email anda", data.message, "success");
                    update_dtpelayanan();
                },
                error: function(err) {
                    swal("Oops", `Gagal mengirim permohonan: ${err.responseJSON.message}`, 'error');
                }
            });
        });
    }

    function resend_otp(m_permohonan_id) {
        $('#loader'+m_permohonan_id).show();
        $('#action'+m_permohonan_id).hide();

        $.ajax({
                url: '{{url("/wp/pelayanan/request_otp")}}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    m_pelayanan_id: m_permohonan_id
                },
                dataType: 'json',
                success: function(data) {
                    swal("Silahkan cek email anda", data.message, "success");
                    update_dtpelayanan();
                    $('#action'+m_permohonan_id).show();
                    $('#loader'+m_permohonan_id).hide();
                },
                error: function(err) {
                    swal("Oops", `Gagal mengirim permohonan: ${err.responseJSON.message}`, 'error');
                    $('#action'+m_permohonan_id).show();
                    $('#loader'+m_permohonan_id).hide();
                }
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

// Detail Pelayanan

    function detail_pelaporan(m_permohonan_id)
    {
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
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                    _token: '{{ csrf_token() }}',
                    m_permohonan_id: m_permohonan_id
            },
            url: "{{ url('petugas/pelayanan/get_detail_layanan_umum') }}",
            success: function(data) {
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
                $('#nik_npwp_pemohon').html(data.nik_npwp_pemohon);
                if(data.jenis_dokumen == 1 || data.jenis_dokumen == null) {
                    $('#datapendukung').html(data.dokumen);
                } else if(data.jenis_dokumen == 2 ) {
                    $('#datapendukung').append('<div> <b><p style="color: red">Lampiran Data Pendukung Dikirim Melalui Kurir / Pos </p></b></div>');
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
        $('#nm_pelayanan_detail').html('');
        //$('#link').html('');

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
                console.log(data, "masuk disini");
                // I
                $('#no_pelayanan_sk').html(data.no_pelayanan_sk);
                $('#nama_dokumen_sk').html(data.nama_dokumen_sk);
                $('#nm_pelayanan_detail').html(data.nm_pelayanan_detail);
                //$('#link').html(data.link);
                //console.log(data.link);
                $('#nama_sk').html(data.nama_sk);
                $('#nama_pajak_sk').html(data.nama_pajak_sk);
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
                $('#nik_npwp_pemohon_sk').html(data.nik_npwp_pemohon_sk);

                $('#dati2_objek_sk').html(data.dati2_objek_sk);
                $('#kec_objek_sk').html(data.kec_objek_sk);
                $('#kel_objek_sk').html(data.kel_objek_sk);
                $('#nama_op_sk').html(data.nama_op_sk);
                $('#nip_upload').html(data.nip_upload);
                $('#tgl_approve_sk').html(data.tgl_approve_sk);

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



    function input_kode_otp(m_permohonan_id) {
        swal({
            title: "Input Kode Verifikasi!",
            text: "Dengan ini saya setuju dengan ketentuan dan persyaratan yang berlaku!",
            type: "input",
            showCancelButton: true,
            closeOnConfirm: false,
            confirmButtonText: "Saya Setuju!",
            showLoaderOnConfirm: true,
            inputPlaceholder: "Kode Verifikasi"
        }, function (inputValue) {
            if (inputValue === false) return false;
            if (inputValue === "") {
                swal.showInputError("Kode Verifikasi harus diisi!"); return false
            }
            $.ajax({
                type: "POST",
                dataType: "json",
                data: {_token: '{{ csrf_token() }}', m_permohonan_id: m_permohonan_id, kode_verifikasi: inputValue},
                url: '{{url("/wp/pelayanan/input_kode_verifikasi_otp")}}',
                success: function(data) {
                    if (data.status == 'success') {
                        swal("Berhasil!", data.message, "success");
                        update_dtpelayanan();
                    } else {
                        swal("Oops", `${data.message}`, 'error');
                    }
                },
                error: function(err) {
                    swal("Oops", `Gagal mengirim permohonan: ${err.responseJSON.message}`, 'error');
                }
            });
        });
    }


</script>
@endpush
