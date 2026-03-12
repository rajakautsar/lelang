<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Item::create([
            'name' => 'Vintage Camera Canon',
            'description' => 'A classic vintage camera in good condition.',
            'base_price' => 500000,
            'bid_increment' => 50000,
            'status' => 'pending'
        ]);

        \App\Models\Item::create([
            'name' => 'Antique Vase',
            'description' => 'A beautiful antique vase from the Ming dynasty.',
            'base_price' => 1000000,
            'bid_increment' => 100000,
            'status' => 'pending'
        ]);

        \App\Models\AuctionState::create([
            'current_item_id' => 1,
            'is_active' => false
        ]);
    }
}
