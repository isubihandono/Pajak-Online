@extends('layouts.homebsb')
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
            height: 15rem;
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
    <div class="col-md-12 col-sm-12">
        <div class="card">
            {{-- <div class="header">
                <h2>
                    Berita
                </h2>
            </div> --}}
            <div class="body" style="padding: 10px 3rem">
                <section id="main-slider">
                    @if(count($berita) > 0)
                    <div class="owl-carousel owl-theme">
                        @foreach($berita as $data)
                            <div class="row">
                                <div class="col-sm-12 col-md-12" style="margin-bottom: 5px">
                                    <div class="header">
                                        <h2>
                                            Berita - {!! $data->judul_berita !!}
                                        </h2>
                                    </div>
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
                    @else
                        Tidak ada berita terbaru.
                    @endif
                </section>
                <!--/#main-slider-->
            </div>
        </div>
    </div>
</div>
<div class="row clearfix">
    <div class="col-md-12 col-sm-12">
        <!-- USER INFO -->
        <div class="card p-t-20 p-l-20 p-r-20 p-b-20">
            <div class="header" style="padding-bottom: 5px">
                <div class="row">
                    <div class="col-sm-8 col-md-8 col-lg-8 col-xs-12" style="font-size: 18px;font-weight: normal;">Profil
                    @if(!Session::has('pln') && !Session::get('pln') == '1')
                        Wajib Pajak
                    @endif
                    </div>
                    <div class="col-sm-4 col-md-4 col-lg-4 col-xs-12">
                        <a href="javascript:void(0);" class="btn-custom" data-toggle="modal" data-target="#profil-edit">
                            Ubah Profil  <i class="material-icons col-light-blue">mode_edit</i>
                        </a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <a href="javascript:void(0);" class="btn-custom" data-toggle="modal" data-target="#password-edit">
                            Ganti Password  <i class="material-icons col-red">vpn_key</i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="body table-responsive">
                <div class="col-md-5">
                    <img src="{{ asset('images/dummy_profile.png') }}" alt="" style="max-width: 100%;">
                </div>
                <table class="col-md-6" id="profile-table">
                    <tbody>
                        <?php
                            $user = Auth::User();
                        ?>
                        <tr>
                            <th width="150">Nama</th>
                            <td data-column="nama">{{$user->nama}}</td>
                        </tr>
                        @if ($user->jeniswp == '1')
                            <tr>
                                <th width="150">No KTP</th>
                                <td data-column="noktp">{{$user->nik_npwp_nokehakiman}}</td>
                            </tr>
                            <tr>
                                <th width="150">NPWP</th>
                                <td data-column="npwp">{{$user->npwp}}</td>
                            </tr>
                        @else
                            <tr>
                                <th width="150">NPWP</th>
                                <td data-column="npwp">{{$user->npwp}}</td>
                            </tr>
                        @endif
                        <tr>
                            <th>Alamat</th>
                            <td data-column="alamat">{{$user->alamat}}, {{$user->kelurahan}}, {{$user->kecamatan}}. RT {{$user->rt}} / RW  {{$user->rw}} Kode Pos {{$user->kdpos}}
                            </td>
                        </tr>
                        {{-- <tr>
                            <th>RT</th>
                            <td data-column="rt"></td>
                        </tr> --}}
                        {{-- <tr>
                            <th>RW</th>
                            <td data-column="rw">{{$user->rw}}</td>
                        </tr> --}}
                        {{-- <tr>
                            <th>Kelurahan</th>
                            <td data-column="kelurahan"></td>
                        </tr>
                        <tr>
                            <th>Kecamatan</th>
                            <td data-column="kecamatan"></td>
                        </tr> --}}
                        {{-- <tr>
                            <th>Kode Pos</th>
                            <td data-column="kdpos"></td>
                        </tr> --}}
                        {{-- <tr>
                            <th>Kota/Kab</th>
                            <td data-column="kota_kab">{{$user->kabkot}}</td>
                        </tr>
                        <tr>
                            <th>Propinsi</th>
                            <td data-column="propinsi">{{$user->provinsi}}</td>
                        </tr> --}}
                        <tr>
                            <th>No. Handphone</th>
                            <td data-column="nohp">{{$user->nohp}}</td>
                        </tr>
                        <tr>
                            <th>No. Telepon</th>
                            <td data-column="telp">{{$user->telp}}</td>
                        </tr>
                        <tr>
                            <th>Jenis Wajib Pajak</th>
                            <td data-column="jenis_wp">{{ jeniswp($user->jeniswp) }}</td>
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

