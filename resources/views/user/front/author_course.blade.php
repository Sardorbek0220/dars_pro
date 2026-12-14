@extends('user.layout.index')

@section('content')
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">
                            @if(app()->getlocale()=='ru')
                            {{$author_course->title_ru}}
                            @else
                            {{$author_course->title_uz}}
                            @endif
                        </h2>
                        <div class="breadcrumb">
                            <ul>
                                <!-- <li>
                                    <a href="#">Home</a>
                                </li> -->
                                <li class="active">
                                    <a href="#">
                                        @if(app()->getlocale()=='ru')
                                        {{$author_course->description_ru}}
                                        @else
                                        {{$author_course->description_uz}}
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="single-product-desc">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-12">
                    <div class="item-preview">
                    	@if($author_course->img_url)
                        <img src="{{ asset('public/storage/'.$author_course->img_url) }}" width="100%" alt="" class="img-fluid">
                        @else
                        <img src="{{ asset('public/img/no_image.jpg') }}" alt="" class="img-fluid">
                        @endif
                        <div class="item-preview--excerpt">
                            @auth
                            <div class="item-preview--action">
                                <div class="action-btns m-n15">
                                    <a href="{{ route('student.order_course', ['language'=>app()->getLocale(), 'id'=>$author_course->id]) }}" class="btn btn--lg btn-primary m-15">{{__('Отправить заявку')}}</a>
                                    <a href="#" class="btn btn--lg btn--icon btn-outline-primary m-15">
                                        <span class="lnr icon-heart"></span>{{__('Добавить в избранное')}}</a>
                                </div>
                            </div><!-- ends: .item-preview--action -->
                            @endauth
                            <div class="item-preview--activity">
                                <div class="activity-single">
                                    <p>
                                        <span class="icon-cloud-download"></span> {{__('Изучает курс')}}
                                    </p>
                                    <p>2451</p>
                                </div>
                                <div class="activity-single">
                                    <p>
                                        <span class="icon-heart"></span> {{__('Избранное')}}
                                    </p>
                                    <p>452</p>
                                </div>
                                <div class="activity-single">
                                    <p>
                                        <span class="icon-eye"></span>{{__('Просмотры')}}
                                    </p>
                                    <p>3425</p>
                                </div>
                            </div><!-- Ends: .item-activity -->
                        </div>
                    </div><!-- ends: .item-preview-->
                    <div class="item-info">
                        <div class="item-navigation">
                            <ul class="nav nav-tabs" role="tablist">
                                <li>
                                    <a href="#product-details" class="active" id="tab1" aria-controls="product-details" role="tab" data-toggle="tab" aria-selected="true">
                                        <span class="icon icon-docs"></span> {{__('Описание курса')}}</a>
                                </li>
                                <li>
                                    <a href="#product-comment" id="tab2" aria-controls="product-comment" role="tab" data-toggle="tab">
                                        <span class="icon icon-bubbles"></span> {{__('Отзывы')}} </a>
                                </li>
                            </ul>
                        </div><!-- ends: .item-navigation -->
                        <div class="tab-content">
                            <div class="fade show tab-pane product-tab active" id="product-details" role="tabpanel" aria-labelledby="tab1">
                                <div class="tab-content-wrapper">
                                    <h3>Landing Page Details</h3>
                                    <p class="p-bottom-30">Nunc placerat mi id nisi interdum mollis. Praesent pharetra, justo ut scelerisque the
                                        mattis, leo quam aliquet congue placerat mi id nisi interdum mollis. Praesent
                                        pharetra,
                                        justo ut scel erisque the mattis, leo quam aliquet congue justo ut scelerisque.
                                        Praesent
                                        pharetra, justo ut scelerisque the mattis, leo quam aliquet congue justo ut
                                        scelerisque. <br><br>justo ut scel erisque the mattis, leo quam aliquet congue justo ut scelerisque.
                                        Praesent
                                        pharetra, justo ut scelerisque the mattis, leo quam aliquet congue justo ut
                                        scelerisque. leo quam aliquet congue placerat mi id nisi interdum mollis. Praesent
                                        pharetra.</p>
                                </div>
                            </div><!-- ends: .tab-content -->
                            <div class="fade tab-pane product-tab" id="product-comment" role="tabpanel" aria-labelledby="tab2">
                                <div class="thread">
                                    <ul class="media-list thread-list">
                                        <li class="single-thread">
                                            <div class="media">
                                                <div class="media-left">
                                                    <a href="#">
                                                        <img class="media-object" src="public/img/m1.png" alt="Commentator Avatar">
                                                    </a>
                                                </div>
                                                <div class="media-body">
                                                    <div>
                                                        <div class="media-heading">
                                                            <a href="author-student.html">
                                                                <h4>Azizov Aziz</h4>
                                                            </a>
                                                            <span>22.04.2022</span>
                                                        </div>
                                                        <!-- <a href="#" class="reply-link">Reply</a> -->
                                                    </div>
                                                    <p>Nunc placerat mi id nisi interdum mollis. Praesent pharetra, justo ut
                                                        sceleris que the mattis, leo quam aliquet congue placerat mi id nisi
                                                        interdum mollis. </p>
                                                </div>
                                            </div><!-- ends: .media -->
                                            <!-- nested comment markup / replies -->
                                            <!-- <ul class="children">
                                                <li class="single-thread depth-2">
                                                    <div class="media">
                                                        <div class="media-left">
                                                            <a href="#">
                                                                <img class="media-object" src="public/img/m2.png" alt="Commentator Avatar">
                                                            </a>
                                                        </div>
                                                        <div class="media-body">
                                                            <div class="media-heading">
                                                                <h4>AazzTech</h4>
                                                                <span>6 Hours Ago</span>
                                                            </div>
                                                            <span class="comment-tag author">Author</span>
                                                            <p>Nunc placerat mi id nisi interdum mollis. Praesent pharetra,
                                                                justo ut sceleris que the mattis, leo quam aliquet congue
                                                                placerat mi id nisi interdum mollis. </p>
                                                        </div>
                                                    </div>
                                                </li>
                                                <li class="single-thread depth-2">
                                                    <div class="media">
                                                        <div class="media-left">
                                                            <a href="#">
                                                                <img class="media-object" src="public/img/m1.png" alt="Commentator Avatar">
                                                            </a>
                                                        </div>
                                                        <div class="media-body">
                                                            <div class="media-heading">
                                                                <h4>Themexylum</h4>
                                                                <span>9 Hours Ago</span>
                                                            </div>
                                                            <p>Nunc placerat mi id nisi interdum mollis. Praesent pharetra,
                                                                justo ut sceleris que the mattis, leo quam aliquet congue
                                                                placerat mi id nisi interdum mollis. </p>
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul> -->
                                            <!-- ends: .children -->
                                            <!-- comment reply -->
                                            <!-- <div class="media depth-2 reply-comment">
                                                <div class="media-left">
                                                    <a href="#">
                                                        <img class="media-object" src="public/img/m2.png" alt="Commentator Avatar">
                                                    </a>
                                                </div>
                                                <div class="media-body">
                                                    <form action="#" class="comment-reply-form">
                                                        <textarea class="bla" name="reply-comment" placeholder="Write your comment..."></textarea>
                                                        <button class="btn btn--md btn-primary">Post Comment</button>
                                                    </form>
                                                </div>
                                            </div> -->
                                            <!-- comment reply -->
                                        </li><!-- ends: .single-thread-->
                                        
                                    </ul><!-- ends: .media-list -->
                                    <!-- Start Pagination -->
                                    <nav class="pagination-default ">
                                        <ul class="pagination">
                                            <li class="page-item">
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
                                            </li>
                                        </ul>
                                    </nav><!-- Ends: .pagination-default -->
                                    <div class="comment-form-area">
                                        <h4>{{__('Оставить Отзыв')}}</h4>
                                        <div class="media comment-form">
                                            <div class="media-left">
                                                <a href="#">
                                                    <img class="media-object" src="{{ asset('public/img/m7.png')}}" alt="Commentator Avatar">
                                                </a>
                                            </div>
                                            <div class="media-body">
                                                <form action="#" class="comment-reply-form">
                                                        <p>{{__('Оценка')}}</p>
                                                        <div class="right_content">
                                                            <div class="select-wrap">
                                                                <select name="review_reason" id="rev">
                                                                    <option value="1"><span class="rate_active">1</span></option>
                                                                    <option value="2"><span class="rate_active">2</span></option>
                                                                    <option value="3"><span class="rate_active">3</span></option>
                                                                    <option value="4"><span class="rate_active">4</span></option>
                                                                    <option value="5"><span class="rate_active">5</span></option>
                                                                </select>
                                                                <span class="icon-arrow-down"></span>
                                                            </div>
                                                        </div>
                                                    <textarea name="reply-comment" placeholder="{{__('Отзыв')}}..."></textarea>
                                                    <button class="btn btn--sm btn-primary">{{__('Оставить Отзыв')}}</button>
                                                </form>
                                            </div>
                                        </div><!-- ends: .comment-form -->
                                    </div><!-- ends: .comment-form-area -->
                                </div><!-- ends: .comments -->
                            </div><!-- ends: .product-comment -->
                        </div><!-- ends: .tab-content -->
                    </div><!-- ends: .item-info -->
                </div><!-- ends: .col-md-8 -->
                <div class="col-lg-4 col-md-12">
                    <aside class="sidebar sidebar--single-product">
                        <div class="sidebar-card card-pricing">
                            <!-- <div class="price border-none">
                                <h1>
                                    <sup>$</sup>
                                    <span>00.00</span>
                                </h1>
                            </div> -->
                            <div class="purchase-button">
                                <a href="{{route('author', ['language'=>app()->getLocale(), 'id'=>$author_course->user_id])}}" class="btn btn--lg btn-primary">{{__('Автор')}}</a>
                            </div>
                        </div><!-- ends: .sidebar--card -->
                        <div class="sidebar-card card--product-infos">
                            <div class="card-title">
                                <h4>{{__('Детали курса')}}</h4>
                            </div>
                            <ul class="infos">
                                <li>
                                    <p class="data-label">{{__('Тема')}}</p>
                                    <p class="info">
                                        @if(app()->getlocale()=='ru')
                                        {{ $author_course->title_ru }}</p>
                                        @else
                                        {{ $author_course->title_uz }}</p>
                                        @endif
                                </li>
                                <li>
                                    <p class="data-label">{{__('Тип обучение')}}</p>
                                    <p class="info">
                                        <a href="{{ route('repititor', app()->getLocale()) }}">
                                            @if(app()->getlocale()=='ru')
                                            {{ $author_course->teach_type->name_ru }}
                                            @else
                                            {{ $author_course->teach_type->name_uz }}
                                            @endif
                                        </a>
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Категория')}}</p>
                                    <p class="info">
                                        <a href="{{ route('repititor', app()->getLocale()) }}">
                                            @if(app()->getlocale()=='ru')
                                            {{ $author_course->category->name_ru }}
                                            @else
                                            {{ $author_course->category->name_uz }}
                                            @endif
                                        </a>
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Под Категория')}}</p>
                                    <p class="info">
                                        <a href="{{ route('repititor', app()->getLocale()) }}">
                                            @if(app()->getlocale()=='ru')
                                            {{ $author_course->sub_category->name_ru }}
                                            @else
                                            {{ $author_course->sub_category->name_uz }}
                                            @endif
                                        </a>
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Автор')}}</p>
                                    <p class="info"><a href="{{route('author', ['language'=>app()->getLocale(), 'id'=>$author_course->user_id])}}">{{ $author_course->user->surname }} {{ $author_course->user->firstname }} {{ $author_course->user->secondname }}</a></p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Пол')}}</p>
                                    <p class="info">
                                        @if(app()->getlocale()=='ru')
                                        @if($author_course->user->gender_id){{ $author_course->user->gender->name_ru }}@else @endif
                                        @else
                                        @if($author_course->user->gender_id){{ $author_course->user->gender->name_uz }}@else @endif
                                        @endif
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Дни Недели')}} </p>
                                    <p class="info">
                                        {{ $author_course->days }}
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Время Урока')}}</p>
                                    <p class="info">
                                        {{ $author_course->hours }}
                                    </p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Выезд На Дом')}}</p>
                                    @if($author_course->athome == 1)
                                    <p class="info">{{__('да')}}</p>
                                    @else
                                    <p class="info">{{__('нет')}}</p>
                                    @endif
                                </li>
                                <li>
                                    <p class="data-label">{{__('Дистанционное Обучение')}}</p>
                                    @if($author_course->online == 1)
                                    <p class="info">{{__('да')}}</p>
                                    @else
                                    <p class="info">{{__('нет')}}</p>
                                    @endif
                                </li>
                                <li>
                                    <p class="data-label">{{__('Место работы')}}</p>
                                    <p class="info">{{ $author_course->user->place }}</p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Оценка')}}</p>
                                    <p class="info">4.5</p>
                                </li>                                
                                <li>
                                    <p class="data-label">{{__('Выпущено')}}</p>
                                    <p class="info">{{ $author_course->created_at->format('Y-m-d') }}</p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Обновлено')}}</p>
                                    <p class="info">{{ $author_course->updated_at->format('Y-m-d') }}</p>
                                </li>
                                <li>
                                    <p class="data-label">{{__('Теги')}}</p>
                                    <p class="info">
                                    	@foreach($tag as $each)
                                        <a href="#">{{$each}}</a>
                                        @endforeach
                                    </p>
                                </li>
                            </ul><!-- ends: .infos -->
                        </div><!-- ends: .card--product-infos -->
                        <div class="sidebar-card social-share-card">
                            <p>{{__('Поделиться')}}:</p>
                            <ul class="list-unstyled">
                                <li>
                                    <a href="{{$author_course->facebook}}" title="Facebook">
                                        <i class="fa fa-facebook"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{$author_course->telegram}}" title="Telegram">
                                        <i class="fa fa-paper-plane"></i>
                                    </a>
                                </li>
                            </ul>
                        </div><!-- Ends: .social-share-card -->
                    </aside><!-- ends: .sidebar -->
                </div><!-- ends: .col-md-4 -->
            </div><!-- ends: .row -->
        </div><!-- ends: .container -->
    </section><!-- ends: .single-product-desc -->
    <section class="more_product_area p-top-105 p-bottom-75">
        <div class="container">
            <div class="row">
                <!-- start col-md-12 -->
                <div class="col-md-12">
                    <div class="section-title">
                        <h2>{{__('Ешё от')}} <span>{{ $author_course->user->surname }} {{ $author_course->user->firstname }}</span>
                        </h2>
                    </div>
                </div><!-- ends: .col-md-12 -->

                @foreach($courses as $course)
                    <div class="col-lg-4 col-md-6">
                        <div class="product-single latest-single">
                            <div class="product-thumb">
                                <figure>
                                	@if($course->img_url)
                                    <img src="{{ asset('public/storage/'.$course->img_url) }}" style="width: 360px;height: 300px;" alt="" class="img-fluid">
                                    @else
                                    <img src="{{ asset('public/img/no_image.jpg') }}" style="width: 360px;height: 300px;" alt="" class="img-fluid">
                                    @endif
                                </figure>
                            </div>
                            <!-- Ends: .product-thumb -->
                            <div class="product-excerpt">
                                <h5>
                                    <a href="{{ route('author_course', ['language'=>app()->getLocale(), 'id'=>$course->id]) }}">
                                        @if(app()->getLocale()=='ru')
                                        {{$course->title_ru}}
                                        @else
                                        {{$course->title_uz}}
                                        @endif
                                    </a>
                                </h5>
                                <ul class="titlebtm">
                                    <li class="product_cat">
                                        <a href="{{ route('repititor', app()->getLocale()) }}">
                                            @if(app()->getLocale()=='ru')
                                            {{ $course->description_ru }}
                                            @else
                                            {{ $course->description_uz }}
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                                <ul class="product-facts clearfix">
                        
                                    <li class="sells">
                                        <span class="icon-notebook"></span>141
                                    </li>
                                    <li class="product-fav">
                                        <span class="icon-heart" title="добавить в избранное" data-toggle="tooltip"></span>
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
                            </div>
                            <!-- Ends: .product-excerpt -->
                        </div><!-- Ends: .product-single -->
                    </div><!-- Ends: .col-md-4 -->
                    @endforeach
                
            </div>
            <nav class="pagination-default" class="d-inline-block">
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
            </nav>
        </div>
    </section><!-- ends: .more_product_area -->

@endsection