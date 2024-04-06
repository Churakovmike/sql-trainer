<?php /** @var \App\Models\Feedback $feedback */ ?>
@php

@endphp

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Фидбэк / @if($feedback) {{ $feedback->id }} @endif</h3>

        <form method="POST" action="#">


            @include('admin.components.forms.input', [
                'name' => 'feedback_title',
                'description' => 'Краткое описание',
                'type' => 'text',
                'value' => $feedback->feedback_title,
            ])

            @include('admin.components.forms.textarea', [
                'name' => 'feedback',
                'description' => 'Текст фидбэка',
                'value' => $feedback->feedback,
            ])

            @include('admin.components.forms.input', [
                'name' => 'email',
                'description' => 'email для обратной связи',
                'type' => 'text',
                'value' => $feedback->email,
            ])

            @include('admin.components.forms.input', [
                'name' => 'user_id',
                'description' => 'ID пользователя (если залогинен)',
                'type' => 'text',
                'value' => $feedback->user_id,
            ])

            @csrf

        </form>
    </div>

@endsection
