<main>

    <!-- ======================= Page Banner START -->
    <section class="py-5 position-relative text-white"
        style="
        background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
        url('{{ asset('assets/images/pattern/06.png') }}') center/cover no-repeat;
    ">

        <div class="container text-center py-4">
            <h1 class="fw-bold  text-white fs-4 fs-md-3 fs-lg-1">
                {{ $blog->title }}
            </h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb justify-content-center mb-0">
                    <li class="breadcrumb-item">
                        <a href="/" class="text-white text-decoration-none">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('blogs.index') }}" class="text-white text-decoration-none">Blogs</a>
                    </li>
                    <li class="breadcrumb-item active text-white" aria-current="page">
                        {{ \Illuminate\Support\Str::limit($blog->title,40) }}
                    </li>
                </ol>
            </nav>
        </div>
    </section>
    <!-- ======================= Page Banner END -->


    <!-- ======================= CONTENT START -->
    <section class="py-4 py-lg-5">
        <div class="container">

            <div class="row g-4">

                <!-- LEFT CONTENT -->
                <div class="col-12 col-lg-8">

                    <!-- Blog Image -->
                    <div class="mb-4">
                        <img src="{{ asset('storage/'.$blog->image) }}"
                            class="img-fluid rounded-3 shadow-sm w-100"
                            style="max-height:450px; object-fit:cover;">
                    </div>

                    <!-- Blog Content -->
                    <div class="mb-4 fs-6 lh-lg">
                        {!! $blog->long_description !!}
                    </div>

                    <hr class="my-4">

                    <!-- COMMENTS -->
                    <h4 class="fw-bold mb-3">
                        {{ $blog->comments->count() }} Comments
                    </h4>

                    @foreach($blog->comments as $c)
                    <div class="mb-4 p-3 rounded-3 bg-light">
                        <h6 class="mb-1 fw-semibold">{{ $c->name }}</h6>
                        <small class="text-muted">
                            {{ $c->created_at->format('d M Y') }}
                        </small>
                        <p class="mt-2 mb-0">{{ $c->comment }}</p>
                    </div>
                    @endforeach


                    <!-- COMMENT FORM -->
                    <div class="mt-5">
                        <h4 class="fw-bold mb-3">Leave a Comment</h4>

                        @if(session()->has('message'))
                        <div class="alert alert-success">
                            {{ session('message') }}
                        </div>
                        @endif

                        <form wire:submit.prevent="postComment" class="row g-3">

                            <div class="col-12 col-md-6">
                                <input type="text"
                                    wire:model="name"
                                    class="form-control form-control-lg"
                                    placeholder="Your Name">
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <input type="email"
                                    wire:model="email"
                                    class="form-control form-control-lg"
                                    placeholder="Your Email">
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-12">
                                <textarea wire:model="comment"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Write your comment..."></textarea>
                                @error('comment') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4 py-2">
                                    Post Comment
                                </button>
                            </div>

                        </form>
                    </div>

                </div>


                <!-- RIGHT SIDEBAR -->
                <div class="col-12 col-lg-4">

                    <!-- Categories -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Categories</h5>

                            @foreach($categories as $cat)
                            <a href="{{ route('blogs.index', ['category' => $cat->slug]) }}"
                                class="text-decoration-none text-dark">

                                <div class="d-flex align-items-center mb-3 p-2 rounded hover-shadow"
                                    style="transition:0.3s;">

                                    <img src="{{ $cat->image 
                                        ? asset('storage/'.$cat->image) 
                                        : 'https://via.placeholder.com/60x60?text=No+Image' }}"
                                        width="60"
                                        height="60"
                                        class="rounded me-3"
                                        style="object-fit:cover;">

                                    <div class="flex-grow-1">
                                        <div class="fw-semibold">
                                            {{ $cat->title }}
                                        </div>
                                        <small class="text-muted">
                                            {{ $cat->blogs_count }} Blogs
                                        </small>
                                    </div>

                                </div>
                            </a>
                            @endforeach
                        </div>
                    </div>


                    <!-- Recent Blogs -->
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">Recent Blogs</h5>

                            @foreach($recentBlogs as $recent)
                            <div class="d-flex mb-3">
                                <img src="{{ asset('storage/'.$recent->image) }}"
                                    class="rounded me-3"
                                    width="70"
                                    height="70"
                                    style="object-fit:cover;">

                                <div>
                                    <h6 class="mb-1">
                                        <a href="{{ route('blogs.show',$recent->slug) }}"
                                            class="text-decoration-none text-dark">
                                            {{ \Illuminate\Support\Str::limit($recent->title,50) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        {{ optional($recent->published_at)->format('d M Y') }}
                                    </small>
                                </div>
                            </div>
                            @endforeach

                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

</main>