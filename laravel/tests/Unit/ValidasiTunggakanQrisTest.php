<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Helpers\EspptGenerator;


class ValidasiTunggakanQrisTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function testBasicTest()
    {
        $this->assertTrue(true);
    }

    public function testTahunBerjalanBelumLunasLebihDari1()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2023,
                'harus_dibayar' => 2947755,
                'status_pembayaran' => 'BELUM LUNAS'
            ),
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2022,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2023;
        $this->assertTrue(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTidakPunyaTunggakan()
    {
        $list_nop = array(
        );
        $thn_pajak = 2023;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTunggakanTahunLampau()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2022,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2023;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTahunBerjalanBelumLunas()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2023,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2023;
        $this->assertTrue(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTunggakanLampauLebihDari1()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2019,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            ),
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2018,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2023;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTTEPerNOPLampau()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2023,
                'harus_dibayar' => 2947755,
                'status_pembayaran' => 'BELUM LUNAS'
            ),
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2022,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2022;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTTEPerNOPLampauKosong()
    {
        $list_nop = array(
        );
        $thn_pajak = 2022;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTTEPerNOPLampauTahunLewatLunas()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2022,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2022;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }

    public function testTTEPerNOPLampauMasaDepanLunas()
    {
        $list_nop = array(
            (object)array(
                'nop' => 317101000100200400,
                'thn_pajak_sppt' => 2023,
                'harus_dibayar' => 2792610,
                'status_pembayaran' => 'BELUM LUNAS'
            )
        );
        $thn_pajak = 2022;
        $this->assertFalse(EspptGenerator::cek_tunggakan_tahun_berjalan($list_nop, $thn_pajak));
    }
}
