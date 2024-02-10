<?php /** @var \App\Models\User $user */ ?>
@extends('v2.layouts.base')

@section('css')
    @vite('resources/css/profile/index.css')
@endsection

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="main-container-header"><h1>Основное</h1></div>
            <div class="profile-main pretty-container">
                <div class="profile-info">
                    <div class="profile-avatar">
                        <img src="/image/avatar.png" alt="avatar" class="profile-avatar-image">
                    </div>
                    <div class="profile-info-personal">
                        <div class="profile-personal-line">
                            <div class="profile-name">Имя на сайте: <span class="arial800">{{ $user->name }}</span></div>
                        </div>
                        <div class="profile-personal-line">
                            <div class="profile-email">Логин для входа: <span class="arial800">{{ $user->email }}</span></div>
                        </div>
                        <div class="profile-personal-line">
                            <div class="profile-created-at">Дата регистрации: <span class="arial800">{{ $user->created_at }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="main-container-header"><h1>Последние задания</h1></div>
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
                            <div class="task-card-stats">Пользователей решило: 10</div>
                        </div>
                    </a>
                @endforeach

                <nav class="task-pagination">
                    {{ $tasks->links() }}
                </nav>
            </div>


        </div>


        <div class="side-bar right-sidebar">
            @for($i = 0; $i <= 2; $i++)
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
