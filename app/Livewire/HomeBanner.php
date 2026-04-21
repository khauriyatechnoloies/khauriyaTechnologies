<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Banner;

class HomeBanner extends Component
{
    public $banner;

    public function mount()
    {
        // Latest active banner fetch kar rahe hain
        $this->banner = Banner::latest()->first();
    }

    public function render()
    {
        return view('livewire.home-banner')->layout('layouts.app');
    }
}
