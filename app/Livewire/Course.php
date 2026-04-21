<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\Course as CourseModel;
use Livewire\WithPagination;

class Course extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $name, $email, $avatar;

    public function mount()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        $this->name   = $user->name;
        $this->email  = $user->email;
        $this->avatar = $user->avatar;
    }

    public function render()
    {
        $courseIds = Order::where('user_id', Auth::id())
            ->where('status', 'paid')
            ->pluck('course_id');

        $courses = CourseModel::query()
            ->join('orders', 'courses.id', '=', 'orders.course_id')
            ->where('orders.user_id', Auth::id())
            ->where('orders.status', 'paid')
            ->withCount('enrollments')   // total enrolled students
            ->withCount('chapters')      // total lectures
            ->select(
                'courses.*',
                'orders.created_at as purchased_at',  // purchase date
                'courses.duration as course_hours'   // assume duration column exists
            )
            ->orderBy('orders.created_at', 'desc')
            ->paginate(8);

        return view('livewire.course', compact('courses'))
            ->layout('layouts.app');
    }
}
