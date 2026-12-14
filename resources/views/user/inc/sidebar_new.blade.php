
<div class="col-lg-12" style="margin-top: 30px;">
    <div class="menu-fullwidth">
        <div class="logo-wrapper d-inline-block">
            <div class="logo logo-top">
                <a href="{{route('home', app()->getLocale())}}"><img src="{{ asset('public/img/logo.png') }}" alt="logo image" class="img-fluid"></a>
            </div>
        </div>
        <div class="menu-container d-inline-block float-right mb-5">
        <div class="d_menu">
            <nav class="navbar navbar-expand-lg mainmenu__menu">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-controls="bs-example-navbar-collapse-1" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon icon-menu"></span>
                </button>
                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="navbar-nav" style="margin-top: -10px;">
                        <li class="">
                            <a href="{{route('home', app()->getLocale())}}" class="text-white">{{__('Главная')}}</a>
                        </li>
                        <li class="">
                            <a href="{{route('about', app()->getLocale())}}" class="text-white">{{__('О нас')}}</a>
                        </li>
                        <li class="">
                            <a href="{{route('repititor', app()->getLocale())}}" class="text-white">{{__('Репетиторы')}}</a>
                        </li>
                        <li class="">
                            <a href="{{route('trener', app()->getLocale())}}" class="text-white">{{__('Тренеры')}}</a>
                        </li>
                        <li class="">
                            <a href="{{route('news', app()->getLocale())}}" class="text-white">{{__('Новости')}}</a>
                        </li>
                        <li>
                            <a href="{{route('contact', app()->getLocale())}}" class="text-white">{{__('Контакты')}}</a>
                        </li>
                        <!--<li style="margin-top:-4px">-->
                        <!--    <form action="#">-->
                        <!--        <select class="text-white mb-3 country">-->
                        <!--          <option value="1">Uzb</option>-->
                        <!--          <option value="2">Rus</option>-->
                        <!--        </select>-->
                        <!--    </form>-->
                        <!--</li>-->
                        <li class="has_dropdown">
                            <a href="#" style="color: white;">{{__('Язык')}}</a>
                            <div class="dropdown dropdown--menu">
                                <ul>
                                    <li>
                                        <a href="{{ route(Route::currentRouteName(), 'uz') }}">Uzb</a>
                                    </li>
                                    <li>
                                        <a href="{{ route(Route::currentRouteName(), 'ru') }}">Rus</a>
                                    </li>
                                </ul>
                            </div>                        
                        </li>
                        @guest
                        <li>
                            <a href="{{ route('login', app()->getLocale()) }}" class="search-btn btn--lg btn-primary text-white log_op">{{__('Вход')}}</a>
                        </li>
                        @endguest
                        @auth
                        @if(auth()->user()->user_type_id==5)
                        
                        <li class="has_dropdown">
                            <a href="#" style="color: white;"><i class="fa fa-user"></i> {{__('Профиль')}}</a>
                            <div class="dropdown dropdown--menu">
                                <ul>
                                    <li>
                                        <a href="{{ route('teacher.profile', app()->getLocale()) }}">{{__('Профиль')}}</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('teacher.dashboard', app()->getLocale()) }}">{{__('Управления')}}</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('logout', app()->getLocale()) }}">{{__('Выйти')}}</a>
                                    </li>
                                </ul>
                            </div>                        
                        </li>
                        
                        @elseif(auth()->user()->user_type_id==3)
                        <li>
                            <a href="{{ route('moderator.main', app()->getLocale()) }}" style="color: white;"><i class="fa fa-user"></i> {{__('Профиль')}}</a>
                        </li>
                        @elseif(auth()->user()->user_type_id==4)
                        <li>
                            <a href="{{ route('economist.main', app()->getLocale()) }}" style="color: white;"><i class="fa fa-user"></i> {{__('Профиль')}}</a>
                        </li>
                        @elseif(auth()->user()->user_type_id==1)
                        <li>
                            <a href="{{ route('admin.main', app()->getLocale()) }}" style="color: white;"><i class="fa fa-user"></i> {{__('Профиль')}}</a>
                        </li>
                        @else
                        <li class="has_dropdown">
                            <a href="#" style="color: white;"><i class="fa fa-user"></i> {{__('Профиль')}}</a>
                            <div class="dropdown dropdown--menu">
                                <ul>
                                    <li>
                                        <a href="{{ route('student.profile', app()->getLocale()) }}">{{__('Профиль')}}</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('student.dashboard', app()->getLocale()) }}">{{__('Управления')}}</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('logout', app()->getLocale()) }}">{{__('Выйти')}}</a>
                                    </li>
                                </ul>
                            </div>                        
                        </li>
                        
                        @endif
                        @endauth

                    </ul>
                </div>
                <!-- /.navbar-collapse -->
            </nav>
        </div>
    </div>
  </div>
</div>