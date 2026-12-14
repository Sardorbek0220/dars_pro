@extends('economist.layout.index')

@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Изменить цену')}}</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="settings">
                    <form class="form-horizontal" action="{{ route('economist.s_price_s', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">{{__('Наименование')}}</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="" readonly disabled value="Для Учеников">
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Категории')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="category_id" id="category_id" onchange="get_sub_category()">
                            @foreach($categories as $category)
                            <option value="{{$category->id}}">
                              @if(app()->getLocale()=='ru')
                              {{$category->name_ru}}
                              @else
                              {{$category->name_uz}}
                              @endif
                            </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Подкатегории')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="sub_category_id" id="sub_category_id" onchange="get_with_sub()">
                            <option value=""></option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Цена')}}</label>
                        <div class="col-sm-10">
                          <input type="number" class="form-control" id="" name="price" value="{{ $user_s->price }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-primary">{{__('Сохранить')}}</button>
                        </div>
                      </div>
                      <select class="all_sub" name="all_sub" id="all_sub" style="display: none;">
                      </select>
                    </form>
                  </div>
                  <!-- /.tab-pane -->
                </div>
                <!-- /.tab-content -->
              </div><!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <input type="text" id="lang" hidden value="{{app()->getLocale()}}">
  <!-- /.content-wrapper -->
  <script src="{{ asset('public/vendor_assets/js/jquery/jquery-1.12.4.min.js') }}"></script>
  <script src="{{ asset('public/vendor_assets/js/jquery/uikit.min.js') }}"></script>
  <script>
    function get_sub_category() {
      let formdata = {
        id: $('#category_id').val(),
      }

      let lan = $('#lang').val();

      $.ajax({
         type:'get',
         url:'{{ route("get_sub_category", app()->getLocale()) }}',
         data: formdata,
         success:function(data) {
            $('#sub_category_id').empty();
            // $(".all_sub").empty();
            $.each(data, function(index, data){
              let name;
              if (lan == 'ru') {
                name = data.name_ru;
              }else {
                name = data.name_uz;
              }
              $("#sub_category_id").append('<option value="'+data.id+'">'+name+'</option>');
            });
            // console.log(data);
         }
      });

      if(!$("#sub_category_id").is(":selected")){
        let cate_nam = $('#category_id').val();
        $(".all_sub").html('');
        $(".all_sub").append('<option value="'+cate_nam+'"></option>');
      }

    }

    function get_with_sub(){
      $(".all_sub").html('');
    }

    document.addEventListener("DOMContentLoaded", function(event) { 
      get_sub_category();
    });

  </script> 

@endsection