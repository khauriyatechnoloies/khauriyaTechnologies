<section class="testimonial-section">

    <div class="container">

        <div class="row mb-5 testimonial-title text-center">
            <div class="col-12">
                <h2>What Our Students Say</h2>
                <p>Real experiences from students who built their careers with Khauriya Technologies.</p>
            </div>
        </div>

        <div class="row">

            <div class="tiny-slider arrow-round arrow-hover">

                <div class="tiny-slider-inner"
                    data-autoplay="true"
                    data-arrow="true"
                    data-dots="false"
                    data-items="3"
                    data-items-lg="2"
                    data-items-sm="1">
                    @foreach($testimonials as $testimonial)
                    <div>
                        <div class="testimonial-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <img
                                        loading="lazy"
                                        decoding="async"
                                        class="avatar-img"
                                        width="60"
                                        height="60"
                                        style="object-fit:cover;"
                                        src="{{ $testimonial->image 
                                            ? asset('storage/' . $testimonial->image) 
                                            : asset('assets/images/avatar/01.jpg') }}"
                                        alt="{{ $testimonial->name }}">
                                    <div class="ms-3">
                                        <h6 class="mb-0">{{ $testimonial->name }}</h6>

                                        {{-- Course name show karega --}}
                                        <small>
                                            {{ $testimonial->course?->title ?? 'Student' }}
                                        </small>
                                    </div>
                                </div>

                                
                            </div>

                            <p class="testimonial-text">
                                {{ $testimonial->review }}
                            </p>
                            {{-- Dynamic Rating --}}
                                <div class="testimonial-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $testimonial->rating ? '' : 'text-muted' }}"></i>
                                        @endfor
                                </div>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>

<!-- ======================= Testimonials END ======================= -->