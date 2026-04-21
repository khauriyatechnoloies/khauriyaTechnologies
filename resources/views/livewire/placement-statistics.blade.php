<!-- ======================= Placement Statistics START ======================= -->

<style>
    :root {
        --primary: #F5861F;
        --light: #FEF2E7;
    }

    .placement-section {
        position: relative;
        padding: 80px 20px;
        border-radius: 30px;
        margin: 25px 0;
        background:
            radial-gradient(circle at 20% 30%, #fff1e7 0%, transparent 40%),
            radial-gradient(circle at 80% 70%, #ffd7bd 0%, transparent 40%),
            linear-gradient(135deg, #FEF2E7, #ffd8c0);

        overflow: hidden;
    }


    /* decorative graphics */

    .graphic {
        position: absolute;
        opacity: 1;
        pointer-events: none;
    }

    .graphic-cap {
        top: 30px;
        right: 80px;
        width: 150px;
    }

    .graphic-notes {
        bottom: 40px;
        left: 60px;
        width: 130px;
    }


    /* floating blobs */

    .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(90px);
        opacity: .6;
    }

    .blob1 {
        width: 240px;
        height: 240px;
        background: #F5861F;
        top: -100px;
        left: -100px;
    }

    .blob2 {
        width: 260px;
        height: 260px;
        background: #ffb27f;
        bottom: -120px;
        right: -80px;
    }


    /* section heading */

    .section-title {
        text-align: center;
        margin-bottom: 30px;
    }

    .section-title h2 {
        font-size: 40px;
        font-weight: 700;
        color: #333;
    }

    .section-title span {
        color: var(--primary);
    }

    .section-title p {
        color: #666;
        margin-top: 8px;
    }


    /* stat cards */

    .stats-card {
        background: rgba(255, 255, 255, .75);
        backdrop-filter: blur(16px);
        border-radius: 22px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .08);
    }


    /* stat item */

    .stat-item {
        display: flex;
        align-items: center;
        margin-bottom: 35px;
        transition: .3s;
    }

    .stat-item:hover {
        transform: translateX(8px);
    }


    /* icon */

    .stat-icon {
        width: 75px;
        height: 75px;
        border-radius: 20px;

        background: linear-gradient(135deg, #F5861F, #ffb27f);

        display: flex;
        align-items: center;
        justify-content: center;

        color: white;
        font-size: 30px;

        margin-right: 20px;

        box-shadow: 0 12px 30px rgba(245, 134, 31, .35);
    }


    /* numbers */

    .stat-item h2 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #222;
    }

    .stat-item p {
        margin: 0;
        color: #666;
        font-size: 15px;
    }


    /* filter card */

    .filter-card {
        background: rgba(255, 255, 255, .75);
        backdrop-filter: blur(16px);
        border-radius: 22px;
        padding: 40px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .08);
    }


    /* grid */

    .filter-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-top: 12px;
    }


    /* pills */

    .filter-pill {
        border: none;
        padding: 12px 20px;
        border-radius: 40px;
        background: white;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: .35s;
        box-shadow: 0 4px 10px rgba(0, 0, 0, .05);
    }

    .filter-pill:hover {
        background: linear-gradient(135deg, #F5861F, #ff9c55);
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(245, 134, 31, .45);
    }


    /* responsive */

    @media(max-width:768px) {

        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .section-title h2 {
            font-size: 28px;
        }

    }
</style>



<div class="container">
    <section class="placement-section">

        <!-- graphics from assets -->

        <img class="graphic graphic-cap" src="assets/images/cap.png">

        <img class="graphic graphic-notes" src="assets/images/notes.svg">


        <div class="blob blob1"></div>
        <div class="blob blob2"></div>


        <div class="container">


            <!-- section heading -->

            <div class="section-title">

                <h1>Placement <span>Statistics</span></h1>

                <h5>Opportunities created for students from diverse educational backgrounds</h5>

            </div>


            <div class="row g-4 align-items-center">


                <!-- LEFT -->

                <div class="col-lg-6">

                    <div class="stats-card">

                        <div class="stat-item">

                            <div class="stat-icon">
                                <i class="fas fa-user-graduate"></i>
                            </div>

                            <div>

                                <h2 class="counter" data-target="212208">0</h2>

                                <p>Students who have throughout 60% Aggregate</p>

                            </div>

                        </div>



                        <div class="stat-item">

                            <div class="stat-icon">
                                <i class="fas fa-book"></i>
                            </div>

                            <div>

                                <h2 class="counter" data-target="94531">0</h2>

                                <p>Students who have graduated in Non-IT</p>

                            </div>

                        </div>



                        <div class="stat-item">

                            <div class="stat-icon">
                                <i class="fas fa-book-open"></i>
                            </div>

                            <div>

                                <h2 class="counter" data-target="90946">0</h2>

                                <p>Students who have less than 60% Aggregate</p>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- RIGHT -->

                <div class="col-lg-6">

                    <div class="filter-card">

                        <h4 class="mb-3 fw-bold">

                            From Various Degrees

                        </h4>


                        <div class="filter-grid">

                            <button class="filter-pill">BE / BTECH</button>
                            <button class="filter-pill">BCA</button>
                            <button class="filter-pill">BSC</button>
                            <button class="filter-pill">BCOM</button>
                            <button class="filter-pill">MCA</button>
                            <button class="filter-pill">ME / MTECH</button>
                            <button class="filter-pill">MBA</button>
                            <button class="filter-pill">MSC</button>

                        </div>


                        <h4 class="mt-4 mb-3 fw-bold">

                            From Various Streams

                        </h4>


                        <div class="filter-grid">

                            <button class="filter-pill">CS</button>
                            <button class="filter-pill">EEE</button>
                            <button class="filter-pill">IT</button>
                            <button class="filter-pill">ECE</button>
                            <button class="filter-pill">ME</button>
                            <button class="filter-pill">CIVIL</button>

                        </div>


                    </div>

                </div>


            </div>

        </div>

    </section>
</div>



<script>
    /* animated counters */

    const counters = document.querySelectorAll(".counter");

    counters.forEach(counter => {

        const update = () => {

            const target = +counter.getAttribute("data-target");

            const count = +counter.innerText;

            const increment = target / 100;

            if (count < target) {

                counter.innerText = Math.ceil(count + increment);

                setTimeout(update, 20);

            } else {

                counter.innerText = target.toLocaleString();

            }

        };

        update();

    });
</script>

<!-- ======================= Placement Statistics END ======================= -->