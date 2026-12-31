@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3 class="text-center col-black">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>BADAN PENDAPATAN DAERAH</h3>
                <h4 class="text-center">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</h4>
                <hr>
                <form action="{{url('ppat/objekpajak/bphtb/update_berkas/'.$bphtb->sspdbphtbid)}}" enctype="multipart/form-data" method="post">
                    @csrf
                    <h4>DOKUMEN PENDUKUNG</h4>
                    <hr>
                    @foreach(dokumen_uploads(44) as $dokumen)
                    <?php 
                    $folder = Auth::User()->nik.'depepe';
                    $info = get_dokumen_info($bphtb->sspdbphtbid, $dokumen->dokumenid, $folder, 'PPAT');
                    ?>
                    <div class="row clearfix">
                        <div class="col-xs-3">
                            <img src="{{$info->src}}" class="img-responsive thumbnail" id="dokumen_photo{{$dokumen->dokumenid}}" style="max-width: 100%; max-height: 100px; cursor: pointer;" onclick="upload_dokumen('{{$dokumen->dokumenid}}');">
                            <input type="file" name="dokumen{{$dokumen->dokumenid}}" id="dokumen{{$dokumen->dokumenid}}" style="display: none;" accept="image/*;capture=camera" />
                        </div>
                        <div class="col-xs-9">
                            <a href="javascript:void(0);" onclick="upload_dokumen('{{$dokumen->dokumenid}}');"><strong>{{$dokumen->dokumen}}</strong></a><br>
                            <span id="filename_dokumen{{$dokumen->dokumenid}}"><a href="{{url('images/PPAT/'.$folder.'/'.$info->dokumen)}}" target="_blank">{{$info->dokumen}}</a></span>
                        </div>
                    </div>
                    @endforeach
                    <hr>
                    <a class="btn btn-lg bg-red waves-effect" href="{{url('ppat/objekpajak/bphtb')}}">KEMBALI</a>
                    <button class="btn btn-lg bg-blue waves-effect pull-right" type="submit">SIMPAN</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->
@endsection

@push('script')
<script type="text/javascript">
    function upload_dokumen(id) {
        $('#dokumen'+id).trigger('click');
        $('#dokumen'+id).change(function() {
            readURL(this, id)
        })
    }

    function isImage(ext) {
        switch (ext.toLowerCase()) {
        case 'jpg':
        case 'jpeg':
        // case 'gif':
        // case 'bmp':
        case 'png':
        case 'pdf':
        // case 'xls':
        // case 'xlsx':
            //etc
            return true;
        }
        return false;
    }

    function readURL(input, id) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                filename = $('#dokumen'+id).val();
                var parts = filename.split('.');
                var ext = parts[parts.length - 1];
                if (!isImage(ext)) {
                    alert('file yang di input tidak betul.')
                    $('#dokumen'+id).val('');
                    $('#dokumen_photo'+id).attr('src', "{{asset('images/no-image.jpg')}}");
                    $('#filename_dokumen'+id).html('');
                } else {
                    if (ext == 'xls' || ext == 'xlsx') {
                        $('#dokumen_photo'+id).attr('src', "{{asset('images/excel.png')}}");
                    } else if (ext == 'pdf') {
                        $('#dokumen_photo'+id).attr('src', "{{asset('images/pdf.png')}}");
                    } else {
                        $('#dokumen_photo'+id).attr('src', e.target.result);
                    }
                    filename = $('#dokumen'+id).val();
                    $('#filename_dokumen'+id).html(filename);
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush