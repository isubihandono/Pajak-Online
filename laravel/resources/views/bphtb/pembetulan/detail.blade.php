<td id="status-kurang-bayar-{{$bphtb->id_nopd}}">{{ $bphtb->kurang_bayar->status }}</td>
<td>{{-- $bphtb->id_nopd --}}&nbsp;&nbsp;&nbsp;<a href="javascript:void(0);" title="detail" onclick="detail_bphtb('{{ $bphtb->id_nopd }}');"><i class="glyphicon glyphicon-th-list"></i></a></td>
<td class="text-center">
    @if(isset($bphtb->id_nopd))
    <div class="loader{{$bphtb->id_nopd}}" style="display: none;">
        <img src="{{asset('images/loads.gif')}}">
    </div>
    @endif
    <a href="{{url($bphtb->kurang_bayar->path.'/pelayanan/cetak_sspd_bphtb?q='.$bphtb->id_nopd)}}" class="btn btn-success btn-block">Cetak SSPD terverifikasi</a>
    @if ($bphtb->kurang_bayar->isSelesai)
        <a href="{{ url($bphtb->kurang_bayar->path.'/pelayanan/bphtb/pembetulan/cetak-sspd', [$bphtb->id_nopd]) }}" target="_blank" class="btn btn-success btn-block">Cetak SSPD Pembetulan</a>
    @else
    <a href="javascript:void(0);" title="detail" x-url="{{url($bphtb->kurang_bayar->path.'/pelayanan/bphtb/pembetulan/get-detail', [$bphtb->id_nopd])}}" onclick="detail_kurang_bayar(this); return false;" class="btn btn-warning btn-block">SSPD Kurang bayar</a>
    @endif
</td>
