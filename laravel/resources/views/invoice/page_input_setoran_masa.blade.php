@extends('layouts.homebsb')
@section('title')
<div class="row clearfix">
    <div class="col-md-12 m-b-0">
        @php
            if ($url == 'hotel') {
                $urlRef = 'PBJT JASA PERHOTELAN';
            } elseif ($url == 'restoran'){
                $urlRef = 'PBJT JASA MAKANAN/MINUMAN';
            } elseif ($url == 'hiburan'){
                $urlRef = 'PBJT JASA KESENIAN DAN HIBURAN';
            } elseif ($url == 'parkir'){
                $urlRef = 'PBJT JASA PARKIR';
            } else {
                $urlRef = $url;
            }
        @endphp

        <h1 class="font-24">SURAT SETORAN PAJAK DAERAH (SSPD) - {{ strtoupper($urlRef) }} </h1>
    </div>
</div>
@endsection

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card">
            <div class="body">
                <h3> PEMERINTAH PROPINSI DAERAH KHUSUS IBUKOTA JAKARTA <br>
                    BADAN PENDAPATAN DAERAH <br>
                    <span style="font-size: 19px; margin-top: 10px; display: inline-block;"> Jl. Abdul Muis No.66 Telp.3865580-85 Fax.3865788 Jakarta 10110 </span>
                </h3>
                <hr>
                <h4>I. Data Wajib Pajak :</h4>
                <hr>
                <table class="table table-bordered table-striped table-hover">
                    <tr>
                        <th width="180">Nama Wajib Pajak</th>
                        <td> {{ $object->nama_wp }} </td>
                    </tr>
                    <tr>
                        <th width="180">Alamat Wajib Pajak</th>
                        <td> {{ $object->alamat_wp }} </td>
                    </tr>
                    <tr>
                        <th width="180">NOPD</th>
                        <td> {{ $object->nop }} </td>
                    </tr>
                    <tr>
                        <th width="180">NPWP</th>
                        <td> {{ $object->npwp }}</td>
                    </tr>
                    <tr>
                        <th width="180">Jenis Pajak</th>
                        <td> {{ $object->jenis_pajak }}</td>
                    </tr>
                    <tr>
                        <th width="180"> Nama Objek Pajak </th>
                        <td> {{ $object->nama_op }}</td>
                    </tr>
                    <tr>
                        <th width="180"> Alamat Objek Pajak </th>
                        <td> {{ $object->alamat_op }}</td>
                    </tr>
                </table>
                <form action="{{url('/esppt/invoice/pembayaran_setoran_masa')}}" method="post" id="setoran-masa">
                    @csrf
                    <input type="hidden" name="nop" value="{{$object->nop}}">
                    <input type="hidden" name="jenispajak" value="{{$url}}">
                    <div class="row">
                        <div class="col-sm-4 m-b-0">
                            <label class="form-label">Tahun Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-sm-8 m-b-0">
                            <div class="input-group">
                                <select name="tahunpajak" class="form-control show-tick" id="tahun-pajak-setoran-masa" required>
                                    <option value selected>--Pilih Tahun Pajak--</option>
                                    @for($date = date('Y'); $date >= 2014; $date--)
                                    <option value="{{ $date }}"> {{ $date }} </option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-4 m-b-0">
                            <label class="form-label">Masa Pajak <span class="col-red">*</span></label>
                        </div>
                        <div class="col-sm-8 m-b-0">
                            <div class="input-group">
                                <select name="masapajak" class="form-control" id="masa-pajak-setoran-masa" required>
                                    <option value selected>--Pilih Masa Pajak--</option>
                                    @foreach(bulan() as $key => $value)
                                    <option value="{{$key}}">{{$value}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <legend>II. Besar Setoran : </legend>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Uraian</th>
                                <th>Besar Setoran (Rp.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $key = 1 @endphp
                            @foreach($jenissetoran as $jenis)
                            @php $pokok = $jenis->jenissetoran == 'pokok' ? ' pokok' : '' @endphp
                            <tr>
                                <td>{{$key}}</td>
                                <td>{{$jenis->deskripsi}}</td>
                                @if($jenis->jenissetoran == 'bunga')
                                <td style="width: 70%;">
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <span class="input-group pull-left">
                                                <span id="container-setma-interest">
                                                    Bunga = <span id="setma-interest"></span>
                                                </span>
                                                <input id="with-interest" type="radio" name="bunga" checked="checked">
                                                <label for="with-interest"> Dengan Bunga </label>
                                                <input id="with-out-interest" type="radio" name="bunga">
                                                <label for="with-out-interest"> Tanpa Bunga </label>
                                            </span>
                                            <input id="setoran-masa-{{$jenis->jenissetoranid}}" class="form-control bunga currency{{$pokok}}" onblur='if(this.value=="") this.value="0"' type="text" name="setoran{{$jenis->jenissetoranid}}" onkeypress="return isNumberKey(event);" onkeyup="interest(); sum();" required>
                                             {{-- <input id="setoran-masa-{{$jenis->jenissetoranid}}" class="form-control currency bunga" onblur='if(this.value=="") this.value="0"' type="text" name="setoran{{$jenis->jenissetoranid}}" required> --}}
                                        </div>
                                    </div>
                                </td>
                                @else
                                <td style="width: 70%;">
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input id="setoran-masa-{{$jenis->jenissetoranid}}" class="form-control currency{{$pokok}}" onblur='if(this.value=="") this.value="0"' type="text" name="setoran{{$jenis->jenissetoranid}}" onkeypress="return isNumberKey(event);" onkeyup="interest(); sum();" required>
                                        </div>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @php $key++ @endphp
                            @endforeach
                            <tr>
                                <td colspan="2"> Jumlah Setoran </td>
                                <td>
                                    <div class="input-group m-b-0">
                                        <div class="form-line">
                                            <input id="jumlah-setoran-masa" class="form-control currency" onblur='if(this.value=="") this.value="0"' type="text" name="jumlah" readonly required>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2">Terbilang</td>
                                <td>
                                    <div id="terbilang"></div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="display: flex; justify-content: flex-end;">
                        <a href="{{url('/esppt/invoice')}}" class="btn btn-danger waves-effect"> Kembali </a>
                        &nbsp;&nbsp;
                        <input class="btn btn-primary waves-effect" type="submit" name="submit" value="Simpan">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@php
    $dataHari = DB::select('select * from SPOPD.HARI_KERJA@DBLINK_POS');
    $dataInterest = DB::connection('coretax')->table('ref_bunga')->where('tp_bunga', '01')
    ->get();
@endphp
@endsection

@push('style')
<style type="text/css">
    h3 {
        text-align: center;
        font-size: 25px;
        padding-bottom: 50px;
    }
    h5 {
        font-size: 30px;
    }
</style>
<!-- Bootstrap Select Css -->
<link href="{{ asset('template/adminbsb/plugins/bootstrap-select/css/bootstrap-select.css') }}" rel="stylesheet" />
@endpush

@push('script')
<!-- Input Mask Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
<!-- Select Plugin Js -->
<script src="{{ asset('template/adminbsb/plugins/bootstrap-select/js/bootstrap-select.js') }}"></script>
<!-- Validation Plugin Js -->
<script src="{{asset('template/adminbsb')}}/plugins/jquery-validation/jquery.validate.js"></script>
<script src="{{ asset('template/adminbsb/plugins/jquery-validation/localization/messages_id.js') }}"></script>
<script type="text/javascript">

    $(function() {
        $('.currency').inputmask('decimal', {
            'alias': 'numeric',
            'groupSeparator': '.',
            'autoGroup': true,
            'digits': 0,
            'radixPoint': ",",
            'digitsOptional': false,
            'allowMinus': false
        });

        $('.currency').val(0);
        $("#setma-interest").html(0);

        $('#setoran-masa').validate({
            highlight: function (input) {
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.input-group').append(error);
                $(element).parents('.form-group').append(error);
            },
            invalidHandler: function(event, validator) {
                swal("Perhatian", "Kolom bertanda (*) harus diisi!", "error");
            },
            submitHandler: function(form) {
                var pokok = clean_number($('.pokok').val());
                if (pokok > 0) {
                    form.submit();
                } else {
                    swal("Perhatian", "Nilai Pokok harus lebih besar dari 0!", "error");
                }
            }
        });
    });

    $(document).on('change', '#with-interest', function() {
        interest();
        sum();
    })

    $(document).on('change', '#with-out-interest', function() {
        $(".bunga").val(0);
        sum();
    });

    $('#masa-pajak-setoran-masa').on('change', function() {
        var month = this.value;
        var year = $('#tahun-pajak-setoran-masa').val();
        var now = Date.now();
        var result = new Date(year, month - 1, '01');

        var currentMonth = new Date().getMonth() + 1
        var currentYear = new Date().getFullYear()

        interest();
        sum();

        if (year >= currentYear && month > currentMonth)  {
            $(this).val('0').trigger("change")
            $('#tahun-pajak-setoran-masa').val('0').trigger("change")
            swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
        }
    });

    $('#tahun-pajak-setoran-masa').on('change', function() {
        var month = $('#masa-pajak-setoran-masa').val();
        var year = this.value;
        var now = Date.now();
        var result = new Date(year, month - 1, '01');

        interest();
        sum();

        var currentMonth = new Date().getMonth() + 1
        var currentYear = new Date().getFullYear()

        if (year >= currentYear && month > currentMonth)  {
            $(this).val('0').trigger("change")
            $('#tahun-pajak-setoran-masa').val('0').trigger("change")
            swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
        }
    })

    // $('#masa-pajak-setoran-masa').on('change', function() {
    //     var month = this.value;
    //     var year = $('#tahun-pajak-setoran-masa').val();
    //     var now = Date.now();
    //     var result = new Date(year, month, '01');
    //
    //     interest();
    //     sum();
    //
    //     if (result >= now) {
    //         $(this).val(0).trigger("change")
    //         $('#tahun-pajak-setoran-masa').val(0).trigger("change")
    //         swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
    //     }
    // });
    //
    // $('#tahun-pajak-setoran-masa').on('change', function() {
    //     var month = $('#masa-pajak-setoran-masa').val();
    //     var year = this.value;
    //     var now = Date.now();
    //     var result = new Date(year, month - 1, '01');
    //
    //     interest();
    //
    //     if (result >= now) {
    //         $(this).val(0).trigger("change")
    //         $('#masa-pajak-setoran-masa').val(0).trigger("change")
    //         swal('Perhatian!', 'Setoran Masa untuk Bulan dan Tahun ini Belum tersedia.', 'error');
    //     }
    // });

    function clean_number(numb)
    {
        var x = parseInt(String(numb).replace(/\./gi, ''));
        if (x > 0) {
            return x;
        } else {
            return 0;
        }
    }

    function formatCurrency(num)
    {
        return num.toFixed(0).toString().replace(/(\d)(?=(\d\d\d)+(?!\d))/g, "$1.");
    }

    function sum()
    {
        var total = 0;
        <?php
        foreach ($jenissetoran as $jenis) { ?>
        total += clean_number($('#setoran-masa-{{$jenis->jenissetoranid}}').val());
        <?php } ?>

        $("#terbilang").html(terbilang(total));
        $('#jumlah-setoran-masa').val(total);
    }

    // function interest()
    // {
    //     var date = new Date();
    //     var pokok = clean_number($('.pokok').val());

    //     var getMonthInSelect = clean_number($("#masa-pajak-setoran-masa").val());
    //     var getYearInSelect = clean_number($("#tahun-pajak-setoran-masa").val());
    //     var getTodayMonth = date.getMonth()+1;
    //     var getTodayYear = date.getFullYear();
    //     var resultYear = (getTodayYear - getYearInSelect) * 12;
    //     var resultMonth = (getTodayMonth - getMonthInSelect - 1);
    //     var interest = (resultMonth + resultYear);

    //     @if ($duedate)
    //         interest = interest + 1;
    //     @endif

    //     interest = interest * 2/100;

    //     if(interest >= 0.48) {
    //         interest = 0.48;
    //     }

    //     var result = interest * pokok;
    //         result = Math.max(0, result);
    //     var setMa = $("#setma-interest").html(formatCurrency(result));
    //     var checkWithInterest = $("#with-interest").prop('checked', true);
    //     if(checkWithInterest) {
    //         $(".bunga").val(clean_number($("#setma-interest").html()));
    //     }
    // }

    function interest() {
        var date = new Date();
        var pokok = clean_number($('.pokok').val());

        var getMonthInSelect = clean_number($("#masa-pajak-setoran-masa").val());
        var getMonthInSelect_ = getMonthInSelect - 1;
        var getYearInSelect = clean_number($("#tahun-pajak-setoran-masa").val());
        var selectedDate_ = new Date(getYearInSelect, getMonthInSelect_, 10);
        var dateNow = new Date();
        var result = 0;

        if (dateNow > selectedDate_) {
            var interesta = @json($dataInterest);
            console.log(interesta);
            var matchingInterest = interesta.find(function(interest) {
                var tglAwal = new Date(interest.tgl_awal);
                var tglAkhir = new Date(interest.tgl_akhir);

                return tglAwal <= selectedDate_ && tglAkhir >= selectedDate_;
            });

            if (matchingInterest) {
                var diffMonths_ = diffMonths(selectedDate_, dateNow);
                var interest = diffMonths_ * parseInt(matchingInterest.persentase) / 100;

                if (matchingInterest.presentase == 2) {
                    interest = (interest > 0.48) ? 0.48 : interest;
                } else {
                    interest = (interest > 0.24) ? 0.24 : interest;
                }

                result = parseInt(interest * pokok);
                var selectedDateTambah = new Date(selectedDate_);
                selectedDateTambah.setMonth(selectedDateTambah.getMonth() + 1);

                var $dataHari = {!! json_encode($dataHari) !!};

                var cekHari = $dataHari.find(function(hari) {
                    var tgl = new Date(hari.tanggal);
                    return tgl.getTime() === selectedDateTambah.getTime();
                });

                console.log('selectedDateTambah', selectedDateTambah);

                console.log('datahari', $dataHari);
                console.log('cekHari', cekHari);

                var status = false;
                var tambahHari = null;
                if (cekHari == null || cekHari == undefined) {
                    for (var i = 1; status = true; i++) {
                        var countHari = new Date(selectedDateTambah);
                        countHari.setDate(countHari.getDate() + i);
                        var cekStatus = $dataHari.find(function(hari) {
                            var tgl = new Date(hari.tanggal);
                            return tgl.getTime() === countHari.getTime();
                        });
                        if (cekStatus) {
                            console.log('ketemu', cekStatus);
                            status = true;
                            tambahHari = i;
                            break;
                        } else {
                            status = false;
                        }
                    }
                }

                console.log('haritambah', tambahHari);
                if (tambahHari !== null && !isNaN(tambahHari) && tambahHari > 0) {
                    selectedDateTambah = new Date(selectedDateTambah);
                    selectedDateTambah.setDate(selectedDateTambah.getDate() + tambahHari);
                }

                console.log('3', selectedDateTambah);

                if (dateNow < selectedDateTambah) {
                    result = 0;
                } else {
                    result = result;
                }
            }
        } else {
            result = 0;
        }

        result = Math.max(0, result);
        var setMa = $("#setma-interest").html(formatCurrency(result));
        var checkWithInterest = $("#with-interest").prop('checked', true);

        if (checkWithInterest) {
            $(".bunga").val(clean_number($("#setma-interest").html()));
            // $('#setoran-masa-2').val(clean_number($("#setma-interest").html()));
        }
    }


    function cekHariLibur(date) {
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', date: date},
            url: `{{ url('wp/cekharilibur') }}`,
            success: function (data) {
                return data;
            }
        });

    }

    function cekInterest(tanggal, tipebunga){
        $.ajax({
            type: "POST",
            dataType: 'json',
            data: {_token: '{{ csrf_token() }}', tanggal: tanggal, tipebunga: tipebunga},
            url: `{{ url('wp/cekinterest') }}`,
            success: function (data) {
                console.log(data);
                callback(data);
            }
        })
    }

    function diffMonths(date1, date2) {
        var months;
        months = (date2.getFullYear() - date1.getFullYear()) * 12;
        months += date2.getMonth() - date1.getMonth();
        return months;
    }


    function isNumberKey(evt)
    {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57))
            return false;
        return true;
    }

    function terbilang(price)
    {
        $.get("{{url('/terbilang')}}/" + price, function(data) {
            $("#terbilang").html(data);
        });
    }
</script>
@endpush
