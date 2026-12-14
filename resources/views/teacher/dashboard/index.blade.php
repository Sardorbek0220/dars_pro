@extends('user.layout.index')

@section('content')
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Управления')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li class="active">
                                    <a href="#">{{__('Профиль преподавателя')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="dashboard-area">
        <div class="dashboard_menu_area">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <button class="menu-toggler d-md-none">
                            <span class="icon-menu"></span> Dashboard Menu
                        </button>
                        <ul class="dashboard_menu">
                            <li class="active">
                                <a href="{{ route('teacher.dashboard', app()->getLocale()) }}"><span class="lnr icon-home"></span>{{__('Главная')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.settings', ['language'=>app()->getLocale(), 'teacher'=>auth()->user()->id]) }}"><span class="lnr icon-settings"></span>{{__('Настройки')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.add_credit', app()->getLocale()) }}"><span class="lnr icon-credit-card"></span>{{__('Пополнение баланса')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.statement', app()->getLocale()) }}"><span class="lnr icon-chart"></span>{{__('Заявки на обучение')}}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.new_course', app()->getLocale()) }}"><span class="lnr icon-cloud-upload"></span>{{__('Новый курс')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.course_index', app()->getLocale()) }}"><span class="lnr icon-note"></span>{{__('Все Курсы')}}</a>
                            </li>
                        </ul><!-- ends: .dashboard_menu -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
        <div class="dashboard_contents p-15">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-sm-6">
                        <div class="author-info author-info--dashboard">
                            <h1 class="primary">100.000</h1>
                            <p>{{__('Баланс')}}</p>
                        </div>
                    </div><!-- end .col-lg-3 -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="author-info author-info--dashboard">
                            <h1 class="secondary">46</h1>
                            <p>{{__('Всего курсов')}}</p>
                        </div>
                    </div><!-- end .col-lg-3 -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="author-info author-info--dashboard">
                            <h1 class="info">249</h1>
                            <p>{{__('Всего учились')}}</p>
                        </div>
                    </div><!-- end .col-lg-3 -->
                    <div class="col-lg-3 col-sm-6">
                        <div class="author-info author-info--dashboard">
                            <h1 class="danger">4.5</h1>
                            <p>{{__('Рейтинг')}}</p>
                        </div>
                    </div><!-- end .col-lg-3 -->
                </div>
                <div class="row">
                    <div class="col-lg-8 col-md-12">
                        <div class="dashboard_module popular_sells">
                            <div class="dashboard__title">
                                <h4>{{__('Популярные курсы')}}</h4>
                                <div class="loading">
                                    <a href="#" onclick="get_course_2()">
                                        {{__('Обновить')}} <span class="lnr icon-refresh"></span>
                                    </a>
                                </div>
                            </div><!-- ends: .dashboard__title -->
                            <div class="dashboard__content">
                                <ul  id="get_course_2">
                                </ul>
                            </div><!-- ends: .dashboard__content -->
                        </div><!-- ends: .dashboard_module -->
                    </div><!-- ends: .col-md-8 -->
                    <div class="col-lg-4 col-md-12">
                        <div class="dashboard_module recent_activity">
                            <div class="dashboard__title">
                                <h4>{{__('Недавние отзывы')}}</h4>
                                <div class="loading">
                                    <a href="#">
                                        {{__('Обновить')}} <span class="lnr icon-refresh"></span>
                                    </a>
                                </div>
                            </div><!-- ends: .dashboard__title -->
                            <div class="dashboard__content">
                                <ul>
                                    <li>
                                        <div class="icon"><span class="bg-secondary"> </span></div>
                                        <div class="activity-contents">
                                            <h6>Azizov Aziz</h6>
                                            <p>Amanta just purchased “Bizillion HTML Theme”!</p>
                                            <span>22.04.2022</span>
                                        </div>
                                    </li>
                                </ul>
                            </div><!-- ends: .dashboard__content -->
                        </div><!-- `ends: .recent_activity -->
                    </div><!-- ends: .col-md-4 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
        <input id="user_id" hidden value="{{ auth()->user()->id }}">
        <input id="lan" hidden value="{{ app()->getLocale() }}">
    </section><!-- ends: .dashboard-area -->

    <script src="{{ asset('vendor_assets/js/jquery/jquery-1.12.4.min.js') }}"></script>
    <script>

        $(window).on("load", function() {
             $.ajaxSetup({
              headers: {
                   'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                  }
              });
              let formData = {
                  id: $("#user_id").val(),
              };
              let lang = $("#lan").val();

              $.ajax({
                 type:'get',
                 url:'{{ route("get_course_2", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    // console.log(data);
                 $('#get_course_2').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#get_course_2").append('<li><div class="single_sell"><div class="single_sell__thumb-title"><div class="prod_thumbnail"><img src="'+ img +'" width="90px" height="90px" alt=""></div><div class="prod_title"><h6>'+ title +'</h6><div class="category"><span>'+ desc +'</span></div></div></div><div class="ammount"><p>110 {{__("Заявок")}}</p></div></div></li>');
                    });
                 }
              });
        });
         
     
    </script>

@endsection