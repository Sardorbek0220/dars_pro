@extends('user.layout.index')

@section('content')

<style>
    .custom_dropdown:before{
        content: none;
    }
</style>

 <section class="hero-area2 hero-area3 bgimage">
        <div class="bg_image_holder">
            <img src="img/hero-image01.png" alt="background-image">
        </div>
        <div class="hero-content content_above">
            <div class="content-wrapper">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="hero__content__title">
                                <h1>{{__('Результаты по вашему запросу')}}</h1>
                            </div><!-- end .hero__btn-area-->
                        </div><!-- end .col-md-12 -->
                    </div>
                </div>
            </div><!-- end .contact_wrapper -->
        </div><!-- end hero-content -->
    </section><!-- ends: .hero-area -->

    <div class="filter-area product-filter-area">
        <div class="container">
            <div class="pb-lg-5 align-items-center row">
                    <div class="col-md-3 text-center"><label for=""><strong>{{__('Cортировать по')}}</strong></label></div>
                    <div class="col-md-3">
                        <a class="btn btn-outline-info btn--bordered btn-lg" href="#" onclick="get_search_by_popular()" style="width:100%;">{{__('Популярный')}} <i class="fa fa-angle-down"></i></a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" onclick="get_search_by_recommend()" class="btn btn-outline-info btn--bordered btn-lg" style="width:100%;">{{__('Рекомендуемые')}} <i class="fa fa-angle-down"></i></a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" onclick="get_search_by_new()" class="btn btn-outline-info btn--bordered btn-lg" style="width:100%;">{{__('Новый')}} <i class="fa fa-angle-down"></i></a>
                    </div>
            </div>
        </div>
    </div>

    <section class="product-grid p-bottom-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4 col-md-12 order-lg-0 order-md-1 order-sm-1 order-1">
                    <aside class="sidebar product--sidebar">
                    <form action="#">
                        <div class="sidebar-card card--filter">
                            <a class="card-title" href="#collapse2" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse2">
                                <h5>{{__('Виды обучения')}}
                                    <span class="icon-arrow-down"></span>
                                </h5>
                            </a>
                            <div class="collapsible-content collapse show" id="collapse2" style="">
                                <ul class="card-content">
                                    @foreach($teach_types as $teach_type)
                                    <li>
                                        <div class="custom-control custom-checkbox">
                                          <input type="checkbox" id="teach{{$teach_type->id}}" name="teach" class="checked_teach custom-control-input" value="{{$teach_type->id}}">
                                          <label class="custom-control-label" for="teach{{$teach_type->id}}">
                                            @if(app()->getLocale()=='ru')
                                            {{$teach_type->name_ru}}
                                            @else
                                            {{$teach_type->name_uz}}
                                            @endif
                                          </label>
                                      </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="sidebar-card card--filter">
                            <a class="card-title" href="#collapse21" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapse21">
                                <h5>{{__('Категории')}}
                                    <span class="icon-arrow-down"></span>
                                </h5>
                            </a>
                            <div class="collapsible-content collapse show" id="collapse21" style="">
                                <ul class="card-content category_place" style="display: none;">                                    
                                    
                                </ul>
                            </div>
                        </div>
                        
                        <!-- <label for="category" id="cate_head" style="display: none;">{{__('Категории')}}</label><br>
                        <div class="category_place">
                          
                        </div> -->
                        
                          <!-- <label for="">{{__('Регионы')}}</label><br>
                          <select class="filter__option mr-lg-5 mb-4" name="city_id" id="city_id" onchange="get_district()">
                            @foreach($cities as $city)
                            <option value="{{$city->id}}">
                                @if(app()->getLocale()=='ru')
                                {{$city->name_ru}}
                                @else
                                {{$city->name_uz}}
                                @endif
                            </option>
                            @endforeach
                          </select> -->
                          
                          
                        <!-- <div class="sidebar-card card--category">
                            <a class="card-title collapsed" href="#collapse1" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapse1">
                                <h5>{{__('Регионы')}}
                                    <span class="icon-arrow-down"></span>
                                </h5>
                            </a>
                            <div class="collapsible-content collapse" id="collapse1" style="">
                                <ul class="card-content">
                                    @foreach($cities as $city)
                                    <li>
                                        <a onclick="get_district({{$city->id}})" style="cursor: pointer;">
                                            @if(app()->getLocale()=='ru')
                                            {{$city->name_ru}}
                                            @else
                                            {{$city->name_uz}}
                                            @endif
                                            <input type="text" name="city_id" id="city_id" hidden value="{{$city->id}}">

                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div> -->

                        <div class="sidebar-card card--filter">
                            <select class="sidebar-card card--category text-dark" style="height: 60px; font-weight: 500;line-height: 1.2;font-family: sans-serif;font-size: 18px;" name="city_id" id="city_id" onchange="get_district()">
                                @foreach($cities as $city)

      <!-- =================================================================================================================== -->
                                <option value="{{$city->id}}" @if($city->id == $city_id) selected @endif>
                                    @if(app()->getLocale()=='ru')
                                    {{$city->name_ru}}
                                    @else
                                    {{$city->name_uz}}
                                    @endif
                                </option>
                                @endforeach 
                            </select>
                        </div>

                        <div class="sidebar-card card--filter">
                            <input type="text" id="dis_id" hidden value="{{$district_id}}">
                            <select class="sidebar-card card--category text-dark" style="height: 60px; font-weight: 500;line-height: 1.2;font-family: sans-serif;font-size: 18px;" name="district_id" id="district_id" onchange="get_with_dis()">
                                @foreach($districts as $district)
                                <option value="{{$district->id}}">
                                    @if(app()->getLocale()=='ru')
                                    {{$district->name_ru}}
                                    @else
                                    {{$district->name_uz}}
                                    @endif
                                </option>
      <!-- ======================================================================================================================= -->

                                @endforeach
                            </select>
                        </div>
    
                          <!-- <label for="">{{__('Района')}}</label><br>
                          <select class="filter__option mr-lg-5" name="district_id" id="district_id" onchange="get_with_dis()">
                            @foreach($districts as $district)
                            <option value="{{$district->id}}">
                                @if(app()->getLocale()=='ru')
                                {{$district->name_ru}}
                                @else
                                {{$district->name_uz}}
                                @endif
                            </option>
                            @endforeach
                          </select> -->

                          <!-- <div class="sidebar-card card--category">
                            <a class="card-title collapsed" href="#collapse12" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapse12">
                                <h5>{{__('Районы')}}
                                    <span class="icon-arrow-down"></span>
                                </h5>
                            </a>
                            <div class="collapsible-content collapse" id="collapse12" style="">
                                <ul class="card-content" id="all_dis">
                                    @foreach($districts as $district)
                                    <li>
                                        <a onclick="get_with_dis({{$district->id}})" style="cursor: pointer;">
                                            @if(app()->getLocale()=='ru')
                                            {{$district->name_ru}}
                                            @else
                                            {{$district->name_uz}}
                                            @endif
                                            <input type="text" name="district_id" id="district_id" hidden value="{{$district->id}}">
                                        </a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div> -->
                        </form>
                    </aside>    
                </div>
                <div class="col-xl-9 col-lg-8 col-md-12 order-lg-1 order-md-0 order-sm-0 order-0 product-list">
            <div class="row" id="courses_search">
                @foreach($courses as $popular)
                <div class="col-lg-4 col-md-6 div">
                    <div class="product-single latest-single" style="border-radius: 12px;">
                        <div class="product-excerpt">
                            <div class="author__avatar d-inline-block blog_aut">
                                <img src="{{ asset('public/storage/'.$popular->img_url) }}" width="30px" alt="user avatar" class="rounded-circle">
                            </div>
                            <div class="d-inline-block info_aut">
                                <p class="nam_aut">{{ $popular->surname }} {{ $popular->firstname }} {{ $popular->secondname }}</p>
                                @if(app()->getLocale()=='ru')
                                <p class="cat_aut">{{$popular->description_ru}}</p>
                                @else
                                <p class="cat_aut">{{$popular->description_uz}}</p>
                                @endif
                            </div>
                            <ul class="product-facts mt-0">
                                <li class="product_cat ml-0">
                                    <a href="{{route('author', ['language'=>app()->getLocale(), 'id'=>$popular->user_id])}}">
                                    @if(app()->getLocale()=='ru')
                                        {{$popular->title_ru}}
                                    @else
                                        {{$popular->title_uz}}
                                    @endif
                                    </a>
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
                            <hr class="mt-0 mb-0">
                           <div class="view_m">
                               <p class="d-inline-block">
                                   @if(app()->getLocale()=='ru')
                                        {{$popular->title_ru}}
                                    @else
                                        {{$popular->title_uz}}
                                    @endif
                               </p>
                               <span class="d-inline-block float-right icon-eye mt-2"> 341</span>
                           </div>
                        </div>
                        <div>
                            <figure>
                                <!-- <img src="img/123312.jpg" alt="" class="img-fluid" style="border-radius:0 0 12px 12px;"> -->
                                @if($popular->course_img)
                                <img src="{{ asset('public/storage/'.$popular->course_img) }}" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid">
                                @else
                                <img src="{{ asset('public/img/no_image.jpg') }}" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid">
                                @endif
                            </figure>
                        </div>
                    </div><!-- Ends: .product-single -->
                </div><!-- ends: .col-md-6 --> 
                @endforeach                           
            </div>
            </div>
            <ul class="pagination" id="paginate">
              <li class="page-item" id="previous-page"><a class="page-link" href="javascript:void(0)" aria-label=Previous><span aria-hidden=true>&laquo;</span></a></li>
            </ul>
            <!-- <div id="pagination-co">
                
            </div> -->
          </div>
        </div>
    </section><!-- ends: .product-grid -->
   
