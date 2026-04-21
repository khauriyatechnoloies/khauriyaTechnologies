@section('title', $course->title . ' - Khauriya Technologies')
@section('title', $course->meta_title ?? $course->title)

@section('meta_description', $course->meta_description ?? 'Best professional course at Khauriya Technologies with placement support.')

@section('meta_keywords', $course->meta_keywords ?? 'IT course, job training, placement assistance')


<!-- **************** MAIN CONTENT START **************** -->
<main>
    <section class="course-hero py-5"
        style="background: linear-gradient(135deg,#fff7f0,#ffe8d6); padding:80px 0;">

        <div class="container">
            <div class="row align-items-center">

                <!-- LEFT CONTENT -->
                <div class="col-lg-7">

                    <h1 class="fw-bold mb-3"
                        style="font: size 48px; line-height:1.2; color:#1a1a1a;">
                        {{ $course->title }}
                    </h1>

                    <!-- <p class="mb-3 fw-semibold"
                        style="color:#ff6b00; font-size:18px;">
                        ⭐ {{ number_format($course->rating,1) }}
                    </p> -->

                    <!-- <p class="lead mb-4"
                        style="font-size:18px; color:#555; max-width:600px;">
                        {{ $course->short_description }}
                    </p> -->

                    <!-- Stats -->
                    <!-- <div class="row text-center text-lg-start mb-4"
                        style="background:#ffffff; padding:22px; border-radius:18px; box-shadow:0 12px 30px rgba(255,107,0,0.08); border:1px solid #ffe0cc;">

                        <div class="col-4">
                            <h5 style="color:#ff6b00; font-weight:700; font-size:20px;">303,154+</h5>
                            <small style="color:#777;">Students placed</small>
                        </div>

                        <div class="col-4">
                            <h5 style="color:#ff6b00; font-weight:700; font-size:20px;">4,870+</h5>
                            <small style="color:#777;">Hiring Companies</small>
                        </div>

                        <div class="col-4">
                            <h5 style="color:#ff6b00; font-weight:700; font-size:20px;">94,531+</h5>
                            <small style="color:#777;">Non IT Students placed</small>
                        </div>

                    </div> -->

                    <p style="color:#555; line-height:1.7;">
                        {!! $course->long_description !!}
                    </p>




                    <!-- Buttons -->
                    <div class="d-flex gap-3 flex-wrap">

                        <button class="btn" data-bs-toggle="modal"
                            data-bs-target="#enquiryModal"
                            style="background:#ff6b00; color:#fff; padding:12px 30px; border-radius:35px; font-weight:600; box-shadow:0 8px 20px rgba(255,107,0,0.35); border:none;">
                            Enroll For Demo Class
                        </button>


                        <a href="{{ route('checkout', $course->slug) }}"
                            class="btn btn-success"
                            style=" color:#fff; padding:12px 30px; border-radius:35px; font-weight:600; box-shadow:0 8px 20px rgba(255,140,66,0.35);">
                            Buy Now
                        </a>

                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="col-lg-5 text-center mt-4 mt-lg-0">

                    @php
                    $thumbnail = $course->thumbnail
                    ? asset('storage/' . $course->thumbnail)
                    : asset('assets/images/courses/default.jpg');
                    @endphp

                    <img src="{{ $thumbnail }}"
                        class="img-fluid"
                        style="
        width:100%;
        max-width:520px;
        height:350px;
        object-fit:cover;
        border-radius:30px;
        box-shadow:0 25px 60px rgba(255,107,0,0.18);
        transition:0.4s ease;
    "
                        onmouseover="this.style.transform='scale(1.05)'"
                        onmouseout="this.style.transform='scale(1)'"
                        alt="{{ $course->title }}">

                </div>

            </div>
        </div>
    </section>


    <!-- =======================Page content START -->
    <section class="pt-3 pt-xl-5">
        <div class="container" data-sticky-container>
            <div class="row g-4">
                <!-- Main content START -->
                <div class="col-xl-12">

                    <div class="row g-4">


                        <!-- Curriculum START -->
                        <div class="col-12">
                            <div class="card border rounded-3">
                                <!-- Card header START -->
                                <div class="card-header border-bottom">
                                    <h3 class="mb-0">Curriculum</h3>
                                </div>
                                <!-- Card header END -->

                                <!-- Card body START -->
                                <div class="card-body">
                                    <div class="accordion" id="curriculumAccordion">
                                        @php $chapter_number = 1; @endphp
                                        @foreach($course->chapters as $chapter)
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading{{ $chapter->id }}">
                                                <button class="accordion-button collapsed curriculum-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $chapter->id }}" aria-expanded="false" aria-controls="collapse{{ $chapter->id }}">
                                                    {{ $chapter_number }}. {{ $chapter->title }} ({{ count($chapter->topics) }} lectures)
                                                </button>
                                            </h2>
                                            <div id="collapse{{ $chapter->id }}" class="accordion-collapse collapse" aria-labelledby="heading{{ $chapter->id }}" data-bs-parent="#curriculumAccordion">
                                                <div class="accordion-body">
                                                    @php $topic_number = 1; @endphp
                                                    @foreach($chapter->topics as $topic)
                                                    <p class="mb-1">{{ $chapter_number }}.{{ $topic_number }} {{ $topic['topic'] ?? 'Untitled Topic' }}</p>
                                                    @php $topic_number++; @endphp
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @php $chapter_number++; @endphp
                                        @endforeach
                                    </div>

                                    <!-- See more / See less button -->
                                    @if(count($course->chapters) > 3)
                                    <a class="btn btn-link mt-3" data-bs-toggle="collapse" href="#curriculumAccordion" role="button" aria-expanded="false" aria-controls="curriculumAccordion" style="color:#ff6600;">
                                        See more / See less
                                    </a>
                                    @endif
                                </div>
                                <!-- Card body END -->
                            </div>
                        </div>
                        <!-- Curriculum END -->

                        <!-- Custom CSS -->


                        <!-- Main content START -->
                        <!-- FAQ START -->
                        <div class="col-12">
                            <div class="card border rounded-3">
                        
                                <!-- Card header -->
                                <div class="card-header border-bottom">
                                    <h3 class="mb-0">Frequently Asked Questions</h3>
                                </div>
                        
                                <!-- Card body -->
                                <div class="card-body">
                                    <div class="accordion" id="faqAccordion">
                        
                                        @foreach($course->faqs->sortBy('order') as $index => $faq)
                        
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="faq-heading-{{ $faq->id }}">
                                                <button
                                                    class="accordion-button curriculum-btn {{ $index != 0 ? 'collapsed' : '' }}"
                                                    type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#faq-collapse-{{ $faq->id }}"
                                                    aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                                                    aria-controls="faq-collapse-{{ $faq->id }}">
                        
                                                    {{ $faq->question }}
                                                </button>
                                            </h2>
                        
                                            <div
                                                id="faq-collapse-{{ $faq->id }}"
                                                class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                                aria-labelledby="faq-heading-{{ $faq->id }}"
                                                data-bs-parent="#faqAccordion">
                        
                                                <div class="accordion-body">
                                                    {!! $faq->answer !!}
                                                </div>
                                            </div>
                                        </div>
                        
                                        @endforeach
                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ END -->
                        <!-- Main content END -->
                    </div>
                </div>
                <!-- Main content END -->



            </div><!-- Row END -->
        </div>
    </section>
    <!-- =======================
