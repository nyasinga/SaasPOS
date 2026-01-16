<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Account Expired</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="all,follow">
    @if(!config('database.connections.saleprosaas_landlord'))
    <link rel="icon" type="image/png" href="{{url('logo', $general_setting->site_logo ?? 'default.png')}}" />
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
    <link rel="icon" type="image/png" href="{{url('../../logo', $general_setting->site_logo ?? 'default.png')}}" />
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

      .expired-card {
          border-radius: var(--auth-card-radius);
          border: none;
          box-shadow: 0 24px 60px rgba(15, 23, 42, 0.35);
          overflow: hidden;
          animation: fadeInUp .55s ease-out;
          max-width: 600px;
          width: 100%;
      }

      .expired-visual {
          background: linear-gradient(155deg, rgba(239, 68, 68, 0.95), rgba(248, 113, 113, 0.75));
          color: #fff;
          position: relative;
          padding: 3rem 2rem;
          text-align: center;
          animation: panelFloat 8s ease-in-out infinite;
      }

      .expired-visual::after {
          content: "";
          position: absolute;
          inset: 0;
          background: radial-gradient(circle at 25% 25%, rgba(255, 255, 255, 0.22), transparent 55%),
                      radial-gradient(circle at 80% 75%, rgba(255, 255, 255, 0.18), transparent 60%);
          opacity: 0.8;
      }

      .expired-visual > div {
          position: relative;
          z-index: 1;
      }

      .expired-icon {
          font-size: 80px;
          margin-bottom: 1.5rem;
          animation: pulse 2s ease-in-out infinite;
      }

      .expired-content {
          background: #fff;
          padding: 3rem 2.5rem;
          text-align: center;
      }

      .expired-title {
          font-size: 2rem;
          font-weight: 700;
          color: #1e293b;
          margin-bottom: 1rem;
      }

      .expired-message {
          font-size: 1.1rem;
          color: #64748b;
          line-height: 1.7;
          margin-bottom: 2rem;
      }

      .expired-actions {
          display: flex;
          gap: 1rem;
          justify-content: center;
          flex-wrap: wrap;
      }

      .btn-primary-custom {
          background: linear-gradient(135deg, #2563eb, #3b82f6);
          border: none;
          color: #fff;
          padding: 0.875rem 2rem;
          border-radius: 12px;
          font-weight: 600;
          font-size: 1rem;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 0.5rem;
          transition: all 0.3s ease;
          box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
      }

      .btn-primary-custom:hover {
          transform: translateY(-2px);
          box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
          color: #fff;
          text-decoration: none;
      }

      .btn-secondary-custom {
          background: #f1f5f9;
          border: 1px solid #e2e8f0;
          color: #475569;
          padding: 0.875rem 2rem;
          border-radius: 12px;
          font-weight: 600;
          font-size: 1rem;
          text-decoration: none;
          display: inline-flex;
          align-items: center;
          gap: 0.5rem;
          transition: all 0.3s ease;
      }

      .btn-secondary-custom:hover {
          background: #e2e8f0;
          color: #334155;
          text-decoration: none;
          transform: translateY(-2px);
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

      @keyframes panelFloat {
          0%, 100% {
              transform: translateY(0px);
          }
          50% {
              transform: translateY(-8px);
          }
      }

      @keyframes pulse {
          0%, 100% {
              transform: scale(1);
          }
          50% {
              transform: scale(1.1);
          }
      }

      @media (max-width: 991.98px) {
          body.auth-body {
              padding: 24px 12px;
          }

          .expired-content {
              padding: 2rem 1.5rem;
          }

          .expired-title {
              font-size: 1.5rem;
          }

          .expired-actions {
              flex-direction: column;
          }

          .btn-primary-custom,
          .btn-secondary-custom {
              width: 100%;
              justify-content: center;
          }
      }
  </style>
  </head>
  <body class="auth-body">
    <div class="expired-card">
      <div class="expired-visual">
        <div>
          <div class="expired-icon">
            <i class="fa fa-clock-o" aria-hidden="true"></i>
          </div>
          <h1 style="font-size: 2.5rem; font-weight: 700; margin: 0;">Account Expired</h1>
        </div>
      </div>
      <div class="expired-content">
        <h2 class="expired-title">Your Account Has Expired</h2>
        <p class="expired-message">
          We're sorry, but your account access period has ended.
          <br><br>
          If you'd like to continue using our platform, please contact us to renew your subscription.
        </p>
        <div class="expired-actions">
          <a href="{{ route('login') }}" class="btn-primary-custom">
            <i class="fa fa-sign-in" aria-hidden="true"></i>
            Back to Login
          </a>
          @if(config('database.connections.saleprosaas_landlord') && !empty(env('CENTRAL_DOMAIN')))
          <a href="https://{{ env('CENTRAL_DOMAIN') }}/contact-for-renewal?id={{ $subdomain ?? 'demo' }}" target="_blank" class="btn-secondary-custom">
            <i class="fa fa-envelope" aria-hidden="true"></i>
            Contact Us
          </a>
          @endif
        </div>
      </div>
    </div>
  </body>
</html>