<input id="lan" hidden value="{{ app()->getLocale() }}">
    <script src="{{ asset('public/vendor_assets/js/jquery/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('public/vendor_assets/js/jquery/uikit.min.js') }}"></script>
    <script>
      //   function get_category(){
      // $.ajaxSetup({
      //     headers: {
      //          'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
      //         }
      //     });
      //     let formData = {
      //         id: $('#teach_type_id').val(),
      //     };

      //     let lang = $("#lan").val();

      //     let teach_type_id = $('#teach_type_id').val();

      //     $.ajax({
      //        type:'get',
      //        url:'{{ route("get_category", app()->getLocale()) }}',
      //        data: formData,
      //        success:function(data) {

      //        $('#category_id').empty();

      //           $.each(data, function(index, data){
      //               let name;
      //               if (lang == 'ru') {
      //                   name = data.name_ru;
      //               }else{
      //                   name = data.name_uz;
      //               }
      //             $("#category_id").append('<option value="' + data.id + '">' + name + '</option>');
      //           });

      //           let fata = {
      //                 teach_id: $('#teach_type_id').val(),
      //                 cate_id: $('#category_id').val(),
      //                 city_id: $('#city_id').val(),
      //                 district_id: $('#district_id').val(),
      //             };

      //           $.ajax({
      //            type:'get',
      //            url:'{{ route("get_search_courses", app()->getLocale()) }}',
      //            data: fata,
      //            success:function(data) {
      //               console.log(data)
      //            $('#courses_search').empty();
      //            // console.log(data);
      //               $.each(data, function(index, data){
      //                   let img;
      //                   if (data.img_url) {
      //                       img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //                   }else {
      //                       img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   let course_img;
      //                   if (data.course_img) {
      //                       course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //                   }else {
      //                       course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   // console.log(course_img);
      //                   let title;
      //                   let desc;
      //                   if (lang == 'ru') {
      //                       title = data.title_ru;
      //                       desc = data.description_ru;
      //                   }else{
      //                       title = data.title_uz;
      //                       desc = data.description_uz;
      //                   }
      //                 $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //               });
      //               pagination();

      //            }
      //           });

      //        }
      //     });
      //     $("#category_id option:nth(1)").prop("selected", true);
           
      // }

      // function get_with_cate(){
      //   let fata = {
      //                 teach_id: $('#teach_type_id').val(),
      //                 cate_id: $('#category_id').val(),
      //                 city_id: $('#city_id').val(),
      //                 district_id: $('#district_id').val(),
      //             };
      //   let lang = $("#lan").val();

      //   $.ajax({
      //    type:'get',
      //    url:'{{ route("get_search_courses", app()->getLocale()) }}',
      //    data: fata,
      //    success:function(data) {
      //       console.log(data)
      //    $('#courses_search').empty();
      //    // console.log(data);
      //       $.each(data, function(index, data){
      //           let img;
      //           if (data.img_url) {
      //               img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //           }else {
      //               img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //           }
      //           let course_img;
      //           if (data.course_img) {
      //               course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //           }else {
      //               course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //           }
      //           // console.log(course_img);
      //           let title;
      //           let desc;
      //           if (lang == 'ru') {
      //               title = data.title_ru;
      //               desc = data.description_ru;
      //           }else{
      //               title = data.title_uz;
      //               desc = data.description_uz;
      //           }
      //         $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //       });
      //       pagination();
            
      //    }
      // });
      // }

      // function get_district(){
      //     $.ajaxSetup({
      //         headers: {
      //              'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
      //             }
      //         });
      //         let formData = {
      //             id: $('#city_id').val(),
      //         };
      //         let lang = $("#lan").val();

      //         $.ajax({
      //            type:'get',
      //            url:'{{ route("get_district", app()->getLocale()) }}',
      //            data: formData,
      //            success:function(data) {
      //            $('#district_id').empty();
      //               $.each(data, function(index, data){
      //               let name;
      //               if (lang == 'ru') {
      //                   name = data.name_ru;
      //               }else{
      //                   name = data.name_uz;
      //               }
      //                 $("#district_id").append('<option value="' + data.id + '">' + name + '</option>');
      //               });

      //               let fata = {
      //                 teach_id: $('#teach_type_id').val(),
      //                 cate_id: $('#category_id').val(),
      //                 city_id: $('#city_id').val(),
      //                 district_id: $('#district_id').val(),
      //               };

      //               $.ajax({
      //                type:'get',
      //                url:'{{ route("get_search_courses", app()->getLocale()) }}',
      //                data: fata,
      //                success:function(data) {
      //                   console.log(data);
      //                $('#courses_search').empty();
      //                $.each(data, function(index, data){
      //                   let img;
      //                   if (data.img_url) {
      //                       img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //                   }else {
      //                       img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   let course_img;
      //                   if (data.course_img) {
      //                       course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //                   }else {
      //                       course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   // console.log(course_img);
      //                   let title;
      //                   let desc;
      //                   if (lang == 'ru') {
      //                       title = data.title_ru;
      //                       desc = data.description_ru;
      //                   }else{
      //                       title = data.title_uz;
      //                       desc = data.description_uz;
      //                   }
      //                 $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //               });
      //                  pagination(); 
      //                }
      //             });

      //            }
      //         });
      //         $("#district_id option:first-child").attr('selected','selected');
      // }

    // function get_with_dis(){

    //     let fata = {
    //                   teach_id: $('#teach_type_id').val(),
    //                   cate_id: $('#category_id').val(),
    //                   city_id: $('#city_id').val(),
    //                   district_id: $('#district_id').val(),
    //               };
    //     let lang = $("#lan").val();

    //     $.ajax({
    //      type:'get',
    //      url:'{{ route("get_search_courses", app()->getLocale()) }}',
    //      data: fata,
    //      success:function(data) {
    //         console.log(data)
    //      $('#courses_search').empty();
    //      // console.log(data);
    //         $.each(data, function(index, data){
    //                     let img;
    //                     if (data.img_url) {
    //                         img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
    //                     }else {
    //                         img = "http://127.0.0.1:8000/public/img/no_image.jpg";
    //                     }
    //                     let course_img;
    //                     if (data.course_img) {
    //                         course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
    //                     }else {
    //                         course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
    //                     }
    //                     // console.log(course_img);
    //                     let title;
    //                     let desc;
    //                     if (lang == 'ru') {
    //                         title = data.title_ru;
    //                         desc = data.description_ru;
    //                     }else{
    //                         title = data.title_uz;
    //                         desc = data.description_uz;
    //                     }
    //                   $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
    //                 });
    //                 pagination();
    //      }
    //   });
    //   }

      // function get_search_by_new(){
      //   let lang = $("#lan").val();

      //   $.ajax({
      //    type:'get',
      //    url:'{{ route("get_search_by_new", app()->getLocale()) }}',
      //    success:function(data) {
      //       console.log(data)
      //    $('#courses_search').empty();
      //    // console.log(data);
      //       $.each(data, function(index, data){
      //                   let img;
      //                   if (data.img_url) {
      //                       img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //                   }else {
      //                       img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   let course_img;
      //                   if (data.course_img) {
      //                       course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //                   }else {
      //                       course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   // console.log(course_img);
      //                   let title;
      //                   let desc;
      //                   if (lang == 'ru') {
      //                       title = data.title_ru;
      //                       desc = data.description_ru;
      //                   }else{
      //                       title = data.title_uz;
      //                       desc = data.description_uz;
      //                   }
      //                 $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //               });
      //       pagination();
      //    }
      // });
      // }
      
      // function get_search_by_popular(){
      //   let lang = $("#lan").val();

      //   $.ajax({
      //    type:'get',
      //    url:'{{ route("get_search_by_popular", app()->getLocale()) }}',
      //    success:function(data) {
      //       console.log(data)
      //    $('#courses_search').empty();
      //    // console.log(data);
      //       $.each(data, function(index, data){
      //                   let img;
      //                   if (data.img_url) {
      //                       img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //                   }else {
      //                       img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   let course_img;
      //                   if (data.course_img) {
      //                       course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //                   }else {
      //                       course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   // console.log(course_img);
      //                   let title;
      //                   let desc;
      //                   if (lang == 'ru') {
      //                       title = data.title_ru;
      //                       desc = data.description_ru;
      //                   }else{
      //                       title = data.title_uz;
      //                       desc = data.description_uz;
      //                   }
      //                 $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //               });
      //       pagination();
      //    }
      // });
      // }

      // function get_search_by_recommend(){
      //   let lang = $("#lan").val();

      //   $.ajax({
      //    type:'get',
      //    url:'{{ route("get_search_by_recommend", app()->getLocale()) }}',
      //    success:function(data) {
      //    $('#courses_search').empty();
      //    // console.log(data);
      //       $.each(data, function(index, data){
      //                   let img;
      //                   if (data.img_url) {
      //                       img = "http://127.0.0.1:8000/storage/"+data.img_url+"";
      //                   }else {
      //                       img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   let course_img;
      //                   if (data.course_img) {
      //                       course_img = "http://127.0.0.1:8000/storage/"+data.course_img+"";
      //                   }else {
      //                       course_img = "http://127.0.0.1:8000/public/img/no_image.jpg";
      //                   }
      //                   // console.log(course_img);
      //                   let title;
      //                   let desc;
      //                   if (lang == 'ru') {
      //                       title = data.title_ru;
      //                       desc = data.description_ru;
      //                   }else{
      //                       title = data.title_uz;
      //                       desc = data.description_uz;
      //                   }
      //                 $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://127.0.0.1:8000/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
      //               });
      //       pagination();
      //    }
      // });
      // }
      

      
