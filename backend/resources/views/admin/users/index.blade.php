<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\User[] $users */ ?>

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Пользователи</h3>
        <table class="table table-hover">
            <thead>
            <th scope="col">#</th>
            <th scope="col">Имя</th>
            <th scope="col">Email</th>
            <th scope="col">Дата подтверждения почты</th>
            <th scope="col">VIP</th>
            <th scope="col">Роль</th>
            <th scope="col">Дата создания</th>
            <th scope="col">Дата обновления</th>
            <th scope="col">Управление</th>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->email_verified_at }}</td>
                    <td>{{ $user->vip }}</td>
                    <td>{{ $user->role ?? 'user' }}</td>
                    <td>{{ $user->created_at }}</td>
                    <td>{{ $user->updated_at }}</td>
                    <td><a href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("users/$user->id") }}">Перейти</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="row justify-content-md-center">
                <div class="col-md-auto">
                    {{ $users->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
