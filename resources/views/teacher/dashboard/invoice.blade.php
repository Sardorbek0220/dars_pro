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
        <div class="dashboard_contents p-15">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="dashboard_title_area">
                            <div class="">
                                <div class="dashboard__title">
                                    <h3>{{__('Действие')}}</h3>
                                </div>
                            </div>
                            <div class="ml-auto">
                                <!-- <a href="#" class="btn btn-sm btn-danger">Отказать</a> -->
                                
                                <!-- <a href="#" class="btn btn-sm btn-primary">Принят</a> -->
        <!-- ================================================================================================= -->
                                <form class="d-inline-block" action="{{ route('teacher.blocked_req', ['language'=>app()->getLocale(), 'id'=>$request->id]) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-danger">{{__('Отказать')}}</button>
                                </form>
                                <form class="d-inline-block" action="{{ route('teacher.active_req', ['language'=>app()->getLocale(), 'id'=>$request->id]) }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-sm btn-primary">{{__('Принят')}}</button>
                                </form>
                            </div>
                        </div>
                    </div><!-- ends: .col-md-12 -->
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
                                    <h5 class="bold">{{$request->user->surname}} {{$request->user->firstname}}</h5>
                                    <p><b>{{__('Тел')}}: </b>@if($request->status_id == 2) {{$request->user->tel}} @else <del>{{__('Скрыть')}}</del> @endif</p>
                                    <p><b>E-mail: </b>@if($request->status_id == 2) {{$request->user->email}} @else <del>{{__('Скрыть')}}</del> @endif</p>
                                </div>
                                <div class="date_info">
                                    <p>
                                        <span>{{__('Дата Заявки')}}</span>{{$request->created_at->format('Y-m-d')}}
                                    </p>
                                    <p>
                                        <span>{{__('Курс')}}</span><a href="{{ route('author_course', ['language'=>app()->getLocale(), 'id'=>$request->course->id]) }}">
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
        <!-- ================================================================================================= -->

                            </div><!-- ends: .invoice__meta -->
                            <div class="pricing_info">
                                <p>* - 15.000 сум</p>
                            </div>
                        </div><!-- ends: .invoice -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->

@endsection