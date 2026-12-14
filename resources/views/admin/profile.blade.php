@extends('admin.layout.index')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Профиль')}}</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-3">

            <!-- Profile Image -->
            <div class="card card-primary card-outline">
              <div class="card-body box-profile">
                <div class="text-center">
                  <img class="profile-user-img img-fluid img-circle elevation-2" src="{{ asset('storage/'.$user->img_url) }}" alt="User profile picture">
                </div>
                <h3 class="profile-username text-center">{{ $user->surname }} {{ $user->firstname }}</h3>
                <p class="text-muted text-center">{{__('Администратор')}}</p>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
          <div class="col-md-9">
            <div class="card">
              <div class="card-body">
                <div class="tab-content">
                  <div class="active tab-pane" id="settings">
                    <form class="form-horizontal" action="{{ route('admin.profile_save', ['language'=>app()->getLocale(), 'user'=>$user->id]) }}" method="post" enctype="multipart/form-data">
                      @csrf
                      @method('PUT')
                      <div class="form-group row">
                        <label for="surname" class="col-sm-2 col-form-label">{{__('Фамилия')}}</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" name="surname" id="surname" placeholder="{{__('Фамилия')}}" value="{{ $user->surname }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="firstname" class="col-sm-2 col-form-label">{{__('Имя')}}</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="firstname" name="firstname" placeholder="{{__('Имя')}}" value="{{ $user->firstname }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="secondname" class="col-sm-2 col-form-label">{{__('Отчество')}}</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="secondname" name="secondname" placeholder="{{__('Отчество')}}" value="{{ $user->secondname }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="img" class="col-sm-2 col-form-label">{{__('Ваше изображение')}}</label>
                        <div class="col-sm-10" style="margin-top: 8px;">
                          <img height="40" src="{{ asset('public/storage/'.$user->img_url) }}" alt="нет информации">
                          <input hidden type="text" class="form-control" id="img" name="img_now" value="{{ $user->img_url }}" style="padding: 2px;">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="img" class="col-sm-2 col-form-label">{{__('Изменить изображение')}}</label>
                        <div class="col-sm-10" style="margin-top: 8px;">
                          <input type="file" class="form-control" id="img" name="img" style="padding: 2px;">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="inputEmail" class="col-sm-2 col-form-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" id="inputEmail" name="email" placeholder="Email" value="{{ $user->email }}">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="password_now" class="col-sm-2 col-form-label">{{__('Старый пароль')}}</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="password_now" name="password_now">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="password" class="col-sm-2 col-form-label">{{__('Новый пароль')}}</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="password" name="password">
                        </div>
                      </div>
                      <div class="form-group row">
                        <label for="password_confirmation" class="col-sm-2 col-form-label">{{__('Повторите пароль')}}</label>
                        <div class="col-sm-10">
                          <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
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
  <!-- /.content-wrapper -->

@endsection