@extends('user.layout.index')

@section('content')

 <section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Новый курс')}}</h2>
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
                            <li class="active">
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
                <div class="row">
                    <div class="col-lg-12 col-sm-12">
                        <form action="{{ route('teacher.new_course_store', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="upload_modules">
                                <div class="modules__title">
                                    <h4>{{__('Название и описание курса')}}</h4>
                                </div><!-- ends: .module_title -->
                                <div class="modules__content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="product_name">Название курса (РУ)</label>
                                                <input type="text" id="product_name" name="title_ru" class="text_field" placeholder="Название курса" value="{{old('title_ru')}}">
                                                <span class="text-danger">@error('title_ru'){{$message}}@enderror</span>
                                            </div>
                                        </div><!-- ends: .col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="product_name">Kurs nomi (UZ)</label>
                                                <input type="text" id="product_name" name="title_uz" class="text_field" placeholder="Kurs nomi" value="{{old('title_uz')}}">
                                                <span class="text-danger">@error('title_uz'){{$message}}@enderror</span>
                                            </div>
                                        </div><!-- ends: .col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category">{{__('Тип обучение')}}</label>
                                                <div class="select-wrap select-wrap2">
                                                    <select name="teach_type_id" id="teach_type_id" onchange="get_category()" class="text_field">
                                                    	@foreach($teach_types as $teach_type)
                                                        <option value="{{ $teach_type->id }}">{{ $teach_type->name_ru }}</option>
                                                        @endforeach
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                </div>
                                            </div>
                                        </div><!-- end: .col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="category_id">{{__('Категория')}}</label>
                                                <div class="select-wrap select-wrap2">
                                                    <select id="category_id" name="category_id" onchange="get_sub_category(id)" class="text_field">
                                                        <option value=""></option>
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                    <span class="text-danger">@error('category_id'){{$message}}@enderror</span>
                                                </div>
                                            </div>
                                        </div><!-- end: .col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="sub_category_id">{{__('Под Категория')}}</label>
                                                <div class="select-wrap select-wrap2">
                                                    <select id="sub_category_id" name="sub_category_id" class="text_field">
                                                        <option value=""></option>
                                                    </select>
                                                    <span class="lnr icon-arrow-down"></span>
                                                    <span class="text-danger">@error('sub_category_id'){{$message}}@enderror</span>
                                                </div>
                                            </div>
                                        </div><!-- end: .col-md-6 -->
                                        <div class="col-md-12">
                                            <div class="m-bottom-20 no-margin">
                                                <p class="label">Описание курса (РУ)</p>
                                                <textarea name="description_ru" id="description_ru" class="text_field" placeholder="Коротко о Курсе...">{{old('description_ru')}}</textarea>
                                                <span class="text-danger">@error('description_ru'){{$message}}@enderror</span>
                                            </div>
                                        </div><!-- ends: .col-md-12 -->
                                        <div class="col-md-12">
                                            <div class="m-bottom-20 no-margin">
                                                <p class="label">Kurs uchun ma'lumot (UZ)</p>
                                                <textarea name="description_uz" id="description_uz" class="text_field" placeholder="Kurs uchun ma'lumot...">{{old('description_uz')}}</textarea>
                                                <span class="text-danger">@error('description_uz'){{$message}}@enderror</span>
                                            </div>
                                        </div><!-- ends: .col-md-12 -->
                                    </div>
                                </div><!-- ends: .modules__content -->
                            </div><!-- ends: .upload_modules -->
                            <div class="upload_modules module--upload">
                                <div class="modules__title">
                                    <h4>{{__('Загрузить изображение')}}</h4>
                                </div><!-- ends: .module_title -->
                                <div class="modules__content">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12">
                                            <div class="form-group">
                                                <div class="upload_wrapper">
                                                    <div class="upload-field">
                                                        <div class="custom_upload">
                                                            <label for="thumbnail">
                                                                <input type="file" id="thumbnail" name="img_url" class="files">
                                                                <span class="btn btn-primary btn--md"><i class="icon-cloud-upload"></i>{{__('Загрузить новое изображение')}}</span>
                                                            </label>
                                                        </div><!-- ends: .custom_upload -->
                                                        <p>{{__('Изображение')}}
                                                            <span>(JPEG {{__('или')}} PNG 360x230px)</span>
                                                        </p>
                                                    </div>
                                                </div><!-- ends: .upload_wrapper -->
                                            </div><!-- ends: .form-group -->
                                        </div><!-- ends:.col-md-6 -->
                                    </div><!-- ends: .row -->
                                </div><!-- ends .module_content -->
                            </div><!-- ends: .upload_modules -->
                            <div class="upload_modules">
                                <div class="modules__title">
                                    <h4>{{__('Другая информация')}}</h4>
                                </div><!-- ends: .module_title -->
                                <div class="modules__content">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="select-multiple">
                                                    <label>{{__('Дни недели')}}</label>
                                                    <select class="select2_tagged form-control" name="states[]">
                                                        <option value="Понедельник">{{__('Понедельник')}}</option>
                                                        <option value="Вторник">{{__('Вторник')}}</option>
                                                        <option value="Среда">{{__('Среда')}}</option>
                                                        <option value="Четверг">{{__('Четверг')}}</option>
                                                        <option value="Пятница">{{__('Пятница')}}</option>
                                                        <option value="Суббота">{{__('Суббота')}}</option>
                                                        <option value="Воскресенье">{{__('Воскресенье')}}</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div><!-- ends:.col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <div class="select-multiple">
                                                    <label>{{__('Время урока')}}</label>
                                                    <select class="select2_tagged form-control" name="states2[]">
                                                        <option value="00:00">00:00</option>
                                                        <option value="01:00">01:00</option>
                                                        <option value="02:00">02:00</option>
                                                        <option value="03:00">03:00</option>
                                                        <option value="04:00">04:00</option>
                                                        <option value="05:00">05:00</option>
                                                        <option value="06:00">06:00</option>
                                                        <option value="07:00">07:00</option>
                                                        <option value="08:00">08:00</option>
                                                        <option value="09:00">09:00</option>
                                                        <option value="10:00">10:00</option>
                                                        <option value="11:00">11:00</option>
                                                        <option value="12:00">12:00</option>
                                                    </select>
                                                </div>
                                            </div><!-- ends: .form-group -->
                                        </div><!-- ends:.col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <p class="label">{{__('Выезд на дом')}}</p>
                                                <div class="custom_checkbox checkbox-outline">
                                                    <span class="check-confirm" data-text-swap="Да" data-text-original="Нет">Нет</span>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="athome">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div><!-- ends: .custom-checkbox -->
                                            </div>
                                        </div><!-- ends: .col-md-6 -->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <p class="label">{{__('Дистанционное обучение')}}</p>
                                                <div class="custom_checkbox checkbox-outline">
                                                    <span class="check-confirm" data-text-swap="Да" data-text-original="Нет">Нет</span>
                                                    <label class="toggle-switch">
                                                        <input type="checkbox" name="online">
                                                        <span class="slider round"></span>
                                                    </label>
                                                </div><!-- ends: .custom-checkbox -->
                                            </div>
                                        </div><!-- ends: .col-md-6 -->
                                        <div class="col-lg-12">
                                            <div class="m-bottom-15">
                                                <label for="tags">{{__('Теги курса')}}
                                                    <span>{{__('(Макс 10 тегов)')}}</span>
                                                </label>
                                                <textarea name="tags" id="tags" class="text_field" placeholder="{{__('Пример: Математика, Физика, Геометрия')}}">{{old('tags')}}</textarea>
                                                <span class="text-danger">@error('tags'){{$message}}@enderror</span>
                                            </div>
                                        </div>
                                    </div><!-- ends: .row -->
                                </div><!-- ends: .upload_modules -->
                            </div><!-- ends: .upload_modules -->
                            <div class="btns m-top-40">
                                <button type="submit" class="btn btn-lg btn-primary m-right-15">{{__('Создать')}}</button>
                                <button type="button" class="btn btn-lg btn-danger">{{__('Отключить')}}</button>
                                <button type="button" class="btn btn-lg btn-secondary">{{__('Отмена')}}</button>
                            </div>
                        </form>
                    </div><!-- ends: .col-md-8 -->
                </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_menu_area -->
    </section><!-- ends: .dashboard-area -->

    <script>

    function get_category(){
        $("#sub_category_id").empty();
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          let formData = {
              id: $('#teach_type_id').val(),
          };

          let teach_type_id = $('#teach_type_id').val();
          let id;
          $.ajax({
             type:'get',
             url:'{{ route("get_category", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
             $('#category_id').empty();

                id = data[0].id;
                $.each(data, function(index, data){
                  $("#category_id").append('<option value="' + data.id + '">' + data.name_ru + '</option>');
                });
                get_sub_category(id);
             }
          });
          // $("#category_id option:nth(1)").prop("selected", "selected");
          // get_sub_category(id);
          // $('#category_id').prop("disabled", false);
      }

      function get_sub_category(id){
        if (id=='category_id') {
            id=$("#category_id").val();
        }
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          let formData = {
              id: id
          };
        // console.log(formData);
          // let category_id = $('#category_id').val();
           
          $.ajax({
             type:'get',
             url:'{{ route("get_sub_category", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                console.log(data);
             $('#sub_category_id').empty();
                $.each(data, function(index, data){
                  $("#sub_category_id").append('<option value="' + data.id + '">' + data.name_ru + '</option>');
                });
             }
          });
          // $("#sub_category_id option:nth(1)").prop("selected", "selected");
      }

      document.addEventListener("DOMContentLoaded", function(event) { 
          get_category();
      });
      
    
    </script>

@endsection