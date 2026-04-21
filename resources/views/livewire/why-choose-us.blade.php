<main>
    <head>

<style>

/* ===================== */
/* GLOBAL */
/* ===================== */

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #fff;
}

.qs-section {
    padding: 20px 8%;
}

.qs-title {
    text-align: center;
    font-size: 42px;
    color: #e65100;
    margin-bottom: 90px;
}

/* ===================== */
/* LAYOUT */
/* ===================== */

.qs-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 70px;
    margin-bottom: 130px;
}

.qs-row.reverse {
    flex-direction: row-reverse;
}

.qs-content {
    flex: 1.2;
}

.qs-image {
    flex: 0.9;
}

.qs-image img {
    width: 100%;
    border-radius: 18px;
}

/* ===================== */
/* CONTENT STYLE */
/* ===================== */

.qs-content h3 {
    font-size: 30px;
    margin-bottom: 20px;
    color: #bf360c;
}

.qs-content p {
    font-size: 17px;
    line-height: 1.8;
    color: #555;
    margin-bottom: 30px;
}

.qs-btn {
    display: inline-block;
    padding: 12px 26px;
    background: #ff6f00;
    color: #fff;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: 0.3s ease;
}

.qs-btn:hover {
    background: #e65100;
}

/* ===================== */
/* ANIMATION BASE */
/* ===================== */

.stagger {
    opacity: 0;
    transform: translateX(-60px);
    transition: all 0.7s ease;
}

/* image animation */
.image-anim {
    opacity: 0;
    transform: translateX(60px);
    transition: all 0.9s ease;
}

/* active state */
.stagger.active {
    opacity: 1;
    transform: translateX(0);
}

.image-anim.active {
    opacity: 1;
    transform: translateX(0);
}

/* ===================== */
/* IMPORTANT FIX: FIRST SECTION VISIBLE */
/* ===================== */

.qs-row:first-child .stagger,
.qs-row:first-child .image-anim {
    opacity: 1;
    transform: translateX(0);
}

/* ===================== */
/* RESPONSIVE */
/* ===================== */

@media(max-width:992px) {
    .qs-row,
    .qs-row.reverse {
        flex-direction: column;
        text-align: center;
    }
}

</style>
</head>



<section class="qs-section">

<h2 class="qs-title">Why Choose Khauriya Technologies</h2>

<!-- SECTION 1 -->
<div class="qs-row">

    <div class="qs-content">
        <h3 class="stagger">Expert-Led Development & Innovation</h3>
        <p class="stagger">
            At Khauriya Technologies, our team of skilled developers and technology
            specialists brings deep industry experience and technical expertise.
        </p>
        <a href="#" class="qs-btn stagger">View Our Work</a>
    </div>

    <div class="qs-image image-anim">
        <img src="{{asset('assets/images/choose-us/image1.jpeg')}}" alt="">
    </div>

</div>

<!-- SECTION 2 -->
<div class="qs-row reverse">

    <div class="qs-content">
        <h3 class="stagger">Reliable Support & Long-Term Partnership</h3>
        <p class="stagger">
            We ensure smooth execution, transparent communication and long-term support.
        </p>
        <a href="#" class="qs-btn stagger">Get In Touch</a>
    </div>

    <div class="qs-image image-anim">
        <img src="{{asset('assets/images/choose-us/image2.jpeg')}}" alt="">
    </div>

</div>

<!-- SECTION 3 -->
<div class="qs-row">

    <div class="qs-content">
        <h3 class="stagger">Industry-Focused Digital Solutions</h3>
        <p class="stagger">
            We build modern digital solutions aligned with industry standards.
        </p>
        <a href="#" class="qs-btn stagger">Start Project</a>
    </div>

    <div class="qs-image image-anim">
        <img src="{{asset('assets/images/choose-us/image3.jpeg')}}" alt="">
    </div>

</div>

</section>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const rows = document.querySelectorAll(".qs-row");

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {

            const staggers = entry.target.querySelectorAll(".stagger");
            const image = entry.target.querySelector(".image-anim");

            if (entry.isIntersecting) {

                staggers.forEach((item, index) => {
                    setTimeout(() => {
                        item.classList.add("active");
                    }, index * 200);
                });

                if (image) image.classList.add("active");

            } else {

                staggers.forEach(item => item.classList.remove("active"));
                if (image) image.classList.remove("active");

            }

        });
    }, {
        threshold: 0.25
    });

    rows.forEach(row => observer.observe(row));

});
</script>

</main>