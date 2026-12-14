
<!-- ------------------------------------------ -->
@extends('user.layout.index')
<!-- ------------------------------------------ -->

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Регистрация')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="{{ route('home', app()->getLocale()) }}">{{__('Главная')}}</a>
                                </li>
                                <!--<li>-->
                                <!--    <a href="{{ route('login', app()->getLocale()) }}">Вход</a>-->
                                <!--</li>-->
                                <li class="active">
                                    <a href="#">{{__('Регистрация')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="signup_area p-15">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <form action="{{ route('register.store', app()->getLocale()) }}" method="post">
                        @csrf
                        <div class="cardify signup_form">
                            <div class="login--header">
                                <h3>{{__('Создать учетную запись')}}</h3>
                                <p>
                                    {{__('Пожалуйста, заполните следующие поля соответствующей информацией, чтобы зарегистрировать новую учетную запись DarsPro.')}}
                                </p>
                            </div><!-- end .login_header -->
                            <div class="login--form">
                                <div class="form-group">
                                    <label for="urname">{{__('Ваше имя')}}</label>
                                    <input id="urname" name="firstname" type="text" class="text_field" placeholder="{{__('Введите Имя')}}" value="{{old('name')}}">
                                </div>
                                <div class="form-group">
                                    <label for="email_ad">E-mail</label>
                                    <input id="email_ad" name="email" type="text" class="text_field" placeholder="{{__('Введите E-mail')}}" value="{{old('email')}}">
                                </div>
                                <div class="form-group">
                                    <label for="password">{{__('Пароль')}}</label>
                                    <input id="password" name="password" type="password" class="text_field" placeholder="{{__('Введите Пароль')}}">
                                </div>
                                <div class="form-group">
                                    <label for="con_pass">{{__('Подтвердите Пароль')}}</label>
                                    <input id="con_pass" name="password_confirmation" type="password" class="text_field" placeholder="{{__('Подтвердите Пароль')}}">
                                </div>
                                <button class="btn btn--md register_btn btn-primary" type="submit">{{__('Зарегистрируйтесь сейчас')}}</button>
                                <div class="login_assist">
                                    <p>{{__('У вас уже есть аккаунт')}}?
                                        <a href="{{ route('login', app()->getLocale()) }}">{{__('Вход')}}</a>
                                    </p>
                                </div>
                            </div><!-- end .login--form -->
                        </div><!-- end .cardify -->
                    </form>
                </div><!-- end .col-md-6 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .signup_area -->

@endsection