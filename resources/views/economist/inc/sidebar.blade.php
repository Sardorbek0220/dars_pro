<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="{{ asset('public/admin/dist/img/logo.png') }}" alt="DarsPro" height="60">
  </div>

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="{{ route('home', app()->getLocale()) }}" class="nav-link">{{__('На сайт')}}</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Messages Dropdown Menu -->
      <!-- <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-comments"></i>
          <span class="badge badge-danger navbar-badge">1</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          

          <a href="#" class="dropdown-item">
            <div class="media">
              <img src="dist/img/user1-128x128.jpg" alt="User Avatar" class="img-size-50 mr-3 img-circle">
              <div class="media-body">
                <h3 class="dropdown-item-title">
                  Brad Diesel
                </h3>
                <p class="text-sm">Call me whenever you can...</p>
                <p class="text-sm text-muted"><i class="far fa-clock mr-1"></i> 4 Hours Ago</p>
              </div>
            </div>
          </a>
          <div class="dropdown-divider"></div>


          <a href="#" class="dropdown-item dropdown-footer">Все</a>
        </div>
      </li> -->
      <!-- Notifications Dropdown Menu -->
      <!-- <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">1</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">1 Уведомления</span>
          <div class="dropdown-divider"></div>


          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>


          <a href="#" class="dropdown-item dropdown-footer">Все</a>
        </div>
      </li> -->
      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('economist.main') }}" class="brand-link">
      <img src="{{ asset('public/admin/dist/img/favicon.png') }}" alt="DarsPro Logo" class="brand-image img-circle elevation-2" style="opacity: .8">
      <span class="brand-text font-weight-light">{{__('Бухгалтер')}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('storage/'.auth()->user()->img_url) }}" class="img-circle elevation-2" alt="User Image">
        </div> 
        <div class="info">
          <a href="{{ route('economist.profile', ['language'=>app()->getLocale(), 'user'=>auth()->user()->id]) }}" class="d-block">{{ auth()->user()->surname }} {{ auth()->user()->firstname }}</a>
        </div>
      </div>
      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="{{ route('economist.main', app()->getLocale()) }}" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>
                {{__('Главная')}}
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-credit-card"></i>
              <p>
                {{__('Пополнение')}}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('economist.b_pluses_t', app()->getLocale())}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{__('Преподаватели')}}</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('economist.b_pluses_s', app()->getLocale())}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{__('Ученики')}}</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-credit-card"></i>
              <p>
                {{__('Расходы')}}
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('economist.b_minuses_t', app()->getLocale())}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{__('Преподаватели')}}</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('economist.b_minuses_s', app()->getLocale())}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>{{__('Ученики')}}</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="{{ route('economist.list_price', app()->getLocale())}}" class="nav-link">
              <i class="nav-icon fas fa-coins"></i>
              <p>
                {{__('Цены')}}
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('economist.profile', ['language'=>app()->getLocale(), 'user'=>auth()->user()->id]) }}" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>
                {{__('Профиль')}}
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('logout', app()->getLocale()) }}" class="nav-link">
              <i class="nav-icon fas fa-window-close"></i>
              <p>
                {{__('Выйти')}}
              </p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>