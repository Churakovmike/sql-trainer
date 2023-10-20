<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Task[] $tasks */ ?>
@extends('layouts.base')

@section('content')
    <div class="task-list-page__content content">
        <div class="bread-crumbs task-list-page__crumbs"> Главная/Задания/Список заданий/Создание таблиц</div>
        <div class="task-list-page__tasks">
            <div class="task-list-page__table task-list border">
                <div class="wrapper">
                    @foreach($tasks as $task)
                        <div class="task-item">
                            <p class="task-item__title">{{ $task->name }}</p>
                            <div class="task-item__right">
                                @if(count($task->usersTask) > 0)
                                    <p class="task-item__count">✔</p>
                                @endif
                                <a href="{{ "tasks/$task->id" }}" class="button task-item__button">
                                    <img src="/image/arrow.svg" alt="arrow">
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="filter-list border">
                <div class="filter-list__content">
                    <div class="filter-list__hide"><input type="checkbox">
                        <p>Скрыть пройденные</p></div>
                    <select class="select border" v-model="">
                        <option class="select__title" disabled="" value="">Выбрать категорию</option>
                        <option class="select__item">Категория</option>
                    </select></div>
                <button class="button filter-list__button"> Применить</button>
            </div>
        </div>

        {{ $tasks->links() }}

    </div>
@endsection
