<main>

    <!-- PAGE BANNER -->
    <section class="bg-blue align-items-center d-flex"
        style="background:url(assets/images/pattern/04.png) no-repeat center center;background-size:cover;">

        <div class="container">
            <div class="row">
                <div class="col-12 text-center">

                    <h1 class="text-white">{{ $legal->title }}</h1>

                    <div class="d-flex justify-content-center">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                <li class="breadcrumb-item"><a href="#">Home</a></li>
                                <li class="breadcrumb-item active">{{ $legal->title }}</li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </div>
    </section>


    <!-- PAGE CONTENT -->
    <section class="py-5">
        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-10 col-xl-9">

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            {!! $legal->content !!}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>

</main>