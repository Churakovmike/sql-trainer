@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>
        <div class="main-container">
            <div class="pretty-container">
                <div class="pretty-container-column">
                    <div class="error-404">
                        <div class="error-404-title">404</div>
                        <div class="error-404-content">
                            <p>Мы не смогли найти для вас подходящий контент :(</p>
                        </div>
                        <div class="error-404-footer">Вернуться на&nbsp;<a href="/">главную</a></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="side-bar right-sidebar">
            @for($i = 0; $i <= 5; $i++)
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