Page content END -->
    @if($course->certificate)

    <div class="modal fade" id="certificateModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Course Completion Certificate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-3">

                    <!-- Temporary Certificate Image -->
                    <img src="https://images.unsplash.com/photo-1581090700227-4c4f50a3e3f2?auto=format&fit=crop&w=1200&q=80"
                        class="img-fluid rounded shadow-sm"
                        alt="Sample Certificate">

                    <p class="mt-3 text-muted small">
                        This is a sample certificate. You will receive a personalized
                        certificate after successfully completing the course.
                    </p>

                </div>
            </div>
        </div>
    </div>

    @endif

    <!-- ================= Modal Start ================= -->
    <div wire:ignore.self
        class="modal fade"
        id="enquiryModal"
        tabindex="-1"
        aria-hidden="true">

        <dfreiv class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">

                <!-- Modal Header -->
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">
                        Course Enquiry Form
                    </h5>
                    <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body p-4">

                    <form wire:submit.prevent="submit">

                        <div class="row">

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Full Name *</label>
                                <input type="text"
                                    class="form-control form-control-lg"
                                    wire:model.defer="student_name"
                                    placeholder="Enter your full name">
                                @error('student_name')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Email Address *</label>
                                <input type="email"
                                    class="form-control form-control-lg"
                                    wire:model.defer="email"
                                    placeholder="Enter your email">
                                @error('email')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Contact Number *</label>
                                <input type="text"
                                    class="form-control form-control-lg"
                                    wire:model.defer="contact_number"
                                    placeholder="Enter your phone number">
                                @error('contact_number')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Course Interested *</label>
                                <select class="form-control form-control-lg"
                                    wire:model.defer="course_interested">

                                    <option value="{{ $course->title }}">
                                        {{ $course->title }}
                                    </option>

                                </select>

                                @error('course_interested')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label">Message *</label>
                                <textarea class="form-control"
                                    rows="4"
                                    wire:model.defer="message"
                                    placeholder="Write your message here..."></textarea>
                                @error('message')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12 mb-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                        type="checkbox"
                                        wire:model.defer="declaration"
                                        id="declaration">

                                    <label class="form-check-label" for="declaration">
                                        I hereby declare that the information provided is true and correct. *
                                    </label>
                                </div>

                                @error('declaration')
                                <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-12 d-grid">
                                <button type="submit"
                                    class="btn btn-outline-primary px-4"
                                    wire:loading.attr="disabled">

                                    <span wire:loading.remove>Send Message</span>
                                    <span wire:loading>Sending...</span>
                                </button>
                            </div>

                        </div>

                    </form>

                </div>

            </div>
        </dfreiv>
    </div>
    <!-- ================= Modal End ================= -->
    <script>
        window.addEventListener('close-modal', () => {
            var modal = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
            modal.hide();
        });
    </script>
</main>
<!-- **************** MAIN CONTENT END **************** -->