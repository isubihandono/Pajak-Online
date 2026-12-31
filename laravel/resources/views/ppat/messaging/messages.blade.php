@extends('layouts.homebsbppat')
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
                                if($sender_type == "PPAT" && $self) {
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
                                    <div class="row">
                                        <div class="col-sm-12 message-body {{ !$is_system ? 'pre-line' : '' }}">@if(!$is_system) {{ $msg->message }} @endif
                                            @if($is_system){!! $msg->message !!}@endif
                                            @if($self)
                                            <i class="fas fa-check-square {{ $class_indicator }}"></i>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @if($thread->kantor_id && !$thread->closed)
                <div class="row">
                    <form action="{{ url('ppat/messaging') }}" id="form" method="post" enctype="multipart/form-data" autocomplete="off">
                        @csrf
                        <input type="hidden" name="thread_id" value="{{ $thread->id }}">
                        <div class="col-sm-11">
                            <textarea name="message" id="message" cols="30" rows="10" maxlength="500" class="typing-place" onkeypress="return typing(event)"></textarea>
                            <br>
                            <small>Ctrl+Enter untuk kirim pesan</small> <br>
                            <small>Maksimal 500 karakter & jam operasional 08.00 - 15.00</small><br>
                            <small>Tarik bagian pojok kanan bawah untuk memperbesar</small>
                        </div>
                        <div class="col-sm-1">
                            <button type="submit" id="btn-submit" class="btn btn-send">
                                <i class="fas fa-paper-plane"></i>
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
<!-- Custom JS -->
<script>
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

    $('#form').on('submit', () => {
        if (submitted) return false
    })
</script>
@endpush
