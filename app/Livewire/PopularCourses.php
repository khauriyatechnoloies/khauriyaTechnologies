<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CourseCategory;

class PopularCourses extends Component
{
    public $categories;

    public function mount()
    {
        $this->categories = CourseCategory::with(['courses' => function ($query) {
            $query
                ->orderBy('created_at', 'desc');
        }])->get();
    }

    public function render()
    {
        // Make sure you have a dedicated Blade file for this component
        return view('livewire.popular-courses', [
            'categories' => $this->categories
        ]);
    }
}
