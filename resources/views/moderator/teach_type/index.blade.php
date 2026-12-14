@extends('moderator.layout.index')

@section('content')

 <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Тип обучения')}}</h1>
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
                <h3 class="card-title"><a href="{{ route('teach_types.create', app()->getLocale()) }}" class="btn btn-primary">{{__('Создать')}}</a></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>{{__('Тип')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th style="width: 40px">{{__('Действие')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                  	@foreach($teach_types as $teach_type)
                    <tr>
                      <td>{{ $teach_type->id }}</td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $teach_type->name_ru }}
                        @else
                        {{ $teach_type->name_uz }}
                        @endif
                      </td>
                      <td>{{ $teach_type->status->name }}</td>
                      <td style="text-align: center;">
                      	<a href="{{ route('teach_types.edit', ['language'=>app()->getLocale(), 'teach_type'=>$teach_type->id]) }}" class="btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a>
                      </td>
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
                  {{$teach_types->links()}}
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