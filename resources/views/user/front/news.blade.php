@extends('user.layout.index')

@section('content')
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Новости')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="{{ route('home', app()->getLocale()) }}">{{__('Главная')}}</a>
                                </li>
                                <li class="active">
                                    <a href="#">{{__('Новости')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="blog_area section--padding">
        <div class="container">
            <div class="row" data-uk-grid>
                @foreach($news as $new)
                <div class="col-lg-4 col-md-6">
                    <div class="single_blog blog--card">
                        <figure>
                            @if($new->img_url)
                            <img src="{{ asset('public/storage/'.$new->img_url) }}" height="300px;" alt="">
                            @else
                            <img src="{{ asset('public/img/no_image.jpg') }}" height="300px;" alt="">
                            @endif
                            <figcaption>
                                <div class="blog__content">
                                    <a href="{{ route('news_single', ['language'=>app()->getLocale(),'id'=>$new->id]) }}"class="blog__title">
                                        <h4>
                                            @if(app()->getLocale()=='ru')
                                            {{ $new->title_ru }}
                                            @else
                                            {{ $new->title_uz }}
                                            @endif
                                        </h4>
                                    </a>
                                    <p>
                                        @if(app()->getLocale()=='ru')
                                        {{ $new->description_ru }}
                                        @else
                                        {{ $new->description_uz }}
                                        @endif
                                    </p>
                                </div>
                                <div class="blog__meta">
                                    <div class="date_time">
                                        <span class="icon-clock"></span>
                                        <p>{{ $new->created_at->format('Y-m-d') }}</p>
                                    </div>
                                    <div class="comment_view">
                                        <p class="comment"><span class="icon-user"></span>admin</p>
                                    </div>
                                </div>
                            </figcaption>
                        </figure>
                    </div><!-- end /.single_blog -->
                </div><!-- ends: .col-md-4 -->
                @endforeach
            </div><!-- ends: .row -->
            <div class="row">
                <div class="col-lg-12">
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
                            {{$news->links()}}
                        </ul>
                    </nav><!-- Ends: .pagination-default -->
                </div>
            </div>
        </div><!-- ends: .container -->
    </section>

@endsection