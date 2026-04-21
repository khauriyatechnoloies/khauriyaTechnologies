@section('title', request('category')
? ucfirst(request('category')) . ' Blogs - Khauriya Technologies'
: 'Career & Technology Blogs - Khauriya Technologies')

@section('meta_description', 'Read the latest blogs from Khauriya Technologies on career growth, industry trends, interview preparation, and skill development.')

@section('meta_keywords', 'Career blogs, technology blogs, interview tips, job preparation, skill development, Khauriya Technologies blog')


<main>

    <!-- ======================= Banner ======================= -->
    <section class="d-flex align-items-center position-relative"
        style="
        min-height: 320px;
        background-image:
            linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
            url('{{ asset('assets/images/pattern/06.png') }}');
        background-position: center;
        background-size: cover;
        color: #fff;
    ">
        <div class="container" style="max-width:1350px;">
            <div class="row">
                <div class="col-12 text-center">

                    <h1 class="text-white fw-bold">
                        {{ request('category') 
                            ? ucfirst(request('category')) . ' Blogs'
                            : 'Blogs' }}
                    </h1>

                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center mb-0">
                            <li class="breadcrumb-item">
                                <a href="/" class="text-white-50">Home</a>
                            </li>
                            <li class="breadcrumb-item active text-white">
                                {{ request('category') 
                            ? ucfirst(request('category')) . ' Blogs'
                            : 'Blogs' }}
                            </li>
                        </ol>
                    </nav>

                    <p class="mb-0">
                        Explore our blog for career tips, learning guides, and industry insights. Stay updated, stay motivated, and keep improving your skills. Your growth starts with learning something new every day.
                    </p>
                </div>
            </div>
        </div>
    </section>


    <!-- ======================= Blog Grid ======================= -->
    <section class="position-relative pt-5 pb-5">
        <div class="container" style="max-width:1350px;">

            <div class="row g-4">

                @forelse($blogs as $blog)
                <div class="col-md-6 col-lg-4 col-xl-3">

                    <div class="card h-100 shadow-sm border-0"
                        style="transition:0.3s;"
                        onmouseover="this.style.transform='translateY(-6px)'"
                        onmouseout="this.style.transform='translateY(0)'">

                        <!-- Image -->
                        <div class="position-relative overflow-hidden rounded-top">
                            <img src="{{ $blog->image 
                                    ? asset('storage/' . $blog->image)
                                    : 'https://via.placeholder.com/600x400?text=Blog+Image' }}"
                                class="card-img-top"
                                style="height:200px;object-fit:cover;"
                                alt="{{ $blog->title }}">

                            <div class="position-absolute top-0 start-0 m-2">
                                <span style="background:#F2711F;color:#fff;padding:5px 10px;border-radius:20px;font-size:12px;">
                                    {{ optional($blog->category)->title ?? 'General' }}
                                </span>
                            </div>
                        </div>

                        <!-- Body -->
                        <div class="card-body d-flex flex-column">

                            <h5 class="fw-semibold mb-2" style="font-size:16px;">
                                <a href="{{ route('blogs.show', $blog->slug) }}"
                                    class="text-dark text-decoration-none" wire:navigate>
                                    {{ $blog->title }}
                                </a>
                            </h5>

                            <p class=" small mb-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->short_description), 90) }}
                            </p>

                            <div class="mt-auto">

                                <div class="d-flex justify-content-between mb-3 small ">
                                    <span>
                                        {{ optional($blog->published_at)->format('d M Y') }}
                                    </span>
                                    <span>
                                        💬 {{ $blog->comments_count ?? 0 }}
                                    </span>
                                </div>

                                <a href="{{ route('blogs.show', $blog->slug) }}"
                                    style="display:block;text-align:center;padding:9px;border-radius:6px;font-weight:600;background:linear-gradient(135deg,#E44A0C,#F2711F);color:#fff;text-decoration:none;"
                                    wire:navigate>
                                    Read More →
                                </a>

                            </div>

                        </div>

                    </div>

                </div>
                @empty
                <div class="col-12 text-center py-5">
                    <h5>No blogs found.</h5>
                </div>
                @endforelse

            </div>


            <!-- ======================= Pagination ======================= -->
            @if ($blogs->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $blogs->links() }}
            </div>
            @endif

        </div>
    </section>

</main>