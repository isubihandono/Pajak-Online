@extends('layouts.homebsbppat')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">DAFTAR BPHTB</h1>
    </div>
</div>
@endsection

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    SURAT SETORAN PAJAK DAERAH (SSPD) - BPHTB
                </h2>
            </div>
            <div class="body">
                <h2 class="card-inside-title">Periksa data pembayaran PBB :</h2>
                <div class="row clearfix">
                    <form>
                        <div class="col-sm-8">
                            <div class="form-group">
                                <div class="form-line">
                                    <input type="text" name="nop" id="nop" class="form-control" placeholder="Nomor Objek Pajak PBB" value="{{$data['nop']}}" required> 
                                </div>
                                <label class="error">Contoh NOP: 317301000100100100 {!!$data['status']!!}</label>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <button class="btn btn-primary waves-effect" type="submit">CARI</button>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- <div class="col-red m-b-10">Catatan : BPHTB Online hanya untuk BPHTB proses bayar. Tidak bisa untuk BPHTB nihil dan permohonan pembebasan dan pengurangan.</div> -->
                <!-- <div class="col-red m-b-10">Catatan : BPHTB Online untuk semua pelayanan</div> -->
                @if(isset($data['lunas']))
                @if(!$data['lunas'])
                <div class="alert alert-danger">
                    Pendaftaran BPHTB tidak dapat dilanjutkan karena Nomor Objek Pajak PBB masih memiliki <strong>tunggakan</strong>.<br>Silahkan selesaikan tunggakan terlebih dahulu.
                </div>
                @else
                <div class="alert alert-info">
                    Silahkan lanjutkan pendaftaran BPHTB dengan klik tombol FORMULIR BPHTB pada bagian pojok kanan bawah.
                </div>
                @endif
                @endif
                @if(count($pajaks))
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tahun</th>
                                <th>Tgl Jatuh Tempo</th>
                                <th>PBB yang harus dibayar</th>
                                <th>Status Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            @foreach($pajaks as $pajak)
                            <?php $class = $pajak->status_pembayaran == 'LUNAS' ? '' : 'col-red'; ?>
                            <tr class="{{$class}}">
                                <td>{{$no}}</td>
                                <td>{{$pajak->thn_pajak_sppt}}</td>
                                <td>{{$pajak->tgl_jatuh_tempo}}</td>
                                <td>Rp {{fnumber($pajak->pbb_yg_harus_dibayar_sppt)}}</td>
                                <td>{{$pajak->status_pembayaran}}</td>
                            </tr>
                            <?php $no++; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
            <div class="header">
                <a class="btn btn-danger" href="{{ url('ppat/objekpajak/bphtb') }}">Kembali</a>
                @if(isset($data['lunas']) && $data['lunas'])
                <!-- <a class="btn btn-primary pull-right" href="{{ url('ppat/objekpajak/bphtb/add?nop='.$data['nop']) }}">Formulir BPHTB</a> -->
                <a class="btn btn-primary pull-right" href="{{ url('ppat/objekpajak/bphtb/add_new?nop='.$data['nop']) }}">Formulir BPHTB</a>
                @endif
            </div>    
        </div>
    </div>
</div>
<!-- #END# Basic Examples -->
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<script type="text/javascript">
    $(function() {
        $('#bphtb-table').DataTable({
            dom: '<"col-md-6"l><"col-md-6"f>rt<"col-md-6"i><"col-md-6"p>',
            responsive: true
        });

        $('#nop').inputmask('999999999999999999', { placeholder: '__________________' });
    })
</script>
@endpush