<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuctionState extends Model
{
    protected $fillable = ['current_item_id', 'is_active'];

    public function currentItem()
    {
        return $this->belongsTo(Item::class, 'current_item_id');
    }
}
