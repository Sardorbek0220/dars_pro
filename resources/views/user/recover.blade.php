@extends('user.layout.index')

@section('content')
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Восстановить пароль')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="{{ route('home', app()->getLocale()) }}">{{__('Главная')}}</a>
                                </li>
                                <li class="active">
                                    <a href="#">{{__('Восстановить пароль')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="pass_recover_area p-15">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <form action="{{route('email.send', app()->getLocale())}}" method="get">
                        <div class="cardify recover_pass">
                            <div class="login--header">
                                <p>{{__('Пожалуйста, введите адрес электронной почты для вашей учетной записи. Вам будет отправлен проверочный код. Получив код подтверждения, вы сможете выбрать новый пароль для своей учетной записи.')}}</p>
                            </div><!-- end .login_header -->
                            <div class="login--form">
                                <div class="form-group">
                                    <label for="email_ad">E-mail</label>
                                    <input id="email_ad" type="email" name="vost" class="text_field" placeholder="{{__('Введите e-mail')}}">
                                </div>
                                <!-- <div class="form-group" id="div_email_kod" style="display: none;">
                                    <label for="email_kod">Проверочный код</label>
                                    <input id="email_kod" type="text" class="text_field" placeholder="Введите проверочный код">
                                </div> -->
                                <button class="btn btn--md register_btn btn-primary" type="submit">{{__('Отправить письмо для восстановления')}}</button>
                            </div><!-- end .login--form -->
                        </div><!-- end .cardify -->
                    </form>
                </div><!-- end .col-md-6 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .pass_recover_area -->

@endsection