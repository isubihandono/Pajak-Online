## Data Table Pembayaran

Menampilkan List Pembayaran berdasarkan Nomor Objek Pajak [NOP-2] berdasarkan login yang digunakan.

## Tampilan List Pembayaran

![image-documentation](/images/dokumentasi/List-Pembayaran-Objek-Pajak(PBBKB).png) 

## Tampilan Cetak Bukti Bayar

![image-documentation](/images/dokumentasi/bukti_pembayaran1(PBBKB).png) 

![image-documentation](/images/dokumentasi/bukti_pembayaran2(PBBKB).png) 

## Tampilan Cetak Kode Bayar 

![image-documentation](/images/dokumentasi/cetak_kode_bayar(PBBKB).png) 

## Tampilan Buat Kode Bayar 

![image-documentation](/images/dokumentasi/buat_kode_bayar(SP2D).png) 

## Table yang digunakan
> * **List Pembayaran Objek Pajak**
	>> * VW_SP2D_PEMBAYARAN_ALL
> * **Cetak Kode Bayar**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * TBL_M_SSPD
	>> * TBL_D_SSPD
	>> * TBL_M_BAYAR_PAJAK
	>> * TBL_D_BAYAR_PAJAK
> * **Buat Kode Bayar**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KODE_JENIS
	>> * TBL_REF_JENIS_SETORAN
	>> * VW_BILL_SP2D
	>> * TBL_M_SSPD [Insert]
		>>> * ID = SEQ_SSPD.NEXTVAL 
	>> * TBL_D_SSPD [Insert]
		>>> * ID = SEQ_SSPD_DETAIL.NEXTVAL
		>>> * JENISSETORANID = TBL_REF_JENIS_SETORAN
	>> * TBL_M_BAYAR_PAJAK [Insert]
		>>> * KODEBAYAR = GENERATE_KODE_BAYAR [Function GET KODE BAYAR]
		>>> * KODE = IDSSPD
	>> * TBL_D_BAYAR_PAJAK [Insert]
		>>> * KD_REKENING, KD_BUNGA, KD_DENDA, KD_SANKSI
		>>>> * VW_REF_SP2D 
		>>>> * [Untuk mendapatkan KDKLASIFIKASI berdasarkan NOP]
		>>>> * VW_REF_KODE_JENIS 
		>>>> * [Kode Rekening berdasarkan KD_PAJAK = KDKLASIFIKASI]
	
## Tampilan Input Setoran Masa 

![image-documentation](/images/dokumentasi/input_setoran_masa(PBBKB).png) 

> * **Table Pendukung Input setoran Masa**
	>> * TBL_M_USER
	>> * VW_REF_SP2D
	>> * VW_REF_KODE_JENIS
	>> * TBL_REF_JENIS_SETORAN
	>> * TBL_M_SSPD [Insert]
		>>> * ID = SEQ_SSPD.NEXTVAL 
	>> * TBL_D_SSPD [Insert]
		>>> * ID = SEQ_SSPD_DETAIL.NEXTVAL
		>>> * JENISSETORANID = TBL_REF_JENIS_SETORAN
	>> * TBL_M_BAYAR_PAJAK [Insert]
		>>> * KODEBAYAR = GENERATE_KODE_BAYAR [Function GET KODE BAYAR]
		>>> * KODE = IDSSPD
	>> * TBL_D_BAYAR_PAJAK [Insert]
		>>> * KD_REKENING, KD_BUNGA, KD_DENDA, KD_SANKSI
		>>>> * VW_REF_SP2D 
		>>>>> * [Untuk mendapatkan KDKLASIFIKASI berdasarkan NOP]
		>>>> * VW_REF_KODE_JENIS 
		>>>>> * [Kode Rekening berdasarkan KD_PAJAK = KDKLASIFIKASI]


