@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    {{isset($data) ? "Edit" : "Tambah"}} Jenis Pelayanan
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatejenispelayanan/'.$data->id_jns_pelayanan) : url('superadmin/storejenispelayanan') }}"
                            method="post">
                            @csrf
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="id_jns_pajak" id="id_jns_pajak" class="form-control" onchange="handleChangePajak()">
                                            <option value="" selected disabled>-- PILIH JENIS PAJAK --</option>
                                            @foreach($pajak as $value)
                                                <?php
                                                    $selectedPajak = '';
                                                    if(isset($data)) { 
                                                        $selectedPajak = $data->id_jns_pajak == $value->id_jenis_pajak ? "selected" : "";
                                                    }
                                                ?>
                                                <option value="{{$value->id_jenis_pajak}}" {{ $selectedPajak }}>
                                                    {{$value->nama_pajak}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>                                
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama"
                                            value="{{ isset($data) ? $data->nama : ''}}" required>
                                        <label class="form-label">Nama</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" min="0" class="form-control" name="urut"
                                            value="{{ isset($data) ? $data->urut : ''}}" id="urut" readonly>
                                        <label class="form-label">Urutan</label>
                                    </div>
                                </div>
                                <?php
                                    $isActive = isset($data) ? ($data->status_aktif=="Y" ? "selected" : '') : '';
                                ?>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="status_aktif" class="form-control show-tick" required>
                                            <option value="N" selected>Tidak Aktif</option>
                                            <option value="Y" {{$isActive}}>Aktif</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="submit" value="Submit" class="btn btn-primary waves-effect">
                                <input type="reset" value="Reset" class="btn btn-warning waves-effect">
                                <a href="{{ url()->previous() }}" class="btn btn-danger waves-effect"> Kembali </a>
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
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}"
    rel="stylesheet">
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/jquery.dataTables.js') }}"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js') }}">
</script>
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<script>
    const data = @json(isset($data) ? $data : '');
    
    $(document).ready(() => {
        if(data) {
            $('#id_jns_pajak').trigger('change');
        }
    })

    const handleChangePajak = () => {
        let id = $('#id_jns_pajak').find(":selected").val();
        id_jns_pajak = id;  
        $('#text-id_jns_pajak').val(id)
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                withNonactive: true,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getPelayanan')}}"
        })
        .done(function(res) {
            const maxUrut = res.length > 0 && res.reduce((prev, current) => Number(prev.urut) > Number(current.urut) ? prev : current)
            let urutan = maxUrut ? Number(maxUrut.urut) : 0;
            urutan = urutan + 1;
            if(data && data.id_jns_pajak == id) {
                urutan = data.urut
            }

            $("#urut").val(urutan).parent().addClass("focused");
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }
    
</script>
@endpush
