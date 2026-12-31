## Data Table Pelaporan

Menampilkan List pelaporan berdasarkan Nomor Objek Pajak [NOP-2] berdasarkan login yang digunakan.

## Tampilan List Pelaporan

![image-documentation](/images/dokumentasi/List-Pelaporan-Objek-Pajak(PBBKB).png) 

## Detail Pelaporan

Menampilkan Detail Pelaporan yeng terdiri dari:
> * Masa Pajak
> * Identitas Wajib Pajak
> * Klasifikasi Usaha
> * Data Pembayaran
>> * Termasuk didalamnya 
	>>> * Dasar Pengenaan Pajak (DPP)
	>>> * Pajak terutang (X% x DPP)
	>>> * Sanksi Administrasi
	>>> * Jumlah Pajak Yang Telah Dibayar
	>>> * Pajak Kurang Bayar
	>>> * Pajak Lebih Bayar
	>>> * Pajak Yang Harus Dibayar
> * File Pendukung

## Kirim Data Pelaporan

Untuk mengirimkan data pelaporan yang sudah diverifikasi oleh wajib pajak, untuk selanjutnya dicek oleh petugas Pajak.

## Edit Pelaporan

Untuk meng-edit data pelaporan jika diperlukan perbaikan.

## Hapus Pelaporan

Untuk menghapus data pelaporan.

## Kirim Ulang Kode Verifikasi

Untuk mengirimkan ulang kode verifikasi laporan yang sudah dikirim oleh Wajib-Pajak

## Input Kode Verifikasi

Untuk konfirmasi bahwa laporan yang sudah dikirim adalah benar dilakukan oleh Wajib-Pajak yang bertanggung jawab.

## Cetak Bukti Pelaporan

Untuk mencetak bukti pelaporan

![image-documentation](/images/dokumentasi/Bukti-Pelaporan(PBBKB).png) 

dan juga cetak tanda terima pelaporan

![image-documentation](/images/dokumentasi/Bukti-Pelaporan-tanda-terima(SP2D).png) 

## Tambah Pelaporan

Untuk Malaporkan pajak yang sudah dibayar oleh wajib pajak.

Data yang diisi antara lain:
> * Masa Pajak 
> * Tahun Pajak 
> * Jumlah Pembayaran dari masing-masing jenis pembayaran
> * File Pendukung Laporan	

## Table yang digunakan
> * **List Pelaporan Objek Pajak**
	>> * TBL_M_SPTPD_SP2D
	>> * TBL_REF_STATUS_SPTPD
> * **Detail Pelaporan**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KLASIFIKASI
	>> * VW_REF_FASILITAS
	>> * TBL_REF_PDKG_SPTPD
	>> * TBL_M_SPTPD_SP2D
	>> * TBL_D_BAYAR_SPTPD_SP2D
	>> * TBL_D_PDKG_SPTPD_SP2D
	>> * TBL_INFO_SPTPD_SP2D
> * **Kirim Data Pelaporan**
	>> * TBL_M_SPTPD_SP2D [Update status=1]
> * **Edit Pelaporan**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KLASIFIKASI
	>> * TBL_REF_INFO_SPTPD
	>> * VW_REF_FASILITAS
	>> * TBL_REF_PDKG_SPTPD
	>> * TBL_M_SPTPD_SP2D [Update]
	>> * TBL_D_BAYAR_SPTPD_SP2D [Update]
	>> * TBL_D_PDKG_SPTPD_SP2D [Update]
	>> * TBL_INFO_SPTPD_SP2D [Update]
> * **Hapus Pelaporan**
	>> * TBL_M_SPTPD_SP2D [Delete]
	>> * TBL_D_BAYAR_SPTPD_SP2D [Delete]
	>> * TBL_D_PDKG_SPTPD_SP2D [Delete]
	>> * TBL_INFO_SPTPD_SP2D [Delete]
	>> * TBL_M_SPTPD_SP2D_HIST [Insert]
	>> * TBL_D_BAYAR_SPTPD_SP2D_HIST [Insert]
	>> * TBL_D_PDKG_SPTPD_SP2D_HIST [Insert]
	>> * TBL_INFO_SPTPD_SP2D_HIST [Insert]
> * **Kirim Ulang Kode Verifikasi**
	>> * TBL_M_SPTPD_SP2D [Update KODEVERIFIKASI]
> * **Input Kode Verifikasi**
	>> * TBL_M_SPTPD_SP2D [Update status=2]
> * **Cetak Bukti Pelaporan**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KLASIFIKASI
	>> * TBL_REF_INFO_SPTPD
	>> * VW_REF_FASILITAS
	>> * TBL_REF_PDKG_SPTPD
	>> * TBL_M_SPTPD_SP2D
	>> * TBL_D_BAYAR_SPTPD_SP2D
	>> * TBL_D_PDKG_SPTPD_SP2D
	>> * TBL_INFO_SPTPD_SP2D
	>> * TBL_SPTPD_PETUGAS
> * **Tambah Pelaporan**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KLASIFIKASI
	>> * TBL_REF_INFO_SPTPD
	>> * VW_REF_FASILITAS
	>> * TBL_REF_PDKG_SPTPD
	>> * TBL_M_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_M_SPTPD_SP2D.NEXTVAL
	>> * TBL_D_BAYAR_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_D_BAYAR_SPTPD_SP2D.NEXTVAL
	>> * TBL_D_PDKG_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_D_PDKG_SPTPD_SP2D.NEXTVAL
	>> * TBL_INFO_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_TBL_INFO_SPTPD_SP2D.NEXTVAL

## Tambah Pelaporan Massal

Untuk Malaporkan pajak yang sudah dibayar oleh wajib pajak secara massal.

![image-documentation](/images/dokumentasi/Tambah-Masal-Pelaporan(PBBKB).png) 

Data-data yang harus diupload
> * File Excel Laporan
	>> * NOPD
	>> * Masa Pajak 
	>> * Tahun Pajak
	>> * ID Jenis Pajak
	>> * ID Fasilitas 
	>> * Volume
	>> * DPP
	>> * PBBKB
	
> * File Zip File Pendukung
	>> * NOPD
	>> * Masa Pajak 
	>> * Tahun Pajak
	>> * ID Pendukung 
	>> * File Pendukung

Table yang digunakan
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KLASIFIKASI
	>> * TBL_REF_INFO_SPTPD
	>> * VW_REF_FASILITAS
	>> * TBL_REF_PDKG_SPTPD
	>> * TBL_M_SPTPD_BULK
	>> * TBL_M_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_M_SPTPD_SP2D.NEXTVAL
		>>> * ENTRIBY = 'BULK' || ID_M_SPTPD_BULK
	>> * TBL_D_BAYAR_SPTPD_PBBKB [Insert]
		>>> * ID = SEQ_D_BAYAR_SPTPD_SP2D.NEXTVAL
	>> * TBL_D_PDKG_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_D_PDKG_SPTPD_SP2D.NEXTVAL
	>> * TBL_INFO_SPTPD_SP2D [Insert]
		>>> * ID = SEQ_TBL_INFO_SPTPD_SP2D.NEXTVAL

Detail Tambah Pelaporan Massal

> ![image-documentation](/images/dokumentasi/Detail-Tambah-Masal-Pelaporan(PBBKB).png) 
> * Table yang digunakan
	>> * TBL_M_SPTPD_BULK
	>> * TBL_M_SPTPD_SP2D
	>> * TBL_D_BAYAR_SPTPD_SP2D
	>> * TBL_D_PDKG_SPTPD_PBBKB
	