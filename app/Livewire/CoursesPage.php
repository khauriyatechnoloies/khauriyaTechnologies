<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Models\Course;
use App\Models\CourseCategory;

class CoursesPage extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url]
    public $search = '';

    #[Url]
    public $category = [];

    #[Url]
    public $level = [];

    #[Url]
    public $price = '';

    #[Url]
    public $language = [];

    #[Url]
    public $sort = '';

    public function render()
    {
        $courses = Course::query()

            // 🔍 SEARCH
            ->when($this->search, function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%');
            })

            // 📂 CATEGORY
            ->when(!empty(array_filter($this->category)), function ($q) {
                $q->whereIn('course_category_id', array_filter($this->category));
            })

            // 🎯 LEVEL
            ->when(!empty(array_filter($this->level)), function ($q) {
                $q->whereIn('level', array_filter($this->level));
            })

            // 💰 PRICE
            ->when($this->price === 'free', function ($q) {
                $q->where('price', 0);
            })

            ->when($this->price === 'paid', function ($q) {
                $q->where('price', '>', 0);
            })

            // 🌐 LANGUAGE
            ->when(!empty(array_filter($this->language)), function ($q) {
                $q->whereIn('language', array_filter($this->language));
            })

            // 🔥 SORTING
            ->when($this->sort === 'popular', function ($q) {
                $q->orderBy('views', 'desc');
            })

            ->when($this->sort === 'rating', function ($q) {
                $q->orderBy('rating', 'desc');
            })

            ->when($this->sort === 'latest', function ($q) {
                $q->latest();
            })

            // 🟢 DEFAULT SORT
            ->when(!$this->sort, function ($q) {
                $q->latest();
            })

            ->paginate(9);

        // 📂 Categories Load
        $categories = CourseCategory::withCount('courses')->get();

        return view('livewire.courses-page', [
            'courses' => $courses,
            'categories' => $categories
        ])->layout('layouts.app');
    }

    // 🔄 RESET PAGINATION ON FILTER CHANGE
    public function updated($field)
    {
        $this->resetPage();
    }
}
