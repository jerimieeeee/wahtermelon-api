<?php

namespace App\Models\V1\Eclaims;

use App\Models\User;
use App\Traits\FilterByFacility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\FilterByUser;
use DateTimeInterface;

class EclaimsEsoa extends Model
{
    use HasFactory, FilterByUser, FilterByFacility;

    protected $table = 'eclaims_esoa';

    protected $guarded = [
        'id',
    ];

    protected $keyType = 'string';

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_code', 'code');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
