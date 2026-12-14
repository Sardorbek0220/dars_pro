@extends('user.layout.index')

@section('content')
 <section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Все Курсы')}}</h2>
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
                            <li>
                                <a href="{{ route('teacher.statement', app()->getLocale()) }}"><span class="lnr icon-chart"></span>{{__('Заявки на обучение')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.new_course', app()->getLocale()) }}"><span class="lnr icon-cloud-upload"></span>{{__('Новый курс')}}</a>
                            </li>
                            <li class="active">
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
                	@foreach($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="product-single latest-single items--edit">
                            <div class="product-thumb">
                                <figure>
                                	@if($course->img_url)
                                    <img src="{{ asset('public/storage/'.$course->img_url) }}" alt="" height="300px">
                                    @else
                                    <img src="{{ asset('public/img/no_image.jpg') }}" alt="" height="300px">
                                    @endif
                                    <div class="prod_option show">
                                        <a href="{{ route('teacher.course_edit', ['language'=>app()->getLocale(), 'id'=>$course->id]) }}">
                                            <span class="icon-settings setting-icon"></span>
                                        </a>
                                    </div>
                                </figure>
                            </div><!-- Ends: .product-thumb -->
                            <div class="product-excerpt">
                                <h5>
                                    <a href="#">
                                        @if(app()->getLocale()=='ru')
                                        {{$course->title_ru}}
                                        @else
                                        {{$course->title_uz}}
                                        @endif
                                    </a>
                                </h5>
                                <ul class="titlebtm">
                                    <li class="product_cat">
                                        <a href="#">
                                            @if(app()->getLocale()=='ru')
                                            {{ $course->category->name_ru }}
                                            @else
                                            {{ $course->category->name_uz }}
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                                <ul class="product-facts clearfix">
                                        
                                    <li class="sells">
                                        <span class="icon-notebook"></span>141
                                    </li>
                                    <li class="product-fav">
                                        <span class="icon-heart" title="Добавить в Рекомендованные" data-toggle="tooltip"></span>
                                    </li>
                                    <li class="product-rating">
                                        <ul class="list-unstyled">
                                            <li><span class="rate_active"></span></li>
                                            <li><span class="rate_active"></span></li>
                                            <li><span class="rate_active"></span></li>
                                            <li><span class="rate_active"></span></li>
                                            <li><span class="rate_disabled"></span></li>
                                        </ul>
                                    </li>
                                </ul>
                            </div><!-- Ends: .product-excerpt -->
                        </div><!-- Ends: .product-single -->
                    </div><!-- Ends: .col-md-4 -->
                    @endforeach
                   
                </div><!-- Ends: .row -->
                <div class="row">
                    <div class="col-md-12">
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
                                {{$courses->links()}}
                            </ul>
                        </nav><!-- Ends: .pagination-default -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->
    <!-- Modal Delete -->
    <div class="modal fade delete_modal" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModal2">
        <div class="modal-dialog modal modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h3 class="modal-title">Are you sure to delete this item?</h3>
                    <p>You will not be able to recover this file!</p>
                </div>
                <!-- end /.modal-header -->
                <div class="modal-body m-n1">
                    <button type="submit" class="btn btn-danger btn-md m-1">Delete</button>
                    <button class="btn modal_close m-1" data-dismiss="modal">Cancel</button>
                </div>
                <!-- end /.modal-body -->
            </div>
        </div>
    </div>

@endsection