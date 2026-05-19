
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        FastNet ISP System
    </title>
<link rel="icon"
      type="image/png"
      href="{{ asset('images/icon.png') }}">
    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Lucide Icons -->

    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Fonts -->

    <link rel="preconnect"
          href="https://fonts.bunny.net">

    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
          rel="stylesheet" />

    <!-- Vite -->

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <!-- CUSTOM STYLING -->

    <style>

        /*
        |--------------------------------------------------------------------------
        | BODY
        |--------------------------------------------------------------------------
        */

        body
        {
            margin: 0;

            padding: 0;

            min-height: 100vh;

            background:
            linear-gradient(
                135deg,
                #050505,
                #0d0d0d,
                #111111
            );

            font-family:
                Figtree,
                sans-serif;

            overflow-x: hidden;
        }

        /*
        |--------------------------------------------------------------------------
        | LOGIN WRAPPER
        |--------------------------------------------------------------------------
        */

        .auth-wrapper
        {
            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;
        }

        /*
        |--------------------------------------------------------------------------
        | AUTH CARD
        |--------------------------------------------------------------------------
        */

        .auth-card
        {
            width: 100%;

            max-width: 450px;

            background:
                rgba(255,255,255,0.03);

            border:
                1px solid rgba(255,255,255,0.06);

            backdrop-filter:
                blur(18px);

            border-radius: 28px;

            padding: 40px 35px;

            box-shadow:
                0 0 40px rgba(0,0,0,0.40);
        }

        /*
        |--------------------------------------------------------------------------
        | LOGO
        |--------------------------------------------------------------------------
        */

        .auth-logo
        {
            width: 120px;

            margin-bottom: 20px;

            filter:
                drop-shadow(
                    0 0 20px rgba(34,197,94,0.20)
                );
        }

        /*
        |--------------------------------------------------------------------------
        | TITLES
        |--------------------------------------------------------------------------
        */

        .auth-title
        {
            color: white;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 8px;
        }

        .auth-subtitle
        {
            color: #9ca3af;

            font-size: 14px;

            margin-bottom: 30px;
        }

        /*
        |--------------------------------------------------------------------------
        | FORM
        |--------------------------------------------------------------------------
        */

        .form-label
        {
            color: #d1d5db;

            font-size: 14px;

            margin-bottom: 8px;
        }

        .form-control
        {
            height: 52px;

            background:
                rgba(255,255,255,0.04);

            border:
                1px solid rgba(255,255,255,0.08);

            color: white;

            border-radius: 14px;
        }

        .form-control:focus
        {
            background:
                rgba(255,255,255,0.06);

            border-color:
                #22c55e;

            color: white;

            box-shadow:
                0 0 0 0.15rem rgba(34,197,94,0.15);
        }

        /*
        |--------------------------------------------------------------------------
        | BUTTON
        |--------------------------------------------------------------------------
        */

        .btn-fastnet
        {
            height: 52px;

            border: none;

            border-radius: 14px;

            background:
                linear-gradient(
                    135deg,
                    #16a34a,
                    #22c55e
                );

            color: white;

            font-weight: 600;

            transition: 0.3s ease;
        }

        .btn-fastnet:hover
        {
            transform:
                translateY(-1px);

            box-shadow:
                0 10px 25px rgba(34,197,94,0.25);
        }

        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media(max-width:768px)
        {
            .auth-card
            {
                padding: 30px 24px;

                border-radius: 24px;
            }

            .auth-title
            {
                font-size: 25px;
            }

            .auth-logo
            {
                width: 100px;
            }
        }

    </style>

</head>

<body>

    @yield('content')

    <!-- Bootstrap -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>

        lucide.createIcons();

    </script>

</body>

</html>

