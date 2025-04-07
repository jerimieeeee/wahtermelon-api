<?php

namespace App\Models\V1\Libraries;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSearchFilter;

class LibItemClaim extends Model
{
    use HasSearchFilter;

    public $incrementing = 'false';

    public $timestamps = false;
}
