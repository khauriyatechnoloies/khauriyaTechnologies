@section('title', $course->title . ' - Checkout | Khauriya Technologies')

@section('meta_description', 'Complete your purchase for ' . $course->title . ' at Khauriya Technologies. Secure checkout with instant access after successful payment.')

@section('meta_keywords', 'checkout, ' . $course->title . ', course payment, online course purchase, Khauriya Technologies, secure payment, enroll course')
<!-- **************** MAIN CONTENT START **************** -->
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
                    <h1 class="text-white">Checkout</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex justify-content-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $course->title }}</li>

                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================Page Banner END -->

    <!-- =======================
Page content START -->
    <section class="pt-5">
        <div class="container">

            <div class="row g-4 g-sm-5">
                <!-- Main content START -->
                <div class="col-xl-8 mb-4 mb-sm-0">
                    <!-- Alert -->
                    @guest
                    <div class="alert alert-danger alert-dismissible d-flex justify-content-between align-items-center fade show py-2 pe-2" role="alert">
                        <div>
                            <i class="bi bi-exclamation-octagon-fill me-2"></i>
                            Already have an account?
                            <a href="{{ route('login') }}" class="text-reset btn-link mb-0 fw-bold">Log in</a>
                        </div>
                        <button type="button" class="btn btn-link mb-0 text-primary-hover text-end" data-bs-dismiss="alert">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    @endguest
                    @if(session('form_success'))
                    <div class="alert alert-success">
                        {{ session('form_success') }}
                    </div>
                    @endif
                    @if($couponMessage)
                    <div class="alert alert-{{ $couponMessageType }}">
                        {{ $couponMessage }}
                    </div>
                    @endif
                    <!-- Personal info START -->
                    <div class="card card-body shadow p-4">



                        <h5 class="mb-3">Personal Details</h5>

                        <!-- IMPORTANT: wire:submit.prevent -->
                        <form wire:submit.prevent="saveDetails" class="row g-3">

                            <!-- Name -->
                            <div class="col-md-6">
                                <label>Name *</label>
                                <input type="text" class="form-control" wire:model.defer="name" required>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <label>Email *</label>
                                <input type="email" class="form-control" wire:model.defer="email" required>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Mobile -->
                            <div class="col-md-6">
                                <label>Mobile *</label>
                                <input type="text" class="form-control" wire:model.defer="mobile" required>
                                @error('mobile') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Qualification -->
                            <div class="col-md-6">
                                <label>Highest Qualification *</label>
                                <select class="form-select" wire:model.defer="qualification" required>
                                    <option value="">Select</option>
                                    <option>10th</option>
                                    <option>12th</option>
                                    <option>Diploma</option>
                                    <option>Graduate</option>
                                    <option>Post Graduate</option>
                                    <option>Working Professional</option>
                                </select>
                                @error('qualification') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- City -->
                            <div class="col-md-6">
                                <label>City *</label>
                                <input type="text" class="form-control" wire:model.defer="city" required>
                                @error('city') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- State -->
                            <div class="col-md-6">
                                <label>State *</label>
                                <input type="text" class="form-control" wire:model.defer="state" required>
                                @error('state') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <!-- Button -->
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-primary">
                                    Save Details
                                </button>
                            </div>

                        </form>

                    </div>
                    <!-- Personal info END -->
                </div>

                <!-- Right sidebar START -->
                <div class="col-xl-4">
                    <div class="row mb-0">
                        <div class="col-md-6 col-xl-12">
                            <!-- Order summary START -->
                            <div class="card card-body shadow p-4 mb-4">
                                <!-- Title -->
                                <h4 class="mb-4">Order Summary</h4>

                                <!-- Coupon START -->
                                <div class="mb-3">

                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold">Special Offer Available</span>
                                        <p class="mb-0 small text-primary">
                                            Apply coupon & save more 🎉
                                        </p>
                                    </div>

                                    <div class="mt-2">

                                        <div class="input-group mb-2">
                                            <input type="text" class="form-control" placeholder="Enter Coupon / Referral Code" wire:model="couponCode">
                                            @if(!$appliedCoupon && !$appliedReferral)
                                            <button type="button" class="btn btn-primary" wire:click="applyCoupon">Apply</button>
                                            @endif

                                            @if($appliedCoupon || $appliedReferral)
                                            <button type="button" class="btn btn-danger" wire:click="removeCoupon">Remove</button>
                                            @endif
                                        </div>

                                        @if($couponMessage)
                                        <p class="mt-2 text-{{ $couponMessageType }}">{{ $couponMessage }}</p>
                                        @endif

                                        {{-- Available Coupons Dropdown --}}
                                        @if(!$appliedCoupon && $coupons->count())
                                        <select
                                            class="form-select"
                                            wire:change="$set('couponCode', $event.target.value)">

                                            <option value="">Select Available Coupon</option>

                                            @foreach($coupons as $coupon)
                                            <option value="{{ $coupon->code }}">
                                                {{ $coupon->code }}
                                                ({{ $coupon->type == 'percent' ? $coupon->value.'%' : '₹'.$coupon->value }})
                                            </option>
                                            @endforeach
                                        </select>
                                        @endif

                                    </div>

                                    @if(session('coupon_success'))
                                    <div class="alert alert-success mt-2 py-2">
                                        {{ session('coupon_success') }}
                                    </div>
                                    @endif

                                    @if(session('coupon_error'))
                                    <div class="alert alert-danger mt-2 py-2">
                                        {{ session('coupon_error') }}
                                    </div>
                                    @endif

                                </div>
                                <!-- Coupon END -->

                                <!-- Coupon END -->
                                <!-- Course item START -->
                                <div class="card border-0 shadow-sm p-3 rounded-4">

                                    <div class="row g-3 align-items-center">

                                        <!-- Image -->
                                        <div class="col-4">
                                            <img
                                                class="img-fluid rounded-3"
                                                src="{{ asset('storage/'.$course->thumbnail) }}"
                                                alt="{{ $course->title }}"
                                                style="object-fit:cover; height:100px; width:100%;">
                                        </div>

                                        <!-- Info -->
                                        <div class="col-8">

                                            <!-- Title -->
                                            <h6 class="fw-bold mb-1" style="font-size:15px;">
                                                <a href="{{ route('course.show', $course->slug) }}"
                                                    class="text-dark text-decoration-none">
                                                    {{ $course->title }}
                                                </a>
                                            </h6>

                                            <!-- Price -->
                                            <div class="mb-2">
                                                <span class="fw-bold fs-5" style="color:#00A86B;">
                                                    ₹{{ number_format($course->price, 2) }}
                                                </span>
                                            </div>

                                            <!-- Badges -->
                                            <div class="d-flex flex-wrap gap-1">

                                                <span style="background:#E6F9F0;color:#00A86B;
                    padding:4px 10px;border-radius:20px;
                    font-size:11px;font-weight:600;">
                                                    🔒 Secure
                                                </span>

                                                <span style="background:#FFF4E5;color:#FF6A00;
                    padding:4px 10px;border-radius:20px;
                    font-size:11px;font-weight:600;">
                                                    ♾ Lifetime
                                                </span>

                                                <span style="background:#F3E8FF;color:#7E22CE;
                    padding:4px 10px;border-radius:20px;
                    font-size:11px;font-weight:600;">
                                                    🎓 Certificate
                                                </span>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <!-- Course item END -->

                                <hr> <!-- Divider -->

                                <!-- Price and detail -->
                                <ul class="list-group list-group-borderless mb-2">
                                    <li class="list-group-item px-0 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0">Original Price</span>
                                        <span class="h6 fw-light mb-0 fw-bold">₹{{ $course->price }}</span>
                                    </li>
                                    <li class="list-group-item px-0 d-flex justify-content-between">
                                        <span class="h6 fw-light mb-0">Coupon Discount</span>
                                        <span class="text-danger">
                                            -₹{{ number_format($discount, 2) }}
                                        </span>
                                    </li>
                                    <li class="list-group-item px-0 d-flex justify-content-between">
                                        <span class="h5 mb-0">Total</span>
                                        <span class="h5 mb-0">
                                            ₹{{ number_format($finalPrice, 2) }}
                                        </span>
                                    </li>
                                </ul>

                                <!-- Button -->
                                <div class="d-grid">
                                    <button
                                    wire:click="placeOrder"
                                    class="btn btn-lg btn-success"
                                    @if(!$order) disabled @endif>
                                    Place Order
                                </button>
                                @if($formMessage)
                                <div class="alert alert-{{ $formMessageType }}">
                                    {{ $formMessage }}
                                </div>
                                @endif
                                </div>

                                <!-- Content -->
                                <p class="small mb-0 mt-2 text-center">By completing your purchase, you agree to these <a href="/legal/terms-and-condition"><strong>Terms of Service</strong></a></p>

                            </div>
                            <!-- Order summary END -->
                        </div>

                    </div><!-- Row End -->
                </div>
                <!-- Right sidebar END -->

            </div><!-- Row END -->
        </div>
    </section>
    <!-- =======================
