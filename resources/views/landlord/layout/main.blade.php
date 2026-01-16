<!DOCTYPE html>
<html dir="@if( Config::get('app.locale') == 'ar' || (isset($general_setting) && $general_setting->is_rtl)){{'rtl'}}@endif">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <link rel="icon" type="image/png" href="{{isset($general_setting) && $general_setting->site_logo ? url('logo', $general_setting->site_logo) : ''}}" />
  <title>{{isset($general_setting) ? $general_setting->site_title : 'SalePro SaaS'}}</title>
  <meta name="description" content="">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="all,follow">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Bootstrap CSS-->
  <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
  <link rel="preload" href="<?php echo asset('vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/bootstrap-toggle/css/bootstrap-toggle.min.css') ?>" rel="stylesheet">
  </noscript>
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/bootstrap-datepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" href="<?php echo asset('vendor/jquery-timepicker/jquery.timepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/awesome-bootstrap-checkbox.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <link rel="preload" href="<?php echo asset('vendor/bootstrap/css/bootstrap-select.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <!-- Font Awesome CSS-->
  <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet">
  </noscript>
  <!-- Drip icon font-->
  <link rel="preload" href="<?php echo asset('vendor/dripicons/webfont.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <noscript>
    <link href="<?php echo asset('vendor/dripicons/webfont.css') ?>" rel="stylesheet">
  </noscript>

  <!-- jQuery Circle-->
  <link rel="preload" href="<?php echo asset('css/grasp_mobile_progress_circle-1.0.0.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <!-- Custom Scrollbar-->
  <link rel="preload" href="<?php echo asset('vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">

  @if(Route::current()->getName() != '/')
  <!-- date range stylesheet-->
  <link rel="preload" href="<?php echo asset('vendor/daterange/css/daterangepicker.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  <!-- table sorter stylesheet-->
  <link rel="preload" href="<?php echo asset('vendor/datatable/dataTables.bootstrap4.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
  @endif

  <link rel="stylesheet" href="<?php echo asset('css/style.default.css') ?>" id="theme-stylesheet" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('css/dropzone.css') ?>">
  <!-- Modern Sidebar Stylesheet -->
  <link rel="stylesheet" href="<?php echo asset('css/sidebar-modern.css') ?>" type="text/css">
  <!-- Custom stylesheet - for your changes-->
  <link rel="stylesheet" href="<?php echo asset('css/custom-' . (isset($general_setting) ? $general_setting->theme : 'default.css')) ?>" type="text/css" id="custom-style">

  @if( Config::get('app.locale') == 'ar' || (isset($general_setting) && $general_setting->is_rtl))
  <!-- RTL css -->
  <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap-rtl.min.css') ?>" type="text/css">
  <link rel="stylesheet" href="<?php echo asset('css/custom-rtl.css') ?>" type="text/css" id="custom-style">
  @endif

  <!-- Superadmin Custom Styles -->
  <style>
    /* Enhanced button styles */
    .btn-primary {
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(124, 92, 196, 0.4);
    }

    /* Card enhancements */
    .card {
      transition: all 0.3s ease;
    }
    .card:hover {
      box-shadow: 0 4px 20px rgba(0,0,0,0.1) !important;
    }

    /* Table row hover */
    .table tbody tr {
      transition: background 0.2s ease;
    }

    /* Form input enhancements */
    .form-control {
      transition: all 0.3s ease;
    }
    .form-control:focus {
      transform: translateY(-1px);
    }

    /* Sidebar active state */
    .side-menu li a.active {
      background: linear-gradient(135deg, rgba(124, 92, 196, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
      border-left: 3px solid #7c5cc4;
      color: #7c5cc4;
      font-weight: 600;
    }

    /* Loader + entry transitions */
    body.layout-preload .side-navbar,
    body.layout-preload .page {
      opacity: 0;
      transform: translateY(16px);
    }

    body.layout-ready .side-navbar,
    body.layout-ready .page {
      opacity: 1;
      transform: translateY(0);
      transition: opacity 0.35s ease, transform 0.35s ease;
    }

    #loader {
      position: fixed;
      inset: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, #111827, #1f2937);
      z-index: 1040;
      transition: opacity 0.35s ease;
    }

    #loader::after {
      content: "";
      width: 46px;
      height: 46px;
      border-radius: 50%;
      border: 3px solid rgba(255, 255, 255, 0.2);
      border-top-color: #7c5cc4;
      animation: loader-spin 0.8s linear infinite;
    }

    #loader.loader-hidden {
      opacity: 0;
      pointer-events: none;
      display: none !important;
      visibility: hidden !important;
      z-index: -1 !important;
    }
    
    /* Hide loader when modal is open */
    body.modal-open #loader {
      display: none !important;
      visibility: hidden !important;
      opacity: 0 !important;
      pointer-events: none !important;
      z-index: -1 !important;
    }

    @keyframes loader-spin {
      to {
        transform: rotate(360deg);
      }
    }
  </style>
