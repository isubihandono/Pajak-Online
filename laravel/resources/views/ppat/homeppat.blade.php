@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24"> Halo, {{ Auth::user()->nama }} </h1>
        <span class="font-15"> Selamat Datang di Pajak Online DKI Jakarta </span>
    </div>
</div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('template/multi') }}/css/owl.carousel.css">
    <style media="screen">
        th {
            vertical-align: top;
        }

        th, td {
            padding-top: 4px; 
        }
        .owl-carousel .item {
            min-height: 10rem;
            height: 10rem;
            padding: 1rem 1rem 0px 1rem;
            overflow-x: hidden;
        }
        .owl-prev {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            margin-left: -25px;
            display: block !important;
            border:0px solid black;
        }

        .owl-next {
            width: 15px;
            height: 100px;
            position: absolute;
            top: 40%;
            right: -25px;
            display: block !important;
            border:0px solid black;
        }
        .owl-prev i, .owl-next i {color: #0eb3f0;}

        .custom-link:hover {
            font-weight: bold;
            /* color: white; */
        }
        
        .custom-link {  margin-right: 20px }

        .bottom-row {
            border-top: 1px solid #0eb3f0; 
            padding-top: 15px;
        }

        .material-icons {
            vertical-align: middle;
        }

        .btn-custom {
            border: 1px solid #0eb3f0 !important;
            border-radius: 5px !important;
            padding: 7px;
        }
    </style>
@endpush

@section('content')
<div class="row clearfix">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    Berita
                </h2>
            </div>
            <div class="body" style="padding: 10px 3rem">
                <section id="main-slider">
                    <div class="owl-carousel owl-theme">
                        @foreach($berita as $data)
                            <div class="row">
                                <div class="col-sm-12 col-md-12" style="margin-bottom: 5px;">
                                    <div class="item">
                                        <div class="row">
                                            <div class="col-sm-12 col-md-12">
                                                {!! $data->berita !!}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row bottom-row">
                                        <div class="col-sm-6" style="margin: 0px">
                                            <a href="javascript:void(0);" class="btn-custom" onclick="bacaBerita({{$data->id}})">
                                                Detail Berita  <i class="material-icons col-light-blue">visibility</i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
                <!--/#main-slider-->
            </div>
        </div>
    </div>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <!-- USER INFO -->
        <div class="card">
            <div class="header">
                <h2>
                    PROFIL
                </h2>
                <ul class="header-dropdown m-r--5">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="btn-custom" data-toggle="modal" data-target="#profil-edit" title="Edit Profile">
                            Edit Profil<i class="material-icons col-light-blue">mode_edit</i>    
                        </a>&nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0);" class="btn-custom" data-toggle="modal" data-target="#password-edit" title="Ubah Password">
                            Ubah Password  
                            <i class="material-icons col-red">vpn_key</i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="body table-responsive">
                <table class="table table-hover table-bordered table-striped" id="profile-table">
                    <tbody>
                        <?php
                            $user = Auth::User();

                        ?>
                        <tr>
                            <th width="150">No. SK</th>
                            <td data-column="no_sk">{{$user->no_sk}}</td>
                        </tr>
                        <tr>
                            <th width="150">NIK</th>
                            <td data-column="nik">{{$user->nik}}</td>
                        </tr>
                        <tr>
                            <th width="150">NPWP</th>
                            <td data-column="npwp">{{$user->npwp}}</td>
                        </tr>
                        <tr>
                            <th width="150">Nama BPN</th>
                            <td data-column="nama_bpn">{{$user->nama_bpn}}</td>
                        </tr>
                        <tr>
                            <th width="150">Nama Lengkap</th>
                            <td data-column="nama_bpn">{{$user->nama}}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td data-column="alamat">
                                {{$user->alamat}} <br> 
                                Kec. {{$user->kecamatan}} Kel. {{$user->kelurahan}} Kab/Kota {{$user->kabkot}} <br> 
                                Prov. {{$user->provinsi}}
                            </td>
                        </tr>
                        <tr>
                            <th>No Telepon</th>
                            <td data-column="telp">{{$user->telp}}</td>
                        </tr>
                        <tr>
                            <th>No Handphone</th>
                            <td data-column="nohp">{{$user->nohp}}</td>
                        </tr>
                        <tr>
                            <th>Alamat Kantor</th>
                            <td data-column="alamat_kantor">{{$user->alamat_kantor}}</td>
                        </tr>
                        <tr>
                            <th>Daerah Kerja</th>
                            <td data-column="wilayah_tugas">{{$user->wilayah_tugas}}</td>
                        </tr>
                        <tr>
                            <th>Alamat Email</th>
                            <td data-column="alamatemail">{{$user->alamatemail}}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->

<!-- cHANGE PASSWORD -->
<div class="modal fade" id="password-edit" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ganti Password</h4>
            </div>
            <div class="modal-body">
                <form id="password-form">
                    <div class="form-group form-float">
                        <div class="form-line warning">
                            <input type="password" id="old_password" class="form-control">
                            <label class="form-label">Password Lama <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="password" id="new_password" class="form-control">
                            <label class="form-label">Password Baru <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="password" id="confirm_password" class="form-control">
                            <label class="form-label">Konfirmasi Password Baru <span class="col-red">*</span></label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-blue col-white btn-link waves-effect" onclick="changePassword();">SIMPAN</button>
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal" onclick="resetFormPassword();">BATAL</button>
            </div>
        </div>
    </div>
</div>

