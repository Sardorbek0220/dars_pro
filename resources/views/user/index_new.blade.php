
@extends('user.layout.index_new')

@section('content') 

<div class="col-md-12 bg-primary bord-rad">
    <div class="hero__content__title">
        <h3 class="display-4">
            {{ __('Профессиональное сообщество частных')}} <br> {{ __('репетиторов')}}
            <!-- <br />
            объединяющее более 300 тысяч преподавателей -->
        </h3>
        <p class="tagline">{{ __('крупнейший сервис поиска репетиторов для личных занятий')}}</p>
    </div>
    <!-- end .hero__btn-area-->
    <div class="search-area">
        <div class="row">
            <div class="col-md-12">
                <div class="search_box">
                    <form action="{{ route('search_course', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <!-- <input type="text" class="text_field" placeholder="Search your products..."> -->
                        <div class="search__select select-wrap ml-4">
                        <label for="teach_type_id" class="ml-3">{{__('Виды обучения')}}</label>
                            <select name="teach_type_id" id="teach_type_id" class="select--field" onchange="get_category()">
                                @foreach($teach_types as $teach_type)
                                <option value="{{$teach_type->id}}">
                                    @if(app()->getLocale()=='ru')
                                    {{$teach_type->name_ru}}
                                    @else
                                    {{$teach_type->name_uz}}
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <span class="icon-arrow-down mt-3"></span>
                        </div><!-- ends: .select-wrap -->
                        <div class="search__select select-wrap ml-4">
                            <label for="category_id" class="ml-3">{{__('Категории')}}</label>
                            <select name="category_id" id="category_id" class="select--field" onchange="get_with_cate()">
                                @foreach($categoriess as $categ)
                                <option value="{{$categ->id}}">
                                    @if(app()->getLocale()=='ru')
                                    {{$categ->name_ru}}
                                    @else
                                    {{$categ->name_uz}}
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <span class="icon-arrow-down mt-3"></span>
                        </div><!-- ends: .select-wrap -->
                        <div class="search__select select-wrap ml-4">
                            <label for="city_id" class="ml-3">{{__('Регионы')}}</label>
                            <select name="city_id" id="city_id" class="select--field" onchange="get_district()">
                                @foreach($cities as $city)
                                <option value="{{$city->id}}">
                                    @if(app()->getLocale()=='ru')
                                    {{$city->name_ru}}
                                    @else
                                    {{$city->name_uz}}
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <span class="icon-arrow-down mt-3"></span>
                        </div><!-- ends: .select-wrap -->
                        <div class="search__select select-wrap ml-4">
                            <label for="district_id" class="ml-3">{{__('Района')}}</label>
                            <select name="district_id" id="district_id" class="select--field" onchange="get_with_dis()">
                                @foreach($districts as $dis)
                                <option value="{{$dis->id}}">
                                    @if(app()->getLocale()=='ru')
                                    {{$dis->name_ru}}
                                    @else
                                    {{$dis->name_uz}}
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <span class="icon-arrow-down mt-3"></span>
                        </div><!-- ends: .select-wrap -->
                        
                        <!-- <button type="submit" class="search-btn btn--lg btn-primary" style="border-radius: 12px;">{{ __('Поиск')}}</button> -->
                    </form>

                </div><!-- end .search_box -->
            </div>
        </div>
    </div>
    <!--start .search-area -->
