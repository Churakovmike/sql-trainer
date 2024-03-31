<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Article[] $articles */ ?>
@extends('v2.layouts.base')
@section('seo-meta')
    <meta name="description" content="Список статей на тематику SQL">
@endsection
@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>
        <div class="main-container">
            <div class="breadcrumbs">
                <a class="breadcrumb-link" href="/">Главная</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="/articles">Статьи</a>
            </div>
            <div class="articles-list">
                @foreach($articles as $article)
                    <div class="article-card pretty-container">
                        <div class="article-card-header">
                            <div class="author">{{ $article->user->name }}</div>
                            <div class="created_at">{{ $article->updated_at->toDateString() }}</div>
                        </div>
                        <a href="{{ \App\Shared\Urls\UrlGenerator::generateUrlToArticle($article->chpu) }}" class="article-card-link">
                        <div class="article-card-title">{{ $article->title }}</div>
                        <div class="article-card-description">{{ $article->description }}</div>
                        </a>
                        <div class="article-card-content-stat">
                            <div class="article-views">&#x1f441; {{ $article->views_count }}</div>
                        </div>
                        <div class="article-card-footer"></div>
                    </div>
                @endforeach
            </div>
            <nav class="task-pagination">
                {{ $articles->links() }}
            </nav>
        </div>
        <div class="side-bar right-sidebar">
            @include('v2.components.article-preview', ['currentArticle' => $article])
            @include('v2.components.goto-feedback')
        </div>
    </div>
@endsection
