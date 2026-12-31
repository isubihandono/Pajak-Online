<div>
    <ul class="nav nav-tabs tab-nav-right col-blue" role="tablist" id="tab-detail-sspd">
        <li class="active"><a href="#sspd-pembetulan" data-toggle="tab" class="col-blue"><i class="far fa-list-alt"></i>&nbsp;&nbsp;SSPD Pembetulan</a></li>
        <li><a href="#sspd-normal" data-toggle="tab" class="col-blue">&nbsp;&nbsp;SSPD</a></li>
    </ul>
    <div class="tab-content">
        <div role="tabpanel" class="tab-pane active" id="sspd-normal">
            {{ $slot }}
        </div>
        <div role="tabpanel" class="tab-pane" id="sspd-pembetulan">
            <div>
                @include('bphtb.pembetulan.detail-bphtb')
            </div>
        </div>
    </div>
</div>

@push('script')
<script type="text/javascript">
function setDetailPembetulan(source){
        $("#tab-detail-sspd").hide();
        if (source.pembetulan){
            $("#tab-detail-sspd").show();
            $("#sspd-pembetulan").tab('show');
            $("#sspd-pembetulan").addClass('active');
            $("#sspd-normal").removeClass('active');
            const data = source.pembetulan;
            $('#lhppembetulan-nilaipasar').html(data.hrgtransaksi);
            $('#lhppembetulan-luastanah').html(data.luas_bumi);
            $('#lhppembetulan-luasbangunan').html(data.luasbangunan);
            $('#lhppembetulan-luastanah1').html(data.luas_bumi);
            $('#lhppembetulan-luasbangunan1').html(data.luasbangunan);
            $('#lhppembetulan-luastanahbersama1').html(data.luas_bumi_bersama);
            $('#lhppembetulan-luasbangunanbersama1').html(data.luasbangunanbersama);
            $('#lhppembetulan-njopbumim2').html(data.njopbumim2);
            $('#lhppembetulan-njopbangunan').html(data.njopbangunan);
            $('#lhppembetulan-njopbangunanbersamam2').html(data.njopbangunanbersamam2);
            $('#lhppembetulan-njopbumibersamam2').html(data.njopbumibersamam2);
            $('#lhppembetulan-njopbumi').html(data.njopbumi);
            $('#lhppembetulan-njopbangunanm2').html(data.njopbangunanm2);
            $('#lhppembetulan-njopbumibersama').html(data.njopbumibersama);
            $('#lhppembetulan-njopbangunanbersama').html(data.njopbangunanbersama);
            $('#lhppembetulan-njoptotal').html(data.njop_total);
            $('#lhppembetulan-aphb').html(data.aphb);
            $('#lhppembetulan-pembagi_aphb').html(data.pembagi_aphb);
            $('#lhppembetulan-nilai_aphb').html(data.nilai_aphb);
            $('#lhppembetulan-npop').html(data.npop);
            $('#lhppembetulan-npopkp').html(data.npopkp);
            $('#lhppembetulan-npoptkp').html(data.npoptkp);
            $('#lhppembetulan-bphtb_terutang').html(data.bphtb_terutang);
            $('#lhppembetulan-nilai_pengenaan').html(data.nilai_pengenaan_sspd);
            $('#lhppembetulan-persen_pengurangan').html(data.persen_pengurangan);
            $('#lhppembetulan-nilai_pengurangan').html(data.nilai_pengurangan);
            $('#lhppembetulan-nilaibphtb').html(data.bphtb_harus_dibayar_sspd);
            $('#lhppembetulan-nilaibphtb1').html(data.bphtb_harus_dibayar_sspd);
            $('#lhppembetulan-terbilangbphtb').html(data.terbilangbphtb);
            $('#lhppembetulan-dokumen').html(data.dokumen);
        } else {
            $('#sspd-normal').tab('show');
            $("#sspd-normal").addClass('active');
            $("#sspd-pembetulan").removeClass('active');
        }
    }
</script>
@endpush
