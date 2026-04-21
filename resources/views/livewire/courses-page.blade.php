@section('title', 'Professional Courses - Khauriya Technologies')

@section('meta_description', 'Explore industry-focused professional courses at Khauriya Technologies. Get practical training and 100% placement assistance to boost your career.')

@section('meta_keywords', 'IT courses, professional training, job oriented courses, placement courses, Khauriya Technologies courses')


<!-- **************** MAIN CONTENT START **************** -->
<main>

    <!-- =======================Page Banner START -->
    <section class="d-flex align-items-center position-relative"
        style="
        min-height: 350px;
        background: linear-gradient(
            rgba(0,0,0,0.35),
            rgba(0,0,0,0.35)
        ),
        url('assets/images/pattern/06.png') no-repeat center center;
        background-size: cover;
        color: #ffffff;
    ">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <!-- Title -->
                    <h1 class="text-white">Courses</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex justify-content-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Courses </li>
                            </ol>
                        </nav>
                    </div>
                    <p class="mb-0">
                        Our courses are designed to help you learn practical skills and grow in your career. Start your learning journey with us and build a strong foundation for your future
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================Page Banner END -->

    <!-- =======================Page content START -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Main content START -->
                <div class="col-lg-8 col-xl-9">

                    <!-- Search option START -->
                    <div class="row mb-4 align-items-center">
                        <!-- Search bar -->
                        <div class="col-xl-6">
                            <div class="border rounded p-2">
                                <div class="input-group input-borderless">
                                    <input class="form-control me-1"
                                        type="search"
                                        placeholder="Find your course"
                                        wire:model.live="search">

                                    <!-- <button type="button" class="btn btn-primary mb-0">
                                        <i class="fas fa-search"></i>
                                    </button> -->
                                </div>
                            </div>
                        </div>

                        <!-- Select option -->
                        <div class="col-xl-3 mt-3 mt-xl-0">
                            <form class="border rounded p-2 input-borderless">
                                <select class="form-select form-select-sm border-0"
                                    wire:model.live="sort">

                                    <option value="">Most Viewed</option>
                                    <option value="latest">Recently Added</option>
                                    <option value="popular">Most Popular</option>
                                    <option value="rating">Top Rated</option>

                                </select>
                            </form>
                        </div>

                        <!-- Content -->
                        <div class="col-12 col-xl-3 d-flex justify-content-between align-items-center mt-3 mt-xl-0">
                            <!-- Advanced filter responsive toggler START -->
                            <button class="btn btn-primary mb-0 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
                                <i class="fas fa-sliders-h me-1"></i> Show filter
                            </button>
                            <!-- Advanced filter responsive toggler END -->
                            <p class="mb-0 text-end">
                                Showing
                                {{ $courses->firstItem() ?? 0 }}
                                -
                                {{ $courses->lastItem() ?? 0 }}
                                of
                                {{ $courses->total() }} results
                            </p>
                        </div>

                    </div>
                    <!-- Search option END -->


                    <!-- Course Grid START -->
                    <div class="row g-4"> @foreach($courses as $course) <div class="col-sm-6 col-xl-4">
                            <div class="card premium-card border-0 h-100"> <!-- Image -->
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
                        </div> @endforeach
                    </div> <!-- Course Grid END -->
                    <div class="col-12">
                        <nav class="mt-4 d-flex justify-content-center" aria-label="navigation">

                            <ul class="pagination pagination-primary-soft d-inline-block d-md-flex rounded mb-0">

                                {{-- Previous --}}
                                @if ($courses->onFirstPage())
                                <li class="page-item mb-0 disabled">
                                    <span class="page-link"><i class="fas fa-angle-double-left"></i></span>
                                </li>
                                @else
                                <li class="page-item mb-0">
                                    <button wire:click="previousPage" class="page-link">
                                        <i class="fas fa-angle-double-left"></i>
                                    </button>
                                </li>
                                @endif


                                {{-- Page Numbers --}}
                                @for ($i = 1; $i <= $courses->lastPage(); $i++)
                                    <li class="page-item mb-0 {{ $courses->currentPage() == $i ? 'active' : '' }}">
                                        <button wire:click="gotoPage({{ $i }})" class="page-link">
                                            {{ $i }}
                                        </button>
                                    </li>
                                    @endfor


                                    {{-- Next --}}
                                    @if ($courses->hasMorePages())
                                    <li class="page-item mb-0">
                                        <button wire:click="nextPage" class="page-link">
                                            <i class="fas fa-angle-double-right"></i>
                                        </button>
                                    </li>
                                    @else
                                    <li class="page-item mb-0 disabled">
                                        <span class="page-link">
                                            <i class="fas fa-angle-double-right"></i>
                                        </span>
                                    </li>
                                    @endif

                            </ul>

                        </nav>
                    </div>
                </div>
                <!-- Main content END -->

                <!-- Right sidebar START -->
                <div class="col-lg-4 col-xl-3">
                    <!-- Responsive offcanvas body START -->
                    <div class="offcanvas-lg offcanvas-end" tabindex="-1" id="offcanvasSidebar">
                        <div class="offcanvas-header bg-light">
                            <h5 class="offcanvas-title" id="offcanvasNavbarLabel">Advance Filter</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#offcanvasSidebar" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body p-3 p-lg-0">
                            <form>
                                <!-- Category START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <h4 class="mb-3">Category</h4>

                                    <div class="col-12">

                                        @foreach($categories as $cat)
                                        <div class="d-flex justify-content-between align-items-center mb-2">

                                            <div class="form-check">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    value="{{ $cat->id }}"
                                                    wire:model.live="category"
                                                    id="cat-{{ $cat->id }}">

                                                <label class="form-check-label" for="cat-{{ $cat->id }}">
                                                    {{ $cat->name }}
                                                </label>
                                            </div>

                                            <!-- ✅ COUNT -->
                                            <span class="small">({{ $cat->courses_count }})</span>

                                        </div>
                                        @endforeach

                                    </div>
                                </div>
                                <!-- Category END -->

                                <!-- Price START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <!-- Title -->
                                    <h4 class="mb-3">Price Level</h4>
                                    <ul class="list-inline mb-0">

                                        <li class="list-inline-item">
                                            <input type="radio" class="btn-check"
                                                name="price"
                                                value=""
                                                wire:model.live="price"
                                                id="price-all">

                                            <label class="btn btn-light btn-primary-soft-check" for="price-all">
                                                All
                                            </label>
                                        </li>

                                        <li class="list-inline-item">
                                            <input type="radio" class="btn-check"
                                                name="price"
                                                value="free"
                                                wire:model.live="price"
                                                id="price-free">

                                            <label class="btn btn-light btn-primary-soft-check" for="price-free">
                                                Free
                                            </label>
                                        </li>

                                        <li class="list-inline-item">
                                            <input type="radio" class="btn-check"
                                                name="price"
                                                value="paid"
                                                wire:model.live="price"
                                                id="price-paid">

                                            <label class="btn btn-light btn-primary-soft-check" for="price-paid">
                                                Paid
                                            </label>
                                        </li>

                                    </ul>
                                </div>
                                <!-- Price END -->

                                <!-- Skill level START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <!-- Title -->
                                    <h4 class="mb-3">Skill level</h4>
                                    <ul class="list-inline mb-0">
                                        <!-- Item -->
                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="beginner"
                                                wire:model.live="level"
                                                id="level-1">
                                            <label class="btn btn-light btn-primary-soft-check" for="level-1">Beginner</label>
                                        </li>

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="intermediate"
                                                wire:model.live="level"
                                                id="level-2">
                                            <label class="btn btn-light btn-primary-soft-check" for="level-2">Intermediate</label>
                                        </li>

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="advanced"
                                                wire:model.live="level"
                                                id="level-3">
                                            <label class="btn btn-light btn-primary-soft-check" for="level-3">Advanced</label>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Skill level END -->

                                <!-- Language START -->
                                <div class="card card-body shadow p-4 mb-4">
                                    <!-- Title -->
                                    <h4 class="mb-3">Language</h4>
                                    <ul class="list-inline mb-0 g-3">

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="english"
                                                wire:model.live="language"
                                                id="lang-1">

                                            <label class="btn btn-light btn-primary-soft-check" for="lang-1">
                                                English
                                            </label>
                                        </li>

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="hindi"
                                                wire:model.live="language"
                                                id="lang-2">

                                            <label class="btn btn-light btn-primary-soft-check" for="lang-2">
                                                Hindi
                                            </label>
                                        </li>

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="spanish"
                                                wire:model.live="language"
                                                id="lang-3">

                                            <label class="btn btn-light btn-primary-soft-check" for="lang-3">
                                                Spanish
                                            </label>
                                        </li>

                                        <li class="list-inline-item mb-2">
                                            <input type="checkbox" class="btn-check"
                                                value="bengali"
                                                wire:model.live="language"
                                                id="lang-4">

                                            <label class="btn btn-light btn-primary-soft-check" for="lang-4">
                                                Bengali
                                            </label>
                                        </li>

                                    </ul>
                                </div>
                                <!-- Language END -->
                            </form><!-- Form End -->
                        </div>

                        <!-- Button -->
                        <!-- <div class="d-grid p-2 p-lg-0 text-center">
                            <button class="btn btn-primary mb-0">Filter Results</button>
                        </div> -->

                    </div>
                    <!-- Responsive offcanvas body END -->
                </div>
                <!-- Right sidebar END -->
            </div><!-- Row END -->
        </div>
    </section>
    <!-- =======================Page content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->