<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\JobAlertSubscriber;
use App\Models\Faq;

class JobOpeningsComingSoon extends Component
{
    public $email;
    public $faqs = []; // IMPORTANT default empty array

    public function mount()
    {
        $this->faqs = Faq::where('is_active', 1)
            ->orderBy('order')
            ->get();
    }

    public function subscribe()
    {
        $this->validate([
            'email' => 'required|email|unique:job_alert_subscribers,email',
        ]);

        JobAlertSubscriber::create([
            'email' => $this->email
        ]);

        $this->reset('email');

        session()->flash('success', 'You will be notified when jobs are live!');
    }

    public function render()
    {
        return view('livewire.job-openings-coming-soon')
            ->layout('layouts.app');
    }
}
