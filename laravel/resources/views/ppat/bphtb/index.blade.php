@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    BPHTB
                </h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a class="btn btn-primary" href="{{ url('ppat/objekpajak/bphtb/check') }}">Daftar BPHTB</a>
                    </li>
                </ul>
            </div>
            <div class="body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-table">
                        <thead>
                            <tr>
                                <th>Tanggal Input</th>
                                <th>Tanggal Pelaporan</th>
                                <th>NOPD</th>
                                <th>NOP</th>
                                <th>Nama WP</th>
                                <th>Alamat OP</th>
                                <th>Status</th>
                                <th>Detail</th>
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

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- DETAIL BPHTB -->
<div class="modal fade" id="bphtb-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <p>
                    <table class="table table-bordered table-striped table-hover">
                        <h4>PESAN PETUGAS :</h4>
                        <tr>
                            <td class="alert alert-danger" id="ket_petugas"></td>
                        </tr>
                        <hr>
                    </table>
                    <h4>A. Data Wajib Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nama Wajib Pajak</th>
                            <td id="namawp"></td>
                        </tr>
                        <tr>
                            <th>NIK Wajib Pajak</th>
                            <td id="nikwp"></td>
                        </tr>
                        <tr>
                            <th>NPWP Wajib Pajak</th>
                            <td id="npwpwp"></td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td id="alamatwp"></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td id="propinsiwp"></td>
                        </tr>
                        <tr>
                            <th>Kabupaten/Kota</th>
                            <td id="kotawp"></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td id="kecamatanwp"></td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td id="kelurahanwp"></td>
                        </tr>
                        <tr>
                            <th>No. Telp</th>
                            <td id="telpwp"></td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td id="emailwp"></td>
                        </tr>
                        <tr>
                            <th>Kebangsaan</th>
                            <td id="kebangsaan"></td>
                        </tr>
                        <tr>
                            <th>Negara Asal</th>
                            <td id="negara_asal"></td>
                        </tr>
                        <tr>
                            <th>No. KITAS/KITAP</th>
                            <td id="no_paspor"></td>
                        </tr>
                        <tr>
                            <th>Nama Penjual</th>
                            <td id="namapenjual"></td>
                        </tr>
                        <tr>
                            <th>Alamat Penjual</th>
                            <td id="alamatpenjual"></td>
                        </tr>
                    </table>
                    <h4>B. Data Objek Pajak </h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140">Nomor Objek Pajak (NOP) PBB</th>
                            <td id="nop"></td>
                        </tr>
                        <tr>
                            <th>Letak tanah dan atau bangunan</th>
                            <td id="alamatop"></td>
                        </tr>
                        <tr>
                            <th>Provinsi</th>
                            <td id="propinsiop"></td>
                        </tr>
                        <tr>
                            <th>Kabupaten/Kota</th>
                            <td id="kotaop"></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td id="kecamatanop"></td>
                        </tr>
                        <tr>
                            <th>Kelurahan</th>
                            <td id="kelurahanop"></td>
                        </tr>
                        <tr>
                            <th>Jenis perolehan hak atas tanah dan atau bangunan</th>
                            <td id="jenisperolehan"></td>
                        </tr>
                        <tr>
                            <th>Nomor Sertifikat / SKBPN / Risalah Lelang / No. AJB</th>
                            <td id="nosertifikat"></td>
                        </tr>
                        <tr>
                            <th>Tanggal Sertifikat / SKBPN / Risalah Lelang / No. AJB</th>
                            <td id="tglsertifikat"></td>
                        </tr>
                        <tr>
                            <th>Nama PPAT</th>
                            <td id="nm_ppat"></td>
                        </tr>
                    </table>
                    @component('bphtb.pembetulan.tab')
                    <h4>C. PERHITUNGAN BPHTB TERUTANG</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="2">1. Harga Transaksi / Nilai Pasar (Diisi luas tanah dan atau bangunan yang haknya diperoleh) </th>
                            <th width="150" id="nilaipasar"></th>
                        </tr>
                        <tr>
                            <td width="140">a. Luas Bumi</td><td colspan="2" id="luastanah"></td>
                        </tr>
                        <tr>
                            <td>b. Luas Bangunan</td><td colspan="2" id="luasbangunan"></td>
                        </tr>
                    </table>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="4">2. Dalam hal harga tidak diketahui/tidak jelas/lebih rendah dari NJOP maka </th>
                        </tr>
                        <tr>
                            <th>Uraian</th>
                            <th>Luas</th>
                            <th>NJOP PBB / m<sup>2</sup></th>
                            <th>Luas X NJOP PBB / m<sup>2</sup></th>
                        </tr>
                        <tr>
                            <td>Tanah (Bumi)</td>
                            <td id="luastanah1"></td>
                            <td id="njopbumim2"></td>
                            <td id="njopbumi"></td>
                        </tr>
                        <tr>
                            <td>Bangunan</td>
                            <td id="luasbangunan1"></td>
                            <td id="njopbangunanm2"></td>
                            <td id="njopbangunan"></td>
                        </tr>
                        <tr>
                            <td>Tanah (Bumi) Bersama</td>
                            <td id="luastanahbersama1"></td>
                            <td id="njopbumibersamam2"></td>
                            <td id="njopbumibersama"></td>
                        </tr>
                        <tr>
                            <td>Bangunan Bersama</td>
                            <td id="luasbangunanbersama1"></td>
                            <td id="njopbangunanbersamam2"></td>
                            <td id="njopbangunanbersama"></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td>NJOP PBB</td>
                            <td id="njoptotal"></td>
                        </tr>
                    </table>
                    <h4>D. PENGHITUNGAN BPHTB ( Hanya diisi berdasarkan penghitungan Wajib Pajak )</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140" colspan="2">Jenis APHB</th>
                            <td id="aphb"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Pembagi APHB</th>
                            <td id="pembagi_aphb"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai APHB</th>
                            <td id="nilai_aphb"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak ( NPOP )</th>
                            <td id="npop"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak Tidak Kena Pajak ( NPOPTKP )</th>
                            <td id="npoptkp"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Perolehan Objek Pajak Kena Pajak ( NPOPKP )</th>
                            <td id="npopkp"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang terutang</th>
                            <td id="bphtb_terutang"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Persentase Pengurangan %
                            </th>
                            <td id="persen_pengurangan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Pengurangan
                            </th>
                            <td id="nilai_pengurangan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Persentase Pembebasan %
                            </th>
                            <td id="persen_pembebasan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Nilai Pembebasan
                            </th>
                            <td id="nilai_pembebasan"></td>
                        </tr>
                        <tr>
                        <tr>
                            <th width="140" colspan="2">Pengenaan 50% karena waris / hibah wasiat / pemberian hak pengelolaan *)</th>
                            <td id="nilai_pengenaan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar</th>
                            <td id="nilaibphtb"></td>
                        </tr>
                    </table>
                    <h4>E. Jumlah Setoran berdasarkan</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th width="140" colspan="2">Penghitungan Wajib Pajak</th>
                        </tr>
                        <tr>
                            <th width="140">Jumlah Yang Disetor</th>
                            <td id="nilaibphtb1"></td>
                        </tr>
                        <tr>
                            <th width="140">Terbilang</th>
                            <td id="terbilangbphtb"></td>
                        </tr>
                    </table>
                    <h4>F. Dokumen Pendukung</h4>
                    <hr>
                    <div id="dokumen"></div>
                    @endcomponent
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL INFO -->
<div class="modal fade" id="bphtb-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI </h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_verifikasi"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Verifikasi</th>
                        <td id="tgl_verifikasi"></td>
                    </tr>
                    <tr>
                        <th>NIP Pemroses</th>
                        <td id="nip_approve"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="modal-loader" role="dialog">
    <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
        <div class="modal-content">
            <div class="modal-body text-center">
                <img src="{{asset('images/loader.gif')}}"><br>
                Mohon Menunggu.. <br>
                Sedang Menyiapkan Data..
            </div>
        </div>
    </div>
