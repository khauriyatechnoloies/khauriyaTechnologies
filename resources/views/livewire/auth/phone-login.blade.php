<main>
    <div wire:ignore.self class="modal fade" id="loginModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- CLOSE BUTTON -->
                <div class="modal-header border-0 p-0">
                    <button type="button"
                        class="btn-close position-absolute"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                        style="top:15px; right:15px; z-index:10;">
                    </button>
                </div>

                {{-- HEADER --}}
                <div class="p-4 text-center text-white"
                    style="background:linear-gradient(135deg,#ff7a18,#ff5a00);">

                    <div class="d-flex justify-content-center mb-2">
                        <div style="width:46px;height:46px;border-radius:12px;
                        background:rgba(255,255,255,0.2);
                        display:flex;align-items:center;justify-content:center;font-size:20px;">
                            🔐
                        </div>
                    </div>

                    <h5 class="mb-1 fw-semibold">Welcome Back</h5>
                    <p class="mb-0 small" style="opacity:.95">
                        Login to continue learning
                    </p>
                </div>

                {{-- BODY --}}
                <div class="p-4">

                    {{-- STEP 1 — PHONE ONLY --}}
                    @if($step === 1)

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Mobile Number</label>

                        <div class="input-group">
                            <span class="input-group-text"
                                style="background:#fff;border:1px solid #eee;border-right:0;">
                                +91
                            </span>

                            <input type="text"
                                wire:model.defer="phone"
                                class="form-control form-control-lg"
                                style="border:1px solid #eee;border-left:0;"
                                placeholder="10 digit number">
                        </div>
                    </div>

                    @error('phone')
                    <small class="text-danger d-block mb-2">{{ $message }}</small>
                    @enderror

                    <button wire:click="sendOtp"
                        class="btn w-100 py-2 fw-semibold text-white"
                        style="background:#ff6a00;border-radius:10px;">
                        Send OTP
                    </button>

                    @endif


                    {{-- STEP 2 — OTP --}}
                    @if($step === 2)

                    <div class="mb-3">
                        <h6 class="fw-semibold mb-1">Verify OTP</h6>
                        <div class="small">
                            Code sent to <b>+91 {{ $phone }}</b>
                        </div>
                    </div>

                    <input type="text"
                        wire:model.defer="otp"
                        maxlength="6"
                        class="form-control form-control-lg text-center mb-3"
                        style="letter-spacing:8px;font-size:20px;border:1px solid #eee;"
                        placeholder="••••••">

                    <button type="button"
                        onclick="verifyFirebaseOtp(document.querySelector('[wire\\:model\\.defer=otp]').value)"
                        class="btn w-100 py-2 fw-semibold text-white"
                        style="background:#ff6a00;border-radius:10px;">
                        Verify & Continue
                    </button>

                    @endif


                    {{-- STEP 3 — NEW USER NAME --}}
                    @if($step === 3)

                    <div class="mb-3">
                        <h6 class="fw-semibold mb-2">Enter Your Name</h6>

                        <input type="text"
                            wire:model.defer="name"
                            class="form-control form-control-lg mb-3"
                            placeholder="Enter full name">
                    </div>

                    <button wire:click="createAccount"
                        class="btn w-100 py-2 fw-semibold text-white"
                        style="background:#ff6a00;border-radius:10px;">
                        Create Account
                    </button>

                    @endif

                </div>

                {{-- FOOTER --}}
                <div class="text-center p-3"
                    style="background:#fff7f2;border-top:1px solid #ffe0cc;">
                    <small>
                        By continuing you agree to Terms & Privacy
                    </small>
                </div>

            </div>
        </div>
    </div>

    {{-- Recaptcha --}}
    <div id="recaptcha-container"></div>
</main>

<script type="module">
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
    import {
        getAuth,
        RecaptchaVerifier,
        signInWithPhoneNumber
    }
    from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

    const firebaseConfig = {
        apiKey: "AIzaSyAK4Kp5QDiCUXKK_5uFhUNVCgK2KKqhYOg",
        authDomain: "khauriya-technologies.firebaseapp.com",
        projectId: "khauriya-technologies",
        appId: "1:914119481510:web:f3b8adaa7c98069154fc67"
    };

    const app = initializeApp(firebaseConfig);
    const auth = getAuth(app);

    window.recaptchaVerifier = new RecaptchaVerifier(auth, 'recaptcha-container', {
        size: 'invisible'
    });

    window.addEventListener('sendFirebaseOtp', (event) => {

        const phoneNumber = event.detail.phone;
        const appVerifier = window.recaptchaVerifier;

        signInWithPhoneNumber(auth, phoneNumber, appVerifier)
            .then((confirmationResult) => {
                window.confirmationResult = confirmationResult;
            })
            .catch((error) => {
                alert(error.message);
            });
    });

    window.verifyFirebaseOtp = function(code) {

        if (!window.confirmationResult) {
            alert("Please request OTP first.");
            return;
        }

        window.confirmationResult.confirm(code)
            .then((result) => {

                result.user.getIdToken().then(function(idToken) {
                    Livewire.dispatch('firebaseVerified', {
                        token: idToken
                    });
                });

            })
            .catch(() => {
                alert("Invalid OTP");
            });
    }
</script>