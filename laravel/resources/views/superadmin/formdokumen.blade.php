@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
	<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
		<div class="card">
            <div class="header">
                <h2>
                    Create Dokumen
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        @if(isset($data))
                            <form action="{{ url('superadmin/updatedokumen/'.$data->dokumenid) }}" method="post">
                        @else
                            <form action="{{ url('superadmin/storedokumen') }}" method="post">
                        @endif
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="dokumen" value="{{ isset($data) ? $data->dokumen : ''}}" required>
                                        <label class="form-label">Nama Dokumen</label>
                                    </div>
                                </div>
                                <input type="submit" value="Submit" class="btn btn-primary waves-effect">
                                <input type="reset" value="Reset" class="btn btn-warning waves-effect">
								<a href="{{ url()->previous() }}"class="btn btn-danger waves-effect"> Kembali </a>
                            </div>
                        </form>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>

<!-- ============== MODAL DIALOGUE ==================== -->
@endsection

@push('style')
<!-- JQuery DataTable Css -->
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script type="text/javascript">

</script>
@endpush
