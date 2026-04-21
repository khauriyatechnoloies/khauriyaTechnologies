<?php

namespace App\Livewire;

use Livewire\Component;

class PlacementStatistics extends Component
{
    public function render()
    {
        return view('livewire.placement-statistics')
            ->layout('layouts.app');
    }
}
