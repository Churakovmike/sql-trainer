<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Task[] $tasks */ ?>
@extends('v2.layouts.base')
@section('seo-meta')
    <meta name="description" content="Список заданий по SQL">
@endsection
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
                    <div class="task-card-category">{{ $task->category->name }}</div>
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
        @include('v2.components.article-preview')
        @include('v2.components.goto-feedback')
    </div>
</div>
@endsection
