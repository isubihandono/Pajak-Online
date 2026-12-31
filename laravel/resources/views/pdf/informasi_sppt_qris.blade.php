<!DOCTYPE html>
    <html>

    <head>
        <title> Pembayaran SPPT PBB - {{$data->nop}} </title>
        <style type="text/css">
            body {
                font-family: sans-serif;
                font-weight: normal;
            }

            div#bg-div {
                background-image: url({{ asset('images/informasi_sppt.jpg') }});
                background-size: cover;
                background-repeat: no-repeat;
                width: 100%;
                height:100%;
                position: absolute;
                top: 0;
                left: 0;
            }

            ul {
                list-style: none;
            }

            @page {
                sheet-size: 1280px 1280px;
            }

            .table-body {
                font-size: 12px;
                width: 100%;
                vertical-align: top;
            }

            .table-body tr td,
            .table-body tr th {
                border: 1px solid black;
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
        @if($data->isJatuhTempo == false && isset($qrisResponse) && $qrisResponse[39] == "00")
        <div id="bg-div">
            <img style="float: right; margin-top: 320px; margin-right: 37px; width: 365px; height: 368px" src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(150)->backgroundColor(239, 239, 239)->generate(explode(';',$qrisResponse['61'])[1])) !!} ">
        </div>
        @else
        <p>{{ (!empty($qrisResponse) && (!empty($qrisResponse['61']))) ? $qrisResponse['61'] : '-'}}</p>
        {{-- <p>{{ $qrisResponse['61'] }}</p> --}}

        @endif
    </body>

    </html>
