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

<main>

    <!-- HERO SECTION START -->
    <div class="min-vh-100 d-flex align-items-center position-relative"
        style="background: linear-gradient(135deg, #fff7ef, #ffffff); overflow:hidden;">

        <div class="container py-5">

            <div class="row justify-content-center text-center">

                <div class="col-lg-8">

                    <!-- Badge -->
                    <span class="px-4 py-2 rounded-pill fw-semibold"
                        style="background:#fff0e6;
                               color:#ff7a00;
                               border:1px solid #ffd2b3;
                               font-size:13px;">
                        🚀 Jobs Coming Soon
                    </span>

                    <!-- Title -->
                    <h1 class="fw-bold mt-4 mb-3"
                        style="font-size:42px; line-height:1.2; color:#1a1a1a;">
                        Exciting <span style="color:#ff7a00;">Career Opportunities</span><br>
                        Are Almost Here
                    </h1>

                    <!-- Subtitle -->
                    <p class="text-darke mb-5" style="font-size:16px;">
                        We are preparing high-quality job openings for developers, designers,
                        marketers, and creators. Be the first to apply when we launch.
                    </p>

                    <!-- Countdown -->
                    <div class="d-flex justify-content-center gap-3 flex-wrap mb-5">

                        @foreach(['Days','Hours','Minutes','Seconds'] as $label)
                        <div style="
                            min-width:90px;
                            padding:15px;
                            border-radius:16px;
                            background:#ffffff;
                            border:1px solid #ffe0cc;
                            box-shadow:0 10px 25px rgba(0,0,0,0.05);
                        ">
                            <h3 class="mb-0 fw-bold" style="color:#ff7a00;">10</h3>
                            <small class="text-darke">{{ $label }}</small>
                        </div>
                        @endforeach

                    </div>

                    <!-- Subscribe Card -->
                    <div class="p-4 p-md-5 rounded-4 shadow-sm"
                        style="background:#ffffff;
                               border:1px solid #ffe0cc;">

                        <h5 class="fw-semibold mb-2">
                            🔔 Get Notified Instantly
                        </h5>

                        <p class="text-dark small mb-4">
                            Drop your email and we’ll notify you the moment jobs go live.
                        </p>

                        @if(session('success'))
                        <div class="alert alert-success py-2">
                            {{ session('success') }}
                        </div>
                        @endif

                        <form wire:submit.prevent="subscribe"
                            class="d-flex gap-2 flex-column flex-md-row">

                            <input type="email"
                                class="form-control form-control-lg"
                                placeholder="Enter your email address"
                                wire:model.defer="email"
                                style="border:1px solid #ffd2b3;">

                            <button class="btn btn-lg px-4 fw-semibold"
                                style="
                                    background:linear-gradient(135deg,#ff8c00,#ff5e00);
                                    border:none;
                                    color:white;
                                ">
                                Notify Me
                            </button>

                        </form>

                        @error('email')
                        <small class="text-danger mt-2 d-block">{{ $message }}</small>
                        @enderror

                    </div>

                    <!-- Footer -->
                    <p class="mt-4 text-dark small">
                        We respect your privacy. No spam ever.
                    </p>

                </div>

            </div>

        </div>

    </div>
    <!-- HERO SECTION END -->



   <!-- FAQ + CONTACT SECTION START -->
<section class="py-5" style="background:#ffffff;">

    <div class="container">

        <div class="row g-5">

            <!-- LEFT SIDE – FAQ -->
            <div class="col-lg-7">

                <h2 class="fw-bold mb-4">
                    Frequently Asked Questions
                </h2>

                <div class="accordion" id="faqAccordion">

                    @foreach($faqs as $index => $faq)

                    <div class="accordion-item mb-3 border-0">

                        <h2 class="accordion-header"
                            id="faq-heading-{{ $faq->id }}">

                            <button
                                class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }}"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#faq-collapse-{{ $faq->id }}"
                                aria-expanded="{{ $index === 0 ? 'true' : 'false' }}"
                                style="
                                    background:#fff7ef;
                                    color:#222;
                                    border-radius:12px;
                                    border:1px solid #ffe0cc;
                                    box-shadow:none;
                                ">

                                {{ $faq->question }}

                            </button>

                        </h2>

                        <div id="faq-collapse-{{ $faq->id }}"
                            class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}"
                            data-bs-parent="#faqAccordion">

                            <div class="accordion-body"
                                style="
                                    background:#ffffff;
                                    border-radius:12px;
                                    margin-top:8px;
                                    border:1px solid #f3f3f3;
                                    color:#444;
                                ">
                                {!! $faq->answer !!}
                            </div>

                        </div>

                    </div>

                    @endforeach

                </div>

            </div>

            <!-- RIGHT SIDE – CONTACT / INFO -->
            <!-- RIGHT SIDE – CONTACT / INFO -->
<div class="col-lg-5">

    <div class="p-4 p-md-5 rounded-4 shadow-sm"
        style="background:#fff7ef; border:1px solid #ffe0cc;">

        <h4 class="fw-bold mb-3">
            Need More Information?
        </h4>

        <p style="color:#444;">
            If you have additional questions about our upcoming job
            openings, feel free to reach out. Our team is here to help you.
        </p>

        <hr>

        <!-- Emails -->
        @if(!empty($emails))
        <h6 class="fw-semibold">📧 Email</h6>
        @foreach($emails as $email)
        <p style="color:#444; margin-bottom:5px;">
            <a href="mailto:{{ $email }}" style="color:#ff7a00; text-decoration:none;">
                {{ $email }}
            </a>
        </p>
        @endforeach
        @endif

        <!-- Contact Numbers -->
        @if(!empty($contactNumbers))
        <h6 class="fw-semibold mt-3">📞 Phone</h6>
        @foreach($contactNumbers as $number)
        <p style="color:#444; margin-bottom:5px;">
            <a href="tel:{{ $number }}" style="color:#ff7a00; text-decoration:none;">
               +91-{{ $number }}
            </a>
        </p>
        @endforeach
        @endif

   <!-- Social Links -->
<h6 class="fw-semibold mt-3">🌐 Follow Us</h6>

<div class="d-flex gap-3 mt-3">

    @foreach($socialLinks as $platform => $link)
        @if($link && $link != '#')

            @php
                $icons = [
                    'facebook' => 'fa-brands fa-facebook-f',
                    'instagram' => 'fa-brands fa-instagram',
                    'linkedin' => 'fa-brands fa-linkedin-in',
                    'twitter' => 'fa-brands fa-x-twitter',
                    'youtube' => 'fa-brands fa-youtube',
                ];
            @endphp

            <a href="{{ $link }}" target="_blank"
               class="d-flex align-items-center justify-content-center"
               style="
                    width:42px;
                    height:42px;
                    border-radius:50%;
                    background:#ffffff;
                    border:1px solid #ffd2b3;
                    color:#ff7a00;
                    font-size:16px;
                    transition:0.3s;
               "
               onmouseover="this.style.background='#ff7a00';this.style.color='#fff';"
               onmouseout="this.style.background='#ffffff';this.style.color='#ff7a00';"
            >
                <i class="{{ $icons[$platform] ?? '' }}"></i>
            </a>

        @endif
    @endforeach

</div>

        <a href="{{ route('contact') ?? '#' }}"
            class="btn w-100 mt-4 fw-semibold"
            style="
                background:linear-gradient(135deg,#ff8c00,#ff5e00);
                border:none;
                color:white;
            ">
            Contact Our Team
        </a>

    </div>

</div>

        </div>

    </div>

</section>
<!-- FAQ + CONTACT SECTION END -->
</main>