<?php

namespace Tests\Unit;

use App\Helpers\VirtualAccountHelper;
use Tests\TestCase;

class VirtualAcccountTest extends TestCase
{
    /**
     * Create Billing Tanpa Parameter
     *
     * @return void
     */
    public function testCreateBillingTanpaParameter()
    {
        $response = VirtualAccountHelper::createBilling();
        $this->assertEquals(true, $response['error']);
        $this->assertEquals("general error", $response['response']);
    }

    /**
     * Create Billing Dengan Parameter
     *
     * @return void
     */
    public function testCreateBillingDenganParameterTidakDitemukan()
    {
        $response = VirtualAccountHelper::createBilling([
            "nama_bank" => "DKI",
            "tanggal_request" => date('Y-m-d'),
            "user_id" => 289092,
            "total_amount" => 289092,
            "data_billing" => [
                [
                    "kode_payment" => "1000",
                    "kode_billing" => "3171031006002158502019",
                    "kd_jenis_pajak" => "04",
                    "nama_jenis_pajak" => "PAT",
                    "tanggal_jatuh_tempo" => "2021-01-22",
                    "nominal" => 289092,
                    "nop" => "317103100600215850",
                    "tahun_pajak" => "2019",
                    "no_skpd" => ""
                ]
            ]
        ]);

        $this->assertEquals(true, $response['error']);
        $this->assertEquals("[SPPT] data penetapan sppt dengan nop 317103100600215850 dan tahun pajak 2019, tidak ditemukan", $response['response']);
    }

    /**
     * Create Billing Dengan Parameter Tanggal Request tidak sesuai dengan server
     *
     * @return void
     */
    public function testCreateBillingDenganParameterTanggalRequestTidakSesuai()
    {
        $response = VirtualAccountHelper::createBilling([
            "nama_bank" => "DKI",
            "tanggal_request" => '2021-02-02',
            "user_id" => 289092,
            "total_amount" => 289092,
            "data_billing" => [
                [
                    "kode_payment" => "1000",
                    "kode_billing" => "3171031006002158502019",
                    "kd_jenis_pajak" => "04",
                    "nama_jenis_pajak" => "PAT",
                    "tanggal_jatuh_tempo" => "2021-01-22",
                    "nominal" => 289092,
                    "nop" => "317103100600215850",
                    "tahun_pajak" => "2019",
                    "no_skpd" => ""
                ]
            ]
        ]);

        $this->assertEquals(true, $response['error']);
        $this->assertStringStartsWith("tanggal request(2021-02-02) berbeda dengan tanggal server", $response['response']);
    }

    /**
     * Get History Virtual Account tanpa Parameter
     *
     * @return void
     */
    public function testGetHistoryVaTanpaParameter()
    {
        $response = VirtualAccountHelper::getHistory();

        $this->assertEquals($response['error'], true);
        $this->assertEquals($response['response'], "general error");
    }

    /**
     * Get History Virtual Account dengan Parameter userId
     *
     * @return void
     */
    public function testGetHistoryVaDenganParameterUserId()
    {
        $response = VirtualAccountHelper::getHistory([
            "user_id" => 1,
        ]);

        $this->assertArrayHasKey('error', $response);
        $this->assertArrayHasKey('response', $response);
        $this->assertArrayHasKey('content', $response);
        $this->assertEquals(false, $response['error']);
        $this->assertEquals("get history sukses", $response['response']);

        $content = $response['content'];
        $this->assertObjectHasAttribute('history', $content);
        $this->assertObjectHasAttribute('req_id', $content);
        $this->assertObjectHasAttribute('response_code', $content);
        // $this->assertObjectHasAttribute('user_id', $content);
        $this->assertObjectNotHasAttribute('no_va', $content);
        $this->assertObjectNotHasAttribute('nama_bank', $content);

        $history = $content->history[0];
        $this->assertObjectHasAttribute('id_dat_va', $history);
        $this->assertObjectHasAttribute('nama_bank', $history);
        $this->assertObjectHasAttribute("no_va", $history);
        $this->assertObjectHasAttribute("total_data", $history);
        $this->assertObjectHasAttribute("total_tagihan", $history);
        $this->assertObjectHasAttribute("expired_date", $history);
        $this->assertObjectHasAttribute("status", $history);
        $this->assertObjectHasAttribute("tanggal_transaksi", $history);
        $this->assertObjectHasAttribute("tanggal_buku", $history);
        $this->assertObjectHasAttribute("terminal_name", $history);
        $this->assertObjectHasAttribute("no_reference", $history);
        $this->assertObjectHasAttribute("kd_channel", $history);
        $this->assertObjectHasAttribute("kd_bank", $history);
        $this->assertObjectHasAttribute("details_va", $history);

        $this->assertEquals(false, $response['error']);
        $this->assertEquals("get history sukses", $response['response']);
    }

