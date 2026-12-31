<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class DatLhpFormil extends Model
{
    protected $connection = 'coretax';

    public $table = 'DAT_LHP_FORMIL';

    public $timestamps = false;

    protected $primaryKey = 'id_lhp_formil';

    protected $guarded = [];
}
