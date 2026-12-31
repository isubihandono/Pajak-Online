## Data yang ditampilkan pada detail pelaporan.
![image-documentation](/images/dokumentasi/Detail-pelaporan(SP2D).png)
---
> * **USER** table yang sebenarnya **TBL_M_USER**
> * **MSPTPDSP2D** table yang sebenarnya **TBL_M_SPTPD_SP2D**
> * **InfoSPTPDSP2D** table yang sebenarnya **TBL_INFO_SPTPD_SP2D**
> * **DBayarSPTPDSP2D** table yang sebenarnya **TBL_D_BAYAR_SPTPD_SP2D**
> * **RefSP2D** table yang sebenarnya **VW_REF_SP2D**
> * **RefPDKGSPTPD** table yang sebenarnya **TBL_REF_PDKG_SPTPD**

### **USER**
> * nik_npwp_nokehakiman

### **RefSP2D**
> * nama_wp
> * alamat_wp
> * npwp
> * nop
> * nama_op
> * alamat_op
> * klasifikasi
> * tarifpajak

### **MSPTPDSP2D**
> * tahunpajak
> * masapajak
> * tglpelaporan
> * dpp
> * sanksiadministrasi
> * pajaksudahbayar
> * pajakterutang
> * pajakkurangbayar
> * pajaklebihbayar

### **InfoSPTPDSP2D**
> * tipe
> * nilai
> * satuan

### **DBayarSPTPDSP2D**
> * nama
> * jumlah

### **RefPDKGSPTPD**
> * id
> * idpendukung
> * filelampiran
> * filetype
> * deskripsi
