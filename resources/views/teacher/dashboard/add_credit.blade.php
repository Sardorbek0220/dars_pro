@extends('user.layout.index')

@section('content')
 
<section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Пополнение баланса')}}</h2>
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
                            <li class="active">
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
                    <div class="row">
                        <div class="col-md-12">
                            <div class="payment_module">
                                <div class="modules__title">
                                    <h4>{{__('Текущий баланс')}}: @isset($balance->sum) @endisset {{__('сум')}} </h4>
                                </div>
                                <div class="payment_tabs p-bottom-sm">
                                    <div class="payment_info modules__content">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="number">
                                                    <label for="number">{{__('Сумма оплаты')}}</label>
                                                    <input id="sum" name="sum" type="number" class="text_field" placeholder="{{__('Введите')}}...">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="card_number">{{__('Номер карты')}}</label>
                                                    <input id="card_number" name="card_number" type="number" class="text_field" placeholder="{{__('Введите номер карты')}}...">
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-4">
                                                <!-- lebel for date selection -->
                                                <label for="name">{{__('Дата истечения')}}</label>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="select-wrap">
                                                                <select name="months" id="months">
                                                                    <option value="" disabled selected>{{__('Месяц')}}</option>
                                                                    <option value="01">01</option>
                                                                    <option value="02">02</option>
                                                                    <option value="03">03</option>
                                                                    <option value="04">04</option>
                                                                    <option value="05">05</option>
                                                                    <option value="06">06</option>
                                                                    <option value="07">07</option>
                                                                    <option value="08">08</option>
                                                                    <option value="09">09</option>
                                                                    <option value="10">10</option>
                                                                    <option value="11">11</option>
                                                                    <option value="12">12</option>
                                                                </select>
                                                                <span class="lnr icon-arrow-down"></span>
                                                            </div><!-- ends: .select-wrap -->
                                                        </div><!-- ends: .form-group -->
                                                    </div><!-- ends: .col-md-6-->
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <div class="select-wrap">
                                                                <select name="years" id="years">
                                                                    <option value="" disabled selected>{{__('Год')}}</option>
                                                                    <option value="28">2028</option>
                                                                    <option value="27">2027</option>
                                                                    <option value="26">2026</option>
                                                                    <option value="25">2025</option>
                                                                    <option value="24">2024</option>
                                                                    <option value="23">2023</option>
                                                                    <option value="22">2022</option>
                                                                </select>
                                                                <span class="lnr icon-arrow-down"></span>
                                                            </div><!-- ends: .select-wrap -->
                                                        </div><!-- ends: .form-group -->
                                                    </div><!-- ends: .col-md-6-->
                                                </div><!-- ends: .row -->
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-12">
                                                <a id="polucit" onclick="get_sms()" class="btn btn--md btn-primary text-white">{{__('Получить')}}</a>
                                            </div>

                                            <div class="col-md-12 oplatit" style="display: none;">
                                                <div class="form-group">
                                                    <label for="cv_code">{{__('Код с СМС')}} <span id='fio_card'></span></label>
                                                    <input id="cv_code" type="text" class="text_field" name="cv_code" placeholder="{{__('Введите код сюда')}}...">
                                                </div>
                                            </div><!-- ends: .col-md-6 -->
                                            <div class="col-md-12 oplatit" style="display: none;">
                                                <div class="custom-radio m-bottom-25">
                                                    <input type="checkbox" id="filter_opt" class="" name="filter_opt">
                                                    <label for="filter_opt"><span class="circle"></span>{{__('Сохранить карту на следующий раз')}}</label>
                                                </div>
                                                <button onclick="get_cash()" class="btn btn--md btn-primary">{{__('Оплатить')}}</button>
                                            </div>
                                        </div>
                                    </div><!-- ends: .payment_info -->
                                </div><!-- ends: .payment_tabs -->
                            </div><!-- ends: .payment_module -->
                        </div><!-- ends: .col-md-12 -->
                    </div><!-- ends: .row -->
            </div><!-- ends: .container -->
        </div><!-- ends: .dashboard_contents -->
    </section><!-- ends: .dashboard-area -->
  

  <script>
    function get_sms(){
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          var formData = {
              card_number: $('#card_number').val(),
              sum: $('#sum').val(),
              months: $('#months').val(),
              years: $('#years').val(),
          };

          $.ajax({
             type:'get',
             url:'{{ route("teacher.get_sms", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                if(data=='ok'){
                    $('#card_number').attr('disabled','disabled');
                    $('#sum').attr('disabled','disabled');
                    $('#months').attr('disabled','disabled');
                    $('#years').attr('disabled','disabled');
                    $('.oplatit').css('display','block');
                    $('#polucit').css('display','none');
                    $('#fio_card').text('(Azizova Aziza)');
                } else {
                    alert('Попробуйте позже');
                }
             }
          });          
      }

    function get_cash(){
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });  

           if ($('#filter_opt').is(":checked")) {
            var filter_opt = 'true';
        }
        else {
            var filter_opt = 'false';
        } 

         var formData = {
              card_number: $('#card_number').val(),
              sum: $('#sum').val(),
              months: $('#months').val(),
              years: $('#years').val(),
              filter_opt: filter_opt,
              cv_code: $('#cv_code').val(),
          };

          $.ajax({
             type:'get',
             url:'{{ route("teacher.get_cash", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
                if(data=='ok'){
                    alert('Cпасибо');
                    setTimeout(function () {
                            location.reload()
                        }, 1000);
                } else {
                    alert('Попробуйте позже');
                }
             }
          });          
      }
// cv_code
//       filter_opt
    </script>
@endsection