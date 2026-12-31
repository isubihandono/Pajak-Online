<style type="text/css">
  html {
    padding: 0;
  }
  * {
    font-family: ARIAL !imprortant;
  }
  div {
    font-family: ARIAL;
    font-size: 9.2pt;
  }
</style>

<div>
  <p style="text-align:center">
    <img src="{{ public_path('images/jakarta.png') }}" width="80" />
  </p>
  <h3 style="text-align:center">
    <strong>
    BADAN PENDAPATAN DAERAH<br />
    PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA
    </strong>
  </h3>
  <p style="text-align:center">
    KEPUTUSAN KEPALA BADAN PENDAPATAN DAERAH<br />
    PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA
  </p>
  <p style="text-align:center">NOMOR {{$data->noskb}} TAHUN {{ date('Y') }}</p>
  <p style="text-align:center">TENTANG</p>
  <p style="text-align:center">
    PEJABAT PENERIMA PEMBEBASAN PAJAK BARANG JASA TERTENTU ATAS MAKANAN DAN/ATAU MINUMAN DAN JASA PERHOTELAN<br />
    PERWAKILAN NEGARA ASING {{strtoupper($data->namapemohon)}}
  </p>
  <p style="text-align:center">
    DENGAN RAHMAT TUHAN YANG MAHA ESA
  </p>
  <p style="text-align:center">
    KEPALA BADAN PENDAPATAN DAERAH PROVINSI<br />
    DAERAH KHUSUS IBUKOTA JAKARTA,
  </p>
  <p>&nbsp;</p>
  <table border="0" cellpadding="0" cellspacing="0" style="width:100%">
    <tbody>
      <tr>
        <td style="vertical-align: top; width: 100px">Menimbang</td>
        <td style="text-align:left; vertical-align: top; width: 20px">:</td>
        <td style="vertical-align: top">
          <table border="0" style="width:100%">
            <tbody>
              <tr>
                <td style="text-align:justify;vertical-align: top">a.</td>
                <td style="text-align:justify; padding-left: 3px">bahwa berdasarkan ketentuan Pasal 26 huruf b dan Pasal 28 Peraturan Gubernur Nomor 101 tahun 2017 tentang Pembebasan, Kelebihan Pembayaran Dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing, Pejabat Perwakilan Negara Asing dan Badan atau Perwakilan Lembaga Internasional sebagaimana telah beberapa kali diubah terakhir dengan Peraturan Gubernur Nomor 6 Tahun 2021, Kepala Badan Pendapatan Daerah menerbitkan Surat Keputusan Pejabat Perwakilan Negara Asing Penerima Pembebasan Pajak Hotel dan Pajak Restoran;</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">b.</td>
                <td style="text-align:justify; padding-left: 3px">bahwa berdasarkan surat Direktur Jenderal Protokol dan Konsuler Direktur Fasilitas Diplomatik Kementerian Luar Negeri nomor {{$data->no_surat}} tanggal {{$data->tgl_surat}} perihal Permohonan Pendaftaran Untuk Fasilitas Pembebasan Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman dan Jasa Perhotelan atas nota diplomatik nomor {{$data->no_diplomatik}} tertanggal {{$data->tgl_nota_diplomatik}} bagi Kedutaan {{$data->namapemohon}} di Jakarta yang diterima pada tanggal {{$data->tglproses}};</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">c.</td>
                <td style="text-align:justify; padding-left: 3px">bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a dan huruf b perlu menetapkan Keputusan Kepala Badan Pendapatan Daerah tentang Pejabat Penerima Pembebasan Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman dan Jasa Perhotelan Perwakilan Negara Asing Kedutaan {{$data->namapemohon}};</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top">Mengingat</td>
        <td style="text-align:left;vertical-align: top">:</td>
        <td style="vertical-align: top">
          <table border="0" style="width:100%">
            <tbody>
              <tr>
                <td style="text-align:justify;vertical-align: top">1.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 29 Tahun 2007 tentang Pemerintahan Provinsi Daerah Khusus Ibukota Jakarta sebagai Ibukota Negara Kesatuan Republik Indonesia (Lembaran Negara Republik Indonesia Tahun 2007 Nomor 93, Tambahan Lembaran Negara Republik Indonesia Nomor 4744);</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">2.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 23 Tahun 2014 tentang Pemerintahan Daerah (Lembaran Negara Republik Indonesia Tahun 2014 Nomor 244, Tambahan Lembaran Negara Republik Indonesia Nomor 5587) sebagaimana telah beberapa kali diubah terakhir dengan Undang-Undang Republik Indonesia Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja Menjadi Undang-Undang (Lembaran Negara Republik Indonesia Tahun 2023 Nomor 41, Tambahan Lembaran Negara Republik Indonesia Nomor 6865);</td>
              </tr>
              <!-- <tr>
                <td style="text-align:justify; vertical-align: top">3.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 30 Tahun 2014 tentang Administrasi Pemerintahan (Lembaran Negara Republik Indonesia Tahun 2014 Nomor 292, Tambahan Lembaran Negara Republik Indonesia Nomor 5601) sebagaimana telah beberapa kali diubah terakhir dengan Undang-Undang Republik Indonesia Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja Menjadi Undang-Undang (Lembaran Negara Republik Indonesia Tahun 2023 Nomor 41, Tambahan Lembaran Negara Republik Indonesia Nomor 6865);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">4.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 1 Tahun 2022 tentang Hubungan Keuangan Antara Pemerintah Pusat dan Pemerintahan Daerah (Lembaran Negara Republik Indonesia Tahun 2022 Nomor 4, Tambahan Lembaran Negara Republik Indonesia Nomor 6757);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">5.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Daerah Nomor 1 Tahun 2024 tentang Pajak Daerah dan Retribusi Daerah (Lembaran Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2024 Nomor 201, Tambahan Lembaran Daerah Provinsi Daerah Khusus Ibukota Jakarta Nomor 2041);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">6.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Gubernur Nomor 101 Tahun 2017 tentang Pembebasan, Kelebihan Pembayaran dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing, Pejabat Perwakilan Negara Asing dan Badan Atau Perwakilan Lembaga Internasional (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2017 Nomor 61027) sebagaimana telah beberapa kali diubah terakhir dengan Peraturan Gubernur Nomor 6 Tahun 2021 tentang Perubahan Kedua Atas Peraturan Gubernur Nomor 101 Tahun 2017 tentang Pembebasan, Kelebihan Pembayaran dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing, Pejabat Perwakilan Negara Asing dan Badan Atau Perwakilan Lembaga Internasional (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2021 Nomor 61002);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">7.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Gubernur Nomor 57 Tahun 2022 tentang Organisasi dan Tata Kerja Perangkat Daerah (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2022 Nomor 71023) sebagaimana telah beberapa kali diubah terakhir dengan Peraturan Gubernur Nomor 40 Tahun 2023 tentang Perubahan Kedua Atas Peraturan Gubernur Nomor 57 Tahun 2022 tentang Organisasi dan Tata Kerja Perangkat Daerah (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2023 Nomor 71012);</td>
              </tr> -->
              <tr>
                <td colspan="2">
                  <p>&nbsp;</p>
                </td>
              </tr>
              <tr>
                <td colspan="2" style="text-align: center;"></td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top"></td>
        <td style="text-align:left;vertical-align: top"></td>
        <td style="vertical-align: top">
          <table border="0" style="width:100%">
            <tbody>
              <!-- <tr>
                <td style="text-align:justify;vertical-align: top">1.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 29 Tahun 2007 tentang Pemerintahan Provinsi Daerah Khusus Ibukota Jakarta sebagai Ibukota Negara Kesatuan Republik Indonesia (Lembaran Negara Republik Indonesia Tahun 2007 Nomor 93, Tambahan Lembaran Negara Republik Indonesia Nomor 4744);</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">2.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 23 Tahun 2014 tentang Pemerintahan Daerah (Lembaran Negara Republik Indonesia Tahun 2014 Nomor 244, Tambahan Lembaran Negara Republik Indonesia Nomor 5587) sebagaimana telah beberapa kali diubah terakhir dengan Undang-Undang Republik Indonesia Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja Menjadi Undang-Undang (Lembaran Negara Republik Indonesia Tahun 2023 Nomor 41, Tambahan Lembaran Negara Republik Indonesia Nomor 6865);</td>
              </tr> -->
              <tr>
                <td style="text-align:justify; vertical-align: top">3.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 30 Tahun 2014 tentang Administrasi Pemerintahan (Lembaran Negara Republik Indonesia Tahun 2014 Nomor 292, Tambahan Lembaran Negara Republik Indonesia Nomor 5601) sebagaimana telah beberapa kali diubah terakhir dengan Undang-Undang Republik Indonesia Nomor 6 Tahun 2023 tentang Penetapan Peraturan Pemerintah Pengganti Undang-Undang Nomor 2 Tahun 2022 tentang Cipta Kerja Menjadi Undang-Undang (Lembaran Negara Republik Indonesia Tahun 2023 Nomor 41, Tambahan Lembaran Negara Republik Indonesia Nomor 6865);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">4.</td>
                <td style="text-align:justify; padding-left: 3px">Undang-Undang Nomor 1 Tahun 2022 tentang Hubungan Keuangan Antara Pemerintah Pusat dan Pemerintahan Daerah (Lembaran Negara Republik Indonesia Tahun 2022 Nomor 4, Tambahan Lembaran Negara Republik Indonesia Nomor 6757);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">5.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Daerah Nomor 1 Tahun 2024 tentang Pajak Daerah dan Retribusi Daerah (Lembaran Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2024 Nomor 201, Tambahan Lembaran Daerah Provinsi Daerah Khusus Ibukota Jakarta Nomor 2041);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">6.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Gubernur Nomor 101 Tahun 2017 tentang Pembebasan, Kelebihan Pembayaran dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing, Pejabat Perwakilan Negara Asing dan Badan Atau Perwakilan Lembaga Internasional (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2017 Nomor 61027) sebagaimana telah beberapa kali diubah terakhir dengan Peraturan Gubernur Nomor 6 Tahun 2021 tentang Perubahan Kedua Atas Peraturan Gubernur Nomor 101 Tahun 2017 tentang Pembebasan, Kelebihan Pembayaran dan Penagihan Pajak Daerah Kepada Perwakilan Negara Asing, Pejabat Perwakilan Negara Asing dan Badan Atau Perwakilan Lembaga Internasional (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2021 Nomor 61002);</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">7.</td>
                <td style="text-align:justify; padding-left: 3px">Peraturan Gubernur Nomor 57 Tahun 2022 tentang Organisasi dan Tata Kerja Perangkat Daerah (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2022 Nomor 71023) sebagaimana telah beberapa kali diubah terakhir dengan Peraturan Gubernur Nomor 40 Tahun 2023 tentang Perubahan Kedua Atas Peraturan Gubernur Nomor 57 Tahun 2022 tentang Organisasi dan Tata Kerja Perangkat Daerah (Berita Daerah Provinsi Daerah Khusus Ibukota Jakarta Tahun 2023 Nomor 71012);</td>
              </tr>
              <tr>
                <td colspan="2">
                  <p>&nbsp;</p>
                </td>
              </tr>
              <tr>
                <td colspan="2" style="text-align: center;">MEMUTUSKAN:</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td>
          <p>&nbsp;</p>
        </td>
        <td>
          <p>&nbsp;</p>
        </td>
        <td>
          <p>&nbsp;</p>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top">Menetapkan</td>
        <td style="text-align:left;vertical-align: top">:</td>
        <td style="vertical-align: top">
          <table border="0" style="width:100%">
            <tbody>
              <tr>
                <td style="text-align:justify;vertical-align: top">
                  <p>
                    KEPUTUSAN KEPALA BADAN PENDAPATAN DAERAH TENTANG PEJABAT PENERIMA PEMBEBASAN PAJAK BARANG JASA TERTENTU ATAS MAKANAN DAN/ATAU MINUMAN DAN JASA PERHOTELAN PERWAKILAN NEGARA ASING {{$data->namapemohon}}.
                  </p>
                </td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td>
          <p>&nbsp;</p>
        </td>
        <td>
          <p>&nbsp;</p>
        </td>
        <td>
          <p>&nbsp;</p>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top">
          <p>KESATU</p>
        </td>
        <td style="text-align:left;vertical-align: top">
          <p>:</p>
        </td>
        <td style="vertical-align: top;text-align:justify">
          <p>
            Memberikan pembebasan Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman dan Jasa Perhotelan berdasarkan Azas Timbal Balik <i>(Reciprocitas)</i> kepada Pejabat Perwakilan Negara Asing {{$data->namapemohon}} yang namanya tercantum dalam Lampiran Keputusan Kepala Badan ini.
          </p>
        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td style="vertical-align: top">KEDUA</td>
        <td style="text-align:left;vertical-align: top">:</td>
        <td style="vertical-align: top;text-align:justify">
          <table border="0" style="width:100%">
            <tbody>
              <tr>
                <td colspan="2" style="text-align:justify;vertical-align: top">Pembebasan Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman dan Jasa Perhotelan sebagaimana dimaksud pada diktum KESATU berlaku untuk:</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">1.</td>
                <td style="text-align:justify; padding-left: 3px">Pajak Hotel pada hotel bintang 4 (empat), hotel bintang 5 (lima), dan hotel bintang 5 (lima) berlian;</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top">2.</td>
                <td style="text-align:justify; padding-left: 3px">Pajak Hotel pada kondominium hotel dan apartemen servis yang berada satu manajemen pengelolaannya dengan hotel bintang 4 (empat), hotel bintang 5 (lima), dan hotel bintang 5 (lima) berlian;</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">3.</td>
                <td style="text-align:justify; padding-left: 3px">Pajak Restoran pada restoran yang berada satu manajemen pengelolaannya dengan hotel bintang 4 (empat), hotel bintang 5 (lima), dan hotel bintang 5 (lima) berlian;</td>
              </tr>
              <tr>
                <td style="text-align:justify; vertical-align: top">4.</td>
                <td style="text-align:justify; padding-left: 3px">Pajak Restoran pada restoran dan jasa boga (Catering) tertentu yang ditetapkan Kepala Badan Pendapatan Daerah;</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td style="vertical-align: top">KETIGA</td>
        <td style="text-align:left;vertical-align: top">:</td>
        <td style="vertical-align: top;text-align:justify">
          <table border="0" style="width:100%">
            <tbody>
              <tr>
                <td colspan="2" style="text-align:justify;vertical-align: top">Pembebasan Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman dan Jasa Perhotelan sebagaimana dimaksud pada diktum KESATU berlaku untuk pembayaran dengan jumlah minimal transaksi:</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top; width: 20px;">1.</td>
                <td style="text-align:justify; padding-left: 3px">Rp. {{str_replace(',', '.', number_format($data->mpr,0))}} sebelum Pajak Barang Jasa Tertentu Atas Makanan dan/atau Minuman, dan</td>
              </tr>
              <tr>
                <td style="text-align:justify;vertical-align: top; width: 20px;">2.</td>
                <td style="text-align:justify; padding-left: 3px">Rp. {{str_replace(',', '.', number_format($data->mpr,0))}} sebelum Pajak Barang Jasa Tertentu Atas  Jasa Perhotelan.</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
      <tr>
        <td style="text-align:justify;vertical-align: top">
          <p>KEEMPAT</p>
        </td>
        <td style="text-align:left;vertical-align: top">
          <p>:</p>
        </td>
        <td style="text-align:justify;vertical-align: top">
          <p>
            Keputusan Kepala Badan ini mulai berlaku pada tanggal ditetapkan.
          </p>
        </td>
      </tr>
      <tr>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3">
          <table border="0" cellpadding="0" cellspacing="0" style="float: right">
            <tbody>
              <tr>
                <td>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</td>
                <td style="width:200;text-align:justify">
                  <table>
                    <tbody>
                      <tr>
                        <td style="text-align: left">Ditetapkan di Jakarta</td>
                      </tr>
                      <tr>
                        <td style="text-align: left">pada tanggal {{$data->tglproses}}</td>
                      </tr>
                    </tbody>
                  </table>
                  <br />
                  <br />
              </tr>
              <tr>
                <td colspan="4">Tembusan :</td>
              </tr>
              <tr>
                <td colspan="4">1. Asisten Perekonomian dan Keuangan Sekda Provinsi DKI Jakarta;</td>
              </tr>
              <tr>
                <td colspan="4">2. Direktur Fasilitas Diplomatik Ditjen Protokol dan Konsuler Kemenlu RI;</td>
              </tr>
              <tr>
                <td colspan="4">3. Kepala Biro Kepala Daerah dan Kerjasama Luar Negeri Setda Provinsi DKI Jakarta;</td>
              </tr>
              <tr>
                <td colspan="4">4. Para Kepala Suku Badan Pendapatan Daerah Kota Administrasi;</td>
              </tr>
              <tr>
                <td colspan="4">5. Para Direktur/Pengusaha hotel bintang 4 (empat), hotel bintang 5 (lima), dan hotel bintang 5 (lima) berlian.</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>

  <pagebreak />

  <table border="0" cellpadding="0" cellspacing="0" style="float: right">
    <tbody>
      <tr>
        <td>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;</td>
        <td style="width:420;text-align:justify">
          <table>
            <tbody>
              <tr>
                <td style="text-align:left; vertical-align: top;">Lampiran</td>
                <td style="text-align:left; vertical-align: top; width: 20px">:</td>
                <td style="text-align: left; vertical-align: top;">Keputusan Kepala Badan Pendapatan Daerah Provinsi DKI Jakarta</td>
              </tr>
              <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td style="text-align: left; vertical-align: top;">Nomor {{$data->noskb}} Tahun {{ date('Y') }}</td>
              </tr>
              <tr>
                <td>&nbsp;</td>
                <td>&nbsp;</td>
                <td style="text-align: left; vertical-align: top;">Tanggal {{$data->tglproses}}</td>
              </tr>
            </tbody>
          </table>
          <br />
          <br />
      </tr>
    </tbody>
  </table>

  <style>
    #pejabat-list tr th {
      padding: 8px 0;
      border: 1px solid #555555;
      border-collapse: collapse;
      border-spacing: 0px;
    }
    #pejabat-list tr td {
      padding: 4px 10px;
      border: 1px solid #555555;
      border-collapse: collapse;
      border-spacing: 0px;
    }
    #pejabat-list {
      font-size: 9.6pt;
      border: 1px solid #555555;
      border-collapse: collapse;
      border-spacing: 0px;
    }
  </style>

  <table border="0" cellpadding="0" cellspacing="0">
    <tbody>
      <tr>
        <td style="text-align: center">
          DAFTAR NAMA<br />
          PEJABAT PENERIMA PEMBEBASAN PAJAK BARANG JASA TERTENTU ATAS MAKANAN DAN/ATAU MINUMAN DAN JASA PERHOTELAN PERWAKILAN NEGARA ASING {{strtoupper($data->namapemohon)}}
        </td>
      </tr>
    </tbody>
  </table>
<br/>
@if (count($anggota) > 0)
  <table border="1" width="100%" style="border-spacing: 0px; border-style: outset; border-collapse: collapse;">
      @foreach($anggota as $key => $columns)
        @if ($key == 0)
            <thead border="1">
                <tr>
                    <th><center>No</center></th>
                    @foreach($columns as $row)
                        <th><center>{{ucwords(strtolower($row))}}</center></th>
                    @endforeach
                </tr>
            </thead>
        @else
            <tbody border="0">
                <tr style="height: 1px; background: #555555"></tr>
                <tr>
                    <td><center>{{ $key }}</center></td>
                    @foreach($columns as $row)
                        <td><center>{{ucwords(strtolower($row))}}</center></td>
                    @endforeach
                </tr>
            </tbody>
        @endif
      @endforeach
  </table>
  @endif
  <br>
  <br>
</div>
