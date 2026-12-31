$(function() {
    console.log('hallo');
    console.log(url_base);

    var objek_pajak_table = $('#objek-pajak-table').DataTable({
        dom: '<"col-md-6"l><"col-md-6"f><"col-md-12"rt><"col-md-6"i><"col-md-6"p>',
        responsive: true,
        // serverSide: true,
        // processing: true,
        searching:false,
        paging: false,
        destroy:true,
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

        "aaSorting": [[ 0, "asc" ]],
        'columnDefs': [
            {
                'targets': [0, 8],
                'visible': true,
                'searchable': false,
                'orderable': false,
            },
        ],
        drawCallback: function (settings) {
            $('.perhitungan').on('keyup keypress blur change', function(e) {
                var idx = $(this).data('item');
                var pokok = $('#pokok-'+idx).val() == "" ? 0 : $('#pokok-'+idx).val();
                var denda = $('#denda-'+idx).val() == "" ? 0 : $('#denda-'+idx).val();
                var bunga = $('#bunga-'+idx).val() == "" ? 0 : $('#bunga-'+idx).val();
                var sanksi = $('#sanksi-'+idx).val() == "" ? 0 : $('#sanksi-'+idx).val();

                $('.jml-'+idx).html(parseFloat(parseFloat(pokok) + parseFloat(denda) + parseFloat(bunga) + parseFloat(sanksi)).toLocaleString('id'));
            });
        }
        // ajax: {
        //     url: "{{ url('get_dtempty') }}",
        //     dataType: "json",
        //     type: "POST",
        //     data: {
        //         _token: "{{ csrf_token() }}"
        //     }
        // },
        // columns: [{
        //         data: "no",
        //         searchable: false,
        //         orderable: false,
        //         render: function(data, type, row, meta) {
        //             return meta.row + meta.settings._iDisplayStart + 1;
        //         },
        //         title:'No'
        //     },
        //     {
        //         data: "no_ketetapan_lama",
        //         render: function(data, type, row, meta) {
        //             return (data == null || data == 0) ? '-' : data;
        //         },
        //         title:'Nama Objek'
        //     },
        //     {
        //         data: "no_ketetapan_baru",
        //         render: function(data, type, row, meta) {
        //             return (data == null || data == 0) ? '-' : data;
        //         },
        //         title:'NOPD'
        //     },
        //     {
        //         data: "masa_pajak",
        //         title:'Masa Pajak'
        //     },
        //     {
        //         data: "tahun_pajak",
        //         title:'Tahun Pajak'
        //     },
        //     {
        //         data: "pokok",
        //         title:'Pokok'
        //     },
        //     {
        //         data: "bunga",
        //         title:'Bunga'
        //     },
        //     {
        //         data: "denda",
        //         title:'Denda'
        //     },
        //     {
        //         data: "kenaikan",
        //         title:'Kenaikan'
        //     }
        // ]
    });

    $('.tahun-pajak').change(function() {
        var id_item = $(this).data('item');
        $('#masa-pajak-'+id_item).prop('required', true);
        $('#pokok-'+id_item).prop('required', true);
        $('#denda-'+id_item).prop('required', true);
        $('#bunga-'+id_item).prop('required', true);
        $('#kenaikan-'+id_item).prop('required', true);

        var year = this.value;
        var month = $('#masa-pajak-'+id_item).val();

        if ((month != "") && (year != "")) {
            var now = Date.now();
            var result = new Date(year, month - 1, '01');

            var currentMonth = new Date().getMonth() + 1
            var currentYear = new Date().getFullYear()

            if (year >= currentYear && month > currentMonth)  {
                $(this).val('0').trigger("change");
                $('#masa-pajak-'+id_item).val('0').trigger("change");
                $('#masa-pajak-'+id_item).prop('required', false);
                $('#pokok-'+id_item).prop('required', false);
                $('#denda-'+id_item).prop('required', false);
                $('#bunga-'+id_item).prop('required', false);
                $('#kenaikan-'+id_item).prop('required', false);
                swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
            }
        }
    });

    $('.masa-pajak').change(function() {
        var id_item = $(this).data('item');
        // console.log($(this).val());
        // console.log(id_item);
        // if ($(this).val() != "") {
        //     swal("Perhatian", "", "success");
        // }

        var month = this.value;
        var year = $('#tahun-pajak-'+id_item).val();

        if ((month != "") && (year != "")) {
            var now = Date.now();
            var result = new Date(year, month - 1, '01');

            var currentMonth = new Date().getMonth() + 1
            var currentYear = new Date().getFullYear()

            if (year >= currentYear && month > currentMonth)  {
                $(this).val('0').trigger("change");
                $('#tahun-pajak-'+id_item).val('0').trigger("change");
                $('#masa-pajak-'+id_item).prop('required', false);
                $('#pokok-'+id_item).prop('required', false);
                $('#denda-'+id_item).prop('required', false);
                $('#bunga-'+id_item).prop('required', false);
                $('#kenaikan-'+id_item).prop('required', false);
                swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
            }
        }
    })

});


function checkBank(id, deskripsi) {
    var token = $('#form-bulking-pembayaran input[name="_token"]').val();
    $.ajax({
        url: url_base + "/checkBank",
        data: {_token: token, id: id, deskripsi: deskripsi},
        type: 'POST',
        success: function(data) {
            $('#table-metode-pembayaran #bank').remove();
            $('#table-metode-pembayaran #caranya').remove();
            $('#table-metode-pembayaran #konfirmasi').remove();
            $('#table-metode-pembayaran .carabayarva').remove();
            $('#table-metode-pembayaran tr:last').after(data);
        },
        error: function(data) {
            console.log(data);
        }
    });
}

function checkCaranya(id) {
    var token = $('#form-bulking-pembayaran input[name="_token"]').val();
    $.ajax({
        url: url_base + "/checkCaranya",
        data: {_token: token, id: id},
        type: 'POST',
        success: function(data) {
            $('#table-metode-pembayaran #caranya').remove();
            $('#table-metode-pembayaran #konfirmasi').remove();
            $('#table-metode-pembayaran .carabayarva').remove();
            $('#table-metode-pembayaran tr:last').after(data);

            $('#table-metode-pembayaran #konfirmasi').remove();

            // $('#form-bulking-pembayaran tr:last').after('<tr>'+
            //                 '<th width="25%">File Batch Kode Bayar</th>'+
            //                 '<td id="file">'+
            //                     '<input type="file" name="filebatch" id="filebatch" required class="form-control">'+
            //                     '<br>'+
            //                     '<div class="generate-bulking-template">'+
            //                         'Silahkan download template disini <i class="fa fa-file-excel" style="cursor:pointer;" onclick="generateBulkingTemplate()"></i>, untuk di sertakan pada isian Batch Kode Bayar'+
            //                     '</div>'+
            //                 '</td>'+
            //             '</tr>');
        },
        error: function(data) {
            console.log(data);
        }
    });
}

function generateBulkingTemplate() {
    console.log('generate template bulking');
}

function removeItem(id)
{
    $('.item-objek-'+id).remove();
}
