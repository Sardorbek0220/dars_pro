@extends('user.layout.index')

@section('content')
 <section class="breadcrumb-area">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="breadcrumb-contents">
                        <h2 class="page-title">{{__('Контакты')}}</h2>
                        <div class="breadcrumb">
                            <ul>
                                <li>
                                    <a href="#">{{__('Главная')}}</a>
                                </li>
                                <li class="active">
                                    <a href="#">{{__('Контакты')}}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div><!-- end .col-md-12 -->
            </div><!-- end .row -->
        </div><!-- end .container -->
    </section><!-- ends: .breadcrumb-area -->
    <section class="contact-area p-15">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="section-title">
                                @if(app()->getLocale()=='ru')
                                <h1>Как мы можем <span class="highlighted">помочь?</span></h1>
                                @else
                                <h1>Biz sizga qanday <span class="highlighted">yordam bera olamiz?</span></h1>
                                @endif
                                <p>Laborum dolo rumes fugats untras. Etharums ser quidem rerum facilis dolores nemis omnis
                                    fugats. Lid est laborum dolo rumes fugats untras.</p>
                            </div>
                        </div><!-- ends: .col-md-12 -->
                    </div><!-- ends: .row -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="contact_tile">
                                <span class="tiles__icon icon-earphones"></span>
                                <h4 class="tiles__title">{{__('Телефон')}}</h4>
                                <div class="tiles__content">
                                    <p>
                                    <p>+998 90 000 00 00</p>
                                    </p>
                                </div>
                            </div><!-- ends: .contact_tile -->
                        </div><!-- ends: col-md-4 -->
                        <div class="col-md-6">
                            <div class="contact_tile">
                                <span class="tiles__icon icon-envelope-open"></span>
                                <h4 class="tiles__title">E-mail</h4>
                                <div class="tiles__content">
                                    <p>
                                    <p>support@aazztech.com</p>
                                    </p>
                                </div>
                            </div><!-- ends: .contact_tile -->
                        </div><!-- ends: .col-md-4 -->
                        <div class="col-md-12">
                            <div class="contact_form cardify">
                                <div class="contact_form__title">
                                    <h2>{{__('Оставьте свои сообщения')}}</h2>
                                </div>
                                <div class="row">
                                    <div class="col-lg-8 offset-lg-2">
                                        <div class="contact_form--wrapper">
                                            <form action="#">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="text" placeholder="Name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <input type="text" placeholder="Email">
                                                        </div>
                                                    </div>
                                                </div>                                                
                                                <textarea cols="30" rows="10" placeholder="Yout text here"></textarea>
                                                <div class="sub_btn">
                                                    <button type="button" class="btn btn--md btn-primary">{{__('Отправить')}}
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div><!-- ends: .col-md-8 -->
                                </div><!-- ends: .row -->
                            </div><!-- ends: .contact_form -->
                        </div><!-- ends: .col-md-12 -->
                    </div>
                </div>
            </div>
        </div><!-- ends: .container -->
    </section><!-- ends: .contact-area -->

@endsection