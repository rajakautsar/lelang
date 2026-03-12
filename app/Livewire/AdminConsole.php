<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Actions\Logout;
use App\Models\AuctionState;
use App\Models\Item;

class AdminConsole extends Component
{
    use WithFileUploads;

    public $name;
    public $description;
    public $base_price;
    public $bid_increment;
    public $image;

    protected $rules = [
        'name' => 'required|min:3',
        'description' => 'required|min:10',
        'base_price' => 'required|numeric|min:1000',
        'bid_increment' => 'required|numeric|min:1000',
        'image' => 'required|image|max:2048', // 2MB Max
    ];

    public function saveItem()
    {
        $this->validate();

        $path = $this->image->store('items', 'public');

        Item::create([
            'name' => $this->name,
            'description' => $this->description,
            'base_price' => $this->base_price,
            'bid_increment' => $this->bid_increment,
            'image_path' => $path,
            'status' => 'pending',
        ]);

        $this->reset(['name', 'description', 'base_price', 'bid_increment', 'image']);
        session()->flash('message', 'New lot has been successfully staged.');
    }

    public function openAuction($itemId)
    {
        $state = AuctionState::first();
        $state->is_active = true;
        $state->current_item_id = $itemId;
        $state->save();

        Item::where('id', $itemId)->update(['status' => 'active']);

        broadcast(new \App\Events\AuctionUpdated($state));
    }

    public function closeAuction()
    {
        $state = AuctionState::first();
        $state->update(['is_active' => false]);

        if ($state->current_item_id) {
            Item::where('id', $state->current_item_id)->update(['status' => 'ended']);
        }

        broadcast(new \App\Events\AuctionUpdated($state));
    }

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin-console', [
            'items' => Item::with('currentHighBid.user')->latest()->get(),
            'state' => AuctionState::first(),
        ]);
    }
}
