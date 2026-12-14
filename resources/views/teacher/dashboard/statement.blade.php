@extends('user.layout.index')

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Заявки на обучение')}}</h2>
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
                                <a href="{{ route('teacher.dashboard', app()->getLocale()) }}"><span class="lnr icon-home"></span>{{__('Главная')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.settings', ['language'=>app()->getLocale(), 'teacher'=>auth()->user()->id]) }}"><span class="lnr icon-settings"></span>{{__('Настройки')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.add_credit', app()->getLocale()) }}"><span class="lnr icon-credit-card"></span>{{__('Пополнение баланса')}}</a>
                            </li>
                            <li class="active">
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
        <div class="dashboard_contents dashboard_statement_area p-15">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="dashboard_title_area">
                            <div class="dashboard__title">
                                <h3>{{__('Фильтр')}}</h3>
                                <div class="date_area">
                                    <form action="{{ route('teacher.s_statement', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                                        @csrf
                                        <div class="input_with_icon">
                                            <input type="date" class="dattaPikkara" placeholder="{{__('С')}}" name="sdate" id="sdate" value="{{ $sdate }}">
                                            <span ></span>
                                        </div>
                                        <div class="input_with_icon">
                                            <input type="date" class="dattaPikkara" placeholder="{{__('По')}}" id="podate" name="podate" value="{{ $podate }}">
                                            <span ></span>
                                        </div>
                                        <div class="select-wrap">
                                            <select name="transaction_type">
                                                <option value="1">{{__('Все')}}</option>
                                                <option value="2">{{__('Новый')}}</option>
                                                <option value="3">{{__('Принят')}}</option>
                                            </select>
                                            <span class="icon-arrow-down"></span>
                                        </div>
                                        <button type="submit" class="btn btn--sm btn-primary">{{__('Поиск')}}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
                <div class="row">
                    <div class="col-md-12">
                        @if(count($requests))
                        <div class="statement_table table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>№</th>
                                        <th>{{__('Время')}}</th>
                                        <th>{{__('Ученик')}}</th>
                                        <th>{{__('Курс')}}</th>
                                        <th>{{__('Статус')}}</th>
                                        <th>{{__('Действие')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $request)
                                    <tr>
                                        <td>{{ $request->id }}</td>
                                        <td>{{ $request->created_at->format('Y-m-d') }}</td>
                                        <td class="author">{{ $request->user->surname }} {{ $request->user->firstname }}</td>
                                        <td class="detail">
                                            <a href="#">
                                                @if(app()->getLocale()=='ru')
                                                {{ $request->course->title_ru }}
                                                @else
                                                {{ $request->course->title_uz }}
                                                @endif
                                            </a>
                                        </td>
                                        <td class="type">
                                            <span class="sale">{{ $request->status->name }}</span>
                                        </td>
                                        <td class="action">
                                            <a href="{{ route('teacher.invoice', ['language'=>app()->getLocale(), 'id'=>$request->id]) }}">{{__('Посмотреть')}}</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- Start Pagination -->
                            <!-- Start Pagination -->
                            <nav class="pagination-default ">
                                <ul class="pagination">
                                    <!-- <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                            <span aria-hidden="true"><i class="fa fa-long-arrow-left"></i></span>
                                            <span class="sr-only">Previous</span>
                                        </a>
                                    </li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item disabled"><a class="page-link" href="#">...</a></li>
                                    <li class="page-item"><a class="page-link" href="#">10</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                            <span aria-hidden="true"><i class="fa fa-long-arrow-right"></i></span>
                                            <span class="sr-only">Next</span>
                                        </a>
                                    </li> -->
                                    {{$requests->links()}}
                                </ul>
                            </nav><!-- Ends: .pagination-default -->
                        </div><!-- ends: .statement_table -->
                       @else
                       <p class="text-center">no</p>
                       @endif
                    </div>
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->

@endsection