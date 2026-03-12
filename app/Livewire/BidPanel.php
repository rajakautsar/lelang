<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Item;
use App\Models\Bid;
use App\Events\BidPlaced;

class BidPanel extends Component
{
    public $itemId;
    public $amount;

    protected $listeners = ['echo:auction.{itemId},BidPlaced' => '$refresh'];

    public function mount($itemId)
    {
        $this->itemId = $itemId;
    }

    public function placeBid()
    {
        $item = Item::findOrFail($this->itemId);
        $currentMax = $item->bids()->max('amount') ?? $item->base_price;
        $this->amount = $currentMax + $item->bid_increment;

        $bid = Bid::create([
            'item_id' => $this->itemId,
            'user_id' => auth()->id(),
            'amount' => $this->amount,
        ]);

        broadcast(new BidPlaced($bid))->toOthers();
    }

    public function render()
    {
        $item = Item::with('currentHighBid.user')->find($this->itemId);
        return view('livewire.bid-panel', [
            'item' => $item,
        ]);
    }
}
