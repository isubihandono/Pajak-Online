<!-- ============== MODAL DIALOGUE ==================== -->


<!-- PEMINDAH BUKUAN -->
<div class="modal fade" id="pemindahbukuan" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">PEMINDAHBUKUAN</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th>NOPD Sumber</th>
                        <td colspan="2" id="nop"></td>
                    </tr>
                    <tr>
                        <th>BPHTB NOPD sumber yang harus dibayarkan</th>
                        <td colspan="2" id="bphtb_sumber"></td>
                    </tr>
                    <tr>
                        <th>NOPD Tujuan</th>
                        <form name="form" action="" method="post">
                            <td>
                                <input class="form-control" name="bphtb_tujuan1" id="bphtb_tujuan1">
                            </td>
                            <td>
                                <button onclick="cekbphtb()" type="button" class="btn btn-primary">cek</button>
                            </td>
                        </form>
                    </tr>
                    <tr>
                        <th>BPHTB NOPD tujuan yang harus dibayarkan</th>
                        <td colspan="2" id="bphtb_tujuan"></td>
                    </tr>
                    <tr id="verif" style="display: none">
                        <th id="verif" colspan="3" style="color:orangered">Jumlah tidak tesuai</th>
                    </tr>
                    <tr id="verif2" style="display: none">
                        <th id="verif2" colspan="3" style="color:orangered">NOPD tidak boleh sama</th>
                    </tr>
                    <tr id="verif3" style="display: none">
                        <th id="verif3" colspan="3" style="color:orangered">NOPD tidak ditemukan</th>
                    </tr>
                    <tr id="verif4" style="display: none">
                        <th id="verif4" colspan="3" style="color:orangered">NOPD telah terverifikasi</th>
                    </tr>
                    <tr id="verif5" style="display: none">
                        <th id="verif5" colspan="3" style="color:orangered">Wilayah tidak sesuai</th>
                    </tr>
                    <tr id="verif6" style="display: none">
                        <th id="verif6" colspan="3" style="color:orangered">NOPD Tujuan tidak boleh kosong</th>
                    </tr>
                    <tr id="sspdtujuan" style="display: none">
                        <th id="sspdtujuan"></th>
                    </tr>
                    <tr id="id_nopd_sumber" style="display: none">
                        <th id="id_nopd_sumber"></th>
                    </tr>
                    <tr id="id_nopd_tujuan" style="display: none">
                        <th id="id_nopd_tujuan"></th>
                    </tr>
                    <tr id="id_wil_sumber" style="display: none">
                        <th id="id_wil_sumber"></th>
                    </tr>
                    <tr id="id_wil_tujuan" style="display: none">
                        <th id="id_wil_tujuan"></th>
                    </tr>
                    <tr id="loadingpbk" style="display: none">
                        <th id="loadingpbk" colspan="3">
                            <img src="{{asset('images/loads.gif')}}" alt="Loading" style="display:block; float:center;" id="loadingState">
                        </th>
                     </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button onclick="cekjumlah()" style="float: right" type="button"
                    class="btn btn-primary btn-md">Proses</button>
            </div>
        </div>
    </div>
</div>


<!-- DETAIL BPHTB -->
<div class="modal fade" id="bphtb-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB </h4>
            </div>
            <div class="modal-body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN
                    DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <p>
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
                    <h4>C. PERHITUNGAN BPHTB TERUTANG</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="2">1. Harga Transaksi / Nilai Pasar (Diisi luas tanah dan atau bangunan yang
                                haknya diperoleh) </th>
                            <th width="150" id="nilaipasar"></th>
                        </tr>
                        <tr>
                            <td width="140">a. Luas Bumi</td>
                            <td colspan="2" id="luastanah"></td>
                        </tr>
                        <tr>
                            <td>b. Luas Bangunan</td>
                            <td colspan="2" id="luasbangunan"></td>
                        </tr>
                    </table>
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <th colspan="4">2. Dalam hal harga tidak diketahui/tidak jelas/lebih rendah dari NJOP maka
                            </th>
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
                            <th width="140" colspan="2">Pengenaan 50% karena waris / hibah wasiat / pemberian hak
                                pengelolaan *)</th>
                            <td id="nilai_pengenaan"></td>
                        </tr>
                        <tr>
                            <th width="140" colspan="2">Bea Perolehan Hak atas Tanah dan Bangunan yang harus dibayar
                            </th>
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
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<!-- DETAIL INFO -->
<div class="modal fade" id="message-info" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI </h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="140">Pesan</th>
                        <td id="pesan_verifikasi" style="white-space: pre-line"></td>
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