    /**
     * Get History Virtual Account dengan Parameter No Va
     *
     * @return void
     */
    public function testGetHistoryVaDenganParameterNoVa()
    {
        $response = VirtualAccountHelper::getHistory([
            "no_va" => "990111000000000000001"
        ]);

        $this->assertArrayHasKey('error', $response);
        $this->assertArrayHasKey('response', $response);
        $this->assertArrayHasKey('content', $response);
        $this->assertEquals(false, $response['error']);
        $this->assertEquals("get history sukses", $response['response']);

        $content = $response['content'];
        $this->assertObjectHasAttribute('history', $content);
        $this->assertObjectHasAttribute('req_id', $content);
        $this->assertObjectHasAttribute('response_code', $content);
        $this->assertObjectHasAttribute('no_va', $content);
        $this->assertObjectNotHasAttribute('user_id', $content);
        $this->assertObjectNotHasAttribute('nama_bank', $content);

        $history = $content->history[0];
        $this->assertObjectHasAttribute('id_dat_va', $history);
        $this->assertObjectHasAttribute('nama_bank', $history);
        $this->assertObjectHasAttribute("no_va", $history);
        $this->assertObjectHasAttribute("total_data", $history);
        $this->assertObjectHasAttribute("total_tagihan", $history);
        $this->assertObjectHasAttribute("expired_date", $history);
        $this->assertObjectHasAttribute("status", $history);
        $this->assertObjectHasAttribute("tanggal_transaksi", $history);
        $this->assertObjectHasAttribute("tanggal_buku", $history);
        $this->assertObjectHasAttribute("terminal_name", $history);
        $this->assertObjectHasAttribute("no_reference", $history);
        $this->assertObjectHasAttribute("kd_channel", $history);
        $this->assertObjectHasAttribute("kd_bank", $history);
        $this->assertObjectHasAttribute("details_va", $history);

        $this->assertEquals(false, $response['error']);
        $this->assertEquals("get history sukses", $response['response']);
    }

    /**
     * Get Detail Virtual Account tanpa Parameter
     *
     * @return void
     */
    public function testGetDetailTanpaParameter()
    {
        $response = VirtualAccountHelper::getDetail();

        $this->assertEquals(true, $response['error']);
        $this->assertEquals("general error", $response['response']);
    }

    /**
     * Get Detail Virtual Account dengan Parameter Tidak Ditemukan
     *
     * @return void
     */
    public function testGetDetailDenganParameterTidakDitemukan()
    {
        $response = VirtualAccountHelper::getDetail([
            "id_dat_va" => 1,
        ]);

        $this->assertEquals(true, $response['error']);
        $this->assertEquals("data va tidak ditemukan", $response['response']);
    }

