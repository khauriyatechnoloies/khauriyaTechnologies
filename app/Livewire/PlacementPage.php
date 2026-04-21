<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Placement;

class PlacementPage extends Component
{
    public $placements;

    public function mount()
    {
        $this->placements = Placement::where('status', 1)
            ->orderByDesc('is_featured')
            ->latest()
            ->get();
    }

    public function render()
    {
        return view('livewire.placement-page')
            ->layout('layouts.app');
    }
}
