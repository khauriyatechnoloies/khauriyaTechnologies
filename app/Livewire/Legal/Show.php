<?php

namespace App\Livewire\Legal;

use Livewire\Component;
use App\Models\Legal;

class Show extends Component
{
    public $legal;

    public function mount($slug)
    {
        $this->legal = Legal::where('slug', $slug)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.legal.show', [
            'legal' => $this->legal
        ])->layout('layouts.app'); // optional but recommended
    }
}
