<?php

namespace App\Models\V1\Libraries;

use Illuminate\Database\Eloquent\Model;

class LibReferralCategory extends Model
{
    public $primaryKey = 'code';
    public $timestamps = false;
    public $incrementing = false;

    protected $keyType = 'string';
}
