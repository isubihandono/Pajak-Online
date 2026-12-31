<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class DatPelayananLampiran extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_PELAYANAN_LAMPIRAN';

    public $timestamps = false;

    protected $primaryKey = 'id_pelayanan_lampiran';

    protected $guarded = [];

    public function pelayanan()
    {
        return $this->hasOne(\App\Models\Coretax\DatPelayanan::class, 'id_pelayanan', 'id_pelayanan');
    }

    public function refTemplateDokumenPel()
    {
        return $this->hasOne(\App\Model\Coretax\RefTemplateDokumenPel::class, 'id_template_dok_pel', 'id_template_dok_pel');
    }
}
