<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Pajak Online | Badan Pendapatan Daerah - DKI Jakarta</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet"
        type="text/css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet" type="text/css">

    <style type="text/css">
    /* Alerts ====================================== */
    .alert {
        padding: 15px;
        margin-bottom: 20px;
        box-sizing: border-box;
        -webkit-border-radius: 0;
        -moz-border-radius: 0;
        -ms-border-radius: 0;
        border-radius: 0;
        -webkit-box-shadow: none;
        -moz-box-shadow: none;
        -ms-box-shadow: none;
        box-shadow: none;
        border: none;
        color: #fff !important;
    }

    .alert .alert-link {
        color: #fff;
        text-decoration: underline;
        font-weight: bold;
    }

    .alert-success {
        color: white;
        background-color: #186812;
    }

    .alert-dismissible .close {
        color: #fff;
        opacity: 1;
        border: none;
        text-shadow: none;
    }

    .card .header h2 small {
        display: block;
        font-size: 12px;
        margin-top: 5px;
        color: #999;
        line-height: 15px;
    }

    code {
        padding: 2px 4px;
        font-size: 90%;
        color: #c7254e;
        background-color: #f9f2f4;
        border-radius: 4px;
    }
    </style>
</head>

<body class="theme-red">
    <section class="content">
        <div class="container-fluid">
            <!-- Links In Alerts -->
            <div class="row clearfix">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="body">
                            Dengan Hormat,

                            <br />
                            {{$data_kontent['nama_op']}}
                            <br />
                            di {{$data_kontent['alamat_op']}}
                            <br />
                            <b>Permohonan Upaya Tindaklanjut Himbauan Setoran Masa.</b><br />
                            <br />
                            Berdasarkan data dari aplikasi <b>SIDATA</b>, ditemukan beberapa hal sebagai berikut :

                            <br />
                            <table border="1" cellpadding="0" class="table table-striped">
                                <tr>
                                  
                                    <th width="35%">Wajib Pajak</th>
                                    <th width="21%">NOPD</th>
                                    <th width="15">Status</th>
                                    <th width="22">Progres</th>
                                </tr>
                               
                                <tr>
                                    
                                    <td style="padding-left: 5px;">{{$data_kontent['nama_op']}}</td>
                                    <td style="padding-left: 5px;">{{$data_kontent['nopd']}}</td>
                                    <td style="padding-left: 5px;">Belum Bayar</td>
                                    <td style="padding-left: 5px;"></td>
                                </tr>
                               
                            </table>
                            <br />
                            <br />

                            Mohon Kepala UPPD/Suban untuk mengarahkan pelaksana agar menindaklanjuti pelaksanakan kegiatan tersebut.
                            <br />
                            <br />
                            Demikian informasi ini disampaikan agar menjadi perhatian.
                            <br />
                            Kumpulan upaya sederhana dapat menghasilkan hasil yang besar
                            <br />
                           
                            <br />
                        </div>
                    </div>
                </div>
            </div>
            <!-- #END# Links In Alerts -->
        </div>
    </section>
</body>

</html>