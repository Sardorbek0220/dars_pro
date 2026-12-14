@extends('economist.layout.index')

@section('content')

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>{{__('Цены за услуги')}}</h1>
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
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th style="width: 10px">#</th>
                      <th>{{__('Наименование')}}</th>
                      <th>{{__('Цена')}}</th>
                      <th style="width: 40px">{{__('Действие')}}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1.</td>
                      <td>{{__('Для Преподавателей')}}</td>
                      <td>{{ $user_t->price }}</td>
                      <td style="text-align: center;"><a href="{{ route('economist.edit_price_t', app()->getLocale()) }}" class="btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a></td>
                    </tr>
                    <tr>
                      <td>2.</td>
                      <td>{{__('Для Учеников')}}</td>
                      <td>{{ $user_s->price }}</td>
                      <td style="text-align: center;"><a href="{{ route('economist.edit_price_s', app()->getLocale()) }}" class="btn btn-outline-primary" title="Изменить"><i class="fa fa-edit"></i></a></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
<!--               <div class="card-footer clearfix">
                <ul class="pagination pagination-sm m-0 float-right">
                  <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                  <li class="page-item"><a class="page-link" href="#">1</a></li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                  <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul>
              </div> -->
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