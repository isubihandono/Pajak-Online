<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 style="text-align:center;margin-bottom:20px"> PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;"> Jl. Abdul Muis No.66
                        Telp.3865580-85 Fax.3865788 Jakarta 10110 </span>
                </h3>

                <h5 style="text-align:center;"> SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) <br>
                    PAJAK REKLAME <br>
                    <span style="font-size: 14px; margin-top: 10px; display: inline-block;"> NOMOR
                        {{ $dataDetail->nomorpenetapan }} </span>
                </h5>

                <form action="{{ url('wp/reklame/updatePelayanan') }}" method="post" enctype="multipart/form-data"
                    id="form-perpanjangan">
                    @csrf
                    <table class="table table-bordered table-striped table-hover">
                        <tr>
                            <td>Unit Pengelola</td>
                            <td>
                                {{ $dataDetail->kantor->unitkerja }}
                            </td>
                        </tr>
                        <tr>
                            <td>Jenis Permohonan</td>
                            <td>{{ $masterPelayanan->id_pelayanan == 25 ? 'Pendaftaran Baru' : ($masterPelayanan->id_pelayanan == 26 ? 'Perpanjangan' : 'Pembetulan') }}</td>
                        </tr>
                        <tr>
                            <td>Jenis Wajib Pajak <span class="col-red">*</td>
                            <td>
                                <?php
                                $biro = $detailPelayanan->jeniswp == 'BIRO' ? 'Diselenggarakan Pihak Ketiga (Biro Reklame Terdaftar)' : 'Diselenggarakan Sendiri';
                                echo $biro;
                                ?>
                            </td>
                        </tr>
                        <tr id="dikuasakan" style="display:none">
                            <td>Status Kuasa <span class="col-red">*</td>
                            <td>
                                <?php
                                $kuasa = $detailPelayanan->jeniskuasa == 'DIKUASAKAN' ? 'Dikuasakan' : 'Tidak Dikuasakan';
                                echo $kuasa;
                                ?>
                            </td>
                        </tr>
                    </table>
                    <div id="wizard_horizontal">
                        <h2>Data Pemilik</h2>

                        <hr>
                        <div id="diberikankuasa" style="display:none    ">
                            <h4>Nama Yang Diberikan Kuasa :</h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <td width="20%">Nama Kuasa</td>
                                    <td>{{ $detailPelayanan->namakuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Alamat Kuasa</td>
                                    <td>
                                        {{ $detailPelayanan->alamatkuasa }}, RT {{ $detailPelayanan->rtkuasa }}, RW
                                        {{ $detailPelayanan->rwkuasa }}, Kode Pos {{ $detailPelayanan->kodeposkuasa }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Kelurahan Kuasa</td>
                                    <td>{{ $detailPelayanan->kelurahankuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Kecamatan Kuasa</td>
                                    <td>{{ $detailPelayanan->kecamatankuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Kota/Kab. Adm Kuasa</td>
                                    <td>{{ $detailPelayanan->kabkotkuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Provinsi Kuasa</td>
                                    <td>{{ $detailPelayanan->provinsikuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon Kuasa</td>
                                    <td>{{ $detailPelayanan->nomortelpkuasa }}</td>
                                </tr>
                                <tr>
                                    <td>Email Kuasa</td>
                                    <td>{{ $detailPelayanan->emailkuasa }}</td>
                                </tr>
                            </table>
                        </div>

                        {{-- <hr>
                        <h4>I. Data Pemilik Konstruksi :</h4>
                        <hr>

                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td width="35%">Nomor Induk Kependudukan (NIK) / <br>Nomor Pokok Wajib Pajak (NPWP)
                                    Pemilik Konstruksi</td>
                                <td>{{ $detailPelayanan->niknpwppemilik }}</td>
                            </tr>
                            <tr>
                                <td>Nama Pemilik Konstruksi</td>
                                <td>{{ $detailPelayanan->namapemilik }}</td>
                            </tr>
                            <tr>
                                <td>Alamat Pemilik Konstruksi</td>
                                <td>
                                    {{ $detailPelayanan->alamatpemilik }} ,RT {{ $detailPelayanan->rtpemilik }}, RW
                                    {{ $detailPelayanan->rwpemilik }}, Kode Pos {{ $detailPelayanan->kodepospemilik }}
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan</td>
                                <td>{{ $detailPelayanan->kelpemilik }}</td>
                            </tr>
                            <tr>
                                <td>Kecamatan</td>
                                <td>{{ $detailPelayanan->kecpemilik }}</td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm</td>
                                <td>{{ $detailPelayanan->dati2pemilik }}</td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon Pemilik Konstruksi</td>
                                <td>{{ $detailPelayanan->telppemilik }}</td>
                            </tr>
                        </table> --}}

                        <hr>
                        <h4>A. Pemilik Produk / Jasa / Materi :</h4>
                        <hr>

                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td width="35%">Nomor Induk Kependudukan (NIK) / <br>Nomor Pokok Wajib Pajak (NPWP)
                                    Pemilik Reklame</td>
                                <td>{{ $detailPelayanan->niknpwppemilikprod }}</td>
                            </tr>
                            <tr>
                                <td>Nama Pemilik Reklame</td>
                                <td>{{ $detailPelayanan->namapemilikprod }}</td>
                            </tr>
                            <tr>
                                <td>Alamat Pemilik Reklame</td>
                                <td>
                                    {{ $detailPelayanan->alamatpemilikprod }} ,RT
                                    {{ $detailPelayanan->rtpemilikprod }}, RW {{ $detailPelayanan->rwpemilikprod }},
                                    Kode Pos {{ $detailPelayanan->kodepospemilikprod }}
                                </td>
                            <tr>
                                <td>Kelurahan</td>
                                <td>{{ $detailPelayanan->kelpemilikprod }}</td>
                            </tr>
                            <tr>
                                <td>Kecamatan</td>
                                <td>{{ $detailPelayanan->kecpemilikprod }}</td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm</td>
                                <td>{{ $detailPelayanan->dati2pemilikprod }}</td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon Pemilik Reklame</td>
                                <td>{{ $detailPelayanan->telppemilikprod }}</td>
                            </tr>
                        </table>


                        {{-- <h2>Data Reklame</h2>
                        <hr> --}}
                        <h4>B. Wajib Pajak (Pemilik produk/jasa/materi reklame atau Pihak Ketiga jika penyelenggaraan reklame dikerjasamakan dengan Pihak Ketiga) :</h4>
                        <hr>

                        <table class="table table-bordered table-striped table-hover">
                            <tr>
                                <td>Nama Wajib Pajak/ Badan Hukum Lama</td>
                                <td>{{ $dataDetail->namawpreklame }}</td>
                            </tr>
                            <tr>
                                <td>Alamat Wajib Pajak/ Badan Hukum Lama</td>
                                <td>{{ $dataDetail->alamatwpreklame }}</td>
                            </tr>
                            <tr>
                                <td width="35%">Nomor Induk Kependudukan (NIK) / <br>Nomor Pokok Wajib Pajak (NPWP)
                                    Wajib Pajak</td>
                                <td>{{ $detailPelayanan->niknpwpwp }}</td>
                            </tr>
                            <tr>
                                <td>Nama Wajib Pajak</td>
                                <td>{{ $dataDetail->namawpreklame }}</td>
                            </tr>
                            <tr>
                                <td>Alamat Wajib Pajak</td>
                                <td>
                                    {{ $detailPelayanan->alamatwp }} ,RT {{ $detailPelayanan->rtwp }}, RW
                                    {{ $detailPelayanan->rwwp }},Kode Pos {{ $detailPelayanan->kodeposwp }}
                                </td>
                            </tr>
                            <tr>
                                <td>Kelurahan</td>
                                <td>{{ !empty($dataDetail->kelwp) ? $dataDetail->kelwp : $dataDetail->domisiliwp_namakel }}</td>
                            </tr>
                            <tr>
                                <td>Kecamatan</td>
                                <td>{{ !empty($dataDetail->kecwp) ? $dataDetail->kecwp : $dataDetail->domisiliwp_namakec }}</td>
                            </tr>
                            <tr>
                                <td>Kota/Kab. Adm</td>
                                <td>{{ $dataDetail->dati2wp }}</td>
                            </tr>
                            <tr>
                                <td>Email Wajib Pajak/ Badan Hukum <span class="col-red">*</span></td>
                                <td>{{ $dataDetail->emailwp }}</td>
                            </tr>
                            <tr>
                                <td>Nomor Telepon/ HP/ Faks <span class="col-red">*</span></td>
                                <td>{{ $dataDetail->telpwp }}</td>
                            </tr>
                            @if ($detailPelayanan->kodejenisperhitungan != 'N')
                                <tr>
                                    <td>Nama Biro Reklame<span id="biro-requred" class="col-red" style="display:none;">
                                            *</span></td>
                                    <td>
                                        @foreach ($dataBiro as $biro)
                                            @if ($biro->no == $detailPelayanan->idbiro)
                                                {{ $biro->no }} - {{ $biro->nama }}
                                            @else
                                            @endif
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <td>Nilai Kontrak<span id="nilaikontrak-requred" class="col-red" style="display:none;">
                                            *</span></td>
                                    <td>Rp. {{ fnumber($detailPelayanan->nilai_kontrak) }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>Jenis Perhitungan Pajak</td>
                                    <td>{{ $detailPelayanan->kodejenisperhitungan == 'N' ? 'Nilai Sewa Reklame' : 'Nilai Kontrak' }}
                                    </td>
                                </tr>
                            @endif
                        </table>

                        <hr>
                        <h4>C. Objek Pajak :</h4>
                        <hr>

                        <table class="table table-bordered table-striped table-hover">

                            <tr>
                                <td>Teks Reklame</td>
                                <td>{{ $dataDetail->teksreklame }}
                                </td>
                            </tr>
                            <tr>
                                <td>Jenis reklame</td>
                                <td>
                                    {{  $dataDetail->namajenis }}
                                </td>
                            </tr>
                            <tr {{ in_array($dataDetail->kodejenisreklame, ['0107', '0900', '1000']) ? '' : 'style=display:none;' }}
                                id="masadetik">
                                <td>Input Masa Detik Perhari <span class="col-red">*</span></td>
                                <td>{{ $detailPelayanan->masadetikperhari }} Detik</td>
                            </tr>
                            <tr>
                                <td>Alamat/ Tempat Pemasangan</td>
                                <td>
                                    <table style="width:100%">
                                        <tr>
                                            <td style="width:30px;">a.</td>
                                            <td style="width:180px;">Nama Tempat</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->nama : $dataDetail->tempatpasang }}</td> --}}
                                            <td>{{  $dataDetail->tempatpasang }}</td>

                                        </tr>
                                        <tr>
                                            <td>b.</td>
                                            <td>Alamat Pemasangan</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->namajalan : $dataDetail->alamatpasang }} --}}
                                            {{-- </td> --}}
                                            <td>{{ $dataDetail->alamatpasang }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>c.</td>
                                            <td>No. Kavling</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->nokav : $dataDetail->nokavpasang }}</td> --}}
                                            <td>{{ $dataDetail->nokavpasang }}</td>

                                        </tr>
                                        <tr>
                                            <td>d.</td>
                                            <td>Kelurahan</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->namakelurahan : $dataDetail->kelpasang }}</td> --}}
                                            <td>{{ $dataDetail->kelpasang }}</td>

                                        </tr>
                                        <tr>
                                            <td>e.</td>
                                            <td>Kecamatan</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->namakecamatan : $dataDetail->kecpasang }}</td> --}}
                                            <td>{{ $dataDetail->kecpasang }}</td>

                                        </tr>
                                        <tr>
                                            <td>f.</td>
                                            <td>Kota/Kab. Adm</td>
                                            {{-- <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->namawilayah : $dataDetail->dati2pasang }}</td> --}}
                                            <td>{{ $dataDetail->dati2pasang }}</td>

                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>Titik Pasang (Latitude/Longitude)</td>
                                <td>({{ $detailPelayanan->latitude . ' , ' . $detailPelayanan->longitude }})</td>
                            </tr>
                            {{-- <tr>
                                <td>NOP PBB</td>
                                <td>{{ $detailPelayanan->noppbbreklame }}</td>
                            </tr> --}}
                            <tr>
                                <td>No. Polisi</td>
                                <td>{{ $dataDetail->nopolreklame }}</td>
                            </tr>
                            {{-- <tr>
                                <td>Keterangan Reklame</td>
                                <td>{{ $masterPelayanan->id_pelayanan == 26 ? $dataDetail->keterangan : $dataDetail->keteranganreklame }}
                                </td>
                            </tr> --}}
                            <tr>
                                <td>Status Reklame</td>
                                <td>{{ ($dataDetail->kodestatusreklame == 'T' ? 'T E T A P' : 'T I D A K  T E T A P') }}
                                </td>
                            </tr>
                            {{-- <tr>
                                <td>Status Lokasi Pemasangan</td>
                                <td>
                                    @foreach ($dataStatus as $key => $status)
                                        {{ $status->nama_lokasi == $dataDetail->nama_lokasi ? $status->nama_lokasi : '' }}
                                    @endforeach
                                </td>
                            </tr> --}}
                            <tr>
                                <td>Kode/Kelas Jalan</td>
                                <td>{{ $dataDetail->namakelas }}</td>
                            </tr>
                            <tr>
                                <td>Tata letak Pemasangan Reklame</td>
                                <td>{{ ($dataDetail->kodeletakreklame == 'O' ? 'LUAR RUANGAN' : 'DALAM RUANGAN') }}
                                </td>
                            </tr>
                            <tr>
                                <td>Ukuran Reklame</td>
                                <td>
                                    <table width="100%">
                                        <tr>
                                            <td>Muka 1 :</td>
                                            <td>
                                                {{ $detailPelayanan->panjang1 }}
                                            </td>
                                            <td>x</td>
                                            <td>
                                                {{ $detailPelayanan->lebar1 }}
                                            </td>
                                            <td>=</td>
                                            <td>
                                                {{ round($detailPelayanan->panjang1 * $detailPelayanan->lebar1, 2) }}
                                                m<sup>2</sup>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Muka 2 :</td>
                                            <td>
                                                {{ $detailPelayanan->panjang2 }}
                                            </td>
                                            <td>x</td>
                                            <td>
                                                {{ $detailPelayanan->lebar2 }}

                                            </td>
                                            <td>=</td>
                                            <td>
                                                {{ round($detailPelayanan->panjang2 * $detailPelayanan->lebar2, 2) }}
                                                m<sup>2</sup>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Muka 3 :</td>
                                            <td>
                                                {{ $detailPelayanan->panjang3 }}
                                            </td>
                                            <td>x</td>
                                            <td>
                                                {{ $detailPelayanan->lebar3 }}
                                            </td>
                                            <td>=</td>
                                            <td>
                                                {{ round($detailPelayanan->panjang3 * $detailPelayanan->lebar3, 2) }}
                                                m<sup>2</sup>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Muka 4 :</td>
                                            <td>
                                                {{ $detailPelayanan->panjang4 }}
                                            </td>
                                            <td>x</td>
                                            <td>
                                                {{ $detailPelayanan->lebar4 }}
                                            </td>
                                            <td>=</td>
                                            <td>
                                                {{ round($detailPelayanan->panjang4 * $detailPelayanan->lebar4, 2) }}
                                                m<sup>2</sup>
                                            </td>
                                        </tr>
                                        <tr>
                                            <?php
                                                $luas = $detailPelayanan->panjang1 * $detailPelayanan->lebar1 + $detailPelayanan->panjang2 * $detailPelayanan->lebar2 + $detailPelayanan->panjang3 * $detailPelayanan->lebar3 + $detailPelayanan->panjang4 * $detailPelayanan->lebar4;
                                                $luas = round($luas, 2);
                                            ?>
                                            <td colspan="4">JUMLAH LUAS REKLAME</td>
                                            <td>=</td>
                                            <td>{{ $luas }} m<sup>2</sup>
                                            </td>
                                        </tr>

                                        <tr style="display: {{ (!empty($dataDetail->luasreklame) ? (($dataDetail->luasreklame == $detailPelayanan->luasreklame) ? 'none' : '') : (!empty($dataDetail->luas) ? (($dataDetail->luas == $detailPelayanan->luasreklame) ? 'none' : '' ) : '')) }}">
                                            <td style="color:red;" align="center" colspan="5"><b>TERJADI PERUBAHAN
                                                    PADA UKURAN REKLAME. <br>LUAS
                                                    TOTAL
                                                    SEBELUMNYA: {{ $dataDetail->luas }} m<sup>2</sup></b></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td>Ketinggian Reklame (dari tanah sampai dengan ambang atas bidang reklame) <span
                                        class="col-red">*</span></td>
                                <td>{{ $dataDetail->ketinggianreklame }}</td>
                            </tr>
                            {{-- <tr>
                                <td>Jumlah Muka</td>
                                <td>{{ $detailPelayanan->jumlahmuka }}</td>
                            </tr> --}}
                            <tr>
                                <td>Jumlah Pemasangan</td>
                                <td>{{ $dataDetail->jumlahpemasangan }}
                                </td>
                            </tr>
                            {{-- <tr>
                                <td>Jangka Waktu Pemasangan Lama</td>
                                <td>
                                    {{ date('d-m-Y', strtotime($detailPelayanan->tglawal)) }}
                                    &nbsp;&nbsp;<sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                                    {{ date('d-m-Y', strtotime($detailPelayanan->tglakhir)) }}
                                </td>
                            </tr> --}}
                            <tr>
                                <td>Jangka Waktu Pemasangan Baru <span class="col-red">*</span></td>
                                <?php
                                $oldDate = new Carbon\Carbon($detailPelayanan->tglawalbaru);
                                // $oldDate->addDays(1);
                                ?>
                                <td>
                                    {{ date('d-m-Y', strtotime($oldDate)) }}
                                    &nbsp;&nbsp;<sup>s</sup>/<sub>d</sub>&nbsp;&nbsp;
                                    {{ $akhirpasangbaru }}
                                </td>
                            </tr>
                            <tr>
                                <td>Masa Pajak</td>
                                <td>{{ $detailPelayanan->masapajak }} Hari </td>
                            </tr>
                            <tr>
                                <td>Isi Materi Reklame</td>
                                <td>
                                    @foreach ($dataTipe as $key => $val)
                                        {{ $val->kodetipe == $detailPelayanan->kodejenisproduk ? $val->namatipe : '' }}
                                    @endforeach
                                </td>
                            </tr>
                            <tr>
                                <td width="35%">Nomor Izin PTSP</td>
                                <td>{{ $detailPelayanan->nomorizinptsp }}</td>
                            </tr>
                            {{-- <tr>
                                <td>Status Produk</td>
                                <td>{{ $dataDetail->produk_reklame }}</td>
                            </tr>
                            <tr>
                                <td>Tanda Pengenal Usaha</td>
                                <td>{{ $detailPelayanan->pengenal }}</td>
                            </tr> --}}
                            <tr>
                                <td>SKPD Diajukan Kompensasi</td>
                                <td>{{ (!empty($masterPelayanan->no_skpdlb)) ? $masterPelayanan->no_skpdlb : '-' }}</td>
                            </tr>
                        </table>


                        {{-- <h2>Keterangan Tambahan</h2>

                        <hr> --}}
                        <h4>D. Keterangan :</h4>
                        <hr>

                        <div class="row clearfix">
                            <div class="col-sm-12">
                                <div class="form-group" style="width:100%">
                                    {{ $detailPelayanan->keterangan }}
                                </div>
                            </div>
                        </div>
                        @foreach ($dataPendukung as $pendukung)
                            <div class="row clearfix data-pendukung">
                                <div class="col-xs-3">
                                    <?php
                                    $src = asset('images/no-image.jpg');
                                    $href = '';
                                    ?>
                                    @foreach ($pendukungPelayanan as $pelayanan)
                                        @if ($pelayanan->dokumenid == $pendukung->dokumenid)
                                            @if (strtolower($pelayanan->filetype) == 'pdf')
                                                <?php $src = url('images/pdf.png'); ?>
                                                @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                    <?php $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pelayanan->filelampiran).'/'.$masterPelayanan->id); ?>
                                                @else
                                                    <?php $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                @endif
                                            @elseif(strtolower($pelayanan->filetype) == 'xls' || strtolower($pelayanan->filetype) == 'xlsx')
                                                <?php $src = url('images/excel.png'); ?>
                                                @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                    <?php $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pelayanan->filelampiran).'/'.$masterPelayanan->id); ?>
                                                @else
                                                    <?php $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                @endif
                                            @else
                                                @if (str_contains($pelayanan->filelampiran, 'HCP://'))
                                                    <?php $src = $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pelayanan->filelampiran).'/'.$masterPelayanan->id); ?>
                                                    <?php $href = url('wp/pelayanan/download_dokumen_khusus_reklame/' . str_replace('HCP://', '', $pelayanan->filelampiran).'/'.$masterPelayanan->id); ?>
                                                @else
                                                    <?php $src = $href = url('images/WP/' . $detailPelayanan->niknpwpkuasa . 'depepe/' . $pelayanan->filelampiran); ?>
                                                @endif
                                            @endif
                                        @endif
                                    @endforeach
                                    <img src="{{ $src }}" class="img-responsive thumbnail"
                                        id="display-image-dokumen-pendukung{{ $pendukung->dokumenid }}"
                                        style="max-width: 80%; max-height: 80px;">
                                    <input type="file" name="imagedokumenpendukung{{ $pendukung->dokumenid }}"
                                        id="imagedokumenpendukung{{ $pendukung->dokumenid }}" style="display: none;"
                                        accept="image/*;capture=camera" />
                                </div>
                                <div class="col-xs-9">
                                    <p class="m-b-10 font-bold"> {{ $pendukung->dokumen }} </p>
                                    <span id="filename-dokumen-pendukung{{ $pendukung->dokumenid }}"><a
                                            href="{{ $href }}"
                                            target="_blank">{{ $pendukung->dokumen }}</a></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
