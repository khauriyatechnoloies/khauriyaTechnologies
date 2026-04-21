<section>
    <div class="container">
        <!-- Title -->
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fs-1">Most Popular Courses</h2>
                <p class="mb-0">
                    Choose from hundreds of courses from specialist organizations
                </p>
            </div>
        </div>

        <!-- Tabs START -->
        <ul class="nav nav-pills nav-pills-bg-soft justify-content-sm-center mb-4 px-3" id="course-pills-tab" role="tablist">
            @foreach($categories as $index => $category)
            <li class="nav-item me-2 me-sm-5">
                <button class="nav-link mb-2 mb-md-0 {{ $index == 0 ? 'active' : '' }}"
                    id="course-pills-tab-{{ $index }}"
                    data-bs-toggle="pill"
                    data-bs-target="#course-pills-tabs-{{ $index }}"
                    type="button"
                    role="tab"
                    aria-controls="course-pills-tabs-{{ $index }}"
                    aria-selected="{{ $index == 0 ? 'true' : 'false' }}">
                    {{ $category->name }}
                </button>
            </li>
            @endforeach
        </ul>
        <!-- Tabs END -->

        <!-- Tabs content START -->
        <div class="tab-content" id="course-pills-tabContent">
            @foreach($categories as $index => $category)
            <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}"
                id="course-pills-tabs-{{ $index }}"
                role="tabpanel"
                aria-labelledby="course-pills-tab-{{ $index }}">

                <div class="row g-4">
                    @foreach($category->courses as $course)
                    <div class="col-sm-6 col-lg-4 col-xl-4">
                        <div class="card shadow h-100">
                            <!-- Image -->
                            <!-- <img src="{{ $course->thumbnail ? asset('storage/'.$course->thumbnail) : 'assets/images/courses/default.jpg' }}" class="card-img-top" alt="course image"> -->
                            <div class="position-relative overflow-hidden rounded-top"> <img src="{{ asset('storage/'.$course->thumbnail) }}" class="card-img-top premium-img"> <!-- Placement Ribbon -->
                                <div class="placement-badge"> Placement Assistance </div>
                            </div>
                            <div class="card-body p-4 d-flex flex-column"> <!-- Rating -->
                                @if($course->rating && $course->reviews_count)

                                <div class="d-flex align-items-center mb-2">

                                    {{-- Dynamic Small Stars --}}
                                    <div class="rating-stars text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <=floor($course->rating))
                                            <i class="fas fa-star"></i>
                                            @elseif($i - $course->rating < 1)
                                                <i class="fas fa-star-half-alt"></i>
                                                @else
                                                <i class="far fa-star"></i>
                                                @endif
                                                @endfor
                                    </div>

                                    {{-- Dynamic Rating + Reviews --}}
                                    <small class="text-muted ms-2">
                                        {{ number_format($course->rating, 1) }}
                                        ({{ number_format($course->reviews_count) }} Reviews)
                                    </small>

                                </div>

                                @else

                                <div class="mb-2">
                                    <small class="text-muted">No ratings yet</small>
                                </div>

                                @endif
                                <h5 class="fw-bold mb-2"> <a href="{{ route('course.show', $course->slug) }} " class="text-dark text-decoration-none" wire:navigate> {{ $course->title }} </a> </h5> <!-- Short Description -->
                                <p class="text-muted small mb-3 flex-grow-1"> {{ $course->short_description }} </p> <!-- Career Stats --> <!-- <div class="career-highlight p-3 rounded mb-3"> <div class="d-flex justify-content-between small"> <span>Avg Salary</span> <span class="fw-semibold">₹6 - 12 LPA</span> </div> <div class="d-flex justify-content-between small mt-1"> <span>Hiring Partners</span> <span class="fw-semibold">120+</span> </div> </div> --> <!-- Button --> <a href="{{ route('course.show', $course->slug) }}" class="btn brand-btn w-100 rounded-pill" wire:navigate> View Details </a>
                            </div>


                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
        <!-- Tabs content END -->

        <!-- View More Button -->
        <div class="text-center mt-5">
            <a href="{{ route('courses') }} " class="crk-view-btn" wire:navigate>
                View More Courses <i class="bi bi-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>