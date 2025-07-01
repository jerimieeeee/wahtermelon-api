<?php

namespace App\Models\V1\Consultation;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use App\Traits\FilterByUser;
use Illuminate\Database\Eloquent\Model;
use App\Models\V1\ItemList\ItemList;
use App\Models\V1\Libraries\LibItemClaim;
use App\Models\V1\PSGC\Facility;
use App\Traits\FilterByFacility;

class ConsultItemSupply extends Model
{
    use HasUlids, FilterByUser, FilterByFacility;

    protected $table = 'consult_item_supplies';

    protected $primaryKey = 'id';

    protected $guarded = ['id'];

    protected $keyType = 'string';

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function itemList()
    {
        return $this->belongsTo(ItemList::class, 'item_list_id', 'id');
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class, 'facility_code', 'code');
    }
}
