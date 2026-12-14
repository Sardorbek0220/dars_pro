@extends('user.layout.index')

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{ auth()->user()->surname }} {{ auth()->user()->firstname }} {{ auth()->user()->secondname }}</h2>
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
    <section class="author-profile-area p-15">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="author-profile">
                        <div class="row">
                            <div class="col-lg-5 col-md-7">
                                <div class="author-desc">
                                    <img src="{{ asset('public/storage/'.auth()->user()->img_url) }}" width="100px" alt="">
                                    <div class="infos">
                                        <h4>{{ auth()->user()->surname }} {{ auth()->user()->firstname }} {{ auth()->user()->secondname }}</h4>
                                        @if(app()->getLocale()=='ru')
                                        <span>Участник с {{ auth()->user()->created_at->format('Y-m-d') }}</span>
                                        @else
                                        <span>{{ auth()->user()->created_at->format('Y-m-d') }} dan beri o'qituvchi</span>
                                        @endif
                                        <!-- <ul>
                                            <li>
                                                <a href="" class="btn btn-primary btn--xs">Follow</a>
                                            </li>
                                            <li>
                                                <a href="" class="btn btn-danger btn--xs" data-toggle="modal" data-target="#author-contact">
                                                    <span class="icon-envelope-open"></span>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="" class="btn btn-secondary btn--xs">
                                                    <span class="icon-globe"></span>
                                                </a>
                                            </li>
                                        </ul> -->
                                    </div>
                                </div><!-- ends: .author-desc -->
                            </div><!-- ends: .col-lg-5 -->
                            <div class="col-lg-3 order-lg-1 col-md-12 order-md-2">
                                <div class="author-social social social--color--filled">
                                    <ul>
                                        <li>
                                            <a href="#">
                                                <i class="fa fa-facebook"> - </i> {{ auth()->user()->facebook }}
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <i class="fa fa-paper-plane"> - </i> {{ auth()->user()->telegram }}
                                            </a>
                                        </li>
                                        
                                    </ul>
                                </div><!-- ends: .author-social -->
                            </div><!-- ends: .col-lg-3 -->
                            <div class="col-lg-4 order-lg-2 col-md-5 order-md-1">
                                <div class="author-stats">
                                    <ul>
                                        <li class="t_items">
                                            <span>146</span>
                                            <p>{{__('Курсы')}}</p>
                                        </li>
                                        <li class="t_sells">
                                            <span>2426</span>
                                            <p>{{__('Студентов')}}</p>
                                        </li>
                                        <li class="t_sells">
                                            <span style="color: coral;">4.5</span>
                                            <p>{{__('Рейтинг')}}</p>
                                        </li>                                       
                                    </ul>
                                </div><!-- ends: .author-stats -->
                            </div><!-- ends: .col-lg-4 -->
                        </div>
                    </div>
                </div><!-- ends: .col-lg-12 -->
                <div class="col-md-12 author-info-tabs">
                    <ul class="nav nav-tabs" id="author-tab" role="tablist">
                        <li>
                            <a class="active" id="profile-tab" data-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="true">{{__('Профиль')}}</a>
                        </li>
                        <li>
                            <a id="items-tab" onclick="get_profile()" data-toggle="tab" href="#items" role="tab" aria-controls="items" aria-selected="false">{{__('Курсы автора')}}</a>
                        </li>
                        <li>
                            <a id="reviews-tab" data-toggle="tab" href="#reviews" role="tab" aria-controls="reviews" aria-selected="false">{{__('Отзывы')}}</a>
                        </li>
                    </ul><!-- Ends: .nav-tabs -->
                    <div class="tab-content" id="author-tab-content">
                        <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                            <div class="author_module about_author">
                                <h3>{{__('Привет')}},
                                    <span>{{__('Я')}} {{ auth()->user()->surname }} {{ auth()->user()->firstname }}</span>
                                </h3>
                                <p>{{ auth()->user()->description }}</p>
                            </div>
                            <div class="author_featured_items">
                                <h3>{{__('Автор')}}
                                    <span>{{__('Рекомендует')}}</span>
                                </h3>
                                <div class="row">
                                    @foreach($courses as $course)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="product-single latest-single items--edit">
                                            <div class="product-thumb">
                                                <figure>
                                                    @if($course->img_url)
                                                    <img src="{{ asset('public/storage/'.$course->img_url) }}" height="300px" alt="">
                                                    @else
                                                    <img src="{{ asset('public/img/no_image.jpg') }}" height="300px" alt="">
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
                                                        <a href="{{ route('author_course', ['language'=>app()->getLocale(), 'id'=>$course->id]) }}">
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
                                </div>
                            </div><!-- ends: .author_featured_items -->
                        </div><!-- Ends: .profile-tab -->
                        <div class="tab-pane fade" id="items" role="tabpanel" aria-labelledby="items-tab">
                            <h3>Все курсы
                                <span>{{ auth()->user()->surname }} {{ auth()->user()->firstname }}</span>
                            </h3>
                            <div class="row"  id="autor_profile_courses">
                               
                            </div>
                            <!-- Start Pagination -->
                            <!-- Start Pagination -->
                            <!-- <nav class="pagination-default ">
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
                            </nav> -->
                        </div>
                        <div class="tab-pane fade" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="product-title-area">
                                        <div class="product__title">
                                            <h3>Отзывы учеников</h3>
                                        </div>
                                    </div><!-- ends: .product-title-area -->
                                    <div class="thread thread_review thread_review2">
                                        <ul class="media-list thread-list">
                                            <li class="single-thread">
                                                <div class="media">
                                                    <div class="media-left">
                                                        <a href="#">
                                                            <img class="media-object" src="{{ asset('img/m1.png') }}" alt="Commentator Avatar">
                                                        </a>
                                                    </div>
                                                    <div class="media-body">
                                                        <div class="d-flex flex-wrap">
                                                            <div class="">
                                                                <div class="media-heading">
                                                                    <a href="author.html">
                                                                        <h4>Azizov Aziz</h4>
                                                                    </a>
                                                                    <a href="single-product-v3.html" class="rev_item">Математика для 7-9 классов</a>
                                                                </div>
                                                                <div class="rating product--rating">
                                                                    <ul>
                                                                        <li>
                                                                            <span class="fa fa-star"></span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="fa fa-star"></span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="fa fa-star"></span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="fa fa-star"></span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="fa fa-star-half-o"></span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                            <div class="rev_time">22.04.2022</div>
                                                        </div>
                                                        <p>Nunc placerat mi id nisi interdum mollis. Praesent
                                                            pharetra,
                                                            justo ut sceleris que the mattis, leo quam aliquet
                                                            congue placerat mi id nisi interdum mollis.</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul><!-- ends: .media-list -->
                                    </div><!-- ends: .comments -->
                                    <!-- Start Pagination -->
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
                                </div><!-- ends: .col-md-12 -->
                            </div><!-- ends: .row -->
                        </div><!-- Ends: reviews-tab -->
                    </div><!-- ends: .tab-content -->
                </div><!-- Ends: .author-info-tabs -->
            </div>
        </div>
        <input id="user_id" hidden value="{{ auth()->user()->id }}">
        <input id="lan" hidden value="{{ app()->getLocale() }}">
    </section><!-- ends: .author-profile-area -->

    <script>
        function get_profile(){
          $.ajaxSetup({
              headers: {
                   'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                  }
              });
              let formData = {
                  id: $("#user_id").val(),
              };
              let lang = $("#lan").val();

              $.ajax({
                 type:'get',
                 url:'{{ route("get_profile", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    // console.log(data);
                 $('#autor_profile_courses').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                
                      $("#autor_profile_courses").append('<div class="col-lg-4 col-md-6"><div class="product-single latest-single"><div class="product-thumb"><figure><img src="'+ img +'" alt="course_image" height="300px"><div class="prod_option show"><a href="http://dars.shop-uz.uz/'+lang+'/teacher/course/'+data.id+'"><span class="icon-settings setting-icon"></span></a></div></figure></div><div class="product-excerpt"><h5><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.id+'">' + title + '</a></h5><ul class="titlebtm"><li class="product_cat"><a href="{{ route("repititor", app()->getLocale()) }}">' + desc + '</a></li></ul><ul class="product-facts clearfix"><li class="sells"><span class="icon-notebook"></span>141</li><li class="product-fav"><span class="icon-heart" title="добавить в избранное" data-toggle="tooltip"></span></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul></div></div></div>');
                    });
                 }
              });
                // $("#category_id option:nth(1)").prop("selected", "selected");
          // get_sub_category($('#category_id').val());
          // $('#category_id').prop("disabled", false);
      }
    </script>
    
@endsection