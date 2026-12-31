<?php
use App\Model\PembetulanBphtb;
?>

@if ($status == PembetulanBphtb::STATUS_BELUM_BUAT_KODEBAYAR)
<table class="table table-bordered table-striped table-hover">
    <tr>
        <th width="140">Status</th>
        <td>{!! $statusMessage !!}</td>
    </tr>
    <tr>
        <th width="140">Jumlah</th>
        <td id="jumlah_kurang_bayar">Rp. {{number_format($nilaiKurangBayar, 2, ',', '.')}}</td>
    </tr>
    <tr>
        <td colspan="2"><a href="{{ url($path.'/pembayaran/bphtb/pembetulan/kodebayar', [$id_nopd]) }}" class="btn btn-danger btn-block">Buat Kode Bayar</a></td>
    </tr>
</table>
@elseif($status == PembetulanBphtb::STATUS_SUDAH_BUAT_KODEBAYAR)
<table class="table table-bordered table-striped table-hover">
    <tr>
        <th width="140">Status</th>
        <td>{{ $statusMessage }}</td>
    </tr>
    <tr>
        <th width="140">Jumlah</th>
        <td id="jumlah_kurang_bayar">Rp. {{number_format($nilaiKurangBayar, 2, ',', '.')}}</td>
    </tr>
    <tr>
        <td colspan="2">
            <a href="{{ url($path.'/pembayaran/bphtb/pembetulan/invoice', [$id_nopd]) }}" target="_blank" class="btn btn-warning btn-block">Lihat Kode Bayar</a>
            <a parameter="{{ json_encode(['id_nopd' => $id_nopd ]) }}" x-href="{{ url($path.'/pembayaran/bphtb/pembetulan/cekpembayaran', [$id_nopd]) }}" x-url="{{url($path.'/pelayanan/bphtb/pembetulan/get-detail', [$id_nopd])}}" onclick="ajaxButton(this); return false" class="btn btn-info btn-block">Cek Pembayaran</a>
        </td>
    </tr>
</table>
@elseif($status == PembetulanBphtb::STATUS_SUDAH_BAYAR)
<table class="table table-bordered table-striped table-hover">
    <tr>
        <th width="140">Status</th>
        <td>{{ $statusMessage }}</td>
    </tr>
    <tr>
        <th width="140">Jumlah</th>
        <td id="jumlah_kurang_bayar">Rp. {{number_format($nilaiKurangBayar, 2, ',', '.')}}</td>
    </tr>
    <tr>
        <td colspan="2">
            <a href="{{ url($path.'/pelayanan/bphtb/pembetulan/upload-berkas', [$id_nopd]) }}" target="_blank" class="btn btn-warning btn-block">Kirim Berkas</a>
        </td>
    </tr>
</table>
@elseif($status == PembetulanBphtb::STATUS_KIRIM_BERKAS)
<table class="table table-bordered table-striped table-hover">
    <tr>
        <th width="140">Status</th>
        <td>{{ $statusMessage }}</td>
    </tr>
</table>
@elseif($status == PembetulanBphtb::STATUS_SELESAI)
<table class="table table-bordered table-striped table-hover">
    <tr>
        <th width="140">Status</th>
        <td>{{ $statusMessage }}</td>
    </tr>
    <tr>
        <td colspan="2">
            <a href="{{ url($path.'/pelayanan/bphtb/pembetulan/cetak-sspd', [$id_nopd]) }}" target="_blank" class="btn btn-success btn-block">Cetak SSPD Terverifikasi</a>
        </td>
    </tr>
</table>
@endif
