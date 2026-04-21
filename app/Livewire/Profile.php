<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class Profile extends Component
{
    use WithFileUploads;

    public $name, $email, $phone;

    public $bio, $education, $college, $passing_year;
    public $skills, $city, $state, $experience_level;

    // DB values
    public $avatar;
    public $resume_path;

    // FILE uploads (IMPORTANT FIX)
    public $avatarFile;
    public $resumeFile;

    public $referralCode;
    public $totalReferrals = 0;
    public $totalEarnings = 0;
    public $referralHistory = [];

    public function mount()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone;

        $this->avatar = $user->avatar;
        $this->resume_path = $user->resume;

        $this->bio = $user->bio;
        $this->education = $user->education;
        $this->college = $user->college;
        $this->passing_year = $user->passing_year;
        $this->skills = $user->skills;
        $this->city = $user->city;
        $this->state = $user->state;
        $this->experience_level = $user->experience_level;

        $this->referralCode = $user->referral_code;

        if (method_exists($user, 'referralsGiven')) {
            $this->totalReferrals = $user->referralsGiven()->count();
            $this->totalEarnings = $user->referralsGiven()->sum('commission_amount');

            $this->referralHistory = $user->referralsGiven()
                ->with(['referredUser', 'course'])
                ->latest()
                ->get();
        }
    }

    public function updateProfile()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|min:3',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'avatarFile' => 'nullable|image|max:2048',
            'resumeFile' => 'nullable|mimes:pdf,doc,docx|max:5120',
        ]);

        // AVATAR UPLOAD
        if ($this->avatarFile) {
            $avatarPath = $this->avatarFile->store('avatars', 'public');
            $this->avatar = $avatarPath;
        }

        // RESUME UPLOAD
        if ($this->resumeFile) {
            $resumePath = $this->resumeFile->store('resumes', 'public');
            $this->resume_path = $resumePath;
        }

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'bio' => $this->bio,
            'education' => $this->education,
            'college' => $this->college,
            'passing_year' => $this->passing_year,
            'skills' => $this->skills,
            'city' => $this->city,
            'state' => $this->state,
            'experience_level' => $this->experience_level,
            'avatar' => $this->avatar,
            'resume' => $this->resume_path,
        ]);

        $this->avatarFile = null;
        $this->resumeFile = null;

        session()->flash('message', 'Profile Updated Successfully ✅');
    }

    public function render()
    {
        return view('livewire.profile')
            ->layout('layouts.app');
    }
}
