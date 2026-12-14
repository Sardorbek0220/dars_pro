@extends('user.layout.index')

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
                    <form action="{{route('check.random', app()->getLocale())}}" method="post">
        				@csrf
        				<div class="cardify recover_pass">
                      	<div class="login--form">
                            <div class="form-group">
                                <label for="random">{{__('Введите 6-значный пароль')}}</label>
                                <input name="random" id="random" placeholder="{{__('Введите 6-значный пароль')}}" type="text" class="text_field">
                            </div>
                            <div class="form-group">
                                <label for="password">{{__('Ваш новый пароль')}}</label>
                                <input name="password" id="password" placeholder="{{__('Ваш новый пароль')}}" type="password" class="text_field">
                            </div>
                            <div class="form-group">
                                <label for="password_confirmation">{{__('Подтвердите новый пароль')}}</label>
                                <input name="password_confirmation" id="password_confirmation" placeholder="{{__('Подтвердите новый пароль')}}" type="password" class="text_field">
                            </div>
                            <button class="btn btn--md register_btn btn-primary" type="submit">{{__('Вход')}}</button>
                        </div><!-- end .login--form --> 
                        </div> 
                    </form>
                </div><!-- end .col-md-6 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .login_area -->

@endsection