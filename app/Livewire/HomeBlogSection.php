<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;

class HomeBlogSection extends Component
{
    public $blogs;

    public function mount()
    {
        $this->blogs = Blog::latest()
            ->take(8)
            ->get();
    }

    public function render()
    {
        return view('livewire.home-blog-section');
    }
}
