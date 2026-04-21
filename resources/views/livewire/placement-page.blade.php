@section('title', 'Student Placements - Khauriya Technologies Success Stories')

@section('meta_description', 'Explore successful student placements by Khauriya Technologies. We provide professional training and strong placement assistance to help students secure top jobs.')

@section('meta_keywords', 'Student placements, placement assistance, job success stories, EdTech placements, Khauriya Technologies placement')


<div>
    <main>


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
                        <h1 class="text-white">Placement</h1>
                        <!-- Breadcrumb -->
                        <div class="d-flex justify-content-center">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Placement</li>

                            </nav>
                        </div>

                        <p class="mb-0">
                            Discover how our students are getting placed in top companies with strong packages and growth opportunities. Get insights into placement drives, interview preparation, and skills that matter in the industry today.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================Page Banner END -->
        <!-- Stream Filters -->
        <section class="pt-4">
            <div class="container text-center">

                <button class="filter-btn active" data-filter="all">All</button>

                @php
                $streams = \App\Models\Placement::where('status',1)
                ->select('stream')
                ->distinct()
                ->pluck('stream');
                @endphp

                @foreach($streams as $stream)
                <button class="filter-btn"
                    data-filter="{{ strtolower($stream) }}">
                    {{ $stream }}
                </button>
                @endforeach

            </div>
        </section>


        <!-- Placements -->
        <section class="pt-4 pb-5">
            <div class="container">
                <div class="row g-4">

                    @foreach($placements as $placement)

                    <div class="col-lg-3 col-md-4 col-sm-6 placement-item {{ strtolower($placement->stream) }}">

                        <div class="placement-card">

                            <!-- Student Image -->
                            <img src="{{ asset('storage/'.$placement->student_image) }}"
                                class="student-img">

                            <!-- Name -->
                            <div class="student-name">
                                {{ $placement->student_name }}
                            </div>

                            <!-- Company -->
                            <div class="company">
                                Placed at {{ $placement->placed_at }}
                            </div>

                            <!-- Info -->
                            <div class="student-info">
                                <span>{{ $placement->higher_education }}</span>
                                <span>{{ $placement->stream }}</span>
                                <span>{{ $placement->passout_year }}</span>
                            </div>

                            <!-- Percentage -->
                            <div class="percentage">
                                {{ $placement->percentage }}%
                            </div>

                            <!-- Social Icons -->
                            <div class="social-icons">

                                @if($placement->facebook_url)
                                <a href="{{ $placement->facebook_url }}" target="_blank">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                @endif

                                @if($placement->instagram_url)
                                <a href="{{ $placement->instagram_url }}" target="_blank">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                @endif

                                @if($placement->youtube_url)
                                <a href="{{ $placement->youtube_url }}" target="_blank">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                @endif

                                @if($placement->linkedin_url)
                                <a href="{{ $placement->linkedin_url }}" target="_blank">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                @endif

                                @if($placement->x_url)
                                <a href="{{ $placement->x_url }}" target="_blank">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                @endif

                            </div>

                            <!-- Testimonial Button -->
                            @if($placement->testimonial_image)
                            <button class="btn-testimonial"
                                onclick="openModal('{{ asset('storage/'.$placement->testimonial_image) }}')">
                                Testimonial
                            </button>
                            @endif

                        </div>
                    </div>

                    @endforeach

                </div>
            </div>
        </section>

    </main>


    <!-- Modal -->
    <div id="testimonialModal" class="custom-modal">
        <div class="custom-modal-box">
            <span class="close-modal">&times;</span>
            <img id="testimonialImage" class="img-fluid rounded">
        </div>
    </div>



    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const modal = document.getElementById("testimonialModal");
            const modalImg = document.getElementById("testimonialImage");
            const closeBtn = document.querySelector(".close-modal");

            window.openModal = function(img) {
                modal.style.display = "flex";
                modalImg.src = img;
            }

            closeBtn.onclick = function() {
                modal.style.display = "none";
            };

            // Close when clicking outside box
            modal.onclick = function(e) {
                if (e.target === modal) {
                    modal.style.display = "none";
                }
            };

        });
    </script>
</div>