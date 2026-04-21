<?php

namespace App\Livewire;

use Livewire\Component;

/**
 * Livewire component for the homepage.
 * 
 * Renders the main landing page with banners, courses, testimonials, etc.
 * 
 * @package App\Livewire
 */
class HomePage extends Component
{
    /**
     * Render the homepage view.
     * 
     * @return \Illuminate\View\View
     */
    public function render()
    {

        return view('livewire.home-page')
            ->layout('layouts.app');
    }
}
