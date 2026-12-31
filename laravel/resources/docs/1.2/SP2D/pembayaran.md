## Data Table Pembayaran

Menampilkan List Pembayaran berdasarkan Nomor Objek Pajak [NOP-2] berdasarkan login yang digunakan.

## Tampilan List Pembayaran

![image-documentation](/images/dokumentasi/List-Pembayaran-Objek-Pajak(SP2D).png) 

## Tampilan Cetak Bukti Bayar

![image-documentation](/images/dokumentasi/bukti_pembayaran(SP2D).png) 

## Tampilan Cetak Kode Bayar 

![image-documentation](/images/dokumentasi/cetak_kode_bayar(SP2D).png) 

## Tampilan Buat Kode Bayar 

![image-documentation](/images/dokumentasi/buat_kode_bayar(SP2D).png) 

## Table yang digunakan
> * **List Pembayaran Objek Pajak**
	>> * VW_SP2D_PEMBAYARAN_ALL
> * **Cetak Kode Bayar**
	>> * VW_BILL_SP2D
> * **Buat Kode Bayar**
	>> * SEQ_SSPD [Sequence TBL_M_SSPD]
	>> * SEQ_SSPD_DETAIL [Sequence TBL_D_SSPD]
	>> * TBL_M_SSPD
	>> * TBL_D_SSPD
	>> * VW_REF_SP2D 
		>>> * [KDKLASIFIKASI berdasarkan NOP]
	>> * VW_REF_KODE_JENIS 
		>>> * [Kode Rekening berdasarkan KD_PAJAK = KDKLASIFIKASI]
	>> * GENERATE_KODE_BAYAR [Function GET KODE BAYAR]
	>> * TBL_M_BAYAR_PAJAK
	>> * TBL_D_BAYAR_PAJAK

## Tampilan Input Setoran Masa 

![image-documentation](/images/dokumentasi/input_setoran_masa(SP2D).png) 

> * **Table Pendukung Input setoran Masa**
	>> * SEQ_SSPD [Sequence TBL_M_SSPD]
	>> * SEQ_SSPD_DETAIL [Sequence TBL_D_SSPD]
	>> * TBL_M_SSPD
	>> * TBL_D_SSPD
	>> * VW_REF_SP2D 
		>>> * [KDKLASIFIKASI berdasarkan NOP]
	>> * VW_REF_KODE_JENIS 
		>>> * [Kode Rekening berdasarkan KD_PAJAK = KDKLASIFIKASI]
	>> * GENERATE_KODE_BAYAR [Function GET KODE BAYAR]
	>> * TBL_M_BAYAR_PAJAK
	>> * TBL_D_BAYAR_PAJAK
	


