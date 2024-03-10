@extends('v2.layouts.base')
@section('seo-meta')
    <meta name="description" content="Регистрация на сайте">
@endsection
@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>
        <div class="main-container">
            <div class="pretty-container">
                <div class="pretty-container-column">
                    <div class="login-title"><h1>Регистрация</h1></div>
                    <div class="login-form">
                        <form method="POST" action="{{ route('register') }}">
                            <div class="form-input">
                                <label for="name">{{ __('Имя на сайте') }}</label>
                                <input id="name" type="text" class="input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-input">
                                <label for="email">{{ __('Email') }}</label>
                                <input id="email" type="email" class="input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-input">
                                <label for="password">{{ __('Пароль') }}</label>
                                <input id="password" type="password" class="input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-input">
                                <label for="password-confirm">{{ __('Подтвердите пароль') }}</label>
                                <input id="password-confirm" type="password" class="input @error('password') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password">

                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-input">
                                <div>
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Запомнить меня') }}
                                    </label>
                                </div>
                            </div>
                            <div class="form-submit">
                                <button type="submit" class="button btn-normal">
                                    {{ __('Регистрация') }}
                                </button>
                            </div>
                            @csrf
                        </form>
                    </div>
                </div>
                <div class="pretty-container-column small-column">
                    <div class="login-info-text">
                        После входа в аккаунт вам будет доступны отметки о прохождении заданий, личная статистика
                    </div>
                    <div><a href="#" class="reset-password-link">Забыли пароль?</a></div>
                </div>

            </div>
        </div>
        <div class="side-bar right-sidebar">
            @for($i = 0; $i <= 2; $i++)
                <div class="widget">
                    <div class="widget-title"><h3>Новости проекта</h3></div>
                    <div class="widget-content-delimiter"></div>
                    <div class="widget-content">
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                    </div>
                    {{--            <div class="widget-content-delimiter"></div>--}}
                    <div class="widget-footer">
                        <a class="widget-link" href="#">К списку новостей</a>
                    </div>
                </div>
            @endfor
        </div>
    </div>
@endsection
