@extends('moderator.layout.index')

@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Новый Тип обучения')}}</h1>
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
                    <form class="form-horizontal" action="{{ route('teach_types.store', app()->getLocale()) }}" method="post">
                      @csrf
                      <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Наименование (РУ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="" name="name_ru" placeholder="Наименование">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="" class="col-sm-2 col-form-label">Nomi (UZ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="" name="name_uz" placeholder="Наименование">
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Статус')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="status_id" style="width: 100%;">
                          	@foreach($statuses as $status)
                            <option value="{{ $status->id }}">{{$status->name}}</option>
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

@endsection