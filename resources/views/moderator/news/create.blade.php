@extends('moderator.layout.index')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Новый новость')}}</h1>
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
                    <form class="form-horizontal" action="{{ route('news.store', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      <div class="form-group row">
                        <label for="description_ru" class="col-sm-2 col-form-label">Описание (РУ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description_ru" name="description_ru" placeholder="Описание"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="description_uz" class="col-sm-2 col-form-label">Qisqa ta'rif (UZ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="description_uz" name="description_uz" placeholder="Qisqa ta'rif"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="title_ru" class="col-sm-2 col-form-label">Тема (РУ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" name="title_ru" id="title_ru" placeholder="Тема">
                        </div>
                      </div>
                       <div class="form-group row">
                        <label for="title_uz" class="col-sm-2 col-form-label">Mavzu (UZ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="title_uz" name="title_uz" placeholder="Mavzu">
                        </div>
                      </div>
                      
                      <div class="form-group row">
                        <label for="text_ru" class="col-sm-2 col-form-label">Текст (РУ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="text_ru" name="text_ru" placeholder="Текст"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="text_uz" class="col-sm-2 col-form-label">Matn (UZ)</label>
                        <div class="col-sm-10">
                          <textarea class="form-control" id="text_uz" name="text_uz" placeholder="Matn"></textarea>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="img_url" class="col-sm-2 col-form-label">{{__('Фотография')}}</label>
                        <div class="col-sm-10">
                          <input type="file" class="form-control" id="img_url" name="img_url" style="padding: 2px;">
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
@endsection