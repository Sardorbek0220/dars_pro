@extends('moderator.layout.index')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Районы')}}</h1>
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
                <h3 class="card-title"><a href="{{ route('districts.create', app()->getLocale()) }}" class="btn btn-primary">{{__('Создать')}}</a></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>{{__('Район')}}</th>
                      <th>{{__('Область и города')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th style="width: 40px">{{__('Действие')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($districts as $district)
                    <tr>
                      <td>{{ $district->id }}</td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $district->name_ru }} 
                        @else
                        {{ $district->name_uz }}
                        @endif
                      </td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $district->city->name_ru }}
                        @else
                        {{ $district->city->name_uz }}
                        @endif
                      </td>
                      <td>{{ $district->status->name }}</td>
                      <td style="text-align: center;"><a href="{{ route('districts.edit', ['language'=>app()->getLocale(),  'district'=>$district->id]) }}" class="btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a></td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  {{$districts->links()}}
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