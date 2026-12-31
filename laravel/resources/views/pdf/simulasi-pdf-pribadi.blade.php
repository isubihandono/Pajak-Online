<?php
    use App\Helpers\MyHelper;
?>
<html>
    <head>
        <style>
            body {
                font-family: 'DejaVuSans';
            }

            p {
                font-size: 11px;
            }

            small {
                font-size: 9px;
            }

            h4 {
                font-size: 14px;
            }

            h5 {
                font-size: 13px;
            }

            .f-normal {
                font-weight: normal;
                font-size: 14px;
            }

            .f-small {
                font-weight: normal;
                font-size: 11px;
            }

            .f-bold {
                font-weight: bold;
            }

            .t-left {
                text-align: left !important;
            }

            .t-right {
                text-align: right !important;
            }

            .t-center {
                text-align: center !important;
            }

            @page {
                header: page-header;
                footer: page-footer;
                sheet-size: 216mm 356mm;
                margin-top: 0.5cm;
                margin-bottom: 0.5cm;
                margin-left: 0.5cm;
                margin-right: 0.5cm;
            }

            table {
                width: 100%;
                max-width: 100%;
                border-collapse: collapse;
                padding: 10px;
            }

            table th,
            td {
                border: 0.5px solid black;
                font-size: 12px;
                padding: 2px;
            }

            table.noborder th,
            table.noborder td {
                border: none !important;
            }

        </style>
    </head>
    <body>
        {{-- <htmlpageheader name="page-header"> --}}
            <div style="border: 1px solid black;padding:5px;background-color:black;" class="t-center">
                <span style="font-size:10px;color:white;font-style: italic;">
                    Simulasi perhitungan Reklame ini bukan bentuk permohonan pendaftaran izin. 
                </span>
            </div>
            <div style="border: 1px solid black;">
                <table class="noborder">
                    <tr>
                        <td> <img class="img-letter" src="{{ public_path('images/jakarta.png') }}" style="width: 70px;"
                                class="img-responsive"> </td>
                        <td class="t-center">
                            <h4>PEMERINTAH PROVINSI DAERAH KHUSUS IBUKOTA JAKARTA<br>
                                BADAN PENDAPATAN DAERAH</h4>
                                 <h4>UNIT PELAYANAN PEMUNGUTAN PAJAK DAERAH {{$dataBiro->sudin}}</h4>
                                 {{$dataBiro->alamat}}
                                 
                        </td>
                    </tr>
                </table>
            </div>
        {{-- </htmlpageheader> --}}
        {{-- <h6 class="t-center" style="font-size: 15px; padding-top: -10px;">Nomor
            {{ $data->id_pelayanan == '25' ? 'POREKLAME'.$no_poreklame->id : ($data->nomorskpdlama) }} </h6> --}}
        <div style="border: 1px solid black;padding-left:15px;padding-right:15px;">
            <div style="margin-top:1px;padding-bottom:1px;">
                {{-- <div class="row t-center" style="float:right;border: 1px solid black;width:200px"> --}}
                    {{-- <div class="t-right" style="width:100px;"> --}}
                        {{-- <span style="font-size:9px;font-weight:bold;">POREKLAME{{ $no_poreklame->id }}</span> --}}
                    {{-- </div> --}}
                {{-- </div> --}}
            </div>
