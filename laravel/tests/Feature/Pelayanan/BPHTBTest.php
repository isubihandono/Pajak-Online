<?php

namespace Tests\Feature\API;

use App\Model\User;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BPHTBTest extends TestCase
{

    private $_userSession;

    protected function setUp(): void{
        parent::setUp();

        $user = User::where('alamatemail', 'tes.pajakonline@gmail.com')->first();
        if ($user){
            $this->_userSession = $this->actingAs($user, 'web');
        }
    }

    /**
     * Test Input Permohonan Pelayanan BPHTB empty data
     *
     * @return void
     */
    public function testInputBPHTBPermohonanPelayananEmpty()
    {
        $this->_userSession->postJson('/wp/bphtb/pelayanan/tambah', [])
            ->assertStatus(422)
            ->assertJsonFragment([
                "errors" =>  [
                    'kriteria_wp' => ['Kriteria harus diisi'],
                    'nikpemohon' => ['Nomor Induk Kependudukan (NIK) harus diisi'],
                    // 'npwppemohon' => ['Nomor Pokok WAJIB PAJAK (NPWP) harus diisi'],
                    'nama' => ['Nama Wajib Pajak harus diisi'],
                    'alamat' => ['Alamat Wajib Pajak harus diisi'],
                    'rt' => ['RT harus diisi'],
                    'rw' => ['RW harus diisi'],
                    'propinsi_wp' => ['Provinsi harus diisi'],
                    'kabkot_wp' => ['Kota/Kab. Adm harus diisi'],
                    'kecamatan_wp' => ['Kecamatan harus diisi'],
                    'kelurahan_wp' => ['Kelurahan harus diisi'],
                    'npwpd' => ['NPWPD (Nomor Pokok Wajib Pajak Daerah) harus diisi'],
                    'nopd' => ['NOPD (Nomor Objek Pajak Daerah) harus diisi'],
                    'no_ketetapan' => ['Nomor Ketetapan Sebelumnya harus diisi'],
                    'nama_objek' => ['Nama Objek Pajak harus diisi'],
                    'alamat_objek' => ['Alamat Objek Pajak harus diisi'],
                    'rt_objek' => ['RT Objek harus diisi'],
                    'rw_objek' => ['RW Objek harus diisi'],
                    'provinsi' => ['Provinsi Objek harus diisi'],
                    'kabkot' => ['Kota/Kab. Adm Objek harus diisi'],
                    'kecamatan' => ['Kecamatan harus diisi'],
                    'kelurahan' => ['Kelurahan harus diisi'],
                    'jenispajakid' => ['Jenis Pajak harus diisi'],
                    'pelayananid' => ['Jenis Pelayanan harus diisi'],
                    'pelayanansubid' => ['Jenis Sub Pelayanan harus diisi'],
                    'jenis_dokumen' => ['Metode Penyampaian Data Pendukung harus diisi'],
                    'agree' => ['Persetujuan harus diceklis'],
                ],
                "message" => "The given data was invalid.",
            ]);
    }

    /**
     * Test Input Permohonan Pelayanan BPHTB kriteria pribadi
     *
     * @return void
     */
    public function testInputBPHTBPermohonanPelayananPribadi()
    {

        Storage::fake('dokumenpendukung');

        $file = UploadedFile::fake()->image('file1.jpg');

        $this->_userSession->postJson('/wp/bphtb/pelayanan/tambah', [
                'kriteria_wp' => '0',
                'nikpemohon' => '12.312.312.3-132.123',
                'nama' => 'Eragilang Muhammad',
                'alamat' => 'test',
                'rt' => '123',
                'rw' => '123',
                'propinsi_wp' => 'a',
                'kabkot_wp' => 'a',
                'kecamatan_wp' => 'a',
                'kelurahan_wp' => 'a',
                'npwpd' => 'a',
                'nopd' => 'a',
                'no_ketetapan' => 'a',
                'nama_objek' => 'a',
                'alamat_objek' => 'a',
                'rt_objek' => '123',
                'rw_objek' => '444',
                'provinsi' => '31',
                'kabkot' => '76',
                'kecamatan' => '050',
                'kelurahan' => '005',
                'jenispajakid' => '11',
                'pelayananid' => '11|1|11001',
                'pelayanansubid' => '11001|0|11|1|1100100',
                'jenis_dokumen' => '1',
                'agree' => 1,
                'imagedokumenpendukung' => [
                    '110100010' => $file,
                    '110100020' => $file,
                    '110100031' => $file,
                    '110100032' => $file,
                    '110100040' => $file,
                    '110100050' => $file,
                    '110100060' => $file,
                    '110100070' => $file,
                    '110100080' => $file,
                    '110100090' => $file,
                    '110100100' => $file,
                ]
            ])
            ->assertStatus(302)
            ->assertSeeText('Permohonan Pelayanan Berhasil Dibuat.');
    }
}
