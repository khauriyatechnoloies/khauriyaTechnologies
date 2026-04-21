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


// Get all legal pages
$legalPages = Legal::all();
@endphp
<main>
    <style>
        /* Contact card design */

        .contact-card {
            transition: all .3s ease;
            border-radius: 12px;
        }

        .contact-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            margin: auto;
            background: #FEF2E7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #F5861F;
        }

        .contact-card:hover .contact-icon {
            background: #F5861F;
            color: white;
        }


        /* CONTACT CARD DESIGN */

        .contact-card {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            transition: all .35s ease;
            background: white;
        }

        /* hover lift */
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 45px rgba(245, 134, 31, 0.25);
        }

        /* reflection effect */
        .contact-card::before {
            content: "";
            position: absolute;
            top: -100%;
            left: -100%;
            width: 200%;
            height: 200%;
            background: linear-gradient(120deg,
                    transparent,
                    rgba(255, 255, 255, 0.45),
                    transparent);
            transform: rotate(25deg);
            transition: 0.6s;
        }

        .contact-card:hover::before {
            top: 100%;
            left: 100%;
        }

        /* icon style */

        .contact-icon {
            width: 70px;
            height: 70px;
            margin: auto;
            background: #FEF2E7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #F5861F;
            transition: all .35s ease;
        }

        /* icon hover */

        .contact-card:hover .contact-icon {
            background: #F5861F;
            color: white;
            transform: rotate(8deg) scale(1.1);
            box-shadow: 0 10px 25px rgba(245, 134, 31, 0.4);
        }

        /* title hover */

        .contact-card h5 {
            transition: .3s;
        }

        .contact-card:hover h5 {
            color: #F5861F;
        }

        /* link hover */

        .contact-card a {
            text-decoration: none;
            color: inherit;
            transition: .3s;
        }

        .contact-card:hover a {
            color: #F5861F;
        }

        /* CONTACT CARD DESIGN */

        .contact-card {
            position: relative;
            overflow: hidden;
            border-radius: 14px;
            transition: all .35s ease;
            background: white;
            cursor: pointer;
        }

        /* hover lift */
        .contact-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px rgba(245, 134, 31, 0.35);
            background: #F5861F;
        }

        /* reflection effect */
        .contact-card::before {
            content: "";
            position: absolute;
            top: -120%;
            left: -120%;
            width: 200%;
            height: 200%;
            background: linear-gradient(120deg,
                    transparent,
                    rgba(255, 255, 255, 0.4),
                    transparent);
            transform: rotate(25deg);
            transition: 0.6s;
        }

        .contact-card:hover::before {
            top: 100%;
            left: 100%;
        }

        /* icon */

        .contact-icon {
            width: 70px;
            height: 70px;
            margin: auto;
            background: #FEF2E7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #F5861F;
            transition: all .35s ease;
        }

        /* icon hover */

        .contact-card:hover .contact-icon {
            background: white;
            color: #F5861F;
            transform: scale(1.15) rotate(8deg);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        /* text color change */

        .contact-card:hover h5,
        .contact-card:hover p,
        .contact-card:hover a {
            color: white !important;
        }

        /* link styling */

        .contact-card a {
            text-decoration: none;
            color: inherit;
            transition: .3s;
        }

        .contact-card a:hover {
            text-decoration: underline;
        }
    </style>

    @section('title', 'Contact Khauriya Technologies - Get Course & Placement Assistance')

    @section('meta_description', 'Contact Khauriya Technologies for course details, career guidance, and placement assistance. Our team is ready to help you start your professional journey.')

    @section('meta_keywords', 'Contact Khauriya Technologies, EdTech contact, placement help support, career guidance, training inquiry')


    <!-- =======================Page Banner START -->
    <section class="d-flex align-items-center position-relative"
        style="
        min-height: 350px;
        background-image:
            linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
            url('{{ asset('assets/images/pattern/06.png') }}');
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        color: #ffffff;
    ">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Title -->
                    <h1 class="text-white">Contact Us</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex justify-content-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>

                        </nav>
                    </div>
                    <p class="mb-0">
                        We’re here to guide you at every step. Whether you have questions about courses, internships, or your career, feel free to reach out. Let’s connect and build your future together.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================Page Banner END -->
    <section class="pt-4">
        <div class="container">
            <div class="row">
                <div class="col-12">

                    <iframe
                        class="w-100 h-400px grayscale rounded"
                        src="{{ $settings->map_url ?? 'https://maps.google.com/maps?q=Noida&t=&z=15&ie=UTF8&iwloc=&output=embed' }}"
                        height="500"
                        style="border:0;"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>

                </div>
            </div>
        </div>
    </section>

    <!-- ======================= CONTACT INFO -->

    <section class="pt-5 pb-5"
        style="background:#FEF2E7 url(assets/images/element/map.svg); background-position:center left; background-size:cover;">

        <div class="container">

            <div class="row">
                <div class="col-lg-8 col-xl-6 text-center mx-auto">

                    <h6 style="color:#F5861F;">Contact us</h6>
                    <h1 class="mb-4">We're here to help!</h1>

                </div>
            </div>

            <div class="row g-4 mt-3">

                <!-- ADDRESS CARD -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg text-center h-100 contact-card">
                        <div class="card-body p-5">
                            <div class="contact-icon mb-4">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <h5 class="mb-3">Office Address</h5>
                            <p class="mb-0">
                                {!! nl2br(e($settings->address ?? 'No address found')) !!}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- PHONE CARD -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg text-center h-100 contact-card">
                        <div class="card-body p-5">
                            <div class="contact-icon mb-4">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <h5 class="mb-3">Call Us</h5>
                            <p class="mb-0">
                                @if(!empty($settings->contact_numbers))
                                @foreach($settings->contact_numbers as $number)
                                <a href="tel:{{ $number }}">{{ $number }}</a>@if(!$loop->last), @endif
                                @endforeach
                                @else
                                No contact number found
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- EMAIL CARD -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-lg text-center h-100 contact-card">
                        <div class="card-body p-5">
                            <div class="contact-icon mb-4">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <h5 class="mb-3">Email Us</h5>
                            <p class="mb-0">
                                @if(!empty($settings->emails))
                                @foreach($settings->emails as $email)
                                <a href="mailto:{{ $email }}">{{ $email }}</a>@if(!$loop->last), <br>@endif
                                @endforeach
                                @else
                                No email found
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <!-- ======================= CONTACT FORM -->

    <section>

        <div class="container">

            <div class="row g-4 g-lg-0 align-items-center">

                <!-- IMAGE -->

                <div class="col-md-6 text-center">

                    <img src="assets/images/element/contact.svg"
                        class="h-400px"
                        alt="contact">

                </div>

                <!-- FORM -->

                <div class="col-md-6">

                    <h2 class="mt-4 mt-md-0">Let's talk</h2>

                    <p>
                        If you have questions about our courses, training programs or placements,
                        send us a message and our team will contact you shortly.
                    </p>

                    <form wire:submit.prevent="submit">

                        <div class="row">

                            <!-- Row 1 -->
                            <div class="col-md-6 mb-4 bg-light-input">
                                <label class="form-label">Full Name *</label>
                                <input type="text"
                                    class="form-control form-control-lg"
                                    wire:model.defer="student_name"
                                    placeholder="Enter your full name">
                                @error('student_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4 bg-light-input">
                                <label class="form-label">Email Address *</label>
                                <input type="email"
                                    class="form-control form-control-lg"
                                    wire:model.defer="email"
                                    placeholder="Enter your email">
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Row 2 -->
                            <div class="col-md-6 mb-4 bg-light-input">
                                <label class="form-label">Contact Number *</label>
                                <input type="text"
                                    class="form-control form-control-lg"
                                    wire:model.defer="contact_number"
                                    placeholder="Enter your phone number">
                                @error('contact_number')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4 bg-light-input">
                                <label class="form-label">Course Interested *</label>
                                <select class="form-control form-control-lg"
                                    wire:model.defer="course_interested">

                                    <option value="">Select Course</option>

                                    @foreach($courses as $course)
                                    <option value="{{ $course->title }}">
                                        {{ $course->title }}
                                    </option>
                                    @endforeach
                                </select>

                                @error('course_interested')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Message Full Width -->
                            <div class="col-12 mb-4 bg-light-input">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control"
                                    rows="4"
                                    wire:model.defer="message"
                                    placeholder="Write your message here..."></textarea>
                                @error('message')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Declaration -->
                            <div class="col-12 mb-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        wire:model.defer="declaration"
                                        id="declaration" required>

                                    <label class="form-check-label" for="declaration">
                                        I hereby declare that the information provided is true and correct. *
                                    </label>
                                </div>

                                @error('declaration')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 d-grid">
                                <button type="submit"
                                    class="btn btn-lg text-white"
                                    style="background:#F5861F;border:none;"
                                    wire:loading.attr="disabled">

                                    <span wire:loading.remove>Send Message</span>
                                    <span wire:loading>Sending...</span>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </section>

</main>