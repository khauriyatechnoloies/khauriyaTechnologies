<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ContactForm;
use App\Models\Course;

class ContactPage extends Component
{
    public $student_name;
    public $email;
    public $contact_number;
    public $course_interested;
    public $message;

    public $courses = [];

    public function mount()
    {
        // Sirf active courses load karo (agar status column hai to)
        $this->courses = Course::orderBy('title')
            ->get();
    }
    protected $rules = [
        'student_name' => 'required|min:3',
        'email' => 'required|email',
        'contact_number' => 'required|min:10',
        'course_interested' => 'required',
        'message' => 'required|min:10',
    ];

    public function submit()
    {
        $this->validate();

        ContactForm::create([
            'student_name' => $this->student_name,
            'email' => $this->email,
            'contact_number' => $this->contact_number,
            'course_interested' => $this->course_interested,
            'message' => $this->message,
            'status' => 'new',
        ]);

        $this->reset();

        $this->dispatch(
            'show-success',
            message: 'Your message has been submitted successfully 🎉'
        );
    }

    public function render()
    {
        return view('livewire.contact-page')
            ->layout('layouts.app');
    }
}
