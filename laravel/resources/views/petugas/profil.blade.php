@extends('layouts.homebsbpetugas')

@section('title')
    <div class="row clearfix">
        <div class="col-md-12 col-white m-b-10">
            <h1 class="font-24"> Halo, {{ $user->nama }}</h1>
            <span class="font-15"> Selamat Datang di Pajak Online DKI Jakarta </span>
        </div>
    </div>
@endsection

@section('content')

    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @elseif(session('error'))
        <div class="alert alert-error" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="row clearfix">
        <div class="col-md-12 col-sm-6 col-xs-12">
            <div class="alert alert-warning">
                Gantilah Password anda secara berkala.
            </div>

            <div class="card">
                <div class="header">
                    <h2>
                        PROFIL 
                    </h2>
                    <ul class="header-dropdown m-r--10">
                        <li class="dropdown">
                            <a href="#!" data-toggle="modal" data-target="#profil-edit">Ubah Profil<br>
                                <i class="material-icons col-light-blue">mode_edit</i>                                
                            </a>
                        </li>
                        <li class="dropdown">
                             <a href="#!" data-toggle="modal" data-target="#password-edit">Ubah Password<br>
                                <i class="material-icons col-red">vpn_key</i>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="body table-responsive">
                    <table class="table table-hover table-bordered table-striped" id="profile-table">
                        <tbody>
                            <tr>
                                <th>Nama</th>
                                <td data-column="nama">{{ $user->nama }}</td>
                            </tr>
                            <tr>
                                <th>Alamat Email</th>
                                <td data-column="email">{{ $user->alamatemail }}</td>
                            </tr>
                            <tr>
                                <th>Unit Kerja</th>
                                <td data-column="email">{{ App\Model\Kantor::where('id', $user->kantorid)->first()->unitkerja }}</td>
                            </tr>
                            <tr>
                                <th>NIP</th>
                                <td data-column="nik">{{ $user->nik }}</td>
                            </tr>
                            <tr>
                                <th>No. HP</th>
                                <td data-column="nohp">{{ $user->nohp }}</td>
                            </tr>
                            <tr>
                                <th>No. KTP</th>
                                <td data-column="ktp">{{ $user->noktp }}</td>
                            </tr>
                            <tr>
                                <th>Status Sertifikat Elektronik</th>
                                <td data-column="ktp">{{ $user->status_tte }}</td>
                            </tr>
                            <tr>
                                <th>Keterangan Sertifikat Elektronik</th>
                                <td data-column="ktp">{{ $user->keterangan_tte }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- UBAH PROFIL -->
    <div class="modal fade" id="profil-edit" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-md" role="document">
            <div class="modal-content">
                <form id="profil-form" action="/petugas/profil/update/{{$user->userid}}" method="post">
                    @csrf
                    <div class="modal-header">
                        <h4 class="modal-title">Ubah Profil</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="nama" name="nama" class="form-control" value="{{ $user->nama }}" required>
                                <label class="form-label">Nama</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="alamat-email" name="alamatemail" class="form-control" value="{{ $user->alamatemail }}" required>
                                <label class="form-label">Alamat Email</label>
                            </div>
                        </div>
                        {{-- <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="unit-kerja" name="unitkerja" class="form-control" value="{{ App\Model\Kantor::where('id', $user->kantorid)->first()->unitkerja }}" required>
                                <label class="form-label">Unit Kerja</label>
                            </div>
                        </div> --}}
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="nik" name="nik" class="form-control" value="{{ $user->nik }}" required>
                                <label class="form-label">NIP</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="no-hp" name="nohp" class="form-control" value="{{ $user->nohp }}" required>
                                <label class="form-label">No. HP</label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="text" id="no-ktp" name="noktp" class="form-control" value="{{ $user->noktp }}" required>
                                <label class="form-label">No. KTP</label>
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

    <!-- CHANGE PASSWORD -->
    <div class="modal fade" id="password-edit" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Ganti Password</h4>
                </div>
                <div class="modal-body">
                    <form id="password-form">
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="password" id="old_password" name="old_password" class="form-control" required>
                                <label class="form-label">Password Lama <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="password" id="new_password" name="new_password" class="form-control" required>
                                <label class="form-label">Password Baru <span class="col-red">*</span></label>
                            </div>
                        </div>
                        <div class="form-group form-float">
                            <div class="form-line">
                                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                                <label class="form-label">Konfirmasi Password Baru <span class="col-red">*</span></label>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" name="submit" onclick="changePassword()">SIMPAN</button>
                    <button type="button" class="btn bg-red col-white btn-link waves-effect" data-dismiss="modal" onclick="resetFormPassword()">BATAL</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')

    <!-- Validation Plugin Js -->
    <script src="{{ asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
    <script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>

    <script type="text/javascript">

    $('#profil-form').validate({
        highlight: function (input) {
            $(input).parents('.form-line').addClass('error');
        },
        unhighlight: function (input) {
            $(input).parents('.form-line').removeClass('error');
        },
        errorPlacement: function (error, element) {
            $(element).parents('.input-group').append(error);
            $(element).parents('.form-group').append(error);
        },
        invalidHandler: function(event, validator) {
            swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!", "error");
        },
        submitHandler: function(form) {
            form.submit()
        }
    });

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
                        url: "{{ url('petugas/profil/password/update') }}",
                        dataType: 'json',
                        data: {
                            _token: '{{ csrf_token() }}',
                            new_password:new_password,
                            old_password:old_password
                        },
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
