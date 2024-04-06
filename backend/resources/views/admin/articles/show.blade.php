<?php /** @var \App\Models\Article $article */ ?>
@php
    $article = (isset($article) && !is_null($article)) ? $article : null;
    $url = $article
     ? \App\Shared\Urls\UrlGenerator::generateAdminUrl("articles/$article->id")
     : \App\Shared\Urls\UrlGenerator::generateAdminUrl("articles/create");
@endphp

@extends('admin.layout')

@section('header-extensions')
{{-- взято отсюда https://webdevpuneet.com/ckeditor-5-full-demo-with-code/#gsc.tab=0   version - 5/35/3.2--}}
{{--<script src="/js/ckeditor.js"></script>--}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/super-build/ckeditor.js"></script>
    <style>
        .ck-editor__editable[role="textbox"] {
            /* Editing area */
            min-height: 200px;
        }
        .ck-content .image {
            /* Block images */
            max-width: 80%;
            margin: 20px auto;
        }
    </style>
@endsection
{{--@dd(\Illuminate\Support\Facades\Session::all());--}}
@section('content')
    <div class="row p-5 gap-3">
        <h3>Задания / @if ($article) {{ $article->id }}: {{ $article->title }} @else Создание @endif</h3>

        <form method="POST" action="{{ $url }}">

            @include('admin.components.forms.input', [
	            'name' => 'title',
	            'description' => 'Название статьи',
	            'type' => 'text',
	            'value' => $article ? $article->title : $postData['title'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'chpu',
                'description' => 'ЧПУ',
                'type' => 'text',
                'value' => $article ? $article->chpu : $postData['chpu'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'description',
	            'description' => 'Описание статьи',
				'type' => 'text',
	            'value' => $article ? $article->description : $postData['description'] ?? '',
            ])

            @include('admin.components.forms.textarea', [
                'name' => 'content',
                'description' => 'Содержание статьи',
                'value' => $article ? $article->content : $postData['content'] ?? '',
                'class' => 'form-editor',
                'attributes' => 'novalidate',
            ])

            @csrf
            <hr>

            <button type="submit" class="btn btn-primary">@if($article)
                    Обновить
                @else
                    Создать
                @endif</button>
        </form>

        <div>
            @if ($article)
                <a class="btn btn-primary" href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("articles/$article->id/publish") }}">Опубликовать</a>
            @endif
        </div>
    </div>

@endsection
