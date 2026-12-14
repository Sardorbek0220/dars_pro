@extends('moderator.layout.index')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Изменить новость')}}</h1>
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
                    <!-- <form class="form-horizontal">
                      <div class="form-group row">
                        <label for="theme" class="col-sm-2 col-form-label">Тема</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="theme" placeholder="Тема">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="description" class="col-sm-2 col-form-label">Описание</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description" placeholder="Описание"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Фотография</label>
                        <div class="col-sm-3">
                          <img src="#" width="100%">
                        </div>
                        <div class="col-sm-7">
                          <input type="file" class="form-control" id="" style="padding: 2px;">
                        </div>
                      </div>                      
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-primary">Сохранить</button>
                          <button type="submit" class="btn btn-danger">Отключить</button>
                        </div>
                      </div>
                    </form> -->
                    <form class="form-horizontal" action="{{ route('news.update', ['language'=>app()->getLocale(), 'news'=>$new->id]) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      <div class="form-group row">
                        <label for="description_ru" class="col-sm-2 col-form-label">Описание (РУ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description_ru" name="description_ru" placeholder="Описание">{{ $new->description_ru }}</textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="description_uz" class="col-sm-2 col-form-label">Qisqa ta'rif (UZ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description_uz" name="description_uz" placeholder="Qisqa ta'rif">{{ $new->description_uz }}</textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="title_ru" class="col-sm-2 col-form-label">Тема (РУ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" name="title_ru" id="title_ru" placeholder="Тема" value="{{ $new->title_ru }}">
                        </div>
                      </div>
                       <div class="form-group row">
                        <label for="title_uz" class="col-sm-2 col-form-label">Mavzu (UZ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="title_uz" name="title_uz" placeholder="Mavzu" value="{{ $new->title_uz }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="text_ru" class="col-sm-2 col-form-label">Текст (РУ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="text_ru" name="text_ru" placeholder="Текст">{{ $new->text_ru }}</textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="text_uz" class="col-sm-2 col-form-label">Matn (UZ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="text_uz" name="text_uz" placeholder="Matn">{{ $new->text_uz }}</textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="img" class="col-sm-2 col-form-label">{{__('Ваше изображение')}}</label>
                        <div class="col-sm-10" style="margin-top: 8px;">
                          <img height="40" src="{{ asset('storage/'.$new->img_url) }}" alt="нет информации">
                          <input hidden type="text" class="form-control" id="img" name="img_now" value="{{ $new->img_url }}" style="padding: 2px;">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="img" class="col-sm-2 col-form-label">{{__('Изменить изображение')}}</label>
                        <div class="col-sm-10" style="margin-top: 8px;">
                          <input type="file" class="form-control" id="img" name="img" style="padding: 2px;">
                        </div>
                      </div>
                      <!-- <div class="form-group row">
                        <label for="img_url" class="col-sm-2 col-form-label">Фотография</label>
                        <div class="col-sm-10">
                          <input type="file" class="form-control" id="img_url" name="img_url" style="padding: 2px;">
                        </div>
                      </div>    -->                   
                      <div class="form-group row">
                        <div class="offset-sm-2 col-sm-10">
                          <button type="submit" class="btn btn-primary">{{__('Сохранить')}}</button>
                          <button type="reset" class="btn btn-danger">{{__('Отключить')}}</button>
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

@endsection