@section('title', 'Payment Successful | My Courses')

@section('meta')
<meta name="description" content="Your payment was successful. Your course has been unlocked and is now available in your dashboard.">
<meta name="robots" content="noindex, nofollow">
@endsection



<div class="container text-center py-5">
    <h1 class="text-success mb-3">Payment Successful 🎉</h1>
    <p class="mb-4">Your course has been unlocked.</p>

    <p>You will be redirected to My Courses in 5 seconds...</p>

    <a href="{{ route('my.courses') }}" class="btn btn-primary mt-3">
        Go to My Courses
    </a>
</div>

{{-- 5 Second Auto Redirect --}}
<script>
    setTimeout(function() {
        window.location.href = "{{ route('my.courses') }}";
    }, 5000);
</script>