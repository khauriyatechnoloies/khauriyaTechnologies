@php
use App\Models\Setting;

$settings = Setting::first();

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

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>@yield('title', config('app.name'))</title>

    {{-- FIXED META TAGS --}}
    <meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keywords')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ $favicon }}">
<style>
#preloader {
    position: fixed;
    width: 100%;
    height: 100%;
    background: #ffffff;
    top: 0;
    left: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.6s ease, visibility 0.6s ease;
}

#preloader.hide {
    opacity: 0;
    visibility: hidden;
}

.preloader-logo {
    width: 120px;
    animation: pulse 1.5s infinite ease-in-out;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.7; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); opacity: 0.7; }
}
</style>
    @include('includes.links')
    @livewireStyles
    
    {{-- Google Analytics --}}
    @if(!empty($settings->google_analytics_code))
        {!! $settings->google_analytics_code !!}
    @endif
</head>

<body>
    {{-- PRELOADER --}}
    <!--<div id="preloader">-->
    <!--    <div class="preloader-inner">-->
    <!--        <img src="{{ $logo }}" alt="Loading..." class="preloader-logo">-->
    <!--    </div>-->
    <!--</div>-->

    {{-- HEADER --}}
    @include('partials.header')

    {{-- PAGE CONTENT --}}
    {{ $slot }}

    {{-- FOOTER --}}
    @include('partials.footer')

    {{-- LOGIN MODAL --}}
    @livewire('auth.phone-login')

    @livewireScripts
    @include('includes.scripts')

    {{-- CLOSE LOGIN MODAL --}}
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('closeModal', () => {
                const modalEl = document.getElementById('loginModal');
                const modal = bootstrap.Modal.getInstance(modalEl);
                if (modal) modal.hide();
            });
        });
    </script>

    {{-- SUCCESS TOAST --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        window.addEventListener('show-success', event => {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: event.detail.message,
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const elements = document.querySelectorAll(".scroll-animate");

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {

                    if (entry.isIntersecting) {
                        entry.target.classList.add("animate__animated");
                        entry.target.style.opacity = "1";
                        observer.unobserve(entry.target);
                    }

                });
            }, {
                threshold: 0.2
            });

            elements.forEach(el => observer.observe(el));

        });
    </script>
<script>
window.addEventListener("load", function() {
    const preloader = document.getElementById("preloader");
    setTimeout(() => {
        preloader.classList.add("hide");
    }, 500); // thoda smooth delay
});
</script>
</body>

</html>