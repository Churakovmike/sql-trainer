<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Task[] $tasks */ ?>
@extends('v2.layouts.base')

@section('content')
<div class="content">
    <div class="side-bar left-sidebar"></div>
    <div class="main-container">
        <div class="breadcrumbs">
            <a class="breadcrumb-link" href="/">Главная</a> &nbsp;/&nbsp;
            <a class="breadcrumb-link" href="/tasks">Список заданий</a>
        </div>
        <div class="main-container-header"><h1>Список заданий</h1></div>
        <div class="task-list">
            @foreach($tasks as $task)
            <a href="{{ \App\Shared\Urls\UrlGenerator::generateUrlToTask($task->id) }}" class="task-card">
                <div class="task-card-title-container">
                    <div class="task-card-title">
                        #{{ $task->id }} : {{ $task->name }}
                    </div>
                    <div class="task-card-marks">
                        @if($task->relationLoaded('usersTask') && count($task->usersTask) > 0)
                            <img src="/image/success-icon.svg">
                        @endif
                    </div>
                </div>

                <div class="task-card-content-delimiter"></div>
                <div class="task-card-footer">
                    <div class="task-card-rating">
                        @for($i = 0; $i < 5; $i++)
                            @if ($task->complexity > $i)
                                <img src="/image/star-yellow.svg" alt="">
                            @else
                                <img src="/image/star-grey.svg" alt="">
                            @endif
                        @endfor
                    </div>
                    <div class="task-card-category">Задачи с собеседований</div>
                    <div class="task-card-stats">Пользователей решило: {{ $task->taskState ? $task->taskState->completion_count : 0 }}</div>
                </div>
            </a>
            @endforeach

            <nav class="task-pagination">
                {{ $tasks->links() }}
            </nav>
        </div>
    </div>
    <div class="side-bar right-sidebar">

        @include('v2.components.user-task-rating')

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