<!-- DETAIL PBB MODAL -->
<div class="modal fade" id="pelaporan-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">FORMULIR PERMOHONAN PELAYANAN</h4>
            </div>
            <!-- <div class="modal-header" id="disposisi"></div> -->
            <div class="modal-body">
                <div id="loader-detail-pelaporan" class="text-center">
                    <img src="{{ asset('images/loader.gif') }}"><br>
                </div>
                <div id="data-detail-pelaporan">
                    <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN
                        PENDAPATAN DAERAH</h3>
                    <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                    <hr>
                    <p>
                    <h4>I. Identitas Wajib Pajak :</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">

                        <tr>
                            <th width="200">No Pelayanan</th>
                            <td id="no_pelayanan"></td>
                        </tr>

                        <tr>
                            <th width="200">Nik/Npwp Wajib Pajak</th>
                            <td id="nik_npwp_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">Nama Wajib Pajak</th>
                            <td id="nama_pemohon"></td>
                        </tr>
                        <tr id="pembebasan1">
                            <th width="200">Status Wajib Pajak </th>
                            <td id="status_wp"></td>
                        </tr>
                        <tr id="pembebasan2">
                            <th width="200">Nomor SK Wajib Pajak </th>
                            <td id="no_sk_wp"></td>
                        </tr>
                        <tr id="pembebasan3">
                            <th width="500">Nama Yang Tertera Pada SK </th>
                            <td id="nama_yang_tertera_pada_sk"></td>
                        </tr>

                        <tr>
                            <th width="200">Alamat Wajib Pajak</th>
                            <td id="alamat_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">RT </th>
                            <td id="rt_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">RW </th>
                            <td id="rw_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">Kecamatan </th>
                            <td id="kec_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">Kelurahan </th>
                            <td id="kel_pemohon"></td>
                        </tr>
                        <tr>
                            <th width="200">No. Telp </th>
                            <td id="telp_pemohon"></td>
                        </tr>
                        <tr>
                            <th width="200">Email </th>
                            <td id="email_pemohon"></td>
                        </tr>
                    </table>
                    <h4>II. Data Objek :</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">


                        <tr>
                            <th width="200">Nama Objek Pajak </th>
                            <td id="nama_op"></td>
                        </tr>

                        <tr>
                            <th width="200">Alamat Objek </th>
                            <td id="alamat_objek"></td>
                        </tr>

                        <tr>
                            <th width="200">Provinsi </th>
                            <td> DKI Jakarta</td>
                        </tr>

                        <tr>
                            <th width="200">Kab/Kota </th>
                            <td id=dati2_objek> </td>
                        </tr>

                        <tr>
                            <th width="200">Kecamatan </th>
                            <td id=kec_objek> </td>
                        </tr>

                        <tr>
                            <th width="200">Kelurahan </th>
                            <td id=kel_objek> </td>
                        </tr>

                        <tr>
                            <th width="200">NPWPD </th>
                            <td id="npwpd_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">NOPD </th>
                            <td id="nopd_pemohon"></td>
                        </tr>

                        <tr>
                            <th width="200">Tahun Pajak </th>
                            <td id ="tahun_pajak_pemohon_sk" ></td>
                        </tr>

                        <tr>
                            <th width="200">No Ketetapan </th>
                            <td id="no_ketetapan_pemohon"></td>
                        </tr>

                    </table>

                    <h4>III. Jenis Pajak :</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">

                        <tr>
                            <th width="200">Jenis Pajak </th>
                            <td id="nama_pajak"></td>
                        </tr>
                    </table>

                    <h4>IV. Jenis Pelayanan Pajak :</h4>
                    <hr>
                    <table class="table table-bordered table-striped table-hover">

                        <tr>
                            <th width="200">Jenis Pelayanan </th>
                            <td id="nama"></td>
                        </tr>
                        <tr>
                            <th width="200">Sub Jenis Pelayanan </th>
                            <td id="sub_jenis"></td>
                        </tr>
                        <tr>
                            <th width="200">Nomor urut permohonan NOPD: (Khusus Permohonan Pengurangan Pribadi) </th>
                            <td id="sub_jenis"></td>
                        </tr>
                    </table>

                    <h4>V. Data Pendukung :</h4>
                    <div id="esppt"></div> 
                    <div id="pernyataan"> </div>
                    <div id="permohonan"> </div>
                    <hr>
                    <div id="datapendukung"></div>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
