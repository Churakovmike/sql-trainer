<?php /** @var \App\Models\Task $task */ ?>
@extends('v2.layouts.base')
@section('seo-meta')
    <meta name="description" content="Задание #{{ $task->id }}: {{ $task->name }}">
@endsection
@section('content')
    <div class="content">
        <div class="side-bar left-sidebar">
            <div class="widget">
                <div class="widget-title"><h3>Структура таблиц для задания</h3></div>
                <div class="widget-content-delimiter"></div>
                <div class="widget-content">
                    <div class="widget-content-item">
                        {!! $task->tasksMaterial->content !!}
                    </div>
                </div>
                <div class="widget-footer">
                </div>
            </div>
{{--            <div class="widget">--}}
{{--            <iframe width="100%" height="500px" style="box-shadow: 0 2px 8px 0 rgba(63,69,81,0.16); border-radius:15px;" allowtransparency="true" allowfullscreen="true" scrolling="no" title="Embedded DrawSQL IFrame" frameborder="0" src="https://drawsql.app/teams/sql-trainer-1/diagrams/test-sample/embed"></iframe>--}}
{{--            </div>--}}
        </div>

        <div class="main-container">
            <div class="breadcrumbs">
                <a class="breadcrumb-link" href="/">Главная</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="/tasks">Список заданий</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="#">Задание #{{ $task->id }} </a>
            </div>

            <div class="pretty-container task-solution-container">
                <div class="task-solution-title">
                <h1>#{{ $task->id }} {{ $task->name }}</h1>
                </div>
                <div class="task-solution-description">
                <p>{!! $task->description !!}</p>
                </div>
                @auth()
                    <div id="task-container" class="js-editor-container" style=""></div>
                @else
                    <div class="editor-example" style="background-image: url('/image/editor-example.png')">
                        <div class="editor-example-banner">
                            <p>&nbsp;</p>
                            <p>Для решения заданий пожалуйста</p>
                            <p><a href="/register" class="editor-example-link">зарегистрируйтесь</a> или <a href="/login" class="editor-example-link">войдите</a></p>
                        </div>
                    </div>
                @endauth
                <div class="check-solution">
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                    <button class="button btn-normal @auth() check-solution-btn @endauth">Отправить</button>
                </div>
                <div class="task-delimiter"></div>
                <div class="check-solution-result">
                    <div><p>Информация о запросе:</p></div>
                    <div>
                        <div class="task-solution-result-title">...</div>
                        <div class="task-solution-result-content">...</div>
                    </div>
                </div>
                <div>
                    @include('v2.tasks._partials.solution-table-test')
                </div>
                <script>
                    window.taskAutocompletion = ['products', 'clients', 'id', 'name', 'product_id', 'client_id'];
                </script>

            </div>
        </div>

        <div class="side-bar right-sidebar">
            @include('v2.components.user-task-rating')
            @include('v2.components.article-preview')
            @include('v2.components.goto-feedback')
        </div>
    </div>
@auth()
    @vite('resources/js/editor/editor.js')
@endauth
@endsection
