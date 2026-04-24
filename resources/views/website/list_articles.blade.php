<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    <title>Aritcles List</title>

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

<body class="topics-listing-page" id="top">

    <main>

        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('website.list')}}">
                    <i class="bi-back"></i>
                    <span>Articles List</span>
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

                <div class="row align-items-center">

                    <div class="col-lg-5 col-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('website.index')}}">Homepage</a></li>

                                <li class="breadcrumb-item active" aria-current="page">Aritcles List</li>
                            </ol>
                        </nav>

                        <h2 class="text-white">Topics Listing</h2>
                    </div>

                </div>
            </div>
        </header>


        <section class="section-padding">
            @foreach($categories as $category)
                <div class="container mt-5">
                    <h3 class="mb-4">{{ $category->name }}</h3>

                    <div class="row" id="category-{{ $category->id }}">
                        @foreach($category->articles as $index => $article)
                                    <div class="col-lg-4 col-md-6 col-12 mb-4 {{ $index >= 3 ? 'd-none hidden-article' : '' }}">
                                        <div class="custom-block bg-white shadow-lg">
                                            <a href="{{ route('website.article_details', $article->id) }}">
                                                <div class="custom-block">
                                                    <h4>{{ $category->name }}</h4>
                                                    <h6>{{ $category->description }}</h6>
                                                    <div class="d-flex">
                                                        <div>
                                                            <h5 class="mb-2">{{ $article->title }}</h5>
                                                            <p class="mb-0">{{
                            \Illuminate\Support\Str::limit($article->short_description, 50) }}</p>
                                                        </div>
                                                        <span class="badge bg-design rounded-pill ms-auto">+</span>
                                                    </div>
                                                    <img src="{{ asset('storage/images/article/' . $article->image) }}"
                                                        class="custom-block-image img-fluid" alt="">
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                        @endforeach
                    </div>

                    @if($category->articles->count() > 3)
                        <div class="text-center mb-5">
                            <button onclick="showMore(this, 'category-{{ $category->id }}')"
                                style="border: 2px solid #007bff; background: transparent; color: #007bff; padding: 10px 25px; border-radius: 50px; font-weight: bold; transition: 0.3s;">
                                + Show more
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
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

    <script>
        function showMore(btn, rowId) {
            // البحث عن المقالات المخفية داخل نفس الـ Row
            const row = document.getElementById(rowId);
            const hiddenArticles = row.querySelectorAll('.hidden-article');

            // إظهار المقالات
            hiddenArticles.forEach(item => {
                item.classList.remove('d-none');
            });

            // إخفاء الزر بعد الضغط
            btn.style.display = 'none';
        }
    </script>

</body>

</html>