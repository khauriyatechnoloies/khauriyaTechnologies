<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Partner;


class Partners extends Component
{
    public $partners;

    public function mount()
    {
        // Sabhi partners fetch kar lo
        $this->partners = Partner::all();
    }

    public function render()
    {
        return view('livewire.partners')->layout('layouts.app');
    }
}
