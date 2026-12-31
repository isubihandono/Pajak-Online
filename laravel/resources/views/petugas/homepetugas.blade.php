@extends('layouts.homebsbpetugas')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 col-white m-b-10">
        <h1 class="font-24">Selamat Datang {{Auth::User()->nama}} di Pajak Online</h1>
    </div>
</div>
@endsection
@push('style')
<style>
    .vcenter {
        display: flex;
        align-items: center;
    }

    .px-3 {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    .text-header {
        margin-bottom: 1.2rem;
        min-height: 5rem;
    }

    .section-text {
        color: white !important;
        font-size: 2rem;
    }

    .container-box {
        padding: 10px;
        box-shadow: 0 2px 20px rgb(0 0 0 / 20%);
        border-radius: 4px;
        border: 1px solid white;
    }

    .bg-verifikasi {
        background-color: #445E93;
        color: white;
    }

    .bg-proses-input {
        background-color: #7EB2DD;
        color: white;
    }

    .bg-disposisi {
        background-color: #7492d0;
        color: white;
    }
    .bg-pesan {
        background-color: #87B6A7;
        color: white;
    }
</style>
@endpush

@section('content')
<!-- PESAN LAYANAN -->
<div class="section-text">
    Pesan Pelayanan
</div>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-pesan container-box">
            <div class="row vcenter">
                <div class="col-xs-2" style="font-size:3rem">
                    <i class="material-icons">question_answer</i>
                </div>
                <div class="col-xs-8 text-center" style="font-size: 2rem;font-weight:bold">
                    Unit anda memiliki {{ $pesan }} pesan layanan
                </div>
            </div>
        </div>
    </div>
</div>

<!-- TTE -->
<div class="section-text" style="margin-top: 2rem">
    Tanda Tangan Elektronik
</div>
<div class="row">

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-blue container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Surat yang anda buat
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $surat_buat->jml_surat }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-blue container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Surat yang harus anda paraf
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_late</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $surat_paraf->jml_paraf }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-blue container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Surat yang harus anda TTE
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_late</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $surat_tte->jml_tte }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-blue container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Surat yang sudah selesai
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $surat_selesai->jml_selesai }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- END TTE -->

<!-- EBPHTB -->

{{-- <div class="section-text" style="margin-top: 2rem">
    e-BPHTB
</div>
<div class="row">

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-green container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $bphtb1->ebphtb1 }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-green container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Dalam Proses Verifikasi SIM-BPHTB
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $bphtb2->ebphtb2 }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-green container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Menunggu TTE
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $bphtb3->ebphtb3 }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-light-green container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Selesai
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $bphtb4->ebphtb4 }}
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!-- END EBPHTB -->

<!-- SPTPD -->

{{-- <div class="section-text" style="margin-top: 2rem">
    e-SPTPD
</div>
<div class="row">

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD PBBKB Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $pbbkb->pbbkb }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD Hotel Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $hotel->hotel }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD Restoran Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $resto->resto }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD Hiburan Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $hiburan->hiburan }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD PPJ Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $ppj->ppj }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-teal container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    SPTPD Parkir Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $parkir->parkir }}
                </div>
            </div>
        </div>
    </div>
</div> --}}

<!-- END SPTPD -->

<!-- PELAYANAN KHUSUS -->

<div class="section-text" style="margin-top: 2rem">
    Pelayanan Khusus
</div>
<div class="row">

    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-indigo container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Perpanjangan Reklame Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $reklamepanjang->reklamepanjang }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-indigo container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Blokir KBM Butuh Approval
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $pkbblokir1->pkbblokir1 }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-indigo container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Blokir KBM yang harus diinput ke SIPKB
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">drafts</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $pkbblokir2->pkbblokir2 }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- END PELAYANAN KHUSUS -->


<!-- PELAYANAN UMUM -->

{{-- <div class="section-text" style="margin-top: 2rem">
    Pelayanan Umum
</div>
<!-- ROW1 -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBB harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBB_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hotel harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HOTEL_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <!-- REKLAME -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Reklame harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->REKLAME_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Restoran harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->RESTORAN_verifikasi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROW2 -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBB dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBB_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hotel dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HOTEL_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <!-- RESTORAN -->

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Reklame dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->REKLAME_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Restoran dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->RESTORAN_disposisi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROW3 -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBB yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBB_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hotel yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HOTEL_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <!-- RESTORAN -->

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Reklame yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->REKLAME_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Restoran yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->RESTORAN_proses_input }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROW4 -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hiburan harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HIBURAN_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBBKB harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBBKB_verifikasi }}
                </div>
            </div>
        </div>
    </div>


    <!-- PPJ -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Penerangan Jalan harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PPJ_verifikasi }}
                </div>
            </div>
        </div>
    </div>


    <!-- PARKIR -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Parkir harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PARKIR_verifikasi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ROW5 -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hiburan dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HIBURAN_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBBKB dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBBKB_disposisi }}
                </div>
            </div>
        </div>
    </div>


    <!-- PPJ -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Penerangan Jalan dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PPJ_disposisi }}
                </div>
            </div>
        </div>
    </div>


    <!-- PARKIR -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Parkir dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PARKIR_disposisi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PBBKB -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Hiburan yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->HIBURAN_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PBBKB yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PBBKB_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Penerangan Jalan yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PPJ_proses_input }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Parkir yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PARKIR_proses_input }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PAT -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PAT harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAT_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan BBNKB harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->BBNKB_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <!-- PKB -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PKB harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PKB_verifikasi }}
                </div>
            </div>
        </div>
    </div>

    <!-- PAP -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-verifikasi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Air Permukaan harus di verifikasi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">verified_user</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAP_verifikasi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DISPOSISI -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PAT dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAT_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan BBNKB dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->BBNKB_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <!-- PKB -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PKB dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PKB_disposisi }}
                </div>
            </div>
        </div>
    </div>

    <!-- PAP -->
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-disposisi container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Air Permukaan dalam proses disposisi
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">assignment_turned_in</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAP_disposisi }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- BBNKB -->
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PAT yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAT_proses_input }}
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan BBNKB yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->BBNKB_proses_input }}
                </div>
            </div>
        </div>
    </div>


    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan PKB yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PKB_proses_input }}
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12" style="margin-bottom: 1.5rem">
        <div class="container-fluid px-3 bg-proses-input container-box">
            <div class="row text-header">
                <div class="col-lg-12 text-center" style="font-weight: bold;">
                    Pelayanan Pajak Air Permukaan yang sedang dalam proses input
                </div>
            </div>
            <div class="row vcenter">
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6" style="font-size:3rem">
                    <i class="material-icons">input</i>
                </div>
                <div class="col-lg-9 text-center" style="font-size: 3rem;font-weight:bold">
                    {{ $umum->PAP_proses_input }}
                </div>
            </div>
        </div>
    </div>
</div>
<!-- END PELAYANAN UMUM --> --}}

@endsection
