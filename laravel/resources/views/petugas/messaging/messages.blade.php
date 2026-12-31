@extends('layouts.homebsbpetugas')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0" style="color:white">
            <h3 id="subject">{{ $thread->closed ? "[DITUTUP]" : "" }}{{ $thread->subject }}</h3>
            <h6>{{ $thread->kantor ? $thread->kantor->unitkerja : "Bapenda Jakarta" }} </h6>
        </div>
    </div>
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
<style>
    .message-container {
        /* background-color: blue; */
        border: 1px solid  black;
        height: auto;
        max-height: 350px;
        min-height: 350px;
        border-radius: 1rem;
        padding: 1rem 3.4rem;
        overflow-x: scroll;
    }

    .message {
        border: 1px solid gray;
        margin-bottom: 15px !important;
        border-radius: 1.5rem;
    }

    .message-header {
        border-bottom: 1px solid white;
        padding: 10px 0;
    }

    .message.wp{
        background-color: #7eb7d8;
    }

    .message.petugas{
        background-color: #0eb3f0;
    }
    .message-body {
        padding: 10px 15px;
        margin-bottom:0px !important;
    }

    .message-body.pre-line {
        white-space:pre-line
    }
    .typing-place {
        border: 1px solid  black;
        max-height: 120px;
        min-height: 35px;
        height: 35px;
        border-radius: 5px;
        width: 100%;
        resize: vertical;
    }

    .typing-place:focus{
        outline: none;
    }

    .btn-send {
        font-size: 2.5rem;
        color: #0eb3f0;
        border: 1px solid #0eb3f0;
        border-radius: 5px;
        padding: 8px;
        margin-left: 11px;
    }

    .message-indicator {
        position: absolute;
        bottom: 3px;
        right: 3px;
        margin-right: 1px;
        font-size: 1.8rem;
    }

    .message-indicator.seen {
        color: green;
    }

    .has-attachment {
        border-bottom: 1px dotted gray;
    }
</style>
@endpush

