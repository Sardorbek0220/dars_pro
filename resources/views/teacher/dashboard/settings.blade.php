@extends('user.layout.index')

@section('content')

<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Настройки')}}</h2>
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
                            <li class="active">
                                <a href="{{ route('teacher.settings', ['language'=>app()->getLocale(), 'teacher'=>auth()->user()->id]) }}"><span class="lnr icon-settings"></span>{{__('Настройки')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('teacher.add_credit', app()->getLocale()) }}"><span class="lnr icon-credit-card"></span>{{__('Пополнение баланса')}}</a>
                            </li>
                            <li>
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
        <div class="dashboard_contents p-15">
            <div class="container">
                <form action="{{ route('teacher.settings_store', ['language'=>app()->getLocale(), 'teacher'=>auth()->user()->id]) }}" class="setting_form" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="information__set profile_images">
                                    <div class="information_wrapper">
                                        <div class="profile_image_area">
                                            <div>
                                                <img src="{{ asset('public/storage/'.$teacher->img_url) }}" width="100px" alt="Author profile area">
                                                <div class="img_info">
                                                    <p class="bold">{{ $teacher->firstname }}</p>
                                                    <p class="subtitle">JPG {{__('или')}} PNG 495x350 px</p>
                                                </div>
                                            </div>
                                            <label for="cover_photo" class="upload_btn">  
                                                <input type="file" id="cover_photo" name="img_url_new">
                                                <span class="btn btn-sm btn-primary" aria-hidden="true">{{__('Загрузить новое изображение')}}</span>
                                                <!-- <a href="" class="btn btn-sm btn-danger">Delete Image</a> -->
                                            </label>
                                        </div>
                                        <input hidden name="img_url_now" value="{{ $teacher->img_url }}">
                                    </div>
                                </div>
                            </div><!-- ends: .information_module -->
                        </div><!-- ends: .col-md-12 -->
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="toggle_title">
                                    <h4>{{__('Персональная информация')}}</h4>
                                </div>
                                <div class="information__set">
                                    <div class="information_wrapper form--fields row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="acname">{{__('Фамилия')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="text" id="acname" name="surname" class="text_field" placeholder="{{__('Фамилия')}}" value="{{ $teacher->surname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="usrname">{{__('Имя')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="text" id="usrname" name="firstname" class="text_field" placeholder="{{__('Имя')}}" value="{{ $teacher->firstname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="website">{{__('Отчество')}}</label>
                                                <input type="text" id="website" class="text_field" name="secondname" placeholder="{{__('Отчество')}}" value="{{ $teacher->secondname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="gender">{{__('Пол')}}
                                                    <sup>*</sup>
                                                </label>
                                                @if(auth()->user()->gender_id)
                                                <div class="select-wrap select-wrap2">
                                                    <select name="gender" id="gender" class="text_field">
                                                        <option value="{{ $teacher->gender_id }}" selected>{{ $teacher->gender->name_ru }}</option>
                                                        @foreach($genders as $gender)
                                                        @if($gender->id != $teacher->gender_id)
                                                        <option value="{{ $gender->id }}">{{ $gender->name_ru }}</option>
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                                @else
                                                <div class="select-wrap select-wrap2">
                                                    <select name="gender" id="gender" class="text_field">
                                                        @foreach($genders as $gender)
                                                        <option value="{{ $gender->id }}">{{ $gender->name_ru }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="emailad">Email Address
                                                    <sup>*</sup>
                                                </label>
                                                <input type="email" id="emailad" name="email" class="text_field" placeholder="Email address" value="{{ $teacher->email }}">
                                            </div>
                                        </div>  
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tel">{{__('Телефон')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="text" id="tel" class="text_field" name="tel" placeholder="Телефон" value="{{ $teacher->tel }}">
                                            </div>
                                        </div>                               
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="password">{{__('Пароль')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="password" id="password" name="password" class="text_field" placeholder="Enter Password">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="conpassword">{{__('Подтвердить Пароль')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="password" id="conpassword" class="text_field" name="password_confirmation" placeholder="re-enter password">
                                            </div>
                                        </div>
                                        @if(auth()->user()->city_id)
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city_id">{{__('Город')}}
                                                    <sup>*</sup>
                                                </label>
                                                <div class="select-wrap select-wrap2">
                                                    <select name="city_id" id="city_id" onchange="get_district()" class="text_field">
                                                        <option value="{{ $teacher->city_id }}" selected>{{ $teacher->city->name_ru }}</option>
                                                        @foreach($cities as $city)
                                                        @if($city->id != $teacher->city_id)
                                                        <option value="{{ $city->id }}">{{ $city->name_ru }}</option>
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="district_id">{{__('Район')}}
                                                    <sup>*</sup>
                                                </label>
                                                <div class="select-wrap select-wrap2">
                                                    <select name="district_id" id="district_id" class="text_field">
                                                        <option value="{{ $teacher->district_id }}" selected>{{ $teacher->district->name_ru }}</option>
                                                         @foreach($districts as $district)
                                                        @if($district->id != $teacher->district_id)
                                                        <option value="{{ $district->id }}">{{ $district->name_ru }}</option>
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="city_id">{{__('Город')}}
                                                    <sup>*</sup>
                                                </label>
                                                <div class="select-wrap select-wrap2">
                                                    <select name="city_id" id="city_id" onchange="get_district()" class="text_field">
                                                        @foreach($cities as $city)
                                                        <option value="{{ $city->id }}">{{ $city->name_ru }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="district_id">{{__('Район')}}
                                                    <sup>*</sup>
                                                </label>
                                                <div class="select-wrap select-wrap2">
                                                    <select name="district_id" id="district_id" class="text_field">
                                                        <option value=""></option>
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-md-12">
                                            <div class="">
                                                <label for="authbio">{{__('Биография автора')}} <sup>*</sup></label>
                                                <textarea id="authbio" name="description" class="text_field" placeholder="Коротко о себе или своем аккаунте...">{{ $teacher->description }}</textarea>
                                            </div>
                                        </div>
                                    </div><!-- ends: .information_wrapper -->
                                </div><!-- ends: .information__set -->
                            </div><!-- ends: .information_module -->
                        </div><!-- ends: .col-md-12 -->
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="toggle_title">
                                    <h4>{{__('Карьера')}}</h4>
                                </div>
                                <div class="information__set">
                                    <div class="information_wrapper form--fields">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="first_name">{{__('Где работаете')}}
                                                        <sup>*</sup>
                                                    </label>
                                                    
                                                    <input type="text" id="first_name" name="place" class="text_field" placeholder="" value="{{ $teacher->place }}">
                                                  
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="who">{{__('Кем работаете')}}
                                                        <sup>*</sup>
                                                    </label>
                                                    <input type="text" id="who" name="who" class="text_field" placeholder="" value="{{ $teacher->who }}">
                                                    
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="email1">{{__('Дипломы и сертификаты')}}
                                                    </label>
                                                    <div class="form-group">
                                                        <div class="upload_wrapper">
                                                            <div class="upload-field">
                                                                <div class="custom_upload">
                                                                    <label for="thumbnail">
                                                                        <input type="file" id="thumbnail" name="img1_new" class="files">
                                                                        <span class="btn btn-primary btn--md"><i class="icon-cloud-upload"></i>{{__('Загрузить изображение')}}</span>
                                                                    </label>
                                                                </div><!-- ends: .custom_upload -->
                                                                <p> @if(auth()->user()->img1)<img src="{{ asset('public/storage/'.$teacher->img1) }}" width="50px" alt="your document">@else {{__('Загрузить изображение')}} @endif<span>(JPEG или PNG)</span></p>
                                                            </div>
                                                            <input hidden name="img1_now" value="{{ $teacher->img1 }}">
                                                        </div><!-- ends: .upload_wrapper -->
                                                    </div><!-- ends: .form-group -->
                                                    <!-- <div class="form-group">
                                                        <div class="upload_wrapper">
                                                            <div class="upload-field">
                                                                <div class="custom_upload">
                                                                    <label for="thumbnail">
                                                                        <input type="file" id="thumbnail" name="img2_new" class="files">
                                                                        <span class="btn btn-primary btn--md"><i class="icon-cloud-upload"></i>Загрузить изображение</span>
                                                                    </label>
                                                                </div>
                                                                <p> @if(auth()->user()->img2)<img src="{{ asset('public/storage/'.$teacher->img2) }}" width="50px" alt="your document">@elseЗагрузить изображение@endif<span>(JPEG или PNG)</span></p>
                                                                <input hidden name="img2_now" value="{{ $teacher->img2 }}">
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                    <!-- <div class="form-group">
                                                        <div class="upload_wrapper">
                                                            <div class="upload-field">
                                                                <div class="custom_upload">
                                                                    <label for="thumbnail">
                                                                        <input type="file" id="thumbnail" name="img3_new" class="files">
                                                                        <span class="btn btn-primary btn--md"><i class="icon-cloud-upload"></i>Загрузить изображение</span>
                                                                    </label>
                                                                </div>
                                                                <p> @if(auth()->user()->img3)<img src="{{ asset('public/storage/'.$teacher->img3) }}" width="50px" alt="your document">@elseЗагрузить изображение@endif<span>(JPEG или PNG)</span></p>
                                                                <input hidden name="img3_now" value="{{ $teacher->img3 }}">
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                        </div><!-- ends: .row -->
                                    </div>
                                </div><!-- ends: .information__set -->
                            </div><!-- ends: .information_module -->
                        </div><!-- ends: .col-md-12 -->
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="toggle_title">
                                    <h4>{{__('Уведомления')}}</h4>
                                </div>
                                <div class="information__set mail_setting">
                                    <div class="information_wrapper">
                                        <div class="custom_checkbox">
                                            <label class="toggle-switch">
                                                <input type="checkbox" checked>
                                                <span class="slider round"></span>
                                                <span class="radio_title">{{__('Уведомления об оценках')}}</span>
                                            </label>
                                        </div><!-- ends: .custom-checkbox -->
                                        <div class="custom_checkbox">
                                            <label class="toggle-switch">
                                                <input type="checkbox" checked>
                                                <span class="slider round"></span>
                                                <span class="radio_title">{{__('Уведомления о заявках')}}</span>
                                            </label>
                                        </div><!-- ends: .custom-checkbox -->
                                        <div class="custom_checkbox">
                                            <label class="toggle-switch">
                                                <input type="checkbox">
                                                <span class="slider round"></span>
                                                <span class="radio_title">{{__('Уведомления службы поддержки')}}</span>
                                            </label>
                                        </div><!-- ends: .custom-checkbox -->
                                        <div class="custom_checkbox">
                                            <label class="toggle-switch">
                                                <input type="checkbox">
                                                <span class="slider round"></span>
                                                <span class="radio_title">{{__('Уведомления о новостях')}}</span>
                                            </label>
                                        </div><!-- ends: .custom-checkbox -->
                                    </div><!-- ends: .information_wrapper -->
                                </div><!-- ends: .information_module -->
                            </div><!-- ends: .information_module -->
                        </div><!-- ends: .col-md-12 -->
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="toggle_title">
                                    <h4>{{__('Профили в социальных сетях')}}</h4>
                                </div>
                                <div class="information__set social_profile">
                                    <div class="information_wrapper">
                                        <div class="">
                                            <i class="fa fa-facebook"> - </i><label> Facebook</label>
                                            <input type="text" class="text_field" placeholder="ex: www.facebook.com/a" name="facebook" value="{{ $teacher->facebook }}">
                                        </div><!-- ends: .social__single -->
                                        <div class="">
                                            <i class="fa fa-paper-plane"> - </i><label> Telegram</label>
                                            <input type="text" class="text_field" placeholder="ex: www.telegram.org/a" name="telegram" value="{{ $teacher->telegram }}">
                                        </div><!-- ends: .social__single -->
                                    </div><!-- ends: .information_wrapper -->
                                </div><!-- ends: .social_profile -->
                            </div><!-- ends: .information_module -->
                        </div><!-- ends: .col-md-6 -->
                        <div class="col-md-12">
                            <div class="dashboard_setting_btn">
                                <button type="submit" class="btn btn--md btn-primary">{{__('Сохранить')}}</button>
                                <button type="reset" class="btn btn-md btn-danger">{{__('Отмена')}}</button>
                            </div>
                        </div><!-- ends: .col-md-12 -->
                    </div><!-- ends: .row -->
                </form><!-- end /form -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->

    <script>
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
                 url:'{{ route("get_district", app()->getLocale()) }}',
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