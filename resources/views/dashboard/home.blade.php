@extends('dashboard.parent')

@section('Title', 'Home')
@section('main_title', 'Home')
@section('sub_itle', 'Home')

@section('content')
    <div class="row justify-content-center"> 

        <div class="col-lg-4 col-12">
            <a href="{{ route('admins.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-info"> <div class="inner">
                        <h3>{{ $admins }}</h3>
                        <p>Number of Admins</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-12">
            <a href="{{ route('authers.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-success"> <div class="inner">
                        <h3>{{ $authers }}</h3>
                        <p>Number of Authers</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>
        
    </div>

    <div class="row justify-content-center"> 

        <div class="col-lg-4 col-12">
            <a href="{{ route('articles.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-primary"> <div class="inner">
                        <h3>{{ $articles }}</h3>
                        <p>Number of Articles</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-12">
            <a href="{{ route('categories.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-warning"> <div class="inner">
                        <h3>{{ $categories }}</h3>
                        <p>Number of Categories</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>
        
    </div>

    <div class="row justify-content-center"> 

        <div class="col-lg-4 col-12">
            <a href="{{ route('cities.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-secondary"> <div class="inner">
                        <h3>{{ $cities }}</h3>
                        <p>Number of Cities</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>

        <div class="col-lg-4 col-12">
            <a href="{{ route('countries.index') }}" style="text-decoration: none; color: inherit;">
                <div class="small-box bg-danger"> <div class="inner">
                        <h3>{{ $countries }}</h3>
                        <p>Number of Countries</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-flag"></i>
                    </div>
                    <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
                </div>
            </a>
        </div>
        
    </div>
@endsection