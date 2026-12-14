@extends('moderator.layout.index')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Изменить Район')}}</h1>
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
                    <form class="form-horizontal"action="{{ route('districts.update', ['language'=>app()->getLocale(), 'district' => $district->id]) }}" method="post">
                      @csrf
                      @method('PUT')
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Область или город')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="city_id" style="width: 100%;">
                            @foreach($cities as $city)
                                <option value="{{ $city->id }}" @if($city->id == $district->status_id) selected @endif>
                                  @if(app()->getLocale()=='ru')
                                  {{ $city->name_ru }}
                                  @else
                                  {{ $city->name_uz }}
                                  @endif
                                </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="name_ru" class="col-sm-2 col-form-label">Наименование (RU)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="name_ru" name="name_ru" placeholder="Наименование" value="{{ $district->name_ru }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="name_uz" class="col-sm-2 col-form-label">Nomi (UZ)</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="name_uz" name="name_uz" placeholder="Наименование" value="{{ $district->name_uz }}">
                        </div>
                      </div>
                      <div class="form-group row">                        
                        <label class="col-sm-2 col-form-label">{{__('Статус')}}</label>
                        <div class="col-sm-10">
                          <select class="form-control" name="status_id" style="width: 100%;">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" @if($status->id == $district->status_id) selected @endif>{{ $status->name }}</option>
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