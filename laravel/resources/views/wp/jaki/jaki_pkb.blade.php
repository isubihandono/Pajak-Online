<!DOCTYPE html>
<html lang="en">
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <meta name="csrf-token" content="{{ csrf_token() }}" />

        <link href="{{asset('images')}}/icon.png" rel="shortcut icon" type="image/png">
        <title>{{env('APP_NAME')}}</title>

        <link href="{{asset('css/fonts.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/material-icons.css')}}" rel="stylesheet" type="text/css">
        <link href="{{asset('css/jaki.css')}}" rel="stylesheet" type="text/css">

        <link href="{{asset('template/adminbsb')}}/plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
        <link href="{{asset('template/adminbsb')}}/plugins/bootstrap-select/css/bootstrap-select.css" rel="stylesheet" />
        <link href="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.css" rel="stylesheet" />
        <link href="{{asset('template/adminbsb')}}/css/style.css" rel="stylesheet">
        <link href="{{asset('template/adminbsb')}}/plugins/light-gallery/css/lightgallery.css" rel="stylesheet">
        <link href="{{asset('template/adminbsb')}}/css/themes/all-themes.css" rel="stylesheet" />
        <link href="{{asset('template/adminbsb')}}/plugins/sweetalert/sweetalert.css" rel="stylesheet" />

        <script src="{{asset('template/adminbsb')}}/plugins/jquery/jquery.min.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap/js/bootstrap.js"></script>

        <script type="text/javascript">
            var app_name = "{{env('APP_NAME')}}";
            var host = "{{request()->root()}}"+'/';
            var API_host = host;
            @php $jsonString = json_encode($assetKB, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_QUOT); @endphp
            var jsonString = '{{$jsonString}}';
            var assetKB = $.parseJSON($.parseHTML(jsonString)[0].data);
        </script>
    </head>
    <body style="background-color: #fff;">
        <section>
            <div id="container-main" class="container-fluid">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="bg-title">
                            <h2>Pajak Kendaraan Bermotor (PKB)</h2>
                            Pilih Layanan PKB Kamu
                            <div class="row clearfix">
                                <div class="col-sm-12">
                                    <select class="form-control show-tick" id="cbPelayanan" name="cbPelayanan">
                                        @if(count($jnsPermohonan))
                                            @foreach($jnsPermohonan as $k => $v)
                                                <@if($v->pelayananid != '21')
                                                    <option value="{{$v->pelayananid}}">{{$v->pelayanan}}</option>
                                                @endif>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row clearfix m-t-15 skponline" style="display: none;">
                            <div id="container-add" class="col-sm-12">
                                <!-- <button type="button" class="button-green btn-block" onclick="window.location.href = '{{request()->root()}}/wp/jaki_loadPage/entryskp';"> -->
                                <button type="button" class="button-green btn-block" onclick="loadPage('wp/jaki_loadPage/entryskp');">
                                    <i class="material-icons">note_add</i>
                                    <span id="btnAddLbl">TAMBAH </span>
                                </button>
                            </div>
                        </div>
                        <div id="container-listContainer" class="row clearfix">
                            <div class="col-sm-12 m-t-15 m-b-15" id="listContainer">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php $randomNum = rand(0, 9999); @endphp
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-select/js/bootstrap-select.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/waitme/waitMe.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/light-gallery/js/lightgallery-all.js?{{$randomNum}}"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/sweetalert/sweetalert.min.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/bootstrap-notify/bootstrap-notify.js"></script>
        <script src="{{asset('template/adminbsb')}}/plugins/jquery-slimscroll/jquery.slimscroll.js"></script>

        <script src="{{asset('js/jaki.js')}}?{{$randomNum}}"></script>

        <script type="text/javascript">
            $(document).ready(function(){ 
                
                $('#aniimated-thumbnials').lightGallery({
                    thumbnail: true,
                    selector: 'a'
                });
                
                if (!localStorage.hasOwnProperty("homeModeHist")){
                    localStorage.setItem('homeModeHist', '155'); //lapor jual
                    $("#cbPelayanan").val('155');
                } else {
                    $("#cbPelayanan").val(localStorage.getItem("homeModeHist"));
                };

                $("#cbPelayanan").trigger("change");
            });
        </script>
    </body>
</html>




