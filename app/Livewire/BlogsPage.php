<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;

use Livewire\WithPagination;

class BlogsPage extends Component
{
    use WithPagination; // 🔥 THIS IS IMPORTANT

    protected $paginationTheme = 'bootstrap'; // Bootstrap pagination
    public function render()
    {
        $blogs = Blog::with(['category'])
            ->withCount('comments')
            ->where('status', 'published')
            ->when(request('category'), function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', request('category'));
                });
            })
            ->latest()
            ->paginate(12);

        return view('livewire.blogs-page', [
            'blogs' => $blogs
        ])->layout('layouts.app'); // 👈 IMPORTANT LINE
    }
}
