@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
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
<style>
    .message-container {
        /* background-color: blue; */
        border: 1px solid  black;
        height: auto;
        max-height: 350px;
        min-height: 350px;
        border-radius: 1rem;
        padding: 1rem 3.4rem;
        overflow-y: scroll;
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
    .message-body {
        padding: 10px 15px;
        margin-bottom:0px !important;
    }

    .message-body.pre-line {
        white-space:pre-line
    }
    .message.wp{
        /* background-color: #7eb7d8; */
        /* background-color: #0eb3f0; */
    }

    .message.petugas{
        color:white;
        background-color: #7eb7d8;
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
                    <div class="col-sm-12 message-container" id="message-container">
                        @foreach($thread->messages as $msg)
                            <?php
                                $is_system = !$msg->sender_id && !$msg->sender_type;
                                $instance = "Bapenda Jakarta";
                                $sender_type = $msg->sender_type;
                                $self = $msg->sender_id == auth()->id();
                                $class_indicator = "";

                                $class = " petugas";
                                if($sender_type == "WP" && $self) {
                                    $instance = "Wajib Pajak";
                                    $class = " wp pull-right";
                                    $class_indicator .= "message-indicator ";
                                    $msg->seen ? $class_indicator .= "seen" : "";
                                } else if ($sender_type == "PETUGAS") {
                                    $instance = $msg->jabatan_petugas ? $msg->jabatan_petugas : "Petugas";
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
                @if($thread->kantor_id && !$thread->closed)
                <div class="row">
                    <form action="{{ url('wp/messaging') }}" id="form" method="post" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <div class="col-sm-10">
                            <textarea name="message" id="message" cols="30" rows="10" maxlength="500" class="typing-place" onkeypress="return typing(event)"></textarea>
                            <br>
                            <small>Ctrl+Enter untuk kirim pesan</small> <br>
                            <small>Maksimal 500 karakter & jam operasional 08.00 - 15.00</small><br>
                            <small>Tarik bagian pojok kanan bawah untuk memperbesar</small>
                        </div>
                        <input type="file" name="attachment_path" id="upload" style="display:none">
                        <input type="hidden" name="thread_id" value="{{ $thread->id }}">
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
@endsection

@push('script')
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
{{-- <script src="https://js.pusher.com/7.2/pusher.min.js"></script> --}}
<!-- Custom JS -->
<script>

    const thread_id='{{ $thread->id }}';
    const get_fileUrl = "{{ route('get_file') }}";
    $(document).ready(() => {

        $('html, body').animate({ scrollTop: $("#subject").offset().top }, 200);
        var objDiv = document.getElementById("message-container");
        objDiv.scrollTop = objDiv.scrollHeight;
    })

    let submitted = false;
    function typing(e) {
        if((e.ctrlKey || e.metaKey) && (e.keyCode == 13 || e.keyCode == 10) && !submitted) {
            $('#btn-submit').click();
            $('#btn-submit').removeClass('btn-send')
            $('#btn-submit').attr("type", "disable")
            submitted = true;
        }
    }

    let unreadMessagesId = [];
    Echo.private('App.User.{{ auth()->id() }}')
    .listen('SendWPChat', async (res) => {
        console.log('listen to wp chat');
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

    $('#form').on('submit', async function(e) {
        e.preventDefault();
        let message = $('#message').val();
        let formData = new FormData(this);
        console.log(formData);
        $('#load-icon').show();
        $('#send-icon').hide();

        await $.ajax({
            type: "POST",
            dataType: 'json',
            url: "{{ url('wp/messaging') }}",
            contentType: false,
            processData: false,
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
    })

    const selfChat = (msg) => {
        let {data} =msg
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

    let myId = '{{ auth()->id() }}'
    const messageWrapper = (msg) => {
        let is_system = !msg.sender_id && !msg.sender_type;
        let instance = "Bapenda Jakarta";
        let sender_type = msg.sender_type;
        let self = msg.sender_id == myId;
        let class_indicator = "";

        let className = " petugas";
        if(sender_type == "WP" && self) {
            instance = "Wajib Pajak";
            className = " wp pull-right";
            className_indicator += "message-indicator ";
            msg.seen ? className_indicator += "seen" : "";
        } else if (sender_type == "PETUGAS") {
            instance = msg.jabatan_petugas ? msg.jabatan_petugas : "Petugas";
        }

        let header = self ? '' : `
                <div class="row message-header">
                    <div class="col-sm-12 m-b-0">
                        <div class="row">
                            <div class="col-sm-12 m-b-0">
                                <b>${msg.sender_name}</b>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-7 m-b-0">${instance}</div>
                            <div class="col-sm-5 m-b-0 text-right" style="padding-left: 0">${msg.created}</div>
                        </div>
                    </div>
                </div>`

        let footer = !msg.attachment_path ? '' : `
                                    <div class="row">
                                        <div class="col p-l-15">
                                            <a href="${get_fileUrl}?file=${msg.attachment_path}" target="_blank">Lihat Lampiran</a>
                                        </div>
                                    </div>`;


        return `<div class="row">
            <div class="col-sm-5 message ${className}">
                ${header}
                <div class="row">
                    <div class="col-sm-12 message-body ${!is_system ? 'pre-line' : ''}">${msg.message || ''} ${self ? '<i class="fas fa-check-square '+ className_indicator +'"></i>' : ''}
                    </div>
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
</script>
@endpush