</div><!-- ends: .col-md-12 -->
            <div class="col-md-12">
                <div class="counter-up" style="padding: 26px 0;">
                    <div class="counter warning" >
                        <!-- <span class="icon-briefcase"></span> -->
                        <span class="count_up">{{ $count_t }}</span>
                        <p>{{__('Преподаватели')}}</p>
                    </div><!-- ends: .counter -->
                    <div class="counter info">
                        <!-- <span class="icon-basket"></span> -->
                        <span class="count_up">{{ $count_c }}</span>
                        <p>{{__('Курсы')}}</p>
                    </div><!-- ends: .counter -->
                    <div class="counter secondary">
                        <!-- <span class="icon-emotsmile"></span> -->
                        <span class="count_up">{{ $count_k }}</span>
                        <p>{{__('Счастливые Клиенты')}}</p>
                    </div><!-- ends: .counter -->
                    <div class="counter danger">
                        <!-- <span class="icon-people"></span> -->
                        <span class="count_up">{{ $count_s }}</span>
                        <p>{{__('Участники')}}</p>
                    </div><!-- ends: .counter -->
                </div><!-- ends: .counter-up -->
            </div><!-- end .col-md-12 -->
        </div><!-- ends: .row -->
    </div><!-- ends: .container -->
</div><!-- ends: .contact_wrapper -->

        </div><!-- ends: hero-content -->
    </section><!-- ends: .hero-area -->

    <section class="latest-product section--padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1 style="font-weight: bold; ">{{__('Популярные преподаватели')}}</h1>
                        <!-- <p>Pellentesque facilisis the ullamcorper sapien interdum magna pellentesque kequis. Phasellus
                            condimentum eleifend kerat.</p> -->
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-lg-12">
                    <div class="product-list">
                        <div class="tab-content" id="lp-tab-content">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-one">
                                <div class="row" id="courses_search">
                                    @foreach($populars as $popular)
                                    <div class="col-lg-3 col-md-6">
                                        <div class="product-single latest-single" style="border-radius: 12px;">
                                            <div class="product-excerpt">
                                                <div class="author__avatar d-inline-block blog_aut">
                                                    <img src="{{ asset('storage/'.$popular->user->img_url) }}" width="30px" alt="user avatar" class="rounded-circle">
                                                </div>
                                                <div class="d-inline-block info_aut">
                                                    <p class="nam_aut">{{ $popular->user->surname }} {{ $popular->user->firstname }} {{ $popular->user->secondname }}</p>
                                                    @if(app()->getLocale()=='ru')
                                                    <p class="cat_aut">{{$popular->description_ru}}</p>
                                                    @else
                                                    <p class="cat_aut">{{$popular->description_uz}}</p>
                                                    @endif
                                                </div>
                                                <ul class="product-facts mt-0">
                                                    <li class="product_cat ml-0">
                                                        <a href="{{route('author', ['language'=>app()->getLocale(), 'id'=>$popular->user_id])}}">
                                                        @if(app()->getLocale()=='ru')
                                                            {{$popular->title_ru}}
                                                        @else
                                                            {{$popular->title_uz}}
                                                        @endif
                                                        </a>
                                                    </li>
                                                    <li class="product-rating">
                                                        <ul class="list-unstyled">
                                                            <li><span class="rate_active"></span></li>
                                                            <li><span class="rate_active"></span></li>
                                                            <li><span class="rate_active"></span></li>
                                                            <li><span class="rate_active"></span></li>
                                                            <li><span class="rate_disabled"></span></li>
                                                        </ul>
                                                    </li>
                                                </ul>
                                                <hr class="mt-0 mb-0">
                                               <div class="view_m">
                                                   <p class="d-inline-block">
                                                       @if(app()->getLocale()=='ru')
                                                            {{$popular->title_ru}}
                                                        @else
                                                            {{$popular->title_uz}}
                                                        @endif
                                                   </p>
                                                   <span class="d-inline-block float-right icon-eye mt-2"> 341</span>
                                               </div>
                                            </div>
                                            <div>
                                                <figure>
                                                    <!-- <img src="img/123312.jpg" alt="" class="img-fluid" style="border-radius:0 0 12px 12px;"> -->
                                                    @if($popular->img_url)
                                                    <img src="{{ asset('storage/'.$popular->img_url) }}" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid">
                                                    @else
                                                    <img src="{{ asset('img/no_image.jpg') }}" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid">
                                                    @endif
                                                </figure>
                                            </div>
                                        </div><!-- Ends: .product-single -->
                                    </div><!-- ends: .col-md-6 --> 
                                    @endforeach                           
                                </div>
                                <div class="more-item-btn float-right  text-md-right text-centert">
                                    <a href="{{ route('get_search_full', app()->getLocale()) }}" class="btn btn--lg btn-primary">{{__('Посмотреть все')}}</a>
                                </div>
                            </div><!-- Ends: .tab-pane -->
                            
                        </div>
                    </div>
                    <!-- Ends: .product-list -->
                </div>
            </div>
        </div>
    </section><!-- ends: .latest-product -->
  
    <section class="latest-product section--padding" style="background-color: #f1eeff;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1 style="font-weight: bold;">{{__('Наши преподаватели')}}</h1>
                        <!-- <p>Pellentesque facilisis the ullamcorper sapien interdum magna pellentesque kequis. Phasellus
                            condimentum eleifend kerat.</p> -->
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-lg-12">
                    <div class="product-list">
                        <div class="tab-content" id="lp-tab-content">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-one">
                                <div class="row">
                                    <div class="col-lg-3 col-md-6">
                                        <div class="product-single latest-single pt-4 pb-2" style="border-radius: 3px;">
                                            <div>
                                                <!-- <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('Дизайн')}}</p>
                                                </div >
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('Точные Науки')}}</p>
                                                </div>
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('Маркетинг')}}</p>
                                                </div>
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('Язык')}}</p>
                                                </div>
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('ИТ')}}</p>
                                                </div>
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu">
                                                    <p>{{__('Бизнес')}}</p>
                                                </div>-->
                                                @foreach($categories as $category)
                                                <div class="d-flex flex-column flex-nowrap justify-content-center align-items-start pl-5 mb-4 mini_menu" onclick="course_by_cate({{$category->id}})">
                                                    <p style="font-size: 20px;">
                                                        @if(app()->getLocale()=='ru')
                                                        {{$category->name_ru}}
                                                        @else
                                                        {{$category->name_uz}}
                                                        @endif
                                                    </p>
                                                    <input type="text" hidden id="course_cate_id" value="{{$category->id}}">
                                                </div>
                                                @endforeach
                                            </div>
                                            
                                        </div><!-- Ends: .product-single -->
                                    </div><!-- ends: .col-md-6 -->
                                    <div class="col-lg-9 col-md-6">
                                       <div class="row" id="course_by_cate">
                                           <!-- <div class="col-lg-4 col-md-6 box">
                                                <div class="product-single latest-single" style="border-radius: 3px;">
                                                    <div class="product-excerpt">
                                                        <div class="d-inline-block mt-2">
                                                            <p class="aut_nam">Azizova Aziza Aziz qizi</p>
                                                            <p class="mt-3 aut_m">Математика</p>
                                                        </div>
                                                       <div class="mt-2 mb-2">
                                                           <p class="d-inline-block" style="font-size: 14px;">Lorem ipsum dolor, sit amet, consectetur adipisicing elit. Lorem, ipsum dolor sit </p>
                                                           <a href="#" class="pt-2" style="color: #494deb">Подробнее...</a>
                                                       </div>
                                                    </div>
                                                </div>
                                            </div> -->
                                       </div>
                                       <div class="more-item-btn float-right  text-md-right text-centert">
                                            <a href="#" class="btn btn--lg btn-primary">{{__('Посмотреть все')}}</a>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- Ends: .tab-pane -->
                            
                        </div>
                    </div>
                    <!-- Ends: .product-list -->
                </div>
            </div>
        </div>
    </section><!-- ends: .latest-product -->

    <section class="latest-product section--padding" style="background-color: #fafafa;">
        <div class="container">
            <div class="row">
               <div class="col-md-6"> 
                    <div class="mr_top">
                       <p class="font-weight-bold pb-3 col-fon d-none d-xl-block">
                            {{__('Скачайте наше')}}
                        </p>
                        <p class="font-weight-bold pb-3 col-fon d-none d-xl-block">
                            {{__('приложения для вашего')}}
                        </p>
                        <p class="font-weight-bold pb-3 col-fon d-none d-xl-block">
                            {{__('удобство')}}
                        </p>
                        <p class="font-weight-bold pb-3 col-fon d-xl-none">
                            {{__('Скачайте наше приложения для вашего удобство')}}
                        </p>
                        <p class="pb-3 naj">{{__('Нажмите где скачать вот и вам ссылкы')}}</p>
                        <a href="#"><img src="{{ asset('public/img/goo4.png') }}" width="170px;" alt=""></a>
                        <a href="#"><img src="{{ asset('public/img/goo5.png') }}" width="170px;" alt=""></a>
                    </div>
               </div>
               <div class="col-md-6 p-0 d-none d-xl-block">
                   <img src="{{ asset('public/img/image.jpeg') }}" width="600px" height="500px" alt="">
               </div>
            </div>
        </div>
    </section><!-- ends: .latest-product -->

    <section class="latest-product section--padding" style="background-color: #f1eeff;">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1 style="font-weight: bold; ">{{__('Отзывы')}}</h1>
                        <!-- <p>Pellentesque facilisis the ullamcorper sapien interdum magna pellentesque kequis. Phasellus
                            condimentum eleifend kerat.</p> -->
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-lg-12">
                    <div class="product-list">
                        <div class="tab-content" id="lp-tab-content">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-one">
                                <div class="row">
                                    <div class="col-lg-4 col-md-6 box">
                                        <div class="product-single latest-single" style="border-radius: 3px;">
                                            <div class="product-excerpt">
                                                <div class="d-inline-block mt-2">
                                                    <p class="aut_nam">Azizova Aziza Aziz qizi</p>
                                                    <p class="mt-3 aut_m">Математика</p>
                                                </div>
                                               <div class="mt-2 mb-2">
                                                   <p class="d-inline-block" style="font-size: 14px;">Lorem ipsum dolor, sit amet, consectetur adipisicing elit. Lorem, ipsum dolor sit </p>
                                               </div>
                                            </div>
                                        </div><!-- Ends: .product-single -->
                                    </div><!-- ends: .col-md-6 -->
                                    <div class="col-lg-4 col-md-6 box">
                                        <div class="product-single latest-single" style="border-radius: 3px;">
                                            <div class="product-excerpt">
                                                <div class="d-inline-block mt-2">
                                                    <p class="aut_nam">Azizova Aziza Aziz qizi</p>
                                                    <p class="mt-3 aut_m">Математика</p>
                                                </div>
                                               <div class="mt-2 mb-2">
                                                   <p class="d-inline-block" style="font-size: 14px;">Lorem ipsum dolor, sit amet, consectetur adipisicing elit. Lorem, ipsum dolor sit </p>
                                               </div>
                                            </div>
                                        </div><!-- Ends: .product-single -->
                                    </div><!-- ends: .col-md-6 -->
                                    <div class="col-lg-4 col-md-6 box">
                                        <div class="product-single latest-single" style="border-radius: 3px;">
                                            <div class="product-excerpt">
                                                <div class="d-inline-block mt-2">
                                                    <p class="aut_nam">Azizova Aziza Aziz qizi</p>
                                                    <p class="mt-3 aut_m">Математика</p>
                                                </div>
                                               <div class="mt-2 mb-2">
                                                   <p class="d-inline-block" style="font-size: 14px;">Lorem ipsum dolor, sit amet, consectetur adipisicing elit. Lorem, ipsum dolor sit </p>
                                               </div>
                                            </div>
                                        </div><!-- Ends: .product-single -->
                                    </div><!-- ends: .col-md-6 -->
                                   
                                </div>
                                <!--<nav class="pagination-default mb-lg-0 mb-30">-->
                                <!--    <ul class="pagination">-->
                                <!--        <li class="page-item">-->
                                <!--            <a class="page-link"  href="#" aria-label="Previous">-->
                                <!--                <span aria-hidden="true"><i class="fa fa-long-arrow-left"></i></span>-->
                                <!--                <span class="sr-only">Previous</span>-->
                                <!--            </a>-->
                                <!--        </li>-->
                                <!--        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-circle"></i></a></li>-->
                                <!--        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-circle"></i></a></li>-->
                                <!--        <li class="page-item active"><a class="page-link" href="#"><i class="fa fa-circle-o"></i></a></li>-->
                                <!--        <li class="page-item disabled"><a class="page-link" href="#">...</a></li>-->
                                <!--        <li class="page-item"><a class="page-link" href="#"><i class="fa fa-circle"></i></a></li>-->
                                <!--        <li class="page-item">-->
                                <!--            <a class="page-link" href="#" aria-label="Next">-->
                                <!--                <span aria-hidden="true"><i class="fa fa-long-arrow-right"></i></span>-->
                                <!--                <span class="sr-only">Next</span>-->
                                <!--            </a>-->
                                <!--        </li>-->
                                <!--    </ul>-->
                                <!--</nav>-->
                                
                                <!-- Ends: .pagination-default -->
                                
                            </div><!-- Ends: .tab-pane -->
                        </div>
                    </div>
                    <!-- Ends: .product-list -->
                </div>
            </div>
        </div>
    </section><!-- ends: .latest-product -->

    <section class="white_box testimonial2 bgimage">

    <!-- ==============================================================================================     -->
        <div class="container content_above">
            @guest
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title section-title-light">
                        <h1 style="color: black;">{{__('На кого вы хотите войти или')}} <br> {{__('зарегистрироваться')}}</h1>
                        <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Labore, provident.</p>
                    </div>
                    <div class="section-title mb-5">
                        <a href="{{ route('signup_stu', app()->getLocale()) }}" class="btn btn-primary pl-5 pr-5" style="border-radius: 9px;">{{__('Ученик')}}</a>
                        <a href="{{ route('signup_tea', app()->getLocale()) }}" class="btn btn-primary pl-5 pr-5 ml-4" style="border-radius: 9px;">{{__('Учитель')}}</a>
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-md-12 testimonial-carousel">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2 col-md-12 slider-for">
                            <div class="tsingle">
                                <p></p>
                            </div><!-- Ends: .tsingle -->
                        </div><!-- Ends: .slider-for -->
                    </div>
                </div><!-- Ends: .testimonial-carousel -->
            </div>
            @endguest
        </div><!-- ends: .container -->
    <!-- ==============================================================================================     -->

        <div class="slider-bottom-nav content_above d-none d-xl-block">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-12 bg-primary" style="border-radius: 12px; box-shadow: 0 0 3px;">
                            <div class="hero__content__title p_top">
                                <h3 class="display-4">
                                    {{__('Подпишитесь На Нас')}}
                                </h3>
                                <p class="tagline">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quae, sunt.</p>
                            </div>
                            <!-- end .hero__btn-area-->
                            <div class="search-area">
                                <div class="row">
                                    <div class="col-md-12 p_p" style>
                                        <form action="#" class="row search_box p-0">
                                            <input type="text" class="placeh col-md-8" placeholder="{{__('Искать свои курсы')}}...">
                                            <button type="submit" class="col-md-3 search-btn btn-primary bnt">{{__('Поиск')}}</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!--start .search-area -->
                        </div><!-- ends: .col-md-12 -->
                        </div>    
                    </div>
                </div>
            </div>
        </div><!-- Ends: .slider-bottom-nav -->
    </section><!-- ends: .testimonial2 -->
    <section class="cta d-none d-xl-block" style="background-image: url(public/img/pg.jpg); background-size: 100%; background-repeat: no-repeat;">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <div class="row">
                        <div class="col-lg-12 d-none d-xl-block" style="margin-top: 80px;">
                        <div class="menu-fullwidth">
                            <div class="logo-wrapper d-inline-block float-left ml-4">
                                <div class="logo logo-top">
                                    <a href="{{route('home', app()->getLocale())}}"><img src="public/img/logo.png" alt="logo image" class="img-fluid"></a>
                                </div>
                            </div>
                            <div class="menu-container float-right mb-5 mr-4 d-none d-xl-block">
                                <div class="d_menu">
                                    <nav class="navbar navbar-expand-lg mainmenu__menu">
                                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-controls="bs-example-navbar-collapse-1" aria-expanded="false" aria-label="Toggle navigation">
                                            <span class="navbar-toggler-icon icon-menu"></span>
                                        </button>
                                        <!-- Collect the nav links, forms, and other content for toggling -->
                                        <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                                            <ul class="navbar-nav" style="margin-top: -10px;">
                                                <li class="">
                                                    <a href="{{route('home', app()->getLocale())}}" class="text-white">{{__('Главная')}}</a>
                                                </li>
                                                <li class="">
                                                    <a href="{{route('about', app()->getLocale())}}" class="text-white">{{__('О нас')}}</a>
                                                </li>
                                                <li class="">
                                                    <a href="{{route('repititor', app()->getLocale())}}" class="text-white">{{__('Репетиторы')}}</a>
                                                </li>
                                                <li class="">
                                                    <a href="{{route('trener', app()->getLocale())}}" class="text-white">{{__('Тренеры')}}</a>
                                                </li>
                                                <li class="">
                                                    <a href="{{route('news', app()->getLocale())}}" class="text-white">{{__('Новости')}}</a>
                                                </li>
                                                <li>
                                                    <a href="{{route('contact', app()->getLocale())}}" class="text-white">{{__('Контакты')}}</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <!-- /.navbar-collapse -->
                                    </nav>
                                </div>
                            </div>
                            
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- CTA Single -->
                
            </div>
        </div>
    </section><!-- ends: .cta -->
    <input id="lan" hidden value="{{ app()->getLocale() }}">
    <script src="{{ asset('public/vendor_assets/js/jquery/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery/uikit.min.js') }}"></script>
    <script>
    // =========================================================================

    function get_category(){
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          let formData = {
              id: $('#teach_type_id').val(),
          };

          let lang = $("#lan").val();

          let teach_type_id = $('#teach_type_id').val();

          $.ajax({
             type:'get',
             url:'{{ route("get_category", app()->getLocale()) }}',
             data: formData,
             success:function(data) {

             $('#category_id').empty();

                $.each(data, function(index, data){
                    let name;
                    if (lang == 'ru') {
                        name = data.name_ru;
                    }else{
                        name = data.name_uz;
                    }
                  $("#category_id").append('<option value="' + data.id + '">' + name + '</option>');
                });

                let fata = {
                      teach_id: $('#teach_type_id').val(),
                      cate_id: $('#category_id').val(),
                      city_id: $('#city_id').val(),
                      district_id: $('#district_id').val(),
                  };

                $.ajax({
                 type:'get',
                 url:'{{ route("get_search_courses", app()->getLocale()) }}',
                 data: fata,
                 success:function(data) {
                    
                 $('#courses_search').empty();
                 console.log(data);
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-3 col-md-6"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author/'+data.user_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                 }
                });

             }
          });
          $("#category_id option:nth(1)").prop("selected", true);
           
          // get_sub_category(id);
          // $('#category_id').prop("disabled", false);
      }

      function get_with_cate(){
        let fata = {
                      teach_id: $('#teach_type_id').val(),
                      cate_id: $('#category_id').val(),
                      city_id: $('#city_id').val(),
                      district_id: $('#district_id').val(),
                  };
        let lang = $("#lan").val();

        $.ajax({
         type:'get',
         url:'{{ route("get_search_courses", app()->getLocale()) }}',
         data: fata,
         success:function(data) {
            
         $('#courses_search').empty();
         console.log(data);
            $.each(data, function(index, data){
                let img;
                if (data.img_url) {
                    img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                }else {
                    img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                }
                let course_img;
                if (data.course_img) {
                    course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                }else {
                    course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                }
                console.log(course_img);
                let title;
                let desc;
                if (lang == 'ru') {
                    title = data.title_ru;
                    desc = data.description_ru;
                }else{
                    title = data.title_uz;
                    desc = data.description_uz;
                }
              $("#courses_search").append('<div class="col-lg-3 col-md-6"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author/'+data.user_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
            });
         }
      });
      }

      function get_district(){
          $.ajaxSetup({
              headers: {
                   'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                  }
              });
              let formData = {
                  id: $('#city_id').val(),
              };
              let lang = $("#lan").val();

              $.ajax({
                 type:'get',
                 url:'{{ route("get_district", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                 $('#district_id').empty();
                    $.each(data, function(index, data){
                    let name;
                    if (lang == 'ru') {
                        name = data.name_ru;
                    }else{
                        name = data.name_uz;
                    }
                      $("#district_id").append('<option value="' + data.id + '">' + name + '</option>');
                    });

                    let fata = {
                      teach_id: $('#teach_type_id').val(),
                      cate_id: $('#category_id').val(),
                      city_id: $('#city_id').val(),
                      district_id: $('#district_id').val(),
                    };

                    $.ajax({
                     type:'get',
                     url:'{{ route("get_search_courses", app()->getLocale()) }}',
                     data: fata,
                     success:function(data) {
                        console.log(data);
                     $('#courses_search').empty();
                     $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-3 col-md-6"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author/'+data.user_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                        
                     }
                  });

                 }
              });
              $("#district_id option:first-child").attr('selected','selected');
         
      }

      function get_with_dis(){
        let fata = {
                      teach_id: $('#teach_type_id').val(),
                      cate_id: $('#category_id').val(),
                      city_id: $('#city_id').val(),
                      district_id: $('#district_id').val(),
                  };
        let lang = $("#lan").val();

        $.ajax({
         type:'get',
         url:'{{ route("get_search_courses", app()->getLocale()) }}',
         data: fata,
         success:function(data) {
            
         $('#courses_search').empty();
         console.log(data);
            $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-3 col-md-6"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author/'+data.user_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
         }
      });
      }

      function course_by_cate(id){
          $.ajaxSetup({
              headers: {
                   'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                  }
              });
              let formData = {
                  id: id,
              };
              let lang = $("#lan").val();

              $.ajax({
                 type:'get',
                 url:'{{ route("course_by_cate", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    // console.log(data);
                 $('#course_by_cate').empty();
                    $.each(data, function(index, data){
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }

                      $("#course_by_cate").append('<div class="col-lg-4 col-md-6 box"><div class="product-single latest-single" style="border-radius: 3px;"><div class="product-excerpt"><div class="d-inline-block mt-2"><p class="aut_nam">'+data.surname+' '+data.firstname+'</p><p class="mt-3 aut_m">'+title+'</p></div><div class="mt-2 mb-2"><p class="d-inline-block" style="font-size: 14px;">'+desc+'</p><br><a href="http://127.0.0.1:8000/'+lang+'/author/'+data.user_id+'" class="pt-2" style="color: #494deb">{{__("Подробнее")}}...</a></div></div></div></div>');
                    });
                 }
              });
              // $("#district_id option:nth(1)").prop("selected", "selected");
    // =========================================================================

      }
      
      document.addEventListener("DOMContentLoaded", function(event) { 
          get_category();
          get_district();
          course_by_cate($('#course_cate_id').val());
      });



    </script>
    

@endsection