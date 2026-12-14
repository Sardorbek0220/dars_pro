@extends('user.layout.index')

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Пополнение баланса')}}</h2>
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
                            <li>
                                <a href="{{ route('student.dashboard', app()->getLocale()) }}"><span class="lnr icon-home"></span>{{__('Главная')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('student.settings', ['language'=>app()->getLocale(), 'student'=>auth()->user()->id]) }}"><span class="lnr icon-settings"></span>{{__('Настройки')}}</a>
                            </li>
                            <li class="active">
                                <a href="{{ route('student.add_credit', app()->getLocale()) }}"><span class="lnr icon-credit-card"></span>{{__('Пополнение баланса')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('student.statement', app()->getLocale()) }}"><span class="lnr icon-chart"></span>{{__('Заявки на обучение')}}
                                </a>
                            </li>
                        </ul><!-- ends: .dashboard_menu -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
        <div class="dashboard_contents p-15">
            <div class="container">
                <form action="#" name="add_credit_form">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="payment_module">
                                <div class="modules__title">
                                    <h4>{{__('Текущий баланс')}}: 100.000 {{__('сум')}}</h4>
                                </div>
                                <div class="payment_tabs p-bottom-sm">
                                    <div class="payment_info modules__content">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="number">
                                                    <label for="number">{{__('Сумма оплаты')}}</label>
                                                    <input id="number" type="text" class="text_field" placeholder="{{__('Введите')}}...">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="card_number">{{__('Номер карты')}}</label>
                                                    <input id="card_number" type="text" class="text_field" placeholder="{{__('Введите номер карты')}}...">
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-4">
                                                <!-- lebel for date selection -->
                                                <label for="name">{{__('Дата истечения')}}</label>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="select-wrap">
                                                                <select name="months" id="name">
                                                                    <option value="" disabled selected>{{__('Месяц')}}</option>
                                                                    <option value="01">01</option>
                                                                    <option value="02">02</option>
                                                                    <option value="03">03</option>
                                                                    <option value="04">04</option>
                                                                    <option value="05">05</option>
                                                                    <option value="06">06</option>
                                                                    <option value="07">07</option>
                                                                    <option value="08">08</option>
                                                                    <option value="09">09</option>
                                                                    <option value="10">10</option>
                                                                    <option value="11">11</option>
                                                                    <option value="12">12</option>
                                                                </select>
                                                                <span class="lnr icon-arrow-down"></span>
                                                            </div><!-- ends: .select-wrap -->
                                                        </div><!-- ends: .form-group -->
                                                    </div><!-- ends: .col-md-6-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="select-wrap">
                                                                <select name="years" id="years">
                                                                    <option value="" disabled selected>{{__('Год')}}</option>
                                                                    <option value="28">2028</option>
                                                                    <option value="27">2027</option>
                                                                    <option value="26">2026</option>
                                                                    <option value="25">2025</option>
                                                                    <option value="24">2024</option>
                                                                    <option value="23">2023</option>
                                                                    <option value="22">2022</option>
                                                                </select>
                                                                <span class="lnr icon-arrow-down"></span>
                                                            </div><!-- ends: .select-wrap -->
                                                        </div><!-- ends: .form-group -->
                                                    </div><!-- ends: .col-md-6-->
                                                </div><!-- ends: .row -->
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-12">
                                                <a id="polucit" onclick="$('.oplatit').css('display','block');$('#polucit').css('display','none');" class="btn btn--md btn-primary text-white">{{__('Получить')}}</a>
                                            </div>

                                            <div class="col-md-12 oplatit" style="display: none;">
                                                <div class="form-group">
                                                    <label for="cv_code">{{__('Код с СМС')}} (Azizova Aziza)</label>
                                                    <input id="cv_code" type="text" class="text_field" placeholder="{{__('Введите код сюда')}}...">
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-12 oplatit" style="display: none;">
                                                <div class="custom-radio m-bottom-25">
                                                    <input type="checkbox" id="opt8" class="" name="filter_opt">
                                                    <label for="opt8"><span class="circle"></span>{{__('Сохранить карту на следующий раз')}}</label>
                                                </div>
                                                <button type="submit" class="btn btn--md btn-primary">{{__('Оплатить')}}</button>
                                            </div>
                                        </div>
                                    </div><!-- ends: .payment_info -->
                                </div><!-- ends: .payment_tabs -->
                            </div><!-- ends: .payment_module -->
                        </div><!-- ends: .col-md-12 -->
                    </div><!-- ends: .row -->
                </form><!-- ends: .add_credit_form -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_contents -->
    </section><!-- ends: .dashboard-area -->

@endsection