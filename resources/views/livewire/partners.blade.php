<!-- =======================Partners START ======================= -->
<section class="py-5" style="background:#fff8f2;">

    <div class="container">

        <!-- Section Title -->
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fs-2 fw-bold">Our Hirring Partners</h2>
                <!-- <p>Companies we collaborate with for placements and projects.</p> -->
            </div>
        </div>

        <!-- Marquee Names -->
        <div style="overflow:hidden; white-space:nowrap;">

            <marquee behavior="scroll" direction="left" scrollamount="6">

                @foreach($partners as $partner)
                <span style="
                        display:inline-block;
                        margin:0 40px;
                        font-size:18px;
                        font-weight:600;
                        color:#ff6b00;
                        letter-spacing:0.5px;
                    ">
                    {{ $partner->name }}
                </span>
                @endforeach

            </marquee>

        </div>

    </div>
</section>
<!-- =======================Partners END ======================= -->