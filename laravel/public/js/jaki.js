jQuery.fn.extend({
    focus2Me: function () {
        // var x = jQuery(this).offset().top - 100;
        // jQuery('html,body').animate({scrollTop: x}, 500);
        // jQuery(this).focus();
        return;
    }});
    
    function waktuLokal(dtStr) {
        var b = Array("Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des");
        var b2 = Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
        var h = Array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jum'at", "Sabtu");
        var d = new Date(dtStr);
        hari = d.getDay();
        tgl = d.getDate().toString().padStart(2, "0");
        bln = d.getMonth();
        thn = d.getFullYear();
        jam = d.getHours().toString().padStart(2, "0");
        mnt = d.getMinutes().toString().padStart(2, "0");
        det = d.getSeconds().toString().padStart(2, "0");
        //$("#waktu").html(h[hari] + ", " + tgl + " " + b[bln] + " " + thn + " - " + jam + ":" + mnt + ":" + det);
    
        var greet = "";
        if (d.getHours() < 12) greet = "Selamat pagi";
        else if (d.getHours() >= 12 && d.getHours() <= 17) greet = "Selamat sore";
        else if (d.getHours() > 17 && d.getHours() <= 24) greet = "Selamat malam";
        //$("#greeting").html(greet);
    
        return {
            tgl1: h[hari] + ", " + tgl + " " + b[bln] + " " + thn + " - " + jam + ":" + mnt + ":" + det,
            tgl2: h[hari] + ", " + tgl + " " + b2[bln] + " " + thn,
            tgl3: thn + "-" + (bln+1).toString().padStart(2, "0") + "-" + tgl,
            wkt: jam + ":" + mnt + ":" + det,
            greet: greet
        };
    };
    
    var loading;
    function blockPage(mod){
        if(mod == 'show'){
            loading = $('#container-main').waitMe({
                effect: 'ios',
                text: 'Sedang memproses...',
                bg: 'rgba(255,255,255,0.90)',
                color: '#555'
            });
        } else {
            loading.waitMe('hide');
        };
    }
    
    function blockElement(mod, id){
        if(mod == 'show'){
            $('#'+id).waitMe({
                effect: 'bounce',
                text: '',
                bg : 'rgba(255,255,255,0.7)',
                color: '#0A2255',
                textPos : 'horizontal',
            });
        } else {
            $('#'+id).waitMe("hide");
        };
    }
    
    var dtDetailSKP = [];
    function renderSKPDetail(){
        dtDetailSKP = [];
        if (localStorage.hasOwnProperty("detalSKP")){
            dtDetailSKP = JSON.parse(localStorage.getItem("detalSKP"));
    
            if($.trim(dtDetailSKP['niknpwp_kuasa']) != ''){
                $("#rbKuasa").attr('checked', true);
                $("#rbKuasa").trigger('click');
                $("#rbKuasa").trigger('change');
            } else {
                $("#rbPerorangan").attr('checked', true);
                $("#rbPerorangan").trigger('click');
                $("#rbPerorangan").trigger('change');
            };
    
            if(dtDetailSKP['status_id'] == '3'){
                editMode = true;
                nikWPisValid = true; 
                nikPembeliisValid = true;
                nikKuasaisValid = true;
                $('#editMode_title').html('Edit');
                $('.editPendukung').css('display', '');
                if($.trim(dtDetailSKP['niknpwp_kuasa']) != ''){
                    $('.editPendukungKuasa').css('display', '');
                    $('.viewPendukungKuasa').css('display', '');
                } else {
                    $('.editPendukungKuasa').css('display', 'none');
                    $('.viewPendukungKuasa').empty();
                };
            } else {
                editMode = false;
                $('.term').css('display', 'none');
                $('.save-edit').css('display', 'none');
                $('#editMode_title').html('View');
                $('input').attr('disabled', true);
                $('select').attr('disabled', true);
                $('textarea').attr('disabled', true);
                $('.editPendukung').css('display', 'none');
                $('.editPendukungKuasa').css('display', 'none');
                if($.trim(dtDetailSKP['niknpwp_kuasa']) != ''){
                    $('.viewPendukungKuasa').css('display', '');
                } else {
                    $('.viewPendukungKuasa').empty();
                };
            };
    
            $('#aniimated-thumbnials').lightGallery({
                thumbnail: true,
                selector: 'a'
            });
    
            $("#kuasa_"+dtDetailSKP['jeniskuasa']).attr('checked', true);
            $("#kuasa_"+dtDetailSKP['jeniskuasa']).trigger('click');
            $("#kuasa_"+dtDetailSKP['jeniskuasa']).trigger('change');
    
            $("#pemohon_"+dtDetailSKP['jeniswp']).attr('checked', true);
            $("#pemohon_"+dtDetailSKP['jeniswp']).trigger('click');
            $("#pemohon_"+dtDetailSKP['jeniswp']).trigger('change');
    
            $('#niknpwpPemohon').val(dtDetailSKP['niknpwp_wp']);
            $('#namaPemohon').val(dtDetailSKP['nama_wp']);
            $('#alamatPemohon').val(dtDetailSKP['alamat_wp']);
            $('#blokPemohon').val(dtDetailSKP['blok_wp']);
            $('#rtPemohon').val(dtDetailSKP['rt_wp']);
            $('#rwPemohon').val(dtDetailSKP['rw_wp']);
            $('#telpPemohon').val(dtDetailSKP['no_telp_wp']);
            $('#emailPemohon').val(dtDetailSKP['email_wp']);
    
            var provID = dtDetailSKP['kode'].substr(0, 2);
            var kabID = dtDetailSKP['kode'].substr(2, 2);
            var kecID = dtDetailSKP['kode'].substr(4, 3);
            var kelID = dtDetailSKP['kode'].substr(7);
    
            $("#provPemohon option[value='"+provID+"']").attr("selected", true);
            // $("#kabPemohon option[value='"+kabID+"']").attr("selected", true);
            setSelectedVal('kabPemohon',kabID);
    
            $.ajax({
                 headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                 },
                 url: host + 'get_kecamatan',
                 type: 'POST',
                 data: {
                    kd_dati2: kabID,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $('#kecPemohon').html(resp);
                    // $("#kecPemohon option[value='"+kecID+"']").attr("selected", true); 
                    setSelectedVal('kecPemohon',kecID);
    
                    $("#provPemohon").addClass('form-control');
                    $("#kabPemohon").addClass('form-control');
                    $("#kecPemohon").addClass('form-control');
                }
            });
    
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                },
                url: host + 'get_kelurahan',
                type: 'POST',
                data: {
                    kd_dati2: kabID,
                    kd_kecamatan: kecID,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $('#kelPemohon').html(resp);
                    // $("#kelPemohon option[value='"+kelID+"']").attr("selected", true); 
                    setSelectedVal('kelPemohon',kelID);
                }
            });
    
            $('#niknpwpKuasa').val(dtDetailSKP['niknpwp_kuasa']);
            $('#namaKuasa').val(dtDetailSKP['nama_kuasa']);
            $('#alamatKuasa').val(dtDetailSKP['alamat_kuasa']);
            $('#blokKuasa').val(dtDetailSKP['blok_kuasa']);
            $('#rtKuasa').val(dtDetailSKP['rt_kuasa']);
            $('#rwKuasa').val(dtDetailSKP['rw_kuasa']);
            $('#provKuasa').val(dtDetailSKP['provinsi_kuasa']);
            $('#kabKuasa').val(dtDetailSKP['kabkota_kuasa']);
            $('#kecKuasa').val(dtDetailSKP['kecamatan_kuasa']);
            $('#kelKuasa').val(dtDetailSKP['kelurahan_kuasa']);
            $('#telpKuasa').val(dtDetailSKP['no_telp_kuasa']);
            $('#emailKuasa').val(dtDetailSKP['email_kuasa']);
    
            var numStr = '', pos = 0;
            for(var i = 0; i < dtDetailSKP['nopol_wp'].length; i++){
                if(isNaN(dtDetailSKP['nopol_wp'].substr(i, 1)) == false){
                    numStr += dtDetailSKP['nopol_wp'].substr(i, 1);
                    pos++;
                }; 
            };
            ltr = dtDetailSKP['nopol_wp'].substr(pos);
            var noPol = parseInt(numStr)+' '+ltr;
            if(noPol.substr(0, 1) != 'B') noPol = 'B '+noPol;
            $('#noPol').val(noPol);
            findNoPol4SKP('noPol');
    
            $.each(dtDetailSKP['pendukung'], function(k, v){
                var href = host + "wp/jaki_downloadFileSKP?niknpwp="+dtDetailSKP['niknpwp_wp']+"&fileNm="+v['img_name'];
                if(v['filetype'] != 'pdf')
                    $('#thumb_'+v['dokumenid']).attr("src", href);
                else 
                    $('#doc_'+v['dokumenid']).attr("target", '_blank');
                $('#doc_'+v['dokumenid']).attr("href", href);;
            });
        };
    }
    
    // function setSelected(index) {
    //     console.log("Setting selectedIndex = " + index);
    //     var a = document.getElementById('kabPemohon');
    //     a.selectedIndex = index;
    //     console.log("Now " + getIndexText());
    //     console.log("<hr/>");
    // }
    
    // function getIndexText() {
    //     var a = document.getElementById('kabPemohon');
    //     return "selectedIndex = " + a.selectedIndex;
    // }
    
    function setSelectedVal(element,val){
        var opts = document.getElementById(element).options;
        for(var i = 0; i < opts.length; i++) {
            // if(opts[i].innerText == val) {
            if(opts[i].value == val) {
                // alert("found it at index " + i + " or number " + (i + 1));
                var selOpt;
                selOpt = document.getElementById(element);
                selOpt.selectedIndex = i;
    
                console.log(element+" : " + selOpt.selectedIndex);
                // break;
            }
        }
    }
    
    $(".form-control").on("change", function (e) {
          var id = e.currentTarget.id;
          var val = e.currentTarget.value;
          var type = e.currentTarget.type; //textarea, text, select-one
    
          if (type == "select-one") {
             switch (id) {
                case "cbPelayanan":
                    if(val == '157'){
                        localStorage.setItem('homeModeHist', '157'); 
                        var uri = "wp/jaki_getDataSKPOnline";
                        var param = {
                            template: true,
                            ordBy: 'tglsubmit',
                            ordType: 'DESC'
                        };
                        $('.skponline').css('display', '');
                    } else {
                        localStorage.setItem('homeModeHist', '155'); 
                        uri = "wp/jaki_getDataLaporJual";
                        var param = {
                            template: true,
                            ordBy: 'tgl_penyerahan',
                            ordType: 'DESC'
                        };
                        $('.skponline').css('display', 'none');
                    };
                    $('#btnAddLbl').html('TAMBAH '+$('#cbPelayanan option:selected').text().toUpperCase());
    
                    $('#listContainer').html('');                
                    blockElement('show',"container-listContainer");
                    $.ajax({
                        headers: {
                        Authorization: 'Bearer '+localStorage.getItem('token'),
                            Accept: "application/json",
                        },
                        url: API_host + uri,
                        type: 'GET',
                        data: param,
                        success: function (resp) {                        
                            blockElement('hide',"container-listContainer");
                            $('#listContainer').html(resp);
                            $('#listContainer').focus2Me();
                        }
                    });
                   break;
    
                case 'noPolPemohon':
                    $('#noPol').val('');
                    $('#namaPemohon').val('');
                    $('#niknpwpPemohon').val('');
                    $('#alamatPemohon').val('');
                    $('#masaPajak').val('');
                    $('#thnBuat').val('');
                    $('#pemilikKe').val('');
                    $('#stsBDU').val('');
                    $('#stsBlokir').val('');
                    $('#kapasitasMesin').val('');
    
                    $.each(assetKB, function(k, v){
                        if(v.NOPD == val){
                            $('#noPol').val(v.NOPD);
                            $('#namaPemohon').val(v.NAMA);
                            $('#niknpwpPemohon').val(v.NIK);
                            nikWPisValid = true;
                            $('#alamatPemohon').val(v.ALAMAT);
                            var mPajak = waktuLokal(v.MASA_PAJAK);
                            $('#masaPajak').val(mPajak.tgl3);
                            $('#thnBuat').val(v.TAHUN_BUAT);
                            $('#pemilikKe').val(v.KEPEMILIKAN_KE);
                            $('#stsBDU').val(v.STATUS_BDU);
                            $('#stsBlokir').val(v.STATUS_BLOKIR);
                            if(isNaN(v.CC))
                                $('#kapasitasMesin').val('');
                            else $('#kapasitasMesin').val(parseInt(v.CC));
    
                            // Set localStorage
                            localStorage.setItem('pemohon', JSON.stringify({nik: v.NIK, nama:v.NAMA, alamat:v.ALAMAT}));
                        };
                    });
                    break;
    
                case 'kabPemohon':
                    var kecTarget = 'kecPemohon';
                    blockElement('show',"container_kecPemohon");
                    blockElement('show',"container_kelPemohon");
                    $.ajax({
                         headers: {
                            Authorization: 'Bearer '+localStorage.getItem('token'),
                            Accept: "application/json",
                         },
                         url: host + 'get_kecamatan',
                         type: 'POST',
                         data: {
                            kd_dati2: val,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                         success: function (resp) {
                            blockElement('hide',"container_kecPemohon");
                            blockElement('hide',"container_kelPemohon");
                            // $("#kelPemohon").html(""); 
                            //trik jika proses yg sama dipanggil 2x
                            var histSel = $('#'+kecTarget).val();
                            $('#'+kecTarget).html(resp);
                            if($.trim(histSel) != '')
                                $('#'+kecTarget+" option[value='"+histSel+"']").attr("selected", true);
    
                            $('#'+kecTarget).focus2Me();
                            
                            $("#kecPemohon").trigger("change"); 
                         }
                    });
                    break;
    
                case 'kecPemohon':
                    var kabId = 'kabPemohon';
                    var kelTarget = 'kelPemohon';
                    blockElement('show',"container_kelPemohon");
                    $.ajax({
                         headers: {
                            Authorization: 'Bearer '+localStorage.getItem('token'),
                            Accept: "application/json",
                         },
                         url: host + 'get_kelurahan',
                         type: 'POST',
                         data: {
                            kd_dati2: $('#'+kabId+' option:selected').val(),
                            kd_kecamatan: val,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function (resp) {
                            blockElement('hide',"container_kelPemohon");
    
                            //trik jika proses yg sama dipanggil 2x
                            var histSel = $('#'+kelTarget).val();
                            $('#'+kelTarget).html(resp);
                            if($.trim(histSel) != '')
                                $('#'+kelTarget+" option[value='"+histSel+"']").attr("selected", true);
    
                            $('#'+kelTarget).focus2Me();
                        }
                    });
                    break;
             }
          } else if (type == "text" || type == "textarea" || type == "email") {
    
          };
    });
    
    $("#frmSKPOnline .radioOpt").on("change", function (e) {
        var nm = e.currentTarget.name;
        var val = e.currentTarget.value; 
    
        var pageMode = document.getElementById('editMode_title');
        modeText = (pageMode.innerText || pageMode.textContent);
        if( modeText === null ) {
            modeText = '';
        }
    
        switch (nm) {
             case 'jnsPendaftaran':
                if(val == 'kuasa'){
                    $('.kuasa').css('display', '');
                    $('.editKuasa').prop('required', true);
                    $('.pemohon').css('display', 'none');
                    $('.editPemohon').prop('required', false);
    
                    if($.trim($('#niknpwpPemohon').val().replace(/\_/g, "").replace(/\-/g, "").length) == 0)
                        $('#niknpwpPemohon').attr('readonly', false);
                    /*$('#niknpwpPemohon').val('');
                    $('#namaPemohon').val('');
                    $('#alamatPemohon').val('');
                    $('#rtPemohon').val('');
                    $('#rwPemohon').val('');
                    $('#rwPemohon').val('');
                    $('#emailPemohon').val('');
                    $("#kabPemohon option[value='null']").attr("selected", true);   
                    $("#kecPemohon").html("");
                    $("#kelPemohon").html(""); */
                   
                   
                } else {
                   $('.kuasa').css('display', 'none');
                   $('.editKuasa').prop('required', false);
                   $('.pemohon').css('display', '');
                   $('.editPemohon').prop('required', true);
    
                   $('#niknpwpPemohon').attr('readonly', true);
                }; 
                
                
                if (modeText != 'Edit'){
                    // Reset Pilihan Nopol
                    $("#noPolPemohon").val('');
                    $("#noPolPemohon").trigger("change"); 
                    $('#noPol').val('');
                    $('#noPolNr').val('');
                    $('#noPolLtr').val('');
                    $('#masaPajak').val('');
                    $('#pemilikKe').val('');
                    $('#thnBuat').val('');
                    $('#type').val('');
                    $('#merek').val('');
                    $('#kapasitasMesin').val(''); 
                    $('#masaPajak').val('');
                    $('#stsBDU').val('');
                    $('#stsBlokir').val(''); 
                }
                
                break;
    
            case 'jnsWPKuasa':
                if(val == '90008002'){
                    $('#capJenisWPKuasa').html('NPWP Kuasa/Pembeli Kendaraan <span class="col-red">*</span>');
                    $('#niknpwpKuasa').inputmask('99.999.999.9-999.999', {
                        placeholder: '__.___.___._-___.___'
                    });
                    nikKuasaisValid = true;
                } else {
                    $('#capJenisWPKuasa').html('NIK  Kuasa/Pembeli Kendaraan <span class="col-red">*</span>');
                    $('#niknpwpKuasa').inputmask('9999999999999999');
                    nikKuasaisValid = false;
                };
    
                if (modeText != 'Edit'){
                    // Reset Pilihan Nopol
                    $("#niknpwpKuasa").val('');
                }
    
                break;
    
            case 'jnsWPPemohon':
                if(val == '90008002'){
                    $('#capJenisWPPemohon').html('NPWP <span class="col-red">*</span>');
                    $('#niknpwpPemohon').attr('readonly', false);
                    $('#niknpwpPemohon').inputmask('99.999.999.9-999.999', {
                        placeholder: '__.___.___._-___.___'
                    });
    
                    if (modeText != 'Edit'){                    
                        $('#niknpwpPemohon').val('');
                        $('#namaPemohon').val('');
                    }
                    /*$('#alamatPemohon').val('');
                    $('#rtPemohon').val('');
                    $('#rwPemohon').val('');
                    $('#rwPemohon').val('');
                    $('#emailPemohon').val('');
                    $("#kabPemohon option[value='']").attr("selected", true);   
                    $("#kecPemohon").html("");
                    $("#kelPemohon").html("");*/ 
                    nikWPisValid = true;
                } else {
                    $('#capJenisWPPemohon').html('NIK <span class="col-red">*</span>');
                    $('#niknpwpPemohon').inputmask('9999999999999999');
    
                    if(localStorage.getItem('pemohon')) {
                        pemohon = JSON.parse( localStorage.pemohon )
                        // alert( pemohon.nama );
                        $('#niknpwpPemohon').val(pemohon.nik); 
                        $('#namaPemohon').val(pemohon.nama);
                        $('#alamatPemohon').val(pemohon.alamat);     
                        $('#rtPemohon').val(pemohon.rt);
                        $('#rwPemohon').val(pemohon.rw);
                        $('#telpPemohon').val(pemohon.telp);
                        $('#emailPemohon').val(pemohon.email);
                        $("#kabPemohon option[text='"+pemohon.kabkot+"']").attr("selected", true);            
                    }
    
                    if (dtDetailSKP.hasOwnProperty("id")){
                        if($.trim(dtDetailSKP['niknpwp_wp']) == ''){
                            $('#niknpwpPemohon').attr('readonly', false);
                            nikWPisValid = false;
                        } else {
                            $('#niknpwpPemohon').val(dtDetailSKP['niknpwp_wp']);
                            if($('#rbKuasa').is(":checked"))
                                $('#niknpwpPemohon').attr('readonly', true);
                        };
                    } else {
                        // alert(assetKB.NAMA);
                        // $.each(assetKB, function(k, v){
                        //     alert(v.NAMA);
                        //     // if(v.NOPD == val){
                        //         // $('#noPol').val(v.NOPD);
                        //         // $('#namaPemohon').val(v.NAMA);
                        //         // $('#niknpwpPemohon').val(v.NIK);
                        //         // nikWPisValid = true;
                        //         // $('#alamatPemohon').val(v.ALAMAT);
                        //         // var mPajak = waktuLokal(v.MASA_PAJAK);
                        //         // $('#masaPajak').val(mPajak.tgl3);
                        //         // $('#thnBuat').val(v.TAHUN_BUAT);
                        //         // $('#pemilikKe').val(v.KEPEMILIKAN_KE);
                        //         // $('#stsBDU').val(v.STATUS_BDU);
                        //         // $('#stsBlokir').val(v.STATUS_BLOKIR);
                        //         // if(isNaN(v.CC))
                        //         //     $('#kapasitasMesin').val('');
                        //         // else $('#kapasitasMesin').val(parseInt(v.CC));
                        //     // };
                        // });
    
                        if(!$('#rbKuasa').is(":checked")){
                            if($.trim(pemohon.nik) == ''){
                                $('#niknpwpPemohon').attr('readonly', false);
                                nikWPisValid = false;
                            } else {
                                $('#niknpwpPemohon').val(profil.nik_npwp_nokehakiman);
                                //$('#niknpwpPemohon').attr('readonly', true);
                            };
    
                            // if($.trim(profil.nik_npwp_nokehakiman) == ''){
                            //     $('#niknpwpPemohon').attr('readonly', false);
                            //     nikWPisValid = false;
                            // } else {
                            //     $('#niknpwpPemohon').val(profil.nik_npwp_nokehakiman);
                            //     $('#niknpwpPemohon').attr('readonly', true);
                            // };
                            // $('#namaPemohon').val(profil.nama);
                            // $('#alamatPemohon').val(profil.alamat);
                            // $('#rtPemohon').val(profil.rt);
                            // $('#rwPemohon').val(profil.rw);
                            // $('#rwPemohon').val(profil.telpPemohon);
                            // $('#emailPemohon').val(profil.alamatemail);
                            // $("#kabPemohon option[text='"+profil.kabkot+"']").attr("selected", true); 
                            // $("#kecPemohon").html("");
                            // $("#kelPemohon").html(""); 
                        };
                    };
                };
                break;
          };
    });
    
    $("#frmLaporJual .radioOpt").on("change", function (e) {
            var nm = e.currentTarget.name;
            var val = e.currentTarget.value; 
    
            var pageMode = document.getElementById('editMode_title');
            modeText = (pageMode.innerText || pageMode.textContent);
            if( modeText === null ) {
                modeText = '';
            }
    
            switch (nm){
                case 'jnsWPPembeli':
                    if(val == '1'){
                        $('#capJenisWPPembeli').html('NPWP Pembeli <span class="col-red">*</span>');
                        $('#niknpwpPembeli').inputmask('99.999.999.9-999.999', {
                            placeholder: '__.___.___._-___.___'
                        });
                        nikPembeliisValid = true;
                    } else {
                        $('#capJenisWPPembeli').html('NIK Pembeli <span class="col-red">*</span>');
                        $('#niknpwpPembeli').inputmask('9999999999999999');
                        nikPembeliisValid = false;
                    };
    
                    if (modeText != 'Edit'){                    
                        $('#niknpwpPembeli').val('');
                        $('#namaPembeli').val('');
                    }
                    break;
            };
    });
    
    $("#frmSKPOnline .nopol2FInd").on("keyup", function (e) {
        var segNr = "", segLtr = "", inputVal = "";
        $('#frmSKPOnline .nopol2FInd').each(function(i, obj){
            inputVal = obj.value.trim().replace(/\ /g, '').replace(/\_/g, '');
            if(obj.id == 'noPolNr'){
                segNr = inputVal;
                segLtr = $.trim($('#noPolLtr').val()).replace(/\ /g, '').replace(/\_/g, '');
            } else if(obj.id == 'noPolLtr'){
                segNr = $.trim($('#noPolNr').val()).replace(/\ /g, '').replace(/\_/g, '');
                segLtr = inputVal;
            };
        });
        $('#noPol').val('B '+segNr+' '+segLtr);
    });
    
    
    function findNoPol4SKP(idNoPolObj){
        var nopol = $.trim($('#'+idNoPolObj).val());
            if(nopol.indexOf(".") > 0){ //B.1234.ABC -> input from mask edit
                nopol = nopol.replace(/\ /g, '').replace(/\_/g, '');
                nopolArr = nopol.split(".");
            } else {
                nopol = nopol.replace(/\_/g, '');
                nopolArr = nopol.split(" "); //B 1234 ABC -> input from query
            };
            nopol = $.trim(nopolArr[0])+$.trim(nopolArr[1]).padStart(4, "0")+$.trim(nopolArr[2]);
            //format accepted nopol onli like B1234ABC or B0034ABC
    
        blockElement('show',"container_dataNopol");
        $.ajax({
             headers: {
                Authorization: 'Bearer '+localStorage.getItem('token'),
                Accept: "application/json",
             },
             url: API_host + "wp/jaki_getProfilKB",
             type: 'GET',
             data: {nopol: nopol},
             success: function (resp) {
                blockElement('hide',"container_dataNopol");
                $('#'+idNoPolObj).focus2Me();
                if (resp.error) {
    
                } else {
                    //console.log(resp.data);
                    $('#pemilikKe').val('');
                    if(!isNaN(resp.data.milikke))
                        $('#pemilikKe').val(parseInt(resp.data.milikke));
                    $('#thnBuat').val(resp.data.tahun);
                    // if($.trim($('#namaPemohon').val()) == '')
                    //     $('#namaPemohon').val(resp.data.nama);
                    $('#merek').val(resp.data.merk);
                    $('#type').val(resp.data.type);
                    // $("#kabPemohon option[text='"+resp.data.kabkota+"']").attr("selected", true);
                    // $("#kabPemohon").trigger("change");
                    if (resp.data.hasOwnProperty("profil_pemilik")){
                        if(isNaN(resp.data.profil_pemilik.cc))
                            $('#kapasitasMesin').val('');
                        else $('#kapasitasMesin').val(parseInt(resp.data.profil_pemilik.cc));
    
                        $('#niknpwpPemohon').val(resp.data.profil_pemilik.noktp);
    
                        if($.trim($('#niknpwpPemohon').val().replace(/\_/g, "").replace(/\-/g, "").length) == 0)
                            $('#niknpwpPemohon').attr('readonly', false);
                        
                        // if($.trim($('#alamatPemohon').val()) != '')
                        //     $('#alamatPemohon').val(resp.data.profil_pemilik.alamat);
                    };
    
                    $('#stsBDU').val(resp.data.status);
                    $('#stsBlokir').val('');
                    $('#masaPajak').val(resp.data.stnk);
    
                    /*$('#masaPajak').val('');
                    if($.trim($(resp.data.stnk)) != ''){
                        var blnTxt = Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
                        var dtStnkArr = $.trim(resp.data.stnk).split("-");
                        console.log(dtStnkArr);
                        $('#masaPajak').val(dtStnkArr[2]+' '+blnTxt[parseInt(dtStnkArr[1])-1]);
                    };*/                
                    
                    
    
                    //cek kriteria jenis wp
                    var idPerson = '';
                    $.each(ref.jnsWP, function(k, v){
                        if(v.text == 'ORANG PRIBADI') idPerson = v.id;
                    });
    
                    if($('#pemohon_'+idPerson).is(':checked')){
                        // Set localStorage
                        localStorage.pemohon = JSON.stringify({nik: resp.data.profil_pemilik.noktp, nama:resp.data.nama, alamat:resp.data.profil_pemilik.alamat})
    
                        pemohon = JSON.parse( localStorage.pemohon )  
                        $('#niknpwpPemohon').val(pemohon.nik);  
                        $('#namaPemohon').val(pemohon.nama); 
                    } else {
                        // Set localStorage
                        localStorage.pemohon = JSON.stringify({nik: resp.data.profil_pemilik.noktp, nama:resp.data.nama, alamat:profil.alamat})
    
                        pemohon = JSON.parse( localStorage.pemohon )
                        // $('#niknpwpPemohon').val('');  
                        // $('#namaPemohon').val(''); 
                    }               
                    $('#alamatPemohon').val(pemohon.alamat);  
                    // $('#rtPemohon').val(pemohon.rt);
                    // $('#rwPemohon').val(pemohon.rw);
                    // $('#rwPemohon').val(pemohon.telp);
                    // $('#emailPemohon').val(pemohon.email);
                    // $("#kabPemohon option[text='-Pilih Kabupaten/Kota-']").attr("selected", true);
                    // $("#kabPemohon").trigger("change");
                }
             }
        });
    }
    
    function viewDetailSKP(obj){
        var objId = obj.id;
        var idArr = objId.split("_");
        
        blockElement('show',"container-main");
        $.ajax({
            headers: {
                Authorization: 'Bearer '+localStorage.getItem('token'),
                Accept: "application/json"
            },
            url: API_host + "wp/jaki_getDataSKPOnline",
            type: 'GET',
            data: {
                id: idArr[1],
                ordBy: 'tglsubmit',
                ordType: 'DESC'
            },
            success: function (resp) {
                // blockPage('hide');
                if (resp.error) {
                    showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                } else {
                    if (localStorage.hasOwnProperty("detalSKP"))
                        localStorage.removeItem('detalSKP');
    
                    localStorage.setItem('detalSKP', JSON.stringify(resp.data[0]));
                    window.location.href = host + "wp/jaki_loadPage/detailskp";
    
                    return false;
                }
            }
        });
    }
    
    function saveSKP(){
        var validated = true;
        var frmID = 'frmSKPOnline';
    
        //cek apakah semua nik sdh valid
        var idPerson = '';
        $.each(ref.jnsWP, function(k, v){
            if(v.text == 'ORANG PRIBADI') idPerson = v.id;
        });
    
        var errMsg = "";
        if($('#pemohon_'+idPerson).is(':checked')){
            //nik Wajib Pajak
            if(!nikWPisValid) {
                validated = false;
                errMsg = "NIK Wajib Pajak masih belum benar";
                $('#niknpwpPemohon').focus2Me();
            };
        } else if($('#kuasa_'+idPerson).is(':checked')){
            //nik Kuasa/Pembeli Kendaraan
            if(!nikKuasaisValid)  {
                validated = false;
                errMsg = "NIK Kuasa/Pembeli Kendaraan masih belum benar";
                $('#niknpwpKuasa').focus2Me();
            };
        };
    
    
        $('#'+frmID+' .form-control').each(function(i, obj){
            if(obj.required){
                if(obj.value.trim() == ""){
                    $('#'+obj.id).focus2Me();
    
                    //e.preventDefault();
                    validated = false;
                    return false;
                };
            };
        });
    
        if(!$('#agree').is(":checked")) validated = false;
    
        if(validated == true){
            var data2Upload = new FormData($('#'+frmID)[0]);
            data2Upload.append("editMode", editMode);
    
            if (dtDetailSKP.hasOwnProperty("id")){
                data2Upload.append("id", dtDetailSKP['id']);
                data2Upload.append("masterpelayananid", dtDetailSKP['masterpelayananid']);
                data2Upload.append("status_id", dtDetailSKP['status_id']);
            };
    
            var file, fragments, ext,  newFileNm;
            var dt = new Date();
            var upTimeTxt = dt.getFullYear() + 
                            ("0"+(dt.getMonth()+1)).slice(-2) + 
                            ("0"+dt.getDate()).slice(-2) + 
                            ("0"+dt.getHours()).slice(-2) + 
                            ("0"+dt.getMinutes()).slice(-2) + 
                            ("0"+dt.getSeconds()).slice(-2);
    
            data2Upload.append("provPemohon_txt", $('#provPemohon option:selected').text());
            data2Upload.append("kabPemohon_txt", $('#kabPemohon option:selected').text());
            data2Upload.append("kecPemohon_txt", $('#kecPemohon option:selected').text());
            data2Upload.append("kelPemohon_txt", $('#kelPemohon option:selected').text());
            
            blockElement('show',"container-main");
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: host + "wp/jaki_postDataSKPOnline",
                type: 'POST',
                data: data2Upload,
                processData: false,
                contentType: false,
                success: function(resp){
                    blockElement('show',"container-main");
                    if(resp.error == false){
                        showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        window.location.href = host + "wp/jaki_pkb";
                        return false;
                    } else {
                        showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    };
                },
                error: function(request,msg,error) {
                    blockElement('show',"container-main");
                    showNotification('alert-danger', 'Terjadi kesalahan, silahkan hubungi admin!', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                }
            });
        } else {
            if(errMsg != '')
                showNotification('alert-warning', errMsg, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
            else
                showNotification('alert-warning', "Kolom dengan tanda (*) wajib diisi!", 'top', 'center', 'animated zoomIn', 'animated zoomOut');
        };
    }
    
    var dtDetailLaporJual = [];
    function dtDetailLaporJual(){
        dtDetailLaporJual = [];
    };
    
    function saveLaporJual(){
        var validated = true;
        var frmID = 'frmLaporJual';
    
        //cek apakah semua nik sdh valid
        var idPerson = '';
        $.each(ref.jnsWP, function(k, v){
            if(v.text == 'ORANG PRIBADI') idPerson = v.id_laporjual;
        });
    
        var errMsg = "";
        if($('#pembeli_'+idPerson).is(':checked')){
            //nik Pembeli Kendaraan
            if(!nikPembeliisValid)  {
                validated = false;
                errMsg = "NIK Pembeli masih belum benar";
                $('#niknpwpPembeli').focus2Me();
            };
        }
    
        $('#'+frmID+' .form-control').each(function(i, obj){
            if(obj.required){
                if(obj.value.trim() == ""){
                    console.log(obj.id);
                    $('#'+obj.id).focus2Me();
    
                    //e.preventDefault();
                    validated = false;
                    return false;
                };
            };
        });
    
        if(!$('#agree').is(":checked")) validated = false;
    
        if(validated == true){
            var data2Upload = new FormData($('#'+frmID)[0]);
            data2Upload.append("editMode", editMode);
    
            if (dtDetailLaporJual.hasOwnProperty("id")){
                data2Upload.append("id", dtDetailLaporJual['id']);
                data2Upload.append("masterpelayananid", dtDetailLaporJual['masterpelayananid']);
                data2Upload.append("status", dtDetailLaporJual['status']);
            };
    
            var file, fragments, ext,  newFileNm;
            var dt = new Date();
            var upTimeTxt = dt.getFullYear() + 
                            ("0"+(dt.getMonth()+1)).slice(-2) + 
                            ("0"+dt.getDate()).slice(-2) + 
                            ("0"+dt.getHours()).slice(-2) + 
                            ("0"+dt.getMinutes()).slice(-2) + 
                            ("0"+dt.getSeconds()).slice(-2);
    
            data2Upload.append("provPemohon_txt", $('#provPemohon option:selected').text());
            data2Upload.append("kabPemohon_txt", $('#kabPemohon option:selected').text());
            data2Upload.append("kecPemohon_txt", $('#kecPemohon option:selected').text());
            data2Upload.append("kelPemohon_txt", $('#kelPemohon option:selected').text());
            
            blockElement('show',"container-main");
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: host + "wp/jaki_postDataLaporJual",
                type: 'POST',
                data: data2Upload,
                processData: false,
                contentType: false,
                success: function(resp){
                    blockElement('hide',"container-main");
                    if(resp.error == false){
                        showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        window.location.href = host + "wp/jaki_pkb";
                        return false;
                    } else {
                        showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    };
                },
                error: function(request,msg,error) {
                    blockElement('hide',"container-main");
                    showNotification('alert-danger', "Terjadi kesalahan, silahkan hubungi admin!", 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                }
            });
    
    
        } else {
            if(errMsg != '')
                showNotification('alert-warning', errMsg, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
            else
                showNotification('alert-warning', "Kolom dengan tanda (*) wajib diisi!", 'top', 'center', 'animated zoomIn', 'animated zoomOut');
        };
    }
    
    $(document).on('click', '.close-preview', function(){ 
        var id = this.id;
        var idArr = id.split('_');    
    
        $('#imgPreview_'+idArr[1]).popover('hide');
        $('#imgPreview_'+idArr[1]).hover(
            function () {
               $('#imgPreview_'+idArr[1]).popover('show');
            }, 
             function () {
               $('#imgPreview_'+idArr[1]).popover('hide');
            }
        );
    });
    
    $(function() {
        $("form .image-preview").each(function (i, obj) {
            var id = obj.id;
            var idArr = id.split('_');   
    
            var closebtn = $('<button/>', {
                type:"button",
                text: 'x',
                id: 'clsPreview_'+idArr[1],
                style: 'font-size: initial;',
            });
            closebtn.attr("class", "close pull-right close-preview");
    
            $('#'+obj.id).popover({
                trigger:'manual',
                html:true,
                title: "<strong>Preview</strong>"+$(closebtn)[0].outerHTML,
                content: "There's no image",
                placement:'bottom'
            });
         });
    
        $('.image-preview-clear').click(function(){
            var id = this.id;
            var idArr = id.split('_');    
    
            $('#imgPreview_'+idArr[1]).attr("data-content","").popover('hide');
            $('#fileNm_'+idArr[1]).val("");
            $('#previewCls_'+idArr[1]).hide();
            $('#imgPreview_'+idArr[1]+' input:file').val("");
            $("#image-preview-input-title_"+idArr[1]).text("Cari"); 
        }); 
    
        $(".image-preview-input input:file").change(function (){
            var id = this.id;
            var idArr = id.split('_');    
            var img = $('<img/>', {
                id: 'dynamic',
                width:250,
                height:200
            });      
            var file = this.files[0];
            var reader = new FileReader();
            reader.onload = function (e) {
                $("#image-preview-input-title_"+idArr[1]).text("Change");
                $("#previewCls_"+idArr[1]).show();
                $("#fileNm_"+idArr[1]).val(file.name);            
                img.attr('src', e.target.result);
                $("#imgPreview_"+idArr[1]).attr("data-content",$(img)[0].outerHTML).popover("show");
            }        
            reader.readAsDataURL(file);
        });  
    });
    
    function showNotification(colorName, text, placementFrom, placementAlign, animateEnter, animateExit) {
        var allowDismiss = true;
    
        $.notify({
            message: text
        },
            {
                type: colorName,
                allow_dismiss: allowDismiss,
                newest_on_top: true,
                timer: 1000,
                placement: {
                    from: placementFrom,
                    align: placementAlign
                },
                animate: {
                    enter: animateEnter,
                    exit: animateExit
                },
                template: '<div data-notify="container" class="bootstrap-notify-container alert alert-dismissible {0} ' + (allowDismiss ? "p-r-35" : "") + '" role="alert">' +
                '<button type="button" aria-hidden="true" class="close" data-notify="dismiss">×</button>' +
                '<span data-notify="icon"></span> ' +
                '<span data-notify="title">{1}</span> ' +
                '<span data-notify="message">{2}</span>' +
                '<div class="progress" data-notify="progressbar">' +
                '<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
                '</div>' +
                '<a href="{3}" target="{4}" data-notify="url"></a>' +
                '</div>'
            });
    }
    
    
    function addNewLaporJual(obj){
        var objId = obj.id;
        var idArr = objId.split("_");
        $.each(assetKB, function(k, v){
            var nopol = v['NOPD'].replace(/ /g, "").substring(1);
            if(nopol == idArr[1]){
                if (localStorage.hasOwnProperty("selectedKB"))
                        localStorage.removeItem('selectedKB');
    
                localStorage.setItem('selectedKB', JSON.stringify(v));
            };
        });
        blockElement('show',"container-main");
        window.location.href = host + "wp/jaki_loadPage/entrylaporjual";
        return false;
    }
    
    var nikWPisValid = false, nikKuasaisValid = false, nikPembeliisValid = false;
    function isNIKValid(obj){
        if($.trim(obj.value) != ''){
            var objId = obj.id;
            var idPerson = '';
            var nik = '';
            var nama = $.trim(obj.value);
            var isValid2Find_NIK = false;
    
            $.each(ref.jnsWP, function(k, v){
                if(v.text == 'ORANG PRIBADI') {
                    if(objId == 'namaPembeli') idPerson = v.id_laporjual;
                    else idPerson = v.id;
                };
            });
    
            //cek NIK
            var capt = "";
            if(objId == 'namaPemohon' && $('#pemohon_'+idPerson).is(':checked')){
                nik = $.trim($('#niknpwpPemohon').val().replace(/\_/g, ""));
                if($.trim(nik) != ''){
                    isValid2Find_NIK = true;
                    capt = "Wajib Pajak";
                };
            } else if(objId == 'namaPembeli' && $('#pembeli_'+idPerson).is(':checked')){
                nik = $.trim($('#niknpwpPembeli').val().replace(/\_/g, "")); 
                if($.trim(nik) != ''){
                    isValid2Find_NIK = true;
                    capt = "Pembeli";
                };
            } else if(objId == 'namaKuasa' && $('#kuasa_'+idPerson).is(':checked')){
                nik = $.trim($('#niknpwpKuasa').val().replace(/\_/g, ""));  
                if($.trim(nik) != ''){
                    isValid2Find_NIK = true;
                    capt = "Kuasa/Pembeli Kendaraan";
                };
            };
    
            if(isValid2Find_NIK){
                if(objId == 'namaPemohon') blockElement('show',"container_namaPemohon");
                if(objId == 'namaPembeli' || objId == '#namaKuasa') blockElement('show',"container_namaPembeli");
    
                $.ajax({
                     headers: {
                        Authorization: 'Bearer '+localStorage.getItem('token'),
                        Accept: "application/json",
                     },
                     url: API_host + "wp/jaki_isNIKValid",
                     type: 'POST',
                     data: {
                        nik: nik,
                        nama: nama,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                     success: function (resp) {
                        if(objId == 'namaPemohon') blockElement('hide',"container_namaPemohon");
                        if(objId == 'namaPembeli' || objId == '#namaKuasa') blockElement('hide',"container_namaPembeli");
    
                        if (resp.error){
                            if(capt == "Wajib Pajak") nikWPisValid = false;
                            else if(capt == "Pembeli") nikPembeliisValid = false;
                            else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                            showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        } else {
                            if (resp.data.hasOwnProperty("NAMA_LGKP")){
                                let nmNIK = resp.data.NAMA_LGKP;
                                if(nmNIK.includes("Tidak Sesuai")){
                                    if(capt == "Wajib Pajak") nikWPisValid = false;
                                    else if(capt == "Pembeli") nikPembeliisValid = false;
                                    else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                                    showNotification('alert-danger', 'Nama '+capt+' tidak sesuai dengan nama pada NIK', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                                } else {
                                    if(capt == "Wajib Pajak") nikWPisValid = true;
                                    else if(capt == "Pembeli") nikPembeliisValid = true;
                                    else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = true;
                                };
                            } else {
                                if(capt == "Wajib Pajak") nikWPisValid = false;
                                else if(capt == "Pembeli") nikPembeliisValid = false;
                                else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                                showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                            };
                        };
                     }
                });
            }; 
        };
    }
    
    function isNPWPValid(obj){
        var inputTxt = $.trim(obj.value.replace(/\_/g, ""));
        inputTxt = $.trim(inputTxt.replace(/\./g, ""));
        inputTxt = $.trim(inputTxt.replace(/\-/g, ""));
        if(inputTxt != ''){
            var objId = obj.id;
    
            var idBadan = '';
            var npwp = inputTxt;
            var isValid2Find_NPWP = false;
    
            var idPerson = '';
            var nik = inputTxt;
            var nama = '';
            var isValid2Find_NIK = false;
    
            // Cek mode input Nik/NPWP
            var isNikNPWPEdit = $('#niknpwpPemohon').attr('readonly');
            if(isNikNPWPEdit == 'readonly') {
                return false;
            }
    
            $.each(ref.jnsWP, function(k, v){
                if(v.text == 'BADAN'){
                    idBadan = v.id;
                } else {
                    if(objId == 'niknpwpPembeli')
                        idPerson = v.id_laporjual;
                    else idPerson = v.id;
                };
            });
            
            //cek NPWP
            if(objId == 'niknpwpPemohon' && $('#pemohon_'+idBadan).is(':checked')){
                isValid2Find_NPWP = true;
                $('.dtPemohon').val('');
            } else if(objId == 'niknpwpKuasa' && $('#kuasa_'+idBadan).is(':checked')){
                isValid2Find_NPWP = true;
                $('.dtKuasa').val('');
            };
    
            if(isValid2Find_NPWP){
                if(objId == 'niknpwpPemohon') blockElement('show',"container_namaPemohon");
                if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa') blockElement('show',"container_namaPembeli");
    
                $.ajax({
                     headers: {
                        Authorization: 'Bearer '+localStorage.getItem('token'),
                        Accept: "application/json",
                     },
                     url: API_host + "wp/jaki_isNPWPValid",
                     type: 'POST',
                     data: {
                        npwp: npwp,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                     success: function (resp) {
                        if(objId == 'niknpwpPemohon') blockElement('hide',"container_namaPemohon");
                        if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa') blockElement('hide',"container_namaPembeli");
    
                        if (resp.error) {
                            showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        } else {
                            //showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                            if(objId == 'niknpwpKuasa'){
                                $('#namaKuasa').val(resp.data.nama);
                                $('#alamatKuasa').val(resp.data.alamat);
                                $('#provKuasa').val(resp.data.provinsi);
                                $('#kabKuasa').val(resp.data.kabkot);
                                $('#kecKuasa').val(resp.data.kecamatan);
                                $('#kelKuasa').val(resp.data.kelurahan);
                            } else if(objId == 'niknpwpPemohon'){
                                $('#namaPemohon').val(resp.data.nama);
                                $('#alamatPemohon').val(resp.data.alamat);
                            };
                        };
                     }
                });
            };  
    
            //cek NIK
            var capt = "";
            if(objId == 'niknpwpPemohon' && $('#pemohon_'+idPerson).is(':checked')){
                nama = $('#namaPemohon').val();
                if($.trim(nama) != ''){
                    isValid2Find_NIK = true;
                    capt = "Wajib Pajak";
                };
            } else if(objId == 'niknpwpKuasa' && $('#kuasa_'+idPerson).is(':checked')){
                nama = $('#namaKuasa').val();
                if($.trim(nama) != ''){
                    isValid2Find_NIK = true;
                    capt = "Kuasa/Pembeli Kendaraan";
                };
            } else if(objId == 'niknpwpPembeli' && $('#pembeli_'+idPerson).is(':checked')){
                nama = $('#namaPembeli').val();
                if($.trim(nama) != ''){
                    isValid2Find_NIK = true;
                    capt = "Pembeli";
                };
            };
    
            if(isValid2Find_NIK){
                if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('show',"container_namaPemohon");
                if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaPembeli' || objId == '#namaKuasa') blockElement('show',"container_namaPembeli");
    
                $.ajax({
                     headers: {
                        Authorization: 'Bearer '+localStorage.getItem('token'),
                        Accept: "application/json",
                     },
                     url: API_host + "wp/jaki_isNIKValid",
                     type: 'POST',
                     data: {
                        nik: nik,
                        nama: nama,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                     success: function (resp) {
                        if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('hide',"container_namaPemohon");
                        if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaPembeli' || objId == '#namaKuasa') blockElement('hide',"container_namaPembeli");
    
                        if (resp.error){
                            if(capt == "Wajib Pajak") nikWPisValid = false;
                            else if(capt == "Pembeli") nikPembeliisValid = false;
                            else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                            showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        } else {
                            if (resp.data.hasOwnProperty("NAMA_LGKP")){
                                let nmNIK = resp.data.NAMA_LGKP;
                                if(nmNIK.includes("Tidak Sesuai")){
                                    if(capt == "Wajib Pajak") nikWPisValid = false;
                                    else if(capt == "Pembeli") nikPembeliisValid = false;
                                    else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                                    showNotification('alert-danger', 'Nama '+capt+' tidak sesuai dengan nama pada NIK', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                                } else {
                                    if(capt == "Wajib Pajak") nikWPisValid = true;
                                    else if(capt == "Pembeli") nikPembeliisValid = true;
                                    else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = true;
                                };
                            } else {
                                if(capt == "Wajib Pajak") nikWPisValid = false;
                                else if(capt == "Pembeli") nikPembeliisValid = false;
                                else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                                showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                            };
                        };
                     }
                });
            }; 
        };
    }
    
    function isNIKNPWPValid(obj){
        var objId = obj.id;
    
        var idBadan = '';
        var isValid2Find_NPWP = false;
    
        var idPerson = '';
        var isValid2Find_NIK = false;
    
        var isNikNPWPEdit = false;
        var isiNIKWPWP = '';
        var isiNama = '';     
        var capt = "";
        var isAutoNama = false;
    
        // Cek mode input Nik/NPWP
        // var isNikNPWPEdit = $('#niknpwpPemohon').attr('readonly');
        // if(isNikNPWPEdit == 'readonly') {
        //     return false;
        // }
    
        $.each(ref.jnsWP, function(k, v){
            if(v.text == 'BADAN'){                
                if(objId == 'niknpwpPembeli' || objId == 'namaPembeli')
                    idBadan = v.id_laporjual;
                else idBadan = v.id;
            } else {
                if(objId == 'niknpwpPembeli' || objId == 'namaPembeli')
                    idPerson = v.id_laporjual;
                else idPerson = v.id;
            };
        });       
        
        //cek Badan atau Pribadi
        if((objId == 'niknpwpPemohon' || objId == 'namaPemohon') && $('#pemohon_'+idBadan).is(':checked')){
            isValid2Find_NPWP = true;
            isNikNPWPEdit = $('#niknpwpPemohon').attr('readonly');
            isiNIKWPWP = $('#niknpwpPemohon').val();
            isiNama = $('#namaPemohon').val();
            capt = "Wajib Pajak";
            isAutoNama = true;
            // $('.dtKuasa').val('');
        } else if((objId == 'niknpwpPemohon' || objId == 'namaPemohon') && $('#pemohon_'+idPerson).is(':checked')){
            isValid2Find_NIK = true;
            isNikNPWPEdit = $('#niknpwpPemohon').attr('readonly');
            isiNIKWPWP = $('#niknpwpPemohon').val();
            isiNama = $('#namaPemohon').val();
            capt = "Wajib Pajak";
            isAutoNama = false;
            // $('.dtKuasa').val('');
        } else if((objId == 'niknpwpKuasa' || objId == 'namaKuasa') && $('#kuasa_'+idBadan).is(':checked')){
            isValid2Find_NPWP = true;
            isNikNPWPEdit = $('#niknpwpKuasa').attr('readonly');
            isiNIKWPWP = $('#niknpwpKuasa').val();
            isiNama = $('#namaKuasa').val();
            capt = "Kuasa/Pembeli Kendaraan";
            isAutoNama = true;
            $('.dtPemohon').val('');
        } else if((objId == 'niknpwpKuasa' || objId == 'namaKuasa') && $('#kuasa_'+idPerson).is(':checked')){
            isValid2Find_NIK = true;
            isNikNPWPEdit = $('#niknpwpKuasa').attr('readonly');
            isiNIKWPWP = $('#niknpwpKuasa').val();
            isiNama = $('#namaKuasa').val();
            capt = "Kuasa/Pembeli Kendaraan";
            isAutoNama = false;
            $('.dtPemohon').val('');
        } else if((objId == 'niknpwpPembeli' || objId == 'namaPembeli') && $('#pembeli_'+idBadan).is(':checked')){
            isValid2Find_NPWP = true;
            isNikNPWPEdit = $('#niknpwpPembeli').attr('readonly');
            isiNIKWPWP = $('#niknpwpPembeli').val();
            isiNama = $('#namaPembeli').val();
            isAutoNama = true;
            capt = "Pembeli";
        } else if((objId == 'niknpwpPembeli' || objId == 'namaPembeli') && $('#pembeli_'+idPerson).is(':checked')){
            isValid2Find_NIK = true;
            isNikNPWPEdit = $('#niknpwpPembeli').attr('readonly');
            isiNIKWPWP = $('#niknpwpPembeli').val();
            isiNama = $('#namaPembeli').val();
            isAutoNama = false;
            capt = "Pembeli";
        };
    // alert(isValid2Find_NPWP+'#'+isValid2Find_NIK);
    // console.log(objId);
    // console.log($('#pembeli_'+idBadan).is(':checked'));
    // console.log(isValid2Find_NPWP+'#'+isValid2Find_NIK+':'+'id_'+idBadan+':'+'id_'+idPerson); 
    // console.log(isiNama);
    
        if(objId == 'niknpwpPemohon' || objId == 'niknpwpKuasa' || objId == 'niknpwpPembeli') {
            if(isNikNPWPEdit == true) {
                return false;
            }
            if(isiNIKWPWP === '' || isiNIKWPWP === null) {
                return false;
            }
        }    
        
        if(objId == 'namaPemohon' || objId == 'namaPembeli' || objId == 'namaKuasa') {
            if(isiNIKWPWP === '' || isiNIKWPWP === null) {
                return false;
            }
        }  
    
        // console.log(isiNama);
        if (isAutoNama == false){
            // console.log('Lewat');
            if(isiNama === '' || isiNama === null) {
                return false;
            }        
        }
    
        isiNIKWPWP = $.trim(isiNIKWPWP.replace(/\_/g, ""));
        isiNIKWPWP = $.trim(isiNIKWPWP.replace(/\./g, ""));
        isiNIKWPWP = $.trim(isiNIKWPWP.replace(/\-/g, ""));
        
        if(isValid2Find_NPWP){
            if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('show',"container_namaPemohon");
            if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaKuasa' || objId == 'namaPembeli') blockElement('show',"container_namaPembeli");
        
            $.ajax({
                    headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                    },
                    url: API_host + "wp/jaki_isNPWPValid",
                    type: 'POST',
                    data: {
                    npwp: isiNIKWPWP,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                    success: function (resp) {
                    if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('hide',"container_namaPemohon");
                    if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaKuasa' || objId == 'namaPembeli') blockElement('hide',"container_namaPembeli");
    
                    if (resp.error) {
                        showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    } else {
                        //showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        if(objId == 'niknpwpKuasa'){
                            $('#namaKuasa').val(resp.data.nama);
                            $('#alamatKuasa').val(resp.data.alamat);
                            $('#provKuasa').val(resp.data.provinsi);
                            $('#kabKuasa').val(resp.data.kabkot);
                            $('#kecKuasa').val(resp.data.kecamatan);
                            $('#kelKuasa').val(resp.data.kelurahan);
                        } else if(objId == 'niknpwpPemohon'){
                            $('#namaPemohon').val(resp.data.nama);
                            $('#alamatPemohon').val(resp.data.alamat);
                        } else if(objId == 'niknpwpPembeli'){
                            $('#namaPembeli').val(resp.data.nama);
                            $('#alamatPembeli').val(resp.data.alamat);
                            $('#provPembeli').val(resp.data.provinsi);
                            $('#kabPembeli').val(resp.data.kabkot);
                            $('#kecPembeli').val(resp.data.kecamatan);
                            $('#kelPembeli').val(resp.data.kelurahan);
                        };
                    };
                    }
            });
        };  
    /*
        //cek NIK
        var capt = "";
        if(objId == 'niknpwpPemohon' && $('#pemohon_'+idPerson).is(':checked')){
            nama = $('#namaPemohon').val();
            if($.trim(nama) != ''){
                isValid2Find_NIK = true;
                capt = "Wajib Pajak";
            };
        } else if(objId == 'niknpwpKuasa' && $('#kuasa_'+idPerson).is(':checked')){
            nama = $('#namaKuasa').val();
            if($.trim(nama) != ''){
                isValid2Find_NIK = true;
                capt = "Kuasa/Pembeli Kendaraan";
            };
        } else if(objId == 'niknpwpPembeli' && $('#pembeli_'+idPerson).is(':checked')){
            nama = $('#namaPembeli').val();
            if($.trim(nama) != ''){
                isValid2Find_NIK = true;
                capt = "Pembeli";
            };
        };
    */
    
    console.log(objId);
    console.log(isValid2Find_NIK);
        if(isValid2Find_NIK){
            if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('show',"container_namaPemohon");
            if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaPembeli' || objId == 'namaKuasa') blockElement('show',"container_namaPembeli");
    
            $.ajax({
                    headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                    },
                    url: API_host + "wp/jaki_isNIKValid",
                    type: 'POST',
                    data: {
                    nik: isiNIKWPWP,
                    nama: isiNama,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                    success: function (resp) {
                    if(objId == 'niknpwpPemohon' || objId == 'namaPemohon') blockElement('hide',"container_namaPemohon");
                    if(objId == 'niknpwpPembeli' || objId == 'niknpwpKuasa' || objId == 'namaPembeli' || objId == 'namaKuasa') blockElement('hide',"container_namaPembeli");
    
                    if (resp.data.nama != "" && resp.data.nama != null ){
                        localStorage.pemohon = JSON.stringify({nik: isiNIKWPWP, nama:resp.data.nama, alamat:resp.data.alamat})
                    }
    
                    if (resp.error){
                        if(capt == "Wajib Pajak") nikWPisValid = false;
                        else if(capt == "Pembeli") nikPembeliisValid = false;
                        else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                        showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    } else {
                        if (resp.data.hasOwnProperty("NAMA_LGKP")){
                            let nmNIK = resp.data.NAMA_LGKP;
                            if(nmNIK.includes("Tidak Sesuai")){
                                if(capt == "Wajib Pajak") nikWPisValid = false;
                                else if(capt == "Pembeli") nikPembeliisValid = false;
                                else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                                showNotification('alert-danger', 'Nama '+capt+' tidak sesuai dengan nama pada NIK', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                            } else {
                                if(capt == "Wajib Pajak") nikWPisValid = true;
                                else if(capt == "Pembeli") nikPembeliisValid = true;
                                else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = true;
                            };
                        } else {
                            if(capt == "Wajib Pajak") nikWPisValid = false;
                            else if(capt == "Pembeli") nikPembeliisValid = false;
                            else if(capt == "Kuasa/Pembeli Kendaraan") nikKuasaisValid = false;
                            showNotification('alert-danger', 'NIK '+capt+' tidak ada dalam data Kependudukan', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        };
                    };
                    }
            });
        }; 
    }
    
    function viewDetailLaporJual(obj){
        var objId = obj.id;
        var idArr = objId.split("_");
        
        blockElement('show',"container-main");
        $.ajax({
            headers: {
                Authorization: 'Bearer '+localStorage.getItem('token'),
                Accept: "application/json"
            },
            url: API_host + "wp/jaki_getDataLaporJual",
            type: 'GET',
            data: {
                id: idArr[1],
                ordBy: 'tglsubmit',
                ordType: 'DESC'
            },
            success: function (resp) {
                // blockPage('hide');
                if (resp.error) {
                    showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                } else {
                    if (localStorage.hasOwnProperty("detalLaporJual"))
                        localStorage.removeItem('detalLaporJual');
    
                    localStorage.setItem('detalLaporJual', JSON.stringify(resp.data[0]));
                    window.location.href = host + "wp/jaki_loadPage/detaillaporjual";
    
                    return false;
                }
            }
        });
    }
    
    var dtDetailLaporJual = [];
    function renderLaporJualDetail(){
        dtDetailLaporJual = [];
        if (localStorage.hasOwnProperty("detalLaporJual")){
            dtDetailLaporJual = JSON.parse(localStorage.getItem("detalLaporJual"));
    
            $("#pembeli"+dtDetailLaporJual['jeniswp_pembeli']).attr('checked', true);
            $("#pembeli_"+dtDetailLaporJual['jeniswp_pembeli']).trigger('click');
            $("#pembeli_"+dtDetailLaporJual['jeniswp_pembeli']).trigger('change');
    
            var provID = dtDetailLaporJual['kode'].substr(0, 2);
            var kabID = dtDetailLaporJual['kode'].substr(2, 2);
            var kecID = dtDetailLaporJual['kode'].substr(4, 3);
            var kelID = dtDetailLaporJual['kode'].substr(7);
    
            $("#provPemohon option[value='"+provID+"']").attr("selected", true);
            // $("#kabPemohon option[value='"+kabID+"']").attr("selected", true);
            setSelectedVal('kabPemohon',kabID);
    
            $.ajax({
                 headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                 },
                 url: host + 'get_kecamatan',
                 type: 'POST',
                 data: {
                    kd_dati2: kabID,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $('#kecPemohon').html(resp);
                    // $("#kecPemohon option[value='"+kecID+"']").attr("selected", true); 
                    setSelectedVal('kecPemohon',kecID);
    
                    $("#provPemohon").addClass('form-control');
                    $("#kabPemohon").addClass('form-control');
                    $("#kecPemohon").addClass('form-control');
                }
            });
    
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: "application/json",
                },
                url: host + 'get_kelurahan',
                type: 'POST',
                data: {
                    kd_dati2: kabID,
                    kd_kecamatan: kecID,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (resp) {
                    $('#kelPemohon').html(resp);
                    // $("#kelPemohon option[value='"+kelID+"']").attr("selected", true); 
                    setSelectedVal('kelPemohon',kelID);
                }
            });
    
            if(dtDetailLaporJual['status'] == '3'){
                editMode = true;
                nikWPisValid = true; 
                nikPembeliisValid = true;
                nikKuasaisValid = true;
                $('#editMode_title').html('Edit');
                $('.editPendukung').css('display', '');
            } else {
                editMode = false;
                $('.term').css('display', 'none');
                $('.save-edit').css('display', 'none');
                $('#editMode_title').html('View');
                $('input').attr('disabled', true);
                $('select').attr('disabled', true);
                $('textarea').attr('disabled', true);
                $('.editPendukung').css('display', 'none');
            };
    
            $('#niknpwpPemohon').val(dtDetailLaporJual['niknpwp_pelapor']);
            $('#namaPemohon').val(dtDetailLaporJual['nama_pelapor']);
            $('#alamatPemohon').val(dtDetailLaporJual['alamat_pelapor']);
            $('#rtPemohon').val(dtDetailLaporJual['rt_pelapor']);
            $('#rwPemohon').val(dtDetailLaporJual['rw_pelapor']);
    
            var numStr = '', pos = 0;
            for(var i = 0; i < dtDetailLaporJual['nopol'].length; i++){
                if(isNaN(dtDetailLaporJual['nopol'].substr(i, 1)) == false){
                    numStr += dtDetailLaporJual['nopol'].substr(i, 1);
                    pos++;
                }; 
            };
            ltr = dtDetailLaporJual['nopol'].substr(pos);
            var noPol = parseInt(numStr)+' '+ltr;
            if(noPol.substr(0, 1) != 'B') noPol = 'B '+noPol;
            $('#noPol').val(noPol);
            findNoPol4SKP('noPol');
    
            $('#niknpwpPembeli').val(dtDetailLaporJual['niknpwp_pembeli']);
            $('#namaPembeli').val(dtDetailLaporJual['nama_pembeli']);
            $('#alamatPembeli').val(dtDetailLaporJual['alamat_pembeli']);
            $('#rtPembeli').val(dtDetailLaporJual['rt_pembeli']);
            $('#rwPembeli').val(dtDetailLaporJual['rw_pembeli']);
            
            $('#provPembeli').val(dtDetailLaporJual['prov_pembeli']);
            $('#kabPembeli').val(dtDetailLaporJual['dati2_pembeli']);
            $('#kecPembeli').val(dtDetailLaporJual['kec_pembeli']);
            $('#kelPembeli').val(dtDetailLaporJual['kel_pembeli']);
            
            $('#telpPembeli').val(dtDetailLaporJual['ponsel_pembeli']);
            $('#tgl_penyerahan').val(dtDetailLaporJual['tgl_penyerahan']);
    
            $.each(dtDetailLaporJual['pendukung'], function(k, v){
                var href = host + "wp/jaki_downloadPajakOnlineFile?urlFile="+v['img_data']+"&fileNm="+v['img_name'];
                if(v['filetype'] != 'pdf')
                    $('#thumb_'+v['dokumenid']).attr("src", href);
                else 
                    $('#doc_'+v['dokumenid']).attr("target", '_blank');
                $('#doc_'+v['dokumenid']).attr("href", href);
            });
        };
    }
    
    function loadPage(targetURL){
        blockElement('show',"container-main");
        window.location.href = host + targetURL;    
        return false;
    }
    
    function removeSKP(obj,rowid){
        var objId = obj.id;
        var idArr = objId.split("_");
        var cardid = document.getElementById("card"+rowid);
        // alert(cardid);
        // die();
        swal({
            title: "Hapus Permohonan SKP Online",
            text: "Apakah anda benar-benar ingin menghapus permohonan SKP \n"+$('#nopolSKP').html()+" ?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, hapus saja!",
            closeOnConfirm: false
        }, function () {
            blockElement('show',"container-listContainer");
            swal.close();       
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: 'application/json'
                },
                url: host + "wp/jaki_delDataSKPOnline",
                type: 'POST',
                data: {
                    id: idArr[1],
                    nopolSKP: $('#nopolSKP').val(),
                    niknpwp_wp: $('#niknpwp_wp_'+rowid).val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(resp){
                    blockElement('hide',"container-listContainer");
                    cardid.remove();
     
                    if(resp.error == false){
                        showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        // window.location.href = host + "wp/jaki_pkb";
                        // return false;
                    } else {
                        showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    };
                },
                error: function(request,msg,error) {
                    blockElement('hide',"container-listContainer");
                    showNotification('alert-danger', 'Terjadi kesalahan, silahkan hubungi admin!', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                }
            });
        });
    }
    
    function downloadFileSKP(id){
        var niknpwp = $('#niknpwp_wp_'+id).val();
        var pathfilename = $('#img_data_skp_'+id).val();
        var filename = $('#img_file_name_'+id).val();
    
        if( filename === null || filename == "" ) {
            showNotification('alert-danger', 'Berkas tidak dapat didownload, silahkan hubungi customer service!', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
            return false; 
        };
    
        // var fileURL = host + "wp/pkb/download_dokumen_skp/" + niknpwp_wp + 'depepe/' + filename;
        // var fileURL = host + "wp/jaki_downloadFileEncode?fileNm="+pathfilename;
        var fileURL = host + "wp/jaki_downloadFileSKP?niknpwp="+niknpwp+"&fileNm="+filename;
        // alert(fileURL);return false;
        /*
        $('#aniimated-thumbnials').lightGallery({
            thumbnail: true,
            selector: 'a'
        });
        */
       
    
        blockElement('show',"container-main");
        $.ajax({
            headers: {
                Authorization: 'Bearer '+localStorage.getItem('token'),
                Accept: 'application/json'
            },
            url: fileURL,
            type: 'GET',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(resp){
                // var imgData = fileURL+'?id='+id+'&_token='+$('meta[name="csrf-token"]').attr('content');
                // alert(resp.data_type);
                // console.log(resp);
    
                $('#doc_'+id).attr("href",fileURL);;
                $('#thumb_'+id).attr("src",fileURL);
                $('#doc_'+id).attr("download", filename);   
                
                var a = document.getElementById('doc_'+id);
                a.click();
    
                // var link = document.createElement('a');
                // link.download = filename;
                // // link.href = host + "wp/jaki_downloadFile?fileNm="+pathfilename;
                // link.href = "data:;base64," + resp;
                // link.click();
    
                
    
                // var a = document.createElement('a');
                // a.href = host + "wp/jaki_downloadFile?fileNm="+pathfilename;
                // a.download = filename;
                // a.src = filename;
                // a.click();
    
                blockElement('hide',"container-main");
            },
            error: function(request,msg,error) {
                blockElement('hide',"container-main");
                showNotification('alert-danger', 'Terjadi kesalahan, silahkan hubungi admin!', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
            }
        });
    }
    
    function delLaporJual(obj){
        var objId = obj.id;
        var idArr = objId.split("_");
        var nopolSel = $('#'+objId).attr('nopolTxt');
    
        swal({
            title: "Permohonan Lapor Jual",
            text: "Apakah anda benar-benar ingin menghapus permohonan lapor jual "+nopolSel+"?",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Ya, hapus saja!",
            closeOnConfirm: false
        }, function () {
            blockPage('show');
            $.ajax({
                headers: {
                    Authorization: 'Bearer '+localStorage.getItem('token'),
                    Accept: 'application/json'
                },
                url: host + "wp/jaki_delDataLaporJual",
                type: 'POST',
                data: {
                    id: idArr[1],
                    noPol: nopolSel,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(resp){
                    blockPage('hide');
                    if(resp.error == false){
                        showNotification('alert-success', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                        window.location.href = host + "wp/jaki_pkb";
                        return false;
                    } else {
                        showNotification('alert-danger', resp.message, 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                    };
                },
                error: function(request,msg,error) {
                    blockPage('hide');
                    showNotification('alert-danger', 'Terjadi kesalahan, silahkan hubungi admin!', 'top', 'center', 'animated zoomIn', 'animated zoomOut');
                }
            });
        });
    }