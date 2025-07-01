<?php

namespace App\Models\V1\ItemList;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use App\Traits\FilterByUser;
use DateTimeInterface;
use App\Models\V1\PSGC\Facility;
use App\Traits\FilterByFacility;
use App\Models\User;
use App\Models\V1\Libraries\LibItemClaim;

class ItemList extends Model
{
    use HasUlids, FilterByUser, FilterByFacility;

    protected $guarded = [
        'id',
    ];

    public $incrementing = false;

    protected $keyType = 'string';

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
    ];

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

    public function libItemClaim()
    {
        return $this->belongsTo(LibItemClaim::class, 'lib_item_id', 'id');
    }
}
