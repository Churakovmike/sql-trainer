<?php /** @var \App\Models\Task $task */ ?>
@extends('layouts.base')

@section('content')
    <div class="task-page__wrapper content">
        <div class="bread-crumbs"> Главная/Задания/Список заданий/Создание таблиц/Задание</div>
        <div class="task-page__content">
            <div class="task-page__task">
                <div class="do-task task-page__do-task"><h2 class="do-task__title">{{ $task->name }}</h2>
                    <p class="do-task__text">{{ $task->description }}</p>
                    <textarea class="textarea border"></textarea>
                </div>
                <button class="button"> Проверить</button>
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