<br>
            <h4 class="t-center" style="padding-top:0px !important;margin-top:0px !important;">SIMULASI NOTA PERHITUNGAN PAJAK REKLAME</h4>
            <h5 class="t-center" style="padding-top: -20px;"> PAJAK REKLAME</h5>
            {{-- <div style="margin-bottom:15px !important;">
                <table class="noborder" style="float:left;">
                    <tr >
                        @foreach ($dataSimulasiReklame as $datasimulasi)
                        
                  
                        <td  class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                            {{ $datasimulasi->jenispenyelenggara == 'biro' ? '✔️' : '' }}</td>
                        <td class="t-left f-small" style="text-align: left; font-size:10px;">Biro</td>
                        <td class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                            {{ $datasimulasi->jenispenyelenggara == 'sendiri' ? '✔️' : '' }}</td>
                            <td style="text-align: left; font-size:10px;">Pribadi</td>
                        <td class="t-left f-small" style="width: 250px; height: 15px;"></td>

                        <td class="t-left f-small" style="display: none;">
                           </td>
                            <td style="text-align: left; font-size:10px; display: none;"></td>
                        <td class="t-left f-small" style="width: 250px; height: 15px;"></td>
                            @endforeach
                    </tr>
                </table>
            </div> --}}
            {{-- <div style="padding-top: px;"></div> --}}
           
        </div>
       
          
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">A. DATA PRIBADI (PERORANGAN)</span>
            <figure class="table" style="width:98.61%;">
                <table class="noborder">
                    
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="width:20%;">Nomor Simulasi </td>
                            <td class="t-left f-small" style="width:1.5%;">:</td>
                            <td class="t-left f-small" style="width:40%;">{{$dataBiro->code}}</td>
                            <td class="t-left f-small" style="width:-10%;">&nbsp;</td>
                            <td class="t-left f-small" style="width:18.5%;">Jenis Wajib Pajak</td>
                            <td class="t-left f-small" style="width:1.5%;">:</td>
                            @foreach ($dataSimulasiReklame as $datasimulasi)
                            <td class="t-left f-small"> {{ $datasimulasi->jenispenyelenggara == 'biro' ? 'Biro' : 'Pribadi' }}</td>

                           
                            @endforeach
                        </tr>
                        <tr>
                            <td class="t-left f-small">Tanggal Pendaftaran</td>
                            <td class="t-left f-small">:</td>
                            
                            {{-- <td class="t-left f-small">{{$tgldaftar}}</td> --}}
                            <td class="t-left f-small">  {{($tgldaftar)}}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">Masa Pajak </td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small" colspan="4"> {{ $dataBiro->masapajak }} Hari</td>
                        </tr>

                        <tr>
                            <td class="t-left f-small">Tanggal Jatuh Tempo</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{ $jatuhtempo}}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">Waktu Pemasangan</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small" colspan="4">{{ $awalpasang }}  s/d  {{ $akhirpasang }}</td>
                        </tr>


                    </tbody>
                </table>
            </figure>
        </div>
{{-- 
        
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">A. DATA BIRO</span>
            <figure class="table" style="width:98.61%;">
                <table class="noborder">
                    
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="width:20%;">1. Nama Wajib Pajak</td>
                            <td class="t-left f-small" style="width:1.5%;">:</td>
                            <td class="t-left f-small" style="width:40%;">{{ $dataBiro->nama }}</td>
                            <td class="t-left f-small" style="width:-10%;">&nbsp;</td>
                            <td class="t-left f-small" style="width:18.5%;">5. Alamat</td>
                            <td class="t-left f-small" style="width:1.5%;">:</td>
                            <td class="t-left f-small">{{ substr($dataBiro->alamat_pemilik, 0, 27).(strlen($dataBiro->alamat_pemilik) > 27 ? '...' : '') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small">2. NIK/NPWP</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{ $dataBiro->nik }} / </td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">6. Kelurahan</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small"> {{ $dataBiro->kelurahanpemasangan }}</td>
                        </tr>

                        <tr>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">{{ $dataBiro->npwp_pemilik }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">7. Kecamatan</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{ $dataBiro->kecamatanpemasangan }}</td>
                        </tr>

                        <tr>
                            <td class="t-left f-small">3. No Telepon/HP</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{ $dataBiro->telp_fax }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">8. Kota</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{ $dataBiro->kabkotpemasangan }}</td>
                        </tr>
                       
                    </tbody>
                </table>
            </figure>
        </div> --}}


      
        
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">B. OBJEK REKLAME</span>
           
            <figure class="table" style="width:98.61%;">
                <table class="noborder">
                    
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="width:20% !important;">1. Isi Reklame</td>
                            <td class="t-left f-small" style="width:1.5%;">:</td>
                            <td class="t-left f-small" style="width:40%;">
                                @if($dataBiro->is_rokok == '0' && $dataBiro->is_alkohol == '0') 
                                Lainnya
                            @elseif($dataBiro->is_rokok == '1' && $dataBiro->is_alkohol == '0') 
                                Rokok
                            @else
                                Alkohol
                            @endif</td>
                            <td class="t-left f-small" style="width:-10%;">&nbsp;</td>
                            <td class="t-left f-small" style="width:18.5%;"></td>
                            <td class="t-left f-small" style="width:1.5%;"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr>
                        <tr>
                            <td class="t-left f-small">2. Lokasi Pemasangan</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{$dataBiro->alamatpemasangan }} {{$dataBiro->nokavpasang}}  </td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-right f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr>
                    </tbody>
                </table>
            </figure>
            <figure class="table" style="width:98.61%;">
                <table class="noborder">
                    
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="color: white">2. Lokasi Pemasangan</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">Kelurahan</td>
                            <td class="t-left f-small">: {{$dataBiro->kelurahanpemasangan }}</td>
                            <td class="t-center f-small" style="width:15%;">Kota</td>
                            <td class="t-left f-small">: {{$dataBiro->kabkotpemasangan }}</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr>

                        <tr>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">Kecamatan </td>
                            <td class="t-left f-small">: {{$dataBiro->kecamatanpemasangan }}</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr>

                        <tr>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                           
                            <td class="t-left f-small">Keterangan Lokasi: </td>
                            <td class="t-left f-small">: {{$dataBiro->keterangan_objek }}</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr>
                        {{-- <tr>
                            <td class="t-left f-small">4. Email</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">-</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small"></td>
                        </tr> --}}
                    </tbody>
                </table>
            </figure>

           
                <table class="noborder">
                   
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="width:20% !important;">3. Koordinat Reklame</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">{{$dataBiro->latitude }}, {{$dataBiro->longitude }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>

                        <tr>
                            <td class="t-left f-small">4. Kelas Jalan</td>
                            <td class="t-left f-small" style="width:1% !important;">:</td>
                            <td class="t-left f-small">{{$dataBiro->namakelas }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small" style="border: 1px solid black;padding:5px;" colspan="3">{{$dataBiro->satuan }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small">5. Jenis Reklame</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small" >{{$dataBiro->namajenis }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>

                        
                    </tbody>
                </table>


                <table class="noborder">
                   
                    <tbody>
                        <tr>
                            <td  class="t-left f-small" style="width:20% !important;">6. Pengenal Usaha</td>
                           
                            
                            @foreach ($dataSimulasiReklame as $datasimulasi)
                        
                            <td class="t-left f-small" style="width:1.5% !important;">:</td>
                            <td class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                                {{ $datasimulasi->pengenal_hasil == 'Ya' ? '✔️' : '' }}</td>
                            <td class="t-left f-small" style="text-align: left;">Ya</td>
                            <td class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                                {{ $datasimulasi->pengenal_hasil == 'Tidak' ? '✔️' : '' }}</td>
                                <td style="text-align: left;">Tidak</td>
                            
                                @endforeach
                                <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>


                        
                    </tbody>
                </table>

                <table class="noborder">
                   
                    <tbody>
                        
                        <tr>
                            <td class="t-left f-small" style="width:20% !important;">7. Status Reklame</td>
                            <td class="t-left f-small" style="width:1% !important;">:</td>
                            @foreach ($dataSimulasiReklame as $datasimulasi)
                            <td class="t-left f-small"> {{ $datasimulasi->status !== null  ? '' : 'PERPANJANGAN' }}</td>

                           
                            @endforeach
                           
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        
                    </tbody>
                </table>


                <table class="noborder">
                   
                    <tbody>
                        <tr>
                            <td class="t-left f-small" style="width:20% !important;">8. Tata Letak</td>
                           
                            
                            @foreach ($dataSimulasiReklame as $datasimulasi)
                        
                            <td class="t-left f-small" style="width:1.5% !important;">:</td>
                            <td class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                                {{ $datasimulasi->kodeletakreklame == 'O' ? '✔️' : '' }}</td>
                            <td class="t-left f-small" style="width:18.5% !important;">Luar Ruangan</td>
                            <td class="t-left f-small" style="width: 20px; height: 15px; border: 1.5px solid black; text-align: center;">
                                {{ $datasimulasi->kodeletakreklame == 'I' ? '✔️' : '' }}</td>
                                <td style="text-align: left;">Dalam Ruangan </td>
                            
                                @endforeach
                                <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>


                        
                    </tbody>
                </table>

             
                <figure class="table" style="width:100%;">
                    <table class="noborder">
                       
                        <tbody>
                            <tr>
                                <?php
                                $muka = $dataBiro->luasreklame * $dataBiro->ketinggianreklame;
                                $luas = $dataBiro->luasreklame * $dataBiro->ketinggianreklame * $dataBiro->jmlpasang;
                                ?>
                                <td class="t-left f-small" style="width:20% !important;">9. Luas Reklame</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>
                            <tr>
                                <td class="t-left f-small">
                                    &nbsp; &nbsp; a) Jumlah Reklame
                                    
                                </td>
                                <td class="t-left f-small" style="width:1.5% !important;">: </td>
                                <td class="t-left f-small">{{$dataBiro->jmlpasang}} Buah </td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>
                        </tbody>
                    </table>
                </figure>
                <figure class="table" style="width:100%;">
                    <table class="noborder">
                       
                        <tbody>
                            <tr>
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                    &nbsp; &nbsp; b) Ukuran Reklame/titik
                                    
                                </td>
                                <td class="t-left f-small" style="width:15% !important;">:&nbsp;&nbsp;&nbsp;muka 1=&nbsp;&nbsp;&nbsp;PXL=</td>
                                <td class="t-left f-small" style="width:9% !important;"> {{ number_format($dataBiro->panjang1, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small" style="width:5% !important;">x</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->lebar1, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small">= </td>
                                <td class="t-left f-small">{{ number_format($dataBiro->panjang1 * $dataBiro->lebar1, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>

                            <tr>
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                   
                                    
                                </td>
                                <td class="t-left f-small" style="width:15% !important;">:&nbsp;&nbsp;&nbsp;muka 2=&nbsp;&nbsp;&nbsp;PXL=</td>
                                <td class="t-left f-small" style="width:9% !important;">{{ number_format($dataBiro->panjang2, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small" style="width:5% !important;">x</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->lebar2, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small">=</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->panjang2 * $dataBiro->lebar2, 2, ',', '.') }} m2  </td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>

                            <tr>
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                   
                                    
                                </td>
                                <td class="t-left f-small" style="width:15% !important;">:&nbsp;&nbsp;&nbsp;muka 3=&nbsp;&nbsp;&nbsp;PXL=</td>
                                <td class="t-left f-small" style="width:9% !important;">{{ number_format($dataBiro->panjang3, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small" style="width:5% !important;">x</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->lebar3, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small">=</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->panjang3 * $dataBiro->lebar3, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>

                            <tr>
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                   
                                    
                                </td>
                                <td class="t-left f-small" style="width:15% !important;">:&nbsp;&nbsp;&nbsp;muka 4=&nbsp;&nbsp;&nbsp;PXL=</td>
                                <td class="t-left f-small" style="width:9% !important;">{{ number_format($dataBiro->panjang4, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small" style="width:5% !important;">x</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->lebar4, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small">=</td>
                                <td class="t-left f-small">{{ number_format($dataBiro->panjang4 * $dataBiro->lebar4, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>  

                            <tr>
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                    <?php
                            $ttlluas = $dataBiro->panjang1 * $dataBiro->lebar1 + $dataBiro->panjang2 * $dataBiro->lebar2 + $dataBiro->panjang3 * $dataBiro->lebar3 + $dataBiro->panjang4 * $dataBiro->lebar4;
                            ?>
                                    
                                </td>
                                <td class="t-left f-small" style="width:15% !important;"></td>
                                <td class="t-left f-small" style="width:9% !important;"></td>
                                <td class="t-left f-small" style="width:5% !important;"></td>
                                <td class="t-left f-small">Ukuran Reklame/titik</td>
                                <td class="t-left f-small">=</td>
                                <td class="t-left f-small">{{ number_format($ttlluas, 2, '.', '.') }} m2</td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr>  
                             

                        </tbody>
                    </table>
                </figure>
                <figure class="table" style="width:100%;">
                    <table class="noborder">
                       
                        <tbody>

                            <tr>

                           
                                <td class="t-left f-small" style="width:20% !important;">
                                    
                                    &nbsp; &nbsp; c) Total
                                    
                                </td>
                                <td class="t-left f-small" style="width:21% !important;">:&nbsp; &nbsp;{{$dataBiro->jmlpasang}} Buah </td>
                                <td class="t-left f-small" style="width:19  % !important;">x</td>
                                <td class="t-left f-small">{{ number_format($muka, 2, ',', '.') }} m2</td>
                                <td class="t-left f-small" > =   </td>
                                <td class="t-left f-small" style="border: 1px solid black;" >&nbsp; &nbsp;{{ number_format($luas, 2, ',', '.') }} </td>
                                <td class="t-left f-small">m2</td>
                                <td class="t-left f-small"></td>
                                <td class="t-left f-small"></td>
                            </tr>
                            {{-- <tr>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">:</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">Ukuran Reklame/titik</td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr> --}}
                            {{-- <tr>
                                <td class="t-left f-small">
                                    
                                        &nbsp;
                                    
                                </td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small" colspan="3">Total</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr> --}}
                            {{-- <tr>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                                <td class="t-left f-small">&nbsp;</td>
                            </tr> --}}
                        </tbody>
                    </table>
                </figure>
           
            
       


        <figure class="table">
            <table class="noborder">
                <tbody>
                    <tr>
                        <td class="t-left f-small">10. Jangka Waktu </td>
                        <td class="t-left f-small" style="width:1% !important;">: </td>
                        <td class="t-left f-small"> &nbsp;{{$dataBiro->masapajak }} Hari</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="t-left f-small">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Penyelenggara </td>
                        <td class="t-left f-small" style="width:1% !important;"> </td>
                        <td class="t-left f-small"> </td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="t-left f-small" style="width:20% !important;">11. Ketinggian Reklame</td>
                        <td class="t-left f-small">:</td>
                        <td class="t-left f-small">:{{$dataBiro->tinggi }} m</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                        <td class="t-left f-small">&nbsp;</td>
                    </tr>
                   </tbody>
            </table>
        </figure>

    </div>
        <div style="border: 1px solid black;padding:5px;">
            <span style="font-size:12px; font-weight:bold;">C. PERHITUNGAN NILAI SEWA REKLAME (NSR)</span>
            <figure class="table" style="width:98.61%;">
                <table class="noborder ck-table-resized">

                  


                    <?php
                    $kontrak = $dataBiro->kontrak;
                    $nsr_akhir = $dataBiro->nsr_akhir;
                    $is_alkohol = $dataBiro->is_alkohol;
                    $is_rokok = $dataBiro->is_rokok;
                    $pajakketinggian = $dataBiro->pajakketinggian;
                    $letak = $dataBiro->kodeletakreklame;
                    $pengenal = $dataBiro->pengenal_hasil;
                    $jml_luas = $dataBiro->luasreklame;
                    $jml_tinggi = $dataBiro->ketinggianreklame;
                    $pajak_ketinggian = $dataBiro->pajakketinggian;

                    ?>
                    <?php
                    if($kontrak > $nsr_akhir){
                    $nilai_nsr = $kontrak;
                    }else{
                    $nilai_nsr = $nsr_akhir;
                    }
                    ?>

                    
                    <?php 
                    if($is_alkohol ==='1' && $is_rokok ==='0'){
                    $nilai_alkohol = $nilai_nsr * 0.25;
                }elseif($is_alkohol ==='0' && $is_rokok ==='1'){
                    $nilai_alkohol = $nilai_nsr * 0.25;
            }else{
                    $nilai_alkohol = '0';
            }
                ?>
                    

                    <?php
                    if($letak === "O" ){
                        $ruangan = "Reklame Luar Ruangan";
                        $persen_ruangan = "100%";                   
                    }else{
                        $ruangan = "Reklame Dalam Ruangan";
                        $persen_ruangan = "50   %";
                    }
                    ?>

                   

                    <?php
                    $nsr_pergub = $nilai_nsr + $pajakketinggian + $nilai_alkohol + $pajak_ketinggian;
                    ?>
                    
                    <?php
                    if($letak === "O" ){
                        $pajak_ruangan = $nsr_pergub * 1;

                    }else{
                        $pajak_ruangan = $nsr_pergub * 0.50;
                    }
                    ?>

                    <?php
                    if($pengenal === "Tidak" ){
                        $pengenal_keterangan = "Non-Pengenal Usaha";
                        $hitung_nsr_pengenaan = $nsr_pergub * 0.9;                   
                    }else{
                        $pengenal_keterangan = "Pengenal Usaha";
                        $hitung_nsr_pengenaan = $nsr_pergub * 0.9;
                    }
                    ?>

                    <?php $pajak_terutang = $hitung_nsr_pengenaan * 0.25;
                    $intensif_minus = $pajak_terutang + 0;
                    ?>

                        <?php $total_luas = $jml_luas * $jml_tinggi;
                        ?>

                    <tbody>
                        <tr>
                            <td class="t-left f-small">1. NSR</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp; &nbsp;a) Nilai Kontrak Reklame</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small" style="border: 1px solid black;">Rp</td>
                           
                           
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($nilai_nsr, 2, ',', '.') }}</td>
                           
                          
                            
                            
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">
                                &nbsp; &nbsp; &nbsp;b) Perhitungan NSR berdasarkan Pergub
                               
                            </td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">Rp</td>
                            
                            <td class="t-right f-small">{{ number_format($nilai_nsr, 2, ',', '.') }}</td>
                            

                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp; &nbsp; &nbsp; 1) (+) 25% NSR minuman beralkohol</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                          
                            <td class="t-left f-small" style="width:6%">Rp</td>
                            
                            <td class="t-right f-small">{{ number_format($nilai_alkohol, 2, ',', '.') }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp; &nbsp; &nbsp; 2) (+) 20% NSR penambahan ketinggian</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">Rp</td>
                            <td class="t-right f-small">{{ number_format($dataBiro->pajakketinggian, 2, ',', '.') }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small" colspan="3">NSR berdasarkan Pergub</td>
                            {{-- <td class="t-left f-small">&nbsp;</td> --}}
                            
                            {{-- <td class="t-left f-small">NSR berdasarkan Pergub</td> --}}
                            <td class="t-left f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;" >{{ number_format($nsr_pergub, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">2. NSR Penempatan Reklame</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp; a) {{$ruangan}}</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-right f-small">{{$persen_ruangan}}</td>
                            <td class="t-left f-small">&nbsp;X</td>
                            <td class="t-left f-small" >Rp.</td>
                            <td class="t-right f-small"> {{ number_format($nsr_pergub, 2, ',', '.') }}</td>
                            <td class="t-left f-small"></td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small" colspan="3">NSR Penempatan Reklame</td>
                            {{-- <td class="t-left f-small">&nbsp;</td> --}}
                            
                            {{-- <td class="t-left f-small"></td> --}}
                            <td class="t-left f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($pajak_ruangan, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">3. Insentif NSR</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp;a) &nbsp;{{$pengenal_keterangan}}</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" colspan="3">&nbsp; &nbsp; &nbsp; &nbsp; 1) Papan/Billboard/Reklame Kain</td>
                            <td class="t-left f-small">:</td>
                            <td class="t-right f-small">90%</td>
                            <td class="t-left f-small">&nbsp;x</td>
                            <td class="t-left f-small">Rp.</td>
                            <td class="t-right f-small">{{ number_format($nsr_pergub, 2, ',', '.') }}</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">&nbsp;</td>
                            <td class="t-left f-small">NSR Kena Pajak</td>
                            <td class="t-left f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($hitung_nsr_pengenaan, 2, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </figure>
        </div>


        <div style="border: 1px solid black;padding:15x;">
            <span style="font-size:12px; font-weight:bold;">D. PERHITUNGAN PAJAK REKLAME</span>
            <figure class="table">
                <table class="noborder" style="border: 1px solid black;">
                    
                    <tbody>
                        <tr>
                            <td class="t-left f-small" tyle="border: 1px solid black;">1. NSR Dasar Pengenaan Pajak</td>
                            <td class="t-right f-small" style=" width:4.2% !important; border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($hitung_nsr_pengenaan, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" style="border: 1px solid black;">2. Pajak Reklame terutang</td>
                            <td class="t-right f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($pajak_terutang, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small"style="border: 1px solid black;">3. &nbsp;(-) Insentif: Pembebasan/Pengurangan/Keringanan)*</td>
                            <td class="t-right f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format('0', 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" style="border: 1px solid black;">4. Pajak Reklame yang harus dibayar</td>
                            <td class="t-right f-small"style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($pajak_terutang, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" style="border: 1px solid black;">5. &nbsp;(-) Pajak yang sudah dibayar sebelumnya</td>
                            <td class="t-right f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format('0', 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" style="border: 1px solid black;">6. Pajak Reklame yang masih harus dibayar</td>
                            <td class="t-right f-small" style="border: 1px solid black;">Rp.</td>
                            <td class="t-right f-small" style="border: 1px solid black;">{{ number_format($pajak_terutang, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="t-left f-small" style="text-align: center" colspan="3">
                                <div class="t-center">
                                    <span style="font-size:10px;color:rgb(235, 49, 49);font-style: italic;">
                                       Pelayanan Pajak Reklame Badan Pendapatan Daerah Provinsi DKI Jakarta Tidak Dipungut Biaya
                                    </span>
                                </div>
                                {{-- <p style="text-align:center;">Pelayanan Pajak Reklame Badan Pendapatan Daerah Provinsi DKI Jakarta Tidak Dipungut Biaya</p> --}}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </figure>
        </div>
        
        <div style="border: 1px solid black;padding:5px;background-color:black;" class="t-center">
            <span style="font-size:10px;color:white;font-style: italic;">
             </span>
        </div>
        {{-- <pagebreak /> --}}
        

    </body>
</html>

