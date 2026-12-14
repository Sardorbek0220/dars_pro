@extends('user.layout.index')

@section('content')

<section class="about_hero bgimage">
        <div class="bg_image_holder">
            <img src="public/img/about_hero.jpg" alt="">
        </div>
        <div class="container content_above">
            <div class="row">
                <div class="col-md-12">
                    <div class="about_hero_contents">
                        <h1 class="display-4">
                            @if(app()->getLocale()=='ru')
                            Добро пожаловать в
                            <span>DarsPro</span>
                            @else
                            <span>DarsPro</span> ga
                            Xush kelibsiz
                            @endif
                        </h1>
                    </div><!-- end .about_hero_contents -->
                </div><!-- end .col-md-12 -->
            </div><!-- end .row-->
        </div><!-- end .container -->
    </section><!-- ends: .about_hero -->
    <section class="about_mission">
        <div class="content_block1">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <div class="content_area m-bottom-md">
                            <h1 class="content_area--title">About
                                <span class="highlight">DarsPro</span>
                            </h1>
                            <p>Nunc placerat mi id nisi interdum mollis. Praesent pharetra justo ut sceler isque the mattis,
                                leo quam aliquet congue this there placerat mi id nisi they interdum mollis. Praesent
                                pharetra
                                justo ut sceleris que the mattis, <br><br> leo quam aliquet. Nunc placer atmi id nisi interdum mollis
                                quam. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor
                                invidunt sanctus est Lorem ipsum dolor sit amet consetetur sadipscing.</p>
                        </div>
                    </div><!-- end .col-md-5 -->
                    <div class="col-xl-6 offset-xl-1 col-lg-6">
                        <img src="public/img/ab1.jpg" alt="" class="img-fluid">
                    </div>
                </div><!-- end .row -->
            </div><!-- end .container -->
        </div><!-- ends: .content_block1 -->
        <div class="content_block2">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <img src="public/img/ab2.jpg" alt="" class="img-fluid">
                    </div>
                    <div class="col-xl-6 offset-xl-1 col-lg-6">
                        <div class="content_area m-top-md">
                            <h1 class="content_area--title">DarsPro
                                <span class="highlight">Mission</span>
                            </h1>
                            <p>Nunc placerat mi id nisi interdum mollis. Praesent pharetra justo ut sceler isque the mattis,
                                leo quam aliquet congue this there placerat mi id nisi they interdum mollis. Praesent
                                pharetra
                                justo ut sceleris que the mattis, leo quam aliquet. Nunc placer atmi id nisi interdum mollis
                                quam. Lorem ipsum dolor sit amet, consetetur sadipscing elitr, sed diam nonumy eirmod tempor
                                invidunt sanctus est Lorem ipsum dolor sit amet consetetur sadipscing.</p>
                        </div>
                    </div><!-- end .col-md-6 -->
                </div><!-- end .row -->
            </div><!-- end .container -->
        </div><!-- ends: .content_block2 -->
    </section><!-- ends: .about_mission -->
    <section class="counter-up-area counter-up--area2 p-top-40 p-bottom-40">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="counter-up">
                        <div class="counter warning">
                            <span class="icon-briefcase"></span>
                            <span class="count_up">{{ $count_t }}</span>
                            <p>{{__('Преподаватели')}}</p>
                        </div><!-- ends: .counter -->
                        <div class="counter info">
                            <span class="icon-basket"></span>
                            <span class="count_up">{{ $count_c }}</span>
                            <p>{{__('Курсы')}}</p>
                        </div><!-- ends: .counter -->
                        <div class="counter secondary">
                            <span class="icon-emotsmile"></span>
                            <span class="count_up">{{ $count_k }}</span>
                            <p>{{__('Счастливые Клиенты')}}</p>
                        </div><!-- ends: .counter -->
                        <div class="counter danger">
                            <span class="icon-people"></span>
                            <span class="count_up">{{ $count_s }}</span>
                            <p>{{__('Участники')}}</p>
                        </div><!-- ends: .counter -->
                    </div><!-- ends: .counter-up -->
                </div><!-- end .col-md-12 -->
            </div>
        </div><!-- end .container -->
    </section><!-- ends: .counter-up-area -->
@endsection