@section('content')
@include('common.status')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <div class="row">
                    <div class="col-sm-6">
                    {{ $thread->closed ? "PESAN LAYANAN DITUTUP TANGGAL: ".date('d-m-Y', strtotime($thread->tanggal_closed)) : "" }}
                    </div>
                    <div class="col-sm-1 pull-right" style="margin-bottom: 5px" onclick="closeThread({{ $thread->id }})" title="Tutup Pesan Layanan">
                        <button class="btn btn-danger">
                            <i class="fas fa-{{ $thread->closed ? 'window-restore' : 'window-close' }}"></i>
                        </button>
                    </div>
                    <div class="col-sm-1 pull-right">
                        <button class="btn btn-info" title="Detail Pelayanan" onclick="detailPelayanan({{ $thread->id }})">
                            <i class="fas fa-info"></i>
                        </button>
                    </div>
                    <div class="col-sm-12 message-container" id="message-container">
                        @foreach($thread->messages as $msg)
                            <?php
                                $is_system = !$msg->sender_id && !$msg->sender_type;
                                $instance = "Bapenda Jakarta";
                                $sender_type = $msg->sender_type;
                                $self = $msg->sender_id == auth()->id();
                                $class = "";
                                $class_indicator = "";

                                if($sender_type == "WP") {
                                    $instance = "Wajib Pajak";
                                    $class .= " wp";
                                } else if ($sender_type == "PETUGAS" && $self) {
                                    $instance = $msg->jabatan_petugas;
                                    $class .= " pull-right";
                                    $class_indicator .= "message-indicator ";
                                    $msg->seen ? $class_indicator .= "seen" : "";
                                } else if ($sender_type == "PETUGAS") {
                                    $instance = $msg->jabatan_petugas;
                                    $class .= "petugas";
                                }
                            ?>
                            <div class="row">
                                <div class="col-sm-5 message {{ $class }}">
                                    @if(!$self)
                                    <div class="row message-header">
                                        <div class="col-sm-12 m-b-0">
                                            <div class="row">
                                                <div class="col-sm-12 m-b-0">
                                                    <b>{{ $msg->sender_name }}</b>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-7 m-b-0">{{ $instance }}</div>
                                                <div class="col-sm-5 m-b-0 text-right" style="padding-left: 0">
                                                    {{ date('d-m-Y H:i', strtotime($msg->created_at)) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="row {{ $msg->attachment_path ? 'has-attachment' : '' }}">
                                        <div class="col-sm-12 message-body {{ !$is_system ? 'pre-line' : '' }}">@if(!$is_system) {{ $msg->message }} @endif
                                            @if($is_system){!! $msg->message !!}@endif
                                            @if($self)
                                            <i class="fas fa-check-square {{ $class_indicator }}"></i>
                                            @endif
                                        </div>
                                    </div>
                                    @if($msg->attachment_path)
                                    <div class="row">
                                        <div class="col p-l-15">
                                            <a href="{{ route('get_file', ['file' => $msg->attachment_path]) }}" target="_blank">Lihat Lampiran</a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if(!$thread->closed)
                <div class="row">
                    <form action="{{ url('petugas/messaging') }}" id="form" method="POST" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input type="hidden" name="thread_id" value="{{ $thread->id }}">
                        <div class="col-sm-10">
                            <textarea name="message" id="message" cols="30" rows="10" maxlength="500" class="typing-place" onkeypress="return typing(event)"></textarea>
                            <br>
                            <small>Ctrl+Enter untuk kirim pesan</small><br>
                            <small>Maksimal 500 karakter</small><br>
                            <small>Tarik bagian pojok kanan bawah untuk memperbesar</small>
                        </div>
                        <input type="file" name="attachment_path" id="upload" style="display:none">
                        <div class="col-sm-2">
                            <button type="button" class="btn btn-send" onclick="handleUpload(this)">
                                <i class="fas fa-upload" id="upload-icon"></i>
                                <i class="fas fa-clipboard-check" id="uploaded-icon" style="display: none;"></i>
                            </button>
                            <button type="submit" id="btn-submit" class="btn btn-send">
                                <div class="preloader pl-size-xs" id="load-icon" style="display: none;">
                                    <div class="spinner-layer pl-grey">
                                        <div class="circle-clipper left">
                                            <div class="circle"></div>
                                        </div>
                                        <div class="circle-clipper right">
                                            <div class="circle"></div>
                                        </div>
                                    </div>
                                </div>
                                <i class="fas fa-paper-plane" id="send-icon"></i>
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-user" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h2>Detail Wajib Pajak</h2>
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th>NIK/NPWP</th>
                        <td id="nik_npwp_nokehakiman"></td>
                    </tr>
                    <tr>
                        <th>Jenis WP</th>
                        <td id="jeniswp"></td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td id="nama"></td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td id="nohp"></td>
                    </tr>
                    <tr>
                        <th>Telp</th>
                        <td id="telp"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="alamatemail"></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td id="alamat"></td>
                    </tr>
                    <tr>
                        <th>Kelurahan</th>
                        <td id="kelurahan"></td>
                    </tr>
                    <tr>
                        <th>Kecamatan</th>
                        <td id="kecamatan"></td>
                    </tr>
                    <tr>
                        <th>Kota/Kab</th>
                        <td id="kabkot"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-pelayanan_detail" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <h2>Quick Overview</h2>
                <table class="table table-bordered table-striped table-hover">
                    <tbody id="pelayanan_detail"></tbody>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn bg-red col-white btn-link waves-effect"
                    data-dismiss="modal">TUTUP</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Custom JS -->
<script>
    let unreadMessagesId = [];
    const thread_id='{{ $thread->id }}';
    const get_fileUrl = "{{ route('get_file') }}";

    Echo.private('App.Petugas.{{ auth()->user()->kantorid }}')
    .listen('SendChatToKantor', async (res) => {
        let newMessage = await messageWrapper(res);
        var audio = new Audio('{{ asset("asset/template/notification.mp3")}}');
        audio.play();
        unreadMessagesId.push(res.id);

        $('#message-container').append(newMessage);
    });

    $("#message-container").scroll(function () {
        if(unreadMessagesId.length != 0) {
            $.ajax({
                type: "POST",
                dataType: 'json',
                data: {
                    _token: '{{ csrf_token() }}',
                    unreadMessagesId
                },
                url: "{{ url('read-messages') }}",
                success: function(data) {
                }
            });
            unreadMessagesId = [];
        }
    })

    let myId = '{{ auth()->id() }}'
    const messageWrapper = (msg) => {
        let is_system = !msg.sender_id && !msg.sender_type;
        let instance = "Bapenda Jakarta";
        let sender_type = msg.sender_type;
        let self = msg.sender_id == myId;
        let className = "";
        let class_indicator = "";

        if(sender_type == "WP") {
            instance = "Wajib Pajak";
            className += " wp";
        } else if (sender_type == "PETUGAS" && self) {
            instance = msg.jabatan_petugas;
            className += " pull-right";
            className_indicator += "message-indicator ";
            msg.seen ? className_indicator += "seen" : "";
        } else if (sender_type == "PETUGAS") {
            instance = msg.jabatan_petugas;
            className += "petugas";
        }

        let header =  self ? '' : `<div class="row message-header">
                        <div class="col-sm-12 m-b-0">
                            <div class="row">
                                <div class="col-sm-12 m-b-0">
                                    <b>${msg.sender_name}</b>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-7 m-b-0">${instance}</div>
                                <div class="col-sm-5 m-b-0 text-right" style="padding-left: 0">
                                    ${msg.created}
                                </div>
                            </div>
                        </div>
                    </div>`;

        let footer = !msg.attachment_path ? '' : `
                                    <div class="row">
                                        <div class="col p-l-15">
                                            <a href="${get_fileUrl}?file=${msg.attachment_path}" target="_blank">Lihat Lampiran</a>
                                        </div>
                                    </div>`;

        return `
            <div class="row">
                <div class="col-sm-5 message ${className}">
                    ${header}
                    <div class="row ${msg.attachment_path ? 'has-attachment' : '' }">
                        <div class="col-sm-12 message-body ${!is_system ? 'pre-line' : ''}">${msg.message || ''} ${self ? '<i class="fas fa-check-square '+ className_indicator +'"></i>' : ''}</div>
                    </div>
                    ${footer}
                </div>
            </div>`
    }

    $(document).ready(() => {
        $('html, body').animate({ scrollTop: $("#subject").offset().top }, 200);
        var objDiv = document.getElementById("message-container");
        objDiv.scrollTop = objDiv.scrollHeight;
    })

    function closeThread(thread_id) {
        let statusClose = '{{$thread->closed}}';
        swal({
            title: "Apakah Anda Yakin",
            text: statusClose != 0 ? "Akan membuka pesan layanan ini?" : "Menutup pesan layanan ini?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yakin!",
            cancelButtonText: "Tidak!",
            showLoaderOnConfirm: true,
            closeOnConfirm: false
        }, function confirm() {
            if (!confirm) return;
            $.ajax({
                url: '{{url("/petugas/messaging/thread/close")}}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    thread_id
                },
                dataType: 'json',
                success: function(data) {
                    swal("Berhasil", "Pesan layanan berhasil di tutup!", "success");
                    window.location.reload();
                    // update_dtpelayanan();
                },
                error: function(err) {
                    swal("Oops", `Gagal menutup Pesan layanan: ${err.responseJSON.message}`, 'error');
                }
            });
        });
    }

    let submitted = false;
    function typing(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode
        if((evt.ctrlKey || evt.metaKey) && (evt.keyCode == 13 || evt.keyCode == 10) && !submitted) {
            $('#btn-submit').click();
            $('#btn-submit').removeClass('btn-send')
            $('#btn-submit').attr("type", "disable")
            submitted = true;
        }
    }

    $('#form').submit(function (e) {
        e.preventDefault();
        let message = $('#message').val();
        // let formData = new FormData(this);
        let formData = new FormData($('#form')[0]);

        console.log("{{ url('petugas/messaging') }}");

        $('#load-icon').show();
        $('#send-icon').hide();

        $.ajax({
            type: "POST",
            url: "{{ url('petugas/messaging') }}",
            processData: false,
            contentType: false,
            dataType:"JSON",
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: formData,
            success: function(data) {
                $('#message-container').append(selfChat(data))
            },
            error: function(data) {
                alert("Gagal mengirim pesan, silakan refresh ulang");
            }
        });

        $('#load-icon').hide();
        $('#send-icon').show();
        $('#btn-submit').addClass(' btn-send')
        $('#btn-submit').attr("type", "submit")
        $('#message').val('')
        submitted = false;
        var objDiv = document.getElementById("message-container");
        objDiv.scrollTop = objDiv.scrollHeight;
    });

    const selfChat = ({data}) => {
        let footer = !data.attachment_path ? '' : `<div class="row">
                                        <div class="col p-l-15">
                                            <a href="${get_fileUrl}?file=${data.attachment_path}" target="_blank">Lihat Lampiran</a>
                                        </div>
                                    </div>`;

        return `
            <div class="row">
                <div class="col-sm-5 message pull-right">
                    <div class="row ${data.attachment_path ? 'has-attachment' : ''}">
                        <div class="col-sm-12 message-body pre-line">${data.message || ''}<i class="fas fa-check-square message-indicator"></i></div>
                    </div>
                    ${footer}
                </div>
            </div>`
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#upload').val();
                console.log(filename);
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (input.files[0].size > 3145728) {
                    swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
                } else {
                    //     $('#display-image-dokumen-pendukung' + id).attr('src', e.target.result);
                    $('#uploaded-icon').show()
                    $('#upload-icon').hide()
                    filename = $('#upload').val();
                    $('#filename-dokumen-pendukung' + id).html(filename);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    const handleUpload = (file) => {
        $("#upload").trigger("click");
        $('#upload').val('')
        $('#uploaded-icon').hide()
        $('#upload-icon').show()
        $("#upload").change(function() {
            readURL(this)
        })
    }

    function detailPelayanan(threadId) {
        $('#waitingState-'+threadId).hide();
        $('#loadingState-'+threadId).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                threadId,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('petugas/messaging/detail_pelayanan')}}",
            success: function(data) {
                $('#pelayanan_detail').empty()
                $('#waitingState-'+threadId).show();
                $('#loadingState-'+threadId).hide();
                Object.keys(data).map((key) => {
                    $('#pelayanan_detail').append(`
                        <tr>
                            <th>${key}</th>
                            <td>${data[key]}</td>
                        </tr>
                    `)
                })
                $('#modal-pelayanan_detail').modal('show');
            },
            error: function(data) {
                $('#waitingState-'+threadId).show();
                $('#loadingState-'+threadId).hide();
            }
        });
    }

    function detailUser(userid) {
        $('#waitingState-'+userid).hide();
        $('#loadingState-'+userid).show();
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                userid,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('petugas/messaging/user')}}",
            success: function(data) {
                $('#nik_npwp_nokehakiman').html(data.nik_npwp_nokehakiman);
                $('#jeniswp').html(data.jeniswp);
                $('#nama').html(data.nama);
                $('#nohp').html(data.nohp);
                $('#telp').html(data.telp);
                $('#alamatemail').html(data.alamatemail);
                $('#alamat').html(data.alamat);
                $('#kelurahan').html(data.kelurahan);
                $('#kecamatan').html(data.kecamatan);
                $('#kabkot').html(data.kabkot);
                $('#waitingState-'+userid).show();
                $('#loadingState-'+userid).hide();
                $('#modal-user').modal('show').css('z-index', '1060');
            },
            error: function(data) {
                $('#waitingState-'+userid).show();
                $('#loadingState-'+userid).hide();
                console.log(data);
            }
        });
    }
</script>
@endpush
