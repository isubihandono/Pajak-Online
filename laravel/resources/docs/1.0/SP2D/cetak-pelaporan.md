## Data yang ditampilkan pada cetak pelaporan.
![image-documentation](/images/dokumentasi/Cetak-Pelaporan(SP2D).png)
---
> * **USER** table yang sebenarnya **TBL_M_USER**
> * **MSPTPDSP2D** table yang sebenarnya **TBL_M_SPTPD_SP2D**
> * **RefSP2D** table yang sebenarnya **VW_REF_SP2D**
> * **SPTPDPetugas** table yang sebenarnya **TBL_SPTPD_PETUGAS**
> * **RefPDKGSPTPD** table yang sebenarnya **TBL_REF_PDKG_SPTPD**
> * **SPTPDPetugas** table yang sebenarnya **TBL_SPTPD_PETUGAS**

## **USER**
> * nama
> * alamat
> * rt
> * rw
> * kdpos

## **MSPTPDSP2D**
> * id
> * masapajak
> * tahunpajak
> * dpp
> * pajaklebihbayar
> * pajakkurangbayar
> * tglentri
> * jumlah

## **RefSP2D**
> * nop
> * nama_op
> * alamat_op
> * unit kerja
> * klasifikasi

## **RefPDKGSPTPD**
> * deskripsi
> * filelampiran

## **SPTPDPetugas**
> * petugas
> * tgl

## relasi yang digunakan pada Model **SPTPDPetugas**
> * **dpetugas()** data yang ditampilkan adalah **nama**

## relasi yang digunakan pada Model **MSPTPDSP2D**
> * **bayarSPTPD()** data yang ditampilkan adalah **bayarSPTPD**

## relasi yang digunakan pada Model **DBayarSPTPDSP2D**
> * **fasilitas()** data yang ditampilkan adalah **nama**

## relasi yang digunakan pada Model **RefSP2D**
> * **tarifpajak()** data yang ditampilkan adalah **tarifpajak**
