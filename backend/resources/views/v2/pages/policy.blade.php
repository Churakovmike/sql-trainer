@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="main-container-header"><h1>Политика конфиденциальности</h1></div>
            <div class="pretty-container">
                <div class="page-about">
                    <p>Привет! Спасибо что зашли на наш проект!</p>
                    <p>
                        Мы команда энтузиастов, которые создают обучающие и социальные проекты.
                    </p>
                    <p>
                        Заходите еще!
                    </p>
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
