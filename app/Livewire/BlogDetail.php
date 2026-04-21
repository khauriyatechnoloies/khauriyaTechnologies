<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;

class BlogDetail extends Component
{
    public $blog;

    public $name, $email, $comment;

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email',
        'comment' => 'required|min:5',
    ];

    public function mount($slug)
    {
        $this->blog = Blog::with([
            'category',
            'comments' => function ($q) {
                $q->latest();
            }
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();
    }

    public function postComment()
    {
        $this->validate();

        BlogComment::create([
            'blog_id' => $this->blog->id,
            'name' => $this->name,
            'email' => $this->email,
            'comment' => $this->comment,
        ]);

        // Reset only form fields
        $this->reset(['name', 'email', 'comment']);

        // Reload comments safely
        $this->blog->refresh()->load([
            'category',
            'comments' => function ($q) {
                $q->latest();
            }
        ]);

        $this->dispatch(
            'show-success',
            message: 'Comment posted successfully 🎉'
        );
    }

    public function render()
    {
        // Categories with image + blog count
        $categories = BlogCategory::withCount([
            'blogs' => function ($q) {
                $q->where('status', 'published');
            }
        ])
            ->latest()
            ->get();

        // Recent blogs (excluding current blog)
        $recentBlogs = Blog::where('status', 'published')
            ->where('id', '!=', $this->blog->id)
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.blog-detail', [
            'categories' => $categories,
            'recentBlogs' => $recentBlogs,
        ])->layout('layouts.app');
    }
}
