@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    {{isset($data) ? "Edit" : "Tambah"}} Jenis Pelayanan Detail
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatejpelayanandetail/'.$data->id_jns_pelayanan_det) : url('superadmin/storejpelayanandetail') }}"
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
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="id_jns_pelayanan" id="id_jns_pelayanan" class="form-control" onchange="handleChangePelayanan()">
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nm_pelayanan_detail"
                                            value="{{ isset($data) ? $data->nm_pelayanan_detail : ''}}" required>
                                        <label class="form-label">Nama Pelayanan Detail</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" min="0" class="form-control" name="urut_detail_pelayanan"
                                            value="{{ isset($data) ? $data->urut_detail_pelayanan : ''}}" id="urut_detail_pelayanan" readonly>
                                        <label class="form-label">Urutan Detail Pelayanan</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" min="0" class="form-control" name="max_persen"
                                            value="{{ isset($data) ? $data->max_persen : '0'}}" required>
                                        <label class="form-label">Max Persen</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nama_pergub"
                                            value="{{ isset($data) ? $data->nama_pergub : ''}}">
                                        <label class="form-label">Nama Pergub</label>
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
                                <input type="hidden" id="nama" name="nama">
                                <input type="hidden" id="urut" name="urut">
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
            console.log(data);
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
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getPelayanan')}}"
        })
        .done(function(res) {
            $("#id_jns_pelayanan").empty();
            $("#id_jns_pelayanan_det").empty().selectpicker('refresh');
            $("#id_jns_pelayanan").append($("<option />").val("").text("--- PILIH ---")).selectpicker('refresh');
            res.map((item) => {
                let selected = false;
                if(data) {
                    selected = item.urut == data.urut ? 'selected' : false;
                }
                
                $("#id_jns_pelayanan").append(
                    $("<option />").val(item.id_jns_pelayanan).text(item.nama).attr('selected', selected).data('urut', item.urut)
                )
            })
            $("#id_jns_pelayanan").selectpicker('refresh');
            data && $('#id_jns_pelayanan').trigger('change'); 
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }
    
    const handleChangePelayanan = async () => {
        let id = $('#id_jns_pelayanan').find(":selected");
        let val = id.val();
        id_jns_pelayanan = val;
        $('#urut_detail_pelayanan').val('')
        $('#nama').val(id.text())
        $('#urut').val(id.data("urut"))
        await $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: val,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getDetail')}}"
        })
        .done(function(res) {
            let urut = 0;
            let pelayanan = res.pop();
            if(pelayanan && pelayanan.urut_detail_pelayanan) {
                urut = parseInt(pelayanan.urut_detail_pelayanan) + 1;
            }
            if(data && val == data.id_jns_pelayanan){
                urut = data.urut_detail_pelayanan;
            }
            $('#urut_detail_pelayanan').val(urut)
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
        $('#urut_detail_pelayanan').parent().addClass("focused")
    }

</script>
@endpush