function pagination(){
    'use strict';   
    var numberOfItems = $('#courses_search .div').length; 
    var limitPerPage = 12; 
    if (numberOfItems > limitPerPage) {
    $('#courses_search .div:gt(' + (limitPerPage - 1) + ')').hide(); 
    var totalPages = Math.ceil(numberOfItems / limitPerPage); 
    $("#paginate").append("<li class='current-page active page-item'><a class='page-link' href='javascript:void(0)'>" + 1 + "</a></li>");
    for (var i = 2; i <= totalPages; i++) {
      $("#paginate").append("<li class='current-page page-item'><a class='page-link' href='javascript:void(0)'>" + i + "</a></li>");
    }
    $("#paginate").append("<li id='next-page' class='page-item'><a class='page-link' href='javascript:void(0)' aria-label=Next><span aria-hidden=true>&raquo;</span></a></li>");
    $("#paginate li.current-page").on("click", function() {
      if ($(this).hasClass('active')) {
        return false; 
      } else {
        var currentPage = $(this).index();
        $("#paginate li").removeClass('active');
        $(this).addClass('active'); 
        $("#courses_search .div").hide();
        var grandTotal = limitPerPage * currentPage; 
        for (var i = grandTotal - limitPerPage; i < grandTotal; i++) {
          $("#courses_search .div:eq(" + i + ")").show(); 
        }
      }
    });
    $("#next-page").on("click", function() {
      var currentPage = $("#paginate li.active").index(); 
      // console.log(currentPage);
      if (currentPage === totalPages) {
        return false; 
      } else {
        currentPage++; 
        $("#paginate li").removeClass('active');
        $("#courses_search .div").hide();
        var grandTotal = limitPerPage * currentPage;
        for (var i = grandTotal - limitPerPage; i < grandTotal; i++) {
          $("#courses_search .div:eq(" + i + ")").show();
        }
        $("#paginate li.current-page:eq(" + (currentPage - 1) + ")").addClass('active');
      }
    });
    $("#previous-page").on("click", function() {
      var currentPage = $("#paginate li.active").index(); 
      if (currentPage === 1) {
        return false; 
      } else {
        currentPage--;
        $("#paginate li").removeClass('active'); 
        $("#courses_search .div").hide();
        var grandTotal = limitPerPage * currentPage;  
        for (var i = grandTotal - limitPerPage; i < grandTotal; i++) {
          $("#courses_search .div:eq(" + i + ")").show(); 
        }
        $("#paginate li.current-page:eq(" + (currentPage - 1)+ ")").addClass('active'); 
      }
    });
    $("#paginate .page-item:nth-of-type(n+"+ (totalPages + 3) +")").remove();
    }else{
      $("#paginate").hide();
    }
    }


