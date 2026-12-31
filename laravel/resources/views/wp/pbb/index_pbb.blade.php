@extends('layouts.homebsb')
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
                        <div class="col-md-12">
                            <a href="javascript:void(0);" onClick="tambah();" class="btn btn-primary waves-effect pull-right">Tambah Permohonan Pelayanan</a>
                        </div>
                        <div class="row clearfix">
                            <div class="col-md-3">
                                <label class="form-label" for="user-group">Jenis Pajak</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="jenispajakid" class="form-control show-tick" onchange="jenis_pajak_change_handler(this);" id="jenispajakid">
                                            @if(count($jenisPajak))
                                                @foreach($jenisPajak as $pajak)
                                                    <option value="{{$pajak->jns_pajak}}">{{$pajak->jns_pajak}} - {{$pajak->nama_pajak}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="user-group">Jenis Pelayanan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control show-tick" id="pelayananid" onchange="jenis_pelayanan_change_handler(this);">
                                            <!-- <option value="">--- Pilih Jenis Pelayanan ---</option> -->
                                            @if(count($jenis_pelayanan))
                                                @foreach($jenis_pelayanan as $pelayanan)
                                                    <option value="{{$pelayanan->id_jns_pelayanan}}">{{$pelayanan->nama}}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <label class="form-label" for="user-group">Sub Pelayanan</label>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="pelayananid" class="form-control show-tick" id="pelayanandetailid" onchange="update_dtpelayanan()">
                                        <option value="ALL">Semua Jenis Sub Pelayanan</option>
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
                                                <th width="80">NOP PBB</th>
                                                <th width="80">Nama Pemohon</th>
                                                <th width="130">Tanggal Input</th>
                                                <th width="130">Tanggal Kirim</th>
                                                <th width="130">Tanggal Verifikasi Petugas</th>
                                                <th>UPPPD</th>
                                                <th width="200">Status</th>
                                                <th width="120">Keterangan</th>
                                                <th>Survey Kepuasan Pelayanan</th>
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
            <div class="modal-body nop-pecahan-baru">
                <input id="hidden-informasi-sppt" type="hidden" value="{{url('esppt/informasi_sppt')}}">
            </div>
        </div>
    </div>
</div>

<!-- Modal-->
<!-- DETAIL PELAYANAN-->
<div class="modal fade" id="pelaporan-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETIL PERMOHONAN PELAYANAN  </h4>
            </div>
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
                                <th width="200">Jenis Pajak</th>
                                <td id ="nama_pajak" ></td>
                            </tr>

                            <tr>
                                <th width="200">Jenis Pelayanan</th>
                                <td id ="nama" ></td>
                            </tr>

                            <tr>
                                <th width="200">Nama Wajib Pajak</th>
                                <td id ="nama_pemohon" ></td>
                            </tr>

                            <tr>

                                <th width="200">Alamat Wajib Pajak</th>

                                <th width="200">NIK / NPWP Pemohon</th>
                                <td id ="npwp_pemohon" ></td>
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
                        </table>


                            <h4>II. Data Objek Pajak :</h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <th width="200">Nama Objek Pajak </th>
                                <td id ="alamat_objek" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Objek </th>
                                <td id ="alamat_objek" ></td>
                            </tr>



                            <tr>
                                <th width="200">Kab/Kota Objek Pajak </th>
                                <td id ="dati2_objek" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan Objek Pajak </th>
                                <td id ="kec_objek" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan Objek Pajak </th>
                                <td id ="kel_objek" ></td>
                            </tr>



                            <tr>
                                <th width="200">Kota Objek </th>
                                <td id ="dati2_pemohon" ></td>
                            </tr>


                            <tr>
                                <th width="200">NOPD </th>
                                <td id ="nopd" ></td>
                            </tr>

                            <tr>
                                <th width="200">No Ketetapan  </th>
                                <td id ="no_ketetapan_pemohon" ></td>
                            </tr>


                        </table>

                        <h4>III. Data Pendukung :</h4>
                        <hr>
                        <div id="datapendukung"></div>





                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- DETAIL SK-->
<div class="modal fade" id="foto-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Detail Dokumen Pelayanan</h4>
            </div>
            <div class="modal-body">
                <div id="loader-detail-foto" class="text-center">
                    <img src="{{asset('images/loader.gif')}}"><br>
                </div>
                <div id="data-detail-foto">
                     <h4>Informasi Permohonan Pelayanan :</h4>
                        <hr>
                        <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <th width="200">No Pelayanan</th>
                                <td id ="no_pelayanan_sk" ></td>
                            </tr>


                            <tr>
                                <th width="200">Nama Wajib Pajak</th>
                                <td id ="nama_pemohon_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Wajib Pajak</th>
                                <td id ="alamat_pemohon_sk" ></td>
                            </tr>

                                <th width="200">NIK / NPWP Pemohon</th>
                                <td id ="nik_npwp_pemohon_sk" ></td>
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
                            <tr>
                                <th width="200">Nama Objek Pajak </th>
                                <td id ="nama_op_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Alamat Objek </th>
                                <td id ="alamat_objek_sk" ></td>
                            </tr>



                            <tr>
                                <th width="200">Kab/Kota Objek Pajak </th>
                                <td id ="dati2_objek_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kecamatan Objek Pajak </th>
                                <td id ="kec_objek_sk" ></td>
                            </tr>

                            <tr>
                                <th width="200">Kelurahan Objek Pajak </th>
                                <td id ="kel_objek_sk" ></td>
                            </tr>
                        </table>


                        <h4>Dokumen Hasil Pelayanan :</h4>
                        <hr>
                        <div id="datapendukung_sk"></div>





                    </p>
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
<!-- Moment JS -->
<script src="{{ asset('template/adminbsb/plugins/momentjs/moment-with-locales.js') }}"></script>
<!-- Custom JS -->


<script type="text/javascript">
    moment.locale('id');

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
           "search": "Pencarian (No Pelayanan / Status / NOP PBB / Nama Pemohon):",
           "paginate": {
               "previous": "Halaman Sebelumnya",
               "next": "Halaman Selanjutnya",
           },
       },
       ajax: {
            url: "{{url('wp/pbb/get_dtpelayanan')}}",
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
                data: "rn",
                searchable: false,
                orderable: false
            },
            {
                data: "no_pelayanan"
            },
            {
                data: "nopd_pemohon"
            },
            {
                data: "nama_pemohon"
            },
            {
                data: "tgl_rekam",
                render: function(data, type, row, meta) {
                    return data ? moment(data).format('DD MMM YYYY') : data;
                }
            },
            {
                data: "tgl_kirim",
                render: function(data, type, row, meta) {
                    return data ? moment(data).format('DD MMM YYYY') : data;
                }
            },
            {
                data: "tgl_approve",
                render: function(data, type, row, meta) {
                    return data ? moment(data).format('DD MMM YYYY') : data;
                }
            },
            {
                data: "unit_kewenangan.unitkerja"
            },
            {
                data: "status_pelayanan.keterangan_id"
            },
            {
                data: "keterangan",
                searchable: false,
                orderable: false,
                className: "text-center"
            },
            {
                data: "survei",
                searchable: false,
                orderable: false,
                className: "text-center"
            }
        ]
    });

    function tambah() {

        window.location.replace("{{url('wp/pbb/tambah-pelayanan')}}/");
    }

    function update_dtpelayanan() {
        tablePelayanan.ajax.url("{{url('wp/pbb/get_dtpelayanan')}}").load();
    }

    function jenis_pelayanan_change_handler(obj) {
        // Reset dropdown
        let pelayananDropdown = $("#pelayanandetailid");
        pelayananDropdown.empty();
        pelayananDropdown.append($("<option />").val("ALL").text("Semua Jenis Sub Pelayanan"));
        pelayananDropdown.selectpicker('refresh');

        if(obj.value === 'ALL') {
            let pelayananDropdown = $("#pelayananid");

            // pelayananDropdown.empty();
            pelayananDropdown.selectpicker('refresh');
            update_dtpelayanan();
            return;
        }

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_layanan_detail/${obj.value}') }}`,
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
                swal("Oops", `Gagal mengambil data sub layanan: ${err.responseJSON.message}`, 'error');
            }
        });
    }

    function jenis_pajak_change_handler(obj) {
        // Reset dropdown
        let pelayananDropdown = $("#pelayananid");
        let pelayananDetailDropdown = $("#pelayanandetailid");

        pelayananDropdown.empty();
        pelayananDropdown.selectpicker('refresh');
        pelayananDetailDropdown.empty();
        pelayananDetailDropdown.selectpicker('refresh');

        if(obj.value === 'ALL') {
            update_dtpelayanan();
            return;
        }

        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_list_layanan/${obj.value}') }}`,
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

    function get_pesan_petugas(m_permohonan_id) {
        $('#action'+m_permohonan_id).hide();
        $('#loader'+m_permohonan_id).show();
        let divNopPecahan = $('.nop-pecahan-baru');
        $.ajax({
            type: 'GET',
            dataType: 'json',
            url: `{{ url('wp/pelayanan/get_keterangan_petugas/${m_permohonan_id}') }}`,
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
                $('#table-nop-pemecahan').remove();

                let statusPermohonan = data.status_permohonan;
                let urlEsppt = $('#hidden-informasi-sppt').val();
                let elementRow = '';
                let elemenethead = `<table id="table-nop-pemecahan" class="table table-bordered table-striped table-hover table-responsive">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">NOP Pecahan Baru</th>
                    </tr>`
                $.each(data.nop_pemecahan, function (index, data) {
                    if (statusPermohonan === "6") {
                        elementRow = elementRow + `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td class="text-center">
                                <a id="" href="${urlEsppt}" target="blank">
                                    <span class="col-blue">${data.nop_pemecahan}</span>
                                </a>
                            </td>
                        </tr>`
                    } else {
                        elementRow = elementRow + `
                        <tr>
                            <td class="text-center">${index + 1}</td>
                            <td class="text-center">
                               ${data.nop_pemecahan}
                            </td>
                        </tr>`
                    }
                });
                let finalTableElement = elemenethead+elementRow+'</table>';
                if(data.nop_pemecahan.length > 0) {
                    divNopPecahan.append(finalTableElement);
                }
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
                url: '{{url("/wp/pelayanan/delete")}}' +`/${m_permohonan_id}`,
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
        $('#npwp_pemohon').html('');
        $('#alamat_pemohon').html('');
        $('#rt_pemohon').html('');
        $('#rw_pemohon').html('');
        $('#kel_pemohon').html('');
        $('#kec_pemohon').html('');
        $('#dati2_pemohon').html('');
        $('#alamat_objek').html('');
        $('#nopd').html('');
        $('#no_ketetapan_pemohon').html('');
        $('#prop_objek').html('');
        $('#npwpd').html('');
        $('#kec_objek').html('');
        $('#dati2_objek').html('');
        $('#kel_objek').html('');
        $.ajax({
            type: "GET",
            dataType: 'json',
            data: {
                    _token: '{{ csrf_token() }}',
                    m_permohonan_id: m_permohonan_id
            },
            url: "{{ url('wp/pelayanan/get_detail_layanan_user') }}",
            success: function(data) {
                console.log("masuk disini");
                // I
                $('#no_pelayanan').html(data.no_pelayanan);
                $('#nama').html(data.nama);
                $('#nama_pajak').html(data.nama_pajak);
                $('#nama_pemohon').html(data.nama_pemohon);
                //$('#nama_pemohon').html('');
                $('#npwp_pemohon').html(data.nik_npwp_pemohon);
                $('#alamat_pemohon').html(data.alamat_pemohon);
                $('#rt_pemohon').html(data.rt_pemohon);
                $('#rw_pemohon').html(data.rw_pemohon);
                $('#kel_pemohon').html(data.kel_pemohon);
                $('#kec_pemohon').html(data.kec_pemohon);
                $('#dati2_pemohon').html(data.dati2_pemohon);
                $('#alamat_objek').html(data.alamat_objek);
                $('#nopd').html(data.nopd);
                $('#no_ketetapan_pemohon').html(data.no_ketetapan_pemohon);
                $('#npwpd').html(data.npwpd);
                $('#kec_objek').html(data.kec_objek);
                $('#dati2_objek').html(data.dati2_objek);
                $('#kel_objek').html(data.kel_objek);
                $('#datapendukung').html(data.dokumen);
                $('#prop_objek').html(data.prop_objek);
                $('#loader-detail-pelaporan').hide();
                $('#data-detail-pelaporan').show();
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
            url: "{{ url('wp/pelayanan/get_berkas_sk') }}",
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
                url: "{{ url('wp/messaging/thread') }}",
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
</script>
@endpush
