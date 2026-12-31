@extends('layouts.homebsb')
@section('title')
    <div class="row clearfix">
        <div class="col-md-12 m-b-0">
            <h1 class="font-24">PEMBAYARAN</h1>
        </div>
    </div>
@endsection

@section('content')
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="card">

                <div class="body">
                    <div id="wizard_horizontal">
                        <h2>Data SSPD</h2>
                        <section>
                            <h4>Data Wajib Pajak </h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="240">NIK/NPWP</th>
                                    @if ($object->no_ktp != 0)
                                        <td id="nikwp">
                                            {{ $object->no_ktp }}
                                        </td>
                                    @else
                                        <td id="nikwp">
                                            {{ $object->npwp }}
                                        </td>
                                    @endif
                                </tr>
                                <tr>
                                    <th>Nama</th>
                                    <td id="namawp">
                                        {{ $object->nama_wp }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td id="alamatwp">
                                        {{ $object->alamat_wp }}
                                    </td>
                                </tr>
                            </table>
                            <h4>Data Objek Pajak </h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">
                                <tr>
                                    <th width="240">Jenis Pajak</th>
                                    <td id="jeniswp">{{ $object->jenis_pajak }}</td>
                                </tr>
                                <tr>
                                    <th>Nomor Objek Pajak</th>
                                    <td id="nop">
                                        {{ $object->nop }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Nama Objek Pajak</th>
                                    <td id="nop">
                                        {{ $object->nama_op }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Alamat Objek Pajak</th>
                                    <td id="alamat_op">
                                        {{ $object->alamat_op }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>NPWPD</th>
                                    <td id="npwp">
                                        {{ $object->npwp }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Klasifikasi</th>
                                    <td id="klasifikasi">
                                        {{ $object->klasifikasi }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Kantor Tempat Pelayanan Verifikasi</th>
                                    <td id="unit-kerja">
                                        {{ $object->kantor->unitkerja }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Masa Pajak</th>
                                    <td id="unit-kerja">
                                        {{ bulan($data['masapajak']) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tahun Pajak</th>
                                    <td id="unit-kerja">
                                        {{ $data['tahunpajak'] }}
                                    </td>
                                </tr>
                            </table>
                            <h4>JUMLAH YANG HARUS DIBAYAR</h4>
                            <hr>
                            <table class="table table-bordered table-striped table-hover">
                                @foreach ($jenissetoran as $jenis)
                                    <tr>
                                        <th>{{ $jenis->deskripsi }}</th>
                                        <td>
                                            Rp. {{ fnumber($data['setoran' . $jenis->jenissetoranid]) }}
                                        </td>
                                    </tr>
                                @endforeach
                                <tr>
                                    <th>Total</th>
                                    <td>
                                        Rp. {{ fnumber($data['jumlah']) }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Terbilang</th>
                                    <td>
                                        {{ $data['terbilang'] }}
                                    </td>
                                </tr>
                            </table>
                        </section>
                        <?php
                        $os = [10, 11, 12];
                        if (!in_array($data['masapajak'], $os)) {
                            $masapajak = '0' . $data['masapajak'];
                        } else {
                            $masapajak = $data['masapajak'];
                        }

                        ?>
                        <h2>Metode Pembayaran</h2>
                        <section>
                            <form method="post" id="metode-pembayaran" name="metode-pembayaran" action="{{ url('/invoice/simpan_setoran_masa') }}" target="_blank">
                                @csrf
                                @foreach ($jenissetoran as $jenis)
                                    <input type="hidden" name="nop" value="{{ $object->nop }}">
                                    <input type="hidden" name="setoran{{ $jenis->jenissetoranid }}"
                                        value="{{ $data['setoran' . $jenis->jenissetoranid] }}">
                                    <input type="hidden" name="jumlah" value="{{ $data['jumlah'] }}">
                                    <input type="hidden" name="masapajak" value="{{ $masapajak }}">
                                    <input type="hidden" name="tahunpajak" value="{{ $data['tahunpajak'] }}">
                                    <input type="hidden" name="jenispajak" value="{{ $title }}">
                                @endforeach
                                <table class="table table-bordered table-striped table-hover" id="pembayaran">
                                    <tr>
                                        <th width="200">Pilih Metode Pembayaran</th>
                                        <td id="carabayar">
                                            <div class="input-group">
                                                @foreach ($carabayar as $cara)
                                                    <input name="carabayar" type="radio" id="cara{{ $cara->carabayarid }}"
                                                        class="with-gap radio-col-blue" value="{{ $cara->carabayarid }}"
                                                        onchange="checkBank('{{ $cara->carabayarid }}', '{{ $cara->deskripsi }}');">
                                                    <label
                                                        for="cara{{ $cara->carabayarid }}">{{ $cara->deskripsi }}</label>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <!-- JQuery Steps Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-steps/jquery.steps.js"></script>
    <!-- Input Mask Plugin Js -->
    <script src="{{ asset('template/adminbsb') }}/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    <script type="text/javascript">
        $(function() {
            //Horizontal form basic
            var form = $('#metode-pembayaran');
            $('#wizard_horizontal').steps({
                headerTag: 'h2',
                bodyTag: 'section',
                transitionEffect: 'slideLeft',
                onInit: function(event, currentIndex) {
                    setButtonWavesEffect(event);
                },
                onStepChanged: function(event, currentIndex, priorIndex) {
                    setButtonWavesEffect(event);
                },
                // onFinishing: function(event, currentIndex) {
                //     $('#metode-pembayaran').validate().settings.ignore = ':disabled';
                //     return $('#metode-pembayaran').valid();
                // },
                onFinished: function(event, currentIndex) {
                    $('#metode-pembayaran').submit();
                }
            });
        });

        function checkBank(id, deskripsi) {
            $.ajax({
                url: "{{ url('checkBank') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    deskripsi: deskripsi
                },
                type: 'POST',
                success: function(data) {
                    // console.log(data);
                    $('#bank').remove();
                    $('#caranya').remove();
                    $('#konfirmasi').remove();
                    $('.carabayarva').remove();
                    $('#pembayaran tr:last').after(data);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function checkCaranya(id) {
            $.ajax({
                url: "{{ url('checkCaranya') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                type: 'POST',
                success: function(data) {
                    // console.log(data);
                    $('#caranya').remove();
                    $('#konfirmasi').remove();
                    $('.carabayarva').remove();
                    $('#pembayaran tr:last').after(data);
                },
                error: function(data) {
                    console.log(data);
                }
            });
        }

        function setButtonWavesEffect(event) {
            $(event.currentTarget).find('[role="menu"] li a').removeClass('waves-effect');
            $(event.currentTarget).find('[role="menu"] li:not(.disabled) a').addClass('waves-effect');
        }
    </script>
@endpush
