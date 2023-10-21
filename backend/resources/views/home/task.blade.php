<?php /** @var \App\Models\Task $task */ ?>
@extends('layouts.base')

@section('css')
    <link rel="stylesheet" href="/css/codemirror.css">
    <link rel="stylesheet" href="/css/show-hint.css">
@endsection

@section('content')
    <div class="task-page__wrapper content">
        <div class="bread-crumbs"> Главная/Задания/Список заданий/Создание таблиц/Задание</div>
        <div class="task-page__content">
            <div class="task-page__task">
                <div class="do-task task-page__do-task"><h2 class="do-task__title">{{ $task->name }}</h2>
                    <p class="do-task__text">{{ $task->description }}</p>
                    <div class="invalid-solution error-solution-message">Введите запрос</div>
                    <textarea class="textarea" name="code" id="code">select * from products;</textarea>
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                </div>
                <button class="button checkSolution"> Проверить</button>

                @include('home._partial.solution-table')
            </div>
            <div class="task-page__info"><h3 class="task-page__info-title">Материалы</h3>
                <div class="task-page__info-text">
                    {{ $task->description }}
                </div>
                <button class="button task-page__download"> Скачать SQL-код</button>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="/js/codemirror.js"></script>
    <script src="/js/matchbrackets.js"></script>
    <script src="/js/sql.js"></script>
    <script src="/js/show-hint.js"></script>
    <script src="/js/sql-hint.js"></script>
@endsection