</head>

<body class="layout-preload @if(isset($theme) && $theme == 'dark')dark-mode dripicons-brightness-low @endif">
  <div id="loader"></div>
  <!-- Side Navbar -->
  <nav class="side-navbar shrink d-print-none">
    <span class="brand-big">
      <a href="{{route('superadmin.dashboard') }}">
      @if(isset($general_setting) && $general_setting->site_logo)
      <img src="{{url('logo', $general_setting->site_logo)}}" width="115">
      @else
        <h1 class="d-inline">{{isset($general_setting) ? $general_setting->site_title : 'SalePro SaaS'}}</h1>      
      @endif
      </a>
    </span>
    @include('landlord.layout.sidebar')
  </nav>

  <div class="page">
    <!-- navbar-->
    <header class="container-fluid">
      <nav class="navbar">
        <a id="toggle-btn" href="#" class="menu-btn"><i class="fa fa-bars"> </i></a>

        <ul class="nav-menu list-unstyled d-flex flex-md-row align-items-md-center">
          <div class="dropdown">
            <a class="btn-pos btn-sm" type="button" data-toggle="dropdown" aria-expanded="false" style="background: #7c5cc4; border-color: #7c5cc4;">
              <i class="dripicons-plus"></i>
            </a>
            <ul class="dropdown-menu">
              <li class="dropdown-item"><a href="{{url('superadmin/tenants')}}" onclick="event.preventDefault(); window.location.href='{{url('superadmin/tenants')}}'; setTimeout(function(){ $('#addClientModal').modal('show'); }, 500);">{{__('db.Add Tenant')}}</a></li>
              <li class="dropdown-item"><a href="{{url('superadmin/packages/create')}}">{{__('db.Add Package')}}</a></li>
            </ul>
          </div>

          <li class="nav-item"><a href="{{url('superadmin/dashboard')}}" class="nav-link"> <i class="dripicons-meter"></i>{{__('db.Dashboard')}}</a></li>

          <li class="nav-item d-md-none"><a href="#" class="nav-link open-search"><i class="dripicons-search"></i></a></li>

          <li class="nav-item"><a href="#" class="nav-link switch-theme"><i class="dripicons-brightness-max"></i></a></li>
          <li class="nav-item"><a href="#" class="nav-link" id="btnFullscreen"><i class="dripicons-expand"></i></a></li>

          <li class="nav-item dropdown"><a id="notifications" rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link"><i class="dripicons-bell"></i></a>
            <ul class="dropdown-menu notifications notifications-danger" aria-labelledby="notifications">
              <li><a rel="nofollow" href="#" class="dropdown-item">
                  <div class="notification">
                    <div class="notification-content"><i class="fa fa-envelope bg-green"></i>{{__('db.You have 6 new messages')}}
                    </div>
                    <div class="notification-time"><small>4 minutes ago</small></div>
                  </div></a></li>
            </ul>
          </li>

          <li class="nav-item dropdown"><a rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link">
              <i class="dripicons-web"></i>
            </a>
            <ul class="dropdown-menu languages dropdown-menu-right">
              @if(isset($languages))
                @foreach($languages as $language)
                  <li><a rel="nofollow" href="#" class="dropdown-item"> {{$language->name}} </a></li>
                @endforeach
              @endif
            </ul>
          </li>

          <li class="nav-item dropdown user-dropdown">
            <a rel="nofollow" data-target="#" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link d-flex align-items-center">
              <img src="{{asset('img/avatar-1.jpg')}}" alt="..." class="img-fluid rounded-circle" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'40\' height=\'40\'%3E%3Ccircle cx=\'20\' cy=\'20\' r=\'18\' fill=\'%237c5cc4\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'white\' font-size=\'16\' font-weight=\'bold\'%3E{{ substr(Auth::user()->name ?? 'A', 0, 1) }}%3C/text%3E%3C/svg%3E';">
              <span class="d-none d-md-inline">{{Auth::user()->name ?? 'Superadmin'}}</span>
            </a>
            <ul aria-labelledby="languages" class="dropdown-menu dropdown-menu-right shadow-sm">
              <li><a rel="nofollow" href="#" class="dropdown-item">{{__('db.Setting')}} </a></li>
              <li><div class="dropdown-divider my-1"></div></li>
              <li>
                <form method="POST" action="{{ route('superadmin.logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger d-flex align-items-center">
                    <i class="dripicons-power mr-2"></i>{{__('db.logout')}}
                  </button>
                </form>
              </li>
            </ul>
          </li>
        </ul>
      </nav>
    </header>

    <!-- Counts Section -->
    <section class="dashboard-header section-padding">
      <div class="container-fluid">
        @yield('content')
      </div>
    </section>

    <!-- Page Footer-->
    <footer class="main-footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-6">
            <p>{{isset($general_setting) ? $general_setting->developed_by : 'LionCoders'}} &copy; {{date('Y')}}</p>
          </div>
          <div class="col-sm-6 text-right">
            <p>Version 2.1.0</p>
          </div>
        </div>
      </div>
    </footer>
  </div>

  <!-- JavaScript files-->
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery-ui.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/popper.js/umd/popper.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap/js/bootstrap.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap-toggle/js/bootstrap-toggle.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/bootstrap/js/bootstrap-select.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('js/grasp_mobile_progress_circle-1.0.0.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/jquery.cookie/jquery.cookie.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/chart.js/Chart.min.js') ?>"></script>
  @if(Route::currentRouteName() == 'superadmin.dashboard' || request()->is('superadmin/dashboard'))
  <script type="text/javascript" src="<?php echo asset('js/charts-home.js') ?>"></script>
  @endif
  <script type="text/javascript" src="<?php echo asset('vendor/jquery-validation/jquery.validate.min.js') ?>"></script>
  <script type="text/javascript" src="<?php echo asset('vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js') ?>"></script>
  @if( Config::get('app.locale') == 'ar' || (isset($general_setting) && $general_setting->is_rtl))
  <script type="text/javascript" src="<?php echo asset('js/front_rtl.js') ?>"></script>
  @else
  <script type="text/javascript" src="<?php echo asset('js/front.js') ?>"></script>
  @endif

  <script>
    // Handle loader & reveal animation
    document.addEventListener('DOMContentLoaded', function () {
      document.body.classList.add('layout-ready');
      document.body.classList.remove('layout-preload');

      var loader = document.getElementById('loader');
      if (loader) {
        loader.classList.add('loader-hidden');
        loader.addEventListener('transitionend', function () {
          loader.parentElement.removeChild(loader);
        }, { once: true });
      }
    });

    // Auto-open modal if URL has hash
    $(document).ready(function() {
      if (window.location.hash === '#add-client') {
        setTimeout(function() {
          $('#loader').remove();
          $('#addClientModal').modal('show');
        }, 500);
      }
    });
    
    // Ensure loader doesn't block modals
    $(document).on('show.bs.modal', '.modal', function() {
      $('#loader').remove();
      $('#loader').hide();
      $('#loader').css({
        'display': 'none !important',
        'visibility': 'hidden !important',
        'opacity': '0 !important',
        'pointer-events': 'none !important',
        'z-index': '-1 !important'
      });
    });
  </script>

  @yield('js')
  @stack('js')
</body>
</html>