</div>
@include('bphtb.pembetulan.index')
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Custom JS -->
<script type="text/javascript">
    $(function() {
        $('#bphtb-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true,
            order: [[ 0, "desc" ], [ 4, "desc" ]],
            serverSide: true,
            processing: true,
            responsive: true,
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
                url: "{{url('ppat/objekpajak/bphtb/pelaporan')}}",
                dataType: "json",
                type: "POST",
                data: {
                    _token: "{{csrf_token()}}"
                }
            },
            columns: [
                {
                    data: "tanggal_input"
                },
                {
                    data: "tanggal_pelaporan"
                },
                {
                    data: "nopd"
                },
                {
                    data: "nop"
                },
                {
                    data: "nama_wp"
                },
                {
                    data: "alamat_op"
                },
                {
                    data: "status"
                },

                {
                    data: "detail"
                },
                {
                    data: "aksi",
                    searchable: false,
                    orderable: false
                }
            ]
        });

    })

    $('#bphtb-table').on('processing.dt', function ( e, settings, processing ) {
        if (processing) {
            $('#modal-loader').modal({backdrop: false});
        } else {
            $('#modal-loader').modal('hide');
        }
    });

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
                url: "{{ url('ppat/messaging/thread') }}",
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

    function detail_bphtb(id) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('ppat/objekpajak/bphtb/detail') }}",
            success: function(data) {
                setDetailPembetulan(data);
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
                $('#nop').html(data.nop_pbb);
                $('#alamatop').html(data.alamat_op);
                $('#propinsiop').html(data.propinsi);
                $('#kotaop').html(data.kota);
                $('#kecamatanop').html(data.kecamatan);
                $('#kelurahanop').html(data.kelurahan);
                $('#jenisperolehan').html(data.jenisperolehan);
                $('#nosertifikat').html(data.no_sertipikat);
                $('#tglsertifikat').html(data.tgl_sertipikat);
                $('#nm_ppat').html(data.nama_ppat);
                // C
                $('#nilaipasar').html(data.hrgtransaksi);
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
                $('#ket_petugas').html(data.keterangan);
                $('#bphtb-detail').modal('show');
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    function detail_info(id) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', id:id},
            url: "{{ url('ppat/objekpajak/bphtb/detail') }}",
            success: function(data) {
                $('#pesan_verifikasi').html(data.pesan_verifikasi);
                $('#tgl_verifikasi').html(data.tgl_verifikasi);
                $('#nip_approve').html(data.nip_approve);
                $('#bphtb-info').modal('show');
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }

    var update_status = function(id) {
        swal({
            title: "Apakah Anda Yakin?",
            text: "Setelah data diproses, SSPD BPHTB tidak dapat di edit kembali.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            closeOnConfirm: false
        }, function () {
            $('#update_status'+id).submit();
        });
    }

    var delete_bphtb = function(id) {
        var row_bphtb = document.getElementById("row_"+id);
        // alert(row_bphtb);
        swal({
            title: "Apakah Anda Yakin?",
            text: "Akan menghapus data BPHTB ini.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, Saya Yakin!",
            closeOnConfirm: false
        }, function () {
            $('.action'+id).hide();
            $('.loader'+id).show();
            // row_bphtb.remove();
            swal.close();
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {_token: '{{ csrf_token() }}', id_nopd:id},
                url: "{{ url('ppat/objekpajak/bphtb/delete_bphtb') }}",
                success: function(data) {
                    // $('.action'+id).show();
                    // $('.loader'+id).hide();
                    // showNotification('alert-success', 'Data Permohonan berhasil dibatalkan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    if (data.status != null && data.status == 500) {
                        // showNotification('alert-error', data.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');

                        swal("Peringatan !", data.message, "error");
                    }else{
                        $('.action'+id).show();
                        $('.loader'+id).hide();
                        // showNotification('alert-success', 'Data Permohonan berhasil dibatalkan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        window.location.reload();
                    }
                },
                error: function(data) {
                    $('.action'+id).show();
                    $('.loader'+id).hide();
                    console.log(data);
                }
            });
        });
    }

    function cekpembayaran(id, kodebayar, is_pengurangan, is_pembebasan) {
        $('.action'+id).hide();
        $('.loader'+id).show();
        $.ajax({
            url: "{{url('ppat/pembayaran/bphtb/cekpembayarannew')}}",
            data: {_token: '{{ csrf_token() }}', kode_bayar:kodebayar},
            type: 'POST',
            dataType: 'json',
            success: function(data) {
                //TODO is_pengurangan
                if (data.valid) {
                    swal({
                        title: "Berhasil!",
                        text: data.message,
                        type: 'success',
                    }, function() {
                        if (is_pengurangan) {
                            window.location.replace("{{url('/ppat/pelayanan/tambah_bphtb_pengurangan?q=')}}" + id);
                        } else if (is_pembebasan == 2) {
                            window.location.replace("{{url('/ppat/pelayanan/tambah_bphtb_pembebasan_103?q=')}}" + id);
                        } else {
                            window.location.replace("{{url('/ppat/pelayanan/tambah_bphtb?q=')}}" + id);
                        }
                    });
                } else {
                    swal({
                        title: "Pembayaran Belum Diterima",
                        icon: 'error',
                        text: 'Mohon Cek Kembali Transaksi Pembayaran Anda',
                    });
                }
                $('.action'+id).show();
                $('.loader'+id).hide();
            },
            error: function(data) {
                swal({
                        title: "Pembayaran Belum Diterima",
                        type: 'error',
                        text: 'Mohon Cek Kembali Pembayaran Anda',
                    });
                $('.action'+id).show();
                $('.loader'+id).hide();
                console.log(data);
            }
        });
    }
</script>
@endpush
