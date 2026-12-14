
<!-- ------------------------------------------ -->
@extends('user.layout.index')
<!-- ------------------------------------------ -->

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Вход')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="{{ route('home', app()->getLocale()) }}">{{__('Главная')}}</a>
                                </li>
                                <li class="active">
                                    <a href="#">{{__('Вход')}}</a>
                                </li>
                                <!--<li>-->
                                <!--    <a href="{{ route('register', app()->getLocale()) }}">Регистрация</a>-->
                                <!--</li>-->
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="login_area p-15">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-8 offset-md-2">
                    <form action="{{ route('login.store', app()->getLocale()) }}" method="post">
                        @csrf
                        <div class="cardify login">
                            <div class="login--header">
                                <h3>{{__('Добро пожаловать')}}</h3>
                                <!-- <p>You can sign in with your username</p> -->
                            </div><!-- end .login_header -->
                            <div class="login--form">
                                <div class="form-group">
                                    <label for="email">E-mail</label>
                                    <input id="email" name="email" type="email" class="text_field" placeholder="{{__('Введите E-mail')}}...">
                                </div>
                                <div class="form-group">
                                    <label for="pass">{{__('Пароль')}}</label>
                                    <input id="pass" name="password" type="password" class="text_field" placeholder="{{__('Введите Пароль')}}...">
                                </div>
                                <!-- <div class="form-group">
                                    <div class="custom_checkbox">
                                        <input type="checkbox" id="ch2">
                                        <label for="ch2">
                                            <span class="shadow_checkbox"></span>
                                            <span class="label_text">Remember me</span>
                                        </label>
                                    </div>
                                </div> -->
                                <button class="btn btn--md btn-primary" type="submit">{{__('Войти')}}</button>
                                <div class="login_assist">
                                    <p class="recover">
                                        <a href="{{ route('recover', app()->getLocale()) }}">{{__('Забыли пароль')}}</a>?
                                    </p>
                                    <p class="signup">
                                        <a href="{{ route('register', app()->getLocale()) }}">{{__('У вас нет аккаунта')}}</a>?
                                    </p>
                                </div>
                            </div><!-- end .login--form -->
                        </div><!-- end .cardify -->
                    </form>
                </div><!-- end .col-md-6 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .login_area -->

@endsection