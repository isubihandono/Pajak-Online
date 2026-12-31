<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php
  $year = date('Y');
  $blangko = "/blanxkon_" .$year. ".png";
?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Elektronik SPPT PBB - {{$data->nop}}</title>
<style type="text/css">
            body {
                font-family: sans-serif;
                font-weight: normal;
            }

            ul {
                list-style: none;
            }

            /* @page {
                sheet-size: 210mm 360mm;
            } */

            .table-body {
                font-size: 12px;
                #vertical-align: top;
				background-image:url({{ asset('images/') }}<?=$blangko?>);
       
				background-repeat:no-repeat;
            }

            .table-body tr td,
            .table-body tr th {
                border: 0px solid black;
                border-collapse: collapse;
            }

            .table-body .special {
                height: 150px;
            }

            .font {
                font-size: 12px;
                left: 8%
            }
        </style>
</head>

<body>
<table width="914" height="930" class="table-body">
	<tr><td width="906" height="58"></td>
	</tr>
	<tr>
	  <td height="76" valign="bottom"><table width="899" border="0">
        <tr>
          <td width="65">&nbsp;</td>
          <td width="525">&nbsp;</td>
          <td width="295">&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="26">&nbsp;</td>
          <td align="left" valign="middle">
          <br /> <br />{{$data->nop}}
          </td>
          <td>&nbsp;</td>
        </tr>
      </table></td>
  </tr>
	<tr>
    <td height="143"><table width="903" height="141" border="0">
        <tr>
          <td width="24" height="20">&nbsp;</td>
          <td width="422">&nbsp;</td>
          <td width="410">&nbsp;</td>
          <td width="17">&nbsp;</td>
        </tr>
        <tr>
          <td height="113">&nbsp;</td>
          <td valign="top"><p class="font">
                        {{$data->jalan_op}} <br>
                        Kel. {{$data->nama_kel}}, Kec. {{$data->nama_kec}} <br>
                        Kota. {{$data->nama_dati2}} Provinsi. {{$data->nama_propinsi}}
                    </p><br><br></td>
          <td valign="top">{{$data->nm_wp_sppt}} <br>
                    {{$data->jln_wp_sppt." ".$data->blok_kav_no_wp_sppt}} <br>
                    Rt. {{$data->rt_wp_sppt."/".$data->rw_wp_sppt}}<br>
                    Kel. {{$data->kelurahan_wp_sppt}} Kota. {{$data->kota_wp_sppt." ".$data->kd_pos_wp_sppt}}</td>
          <td>&nbsp;</td>
        </tr>
      </table></td>
  </tr>
	<tr>
    <td height="117"><br />
        <table width="906" height="110" border="0">
        <tr>
          <td width="19" height="17">&nbsp;</td>
          <td width="145">&nbsp;</td>
          <td width="140">&nbsp;</td>
          <td width="65">&nbsp;</td>
          <td width="232" align="center">&nbsp;</td>
          <td width="236">&nbsp;</td>
          <td width="20">&nbsp;</td>
        </tr>
        <tr>
          <td height="18">&nbsp;</td>
          <td valign="top">Bumi</td>
          <td align="center" valign="top">{{$data->total_luas_bumi}}</td>
          <td align="center" valign="top">{{$data->kelas_bumi}}</td>
          <td align="center" valign="top">{{fnumber($data->njop_bumi_m2)}}</td>
          <td valign="top">{{fnumber($data->njop_bumi_total)}}</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="22">&nbsp;</td>
          <td valign="top">
            Bangunan          </td>
          <td align="center" valign="top">{{$data->total_luas_bang}}</td>
          <td align="center" valign="top"> {{$data->kelas_bang}}</td>
          <td align="center" valign="top"> {{fnumber($data->njop_bang_m2)}}</td>
          <td valign="top">{{fnumber($data->njop_bang_total)}}</td>
          <td>&nbsp;</td>
        </tr>
        @if($data->total_luas_bumi_bersama!=null)
        <tr>
          <td height="18">&nbsp;</td>
          <td valign="top">Bumi Bersama</td>
          <td align="center" valign="top">{{$data->total_luas_bumi_bersama}}</td>
          <td align="center" valign="top">{{$data->kelas_bumi_bersama}}</td>
          <td align="center" valign="top">{{fnumber($data->njop_bumi_bersama_m2)}}</td>
          <td valign="top">{{fnumber($data->njop_bumi_bersama_total)}}</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td height="18">&nbsp;</td>
          <td valign="top">Bangunan Bersama</td>
          <td align="center" valign="top">{{$data->total_luas_bang_bersama}}</td>
          <td align="center" valign="top">{{$data->kelas_bang_bersama}}</td>
          <td align="center" valign="top">{{fnumber($data->njop_bang_bersama_m2)}}</td>
          <td valign="top">{{fnumber($data->njop_bang_bersama_total)}}</td>
          <td>&nbsp;</td>
        </tr>
        @endif
        
      </table></td>
  </tr>
  <tr>
	  <td height="112"><br /><br><table width="882" border="0">
        <tr>
          <td width="213">&nbsp;</td>
          <td width="114">&nbsp;</td>
          <td width="312">Rp. {{fnumber($data->njop_sppt)}}</td>
          <td width="215">&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>Rp. {{fnumber($data->njoptkp_sppt)}}</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td>&nbsp;</td>
          <td>&nbsp;</td>
          <td>Rp. {{fnumber($data->njop_sppt-$data->njoptkp_sppt)}}</td>
          <td>&nbsp;</td>
        </tr>
        
        <tr>
          <td height="25" valign='bottom'>&nbsp;</td>
          <td><br><br><br><b>Faktor Pengurang</b></td>
          <td><br><br>Rp. {{fnumber($data->pbb_terhutang_sppt)}}<br>Rp. {{fnumber($data->faktor_pengurang_sppt)}}</td>
          <td>&nbsp;</td>
        </tr>
        
      </table></td>
  </tr>
  <tr>
	  <td height="55" valign='top'><table width="901" height="55" border="0">
        <tr>
          <td height="26">&nbsp;</td>
          <td width="470">&nbsp;</td>
          <td width="383"><b>{{fnumber($data->pbb_yg_harus_dibayar_sppt)}}</b></td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td width="9" height="28">&nbsp;</td>
          <td colspan="2" align="center"> <b>{{terbilang($data->pbb_yg_harus_dibayar_sppt, ' rupiah')}}</b></td>
          <td width="11">&nbsp;</td>
        </tr>
      </table></td>

  </tr>
	<tr>
    <td height="153">
      <table width="891" height="146" border="0">
      <tr>
          <td width="21">&nbsp;</td>
          <td width="500" valign="top">
            <table width="500" border="0">
              <tr>
                <td width="190" height="39" valign="top">&nbsp;</td>
                <td width="365" valign="top"><b>{{date('d-m-Y',strtotime($data->tgl_jatuh_tempo_sppt))}}</b> </td>
              </tr>
              <tr>
                <td height="53" colspan="2" valign="top"><br><br><?php $tp = str_replace(',BJB','<br>,BJB',$data->nm_tp); echo $tp; ?></td>
                </tr>
          </table>
          </td>
          <td width="350" style="vertical-align:top" align='center'><b>{{$data->jabatan}}<br>{{$data->unit}}</b><br /><img style="width: 10%;" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(80)->generate($QRLinkDownloadInformation)) !!} ">
          <br><b><u>{{$data->nama_kepala}}</u><br>NIP. {{$data->nip_kepala}}</b></td>
          
          <td width="11">&nbsp;</td>
    </tr>
    </table></td>

  </tr>
	<tr>
	  <td height="178"></td>

  </tr>
	<tr>
	  <td height="58"></td>

  </tr>
