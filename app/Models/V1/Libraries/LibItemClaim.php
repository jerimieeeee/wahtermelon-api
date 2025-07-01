<?php

namespace App\Models\V1\Libraries;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSearchFilter;
use App\Traits\FilterByFacility;

class LibItemClaim extends Model
{
    use HasSearchFilter, FilterByFacility;

    public $incrementing = 'false';

    public $timestamps = false;
}
