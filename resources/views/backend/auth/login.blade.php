<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{$general_setting->site_title}}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <link rel="manifest" href="{{url('manifest.json')}}">
    @if(!config('database.connections.saleprosaas_landlord'))
    <link rel="icon" type="image/png" href="{{url('logo', $general_setting->site_logo)}}" />
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="<?php echo asset('vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>
    <!-- login stylesheet-->
    <link rel="stylesheet" href="<?php echo asset('css/auth.css') ?>" id="theme-stylesheet" type="text/css">
    <!-- Google fonts - Roboto -->
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Nunito:400,500,700" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css?family=Nunito:400,500,700" rel="stylesheet"></noscript>
    @else
    <link rel="icon" type="image/png" href="{{url('../../logo', $general_setting->site_logo)}}" />
    <!-- Bootstrap CSS-->
    <link rel="stylesheet" href="<?php echo asset('../../vendor/bootstrap/css/bootstrap.min.css') ?>" type="text/css">
    <!-- Font Awesome CSS-->
    <link rel="preload" href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="<?php echo asset('../../vendor/font-awesome/css/font-awesome.min.css') ?>" rel="stylesheet"></noscript>
    <!-- login stylesheet-->
    <link rel="stylesheet" href="<?php echo asset('../../css/auth.css') ?>" id="theme-stylesheet" type="text/css">
    <!-- Google fonts - Roboto -->
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Nunito:400,500,700" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css?family=Nunito:400,500,700" rel="stylesheet"></noscript>
    @endif
  </head>
  <style>
      :root {
          --auth-primary: #2563eb;
          --auth-dark: #0f172a;
          --auth-card-radius: 28px;
      }

      body.auth-body {
          min-height: 100vh;
          margin: 0;
          background: linear-gradient(135deg, rgba(15, 23, 42, 0.95), rgba(37, 99, 235, 0.85));
          font-family: 'Nunito', sans-serif;
          display: flex;
          align-items: center;
          justify-content: center;
          padding: 40px 12px;
      }

      .login-card {
          border-radius: var(--auth-card-radius);
          border: none;
          box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
          overflow: hidden;
          animation: fadeInUp .55s ease-out;
      }

      .login-visual {
          background: linear-gradient(155deg, rgba(37, 99, 235, 0.95), rgba(59, 130, 246, 0.75));
          color: #fff;
          position: relative;
          animation: panelFloat 8s ease-in-out infinite;
      }

      .login-visual::after {
          content: "";
          position: absolute;
          inset: 0;
          background: radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.22), transparent 55%),
                      radial-gradient(circle at 80% 75%, rgba(255, 255, 255, 0.18), transparent 60%);
          opacity: 0.8;
      }

      .login-visual > div {
          position: relative;
          z-index: 1;
      }

      .tenant-chip {
          display: inline-flex;
          align-items: center;
          gap: 0.5rem;
          border-radius: 999px;
          background: rgba(15, 23, 42, 0.28);
          padding: 0.4rem 0.95rem;
          letter-spacing: 0.04em;
          text-transform: uppercase;
          font-size: 0.75rem;
      }

      .feature-list {
          list-style: none;
          padding: 0;
          margin: 2rem 0 0;
      }

      .feature-list li {
          display: flex;
          align-items: center;
          margin-bottom: 0.8rem;
          font-size: 0.95rem;
          color: rgba(255, 255, 255, 0.85);
      }

      .feature-list i {
          margin-right: 0.6rem;
      }

      .login-form-section {
          background: #fff;
          padding: 2.5rem;
          height: 100%;
      }

      .dark-mode .login-form-section {
          background: rgba(15, 23, 42, 0.85);
          color: #e2e8f0;
      }

      .form-floating > label {
          color: #64748b;
      }

      .form-control {
          border-radius: 12px;
          padding: 0.9rem 1rem;
          border-color: #e2e8f0;
          transition: all 0.2s ease;
          box-shadow: 0 0 0 rgba(37, 99, 235, 0);
      }

      .form-control:focus {
          border-color: rgba(37, 99, 235, 0.6);
          box-shadow: 0 8px 20px rgba(37, 99, 235, 0.18);
      }

      .toggle-password {
          position: absolute;
          inset: 0.45rem 0.6rem auto auto;
          width: 2.2rem;
          height: calc(100% - 0.9rem);
          border: none;
          background: transparent;
          padding: 0;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          color: #64748b;
          cursor: pointer;
          transition: color 0.2s ease;
      }

      .toggle-password i {
          transition: transform 0.25s ease;
      }

      .toggle-password:hover,
      .toggle-password:focus {
          color: #2563eb;
      .toggle-password.is-visible i {
          transform: rotateY(180deg);
      }
          outline: none;
          box-shadow: none;
      }

      .btn-primary {
          border-radius: 12px;
          padding: 0.9rem 1rem;
          font-weight: 600;
          background: linear-gradient(135deg, #2563eb, #1d4ed8);
          border: none;
          box-shadow: 0 16px 35px rgba(37, 99, 235, 0.35);
          transition: transform 0.2s ease, box-shadow 0.2s ease;
      }

      .btn-primary:hover,
      .btn-primary:focus {
          background: linear-gradient(135deg, #1d4ed8, #1e40af);
          box-shadow: 0 20px 40px rgba(37, 99, 235, 0.4);
          transform: translateY(-1px) scale(1.015);
      }

      .support-note {
          font-size: 0.85rem;
          color: #64748b;
      }

      .dark-mode .support-note {
          color: rgba(226, 232, 240, 0.8);
      }

      .alert {
          border-radius: 12px;
          animation: fadeInDown 0.35s ease-out;
      }

      @media (max-width: 991.98px) {
          body.auth-body {
              padding: 24px 12px;
          }

          .login-form-section {
              padding: 2rem 1.5rem 2.5rem;
          }
      }

      @keyframes fadeInUp {
          from {
              opacity: 0;
              transform: translate3d(0, 24px, 0);
          }
          to {
              opacity: 1;
              transform: translate3d(0, 0, 0);
          }
      }

      @keyframes fadeInDown {
          from {
              opacity: 0;
              transform: translate3d(0, -8px, 0);
          }
          to {
              opacity: 1;
              transform: translate3d(0, 0, 0);
          }
      }

      @keyframes panelFloat {
          0%, 100% {
              transform: translateY(0px);
          }
          50% {
              transform: translateY(-8px);
          }
      }
  </style>
  </head>
  <body class="auth-body">
    @php
        $currentTenant = function_exists('tenant') ? tenant() : null;
        $tenantName = $currentTenant?->getAttribute('name') ?? $currentTenant?->data['name'] ?? $general_setting->site_title;
    @endphp
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">
          <div class="card login-card">
            <div class="row g-0">
              <div class="col-lg-5 d-none d-lg-flex align-items-end login-visual">
                <div class="p-5">
                  <span class="tenant-chip">
                    <i class="fa fa-sitemap"></i>
                    {{ $tenantName }} Portal
                  </span>
                  <h2 class="h1 fw-bold mt-4 mb-3">{{ $tenantName }}</h2>
                  <p class="mb-4" style="color: rgba(255,255,255,0.9);">
                    Welcome back to {{ $tenantName }}’s workspace—your unified hub for daily operations.
                  </p>
                  <ul class="feature-list">
                    <li><i class="fa fa-check-circle"></i> Review sales, inventory, and finances in one dashboard</li>
                    <li><i class="fa fa-check-circle"></i> Collaborate securely with your team via role-based access</li>
                    <li><i class="fa fa-check-circle"></i> Track performance trends with real-time insights</li>
                  </ul>
                </div>
              </div>
              <div class="col-lg-7">
                <div class="login-form-section h-100 d-flex flex-column justify-content-center">
                  <div class="text-center mb-4">
                    @if($general_setting->site_logo)
                        <img src="{{ url('logo', $general_setting->site_logo) }}" alt="Logo" class="img-fluid mb-3" style="max-height: 64px;">
                    @endif
                    <h1 class="h3 fw-bold mb-1">{{ __('db.LogIn') }}</h1>
                    <p class="text-muted mb-0">{{ __('db.Sign in to continue to the dashboard') }}</p>
                  </div>

                  @if(session()->has('delete_message'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      {{ session()->get('delete_message') }}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  @endif

                  @if(session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                      {!! session()->get('message') !!}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  @endif

                  @if(session()->has('not_permitted'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      {{ session()->get('not_permitted') }}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  @endif

                  @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                      {{ __('db.Invalid username or password') }}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                  @endif

                  <form method="POST" action="{{ route('login') }}" id="login-form" class="mt-2">
                    @csrf
                    <div class="form-floating mb-3">
                      <input
                        id="login-username"
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="john.doe"
                        value="{{ old('name') }}"
                        required
                        autocomplete="username"
                        autofocus>
                      <label for="login-username">{{ __('db.UserName') }}</label>
                      @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="mb-3 position-relative">
                      <div class="form-floating position-relative">
                        <input
                          id="login-password"
                          type="password"
                          name="password"
                          class="form-control @error('password') is-invalid @enderror"
                          placeholder="••••••••"
                          required
                          autocomplete="current-password">
                        <label for="login-password">{{ __('db.Password') }}</label>
                      </div>
                      <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                        <i class="fa fa-eye-slash"></i>
                      </button>
                      @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                      @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                          {{ __('db.Remember Me') }}
                        </label>
                      </div>
                      @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none">{{ __('db.Forgot Password?') }}</a>
                      @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100">{{ __('db.LogIn') }}</button>
                  </form>

                  <p class="support-note text-center mt-4">
                    {{ __('db.Do not have an account?') }}
                    <a href="{{ url('register') }}" class="text-decoration-none">{{ __('db.Register') }}</a>
                  </p>

                  <div class="text-center mt-4 small text-muted">
                    {{ __('db.Developed By') }} <span class="external">{{ $general_setting->developed_by }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if(!env('USER_VERIFIED') && !config('database.connections.saleprosaas_landlord'))
      <div class="switch-theme" id="switch-theme" style="background-color:rgba(255,255,255,0.9);border:1px solid #999;padding:15px;position:fixed;bottom:0px;left:0px;right:0px;z-index:99">
        <div class="row">
          <div class="col-md-4 text-center">
            <!-- This three button for demo only-->
            <div class="" style="font-size:11px;color:#666;margin-bottom:15px">Login as</div>
            <button type="submit" class="btn btn-sm btn-success admin-btn">Admin</button>
            <button type="submit" class="btn btn-sm btn-info staff-btn">Staff</button>
            <button type="submit" class="btn btn-sm btn-dark customer-btn">Customer</button>
          </div>
          <div class="col-md-8 text-center">
            <hr class="d-lg-none d-md-none d-sm-block">
            <div class="text-center" style="font-size:11px;color:#666;margin-bottom:15px">Premium Add-ons</div>
            <a href="?demo_db_name=saleprop_salepro" class="btn btn-primary btn-sm demo-btn">Default</a>
            <a href="?demo_db_name=saleprop_ecom" class="btn btn-primary btn-sm demo-btn">eCommerce</a>
            <!-- <a href="?demo_type=saleprop_woo" class="btn btn-primary btn-sm demo-btn">WooCommerce</a>
            <a href="?demo_type=salepro_restaurant" class="btn btn-primary btn-sm demo-btn">Restaurant</a> -->
            <a href="https://lion-coders.com/software/salepro-saas-pos-inventory-saas-php-script"  target="_blank" class="btn btn-primary btn-sm">SAAS</a>
                        <br><br>
          </div>
        </div>
      </div>
      @endif
    </div>
  </body>
</html>
@if(!config('database.connections.saleprosaas_landlord'))
<script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.min.js') ?>"></script>
@else
<script type="text/javascript" src="<?php echo asset('../../vendor/jquery/jquery.min.js') ?>"></script>
@endif
<script>
    @if(config('database.connections.saleprosaas_landlord'))
        if(localStorage.getItem("message")) {
            alert(localStorage.getItem("message"));
            localStorage.removeItem("message");
        }
        numberOfUserAccount = <?php echo json_encode($numberOfUserAccount)?>;
        @if($general_setting && $general_setting->package_id && Route::has('package.fetchData'))
        $.ajax({
            type: 'GET',
            async: false,
            url: '{{route("package.fetchData", $general_setting->package_id)}}',
            success: function(data) {
                if(data['number_of_user_account'] > 0 && data['number_of_user_account'] <= numberOfUserAccount) {
                    $(".register-section").addClass('d-none');
                }
            },
            error: function() {
                // Silently fail if route doesn't exist or package data unavailable
            }
        });
        @endif
    @endif

    $("div.alert").delay(4000).slideUp(600);

    var theme = <?php echo json_encode($theme); ?>;
    if(theme == 'dark') {
        $('body').addClass('dark-mode');
    }
    else {
        $('body').removeClass('dark-mode');
    }

    $('.toggle-password').click(function() {
        var passwordField = $("#login-password");
        var icon = $(this).find("i");

        if (passwordField.attr("type") === "password") {
            passwordField.attr("type", "text");
            icon.removeClass("fa-eye-slash").addClass("fa-eye");
            $(this).addClass('is-visible');
        } else {
            passwordField.attr("type", "password");
            icon.removeClass("fa-eye").addClass("fa-eye-slash");
            $(this).removeClass('is-visible');
        }
    });

    $('.demo-btn').on('click', function(e) {
        e.preventDefault();
        $("input[name='name']").focus().val('admin');
        $("input[name='password']").focus().val('admin');
        let form = $('#login-form');
        form.attr('action', $(this).attr('href'));
        form.submit();
    });


    $('.admin-btn').on('click', function(){
        $("input[name='name']").focus().val('admin');
        $("input[name='password']").focus().val('admin');
        $('#login-form').submit();
    });

    $('.staff-btn').on('click', function(){
        $("input[name='name']").focus().val('staff');
        $("input[name='password']").focus().val('staff');
        $('#login-form').submit();
    });

    $('.customer-btn').on('click', function(){
        $("input[name='name']").focus().val('james');
        $("input[name='password']").focus().val('james');
        $('#login-form').submit();
    });
  // ------------------------------------------------------- //
    // Material Inputs
    // ------------------------------------------------------ //

    var materialInputs = $('input.input-material');

    // activate labels for prefilled values
    materialInputs.filter(function() { return $(this).val() !== ""; }).siblings('.label-material').addClass('active');

    // move label on focus
    materialInputs.on('focus', function () {
        $(this).siblings('.label-material').addClass('active');
    });

    // remove/keep label on blur
    materialInputs.on('blur', function () {
        $(this).siblings('.label-material').removeClass('active');

        if ($(this).val() !== '') {
            $(this).siblings('.label-material').addClass('active');
        } else {
            $(this).siblings('.label-material').removeClass('active');
        }
    });
</script>
