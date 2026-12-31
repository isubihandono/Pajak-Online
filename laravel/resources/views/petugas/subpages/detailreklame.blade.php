@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">SURAT PENDAFTARAN OBJEK PAJAK DAERAH (SPOPD) - PAJAK REKLAME</h1>
    </div>
</div>
@endsection

@section('content')
@include('wp/reklame/detailreklame')
@endsection

@push('style')
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<!-- DateTime Picker -->
<link href="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- JQuery Steps JS -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-steps/jquery.steps.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>

<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Moment Plugin JS -->
<script src="{{asset('template/adminbsb')}}/plugins/momentjs/moment.js"></script>
<!-- DateTime Picker -->
<script src="{{asset('template/adminbsb')}}/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

<script type="text/javascript">
    $(document).ready(function() {
        if ($("input[name='kodejenisreklame']:checked").val() == "0107") {
            $("#masadetik").show();
            $("#inputmasadetik").prop("required", true);
        }
    })

    $(function() {
        $.AdminBSB.select.activate();
        let jenisKuasa = "{{$detailPelayanan->jeniskuasa}}";
        let jenisWp = "{{$detailPelayanan->jeniswp}}";
        if(jenisKuasa == "DIKUASAKAN"){
            $('#diberikankuasa').show();
        }
        if(jenisWp == "PRIBADI"){
            $('#dikuasakan').show();
        }
    });
</script>
@endpush
