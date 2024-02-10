<?php /** @var \App\Models\Task $task */ ?>
@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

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
@auth()
    @vite('resources/js/editor/editor.js')
@endauth
@endsection