$('.checked_teach').change(function() {
if( $('.checked_teach:checked').length){
    var values = (function() {
        var a = [];
        $(".checked_teach:checked").each(function() {
            a.push(this.value);
        });
        return a;
    })();
 
              let formData = {
                  id: values,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
              };
              let lang = $("#lan").val();

              $.ajax({
                 type:'get',
                 url:'{{ route("get_category_teachers", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    // console.log(data);
                 $('.category_place').empty();
                 $("#cate_head").show();
                    // $.each(data, function(index, data){
                    //     let cat_name;
                    //     if (lang == 'ru') {
                    //         cat_name = data.name_ru;
                    //     }else{
                    //         cat_name = data.name_uz;
                    //     }
                    //   $(".category_place").append('<input type="checkbox" id="category[]" name="category" class="checked_category" value="'+data.id+'"><label for="category">&nbsp'+cat_name+'</label><br>');
                    // });

                    $(".category_place").show();
                    $.each(data, function(index, data){
                        let cat_name;
                        if (lang == 'ru') {
                            cat_name = data.name_ru;
                        }else{
                            cat_name = data.name_uz;
                        }
                      $(".category_place").append('<li><div class="custom-control custom-checkbox"><input type="checkbox" id="category'+data.id+'" name="category" class="checked_category custom-control-input" value="'+data.id+'"><label class="custom-control-label" for="category'+data.id+'">'+cat_name+'</label></div></li>');
                    });

                    // my teach courses

                    $.ajax({
                     type:'get',
                     url:'{{ route("get_search_results_teach", app()->getLocale()) }}',
                     data: formData,
                     success:function(data) {
                        $('#courses_search').empty();
                        $.each(data, function(index, data){
                            let img;
                            if (data.img_url) {
                                img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                            }else {
                                img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            let course_img;
                            if (data.course_img) {
                                course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                            }else {
                                course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            // console.log(course_img);
                            let title;
                            let desc;
                            if (lang == 'ru') {
                                title = data.title_ru;
                                desc = data.description_ru;
                            }else{
                                title = data.title_uz;
                                desc = data.description_uz;
                            }
                          $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                        });
                        pagination();
                     }
                    });

                    // end my teach courses

            // ------------------------ start ------------------------------

                    $('.checked_category').change(function() {
                        if( $('.checked_category:checked').length){
                            var categories = (function() {
                                var c = [];
                                $(".checked_category:checked").each(function() {
                                    c.push(this.value);
                                });
                                return c;
                            })();

                    let fata = {
                        id: categories,
                        city_id: $("#city_id").val(),
                        district_id: $("#district_id").val(),
                    };

                    $.ajax({
                     type:'get',
                     url:'{{ route("get_search_results_with_types", app()->getLocale()) }}',
                     data: fata,
                     success:function(data) {
                        $('#courses_search').empty();
                        $.each(data, function(index, data){
                            let img;
                            if (data.img_url) {
                                img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                            }else {
                                img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            let course_img;
                            if (data.course_img) {
                                course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                            }else {
                                course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            // console.log(course_img);
                            let title;
                            let desc;
                            if (lang == 'ru') {
                                title = data.title_ru;
                                desc = data.description_ru;
                            }else{
                                title = data.title_uz;
                                desc = data.description_uz;
                            }
                          $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                        });
                        pagination();
                     }
                    });
                    }
                    });

            // ------------------------ end ------------------------------

                 }
              });
            
}
});

function get_district(){

      let formData = {
          id: $('#city_id').val(),
      };

      // let formData = {
      //     id: id,
      // };
      let lang = $("#lan").val();

      $.ajax({
         type:'get',
         url:'{{ route("get_district", app()->getLocale()) }}',
         data: formData,
         success:function(data) {
         $('#district_id').empty();
         // $('#all_dis').empty();
            $.each(data, function(index, data){
            let name;
            if (lang == 'ru') {
                name = data.name_ru;
            }else{
                name = data.name_uz;
            }
// =========================================================================================================================
            
            if (data.id==$("#dis_id").val()) {
                $("#district_id").append('<option value="' + data.id + '" selected>' + name + '</option>');
            }else{
                $("#district_id").append('<option value="' + data.id + '">' + name + '</option>');
            }
// =========================================================================================================================
            
            // $("#all_dis").append('<li><a onclick="get_with_dis('+data.id+', '+id+')" style="cursor: pointer;">'+name+'<input type="text" name="district_id" id="district_id" hidden value="'+data.id+'"></a></li>');
           
            });


            if($(".checked_category").is(":checked") && $(".checked_teach").is(":checked")) {
                
                if( $('.checked_category:checked').length){
                    var categories = (function() {
                        var a = [];
                        $(".checked_category:checked").each(function() {
                            a.push(this.value);
                        });
                        return a;
                    })();
     
                    let formData = {
                          id: categories,
                          city_id: $('#city_id').val(),
                          district_id: $("#district_id").val(),
                    };

                    $.ajax({
                         type:'get',
                         url:'{{ route("get_search_results_with_types", app()->getLocale()) }}',
                         data: formData,
                         success:function(data) {
                            $('#courses_search').empty();
                            $.each(data, function(index, data){
                                let img;
                                if (data.img_url) {
                                    img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                                }else {
                                    img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                                }
                                let course_img;
                                if (data.course_img) {
                                    course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                                }else {
                                    course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                                }
                                // console.log(course_img);
                                let title;
                                let desc;
                                if (lang == 'ru') {
                                    title = data.title_ru;
                                    desc = data.description_ru;
                                }else{
                                    title = data.title_uz;
                                    desc = data.description_uz;
                                }
                              $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                            });
                            pagination();
                         }
                    });
                }

            }else if($(".checked_teach").is(":checked")) {
                if( $('.checked_teach:checked').length){
                var values = (function() {
                    var a = [];
                    $(".checked_teach:checked").each(function() {
                        a.push(this.value);
                    });
                    return a;
                })();
 
                let formData = {
                      id: values,
                      city_id: $('#city_id').val(),
                      district_id: $("#district_id").val(),
                };

                $.ajax({
                     type:'get',
                     url:'{{ route("get_search_results_teach", app()->getLocale()) }}',
                     data: formData,
                     success:function(data) {
                        $('#courses_search').empty();
                            $.each(data, function(index, data){
                                let img;
                                if (data.img_url) {
                                    img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                                }else {
                                    img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                                }
                                let course_img;
                                if (data.course_img) {
                                    course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                                }else {
                                    course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                                }
                                // console.log(course_img);
                                let title;
                                let desc;
                                if (lang == 'ru') {
                                    title = data.title_ru;
                                    desc = data.description_ru;
                                }else{
                                    title = data.title_uz;
                                    desc = data.description_uz;
                                }
                              $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                            });
                            pagination();
                     }
                });
                }
            }else {
                let formData = {
                      city_id: $('#city_id').val(),
                      district_id: $("#district_id").val(),
                };

                $.ajax({
                     type:'get',
                     url:'{{ route("get_search_district_without_check", app()->getLocale()) }}',
                     data: formData,
                     success:function(data) {
                        $('#courses_search').empty();
                        $.each(data, function(index, data){
                            let img;
                            if (data.img_url) {
                                img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                            }else {
                                img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            let course_img;
                            if (data.course_img) {
                                course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                            }else {
                                course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                            }
                            // console.log(course_img);
                            let title;
                            let desc;
                            if (lang == 'ru') {
                                title = data.title_ru;
                                desc = data.description_ru;
                            }else{
                                title = data.title_uz;
                                desc = data.description_uz;
                            }
                          $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                        });
                        pagination();
                     }
                });
            }
          }  
      });
      $("#district_id option:first-child").attr('selected','selected');
}

function get_with_dis(){
    let lang = $("#lan").val();
    if($(".checked_category").is(":checked") && $(".checked_teach").is(":checked")) {
                
        if( $('.checked_category:checked').length){
            var categories = (function() {
                var a = [];
                $(".checked_category:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: categories,
                  city_id: $('#city_id').val(),
                  district_id: $('#district_id').val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_results_with_types", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
        }

    }else if($(".checked_teach").is(":checked")){
            if( $('.checked_teach:checked').length){
            var values = (function() {
                var a = [];
                $(".checked_teach:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: values,
                  city_id: $('#city_id').val(),
                  district_id: $('#district_id').val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_results_teach", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
            }
    }else{
        let formData = {
              city_id: $('#city_id').val(),
              district_id: $('#district_id').val(),
        };

        $.ajax({
             type:'get',
             url:'{{ route("get_search_district_without_check", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                $('#courses_search').empty();
                $.each(data, function(index, data){
                    let img;
                    if (data.img_url) {
                        img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                    }else {
                        img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    let course_img;
                    if (data.course_img) {
                        course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                    }else {
                        course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    // console.log(course_img);
                    let title;
                    let desc;
                    if (lang == 'ru') {
                        title = data.title_ru;
                        desc = data.description_ru;
                    }else{
                        title = data.title_uz;
                        desc = data.description_uz;
                    }
                  $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                });
                pagination();
             }
        });
    }

}


function get_search_by_new(){
    let lang = $("#lan").val();
    if($(".checked_category").is(":checked") && $(".checked_teach").is(":checked")) {
                
        if( $('.checked_category:checked').length){
            var categories = (function() {
                var a = [];
                $(".checked_category:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: categories,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_with_types_bynew", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
        }

    }else if($(".checked_teach").is(":checked")){
            if( $('.checked_teach:checked').length){
            var values = (function() {
                var a = [];
                $(".checked_teach:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: values,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_teach_bynew", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
            }
    }else{
        let formData = {
              city_id: $("#city_id").val(),
              district_id: $("#district_id").val(),
        };

        $.ajax({
             type:'get',
             url:'{{ route("get_search_bynew_without_check", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                $('#courses_search').empty();
                $.each(data, function(index, data){
                    let img;
                    if (data.img_url) {
                        img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                    }else {
                        img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    let course_img;
                    if (data.course_img) {
                        course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                    }else {
                        course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    // console.log(course_img);
                    let title;
                    let desc;
                    if (lang == 'ru') {
                        title = data.title_ru;
                        desc = data.description_ru;
                    }else{
                        title = data.title_uz;
                        desc = data.description_uz;
                    }
                  $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                });
                pagination();
             }
        });
    }

}

function get_search_by_recommend(){
    let lang = $("#lan").val();
    if($(".checked_category").is(":checked") && $(".checked_teach").is(":checked")) {
                
        if( $('.checked_category:checked').length){
            var categories = (function() {
                var a = [];
                $(".checked_category:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: categories,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_with_types_byrecommend", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
        }

    }else if($(".checked_teach").is(":checked")){
            if( $('.checked_teach:checked').length){
            var values = (function() {
                var a = [];
                $(".checked_teach:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: values,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_teach_byrecommend", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
            }
    }else{
        let formData = {
              city_id: $("#city_id").val(),
              district_id: $("#district_id").val(),
        };

        $.ajax({
             type:'get',
             url:'{{ route("get_search_byrecommend_without_check", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                $('#courses_search').empty();
                $.each(data, function(index, data){
                    let img;
                    if (data.img_url) {
                        img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                    }else {
                        img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    let course_img;
                    if (data.course_img) {
                        course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                    }else {
                        course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    // console.log(course_img);
                    let title;
                    let desc;
                    if (lang == 'ru') {
                        title = data.title_ru;
                        desc = data.description_ru;
                    }else{
                        title = data.title_uz;
                        desc = data.description_uz;
                    }
                  $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                });
                pagination();
             }
        });
    }

}

function get_search_by_popular(){
    let lang = $("#lan").val();
    if($(".checked_category").is(":checked") && $(".checked_teach").is(":checked")) {
                
        if( $('.checked_category:checked').length){
            var categories = (function() {
                var a = [];
                $(".checked_category:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: categories,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_with_types_bypopular", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
        }

    }else if($(".checked_teach").is(":checked")){
            if( $('.checked_teach:checked').length){
            var values = (function() {
                var a = [];
                $(".checked_teach:checked").each(function() {
                    a.push(this.value);
                });
                return a;
            })();

            let formData = {
                  id: values,
                  city_id: $("#city_id").val(),
                  district_id: $("#district_id").val(),
            };

            $.ajax({
                 type:'get',
                 url:'{{ route("get_search_teach_bypopular", app()->getLocale()) }}',
                 data: formData,
                 success:function(data) {
                    $('#courses_search').empty();
                    $.each(data, function(index, data){
                        let img;
                        if (data.img_url) {
                            img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                        }else {
                            img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        let course_img;
                        if (data.course_img) {
                            course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                        }else {
                            course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                        }
                        // console.log(course_img);
                        let title;
                        let desc;
                        if (lang == 'ru') {
                            title = data.title_ru;
                            desc = data.description_ru;
                        }else{
                            title = data.title_uz;
                            desc = data.description_uz;
                        }
                      $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                    });
                    pagination();
                 }
            });
            }
    }else{
        let formData = {
              city_id: $("#city_id").val(),
              district_id: $("#district_id").val(),
        };

        $.ajax({
             type:'get',
             url:'{{ route("get_search_bypopular_without_check", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                $('#courses_search').empty();
                $.each(data, function(index, data){
                    let img;
                    if (data.img_url) {
                        img = "http://dars.shop-uz.uz/public/storage/"+data.img_url+"";
                    }else {
                        img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    let course_img;
                    if (data.course_img) {
                        course_img = "http://dars.shop-uz.uz/public/storage/"+data.course_img+"";
                    }else {
                        course_img = "http://dars.shop-uz.uz/public/img/no_image.jpg";
                    }
                    // console.log(course_img);
                    let title;
                    let desc;
                    if (lang == 'ru') {
                        title = data.title_ru;
                        desc = data.description_ru;
                    }else{
                        title = data.title_uz;
                        desc = data.description_uz;
                    }
                  $("#courses_search").append('<div class="col-lg-4 col-md-6 div"><div class="product-single latest-single" style="border-radius: 12px;"><div class="product-excerpt"><div class="author__avatar d-inline-block blog_aut"><img src="'+img+'" width="30px" alt="user avatar" class="rounded-circle"></div><div class="d-inline-block info_aut"><p class="nam_aut">'+data.surname+' '+data.firstname+' '+data.secondname+'</p><p class="cat_aut">'+desc+'</p></div><ul class="product-facts mt-0"><li class="product_cat ml-0"><a href="http://dars.shop-uz.uz/'+lang+'/author_course/'+data.course_id+'">'+title+'</a></li><li class="product-rating"><ul class="list-unstyled"><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_active"></span></li><li><span class="rate_disabled"></span></li></ul></li></ul><hr class="mt-0 mb-0"><div class="view_m"><p class="d-inline-block">'+title+'</p><span class="d-inline-block float-right icon-eye mt-2"> 341</span></div></div><div><figure><img src="'+course_img+'" style="width: 255px;height: 180px;border-radius:0 0 12px 12px;" alt="" class="img-fluid"></figure></div></div></div>');
                });
                pagination();
             }
        });
    }
}

document.addEventListener("DOMContentLoaded", function(event) { 
  // get_category();
  get_district();
  // get_with_dis();
  pagination();
});

    </script>

@endsection