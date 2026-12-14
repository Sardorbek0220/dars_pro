@extends('user.layout.index')

@section('content')
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">
                            @if(app()->getLocale()=='ru')
                            {{ $new->title_ru }}
                            @else
                            {{ $new->title_uz }}
                            @endif
                        </h2>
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
    <section class="blog_area p-15">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="single_blog blog--default">
                        <article>
                            <figure>
                                @if($new->img_url)
	                            <img src="{{ asset('public/storage/'.$new->img_url) }}" style="width: 100%;height: 635px;" alt="">
	                            @else
	                            <img src="{{ asset('public/img/no_image.jpg') }}" style="width: 100%;height: 635px;" alt="">
	                            @endif
                            </figure>
                            <div class="blog__content">
                                <p class="blog__title">
                                    <h3>
                                        @if(app()->getLocale()=='ru')
                                        {{ $new->title_ru }}
                                        @else
                                        {{ $new->title_uz }}
                                        @endif
                                    </h3>
                                </p>
                                <div class="blog__meta">
                                    <div class="author">
                                        <span class="icon-user"></span>
                                        <p>by
                                            <a href="#">Admin</a>
                                        </p>
                                    </div>
                                    <div class="date_time">
                                        <span class="icon-clock"></span>
                                        <p>{{ $new->created_at->format('Y-m-d') }}</p>
                                    </div>                                    
                                </div>
                            </div>
                            <div class="single_blog_content">
                                <p>
                                    @if(app()->getLocale()=='ru')
                                	{{ $new->description_ru }}
                                    @else
                                    {{ $new->description_uz }}
                                    @endif
                                </p>                                
                            </div>
                        </article>
                </div><!-- ends: .col-md-12 -->
            </div><!-- ends: .row -->
        </div><!-- ends: .container -->
    </section><!-- ends: .blog_area -->

@endsection