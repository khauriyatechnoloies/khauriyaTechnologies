<section class="pt-4">
    <div class="container">

        <div class="row mb-4">
            <div class="d-md-flex justify-content-md-between align-items-center">
                <h2 class="mb-2 mb-md-0">Latest News</h2>
                <div>
                    <span class="me-2">Want to read more?</span>
                    <a href="{{ route('blogs.index') }}"
                        class="btn btn-sm btn-primary-soft mb-0">
                        Go here
                        <i class="fas fa-angle-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">

            <div class="tiny-slider arrow-round arrow-creative arrow-blur">
                <div class="tiny-slider-inner"
                    data-autoplay="false"
                    data-arrow="true"
                    data-dots="false"
                    data-items="3"
                    data-items-lg="3"
                    data-items-md="2"
                    data-items-xs="1">

                    @foreach($blogs as $blog)

                    <!-- ONLY FIX: removed col wrapper -->
                    <div>
                        <div class="card bg-transparent">

                            <div class="overflow-hidden rounded-3 position-relative">
                                <img
                                    loading="lazy"
                                    src="{{ asset('storage/'.$blog->image) }}"
                                    class="card-img-top"
                                    alt="{{ $blog->title }}">

                                <div class="bg-overlay bg-dark opacity-4"></div>

                                <div class="card-img-overlay d-flex align-items-start p-3">
                                    <span class="badge text-bg-orange">
                                        {{ $blog->category->name ?? 'General' }}
                                    </span>
                                </div>
                            </div>

                            <div class="card-body">

                                <h6 class="card-title">
                                    <a href="{{ route('blogs.show',$blog->slug) }}">
                                        {{ $blog->title }}
                                    </a>
                                </h6>

                                <p class="text-truncate-2">
                                    {{ Str::limit(strip_tags($blog->short_description), 80) }}
                                </p>

                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-0">
                                        {{ $blog->author->name ?? 'Sarthak Sharma' }}
                                    </h6>

                                    <span class="small">
                                        {{ $blog->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <div class="mt-2">
                                    <a href="{{ route('blogs.show', $blog->slug) }}"
                                    style="display:block;text-align:center;padding:9px;border-radius:6px;font-weight:600;background:linear-gradient(135deg,#E44A0C,#F2711F);color:#fff;text-decoration:none;" wire:navigate> Read More →</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @endforeach

                </div>
            </div>

        </div>
    </div>
</section>