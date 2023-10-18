<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Task[] $tasks */ ?>

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Задания</h3>
        <table class="table table-hover">
            <thead>
            <th scope="col">#</th>
            <th scope="col">Название</th>
            <th scope="col">Сложность</th>
            <th scope="col">Категория</th>
            <th scope="col">Описание</th>
            <th scope="col">Тип</th>
            <th scope="col">VIP</th>
            <th scope="col">Дата создания</th>
            <th scope="col">Дата обновления</th>
            <th scope="col">Управление</th>
            </thead>
            <tbody>
            @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->name }}</td>
                    <td>{{ $task->complexity }}</td>
                    <td>{{ $task->category->name }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->type }}</td>
                    <td>{{ $task->vip }}</td>
                    <td>{{ $task->created_at }}</td>
                    <td>{{ $task->updated_at }}</td>
                    <td><a href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("tasks/$task->id") }}">Перейти</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="row justify-content-md-center">
                <div class="col-md-auto">
                    {{ $tasks->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