<!-- CHANGE PASSWORD -->
<div class="modal fade" id="modal-berita" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <div class="modal-header">
                <div class="row">
                    <div class="col-sm-6 col-md-6 col-lg-6">
                        <h4 class="modal-title" id="title-berita">Detail Berita</h4>
                    </div>
                    <div class="col-sm-6 col-md-6 col-lg-6" style="text-align: right;">
                        <span id="tanggal_rekam"></span>
                    </div>
                </div>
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

<!-- CHANGE PASSWORD -->
<div class="modal fade" id="password-edit" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content" style="border-radius: 20px;">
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
                            <input type="password" id="new_password" class="form-control" minlength="4" maxlength="10">
                            <label class="form-label">Password Baru <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="password" id="confirm_password" class="form-control" minlength="4" maxlength="10">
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
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content" style="border-radius: 20px;">
            <form id="profil-form" action="{{url('/wp/edit_user/'.$user->userid)}}" method="post">
                <div class="modal-header">
                    <h4 class="modal-title">Ubah Profil</h4>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="form-group form-float">
                        <div class="form-line warning">
                            <input type="text" id="nama" name="nama" class="form-control" value="{{$user->nama}}">
                            <label class="form-label">Nama <span class="col-red">*</span></label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="alamat" name="alamat" class="form-control" value="{{$user->alamat}}">
                            <label class="form-label">Alamat </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="rt" name="rt" class="form-control" value="{{$user->rt}}">
                            <label class="form-label">RT </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="rw" name="rw" class="form-control" value="{{$user->rw}}">
                            <label class="form-label">RW </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="kdpos" name="kdpos" class="form-control" value="{{$user->kdpos}}" maxlength="5">
                            <label class="form-label">Kode Pos </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="kelurahan" name="kelurahan" class="form-control" value="{{$user->kelurahan}}">
                            <label class="form-label">Kelurahan </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="kecamatan" name="kecamatan" class="form-control" value="{{$user->kecamatan}}">
                            <label class="form-label">Kecamatan </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="kabkot" name="kabkot" class="form-control" value="{{$user->kabkot}}">
                            <label class="form-label">Kota/Kab </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="provinsi" name="provinsi" class="form-control" value="{{$user->provinsi}}">
                            <label class="form-label">Provinsi </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="nohp" name="nohp" class="form-control" value="{{$user->nohp}}">
                            <label class="form-label">No. Handphone </label>
                        </div>
                    </div>
                    <div class="form-group form-float">
                        <div class="form-line">
                            <input type="text" id="alamatemail" name="alamatemail" class="form-control" value="{{$user->alamatemail}}">
                            <label class="form-label">Alamat Email </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary" name="submit" type="submit">SIMPAN</button>
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal">BATAL</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="{{asset('template/multi')}}/js/owl.carousel.min.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<script type="text/javascript">
    const berita = @json($berita);

    const bacaBerita = (id) => {
        let data = berita.find((o) => o.id == id);

        $('#body-berita').empty();
        $('#title-berita').html("Detail Berita")
        $('#link-berita').hide().attr('href', '');
        $('#attachment-berita').hide().attr('href', '');
        $('#tanggal_rekam').html('');
        let tanggal_rekam = moment(data.tanggal_rekam).format("DD MMMM YYYY");
        if(data){
            $('#title-berita').html(data.judul_berita)
            $('#body-berita').html(data.berita)
            $('#modal-berita').modal('show')
            $('#tanggal_rekam').html(tanggal_rekam);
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
                        url: "{{ url('wp/change_password') }}",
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
