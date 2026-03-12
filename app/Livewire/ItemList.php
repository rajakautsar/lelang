<?php

namespace App\Livewire;

use Livewire\Component;
use App\Livewire\Actions\Logout;
use App\Models\AuctionState;

class ItemList extends Component
{
    protected $listeners = ['echo:auction.global,AuctionUpdated' => '$refresh'];

    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }

    public function render()
    {
        $activeItem = AuctionState::with('currentItem')->first()->currentItem;

        return view('livewire.item-list', [
            'activeItem' => $activeItem,
        ]);
    }
}
