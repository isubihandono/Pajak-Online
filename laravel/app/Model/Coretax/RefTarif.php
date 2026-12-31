<?php

namespace App\Model\Coretax;

use Illuminate\Database\Eloquent\Model;

class RefTarif extends Model
{
    protected $connection = 'coretax';

    protected $table = 'REF_TARIF';
    public $timestamps = false;
}
