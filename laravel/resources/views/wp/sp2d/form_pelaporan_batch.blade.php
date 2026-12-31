@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
  <div class="col-md-12 m-b-0">
    @php
    $title = DB::table('REF_JENIS_PAJAK_CT')->where('jns_pajak', $jns_pajak)->first();
    $title = $title->nama_pajak;
    @endphp
    <h1 class="font-24">SURAT PEMBERITAHUAN PAJAK DAERAH (SPTPD) - {{ $title }}</h1>
  </div>
</div>
@endsection

@section('content')
@include('common.status')
<div class="row clearfix">
  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
    <div class="card">
      <div class="body">
        <h3 style="text-align: center; font-size: 25px; padding-bottom: 50px;">PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
          BADAN PENDAPATAN DAERAH <br>
          <span style="font-size: 19px; margin-top: 10px; display: inline-block;">Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110</span>
        </h3>
        <hr>
        @include('common.errors')
        <form action=<?= url("/wp/{$slug}/add_pelaporan_batch") ?> method="post" enctype="multipart/form-data" id="form-pelaporan">
          @csrf
          <table class="table table-bordered table-striped table-hover" id="table-list" width="100%">
            <thead>
              <th width="5%"></th>
              <th width="30%">Objek</th>
              <th width="10%">NPWPD</th>
              <th width="15%">Tahun Pajak</th>
              <th width="15%">Masa Pajak</th>
              <th width="20%">Klasifikasi Usaha</th>
              <th width="5%"></th>
            </thead>
            <tbody>
              @foreach($list as $l)
              <tr id="row{{$l->id}}">
                <td class="dt-control" style="vertical-align:middle">
                  <p style="display: none;">{{$l->id}}</p>
                </td>
                <td>
                  <span class="font-12" title="NOPD">[{!! $l->nopd !!}]</span>
                  <br>
                  <span class="font-12 font-bold" title="Nama Objek Pajak">{!! !empty($l->refSP2D) ? $l->refSP2D->nama_op : $l->nama_op  !!}</span>
                  <br>
                  <span class="text-light font-10" title="Alamat Objek">{!! !empty($l->refSP2D) ? $l->refSP2D->alamat_op : $l->alamat_op !!}</span>
                  <input type="hidden" name="idsptpd[{{$l->id}}]" id="idsptpd{{$l->id}}" value="{!! $l->idsptpd !!}">
                  <input type="hidden" name="nop[{{$l->id}}]" id="nop{{$l->id}}" value="{!! $l->nopd !!}">
                  <input type="hidden" name="tahunpajak[{{$l->id}}]" id="tahunpajak{{$l->id}}" value="{!! $l->tahunpajak !!}">
                  <input type="hidden" name="masapajak[{{$l->id}}]" id="masapajak{{$l->id}}" value="{!! $l->masapajak !!}">
                  <input type="checkbox" name="agree[{{$l->id}}]" class="filled-in" id="agree{{$l->id}}" checked>
                </td>
                <td class="font-12">{!! $l->npwpd !!}</td>
                <td class="font-12">{!! $l->tahunpajak !!}</td>
                <td class="font-12">{!! $bulan[$l->masapajak] !!}</td>
                <td class="font-12">{!! !empty($l->refSP2D) ? $l->refSP2D->klasifikasi : $l->klasifikasi !!}</td>
                <td class="text-center">
                  <a href="javascript:;" title="Hapus Item" onclick="del(`{{$l->id}}`)" style="cursor:pointer"><i class="fa fa-times text-danger"></i></a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
          <hr>
          <a href="/wp/{{$slug}}" class="btn btn-lg bg-red waves-effect">Kembali</a>
          <input id="submit" type="submit" class="btn btn-lg bg-blue waves-effect pull-right" value="KIRIM SPTPD">
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Loader Modal -->
<div class="modal fade" id="modal-loader" role="dialog">
  <div class="modal-dialog modal-sm" role="document" style="padding-top: 15%;">
    <div class="modal-content">
      <div class="modal-body text-center">
        <img src="{{asset('images/loader.gif')}}"><br>
        Mohon Menunggu.. <br>
        Sedang Mengunggah Dokumen dan Menyimpan Data..
      </div>
    </div>
  </div>
</div>
@endsection

