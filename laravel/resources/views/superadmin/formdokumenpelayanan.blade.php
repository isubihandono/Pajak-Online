@extends('layouts.homebsbpetugas')

@section('content')
<!-- Basic Examples -->
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="header">
                <h2>
                    {{isset($data) ? "Edit" : "Tambah"}} Dokumen Pelayanan
                </h2>
            </div>
            <div class="body">
                <div class="row clearfix">
                    <div class="col-md-12">
                        <form
                            action="{{ isset($data) ? url('superadmin/updatedokumenpelayanan/'.$data->id_template_dok_pel) : url('superadmin/storedokumenpelayanan') }}"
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
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="id_jns_pelayanan_det" id="id_jns_pelayanan_det" class="form-control" onchange="handleChangeDetail()">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <select name="urut_dokumen" id="urut_dokumen" class="form-control" onchange="handleChangeUrut()">
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="lampiran_dokumen" id="lampiran_dokumen"
                                            value="{{ isset($data) ? $data->lampiran_dokumen : ''}}" required>
                                        <label class="form-label">Nama Lampiran Dokumen</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="number" min="0" class="form-control" name="urut_sub_detail" id="urut_sub_detail"
                                            value="{{ isset($data) ? $data->urut_sub_detail : '0'}}" required>
                                        <label class="form-label">Urutan Sub Detail</label>
                                    </div>
                                </div>
                                <div class="form-group form-float">
                                    <div class="form-line">
                                        <input type="text" class="form-control" name="nm_sub_detail"
                                            value="{{ isset($data) ? $data->nm_sub_detail : ''}}">
                                        <label class="form-label">Nama Sub Detail</label>
                                    </div>
                                </div>
                                <?php
                                    $isMandatory = isset($data) ? ($data->ket_optional=="1" ? "selected" : '') : '';
                                ?>
                                <div class="form-group">
                                    <div class="form-line">
                                        <select name="ket_optional" class="form-control show-tick" required>
                                            <option value="Optional" selected>Optional</option>
                                            <option value="1" {{$isMandatory}}>Mandatory</option>
                                        </select>
                                    </div>
                                </div>
                                <input type="hidden" id="text-nama_pelayanan" name="nama_pelayanan" value="{{ isset($data) ? $data->nama_pelayanan : ''}}">
                                <input type="hidden" id="text-id_jns_pelayanan_det" name="id_jns_pelayanan_det" value="{{ isset($data) ? $data->id_jns_pelayanan_det : ''}}">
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
    let id_jns_pajak;
    let id_jns_pelayanan;
    let id_jns_pelayanan_det;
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
                    selected = item.urut == data.urut_pelayanan ? 'selected' : false;
                }
                let urut = ('00'+item.urut).substring(item.urut.length);
                
                $("#id_jns_pelayanan").append(
                    $("<option />").val(`${item.id_jns_pajak}0${urut}`).text(item.nama).attr('selected', selected)
                )
            })
            $("#id_jns_pelayanan").selectpicker('refresh');
            data && $('#id_jns_pelayanan').trigger('change'); 
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }

    const handleChangePelayanan = () => {
        let id = $('#id_jns_pelayanan').find(":selected");
        let selectedJenisPelayanan = id.val();
        id_jns_pelayanan = selectedJenisPelayanan;
        $('#text-id_jns_pajak').val(selectedJenisPelayanan)
        $('#text-nama_pelayanan').val(id.text())
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: selectedJenisPelayanan,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getDetail')}}"
        })
        .done(function(res) {
            $("#id_jns_pelayanan_det").empty();
            $("#id_jns_pelayanan_det").append($("<option />").val("").text("--- PILIH ---")).selectpicker('refresh');
            let sid;
            res.map((item) => {
                let selected = item.urut_detail_pelayanan == data.urut_detail_pelayanan ? 'selected' : false;
                let ans = ('00'+item.urut_detail_pelayanan).substring(item.urut_detail_pelayanan.length);
                sid = `${selectedJenisPelayanan}${ans}`;
                $("#id_jns_pelayanan_det").append(
                    $("<option />").val(sid).text(`${item.nm_pelayanan_detail}`).attr('selected', selected)
                )
            })
            
            $("#id_jns_pelayanan_det").selectpicker('refresh');
            data && $('#id_jns_pelayanan_det').trigger('change'); 

        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }

    let dokumens;
    const handleChangeDetail = () => {
        let urut_dokumen = [];
        let id = $('#id_jns_pelayanan_det').find(":selected").val();
        id_jns_pelayanan_det = id;

        $('#text-id_jns_pelayanan_det').val(id);
        $('#urut_dokumen').val('')
        
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {
                id: id,
                _token: '{{ csrf_token() }}',
            },
            url: "{{url('superadmin/getNoUrutDokumen')}}"
        })
        .done(function(res) {
            $("#urut_dokumen").empty();
            let urutan = 0;
            res.map((item) => {
                let selected = item.urut_dokumen == data.urut_dokumen ? 'selected' : false;
                
                if(!urut_dokumen.includes(item.urut_dokumen)) {
                    $("#urut_dokumen").append(
                        $("<option />").val(item.urut_dokumen).text(`${item.urut_dokumen} ${item.lampiran_dokumen}`).attr('selected', selected)
                    )

                    urut_dokumen.push(item.urut_dokumen)
                }
            })
            dokumens = res;

            const maxUrut = res.length > 0 && res.reduce((max, data) => Number(data.urut_dokumen) >= Number(max.urut_dokumen) ? data : max)
            urutan = maxUrut ? maxUrut.urut_dokumen : urutan;
            urutan = Number(urutan) + 1;

            if(data && data.id_jns_pelayanan_det == id) {
                urutan = data.urut_dokumen
            }
            $("#urut_dokumen").append($("<option />").val(urutan).text("Buat urut dokumen baru")).selectpicker('refresh');
            
            $("#urut_dokumen").selectpicker('refresh');
            data && $('#urut_dokumen').trigger('change'); 
        })
        .error(function(res) {
            swal("Oops", "Gagal terkoneksi dengan server!", "error");
        });
    }

    const handleChangeUrut = () => {
        let selected = $('#urut_dokumen').find(":selected").val();
        let dokumen = dokumens.sort((a, b) => b.urut_sub_detail - a.urut_sub_detail).find((item) => {
           return item.urut_dokumen == selected
        });

        $('#lampiran_dokumen').val(dokumen ? dokumen.lampiran_dokumen : "")
        $('#urut_sub_detail').val(dokumen ? Number(dokumen.urut_sub_detail) + 1 : 0)

        if(data && dokumen && data.id_template_dok_pel == dokumen.id_template_dok_pel) {
            $('#urut_sub_detail').val(data.urut_sub_detail)
        }
    }
</script>
@endpush
