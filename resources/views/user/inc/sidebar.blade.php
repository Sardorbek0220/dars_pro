    
    <!-- start menu-area -->
    <div class="menu-area container-fluid">
        <div class="top-menu-area">
            <!-- <div class="container-fluid"> -->
                <div class="row">
                    <div class="col-lg-12" style="background-color: #323232;">
                         <div class="menu-fullwidth container pr-0">
                            <div class="logo-wrapper d-inline-block m-0">
                                <div class="logo logo-top p-0" style="border-right: 0px;">
                                    <a href="{{route('home', app()->getLocale())}}"><img src="{{ asset('public/img/logo.png') }}" alt="logo image" class="img-fluid"></a>
                                </div>
                            </div>
                            <div class="menu-container d-inline-block">
                              <div class="d_menu">
                                <nav class="navbar navbar-expand-lg mainmenu__menu float-right">
                                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-controls="bs-example-navbar-collapse-1" aria-expanded="false" aria-label="Toggle navigation">
                                        <span class="navbar-toggler-icon icon-menu"></span>
                                    </button>
                                    <!-- Collect the nav links, forms, and other content for toggling -->
                                    
            <!-- ================================================================================================= -->
                                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1" style="margin-left: 0;">
            <!-- ================================================================================================= -->

                                        <ul class="navbar-nav mt-4">
                                            <li class="">
                                                <a href="{{route('home', app()->getLocale())}}" class="text-white">{{ __('Главная')}}</a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('about', app()->getLocale())}}" class="text-white">{{ __('О нас')}}</a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('repititor', app()->getLocale())}}" class="text-white">
                                                {{ __('Репетиторы')}}</a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('trener', app()->getLocale())}}" class="text-white">{{ __('Тренеры')}}</a>
                                            </li>
                                            <li class="">
                                                <a href="{{route('news', app()->getLocale())}}" class="text-white">{{ __('Новости')}}</a>
                                            </li>
                                            <li>
                                                <a href="{{route('contact', app()->getLocale())}}" class="text-white">{{ __('Контакты')}}</a>
                                            </li>
                                            <li class="has_dropdown">
                                                <a href="#" style="color: white;">{{ __('Язык')}}</a>
                                                <div class="dropdown dropdown--menu">
                                                    <ul>
                                                        @if(isset($user))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $user->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $user->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($author_course))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $author_course->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $author_course->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($course))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $course->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $course->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($trener))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $trener->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $trener->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($repititor))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $repititor->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $repititor->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($new))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $new->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $new->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($teacher))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $teacher->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $teacher->id]) }}">Rus</a>
                                                        </li>
                                                        @elseif(isset($request))
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['uz', $request->id]) }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), ['ru', $request->id]) }}">Rus</a>
                                                        </li>
                                                        @else
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), 'uz') }}">Uzb</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route(Route::currentRouteName(), 'ru') }}">Rus</a>
                                                        </li>
                                                        @endif
                                                    </ul>
                                                </div>                        
                                            </li>
                                            @guest
                                            <li>
                                                <a href="{{ route('login', app()->getLocale()) }}" class="search-btn btn--lg btn-primary text-white log_op">{{ __('Вход')}}</a>
                                            </li>
                                            @endguest
                                            @auth
                                            @if(auth()->user()->user_type_id==5)
                                            <li class="has_dropdown">
                                                <a href="#" style="color: white;"><i class="fa fa-user"></i>{{ __('Профиль')}}</a>
                                                <div class="dropdown dropdown--menu">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('teacher.profile', app()->getLocale()) }}">{{ __('Профиль')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('teacher.dashboard', app()->getLocale()) }}">{{ __('Управления')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('logout', app()->getLocale()) }}">{{ __('Выйти')}}</a>
                                                        </li>
                                                    </ul>
                                                </div>                        
                                            </li>  
                                            @elseif(auth()->user()->user_type_id==3)
                                            <li>
                                                <a href="{{ route('moderator.main', app()->getLocale()) }}"><i class="fa fa-user"></i> {{ __('Профиль')}}</a>
                                            </li>
                                            @elseif(auth()->user()->user_type_id==4)
                                            <li>
                                                <a href="{{ route('economist.main', app()->getLocale()) }}"><i class="fa fa-user"></i> {{ __('Профиль')}}</a>
                                            </li>
                                            @elseif(auth()->user()->user_type_id==1)
                                            <li>
                                                <a href="{{ route('admin.main', app()->getLocale()) }}"><i class="fa fa-user"></i> {{ __('Профиль')}}</a>
                                            </li>
                                            @else
                                            <li class="has_dropdown">
                                                <a href="#" style="color: white;"><i class="fa fa-user"></i> {{ __('Профиль')}}</a>
                                                <div class="dropdown dropdown--menu">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('student.profile', app()->getLocale()) }}">{{ __('Профиль')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('student.dashboard', app()->getLocale()) }}">{{ __('Управления')}}</a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('logout', app()->getLocale()) }}">{{ __('Выйти')}}</a>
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
                </div>
                <!-- end /.row -->
            <!-- </div> -->
            <!-- end /.container -->
        </div>
        <!-- end  -->
    </div>
    <!-- end /.menu-area -->