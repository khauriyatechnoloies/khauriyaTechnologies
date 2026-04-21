@php
use App\Models\Setting;

$settings = cache()->remember('settings', 3600, function () {
return Setting::first();
});

$contactNumbers = $settings->contact_numbers ?? ['+91 8103605971'];
$emails = $settings->emails ?? ['info@company.com'];

$socialLinks = [
'facebook' => $settings->facebook ?? '#',
'instagram' => $settings->instagram ?? '#',
'linkedin' => $settings->linkedin ?? '#',
'twitter' => $settings->twitter ?? '#',
'youtube' => $settings->youtube ?? '#',
];

$logo = $settings->company_logo
? asset('storage/'.$settings->company_logo)
: asset('assets/images/logo.png');

$favicon = $settings->favicon
? asset('storage/'.$settings->favicon)
: asset('assets/images/favicon.ico');
@endphp

<!-- Favicon -->
<link rel="icon" href="{{ $favicon }}" type="image/png">

@php
use App\Models\Coupon;

$referral = cache()->remember('active_coupon', 600, function () {
return Coupon::where('is_active', 1)
->where(function ($q) {
$q->whereNull('expires_at')
->orWhere('expires_at', '>=', now());
})
->orderBy('created_at', 'desc')
->first();
});
@endphp

<!-- Running Top Referral Header START -->
@if($referral)
<div style="background:#000; color:#fff; padding:8px 0; font-size:14px; position:relative; z-index:999;" wire:ignore>

    <marquee behavior="scroll" direction="left" scrollamount="6"
        onmouseover="this.stop();" onmouseout="this.start();">

        🎉 Refer a friend & get

        @if($referral->type === 'percent')
        <strong style="color:#ffcc00;">
            {{ $referral->value }}% OFF
        </strong>
        @else
        <strong style="color:#ffcc00;">
            ₹{{ $referral->value }} OFF
        </strong>
        @endif

        on your next course!

        &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;

        Use Code:

        <span style="background:#ffcc00; color:#000; padding:4px 12px; border-radius:20px; font-weight:600;">
            {{ $referral->code }}
        </span>

        &nbsp;&nbsp;&nbsp; | &nbsp;&nbsp;&nbsp;

        🚀 Limited Time Offer – Start Learning Today!

    </marquee>

</div>
@endif
<!-- Running Top Referral Header END -->


<!-- Top header START -->
<div class="navbar-top py-2"
    style="background: linear-gradient(135deg, #E44A0C, #F2711F); color: white; font-size: 13px;"
    wire:ignore.self>

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center">

            <!-- LEFT SIDE -->
            <div class="flex-grow-1 overflow-auto">
                <ul class="nav flex-nowrap align-items-center mb-0"
                    style="white-space: nowrap;">

                    @if($settings->office_timing)
                    <li class="nav-item me-3">
                        <span><i class="far fa-clock me-1"></i>{{ $settings->office_timing }}</span>
                    </li>
                    @endif

                    @foreach($contactNumbers as $number)
                    <li class="nav-item me-3">
                        <span><i class="fas fa-phone-alt me-1"></i>{{ $number }}</span>
                    </li>
                    @endforeach

                    @foreach($emails as $email)
                    <li class="nav-item me-3">
                        <span><i class="fas fa-envelope me-1"></i>{{ $email }}</span>
                    </li>
                    @endforeach

                </ul>
            </div>

            <!-- RIGHT SIDE -->
            <ul class="list-unstyled d-flex mb-0 ms-2" wire:ignore>
                @foreach($socialLinks as $key => $link)
                @if(!empty($link))
                <li>
                    <a class="px-2 text-white" href="{{ $link }}" target="_blank">
                        <i class="fab fa-{{ $key }}"></i>
                    </a>
                </li>
                @endif
                @endforeach
            </ul>

        </div>
    </div>
</div>
<!-- Top header END -->


