<table>
    <thead>
    <tr>
        <th>Nama WP</th>
        <th>Alamat WP</th>
        <th>Kode Daftar</th>
        <th>NOP</th>
        <th>Jenis Perolehan</th>
        <th>Alamat OP</th>
        <th>Nilai Transaksi</th>
        <th>Nilai BPHTB</th>
        <th>PPAT</th>
        <th>Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach($bphtbs as $bphtb)
        <tr>
            <td>{{ $bphtb->namawp }}</td>
            <td>{{ $bphtb->alamatwp }}</td>
            <td>{{ $bphtb->kodedaftar }}</td>
            <td>{{ $bphtb->nop }}</td>
            <td>{{ jenisperolehan($bphtb->jenisperolehanbphtbid) }}</td>
            <td>{{ $bphtb->alamatop }}</td>
            <td>{{ $bphtb->nilaipasar }}</td>
            <td>{{ $bphtb->nilaibphtb }}</td>
            @if(!empty($bphtb->ppat))
            <td>{{ $bphtb->namaPPAT->nama_bpn }}</td>
            @else
            <td></td>
            @endif
            <td>{{ $bphtb->statusBPHTB->keterangan }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
