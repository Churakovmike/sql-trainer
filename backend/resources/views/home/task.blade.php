<?php /** @var \App\Models\Task $task */ ?>
@extends('layouts.base')

@section('css')
    <link rel="stylesheet" href="/css/codemirror.css">
    <link rel="stylesheet" href="/css/show-hint.css">
@endsection

@section('content')
    <div class="task-page__wrapper content">
        @include('components.breadcrumbs')
        <div class="task-page__content">
            <div class="task-page__task">
                <div class="do-task task-page__do-task"><h2 class="do-task__title">{{ $task->name }}</h2>
                    @if(auth()->check())
                        <p class="do-task__text">{!! $task->description !!}</p>
                    @else
                        <p>Описание задания доступно только зарегистрированным пользователям!</p>
                        <p>Пройдите <a class="text-links" href="/register">регистрацию</a> или <a class="text-links" href="/login">войдите</a> в свой аккаунт.</p>
                    @endif
                    <div class="invalid-solution error-solution-message">Введите запрос</div>
<textarea class="textarea" name="code" id="code">
# type your code here...
# select id, name, price from products;
</textarea>
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                </div>
                @if(auth()->check())
                    <button class="button checkSolution"> Проверить</button>
                @else
                    <div class="register-button-container">
                        <a href="/login" class="button to-register-button"> Вход</a>
                        <a href="/register" class="button to-register-button"> Регистрация</a></div>
                @endif

                @include('home._partial.solution-table')
            </div>
            <div class="task-page__info"><h3 class="task-page__info-title">Материалы</h3>
                <div class="task-page__info-text">
                    @if(auth()->check())
                        {!! $task->tasksMaterial->content !!}
                    @else
                        Материалы по заданию доступны только зарегистрированным пользователям!
                    @endif
                </div>
                @if (auth()->check())
                    <button class="button task-page__download"> Скачать SQL-код</button>
                @else

                @endif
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
