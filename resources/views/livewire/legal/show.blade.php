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
                    <h1 class="text-white">{{ $legal->title }}</h1>
                    <!-- Breadcrumb -->
                    <div class="d-flex justify-content-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Legals</li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $legal->title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =======================Page Banner END -->


    <!-- PAGE CONTENT -->
    <section class="py-5">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-10 col-xl-9">

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <b> Last updated: {{ now()->format('F Y') }}</b>
                            {!! $legal->content !!}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

</main>