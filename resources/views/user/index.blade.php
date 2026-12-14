@extends('user.layout.index')

@section('content')

    <section class="hero-area bgimage">
        <div class="bg_image_holder">
            <img src="{{ asset('img/hero-image01.png') }}" alt="background-image">
        </div>
        <div class="hero-content content_above">
            <div class="content-wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="hero__content__title">
                                <h1 class="display-3">
                                    Профессиональное сообщество частных репетиторов
                                    <!-- <br />
                                    объединяющее более 300 тысяч преподавателей -->
                                </h1>
                                <p class="tagline">крупнейший сервис поиска репетиторов для личных занятий</p>
                            </div>
                            <!-- end .hero__btn-area-->
                            <div class="search-area">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="search_box">
                                            <form action="{{ route('search_course') }}" method="post">
                                                @csrf
                                                <!-- <input type="text" class="text_field" placeholder="Search your products..."> -->
                                                <div class="search__select select-wrap">
                                                    <select name="teach_type_id" id="teach_type_id" class="select--field" onchange="get_category()">
                                                        @foreach($teach_types as $teach_type)
                                                        <option value="{{$teach_type->id}}">{{$teach_type->name_ru}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="icon-arrow-down"></span>
                                                </div><!-- ends: .select-wrap -->
                                                <div class="search__select select-wrap">
                                                    <select name="category_id" id="category_id" class="select--field">
                                                        <option value=""></option>
                                                    </select>
                                                    <span class="icon-arrow-down"></span>
                                                </div><!-- ends: .select-wrap -->
                                                <div class="search__select select-wrap">
                                                    <select name="city_id" id="city_id" class="select--field" onchange="get_district()">
                                                        @foreach($cities as $city)
                                                        <option value="{{$city->id}}">{{$city->name_ru}}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="icon-arrow-down"></span>
                                                </div><!-- ends: .select-wrap -->
                                                <div class="search__select select-wrap">
                                                    <select name="district_id" id="district_id" class="select--field">
                                                        <option value=""></option>
                                                    </select>
                                                    <span class="icon-arrow-down"></span>
                                                </div><!-- ends: .select-wrap -->
                                                
                                                <button type="submit" class="search-btn btn--lg btn-primary">Поиск</button>
                                            </form>
                                        </div><!-- end .search_box -->
                                    </div>
                                </div>
                            </div>
                            <!--start .search-area -->
                        </div><!-- ends: .col-md-12 -->
                    </div><!-- ends: .row -->
                </div><!-- ends: .container -->
            </div><!-- ends: .contact_wrapper -->
        </div><!-- ends: hero-content -->
    </section><!-- ends: .hero-area -->

    @yield('search')

    <section class="featured-area section--padding bgcolor">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1>Популярные Курсы</h1>
                        <!-- <p>Pellentesque facilisis the ullamcorper sapien interdum magna pellentesque kequis. Phasellus
                            condimentum eleifend kerat.</p> -->
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-md-12">
                    <div class="product-slide-area owl-carousel">
                        @foreach($populars as $popular)
                        <div class="product-single">
                            <div class="featured-badge">
                                <span>Популярные</span>
                            </div>
                            <div class="product-thumb">
                                <figure>
                                    @if($popular->img_url)
                                    <img src="{{ asset('storage/'.$popular->img_url) }}" style="width: 495px;height: 450px;" alt="" class="img-fluid">
                                    @else
                                    <img src="{{ asset('img/no_image.jpg') }}" style="width: 495px;height: 450px;" alt="" class="img-fluid">
                                    @endif
                                    <figcaption>
                                        <ul class="list-unstyled">
                                            <!-- <li>
                                                <a href="">
                                                    <span class="icon-basket"></span>
                                                </a>
                                            </li> -->
                                            <li>
                                                <a href="">{{$popular->title_ru}}</a>
                                            </li>
                                        </ul>
                                    </figcaption>
                                </figure>
                            </div><!-- Ends: .product-thumb -->
                            <div class="product-excerpt">
                                <h3>
                                    <a href="author.html">{{ $popular->user->surname }} {{ $popular->user->firstname }} {{ $popular->user->secondname }}</a>
                                </h3>
                                <ul class="titlebtm">
                                    <li>
                                        <img class="auth-img" src="{{ asset('img/fp02.png') }}" alt="author image">
                                        <p>
                                            <a href="search-product.html">{{$popular->description_ru}}</a>
                                        </p>
                                    </li>
                                    <li class="product_cat">
                                        -
                                        <a href="single-product-v3.html">{{$popular->title_ru}}</a>
                                    </li>
                                </ul>
                                <ul class="product-facts clearfix">
                                    <!-- <li class="price"><span>$20</span></li> -->
                                    <li class="sells">
                                        <span class="icon-notebook"></span>341
                                    </li>
                                    <li class="product-fav">
                                        <span class="icon-heart" title="добавить в избранное" data-toggle="tooltip"></span>
                                    </li>
                                    <li class="product-rating">
                                        <ul class="list-unstyled">
                                            <li class="stars">
                                                <span><i class="fa fa-star"></i></span>
                                                <span><i class="fa fa-star"></i></span>
                                                <span><i class="fa fa-star"></i></span>
                                                <span><i class="fa fa-star"></i></span>
                                                <span><i class="fa fa-star"></i></span>
                                            </li>
                                            <li class="total-rating">
                                                <span>(4)</span>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div><!-- Ends: .product-excerpt -->
                        </div><!-- Ends: .product-single -->
                        @endforeach
                    </div>
                    <div class="more-item-btn">
                        <a href="" class="btn btn--lg btn-secondary">Посмотреть все</a>
                    </div>
                </div><!-- Ends: .produ-slide-area -->
            </div>
        </div>
    </section><!-- ends: .featured-area -->
    <section class="latest-product section--padding">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1>Рекомендованные</h1>
                        <!-- <p>Pellentesque facilisis the ullamcorper sapien interdum magna pellentesque kequis. Phasellus
                            condimentum eleifend kerat.</p> -->
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-lg-12">
                    <div class="product-list">
                        <!-- <ul class="nav nav__product-list" id="lp-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="tab-one" data-toggle="tab" href="#tab1" role="tab" aria-controls="tab1" aria-selected="true">Математика</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="tab-two" data-toggle="tab" href="#tab2" role="tab" aria-controls="tab2" aria-selected="false">Арабский язык</a>
                            </li>
                        </ul> -->
                        <div class="tab-content" id="lp-tab-content">
                            <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab-one">
                                <div class="row">
                                    @foreach($recommends as $recommend)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="product-single latest-single">
                                            <div class="product-thumb">
                                                <figure>
                                                    @if($recommend->img_url)
                                                    <img src="{{ asset('storage/'.$recommend->img_url) }}" style="width: 360px;height: 300px;" alt="" class="img-fluid">
                                                    @else
                                                    <img src="{{ asset('img/no_image.jpg') }}" style="width: 360px;height: 300px;" alt="" class="img-fluid">
                                                    @endif
                                                    <figcaption>
                                                        <ul class="list-unstyled">
                                                            <!-- <li>
                                                                <a href="">
                                                                    <span class="icon-basket"></span>
                                                                </a>
                                                            </li> -->
                                                            <li>
                                                                <a href="">{{ $recommend->title_ru }}</a>
                                                            </li>
                                                        </ul>
                                                    </figcaption>
                                                </figure>
                                            </div>
                                            <!-- Ends: .product-thumb -->
                                            <div class="product-excerpt">
                                                <h5>
                                                    <a href="author.html">{{ $recommend->user->surname }} {{ $recommend->user->firstname }} {{ $recommend->user->secondname }}</a>
                                                </h5>
                                                <ul class="titlebtm">
                                                    <!-- <li>
                                                        <img class="auth-img" src="img/fp02.png" alt="author image">
                                                        <p>
                                                            <a href="#">Математика</a>
                                                        </p>
                                                    </li> -->
                                                    <li class="product_cat">
                                                        <a href="single-product-v3.html">{{ $recommend->title_ru }}</a>
                                                    </li>
                                                </ul>
                                                <ul class="product-facts clearfix">
                                                    <!-- <li class="price">$24</li> -->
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
                                    </div><!-- ends: .col-md-6 -->
                                    @endforeach
                                </div>
                            </div><!-- Ends: .tab-pane -->
                        </div>
                        <div class="text-center m-top-20">
                            <a href="" class="btn btn--lg btn-primary">Посмотреть все</a>
                        </div>
                    </div>
                    <!-- Ends: .product-list -->
                </div>
            </div>
        </div>
    </section><!-- ends: .latest-product -->
    <!-- <section class="services ">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-sm-6">
                    <div class="service-single">
                        <span class="icon-lock"></span>
                        <h4>Secure Paument</h4>
                        <p>Pellentesque facilisis kamcorper sapien interdum magna.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="service-single">
                        <span class="icon-like"></span>
                        <h4>Quality Products</h4>
                        <p>Pellentesque facilisis kamcorper sapien interdum magna.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="service-single">
                        <span class="icon-wallet"></span>
                        <h4>14 Days Money Backs</h4>
                        <p>Pellentesque facilisis kamcorper sapien interdum magna.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <div class="service-single">
                        <span class="icon-people"></span>
                        <h4>24/7 Customer Care</h4>
                        <p>Pellentesque facilisis kamcorper sapien interdum magna.</p>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    
    <!-- ends: .services -->
    <section class="counter-up-area bgimage">
        <div class="bg_image_holder">
            <img src="img/countbg.png" alt="">
        </div><!-- start .container -->
        <div class="container content_above">
            <div class="row">
                <div class="col-md-12">
                    <div class="counter-up">
                        <div class="counter warning">
                            <span class="icon-briefcase"></span>
                            <span class="count_up">1,436</span>
                            <p>Преподаватели</p>
                        </div><!-- ends: .counter -->
                        <div class="counter info">
                            <span class="icon-basket"></span>
                            <span class="count_up">4,257</span>
                            <p>Курсы</p>
                        </div><!-- ends: .counter -->
                        <div class="counter secondary">
                            <span class="icon-emotsmile"></span>
                            <span class="count_up">5,567</span>
                            <p>Счастливые Клиенты</p>
                        </div><!-- ends: .counter -->
                        <div class="counter danger">
                            <span class="icon-people"></span>
                            <span class="count_up">6,458</span>
                            <p>Участники</p>
                        </div><!-- ends: .counter -->
                    </div><!-- ends: .counter-up -->
                </div><!-- end .col-md-12 -->
            </div>
        </div><!-- end .container -->
    </section>
    <section class="pricing_area p-top-50 p-bottom-50">
        <div class="container">
            <div class="row">
                <div class="col-md-12 p-0 m-0">
                    <div class="section-title p-0 m-0">
                        <h1 class="p-0 m-0">Мобильное приложение</h1>
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-lg-12">
                    <div class="pricing-wrapper">
                        <div class="package-single ">
                            <div class="package-header">
                                <h5>Android</h5>
                                <div class="amount">
                                    <span class="fa fa-android"></span>
                                </div>
                                <a href="" class="btn btn-dark btn-block">Скачать</a>
                            </div>                            
                        </div><!-- ends: .package-single  -->
                        <div class="package-single ">
                            <div class="package-header">
                                <h5>Apple</h5>
                                <div class="amount">
                                    <span class="fa fa-apple"></span>
                                </div>                            
                                <a href="" class="btn btn-dark btn-block">Скачать</a>
                            </div>
                        </div><!-- ends: .package-single  -->
                    </div><!-- ends: .pricing-wrapper -->
                </div>
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .pricing_area -->
    <section class="testimonial2 bgimage">
        <div class="bg_image_holder">
            <img src="img/testimonial-bg.png" alt="">
        </div>
        <div class="container content_above">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title section-title-light">
                        <h1>Более 1000 настоящих отзывов</h1>
                    </div>
                </div><!-- Ends: .col-md-12 -->
                <div class="col-md-12 testimonial-carousel">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2 col-md-12 slider-for">
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Pellentesque facilisis the ullamcorper sapien interdum is the magna over was kelleu pellen
                                    tesque kequis. The mate was a mighty sailing Skipper this knew it was much more walking.</p>
                                <h3>@Patrick Pool</h3>
                                <span class="auth-title">Product Designer</span>
                            </div><!-- Ends: .tsingle -->
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat exercitationem illo dolor
                                    animi a harum, mollitia quas suscipit sit voluptatibus facilis fugit, ullam consequuntur
                                    cumque.
                                </p>
                                <h3>@Jhonathan Scott</h3>
                                <span class="auth-title">UI Expert</span>
                            </div><!-- Ends: .tsingle -->
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Pellentesque facilisis the ullamcorper sapien interdum is the magna over was kelleu pellen
                                    tesque kequis. The mate was a mighty sailing Skipper this knew it was much more walking.
                                </p>
                                <h3>@Liam Planket</h3>
                                <span class="auth-title">Web Developer</span>
                            </div><!-- Ends: .tsingle -->
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat exercitationem illo dolor
                                    animi a harum, mollitia quas suscipit sit voluptatibus facilis fugit, ullam consequuntur
                                    cumque.
                                </p>
                                <h3>@Fizz Rahman</h3>
                                <span class="auth-title">UI Expert</span>
                            </div><!-- Ends: .tsingle -->
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nobis, cupiditate, cumque iste
                                    eos delectus, nisi culpa doloremque cum impedit velit quibusdam! Sapiente deserunt debitis
                                    totam.
                                </p>
                                <h3>@Mash Mortaza</h3>
                                <span class="auth-title">UI Expert</span>
                            </div><!-- Ends: .tsingle -->
                            <div class="tsingle">
                                <span class="quotei">
                                    <i class="fa fa-quote-right"></i>
                                </span>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat exercitationem illo dolor
                                    animi a harum, mollitia quas suscipit sit voluptatibus facilis fugit, ullam consequuntur
                                    cumque.
                                </p>
                                <h3>@Jhonathan Scott</h3>
                                <span class="auth-title">UI Expert</span>
                            </div><!-- Ends: .tsingle -->
                        </div><!-- Ends: .slider-for -->
                    </div>
                </div><!-- Ends: .testimonial-carousel -->
            </div>
        </div><!-- ends: .container -->
        <div class="slider-bottom-nav content_above">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 offset-md-3 slider-nav">
                        <div>
                            <span>
                                <img src="img/123312.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                        <div>
                            <span>
                                <img src="img/c2.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                        <div>
                            <span>
                                <img src="img/c3.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                        <div>
                            <span>
                                <img src="img/c4.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                        <div>
                            <span>
                                <img src="img/c5.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                        <div>
                            <span>
                                <img src="img/c2.jpg" alt="" class="img-fluid rounded-circle">
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- Ends: .slider-bottom-nav -->
    </section><!-- ends: .testimonial2 -->
    @guest
    <section class="cta">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-title">
                        <h1>Присоединяйтесь К Нашему Клубу</h1>
                    </div>
                </div>
                <!-- CTA Single -->
                <div class="col-md-5 cta-single">
                    <h3>Хочу преподавать</h3>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fuga repudiandae veritatis qui officiis
                        molestiae
                        quas ipsa id sint quia amet consectetur adipisicing elit.</p>
                    <a href="{{ route('signup_tea') }}" class="btn btn--lg btn-primary">Стать преподавателем</a>
                </div>
                <div class="col-md-2 cta-divider">
                    <span>ИЛИ</span>
                </div>
                <div class="col-md-5 cta-single">
                    <h3>Хочу учиться</h3>
                    <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Fuga repudiandae veritatis qui officiis
                        molestiae
                        quas ipsa id sint quia amet consectetur adipisicing elit.</p>
                    <a href="{{ route('signup_stu') }}" class="btn btn--lg btn-secondary">Стать учеником</a>
                </div>
            </div>
        </div>
    </section><!-- ends: .cta -->
    @endguest
    <!-- <section class="clients-logo">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="partners">
                        <div class="partner">
                            <img src="img/cl01.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl02.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl03.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl04.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl02.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl03.png" alt="partner image">
                        </div>
                        <div class="partner">
                            <img src="img/cl04.png" alt="partner image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> -->
    <!-- ends: .clients-logo -->
    <section class="subscribe bgimage">
        <div class="bg_image_holder">
            <img src="img/subscribe-bg.png" alt="">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3 col-md-12 subscribe-inner">
                    <div class="envelope-svg">
                        <img src="img/svg/newsletter.svg" alt="" class="svg">
                    </div>
                    <p>Подпишитесь, чтобы получать последние новости и курсы. Не волнуйтесь, мы не будем рассылать спам!</p>
                    <form action="#" class="subscribe-form">
                        <div class="form-group">
                            <input type="text" placeholder="Enter your email address" required>
                            <button type="submit" class="btn btn--sm btn-primary">Подписаться</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section><!-- ends: .subscribe -->
<script>

    function get_category(){
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          let formData = {
              id: $('#teach_type_id').val(),
          };

          let teach_type_id = $('#teach_type_id').val();
          // let id = 1;
          $.ajax({
             type:'get',
             url:'{{ route("get_category") }}',
             data: formData,
             success:function(data) {
                console.log(data);
             $('#category_id').empty();

                // id = data[0].id;
                $.each(data, function(index, data){
                  $("#category_id").append('<option value="' + data.id + '">' + data.name_ru + '</option>');
                });
             }
          });
          $("#category_id option:nth(1)").prop("selected", "selected");
          // get_sub_category(id);
          // $('#category_id').prop("disabled", false);
      }

      function get_district(){
          $.ajaxSetup({
              headers: {
                   'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                  }
              });
              let formData = {
                  id: $('#city_id').val(),
              };

              $.ajax({
                 type:'get',
                 url:'{{ route("get_district") }}',
                 data: formData,
                 success:function(data) {
                 $('#district_id').empty();
                    $.each(data, function(index, data){
                      $("#district_id").append('<option value="' + data.id + '">' + data.name_ru + '</option>');
                    });
                 }
              });
              $("#district_id option:nth(1)").prop("selected", "selected");
         
      }

</script>
    
@endsection