Page content END -->

</main>
<!-- **************** MAIN CONTENT END **************** -->


<script>
    document.addEventListener("livewire:init", function() {

        // SAVE TO LOCAL STORAGE ON CHANGE
        Livewire.hook('commit', ({
            component
        }) => {
            let data = {
                name: component.snapshot.data.name,
                email: component.snapshot.data.email,
                mobile: component.snapshot.data.mobile,
                qualification: component.snapshot.data.qualification,
                city: component.snapshot.data.city,
                state: component.snapshot.data.state,
            };

            localStorage.setItem('checkoutForm', JSON.stringify(data));
        });

        // LOAD FROM LOCAL STORAGE ON PAGE LOAD
        let saved = localStorage.getItem('checkoutForm');
        if (saved) {
            let data = JSON.parse(saved);

            Livewire.dispatch('restoreForm', data);
        }

    });
</script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
    document.addEventListener('livewire:initialized', () => {

        Livewire.on('razorpay-payment', function(data) {

            var options = {
                key: "{{ config('services.razorpay.key') }}", // same mode key (test/live)
                amount: data.amount,
                currency: "INR",
                order_id: data.orderId, // backend se aaya hua Razorpay order id

                handler: function(response) {

                    fetch("{{ route('payment.success') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                "Content-Type": "application/x-www-form-urlencoded",
                                "Accept": "application/json"
                            },
                            body: new URLSearchParams({
                                razorpay_order_id: response.razorpay_order_id, // backend wala order id
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        })
                        .then(res => res.json())
                        .then(result => {

                            if (result.success) {
                                window.location.href = result.redirect;
                            } else {
                                alert(result.message);
                            }

                        })
                        .catch(() => {
                            alert("Payment verification failed");
                        });
                }
            };

            var rzp = new Razorpay(options);
            rzp.open();
        });

    });
</script>