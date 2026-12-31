<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class StatusPelaporan extends Model
{
	protected $table = 'TBL_REF_STATUS_SPTPD';
	public $timestamps = false;

	/**
	 * The attributes that are mass assignable.
	 *
	 * @var array
	 */
	protected $guarded = [];
}