<!-- HEADER START -->
<header class="navbar-light navbar-sticky">

    <nav class="navbar navbar-expand-lg">

        <div class="container">

            <!-- LOGO -->
            <a class="navbar-brand" href="{{ url('/') }}" wire:ignore>
                <img src="{{ $logo }}"
                    alt="{{ $settings->company_name ?? 'Company' }}"
                    style="height:50px; width:auto; object-fit:contain;">
            </a>

            <!-- TOGGLE -->
            <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarMenu" wire:ignore.self>

                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}" wire:navigate><b>Home</b></a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about') }}" wire:navigate><b>About Us</b></a>
                    </li>

                    <!-- COURSES -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <b>Courses</b>
                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="{{ route('courses') }}" wire:navigate>
                                    All Courses
                                </a>
                            </li>

                            @php
                            $courses = cache()->remember('nav_courses', 3600, function () {
                            return \App\Models\Course::latest()->take(5)->get();
                            });
                            @endphp

                            @foreach($courses as $course)
                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('course.show', $course->slug) }}">
                                    {{ $course->title }}
                                </a>
                            </li>
                            @endforeach

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('blogs.index') }}" wire:navigate><b>Blog</b></a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('refer.earn') }}" wire:navigate>
                            <b>Refer & <span class="badge bg-success text-white">₹ Earn</span></b>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('jobs.coming.soon') }}" wire:navigate>
                            <b>Jobs</b>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark"
                                style="font-size:10px;">
                                Soon
                            </span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/placements') }}" wire:navigate><b>Placements</b></a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}" wire:navigate><b>Contact</b></a>
                    </li>

                </ul>

                <!-- LOGIN / USER -->
                <div class="ms-lg-3 mt-3 mt-lg-0 mx-4 mb-4 mb-md-0" wire:ignore.self>

                    @auth

                    <div class="dropdown">

                        <a class="avatar avatar-sm p-0"
                            href="#"
                            id="profileDropdown"
                            wire:ignore
                            data-bs-toggle="dropdown">

                            <img class="rounded-circle border-2 border-warning shadow-sm"
                                src="{{ auth()->user()->avatar 
            ? asset('storage/'.auth()->user()->avatar).'?v='.time() 
            : asset('assets/images/avatar/01.jpg') }}"
                                style="width:40px; height:40px; object-fit:cover;">
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow pt-3 border-0"
                            aria-labelledby="profileDropdown"
                            style="min-width:260px;">

                            <li class="px-3 mb-3 d-flex align-items-center">
                                <div class="avatar me-3">
                                    <img class="avatar-img rounded-circle shadow"
                                        src="{{ auth()->user()->avatar 
                                        ? asset('storage/'.auth()->user()->avatar).'?v='.time() 
                                        : asset('assets/images/avatar/01.jpg') }}"
                                        style="width:35px; height:35px; object-fit:cover;">
                                </div>
                                <div>
                                    <a class="h6 mb-0 d-block text-dark">
                                        {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}
                                    </a>
                                    <p class="small m-0 text-muted">
                                        {{ auth()->user()->email }}
                                    </p>
                                </div>
                            </li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li><a class="dropdown-item" href="{{ url('profile') }}">Edit Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('my.courses') }}">My Courses</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-white bg-danger">
                                        Sign Out
                                    </button>
                                </form>
                            </li>

                        </ul>
                    </div>

                    @else

                    <button class="btn btn-primary mb-0 text-white"
                        data-bs-toggle="modal"
                        data-bs-target="#loginModal">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </button>

                    @endauth

                </div>

            </div>
        </div>
    </nav>
</header>


<!-- LOGIN AUTO OPEN -->
@if (session('open_login'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('loginModal');
        if (modalEl) new bootstrap.Modal(modalEl).show();
    });
</script>
@endif


<!-- LIVEWIRE EVENTS -->
<script>
    document.addEventListener('livewire:init', () => {

        Livewire.on('loginSuccess', () => {
            const modalEl = document.getElementById('loginModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            window.dispatchEvent(new CustomEvent('profile-updated'));
        });

    });
</script>

<script>
    document.addEventListener('livewire:load', function() {

        function initProfileDropdown() {
            var el = document.getElementById('profileDropdown');
            if (!el) return;

            if (el._dropdown) el._dropdown.dispose();

            el._dropdown = new bootstrap.Dropdown(el, {
                autoClose: true
            });
        }

        initProfileDropdown();

        Livewire.hook('message.processed', () => {
            initProfileDropdown();
        });

    });
</script>