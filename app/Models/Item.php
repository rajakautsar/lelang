<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'description', 'base_price', 'bid_increment', 'image_path', 'status'];

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function currentHighBid()
    {
        return $this->hasOne(Bid::class)->latestOfMany('amount');
    }
}
