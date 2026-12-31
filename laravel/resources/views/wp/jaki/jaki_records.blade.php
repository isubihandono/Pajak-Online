@if($pelayananId == 'skponline')
    @foreach($data as $k => $v)   
        <div id="card{{$v->id}}" class="card m-b-15">        
            <div class="body">            
                @php 
                    $noPol = preg_replace('/\_/', '', $v->nopol_wp); 
                    $noPol = preg_replace('/\./', '', $noPol);
                    $noPol = preg_replace('/\-/', '', $noPol); 
                    $noPol = preg_replace('/\ /', '', $noPol);  

                    $numStr = ''; $pos = 0;
                    for($i = 0; $i < strlen($noPol); $i++){
                        if(is_numeric(substr($noPol, $i, 1))){
                            $numStr .= substr($noPol, $i, 1);
                            $pos++;
                        }; 
                    };
                    $ltr = substr($noPol, $pos);
                    $noPol = intval($numStr).' '.$ltr;

                    if(substr($noPol, 0, 1) != 'B')
                        $noPol = 'B '.$noPol;
                @endphp
                <table border="0" cellpadding="1" cellspacing="1" style="width:100%">
                    <tr>
                        <td width="200px" style="vertical-align: top;">
                            <div class="box-new">
                                <h3 id="nopolSKP" class="m-t-0">{{$noPol}}</h3>
                                <input type="hidden" id="niknpwp_wp_{{$v->id}}" value="{{$v->niknpwp_wp}}">
                            </div>
                        </td>
                        <td>
                            <div class="text-right">
                                <small style="color: #999 !important;">Tgl. Pengajuan</small>
                                <div class="form-group m-b-0">
                                    <label class="form-label">{{$v->tgl_permohonan}}</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan=2 style="vertical-align: top;">
                            <small style="color: #999 !important;">Wajib Pajak</small>
                            <div class="form-group m-b-0">
                                <label class="form-label">{{$v->nama_wp}}</label>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan=2 style="vertical-align: top;">
                            <div class="text-right">
                                <div class="box-green text-right">
                                    <label class="form-label" style="font-size: 12px;">
                                        {{$v->status}}
                                    </label>                                        
                                </div>     
                                @if($v->status_id == 3) 
                                    <div class="row clearfix">
                                        <div class="col-sm-12 text-right m-b-0">   
                                            <div class="p-buble">                                               
                                                <label class="form-label" style="color: #f00 !important; font-style: italic;">
                                                “ {{$v->catatan_petugas['keterangan']}} ”
                                                </label> 
                                            </div>                                                                             
                                            <!-- <i class="material-icons">message</i> -->
                                        </div>
                                    </div>
                                @endif   
                                @if(in_array($v->status_id, [4, 5]))
                                    <div class="row clearfix">
                                        <div class="col-sm-12 text-left m-b-0">   
                                            <div class="p-buble">                                               
                                                <label class="form-label" style="color: #298e46 !important; font-style: italic;">
                                                “ Silahkan download berkas dibawah ini dan tunjukkan berkas tersebut ke loket penagihan / SKP di Samsat yang sesuai dengan Domisili wajib pajak! ”
                                                </label>
                                                <br>
                                                <div>                                                
                                                    <input type="hidden" id="rowid_{{$v->id}}" value="{{$v->id}}">
                                                    <input type="hidden" id="img_data_skp_{{$v->id}}" value="{{$v->img_data}}">
                                                    <input type="hidden" id="img_file_name_{{$v->id}}" value="{{$v->catatan_petugas['keterangan']}}">
                                                    <button onclick="downloadFileSKP({{$v->id}});" id='btnDownloadSKP_{{$v->id}}' type="button" class="button-green waves-effect">
                                                        <i class="material-icons">file_download</i>
                                                        <span>Download Berkas</span>
                                                    </button>
                                                    <div id="aniimated-thumbnials" class="viewPendukung list-unstyled row clearfix view-only" style="display: none;">
                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <a id="doc_{{$v->id}}" href="{{asset('images')}}/icon.png">
                                                                <img id="thumb_{{$v->id}}" class="img-responsive thumbnail" src="{{asset('images')}}/icon.png">
                                                            </a>
                                                        </div>                                                      
                                                    </div>                                                  
                                                </div>                                         
                                            </div>                                           
                                        </div>
                                    </div>
                                @endif                                             
                            </div>
                        </td>
                    </tr>
                </table>
                <!-- <h2 class="m-t-0">{{$noPol}}</h2>

                <h2 id="nopolSKP" class="m-t-0">{{$noPol}}</h2>
                <input type="hidden" id="niknpwp_wp" value="{{$v->niknpwp_wp}}">
                <div class="row clearfix">
                    <div class="col-sm-12 m-b-0">
                        <small style="color: #999 !important;">Wajib Pajak</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v->nama_wp}}</label>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right m-b-0">
                        <small style="color: #999 !important;">Tgl. Pengajuan</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v->tgl_permohonan}}</label>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right m-b-0">
                        <small style="color: #999 !important;">Status</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v->status}}</label>
                        </div>
                    </div>
                    @if($v->status_id == 3) 
                        <div class="col-sm-12 m-b-0 text-right">
                            <small style="color: #999 !important;">Catatan Petugas</small>
                            <div class="form-group m-b-0">
                                <label class="form-label" style="color: #f00 !important; font-style: italic;">
                                    {{$v->catatan_petugas['keterangan']}}
                                </label>
                            </div>
                        </div>
                    @endif
                </div> -->
                <div class="row clearfix">
                    <hr>
                    <div class="col-sm-12 text-right m-b-0">
                        <button onclick="viewDetailSKP(this);" id='btnViewSKP_{{$v->id}}' type="button" class="button-blue waves-effect">
                            @if($v->status_id == 3) 
                                <i class="material-icons">edit</i>
                                <span>Edit</span>
                            @else
                                <i class="material-icons">view_list</i>
                                <span>Detil</span>
                            @endif                            
                        </button>
                        @if($v->status_id == 3) 
                            <button onclick="removeSKP(this,{{$v->id}});" id='btnRemoveSKP_{{$v->id}}' type="button" class="button-red waves-effect">
                                <i class="material-icons">delete</i>
                                <span>Hapus</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@elseif($pelayananId == 'laporjual')
    @foreach($assetKB as $k => $v)   
        <div class="card m-b-15">
            <div class="body">
                @php 
                    $noPol = preg_replace('/\_/', '', $v['NOPD']); 
                    $noPol = preg_replace('/\./', '', $noPol);
                    $noPol = preg_replace('/\-/', '', $noPol); 
                    $noPol = preg_replace('/\ /', '', $noPol);  

                    $numStr = ''; $pos = 1;
                    for($i = 1; $i < strlen($noPol); $i++){
                        if(is_numeric(substr($noPol, $i, 1))){
                            $numStr .= substr($noPol, $i, 1);
                            $pos++;
                        }; 
                    };
                    $ltr = substr($noPol, $pos);
                    $noPol = intval($numStr).' '.$ltr;

                    if(substr($noPol, 0, 1) != 'B')
                        $noPol = 'B '.$noPol;
                @endphp

                <table border="0" cellpadding="1" cellspacing="2" style="width:100%">
                    <tr>
                        <td width="200px" style="vertical-align: top;">
                            <div class="box-new">
                                <h3 class="m-t-0">{{$noPol}}</h3>
                            </div>
                        </td>
                        <td style="vertical-align: top;">
                            <div class="text-right">
                                <small style="color: #999 !important;">Tgl. Penyerahan</small>
                                <div class="form-group m-b-0">
                                    <label class="form-label">{{$v['tgl_penyerahan']}}</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="vertical-align: top;">
                            <small style="color: #999 !important;">Wajib Pajak</small>
                            <div class="form-group m-b-0">
                                <label class="form-label">{{$v['nama_pembeli']}}</label>
                            </div>
                        </td>                        
                        <td>
                            <div class="text-right" style="vertical-align: top;">
                                <small style="color: #999 !important;">Tgl. Pengajuan</small>
                                <div class="form-group m-b-0">
                                    <label class="form-label">{{$v['tgl_permohonan']}}</label>
                                </div>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td colspan=2 style="vertical-align: top;">
                            <div class="text-right">
                                <div class="box-green text-right">
                                    <label class="form-label" style="font-size: 12px;">
                                    @if($v['id'] != null)
                                        <label class="form-label">{{$v['ket_status']}}</label>
                                    @else
                                        <label class="form-label">{{$v['STATUS_BLOKIR']}}</label>
                                    @endif
                                    </label>                                        
                                </div>     
                                @if(in_array($v['status'], [3])) 
                                    <div class="row clearfix">
                                        <div class="col-sm-12 text-right m-b-0">   
                                            <div class="p-buble">
                                                <label class="form-label" style="color: #f00 !important; font-style: italic;">
                                                “ {{$v['catatan_petugas']['keterangan']}} ”
                                                </label> 
                                            </div>                                                                             
                                            <!-- <i class="material-icons">message</i> -->
                                        </div>
                                    </div>
                                @endif                                              
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- <h2 class="m-t-0">{{$noPol}}</h2>
                <div class="row clearfix">
                    <div class="col-sm-12 m-b-0">
                        <small style="color: #999 !important;">Nama Pembeli</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v['nama_pembeli']}}</label>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right m-b-0">
                        <small style="color: #999 !important;">Tgl. Penyerahan</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v['tgl_penyerahan']}}</label>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right m-b-0">
                        <small style="color: #999 !important;">Tgl. Pengajuan</small>
                        <div class="form-group m-b-0">
                            <label class="form-label">{{$v['tgl_permohonan']}}</label>
                        </div>
                    </div>
                    <div class="col-sm-12 text-right m-b-0">
                        <small style="color: #999 !important;">Status</small>
                        <div class="form-group m-b-0">
                            @if($v['id'] != null)
                                <label class="form-label">{{$v['ket_status']}}</label>
                            @else
                                <label class="form-label">{{$v['STATUS_BLOKIR']}}</label>
                            @endif
                        </div>
                    </div>
                </div> -->
                <div class="row clearfix">
                    <hr>
                    <div class="col-sm-12 text-right m-b-0">
                        @if($v['status'] == null)
                            <button onclick="addNewLaporJual(this);" id="btnAddLaporJual_{{$v['nopol']}}" type="button" class="button-blue">
                                <i class="material-icons">note_add</i>
                                <span>Ajukan Permohonan</span>
                            </button>
                        @endif
                        @if(in_array($v['status'], [2]))
                            <button onclick="viewDetailLaporJual(this);" id="btnDetail_{{$v['id']}}" type="button" class="button-blue">
                                <i class="material-icons">view_list</i>
                                <span>Detil</span>
                            </button>
                        @endif
                        @if(in_array($v['status'], [3, 4]))
                            <!--button onclick="" id="btnNotif_{{$v['id']}}" type="button" class="btn bg-blue-grey waves-effect">
                                <i class="material-icons">message</i>
                                <span>Kirim Notifikasi ke Petugas</span>
                            </button-->
                        @endif
                        @if(in_array($v['status'], [3]))
                            <button onclick="viewDetailLaporJual(this);" id="btnEditLaporJual_{{$v['id']}}" type="button" class="button-blue">
                                <i class="material-icons">edit</i>
                                <span>Edit</span>
                            </button>
                            <!--button onclick="" id="btnKirimLaporJual_{{$v['id']}}" type="button" class="btn bg-amber waves-effect">
                                <i class="material-icons">send</i>
                                <span>Kirim Permohonan</span>
                            </button-->
                        @endif
                        @if($v['status'] == 1)
                            <!--button onclick="" id="btnResendOTT_{{$v['id']}}" type="button" class="btn btn-primary waves-effect">
                                <i class="material-icons">refresh</i>
                                <span>Kirim Ulang Kode Verifikasi</span>
                            </button>
                            <button onclick="" id="btnAddOTT_{{$v['id']}}" type="button" class="btn bg-amber waves-effect">
                                <i class="material-icons">https</i>
                                <span>Input Kode Verifikasi</span>
                            </button-->
                        @endif
                        @if(in_array($v['status'], [1, 3]))
                            <!--button onclick="delLaporJual(this);" id="btnDelete_{{$v['id']}}" type="button" class="btn bg-red waves-effect" nopolTxt="{{$noPol}}">
                                <i class="material-icons">clear</i>
                                <span>Hapus</span>
                            </button-->
                        @endif
                        @if(in_array($v['status'], [4, 5]))
                            <!-- <a href="{{request()->root()}}/wp/pkb/cetak/{{$v['id']}}" target="__blank" id="btnPrint_{{$v['id']}}" type="button" class="button-blue">
                                <i class="material-icons">print</i>
                                <span>Cetak SK</span>
                            </a> -->
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endif