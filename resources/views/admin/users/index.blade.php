@extends('admin.layout.index')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Пользователи')}}</h1>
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
                <h3 class="card-title"><a href="{{ route('users.create', app()->getLocale()) }}" class="btn btn-primary">{{__('Создать')}}</a></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>{{__('Ф.И.О.')}}</th>
                      <th>{{__('Тип пользователя')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th style="width: 120px">{{__('Действие')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($users as $user)
                    <tr>
                      <td>{{ $user->id }}</td>
                      <td>{{ $user->surname }} {{ $user->firstname }} {{ $user->secondname }}</td>
                      <td>
                        @if(app()->getLocale()=='ru')
                        {{ $user->user_type->name_ru }}
                        @else
                        {{ $user->user_type->name }}
                        @endif
                      </td>
                      <td>{{ $user->status->name }}</td>
                      <td>
                        <a href="{{ route('users.edit', ['language'=>app()->getLocale(), 'user'=>$user->id]) }}" class="d-inline-block btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a>
                        <div @if($user->status_id == 3) style="display:none;" @else class="d-inline-block"  @endif>
                        <form class="d-inline-block" action="{{ route('users.deleted', ['language'=>app()->getLocale(), 'id'=> $user->id ]) }}" method="post">
                          @csrf
                          @method('POST')   
                          <button class="btn btn-outline-danger" type="submit" onclick="return confirm('Подтвердите удаление')"><i class="fa fa-trash"></i></button>   
                        </form>
                        </div>
                        <div @if($user->status_id == 2) style="display:none;" @else class="d-inline-block"  @endif>
                          <form class="d-inline-block" action="{{ route('users.active', ['language'=>app()->getLocale(), 'id'=> $user->id ]) }}" method="post">
                            @csrf
                            @method('POST')   
                            <button class="btn btn-outline-success" title="активировать" type="submit"><i class="fa fa-check"></i></button>   
                          </form>
                        </div>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  {{$users->links()}}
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
  <!-- /.content-wrapper -->

@endsection