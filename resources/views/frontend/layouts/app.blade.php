<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <meta charset="utf-8" />        
        <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="{{ setting('meta_description') }}">
        <meta name="keyword" content="{{ setting('meta_keyword') }}">

        <title>@yield('title') | {{ config('app.name') }}</title>        

        @include('frontend.includes.meta')

        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="frontend/assets/favicon.ico" />
        <link rel="apple-touch-icon" sizes="76x76" href="frontend/assets/favicon.ico">
        <link rel="icon" type="image/png" href="frontend/assets/favicon.ico">

        <!-- Shortcut Icon -->
        <link rel="shortcut icon" href="frontend/assets/favicon.ico">
        <link rel="icon" type="image/ico" href="frontend/assets/favicon.ico" />

        <!-- Custom Google font-->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&amp;display=swap" rel="stylesheet" />
        
        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">    

        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet" />
                
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="frontend/css/styles.css" rel="stylesheet" />
        
    </head>

<body>


    <div class="frontend">

    @include('frontend.includes.nav')


    <main>
        @yield('content')
    </main>

    @include('frontend.includes.footer')

    </div>

</body>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="js/scripts.js"></script>

</html>