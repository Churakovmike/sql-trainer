<?php /** @var \App\Models\Article $article */ ?>
@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="breadcrumbs">
                <a class="breadcrumb-link" href="/">Главная</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="/articles">Статьи</a>
            </div>

            <div class="articles-list">
                <div class="article-card pretty-container">
                    <div class="article-card-header">
                        <div class="author">{{ $article->user->name }}</div>
                        <div class="created_at">{{ $article->updated_at->toDateString() }}</div>
                    </div>
                    <div href="#" class="article-card-link">
                        <div class="article-card-title">{{ $article->title }}</div>
                        <div class="article-card-description">{{ $article->description }}</div>
                        <div class="article-card-content">
                            {!! $article->content !!}
                        </div>
                    </div>
                    <div class="article-card-content-stat">
                        <div class="article-views">SVG {{ $article->views_count }}</div>
                    </div>
                    <div class="article-card-footer"></div>
                </div>
            </div>

        </div>

        {{--            <div class="pretty-container">--}}
        {{--                <div class="pretty-container-column">--}}
        {{--                    --}}
        {{--                </div>--}}
        {{--            </div>--}}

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
