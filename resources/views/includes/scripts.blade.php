<!-- Back to top -->
<div class="back-top">
    <i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i>
</div>

<!-- Bootstrap JS -->
<script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

<!-- Vendors -->
<script src="{{ asset('assets/vendor/tiny-slider/tiny-slider.js') }}"></script>
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.js') }}"></script>
<script src="{{ asset('assets/vendor/purecounterjs/dist/purecounter_vanilla.js') }}"></script>
<script src="{{ asset('assets/vendor/choices/js/choices.min.js') }}"></script>
<script src="{{ asset('assets/vendor/sticky-js/sticky.min.js') }}"></script>
<script src="{{ asset('assets/vendor/plyr/plyr.js') }}"></script>

<!-- Template Functions -->
<script src="{{ asset('assets/js/functions.js') }}"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.getElementById('rzp-button').onclick = function(e) {

        var options = {
            "key": "rzp_test_1234567890", // test key
            "amount": 50000, // ₹500 (in paise)
            "currency": "INR",
            "name": "Your Website",
            "description": "Course Purchase",
            "image": "https://yourlogo.com/logo.png",

            "handler": function(response) {
                // success
                alert("Payment Successful: " + response.razorpay_payment_id);

                // yaha AJAX se backend ko bhejna hai
                window.location.href = "/payment-success?payment_id=" + response.razorpay_payment_id;
            },

            "prefill": {
                "name": "{{ auth()->user()->name ?? '' }}",
                "email": "{{ auth()->user()->email ?? '' }}"
            },

            "theme": {
                "color": "#28a745"
            }
        };

        var rzp1 = new Razorpay(options);
        rzp1.open();
        e.preventDefault();
    }
</script>