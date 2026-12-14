@extends('economist.layout.index')

@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Расходы преподавателей')}}</h1>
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
                <form action="{{ route('economist.s_b_minuses_t', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
                  @csrf
                  <div class="row">
                    <div class="col-12 col-md-3 form-group">
                      <label for="sdate">{{__('С')}}</label>
                      <input type="date" class="form-control" id="sdate" name="sdate" value="{{ $sdate }}">
                    </div>
                    <div class="col-12 col-md-3 form-group">
                      <label for="podate">{{__('По')}}</label>
                      <input type="date" class="form-control" id="podate" name="podate" value="{{ $podate }}">
                    </div>
                    <div class="col-12 col-md-3 form-group">
                      <label for="fio">{{__('Имя преподавателя')}}</label>
                      <input type="text" class="form-control" id="fio" placeholder="{{__('Имя преподавателя')}}" name="fio" value="{{ $fio }}">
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
                      <th>{{__('Ф.И.О.')}}</th>
                      <th>{{__('Курс')}}</th>
                      <th>{{__('Сумма')}}</th>
                      <th>{{__('Баланс')}}</th>
                      <th>{{__('Дата')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($users as $user)
                    <tr>
                      <td>{{ $user->id }}</td>
                      <td><a href="#{{ $user->id }}">{{ $user->firstname }} {{ $user->surname }} {{ $user->secondname }}</a></td>
                      <td><a href="#{{ $user->course_id }}">{{ $user->title_ru }}</a></td>
                      <td>{{ $user->sum }}</td>
                      <td>{{ $user->summa }}</td>
                      <td>{{ $user->created_at }}</td>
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