<!doctype HTML>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <!-- viewport meta -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="DarsPro - Ваш репетитор">
    <meta name="keywords" content="DarsPro, репетитор, Уроки">
    <title>DarsPro - Ваш репетитор</title>
    <link href="https://fonts.googleapis.com/css?family=Work+Sans:400,500,600" rel="stylesheet">
    <!-- inject:css-->
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/bootstrap/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/owl.carousel.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/trumbowyg.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/vendor_assets/css/venobox.css') }}">
    <link rel="stylesheet" href="{{ asset('public/style.css') }}">
    <!-- endinject -->
    <!-- Favicon Icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="public/img/favicon.png">
    <style>
        .placeh::placeholder {
              color: white;
              opacity: 1;
        }
        .white_box::before{
            background-color: white;
        }
        .country {
            background: none;
            border-color: #191c88;
            padding: 0;
        }
        #bs-example-navbar-collapse-1 .navbar-nav li .log_op {
            padding: 20px 45px;
            border-radius: 12px;
        }
        .bord-rad {
            border-radius: 12px;
        }
        .bord-rad .hero__content__title{
            padding-top: 80px;
        }
        .bord-rad .search-area{
            margin-bottom: 10px;
        }

        .bord-rad .search-area .row .col-md-12{
            padding: 75px;
        }

        .bord-rad .search-area .row .col-md-12 .search-box{
            padding: 15px;
            border-radius: 12px;
        }
        .blog_aut img{
            width: 30px;
            height: 30px;
            margin-top: -20px;
        }
        .info_aut .nam_aut{
            font-weight: bold;
            font-size: 12px;
        }
        .info_aut .cat_aut{
            font-size: 10px; 
            margin-top: -10px;
        }
        .view_m{
            margin-bottom: -6px;
            margin-top: 6px;
        }
        .mini_menu{
            height: 14mm;
        }
        .mini_menu p{
            font-size: 24px; 
            color: black;
        }
        .mt-2 .aut_nam{
            font-weight: bold; 
            color: black; 
            font-size: 18px;
        }
        .mt-2 .aut_m{
            font-size: 16px;
        }
        .mr_top{
            margin-top: 100px;
        }
        .mr_top .col-fon{
            font-size: 42px;
            color:black;
        }
        .mr_top .naj{
            font-size: 14px;
            color:black;
        }
        .p_top{
            padding-top: 80px;
        }
        .p_p{
            padding:0 160px 50px 160px;
        }
        .p_p .search_box{
            border-radius: 6px;
            background-color: #6e4ff6;
        }
        .p_p .search_box .placeh{
            border: 1px solid white;
            border-radius: 6px;
            background-color:#6e4ff6;
            color: white;
        }
        .p_p .search_box .bnt{
           border: 1px solid white;
           border-radius: 6px;
           margin-left: 45px;
        }

       
    @media (max-width: 991px){
        #bs-example-navbar-collapse-1{
            background-color: #323232;
            width: 40mm;
            margin-left: -30mm;
          }
          
        .search_box .search-btn {
            margin-left: 0;
            height: 40px;
            padding-left: 0;
            padding-right: 0;
            float: none;
        }
/*===========================================*/
        .dropdown::before {
            content: none;
        }
        #bs-example-navbar-collapse-1 .navbar-nav li .log_op{
            padding: 10px 25px;
            border-radius: 6px;
        }
/*===========================================*/
    }

    </style>
</head>

<body class="preload">
  
<section class="hero-area bgimage">
    <div class="bg_image_holder">
        <img src="public/img/hero-image01.png" alt="background-image">
    </div>
    <div class="hero-content content_above">
        <div class="content-wrapper">
            <div class="container">
                <div class="row">

                   @include('user.inc.sidebar_new')

                </div>

@yield('content')

@include('user.inc.footer')

<script src="http://maps.googleapis.com/maps/api/js?key=AIzaSyDxflHHc5FlDVI-J71pO7hM1QJNW1dRp4U"></script>
    <!-- inject:js-->
    <script src="{{ asset('public/vendor_assets/js/jquery/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery/uikit.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/bootstrap/popper.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/chart.bundle.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/grid.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery.barrating.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery.countdown.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery.easing1.3.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/slick.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/tether.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/trumbowyg.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/venobox.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/waypoints.min.js') }}"></script>
    <script src="{{ asset('public/theme_assets/js/dashboard.js') }}"></script>
    <script src="{{ asset('public/theme_assets/js/main.js') }}"></script>
    <script src="{{ asset('public/theme_assets/js/map.js') }}"></script>
     <script>
        $('.mini_menu > p').hover(function(){
            $(this).css('cursor', 'pointer');
        });
        $('.mini_menu').on('click', function(){
            $('.mini_menu').css('border-left', '0');
            $('.mini_menu > p').css('color', 'black');
            $(this).css('border-left', '5px solid #494deb');
            $(this).children('p:first').css('color', '#494deb');
        });
    </script>
    <!-- endinject-->
</body>

</html>