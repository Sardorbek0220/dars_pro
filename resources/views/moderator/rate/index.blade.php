@extends('moderator.layout.index')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Список отзывов')}}</h1>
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
                      <label for="fio">{{__('Ф.И.О.')}} {{__('Преподавателя')}}</label>
                      <input type="text" class="form-control" id="fio" placeholder="Фамилия Имя Отчество">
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
                      <th>{{__('Ф.И.О.')}} {{__('Ученика')}}</th>
                      <th>{{__('Отзыв')}}</th>
                      <th>{{__('Статус')}}</th>
                      <th>{{__('Действия')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1.</td>
                      <td><a href="#">Prepodov Prepod</a></td>
                      <td><a href="#">Matematika 7-8</a></td>
                      <td><a href="#">Studentov Student</a></td>
                      <td>4 - все ок</td>
                      <td>Активный</td>
                      <td style="text-align: center;">
                        <a href="#" class="btn btn-outline-primary" title="инфо"><i class="fa fa-info"></i></a>
                        <a href="#" class="btn btn-outline-success" title="активировать"><i class="fa fa-check"></i></a>
                        <a href="#" class="btn btn-outline-danger" title="блокировать"><i class="fa fa-ban"></i></a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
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