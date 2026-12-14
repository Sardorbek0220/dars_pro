@extends('moderator.layout.index')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Изменить подкатегория обучения')}}</h1>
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
                    <form class="form-horizontal" action="{{ route('sub_categories.update', ['language'=>app()->getLocale(), 'sub_category' => $sub_category->id]) }}" method="post">
                      @csrf
                  	  @method('PUT')
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Тип обучения')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" id="teach_type_id" name="teach_type_id" onchange="get_category()" style="width: 100%;">
                            @foreach($teach_types as $teach_type)
                                <option value="{{ $teach_type->id }}" @if($teach_type->id == $sub_category->category->teach_type_id) selected @endif>
                                  @if(app()->getLocale()=='ru')
                                  {{ $teach_type->name_ru }}
                                  @else
                                  {{ $teach_type->name_uz }}
                                  @endif
                                </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Категория')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" id="category_id" name="category_id" style="width: 100%;">
                             @foreach($categories as $category)
                                <option value="{{ $category->id }}" @if($category->id == $sub_category->category_id) selected @endif>
                                  @if(app()->getLocale()=='ru')
                                  {{ $category->name_ru }}
                                  @else
                                  {{ $category->name_uz }}
                                  @endif
                                </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                       <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Наименование (РУ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="" name="name_ru" placeholder="Наименование" value="{{ $sub_category->name_ru }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Nomi (UZ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="" name="name_uz" placeholder="Nomi" value="{{ $sub_category->name_uz }}">
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Статус')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="status_id" style="width: 100%;">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" @if($status->id == $sub_category->status_id) selected @endif>{{ $status->name }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-primary">{{__('Сохранить')}}</button>
                        </div>
                      </div>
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
<input type="text" hidden value="{{app()->getLocale()}}" id="nam">
  <script>
    function get_category(){
      $.ajaxSetup({
          headers: {
               'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
              }
          });
          var formData = {
              id: $('#teach_type_id').val(),
          };
          let nam = $('#nam').val();

          var teach_type_id = $('#teach_type_id').val();
          $.ajax({
             type:'get',
             url:'{{ route("get_category", app()->getLocale()) }}',
             data: formData,
             success:function(data) {
             $('#category_id').empty();
                $.each(data, function(index, data){
                  let name;
                  if (nam=='ru') {
                    name = data.name_ru;
                  }else {
                    name = data.name_uz;
                  }
                  $("#category_id").append('<option value="' + data.id + '">' +name+ '</option>');
                });
             }
          });
      }
    </script>

@endsection