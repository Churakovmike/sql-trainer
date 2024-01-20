<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Article[] $articles */ ?>

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Статьи</h3>
        <table class="table table-hover">
            <thead>
            <th scope="col">#</th>
            <th scope="col">Название</th>
            <th scope="col">ЧПУ</th>
            <th scope="col">Описание</th>
            <th scope="col">Контент</th>
            <th scope="col">Статус</th>
            <th scope="col">Просмотров</th>
            <th scope="col">Автор</th>
            <th scope="col">Дата создания</th>
            <th scope="col">Дата обновления</th>
            <th scope="col">Управление</th>
            </thead>
            <tbody>
            @foreach($articles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->chpu }}</td>
                    <td>{{ $article->description }}</td>
                    <td>{{ mb_strimwidth($article->content, 0, 100, '...') }}</td>
                    @if($article->status === \App\Models\ArticleStatuses::DRAFT->value)
                        <td>Черновик</td>
                    @elseif($article->status === \App\Models\ArticleStatuses::PUBLISHED->value)
                        <td>Опубликовано</td>
                    @endif
                    <td>{{ $article->views_count }}</td>
                    <td>{{ $article->user->name }}</td>
                    <td>{{ $article->created_at }}</td>
                    <td>{{ $article->updated_at }}</td>
                    <td><a href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("articles/$article->id") }}">Перейти</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="row justify-content-md-center">
                <div class="col-md-auto">
                    {{ $articles->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
