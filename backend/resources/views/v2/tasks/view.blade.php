<?php /** @var \App\Models\Task $task */ ?>
@extends('v2.layouts.base')
@php($text = str_repeat('Тут пачка отформатированного текста.', 20))

@section('content')
{{--    @vite('resources/js/tasks/index.js')--}}
{{--    @vite('resources/css/tasks/task-editor.css')--}}

    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="breadcrumbs">
                <a class="breadcrumb-link" href="#">Главная</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="#">Список заданий</a> &nbsp;/&nbsp;
                <a class="breadcrumb-link" href="#">Задание №1</a>
            </div>

            <h1>#{{ $task->id }} {{ $task->name }}</h1>
            <p>{!! $task->description !!}</p>
{{--            <div class="invalid-solution error-solution-message">Введите запрос</div>--}}
{{--            <textarea class="textarea" name="code" id="code">--}}
{{--# type your code here...--}}
{{--# select id, name, price from products;--}}
{{--</textarea>--}}
{{--            <input type="hidden" name="task_id" value="{{ $task->id }}">--}}
{{--            <button class="button checkSolution"> Проверить</button>--}}

            <div id="container" style="height: 100%"></div>

            <div class="task-editor" style="width: 200px">
                <div class="editor" id="editor"></div>
            </div>
        </div>
        @vite('resources/js/editor/editor.js')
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
