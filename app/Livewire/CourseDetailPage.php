<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Course;

/**
 * Livewire component for individual course detail page.
 * 
 * Shows course info, chapters, FAQs, and enquiry form modal.
 * 
 * @package App\Livewire
 */
class CourseDetailPage extends Component
{
    public $course;

    // Enquiry Form Fields
    public $student_name;
    public $email;
    public $contact_number;
    public $course_interested;
    public $message;
    public $declaration = false;

    protected $rules = [
        'student_name'     => 'required|min:3',
        'email'            => 'required|email',
        'contact_number'   => 'required|min:10',
        'course_interested' => 'required',
        'message'          => 'required|min:5',
        'declaration'      => 'accepted',
    ];

    /**
     * Load course by slug with relationships.
     * 
     * @param string $slug
     */
    public function mount($slug)
    {
        $this->course = Course::with(['chapters', 'faqs', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->course_interested = $this->course->title;
    }

    /**
     * Validate and submit enquiry form.
     */
    public function submit()
    {
        $this->validate();

        // TODO: Save to ContactForm or send email

        $this->reset([
            'student_name',
            'email',
            'contact_number',
            'message',
            'declaration'
        ]);

        $this->course_interested = $this->course->title;

        $this->dispatch('close-modal');
        $this->dispatch('show-success', message: 'Enquiry sent successfully! 🎉');
    }

    public function render()
    {
        return view('livewire.course-detail-page')
            ->layout('layouts.app');
    }
}