<!-- UBAH PROFIL -->
<div class="modal fade" id="profil-edit" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Ubah Profil</h4>
            </div>
            <form id="profil-form" action="{{url('ppat/edit_user')}}" method="post">
                @csrf
                <div class="modal-body">
                    <div class="form-group form-float">
                        <div class="form-line warning">
                            <input type="text" id="nama" name="nama" class="form-control" value="{{$user->nama_bpn}}" disabled>
                            <label class="form-label">Nama BPN</label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line warning">
                            <input type="text" id="nama" name="nama" class="form-control" value="{{$user->nama}}" required>
                            <label class="form-label">Nama <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="alamat" name="alamat" class="form-control" value="{{$user->alamat}}" required>
                            <label class="form-label">Alamat <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="telp" name="telp" class="form-control" value="{{$user->telp}}" required>
                            <label class="form-label">No Telepon <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="nohp" name="nohp" class="form-control" value="{{$user->nohp}}" required>
                            <label class="form-label">No Handphone <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="alamat_kantor" name="alamat_kantor" class="form-control" value="{{$user->alamat_kantor}}" required>
                            <label class="form-label">Alamat Kantor <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="wilayah_tugas" name="wilayah_tugas" class="form-control" value="{{$user->wilayah_tugas}}" required>
                            <label class="form-label">Daerah Kerja <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="alamatemail" name="alamatemail" class="form-control" value="{{$user->alamatemail}}" required>
                            <label class="form-label">Alamat Email <span class="col-red">*</span></label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn bg-blue col-white btn-link waves-effect">SIMPAN</button>
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">BATAL</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CHANGE PASSWORD -->
<div class="modal fade" id="modal-berita" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <h4 class="modal-title" id="title-berita">Detail Berita</h4>
            </div>
            <div class="modal-body" id="body-berita">
            </div>
            <div class="modal-footer">
                <a href="" id="link-berita" target="_blank">
                    <button type="button" class="btn bg-blue col-white btn-link waves-effect">Link Halaman Terkait</button>
                </a>
                <a href="" id="attachment-berita" target="_blank">
                    <button type="button" class="btn bg-blue col-white btn-link waves-effect">Download File Terkait</button>
                </a>
                <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="{{asset('template/multi')}}/js/owl.carousel.min.js"></script>
<script type="text/javascript">
    const similar = @json($similar);
    $(document).ready(() => {
        if(!similar) {
            swal({
                title: "Anda tidak dapat melakukan transaksi!",
                text: "Nama sesuai BPN yang Anda pilih adalah {{ auth()->user()->nama_bpn }}, tidak sesuai dengan nama sesuai KTP/NPWP yang Anda daftarkan {{ auth()->user()->nama }}. Lakukan pendaftaran ulang dengan menghubungi call center BAPENDA di 1500-177.",
                type: "warning",
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Mengerti",
                showLoaderOnConfirm: true,
                closeOnConfirm: false
            }, function () {
                $('#logout-form').submit();
            });
        }
    })

    const berita = @json($berita);

    const bacaBerita = (id) => {
        let data = berita.find((o) => o.id == id);

        $('#body-berita').empty();
        $('#title-berita').html("Detail Berita")
        $('#link-berita').hide().attr('href', '');
        $('#attachment-berita').hide().attr('href', '');
        if(data){
            $('#title-berita').html(data.judul_berita)
            $('#body-berita').html(data.berita)
            $('#modal-berita').modal('show')
            if (data.link_url) $('#link-berita').show().attr('href', data.link_url)
            if (data.attachment_path) $('#attachment-berita').show().attr('href', `/get_file?file=${data.attachment_path}`)
        }
    }

    const ob = {
        center: true,
        items:1,
        loop:true,
        // autoPlay:true,
        autoPlayTimeout:100,
        autoPlayHoverPause:true,
        navigation : true,
        navigationText : ['<i class="fa fa-angle-left fa-2x" aria-hidden="true"></i>','<i class="fa fa-angle-right fa-2x" aria-hidden="true"></i>'],
        responsiveClass:true,
        responsive:{
            0:{
                items:1,
                // nav:true
            },
            600:{
                items:1,
                // nav:false
            },
            1000:{
                items:1,
                // nav:true,
                // loop:false
            }
        }
    };
    $('.owl-carousel').owlCarousel(ob);

    function resetFormPassword() {
        $('#password-form')[0].reset();
        $('#password-form').find('div.form-line').removeClass('focused');
    }

    function changePassword() {
        var old_password = $('#old_password').val();
        var new_password = $('#new_password').val();
        var confirm_password = $('#confirm_password').val();
        if (old_password && new_password && confirm_password) {
            if (new_password === confirm_password) {
                swal({
                    title: "Ubah Password",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Ya",
                    cancelButtonText: "Batal",
                    showLoaderOnConfirm: true,
                    closeOnConfirm: false
                }, function () {
                    window.onkeydown = null;
                    window.onfocus = null;
                    $.ajax({
                        type: "POST",
                        url: "{{ url('ppat/change_password') }}",
                        dataType: 'json',
                        data: {_token: '{{ csrf_token() }}', new_password:new_password, old_password:old_password},
                        success: function(data) {
                            if (data.success) {
                                swal("Berhasil!", data.message, "success");
                                $('#password-edit').modal('hide');
                                resetFormPassword();
                            } else {
                                swal("Error!", data.message, "error");
                                $('#old_password').focus();
                                window.setTimeout(function () { 
                                    $('#old_password').focus(); 
                                }, 0);
                            }
                        },
                        error: function(data) {
                            swal("Error!", data, "error");
                            console.log(data);
                        }
                    });
                });
            } else {
                swal("Password Tidak Sama", "Harap cek kembali password baru yang dimasukkan", "error");
            }
        } else {
            swal("Password Kosong", "Harap isikan password anda", "error");
        }
    }
</script>
@endpush