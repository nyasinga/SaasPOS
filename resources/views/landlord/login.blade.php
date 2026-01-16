<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{$general_setting ? $general_setting->site_title : 'SuperAdmin Login'}}</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    <link rel="manifest" href="{{url('manifest.json')}}">
    <link rel="icon" type="image/png" href="{{$general_setting && $general_setting->site_logo ? url('logo', $general_setting->site_logo) : ''}}" />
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
  </head>
<style>
      :root {
          --auth-primary: #1d4ed8;
          --auth-primary-dark: #0f172a;
          --auth-card-radius: 28px;
      }

      body.auth-body {
          min-height: 100vh;
          margin: 0;
          background: linear-gradient(140deg, rgba(15, 23, 42, 0.95) 0%, rgba(22, 78, 255, 0.88) 100%);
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
          background: linear-gradient(160deg, rgba(37, 99, 235, 0.95), rgba(22, 78, 255, 0.75));
          position: relative;
          color: #fff;
          animation: panelFloat 8s ease-in-out infinite;
      }

      .login-visual::after {
          content: "";
          position: absolute;
          inset: 0;
          background: radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.25), transparent 55%),
                      radial-gradient(circle at 80% 80%, rgba(255, 255, 255, 0.18), transparent 60%);
          opacity: 0.75;
      }

      .login-visual > div {
          position: relative;
          z-index: 1;
      }

      .brand-chip {
          display: inline-flex;
          align-items: center;
          gap: 0.5rem;
          padding: 0.375rem 0.9rem;
          border-radius: 999px;
          background: rgba(15, 23, 42, 0.25);
          font-size: 0.75rem;
          letter-spacing: 0.04em;
          text-transform: uppercase;
      }

      .feature-list {
          list-style: none;
          padding: 0;
          margin: 2rem 0 0;
      }

      .feature-list li {
          display: flex;
          align-items: center;
          font-size: 0.9rem;
          margin-bottom: 0.75rem;
          color: rgba(255, 255, 255, 0.85);
      }

      .feature-list i {
          margin-right: 0.75rem;
      }

      .login-form-section {
          background: #fff;
          padding: 2.5rem;
          height: 100%;
      }

      .dark-mode .login-form-section {
          background: rgba(15, 23, 42, 0.82);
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
          color: #1d4ed8;
          outline: none;
          box-shadow: none;
      }

      .toggle-password.is-visible i {
          transform: rotateY(180deg);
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

      .text-white-80 {
          color: rgba(255, 255, 255, 0.8);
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
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">
          <div class="card login-card">
            <div class="row g-0">
              <div class="col-lg-5 d-none d-lg-flex align-items-end login-visual">
                <div class="p-5">
                  <span class="brand-chip">
                    <i class="fa fa-shield"></i>
                    Superadmin Console
                  </span>
                  <h2 class="h1 fw-bold mt-4 mb-3">Manage every tenant from a single dashboard.</h2>
                  <p class="text-white-80 mb-4">Stay on top of subscriptions, usage, and billing without leaving this screen.</p>
                  <ul class="feature-list">
                    <li><i class="fa fa-check-circle"></i> Onboard tenants in under a minute</li>
                    <li><i class="fa fa-check-circle"></i> Monitor package limits & renewals</li>
                    <li><i class="fa fa-check-circle"></i> Keep your entire SaaS estate secure</li>
                  </ul>
                </div>
              </div>
              <div class="col-lg-7">
                <div class="login-form-section h-100 d-flex flex-column justify-content-center">
                  <div class="text-center mb-4">
                    @if($general_setting && $general_setting->site_logo)
                        <img src="{{ url('logo', $general_setting->site_logo) }}" alt="Logo" class="img-fluid mb-3" style="max-height: 64px;">
                    @endif
                    <h1 class="h3 fw-bold mb-1">{{ $general_setting ? $general_setting->site_title : 'SuperAdmin' }}</h1>
                    <p class="text-muted mb-0">Sign in to control your tenants, packages, and billing.</p>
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

                  <form method="POST" action="{{ route('superadmin.login.store') }}" id="login-form" class="mt-2">
                    @csrf
                    <div class="form-floating mb-3">
                      <input
                        id="login-username"
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="admin"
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

                    <button type="submit" class="btn btn-primary w-100">{{ __('db.LogIn') }}</button>
                  </form>

                  <div class="support-note text-center mt-4">
                    Need assistance? <a href="mailto:{{ $general_setting->email ?? 'support@example.com' }}" class="text-decoration-none">{{ $general_setting->email ?? 'support@example.com' }}</a>
                  </div>

                  <div class="text-center mt-4 small text-muted">
                    {{ $general_setting ? $general_setting->developed_by : 'LionCoders' }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
<script type="text/javascript" src="<?php echo asset('vendor/jquery/jquery.min.js') ?>"></script>
<script>
    $(function () {
        $("div.alert").delay(4000).slideUp(600);

        var theme = <?php echo json_encode($theme); ?>;
        if (theme === 'dark') {
            $('body').addClass('dark-mode');
        } else {
            $('body').removeClass('dark-mode');
        }

        $('.toggle-password').on('click', function () {
            var passwordField = $('#login-password');
            var icon = $(this).find('i');

            if (passwordField.attr('type') === 'password') {
                passwordField.attr('type', 'text');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
                $(this).addClass('is-visible');
            } else {
                passwordField.attr('type', 'password');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
                $(this).removeClass('is-visible');
            }
        });
    });
</script>
