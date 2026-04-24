<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Artiles</title>

    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700&family=Open+Sans&display=swap"
        rel="stylesheet">

    <link href="{{ asset('website/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ asset('website/css/bootstrap-icons.css') }}" rel="stylesheet">

    <link href="{{ asset('website/css/templatemo-topic-listing.css') }}" rel="stylesheet">
    <!--

TemplateMo 590 topic listing

https://templatemo.com/tm-590-topic-listing

-->
</head>

<body id="top">

    <main>

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('website.index')}}">
                    <i class="bi-back"></i>
                    <span>Articles</span>
                </a>

                <div class="d-lg-none ms-auto me-4">
                    <a href="#top" class="navbar-icon bi-person smoothscroll"></a>
                </div>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-lg-5 me-lg-auto">
                        <li class="nav-item">
                            <a class="nav-link " href="{{ route('website.index')}}">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link "
                                href="{{ route('website.article_details', $latestArticle->id) }}">Article Details</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link " href="{{ route('website.list')}}">Aritcles List</a>
                        </li>


                    </ul>

                    <div class="d-none d-lg-block dropdown">
                        <a href="#" class="navbar-icon bi-person " role="button">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            @guest
                                <li><a class="dropdown-item" href="{{ route('view.login') }}">Login</a></li>
                            @endguest
                        </ul>
                    </div>
                </div>
            </div>
        </nav>


        <section class="hero-section d-flex justify-content-center align-items-center" id="section_1">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8 col-12 mx-auto">
                        <h1 class="text-white text-center">Discover new articles</h1>
                    </div>

                </div>
            </div>
        </section>


        <section class="featured-section">
            <div class="container">
                <div class="row justify-content-center">

                    <div class="col-lg-4 col-12 mb-4 mb-lg-0">
                        <div class="custom-block bg-white shadow-lg">
                            <a href="{{ route('website.article_details', $latestArticle->id) }}">
                                <div class="d-flex">
                                    <div>
                                        <h5 class="mb-2">{{ $latestArticle->category->name ?? ""}}</h5>

                                        <p class="mb-0">
                                            @if($latestArticle)
                                                <div>
                                                    <h2>{{ $latestArticle->title }}</h2>
                                                    <p>{{ $latestArticle->short_description }}</p>
                                                </div>
                                            @else
                                            <p>لا توجد مقالات لعرضها.</p>
                                        @endif
                                        </p>
                                    </div>

                                    <span class="badge bg-design rounded-pill ms-auto"></span>
                                </div>

                                <img src="{{ asset('storage/images/article/' . $latestArticle->image) ?? ""}}"
                                    class="custom-block-image img-fluid" alt="">
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-6 col-12">
                        <div class="custom-block custom-block-overlay">
                            <div class="d-flex flex-column h-100">
                                <img src="{{ asset('website/images/businesswoman-using-tablet-analysis.jpg') }}"
                                    class="custom-block-image img-fluid" alt="">

                                <div class="custom-block-overlay-text d-flex">
                                    <div>
                                        <h5 class="text-white mb-2">{{ $latestArticle->category->name ?? ""}}</h5>

                                        <p class="text-white">
                                        <div>
                                            <p>{{ $latestArticle->full_description }}</p>
                                        </div>
                                        </p>
                                    </div>

                                    <span class="badge bg-design rounded-pill ms-auto">+</span>
                                </div>


                                <div class="section-overlay"></div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>


        <section class="explore-section section-padding" id="section_2">
            <div class="container">
                <div class="row">

                    <div class="col-12 text-center">
                        <h2 class="mb-4">Browse Topics</h1>
                    </div>

                </div>
            </div>


            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="design-tab-pane" role="tabpanel"
                                aria-labelledby="design-tab" tabindex="0">
                                <div class="row">
                                    @foreach($last_3 as $article)
                                        <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                                            <div class="custom-block bg-white shadow-lg">
                                                <a href="{{ route('website.article_details', $article->id) }}">

                                                    <div class="custom-block">
                                                        <h4>{{ $article->category->name ?? 'عام' }}</h4>
                                                        <div class="d-flex">
                                                            <div>
                                                                <h5 class="mb-2">{{ $article->title}}
                                                                </h5>

                                                                <p class="mb-0">{{ $article->short_description }}</p>
                                                            </div>
                                                            <span class="badge bg-design rounded-pill ms-auto">+</span>
                                                        </div>
                                                        <img src="{{ asset('storage/images/article/' . $article->image) ?? ""}}"
                                                            class="custom-block-image img-fluid" alt="">
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <section class="contact-section section-padding section-bg" id="section_5">
                <div class="container">
                    <div class="row">

                        <div class="col-lg-12 col-12 text-center">
                            <h2 class="mb-5">Get in touch</h2>
                        </div>

                        <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                            <iframe class="google-map" src="https://maps.google.com/maps?q=UCAS,Gaza&output=embed"
                                width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3 mb-lg- mb-md-0 ms-auto">
                            <h4 class="mb-3">Address</h4>

                            <p>Palestine, Gaza strip, Gaza, Beach camp</p>

                            <hr>

                            <p class="d-flex align-items-center mb-1">
                                <span class="me-2">Phone</span>

                                <a href="tel: 972597109584" class="site-footer-link">
                                    +972597109584
                                </a>
                            </p>

                            <p class="d-flex align-items-center">
                                <span class="me-2">Email</span>

                                <a href="mailto:akalloub4@smail.ucas.edu.ps" class="site-footer-link">
                                    akalloub4@smail.ucas.edu.ps
                                </a>
                            </p>
                        </div>


                    </div>
                </div>
            </section>
    </main>

    <footer class="site-footer section-padding">
        <div class="container" style="background-color: #72eff1;">
            <div class="row">


                <div class="col-lg-3 col-md-4 col-6">
                    <h6 style="color: #050505 !important;" class="site-footer-title mb-3">Resources</h6>

                    <ul class="site-footer-links">
                        <li class="site-footer-link-item">
                            <a href="{{ route('website.index')}}" class="site-footer-link"
                                style="color: #f40707 !important;">Home</a>
                        </li>

                        <li class="site-footer-link-item">
                            <a href="{{ route('website.article_details', $latestArticle->id) }}"
                                class="site-footer-link" style="color: #f40707 !important;">Article Details</a>
                        </li>

                        <li class="site-footer-link-item">
                            <a href="{{ route('website.list')}}" class="site-footer-link"
                                style="color: #f40707 !important;">Aritcles List</a>
                        </li>
                    </ul>
                </div>


                <div class="col-lg-3 col-md-4 col-12 mt-4 mt-lg-0 ms-auto">

                    <p class="copyright-text mt-lg-5 mt-4" style="color: #000000 !important;">Copyright © 2048 Articles.
                        All rights reserved.
                    </p>

                </div>

            </div>
        </div>
    </footer>

    <!-- JAVASCRIPT FILES -->
    <script src="{{ asset('website/js/jquery.min.js') }}"></script>
    <script src="{{ asset('website/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('website/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('website/js/click-scroll.js') }}"></script>
    <script src="{{ asset('website/js/custom.js') }}"></script>

</body>

</html>