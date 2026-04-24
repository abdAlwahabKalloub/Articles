<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Article Detail Page</title>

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
                <a class="navbar-brand" href="{{ route('website.article_details', $latestArticle->id) }}">
                    <i class="bi-back"></i>
                    <span>Article Details</span>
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
                            <a class="nav-link click-scroll" href="{{ route('website.index')}}">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll"
                                href="{{ route('website.article_details', $latestArticle->id) }}">Article Details</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link click-scroll" href="{{ route('website.list')}}">Aritcles List</a>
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


        <header class="site-header d-flex flex-column justify-content-center align-items-center">
            <div class="container">

                <div class="row justify-content-center align-items-center">

                    <div class="col-lg-5 col-12 mb-5">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('website.index')}}">Homepage</a></li>

                                <li class="breadcrumb-item active" aria-current="page">
                                    {{ $articles->category->name ?? '' }}
                                </li>
                            </ol>
                        </nav>

                        <h2 class="text-white">{{ $articles->title }}</h2>
                        <div class="d-flex align-items-center mt-5">
                            <a href="#topics-detail" class="btn custom-btn custom-border-btn smoothscroll me-4">Read
                                More</a>

                            <a href="#top" class="custom-icon bi-bookmark smoothscroll"></a>
                        </div>
                    </div>

                    <div class=" col-lg-3 col-6">
                        <div class=class="topics-detail-block bg-white shadow-lg"
                            style="width: 300px; height: 300px; overflow: hidden; border-radius: 15px; margin: auto;">
                            <img src="{{ asset('storage/images/article/' . $articles->image) }}"
                                alt="{{ $articles->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>

                </div>
            </div>
        </header>


        <section class="topics-detail-section section-padding" id="topics-detail">
            <div class="container">
                <div class="row">

                    <div class="col-lg-8 col-12 m-auto">
                        <h3 class="mb-4">{{ $articles->title }}</h3>

                        <p>{{ $articles->full_description }}</p>


                    </div>

                </div>
            </div>
            <a href="{{ route('website.list') }}#category-{{ $articles->category_id }}"
                class="btn btn-outline-primary btn-info" style="border-radius: 50px; padding: 10px 20px;">
                Browse more about Category: {{ $articles->category->name ?? 'غير مصنف' }}
            </a>
        </section>

        <section class="section-padding section-bg">
            <div class="row mt-5">
                <div class="col-12">
                    <div
                        style="background: #eef2f3; padding: 25px; border-radius: 15px; border-right: 5px solid #28a745;">
                        <h4 style="margin-bottom: 15px;">About Auther</h4>

                        <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap;">

                            <div style="flex: 1; display: flex; flex-direction: column; gap: 10px;">
                                <p><strong>Name:</strong>
                                    {{ $articles->auther->user ? ($articles->auther->user->first_name . ' ' . $articles->auther->user->last_name) : 'مؤلف غير معروف' }}
                                </p>

                                <p><strong>Email: </strong>
                                    <a href="mailto:{{ $articles->auther->email}}" class="site-footer-link">
                                        {{ $articles->auther->email ?? ""}} </a>
                                </p>

                                <p><strong>Mobile: </strong>
                                    <a href="tel:{{ $articles->auther->user->mobile}}" class="site-footer-link">
                                        {{ $articles->auther->user->mobile ?? ""}} </a>
                                </p>
                            </div>

                            <div
                                style="width: 300px; height: 300px; border-radius: 10px; overflow: hidden; flex-shrink: 0;">
                                <img src="{{ $articles->auther->user->image ? asset('storage/images/auther/' . $articles->auther->user->image) : asset('default-avatar.png') }}"
                                    alt="Author Image" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>

                        </div>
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
    <script src="{{ asset('website/js/custom.js') }}"></script>

</body>

</html>