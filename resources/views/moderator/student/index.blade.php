@extends('moderator.layout.index')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Список учеников')}}</h1>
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
                <form action="{{ route('moderator.s_students', app()->getLocale()) }}" method="post" enctype="multipart/form-data">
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
                      <label for="fio">{{__('Ф.И.О.')}}</label>
                      <input type="text" class="form-control" id="fio" placeholder="{{__('Фамилия Имя Отчество')}}" name="fio" value="{{ $fio }}">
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
                      <th>{{__('Дата регистрации')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th>{{__('Действия')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($students as $student)
                    <tr>
                      <td>{{ $student->id }}</td>
                      <td><a href="#">{{$student->surname}} {{$student->firstname}}</a></td>
                      <td>{{ $student->created_at }}</td>
                      <td>{{ $student->status->name }}</td>
                      <td style="text-align: center;">
                        <a href="#" class="btn btn-outline-primary d-inline-block" title="инфо"><i class="fa fa-info"></i></a>
                        <!-- <a href="#" class="btn btn-outline-success" title="активировать">
                          <i class="fa fa-check"></i>
                        </a> -->
                        <div @if($student->status_id == 2) style="display:none;" @else class="d-inline-block"  @endif>
                          <form id="active" class="d-inline-block" action="{{ route('students.active', ['language'=>app()->getLocale(), 'student'=> $student->id ]) }}" method="post">
                            @csrf
                            @method('POST')   
                              <button class="btn btn-outline-success" title="активировать" type="submit"><i class="fa fa-check"></i></button>   
                          </form>
                        </div>
                        <div @if($student->status_id == 4) style="display:none;" @else class="d-inline-block"  @endif>
                        <form id="blocked" onmousedown="blocked()" class="d-inline-block" action="{{ route('students.blocked', ['language'=>app()->getLocale(), 'student'=> $student->id ]) }}" method="post">
                          @csrf
                          @method('POST')   
                            <button class="btn btn-outline-danger" title="блокировать" type="submit"><i class="fa fa-ban"></i></button>   
                        </form>
                        </div>
                        <!-- <a href="#" class="btn btn-outline-danger d-inline-block" title="блокировать"><i class="fa fa-ban"></i></a> -->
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
                  {{$students->appends(Request::all())->links()}}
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

  <script>
    function active() {
      console.log('sdfdsf');
      $('#active').hide();
      $('#blocked').show();
    };

    function blocked() {
      $('#active').show();
      $('#blocked').hide();
    };

  </script>

@endsection