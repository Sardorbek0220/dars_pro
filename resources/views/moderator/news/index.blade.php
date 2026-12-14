@extends('moderator.layout.index')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Новости')}}</h1>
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
              <div class="card-header">
                <form>
                  <div class="row">
                    <div class="col-12 col-md-3 form-group">
                      <label for="sdate">{{__('С')}}</label>
                      <input type="date" class="form-control" id="sdate">
                    </div>
                    <div class="col-12 col-md-3 form-group">
                      <label for="podate">{{__('По')}}</label>
                      <input type="date" class="form-control" id="podate">
                    </div>
                    <div class="col-12 col-md-3 form-group">
                      <label for="fio">{{__('Тема')}}</label>
                      <input type="text" class="form-control" id="fio" placeholder="{{__('Тема')}}">
                    </div>
                    <div class="col-12 col-md-3 form-group">
                      <label for="searchbutton">&nbsp;</label><br>
                      <button type="submit" class="btn btn-primary" id="searchbutton" style="width: 100%;">{{__('Поиск')}}</button>
                    </div>
                  </div>
                </form>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>{{__('Тема')}}</th>
                      <th>{{__('Описание')}}</th>
                      <th>{{__('Дата')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th style="width: 40px">{{__('Действие')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($news as $new)
                    <tr>
                      <td>{{ $new->id }}</td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $new->title_ru }}
                        @else
                        {{ $new->title_uz }}
                        @endif
                      </td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $new->description_ru }}
                        @else
                        {{ $new->description_uz }}
                        @endif
                      </td>
                      <td>{{ $new->created_at->format('Y-m-d') }}</td>
                      <td>{{ $new->status->name }}</td>
                      <td style="text-align: center;"><a href="{{ route('news.edit', ['language'=>app()->getLocale(), 'news'=>$new->id]) }}" class="btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a></td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <!-- <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li> -->
                  {{$news->links()}}
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>

@endsection