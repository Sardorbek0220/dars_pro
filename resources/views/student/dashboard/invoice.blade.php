@extends('user.layout.index')

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Заявка на обучение')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li class="active">
                                    <a href="#">{{__('Профиль ученика')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="dashboard-area">
        <div class="dashboard_contents p-15">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="invoice">
                            <div class="invoice__head">
                                <div class="invoice_logo">
                                    <img src="public/img/logo.png" alt="">
                                </div>
                                <div class="info">
                                    <h4>{{__('Заявка')}}</h4>
                                    <p># 1</p>
                                </div>
                            </div><!-- ends: .invoice__head -->
                            <div class="invoice__meta">
                                <div class="address">
                                    <h5 class="bold">{{$request->course->user->surname}}</h5>
                                    <p><b>{{__('Тел')}}: </b>@if($request->status_id == 2) {{$request->course->user->tel}} @else <del>{{__('Скрыть')}}</del> @endif</p>
                                    <p><b>E-mail: </b>@if($request->status_id ==2) {{$request->course->user->email}} @else <del>{{__('Скрыть')}}</del> @endif</p>
                                </div>
                                <div class="date_info">
                                    <p>
                                        <span>{{__('Дата Заявки')}}</span>{{$request->created_at->format('Y-m-d')}}
                                    </p>
                                    <p>
                                        <span>{{__('Курс')}}</span>
                                        <a href="{{ route('author_course', ['language'=>app()->getLocale(), 'id'=>$request->course_id]) }}">
                                            @if(app()->getLocale()=='ru')
                                            {{$request->course->title_ru}}
                                            @else
                                            {{$request->course->title_uz}}
                                            @endif
                                        </a>
                                    </p>
                                    <p class="status">
                                        <span>{{__('Статус')}}</span>{{$request->course->status->name}}
                                    </p>
                                </div>
                            </div><!-- ends: .invoice__meta -->
                            <div class="pricing_info">
                                <p>* - {{__('При отказе преподавателя вернем деньги в ваш баланс')}}</p>
                            </div>
                        </div><!-- ends: .invoice -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->

@endsection