<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Feedback[] $feedbacks */ ?>

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Категории</h3>
        <table class="table table-hover">
            <thead>
            <th scope="col">#</th>
            <th scope="col">Краткое описание</th>
            <th scope="col">email</th>
            <th scope="col">user_id</th>
            <th scope="col">Дата создания</th>
            <th scope="col">Управление</th>
            </thead>
            <tbody>
            @foreach($feedbacks as $feedback)
                <tr>
                    <td>{{ $feedback->id }}</td>
                    <td>{{ $feedback->feedback_title }}</td>
                    <td>{{ $feedback->email }}</td>
                    <td>{{ $feedback->user_id }}</td>
                    <td>{{ $feedback->created_at }}</td>
                    <td><a href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("feedback/$feedback->id") }}">Перейти</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="row justify-content-md-center">
                <div class="col-md-auto">
                    {{ $feedbacks->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
