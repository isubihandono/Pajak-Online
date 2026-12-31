<label class="form-label">Nama Wajib Pajak <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="nama" id="wp-nama" placeholder="Nama Wajib Pajak"
            required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-nama" style="display: none;">
    <label id="wp-nama-error" class="error" for="wp-nama" style="display: none;"></label>
    </div>
<label class="form-label">Alamat Wajib Pajak <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="alamat" id="wp-alamat"
            placeholder="Alamat Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-alamat" style="display: none;">
    <label id="wp-alamat-error" class="error" for="wp-alamat" style="display: none;"></label>
    </div>
<label class="form-label">RT <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="number" class="form-control wp-register" name="rt" id="wp-rt"
            placeholder="Alamat Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-rt" style="display: none;">
    <label id="wp-rt-error" class="error" for="wp-rt" style="display: none;"></label>
    </div>
<label class="form-label">RW <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="number" class="form-control wp-register" name="rw" id="wp-rw"
            placeholder="Alamat Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-rw" style="display: none;">
    <label id="wp-rw-error" class="error" for="wp-rw" style="display: none;"></label>
    </div>
<label class="form-label">Kelurahan <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="kelurahan" id="wp-kelurahan"
            placeholder="Kelurahan Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-kelurahan" style="display: none;">
    <label id="wp-kelurahan-error" class="error" for="wp-kelurahan" style="display: none;"></label>
    </div>
<label class="form-label">Kecamatan <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="kecamatan" id="wp-kecamatan"
            placeholder="Kecamatan Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-kecamatan" style="display: none;">
    <label id="wp-kecamatan-error" class="error" for="wp-kecamatan" style="display: none;"></label>
    </div>
<label class="form-label">Kabupaten/Kota <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="kabupaten" id="wp-kabupaten"
            placeholder="Kabupaten/Kota Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-kabupaten" style="display: none;">
    <label id="wp-kabupaten-error" class="error" for="wp-kabupaten" style="display: none;"></label>
    </div>
<label class="form-label">Provinsi <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="provinsi" id="wp-provinsi"
            placeholder="Provinsi Wajib Pajak" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-provinsi" style="display: none;">
    <label id="wp-provinsi-error" class="error" for="wp-provinsi" style="display: none;"></label>
    </div>
<label class="form-label">Nomor Induk Kependudukan (NIK) <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="nik"
            onKeyPress="return isNumberKey(event);" onchange="checkDataPerorangan();" id="wp-nik"
            placeholder="Nomor Induk Kependudukan (NIK)" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-nik" style="display: none;">
    <label id="wp-nik-error" class="error" for="wp-nik" style="display: none;"></label>
    </div>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control wp-register" name="wilayah" id="wp-wilayah-perorangan"
            placeholder="Wilayah" required readonly style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-wilayah" style="display: none;">
    <label id="wp-wilayah-error" class="error" for="wp-nik" style="display: none;"></label>
    </div>
<label class="form-label">Nomor Pokok Wajib Pajak (NPWP) <span class="col-red">*</span></label>
<div class="input-group">
    <div class="form-line">
        <input type="text" class="form-control" name="npwp" onKeyPress="return isNumberKey(event);"
            id="wp-npwp" placeholder="Nomor Pokok Wajib Pajak (NPWP)" required style="padding: 10px;">
        </div>
    <img src="{{ asset(images/loads.gif) }}" id="loadwp-npwp" style="display: none;">
    <label id="wp-npwp-error" class="error" for="wp-npwp" style="display: none;"></label>
    </div>
<input type="hidden" class="form-control" name="kabkot" id="wp-kabkot">
<input type="hidden" class="form-control" name="kdpos" id="wp-kdpos">