@push('style')
<style type="text/css">
  h3 {
    text-align: center;
    font-size: 25px;
    padding-bottom: 50px;
  }

  h5 {
    font-size: 30px;
  }

  .only-number {
    text-align: right !important;
  }
</style>
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
<link href="{{ asset('template/adminbsb/plugins/jquery-datatable/skin/bootstrap/css/dataTables.bootstrap.css') }}" rel="stylesheet">
<link href="https://cdn.datatables.net/2.0.2/css/dataTables.dataTables.css" rel="stylesheet">

@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/jquery.dataTables.js"></script>
<script src="{{ asset('template/adminbsb') }}/plugins/jquery-datatable/skin/bootstrap/js/dataTables.bootstrap.js"></script>
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>

<script type="text/javascript">
  $(function() {
    $('.form-line').removeClass('focused');
    const table_list = $('#table-list').DataTable({
      dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
      responsive: true,
      destroy: true,
      searching:false,
      paging: false,
      colReorder: true,
      "language": {
        "lengthMenu": "Menampilkan _MENU_ Per Halaman",
        "zeroRecords": "Tidak ada data",
        "info": "Menampilkan total _TOTAL_ data",
        "infoEmpty": "Tidak ada data",
        "search": "Pencarian:",
        "paginate": {
          "previous": "Halaman Sebelumnya",
          "next": "Halaman Selanjutnya",
        },
        "processing": '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
      },
      'columnDefs': [{
        'targets': '_all',
        'visible': true,
        'searchable': true,
        'orderable': false,
      }, ],
    });

    table_list.on('click', 'td.dt-control', function(e) {
      const tr = e.target.closest('tr');
      const row = table_list.row(tr);
      const id = row.data()[0].match(/\d+/)?.[0];
      const isset = $(`.det${id}`).data('set');

      if (typeof isset === "undefined") {
        if (row.child.isShown()) {
          row.child.hide();
        } else {
          row.child(format(row.data())).show();
        }
      } else {
        $(`.det${id}`).toggle();
        $(`.det${id}`).parent('td').parent('tr').toggle();
      }
    });


    function format(d) {
      const pembayaran = "{{$sect1}}";
      const kalkulasi = "{{$sect2}}";
      const pendukung = "{{$sect3}}";
      const row_id = d[0].match(/\d+/)?.[0];

      const b = JSON.parse(pembayaran.replace(/&quot;/g, '"'));
      const k = JSON.parse(kalkulasi.replace(/&quot;/g, '"'));
      const g = JSON.parse(pendukung.replace(/&quot;/g, '"'));

      jumlah_pajak_telah_dibayar(row_id);

      let sect_pembayaran = "";
      let sect_kalkulasi = "";
      let sect_pendukung = "";

      for (let idb in b) {
        sect_pembayaran += `
        <div class="row clearfix">
          <label class="form-label font-12">${b[idb]} </label><br>
          <input style="height: 25px; font-size: 12px;" class="form-control currency data-pembayaran" data-dpid="${row_id}" name="datapembayaran[${row_id}][${idb}][omset]" type="text" value="0">
        </div>
        <br>`
      }

      for (let idk in k) {
        sect_kalkulasi += `
        <div class="row clearfix" style="margin-left:0px">
          <label class="form-label font-12">${k[idk]} </label><br>
          <input style="height: 25px; font-size: 12px;" id="${idk}${row_id}" name="${idk}[${row_id}]" value="0" class="form-control currency" readonly>
        </div>
        <br>`
      }

      for (let idg in g) {
        sect_pendukung += `
        <div class="row clearfix" style="margin-left:0px">
        <label class="form-label font-12">${g[idg].lampiran_dokumen} </label><br>
          <img src="{{ asset('images/no-image.jpg') }}" class="img-responsive thumbnail" id="display-image-dokumen-pendukung${g[idg].id_template_dok_pel}${row_id}" style="max-width: 80%; max-height: 50px; cursor: pointer;" onclick="upload_dokumen_pendukung('${g[idg].id_template_dok_pel}', '${row_id}');">
          <input type="file" name="imagedokumenpendukung[${row_id}][${g[idg].id_template_dok_pel}]" id="imagedokumenpendukung${g[idg].id_template_dok_pel}${row_id}" style="display: none;" accept="image/*;capture=camera" />
        </div>
        <br>`
      }

      return (
        `<div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 det${row_id}" data-set="y">
          ${sect_pembayaran}
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 det${row_id}" data-set="y" style="border-left: 1px solid #eee; border-right: 1px solid #eee;">
          ${sect_kalkulasi}
        </div>
        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 det${row_id}" data-set="y">
          ${sect_pendukung}
        </div>`
      );
    }

  });

  function del(id) {
    $('#row' + id).remove();
    $('.det' + id).remove();
    $('.det' + id).parent('td').parent('tr').remove();
  }

  $(document).on("keyup", ".data-pembayaran", function() {
    $('.currency').inputmask('decimal', {
      'alias': 'numeric',
      'groupSeparator': '.',
      'autoGroup': true,
      'digits': 0,
      'radixPoint': ",",
      'digitsOptional': false,
      'allowMinus': false
    });

    const dpid = $(this).data('dpid')
    let sum = 0;

    $(`.data-pembayaran[data-dpid='${dpid}']`).each(function() {
      sum += clean_number($(this).val());
    });

    $(`#dasarpengenaanpajak${dpid}`).val(clean_number(sum));
    tarifpajak = $(`#tarifpajak${dpid}`).val();
    $(`#pajakterutang${dpid}`).val(sum / 100 * tarifpajak);

    perhitungan_pajak(dpid);
  });

  $('#form-pelaporan').validate({
    highlight: function(input) {
      console.log(input);
      $(input).parents('.form-line').addClass('error');
    },
    unhighlight: function(input) {
      $(input).parents('.form-line').removeClass('error');
    },
    errorPlacement: function(error, element) {
      $(element).parents('.input-group').append(error);
      $(element).parents('.form-group').append(error);
    },
    invalidHandler: function(event, validator) {
      swal("Perhatian", "Kolom bertanda (*) harus diisi!\ndan Anda harus menyetujui Syarat dan Ketentuan untuk melanjutkan!", "error");
    },
    submitHandler: function(form) {
      if ($("#agree")[0].checked == false) {
        swal("Perhatian", "Anda Harus Menyetujui Untuk Melanjutkan", "error");
      } else {
        var tarifPajak = $("#tarifpajak").val();
        if (tarifPajak == 0) {
          swal("Perhatian", "Pelaporan belum bisa dilakukan melalui sistem, silahkan menghubungi UPPPD Terdekat", "error");
        } else {
          $('#modal-loader').modal({
            backdrop: 'static',
            keyboard: false
          });
          form.submit();
        }
      }
    }
  });

  $(document).on("keyup", "#jumlahpajakyangtelahdibayar", function() {
    perhitungan_pajak();
  })

  $(document).on("keyup", "#sanksiadministrasi", function() {
    perhitungan_pajak();
  })

  function perhitungan_pajak(id) {
    var pajakTerutang = clean_number($(`#pajakterutang${id}`).val());
    var jumlahPajakYangTelahDibayar = clean_number($(`#jumlahpajakyangtelahdibayar${id}`).val());
    var sanksiAdministrasi = clean_number($(`#sanksiadministrasi${id}`).val());
    var kurangBayar = (pajakTerutang + sanksiAdministrasi) - jumlahPajakYangTelahDibayar;
    var lebihBayar = jumlahPajakYangTelahDibayar - (pajakTerutang + sanksiAdministrasi);
    $(`#pajakkurangbayar${id}`).val(Math.max(0, kurangBayar));
    $(`#pajaklebihbayar${id}`).val(Math.max(0, lebihBayar));
    $(`#pajakyangharusdibayar${id}`).val(Math.max(0, kurangBayar));
  }

  function clean_number(numb) {
    var x = parseInt(String(numb).replace(/\./gi, ''));
    if (x > 0) {
      return x;
    } else {
      return 0;
    }
  }


  function check_masa_pajak(object) {
    var nop = '1051705010052';
    var month = $('#masa-pajak-pelaporan').val();
    var year = $('#tahun-pajak-pelaporan').val();
    var now = Date.now();

    jumlah_pajak_telah_dibayar();
    perhitungan_pajak();

    $.ajax({
        url: '/wp/{{$slug}}/' + nop + '/' + month + '/' + year + '/validate_masa_pajak}}',
        type: 'GET',
        dataType: 'json',
      })
      .done(function(data) {
        if (data.laporanPetugas > 0) {
          swal("Perhatian", "Pelaporan untuk Masa dan Tahun Pajak ini sudah dilaporkan oleh Petugas! silahkan hubungi petugas untuk informasi lebih lanjut!", "warning");
        } else if (data.laporan > 0) {
          swal("Perhatian", "Pelaporan untuk Masa dan Tahun Pajak ini sudah anda laporkan!", "warning");
        }
      })
      .fail(function(data) {});

    var result = new Date(year, month, '01');

    if (month == 0) {
      $("#jumlahpajakyangtelahdibayar").val(0)
    }

    if (result >= now) {
      $(object).val('').selectpicker('refresh');
      swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
    }
  }

  $('#masa-pajak-pelaporan').on('change', function() {
    check_masa_pajak(this);
  });

  $('#tahun-pajak-pelaporan').on('change', function() {
    check_masa_pajak(this);
  });

  function upload_dokumen_pendukung(id, rowid) {

    $("#imagedokumenpendukung" + id + rowid).trigger("click");
    $("#imagedokumenpendukung" + id + rowid).change(function() {
      readURL(this, id + rowid)
    })
  }

  function readURL(input, id) {

    if (input.files && input.files[0]) {
      var reader = new FileReader();
      reader.onload = function(e) {
        filename = $('#imagedokumenpendukung' + id).val();
        var parts = filename.split('.');
        var ext = parts[parts.length - 1];
        if (!isImage(ext)) {
          alert('file yang di input tidak betul.')
          $('#imagedokumenpendukung' + id).val('');
          $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/no-image.jpg')}}");
        } else {
          if (input.files[0].size > 3145728) {
            swal("Perhatian", "File yang di input tidak boleh lebih dari 3MB.", "error");
          } else {
            if (ext == 'xls' || ext == 'xlsx') {
              $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/excel.png')}}");
            } else if (ext == 'pdf') {
              $('#display-image-dokumen-pendukung' + id).attr('src', "{{asset('images/pdf.png')}}");
            } else {
              $('#display-image-dokumen-pendukung' + id).attr('src', e.target.result);
            }
            filename = $('#imagedokumenpendukung' + id).val();
            $('#filename-dokumen-pendukung' + id).html(filename);
          }
        }
      }
      reader.readAsDataURL(input.files[0]);
    }
  }

  function jumlah_pajak_telah_dibayar(id) {
    var nop = $(`#nop${id}`).val()
    var masapajak = $(`#masapajak${id}`).val()
    var tahunpajak = $(`#tahunpajak${id}`).val()
    $.ajax({
        url: '{{ url("/") }}' + '/wp/{{$slug}}/' + nop + '/' + masapajak + '/' + tahunpajak + '/jumlah_pajak_telah_dibayar/' + id,
        type: 'GET',
        dataType: 'json'
      })
      .done(function(data) {
        if (data.jumlahPajakDibayar['jumlahbayar'] > 0) {
          $(`#jumlahpajakyangtelahdibayar${id}`).val(data.jumlahPajakDibayar['jumlahbayar']);
          $(`#sanksiadministrasi${id}`).val(data.jumlahPajakDibayar['jumlahbunga']);
        } else {
          $(`#jumlahpajakyangtelahdibayar${id}`).val(0);
          $(`#sanksiadministrasi${id}`).val(0);
        }

        // Update nilai tarifpajak pada input
        $(`#tarifpajak${id}`).val(data.tarif); // Misalkan, disini dianggap data.tarif langsung persen

        perhitungan_pajak(id);
      })
      .fail(function(data) {})
  }

  function isNumberKey(evt) {
    var charCode = (evt.which) ? evt.which : evt.keyCode
    if (charCode > 31 && (charCode < 48 || charCode > 57))
      return false;

    return true;
  }

  function isImage(ext) {
    switch (ext.toLowerCase()) {
      case 'jpg':
      case 'jpeg':
      case 'png':
      case 'pdf':
      case 'xls':
      case 'xlsx':

        return true;
    }
    return false;
  }
</script>

@endpush
