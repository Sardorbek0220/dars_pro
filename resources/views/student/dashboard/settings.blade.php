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
                                    <a href="#">{{__('Профиль ученика')}}</a>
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
                                <a href="{{ route('student.dashboard', app()->getLocale()) }}"><span class="lnr icon-home"></span>{{__('Главная')}}</a>
                            </li>
                            <li class="active">
                                <a href="{{ route('student.settings', ['language'=>app()->getLocale(), 'student'=>auth()->user()->id]) }}"><span class="lnr icon-settings"></span>{{__('Настройки')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('student.add_credit', app()->getLocale()) }}"><span class="lnr icon-credit-card"></span>{{__('Пополнение баланса')}}</a>
                            </li>
                            <li>
                                <a href="{{ route('student.statement', app()->getLocale()) }}"><span class="lnr icon-chart"></span>{{__('Заявки на обучение')}}
                                </a>
                            </li>
                        </ul><!-- ends: .dashboard_menu -->
                    </div><!-- ends: .col-md-12 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
        <div class="dashboard_contents p-15">
            <div class="container">
                <form action="{{ route('student.settings_store', ['language'=>app()->getLocale(), 'student'=>auth()->user()->id]) }}" class="setting_form" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="information_module">
                                <div class="information__set profile_images">
                                    <div class="information_wrapper">
                                        <div class="profile_image_area">
                                            <div>
                                                <img src="{{ asset('public/storage/'.$student->img_url) }}" width="100px" alt="Author">
                                                <div class="img_info">
                                                    <p class="bold">{{ $student->firstname }}</p>
                                                    <p class="subtitle">JPG или PNG 495x350 px</p>
                                                </div>
                                            </div>
                                            <label for="cover_photo" class="upload_btn">  
                                                <input type="file" id="cover_photo" name="img_url_new">
                                                <span class="btn btn-sm btn-primary" aria-hidden="true">{{__('Загрузить новое изображение')}}</span>
                                                <!-- <a href="" class="btn btn-sm btn-danger">Delete Image</a> -->
                                            </label>
                                        </div>
                                        <input type="text" hidden name="img_url_now" value="{{ $student->img_url }}">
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
                                                <input type="text" id="acname" name="surname" class="text_field" placeholder="Фамилия" value="{{ $student->surname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="usrname">{{__('Имя')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="text" id="usrname" name="firstname" class="text_field" placeholder="Имя" value="{{ $student->firstname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="website">{{__('Отчество')}}</label>
                                                <input type="text" id="website" class="text_field" name="secondname" placeholder="Отчество" value="{{ $student->secondname }}">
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
                                                        <option value="{{ $student->gender_id }}" selected>{{ $student->gender->name_ru }}</option>
                                                        @foreach($genders as $gender)
                                                        @if($gender->id != $student->gender_id)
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
                                                <input type="email" id="emailad" name="email" class="text_field" placeholder="Email address" value="{{ $student->email }}">
                                            </div>
                                        </div>  
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tel">{{__('Телефон')}}
                                                    <sup>*</sup>
                                                </label>
                                                <input type="text" id="tel" class="text_field" name="tel" placeholder="Телефон" value="{{ $student->tel }}">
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
                                                        <option value="{{ $student->city_id }}" selected>{{ $student->city->name_ru }}</option>
                                                        @foreach($cities as $city)
                                                        @if($city->id != $student->city_id)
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
                                                        <option value="{{ $student->district_id }}" selected>{{ $student->district->name_ru }}</option>
                                                         @foreach($districts as $district)
                                                        @if($district->id != $student->district_id)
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
                                                <textarea id="authbio" name="description" class="text_field" placeholder="Коротко о себе или своем аккаунте...">{{ $student->description }}</textarea>
                                            </div>
                                        </div>
                                    </div><!-- ends: .information_wrapper -->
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
                                            <input type="text" class="text_field" placeholder="ex: www.facebook.com/a" name="facebook" value="{{ $student->facebook }}">
                                        </div><!-- ends: .social__single -->
                                        <div class="">
                                            <i class="fa fa-paper-plane"> - </i><label> Telegram</label>
                                            <input type="text" class="text_field" placeholder="ex: www.telegram.org/a" name="telegram" value="{{ $student->telegram }}">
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