     /**
     * Get Detail Virtual Account dengan Parameter
     *
     * @return void
     */
    public function testGetDetailDenganParameter()
    {
        $response = VirtualAccountHelper::getDetail([
            "id_dat_va" => 21,
        ]);

        $this->assertArrayHasKey('error', $response);
        $this->assertArrayHasKey('response', $response);
        $this->assertArrayHasKey('content', $response);
        $this->assertEquals(false, $response['error']);
        $this->assertEquals("get history detail sukses", $response['response']);

        $content = $response['content'];
        $this->assertObjectHasAttribute('details_va', $content);
        $this->assertObjectHasAttribute('req_id', $content);
        $this->assertObjectHasAttribute('response_code', $content);
        $this->assertObjectHasAttribute('id_dat_va', $content);
        $this->assertObjectHasAttribute('no_va', $content);
        $this->assertObjectHasAttribute('total_tagihan', $content);
        $this->assertObjectHasAttribute('total_data', $content);
        $this->assertObjectHasAttribute('status', $content);
        $this->assertObjectHasAttribute("id_dat_va",$content);
        $this->assertObjectHasAttribute("expired_date",$content);
        $this->assertObjectHasAttribute("status",$content);
        $this->assertObjectHasAttribute("tanggal_transaksi",$content);
        $this->assertObjectHasAttribute("tanggal_buku",$content);
        $this->assertObjectHasAttribute("terminal_name",$content);
        $this->assertObjectHasAttribute("kd_channel",$content);
        $this->assertObjectHasAttribute("kd_bank",$content);

        $detailsVa = $content->details_va[0];
        $this->assertObjectHasAttribute('kode_payment', $detailsVa);
        $this->assertObjectHasAttribute("kode_billing", $detailsVa);
        $this->assertObjectHasAttribute("kd_jenis_pajak", $detailsVa);
        $this->assertObjectHasAttribute("tanggal_jatuh_tempo", $detailsVa);
        $this->assertObjectHasAttribute("kode_bayar", $detailsVa);
        $this->assertObjectHasAttribute("nop", $detailsVa);
        $this->assertObjectHasAttribute("jenis_pajak", $detailsVa);
        $this->assertObjectHasAttribute("no_skpd", $detailsVa);
        $this->assertObjectHasAttribute("jumlah_tagihan", $detailsVa);
        $this->assertObjectHasAttribute("status", $detailsVa);
        $this->assertObjectHasAttribute("jenis_pembayaran", $detailsVa);
        $this->assertObjectHasAttribute("kd_pengesahan", $detailsVa);
    }

    /**
     * Get Generate Virtual Account Number
     *
     * @return void
     */
    public function testGenerateVaNumber()
    {
        $response = VirtualAccountHelper::generateVaNumber('DKI', '77466');
        $this->assertEquals($response, '990111000000000077466');

        $response = VirtualAccountHelper::generateVaNumber('DKI', '123');
        $this->assertEquals($response, '990111000000000000123');


    }

    /**
     * Test Estimasi Masa Berlaku Virtual Account
     */
    public function testEstimasiMasaBerlaku(){
        $response = VirtualAccountHelper::estimasiMasaBerlaku([
            ['jatuhTempo' => '2022-06-15'],
            ['jatuhTempo' => '2022-09-13'],
            ['jatuhTempo' => null],
        ]);

        $this->assertEquals('2022-09-27', $response);

        $response = VirtualAccountHelper::estimasiMasaBerlaku([
            ['jatuhTempo' => '2022-02-15'],
        ]);

        $this->assertEquals('2022-03-01', $response);

        $response = VirtualAccountHelper::estimasiMasaBerlaku();

        $this->assertNotEmpty($response);
    }

    /**
     * Format Tanggal Virtual Account
     */
    public function testFormatTanggalIndo(){
        $list = [
            '2022-09-27' => '27 September 2022',
            '2022-08-27' => '27 Agustus 2022',
            '2022-02-27' => '27 Februari 2022',
            '2022-09-27 11:02:20' => '27 September 2022 11:02:20',
            '2021-08-22 12:02:20' => '22 Agustus 2021 12:02:20',
        ];

        foreach ($list as $tanggal => $expected){
            $this->assertEquals($expected, VirtualAccountHelper::formatTanggalIndo($tanggal));
        }

    }
}
