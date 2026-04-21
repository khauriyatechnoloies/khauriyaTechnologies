@php
use App\Models\Setting;
use App\Models\Course;
use App\Models\Legal;

$settings = Setting::first();

$contactNumbers = $settings->contact_numbers ?? ['+91 8103605971'];
$emails = $settings->emails ?? ['info@company.com'];
$socialLinks = [
'facebook' => $settings->facebook ?? '#',
'instagram' => $settings->instagram ?? '#',
'linkedin' => $settings->linkedin ?? '#',
'twitter' => $settings->twitter ?? '#',
'youtube' => $settings->youtube ?? '#',
'whatsapp' => $settings->whatsapp_number ? 'https://wa.me/'.$settings->whatsapp_number : '#',
];
$logo = $settings->company_logo ? asset('storage/'.$settings->company_logo) : asset('assets/images/logo.png');
$latestCourses = Course::latest()->take(3)->get();

$whatsappNumber = $settings->whatsapp_number ?? '+919582900147';

$message = urlencode("Hi, I would like to know about your services.");
$whatsappUrl = "https://api.whatsapp.com/send?phone={$whatsappNumber}&text={$message}&type=phone_number&app_absent=0";

$whatsappImage = asset('assets/images/whatsapp.png');

// Get all legal pages
$legalPages = Legal::all();
@endphp






<div class="whatsapp_float">
    <a href="{{ $whatsappUrl }}" target="_blank">
        <img src="{{ $whatsappImage }}" alt="Contact via Whatsapp">
    </a>
</div>
<!-- =======================Action box START -->

<!-- =======================Action box END -->


<livewire:partners />

<!-- =======================
Footer START -->

<footer class="pt-5 border-top"
    style="
background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
color: #ffffff;
">
    <div class="container">

        <div class="row g-4">

            <!-- Widget 1 -->
            <div class="col-lg-3">

                <a class="me-0" href="{{ url('/') }}">
                    <img
                        class="light-mode-item"
                        src="{{ $logo }}"
                        alt="{{ $settings->company_name ?? 'Company' }}"
                        style="height: 80px; width: auto; object-fit: contain; display: block;" />

                    <img
                        class="dark-mode-item"
                        src="{{ $logo }}"
                        alt="{{ $settings->company_name ?? 'Company' }}"
                        style="height: 50px; width: auto; object-fit: contain; display: block;" />
                </a>
                <p class="my-3 small">
                    {{ $settings->company_name ?? 'Your Company' }} offers
                    industry-focused training programs designed to help learners and
                    professionals build real-world skills and grow their careers online.
                </p>


            </div>
            <!-- Widget END -->


            <!-- Widget 2 -->
            <div class="col-lg-6">
                <div class="row g-4">

                    <!-- Company -->
                    <div class="col-6 col-md-4">

                        <h5 class="mb-3" style="color: white;">Usefull Links</h5>

                        <ul class="nav flex-column small">
                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ url('/about') }}" wire:navigate>About Us</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ url('/placements') }}" wire:navigate>Placements</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('blogs.index') }}" wire:navigate>Blogs</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('contact') }}" wire:navigate>Contact Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('jobs.coming.soon') }}" wire:navigate>Jobs</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('refer.earn') }}" wire:navigate>Refer& Earn</a>
                            </li>
                        </ul>
                    </div>


                    <!-- Courses -->
                    <div class="col-6 col-md-4">

                        <h5 class="mb-3" style="color: white;">Courses</h5>

                        <ul class="nav flex-column small">

                            @foreach($latestCourses as $course)
                            <li class="nav-item">
                                <a
                                    class="nav-link px-0"
                                    href="{{ route('course.show', $course->slug) }}" wire:navigate>
                                    {{ $course->title }}
                                </a>
                            </li>
                            @endforeach



                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('courses') }}" wire:navigate>
                                    All Courses
                                </a>
                            </li>

                        </ul>

                    </div>


                    <!-- Policies -->
                    <div class=" col-6 col-md-4">

                        <h5 class="mb-3" style="color: white;">Policies</h5>

                        <ul class="nav flex-column small">

                            @foreach($legalPages as $legal)
                            <li class="nav-item">
                                <a class="nav-link px-0" href="{{ route('legal.show', $legal->slug) }}" wire:navigate>{{ $legal->title }}</a>
                            </li>
                            @endforeach

                        </ul>

                    </div>

                </div>
            </div>


            <!-- Widget 3 -->
            <div class="col-lg-3">

                <h5 class="mb-3" style="color: white;">Contact</h5>

                @foreach($contactNumbers as $number)
                <p class="mb-2 small">
                    <strong>Phone:</strong> <span class="ms-2">{{ $number }}</span>
                </p>
                @endforeach @foreach($emails as $email)
                <p class="mb-2 small">
                    <strong>Email:</strong> <span>{{ $email }}</span>
                </p>
                @endforeach

                <ul class="list-inline mb-0 mt-3">
                    @foreach($socialLinks as $key => $link) @if($link)
                    <li class="list-inline-item">
                        <a
                            class="btn btn-sm btn-light shadow-sm px-2 text-{{ $key }}"
                            href="{{ $link }}"
                            target="_blank">
                            <i class="fab fa-{{ $key }}"></i>
                        </a>
                    </li>
                    @endif @endforeach
                </ul>

            </div>

        </div>


        <hr class="mt-4 mb-0">


        <!-- Bottom Footer -->
        <div class="py-3">

            <div class="d-lg-flex justify-content-between align-items-center text-center text-md-start">

                <div class="small ">

                    © 2026
                    <strong>{{ $settings->company_name ?? 'Company' }}</strong>.
                    All Rights Reserved.

                </div>

                <div class="mt-3 mt-lg-0 small">
                    @foreach($legalPages as $legal)
                    <a class="me-3 text-decoration-none" style="color: white;" href="{{ route('legal.show', $legal->slug) }}" wire:navigate>
                        {{ $legal->title }}
                    </a>
                    @endforeach



                </div>

            </div>

        </div>

    </div>
</footer>
<!-- =======================
Footer END -->