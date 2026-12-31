<?php use App\Model\PembetulanBphtb; ?>

<div class="modal fade" id="bphtb-info-kurangbayar" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">DETAIL INFORMASI KURANG BAYAR </h4>
            </div>
            <div class="modal-body">
                <div id="loader-kurang-bayar" style="display: none;">
                    <img src="{{asset('images/loads.gif')}}">
                </div>
                <div id="content-kurang-bayar">
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script type="text/javascript">
    function ajaxButton(obj){
        $("#loader-kurang-bayar").show();

        const url = $(obj).attr('x-href');
        const data = JSON.parse($(obj).attr('parameter'));
        data._token = '{{ csrf_token() }}';

        $.ajax({
            type: "POST",
            dataType: 'json',
            data: data,
            url: url,
            success: function(response) {
                $("#loader-kurang-bayar").hide();
                if (response.valid) {
                    swal({
                        title: "Berhasil!",
                        text: response.message,
                        type: 'success',
                    }, function() {
                        $("#status-kurang-bayar-"+data.id_nopd).html("{{ PembetulanBphtb::statusPembetulan(PembetulanBphtb::STATUS_SUDAH_BAYAR) }}");
                        detail_kurang_bayar(obj);
                    });
                } else {
                    swal({
                        title: "Pembayaran Belum Diterima",
                        icon: 'error',
                        text: 'Mohon Cek Kembali Transaksi Pembayaran Anda',
                    });
                }

            },
            error: function(data) {
                $("#loader-kurang-bayar").hide();
            }
        });
    }

    function detail_kurang_bayar(obj) {
        console.log(obj);
        const url = $(obj).attr('x-url');
        $("#loader-kurang-bayar").show();
        $('#bphtb-info-kurangbayar').modal('show');
        $("#content-kurang-bayar").load(url, function(){
            $("#loader-kurang-bayar").hide();
        });
    }
</script>
@endpush