</table>
<!-- BR untuk ganti ke halaman ke 2 -->
<pagebreak></pagebreak>

<table width="855" height="657" class="table-uraian">
  <tr>
    <td width="31" height="59" class="atas">&nbsp;</td>
    <td width="768" align="center" valign="top" class="atas">
    <h2>Pemerintah Provinsi DKI Jakarta</h2>
    <br />
    <h1>Badan Pendapatan Daerah</h1>
    </td>
    <td width="34" class="atas">&nbsp;</td>
  </tr>
  <tr>
    <td class="sisi">&nbsp;</td>
    <td><p>Daftar nilai tunggakan SPPT, status tagihan PBB-P2 dan data pembayaran yang telah dilakukan.</p>
    </td>
    <td class="sisi">&nbsp;</td>
  </tr>
  <tr>
    <td class="atas">&nbsp;</td>
    <td class="atas">&nbsp;</td>
    <td class="atas">&nbsp;</td>
  </tr>
</table>

<table border="0">
  <thead>
    <tr>
                                        <th><center>NOP</center></th>
                                        <th><center>Tahun SPPT</center></th>
                                        <th><center>Nilai PBB-P2</center></th>
                                        <th><center>Tanggal Pembayaran</center></th>
                                        <th><center>Status Pembayaran</center></th>
    </tr>
   </thead>
   <tbody>
                                    @foreach($validasi as $valid)
                                    <tr>
                                        <td>{{ $valid->nop }}</td> 
                                        <td>{{ $valid->thn_pajak_sppt }}</td> 
                                        <td>Rp. {{ number_format($valid->pbb_yg_harus_dibayar_sppt) }}</td> 
                                        @if(date('d-m-Y',strtotime($valid->tgl_last_bayar)) == '01-01-1970')
                                        <td>---</td>
                                        @else
                                        <td>{{date('d-m-Y',strtotime($valid->tgl_last_bayar))}}</td>
                                        @endif 
                                        @if($valid->status_pembayaran == 'LUNAS') 
                                            <td class="biru">{{ $valid->status_pembayaran }}</td> 
                                        @else
                                            <td class="merah">{{ $valid->status_pembayaran }}</td> 
                                        @endif   
                                    </tr> 
                                    @endforeach
                                   
   </tbody>
</table>


<!-- BR untuk ganti ke halaman ke 3 -->
<pagebreak></pagebreak>
<style type="text/css">
  div {            
    height: 80%;
    width: 100%;	
    background-image: url({{ asset('images/informasi_sppt.jpg') }});
    background-size: 100% 100%;
  }
</style>
<div>
  <table>
    <tr>
      <td style="height:245px;"></td>
    </tr>
    <tr> 
      <td style="width:630px;">
      </td>
      <td>
        @if($data->isJatuhTempo == false && isset($data->tgl_jatuh_tempo_sppt) && isset($qrisResponse) && $qrisResponse[39] == "00")
        <img style="margin-left: auto; margin-right: auto; display: block; width: 31%" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(150)->generate(explode(';',$qrisResponse['61'])[1])) !!} ">  
        @else
        <img style="margin-left: auto; margin-right: auto; display: block; width: 31%" src="{{asset('images/qris/QRIS_not_available.png')}}">            
        @endif
      </td>
    </tr>
  </table>    
</div>
</body>
</html>
