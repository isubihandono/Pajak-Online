@extends('layouts.homebsb')
@push('style')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <style media="screen">
        .box-plat {
            border-top-left-radius: 0.5rem;
            border-bottom-left-radius: 0.5rem;
            border: 1px solid red !important;
            font-size: 5rem;
            padding: 2px;
            background-color: #e9ecef;
        }
        .box-angka {
            border: 1px solid red !important;
            padding: 2px;
            background-color: #e9ecef;
        }
        .box-huruf {
            border-top-right-radius: 0.5rem;
            border-bottom-right-radius: 0.5rem;
            border: 1px solid green !important;
            font-size: 20px;
            padding: 2px;
            background-color: #e9ecef;
        }
        .input-angka {
            display: block;
            width: 100%;
            padding: 0.375rem 0.75rem;
            font-size: 2.2rem;
            line-height: 1;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
            height: 34px;
        }
    </style>
@endpush

@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        <h1 class="font-24">TAMBAH PELAYANAN SKP</h1>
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
                    PERMOHONAN SKP ONLINE
                </h2>
            </div>
            <div class="body">
                <h3 class="card-inside-title">Periksa nomor kendaraan :</h3>
                <div class="row clearfix">
                    <form>
                    
                        <div class="col-sm-6">
                            <div class="form-group">                                    
                                    <table width="300px" border="0" cellpadding="0" cellspacing="2">
                                        <tr>
                                            <td color="black">
                                                <div class="box-plat">
                                                    <span class="input-angka"><strong><h1>B</h1></strong></span>
                                                </div>
                                            </td>
                                            <td width="10px">
                                                &nbsp;
                                            </td>
                                            <td width="55%">      
                                            <div class="form-outline">
                                                <div class="box-angka">                                          
                                                    <input type="number" name="nopol_angka" id="nopol_angka" class="input-angka" placeholder="Angka" value="{{$data['nopol_angka']}}" required maxlength="4" onclick="this.select()">
                                                </div>
                                            </td>
                                            <td width="10px">
                                                &nbsp;
                                            </td>
                                            <td width="40%">
                                                <div class="box-huruf">
                                                    <input type="text" name="nopol_huruf" id="nopol_huruf" class="input-angka" placeholder="Huruf" value="{{$data['nopol_huruf']}}" maxlength="3" onclick="this.select()">
                                                </div>
                                            </td>
                                            <td width="10px">
                                                &nbsp;&nbsp;
                                            </td>
                                            <td width="25%">
                                                <button class="btn btn-primary waves-effect" type="submit">CARI</button>
                                            </td>
                                        </tr>
                                    </table>
                            </div>
                        </div>
                            <!-- <div class="col-sm-8">
                                <label class="error font-16"><strong>Jika Nomor Kendaraan Kurang Dari 4 Digit: B 0124 ABC / B 0012 ABC / B 0004 ABC</strong></label>
                            </div> -->
                    </form>
                </div>
                @if(isset($data['pkblama']))
                @if(!$data['pkblama'])
                <div class="alert alert-danger">
                    {{$data['status']}}
                </div>
                @else
                <div class="alert alert-info">
                    {{$data['status']}}
                </div>
                @endif
                @endif
                @if(count($object))
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover dataTable" id="bphtb-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nopol</th>
                                <th>Status</th>
                                <th>Masa Pajak</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            @foreach($object as $obj)
                            <tr>
                                <td>{{$no}}</td>
                                <td>{{$obj['NOPD']}}</td>
                                <td>{{$obj['STATUS_BDU']}}</td>
                                <td>{{fdate($obj['MASA_PAJAK'])}}</td>
                            </tr>
                            <?php $no++; ?>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
            <div class="header">
                <a class="btn btn-danger" href="{{ url('wp/pkb') }}">Kembali</a>
                @if(isset($data['pkblama']) && $data['pkblama'])
                <a class="btn btn-primary pull-right" href="{{ url('wp/pkb/add_detail_pelayanan_skp/'.$data['nopol'].'/'.$data['nopol_tanpa_plat']) }}">Formulir SKP</a>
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
    })
</script>
@endpush