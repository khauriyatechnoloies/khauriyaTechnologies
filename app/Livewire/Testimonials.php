<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Testimonial;

class Testimonials extends Component
{
    public function render()
    {
        $testimonials = \App\Models\Testimonial::where('is_active', true)
            ->latest()
            ->get();

        return view('livewire.testimonials', compact('testimonials'));
    }
}
