@php
use App\Models\Setting;

$settings = Setting::first();
$contactNumbers = $settings->contact_numbers ?? ['+91 8103605971'];
$emails = $settings->emails ?? ['info@company.com'];
$socialLinks = [
'facebook' => $settings->facebook ?? '#',
'instagram' => $settings->instagram ?? '#',
'linkedin' => $settings->linkedin ?? '#',
'twitter' => $settings->twitter ?? '#',
'youtube' => $settings->youtube ?? '#',
];
@endphp

@section('title', 'Refer & Earn - Khauriya Technologies')
@section('meta_description', 'Refer friends to Khauriya Technologies and earn exciting cash rewards plus 12000 Coins redeemable for a premium tablet.')
@section('meta_keywords', 'refer and earn, Khauriya referral program, earn coins, tablet reward, student referral program')

<main>

    <!-- ======================= Banner ======================= -->
    <section class="d-flex align-items-center position-relative"
        style="min-height:350px;
    background-image:linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
    url('{{ asset('assets/images/pattern/06.png') }}');
    background-position:center;
    background-repeat:no-repeat;
    background-size:cover;
    color:#fff;">

        <div class="container text-center">
            <h1 class="text-white">Refer & Earn Rewards</h1>
            <p class="lead">
                Share your referral link. Help friends grow. Earn unlimited rewards.
            </p>
        </div>
    </section>

    <!-- ======================= Hero ======================= -->
    <header class="hero-section">
        <div class="container flex-hero">
            <div class="hero-text">
                <span class="badge">Exclusive Referral & Rewards Program</span>

                <h1>Turn Your Network Into <span class="orange-text">Unlimited Rewards</span></h1>

                <p>
                    Invite your friends to join Khauriya Technologies and earn exciting cash bonuses.
                    Every successful enrollment brings instant rewards directly to your account.
                </p>

                <p>
                    Complete 3 successful referrals and unlock <strong>12000 Coins</strong>,
                    redeemable for a premium Tablet. There’s no limit — keep referring and keep earning.
                </p>

                <div class="hero-btns">
                    <button class="btn-main" onclick="window.location.href='{{ url('profile') }}'">
                        Start Referring Now
                    </button>

                    <button class="btn-outline" onclick="window.location.href='{{ url('about') }}'">
                        Learn More
                    </button>
                </div>
            </div>

            <div class="hero-image">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" alt="Referral Success">
                <div class="floating-card">
                    <i class="fas fa-gift"></i>
                    <span>Unlimited Earning Potential</span>
                </div>
            </div>
        </div>
    </header>

    <!-- ======================= Rewards Grid ======================= -->
    <section class="reward-grid-section">
        <div class="container">
            <div class="grid-layout">

                <div class="reward-card">
                    <div class="step-tag">Milestone 01</div>
                    <div class="icon-box"><i class="fas fa-wallet"></i></div>
                    <h3>Instant Cash Reward</h3>
                    <h2>₹1,000</h2>
                    <p>
                        When your first referred friend completes their enrollment,
                        ₹1,000 is credited directly to your account within 24–48 hours.
                    </p>
                    <button class="btn-main-small" onclick="window.location.href='{{ url('profile') }}'">
                        Refer Now
                    </button>
                </div>

                <div class="reward-card featured">
                    <div class="step-tag">Milestone 02</div>
                    <div class="icon-box"><i class="fas fa-coins"></i></div>
                    <h3>Double Bonus Earnings</h3>
                    <h2>₹2,000</h2>
                    <p>
                        Refer your second friend and earn ₹2,000.
                        The more you share, the more you grow your earnings.
                    </p>
                    <button class="btn-main-small" onclick="window.location.href='{{ url('profile') }}'">
                        Refer Now
                    </button>
                </div>

                <div class="reward-card grand-prize">
                    <div class="step-tag">Final Milestone</div>
                    <div class="icon-box"><i class="fas fa-tablet-alt"></i></div>

                    <h4 class="text-white">Grand Reward</h4>
                    <h3 class="text-white">12000 Coins + Premium Tablet</h3>

                    <p>
                        Complete 3 successful referrals and unlock 12000 Coins.
                        These coins can be redeemed for a brand-new premium Tablet.
                    </p>

                    <p>
                        Tablet rewards are processed within 7 working days
                        with free shipping included.
                    </p>

                    <button class="btn-white" onclick="window.location.href='{{ url('profile') }}'">
                        Track Your Progress
                    </button>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================= Claim Process ======================= -->
    <section class="claim-section-premium">
        <div class="container">
            <div class="claim-card-wrapper">

                <div class="claim-image-side">
                    <img src="{{ asset('assets/images/refer.jpg') }}" alt="Reward Delivery">
                    <div class="image-overlay-card">
                        <div class="check-icon"><i class="fas fa-truck"></i></div>
                        <div>
                            <h5>Fast & Secure Processing</h5>
                            <p>Delivered within 7 working days</p>
                        </div>
                    </div>
                </div>

                <div class="claim-text-side">
                    <span class="sub-heading">Simple & Transparent</span>
                    <h2>How the <span class="orange-text">Reward Process</span> Works</h2>

                    <p>
                        We ensure a smooth, secure, and transparent system
                        so you receive your rewards without delays.
                    </p>

                    <div class="step-vertical-list">

                        <div class="step-item">
                            <div class="step-marker">01</div>
                            <div class="step-desc">
                                <h4>Enrollment Verification</h4>
                                <p>
                                    Once your referred friend completes admission,
                                    our system automatically verifies the referral.
                                </p>
                            </div>
                        </div>

                        <div class="step-item">
                            <div class="step-marker">02</div>
                            <div class="step-desc">
                                <h4>Reward Credit & Dispatch</h4>
                                <p>
                                    Cash bonuses are credited within 24–48 hours.
                                    Tablet rewards are dispatched within 7 working days.
                                </p>
                            </div>
                        </div>

                    </div>

                    <button class="btn-main large" onclick="window.location.href='{{ url('profile') }}'">
                        Begin Referring
                    </button>
                </div>

            </div>
        </div>
    </section>

    <!-- ======================= FAQ ======================= -->
    <section class="faq-section">
        <div class="container faq-flex">

            <div class="faq-info-side">
                <span class="sub-heading">Support Center</span>
                <h2>Need <span class="orange-text">Help?</span></h2>
                <p>
                    Our support team is always ready to assist you
                    with referral tracking, rewards, or redemption queries.
                </p>

                <div class="support-card">
                    <div class="support-icon">
                        <i class="fas fa-headset"></i>
                    </div>

                    <div>
                        <h4>Contact Support</h4>

                        @if(!empty($emails))
                        <p>📧 {{ $emails[0] }}</p>
                        @endif

                        @if(!empty($contactNumbers))
                        <p>📞 {{ $contactNumbers[0] }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="faq-accordion-side">

                <!-- 1 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>When are referral rewards credited?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Cash rewards are credited within 24–48 hours after successful enrollment verification.
                            Tablet rewards (12000 Coins milestone) are processed within 7 working days.
                        </p>
                    </div>
                </div>

                <!-- 2 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How can I redeem 12000 Coins?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Once you complete 3 successful referrals, contact our support team.
                            After verification, your Tablet reward will be processed and shipped.
                        </p>
                    </div>
                </div>

                <!-- 3 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How do I track my referrals?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            You can track all your successful and pending referrals directly from your profile dashboard.
                            It shows referral status, milestone progress, and reward eligibility.
                        </p>
                    </div>
                </div>

                <!-- 4 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What qualifies as a successful referral?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            A referral is considered successful only when your referred friend
                            completes full admission and payment successfully.
                        </p>
                    </div>
                </div>



                <!-- 6 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>What if my referral reward is not credited?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            If your reward is not credited within 48 hours after verification,
                            please contact our support team with your referral details for quick resolution.
                        </p>
                    </div>
                </div>

                <!-- 7 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>Can I refer the same person twice?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            No. Each student can be referred only once.
                            Duplicate or self-referrals are not eligible for rewards.
                        </p>
                    </div>
                </div>

                <!-- 8 -->
                <div class="faq-item">
                    <div class="faq-question">
                        <h4>How will I receive my cash reward?</h4>
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="faq-answer">
                        <p>
                            Cash rewards are transferred directly to your registered account details
                            provided during profile setup.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.querySelectorAll(".faq-item").forEach(item => {
            item.addEventListener("click", () => {
                item.classList.toggle("active");
            });
        });
    </script>

</main>