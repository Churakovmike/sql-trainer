<?php /** @var \App\Models\User $user */ ?>
@php
    $user = isset($user) && !is_null($user) ? $user : null;
    $url = $user
     ? \App\Shared\Urls\UrlGenerator::generateAdminUrl("users/$user->id")
     : \App\Shared\Urls\UrlGenerator::generateAdminUrl("users/create");
@endphp

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Пользователи / {{ $user?->email }}</h3>

        <form method="POST" action="{{ $url }}">

            @include('admin.components.forms.input', [
	            'name' => 'name',
	            'description' => 'Имя пользователя',
	            'type' => 'text',
	            'value' => $user ? $user->name : $postData['name'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'email',
                'description' => 'Email',
                'type' => 'email',
                'value' => $user ? $user->email : $postData['email'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'password',
                'description' => 'Пароль',
                'type' => 'password',
            ])

            @include('admin.components.forms.input', [
                'name' => 'vip',
                'description' => 'VIP',
                'type' => 'number',
                'value' => $user ? $user->vip : $postData['vip'] ?? 0,
            ])

            @include('admin.components.forms.select', [
			    'name' => 'role',
			    'description' => 'Роль',
			    'selected' => $user ? $user->role : $postData['role'] ?? '',
			    'mainOption' => 'Выберите роль',
			    'options' => [
					['value' => 'user', 'name' => 'user'],
					['value' => 'admin', 'name' => 'admin'],
                ],
            ])

            @csrf

            <button type="submit" class="btn btn-primary">@if($user)
                    Обновить
                @else
                    Создать
                @endif</button>
        </form>
    </div>

@endsection
