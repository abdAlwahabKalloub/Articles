<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Articles | @yield('Title')</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet"
    href="{{ asset('cms/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css') }}">
  <!-- iCheck -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- JQVMap -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/jqvmap/jqvmap.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ asset('cms/dist/css/adminlte.min.css') }}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/daterangepicker/daterangepicker.css') }}">
  <!-- summernote -->
  <link rel="stylesheet" href="{{ asset('cms/plugins/summernote/summernote-bs4.min.css') }}">

  @yield('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
  <div class="wrapper">

    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
      <ul class="navbar-nav ml-auto">

        <li class="nav-item">
          <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
            <i class="fas fa-th-large"></i>
          </a>
        </li>
      </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <!-- Brand Logo -->
      <a href="" class="brand-link">
        <img src="{{ asset('cms/dist/img/articleLogo.png') }}" alt="Article Logo"
          class="brand-image img-sauare elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">ARTICLE</span>
      </a>

      <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
          <div class="image">
            @php
              $user = null;
              $folder = '';
              if (auth('admin')->check()) {
                $user = auth('admin')->user();
                $folder = 'admin';
                $editRoute = route('admins.edit', $user->id);
              } elseif (auth('auther')->check()) {
                $user = auth('auther')->user();
                $folder = 'auther';
                $editRoute = route('authers.edit', $user->id);
              }else{
                $editRoute = route('website.index');
              }
            @endphp

            @if($user && $user->user->image)
              <img src="{{ asset('storage/images/' . $folder . '/' . $user->user->image) }}"
                class="img-circle elevation-2" alt="User Image">
            @else
              <img src="{{ asset('dist/img/default-avatar.png') }}" class="img-circle elevation-2" alt="User Image">
            @endif
          </div>

          <div class="info">
            @if($user && $user->user)
              <a href="{{ $editRoute }}" class="d-block">
                {{ $user->user->first_name . ' ' . $user->user->last_name }}
              </a>
            @else
              <a href="#" class="d-block">غير مسجل</a>
            @endif
          </div>
        </div>


        <!-- Sidebar Menu -->
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item menu-open">
              <a href="#" class="nav-link active bg-white">
                <i class="nav-icon fas fa-user"></i>
                <p>
                  {{ $folder }} user
                </p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('dashboard.home') }}" class="nav-link active bg-white">
                <i class="nav-icon far fas fa-home"></i>
                <p>Home</p>
              </a>
            </li>





            <li class="nav-header">User Management</li>
            <li class="nav-item">
              <a href="#" class="nav-link bg">
                <i class="nav-icon far fa-solid fa-user"></i>
                <p>
                  Admin
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('admins.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <!-- <i class="fa-solid fa-list"></i> -->
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('admins.create') }}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <!-- <i class="fa-solid fa-plus"></i> -->
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon far fa-solid fa-user"></i>
                <p>
                  Auther
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('authers.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <!-- <i class="fa-solid fa-list"></i> -->
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{ route('authers.create') }}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <!-- <i class="fa-solid fa-plus"></i> -->
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>

          

            <li class="nav-header">Contact Management</li>
            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-flag "></i>
                <!-- <i class="fa-solid fa-city"></i> -->
                <p>
                  Countries
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('countries.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('countries.create')}}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>


            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-city "></i>
                <!-- <i class="fa-solid fa-city"></i> -->
                <p>
                  Cities
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('cities.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('cities.create')}}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>


            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-layer-group "></i>
                <!-- <i class="fa-solid fa-layer-group"></i> -->
                <p>
                  Categories
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('categories.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('categories.create')}}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-item">
              <a href="#" class="nav-link">
                <i class="nav-icon fas fa-regular fa-newspaper "></i>
                <!-- <i class="fa-regular fa-newspaper"></i> -->
                <p>
                  Articles
                  <i class="fas fa-angle-left right"></i>
                </p>
              </a>
              <ul class="nav nav-treeview">
                <li class="nav-item">
                  <a href="{{ route('articles.index') }}" class="nav-link">
                    <i class="fas fa-solid fa-list nav-icon"></i>
                    <p>Index</p>
                  </a>
                </li>
                <li class="nav-item">
                  <a href="{{route('articles.create')}}" class="nav-link">
                    <i class="fas fa-plus nav-icon"></i>
                    <p>Create</p>
                  </a>
                </li>
              </ul>
            </li>

            <li class="nav-header">Settings</li>
            <li class="nav-item">
              <a href="{{ $editRoute }}" class="nav-link">
                <i class="fas fa-user-edit nav-icon"></i>
                <!-- <i class="fa-solid fa-user-pen"></i> -->
                <p>Edit your profile</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('password.edit') }}" class="nav-link">
                <i class="nav-icon fas fa-lock"></i>
                <!-- <i class="fa-solid fa-lock"></i> -->
                <p>Change Password</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('logout') }}" class="nav-link">
                <i class="nav-icon fas fa-sign-out-alt"></i>
                <!-- <i class="fa-solid fa-arrow-right-from-bracket"></i> -->
                <p>Logout</p>
              </a>
            </li>
          </ul>
        </nav>
        <!-- /.sidebar-menu -->
      </div>
      <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">@yield('main_title')</h1>
            </div><!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="{{ route('dashboard.home') }}">Home</a></li>

              </ol>
            </div><!-- /.col -->
          </div><!-- /.row -->
        </div><!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->

      @yield('content')

    </div>
    <!-- /.content-wrapper -->
    <footer class="main-footer">
      <strong>Copyright &copy; {{ now()->year}} - {{ now()->year + 1 }} <a
          href="{{ route('dashboard.home') }}">{{ env('APP_NAME') }}</a>.</strong>
      All rights reserved.
      <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> {{ env('App_Version') }}-rc
      </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
  </div>
  <!-- ./wrapper -->

  <!-- jQuery -->
  <script src="{{ asset('cms/plugins/jquery/jquery.min.js') }}"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="{{ asset('cms/plugins/jquery-ui/jquery-ui.min.js') }}"></script>
  <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
  <script>
    $.widget.bridge('uibutton', $.ui.button)
  </script>
  <!-- Bootstrap 4 -->
  <script src="{{ asset('cms/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <!-- ChartJS -->
  <script src="{{ asset('cms/plugins/chart.js/Chart.min.js') }}"></script>
  <!-- Sparkline -->
  <script src="{{ asset('cms/plugins/sparklines/sparkline.js') }}"></script>
  <!-- JQVMap -->
  <script src="{{ asset('cms/plugins/jqvmap/jquery.vmap.min.js') }}"></script>
  <script src="{{ asset('cms/plugins/jqvmap/maps/jquery.vmap.usa.js') }}"></script>
  <!-- jQuery Knob Chart -->
  <script src="{{ asset('cms/plugins/jquery-knob/jquery.knob.min.js') }}"></script>
  <!-- daterangepicker -->
  <script src="{{ asset('cms/plugins/moment/moment.min.js') }}"></script>
  <script src="{{ asset('cms/plugins/daterangepicker/daterangepicker.js') }}"></script>
  <!-- Tempusdominus Bootstrap 4 -->
  <script src="{{ asset('cms/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js') }}"></script>
  <!-- Summernote -->
  <script src="{{ asset('cms/plugins/summernote/summernote-bs4.min.js') }}"></script>
  <!-- overlayScrollbars -->
  <script src="{{ asset('cms/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js') }}"></script>
  <!-- AdminLTE App -->
  <script src="{{ asset('cms/dist/js/adminlte.js') }}"></script>
  <!-- AdminLTE for demo purposes -->
  <script src="{{ asset('cms/dist/js/demo.js') }}"></script>
  <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
  <script src="{{ asset('cms/dist/js/pages/dashboard.js') }}"></script>
  <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="{{ asset('js/crud.js') }}"></script>

  @yield('scripts')
</body>

</html>