@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="articles-list">
                @for($i = 0; $i <= 10; $i++)
                    <div class="article-card pretty-container">
                        <div class="article-card-header">
                            <div class="author">sql-master.com</div>
                            <div class="created_at">2024-12-31</div>
                        </div>
                        <a href="#" class="article-card-link">
                        <div class="article-card-title">Стоит или не стоит использовать sql базы данных в 2024 году?</div>
                        <div class="article-card-description">Разберемся а стоит ли оно того? Или этот текст уже всем надоел и все знают что sql базы самый топ среди топов</div>
                        <div class="article-card-content">
                            <div>тут пачка отформатированного текста</div>
                            <div>тут пачка отформатированного текста</div>
                            <div>тут пачка отформатированного текста</div>
                            <div>тут пачка отформатированного текста</div>
                        </div>
                        </a>
                        <div class="article-card-content-stat">
                            <div class="article-views">SVG 20</div>
                        </div>
                        <div class="article-card-footer"></div>
                    </div>
                @endfor
            </div>

        </div>

        {{--            <div class="pretty-container">--}}
{{--                <div class="pretty-container-column">--}}
{{--                    --}}
{{--                </div>--}}
{{--            </div>--}}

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
