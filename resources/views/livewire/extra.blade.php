<!-- Price -->
@auth
<h3 class="fw-bold mb-0 me-2">
    ₹ {{ number_format($course->price, 0) }}/-
</h3>
@endauth

@guest
<div>
    <h3 class="fw-bold mb-1">
        ₹ **** /-
    </h3>
    <a href="{{ route('google.login') }}" class="text-primary small">
        Login to see actual price →
    </a>
</div>
@endguest
<!-- Share button with dropdown -->
<div class="dropdown">
    <a href="#" class="btn btn-sm btn-light rounded mb-0 small" role="button" id="dropdownShare" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-fw fa-share-alt"></i>
    </a>

    <ul class="dropdown-menu dropdown-menu-end min-w-auto shadow rounded" aria-labelledby="dropdownShare">
        @php
        $courseUrl = url('/courses/' . $course->slug);
        $encodedUrl = urlencode($courseUrl);
        $encodedTitle = urlencode("Check out this course: " . $course->title);
        @endphp

        <!-- Twitter -->
        <li>
            <a class="dropdown-item" href="https://twitter.com/intent/tweet?text={{ $encodedTitle }}&url={{ $encodedUrl }}" target="_blank" onclick="window.open(this.href,'shareTwitter','width=600,height=400');return false;">
                <i class="fab fa-twitter-square me-2"></i> Twitter
            </a>
        </li>

        <!-- Facebook -->
        <li>
            <a class="dropdown-item" href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" onclick="window.open(this.href,'shareFacebook','width=600,height=400');return false;">
                <i class="fab fa-facebook-square me-2"></i> Facebook
            </a>
        </li>

        <!-- LinkedIn -->
        <li>
            <a class="dropdown-item" href="https://www.linkedin.com/shareArticle?mini=true&url={{ $encodedUrl }}&title={{ $encodedTitle }}" target="_blank" onclick="window.open(this.href,'shareLinkedIn','width=600,height=400');return false;">
                <i class="fab fa-linkedin me-2"></i> LinkedIn
            </a>
        </li>

        <!-- Copy Link -->
        <li>
            <a class="dropdown-item" href="#" onclick="navigator.clipboard.writeText('{{ $courseUrl }}'); alert('Course link copied!'); return false;">
                <i class="fas fa-copy me-2"></i> Copy link
            </a>
        </li>
    </ul>
</div>
</div>