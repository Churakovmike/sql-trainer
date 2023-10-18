<?php /** @var \App\Models\Task $task */ ?>
@php
    $task = isset($task) && !is_null($task) ? $task : null;
    $url = $task
     ? \App\Shared\Urls\UrlGenerator::generateAdminUrl("tasks/$task->id")
     : \App\Shared\Urls\UrlGenerator::generateAdminUrl("tasks/create");
@endphp

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Задания / @if ($task) {{ $task->id }}: {{ $task->name }} @else Создание @endif</h3>

        <form method="POST" action="{{ $url }}">

            @include('admin.components.forms.input', [
	            'name' => 'name',
	            'description' => 'Название задания',
	            'type' => 'text',
	            'value' => $task ? $task->name : $postData['name'] ?? '',
            ])

            @include('admin.components.forms.textarea', [
                'name' => 'description',
	            'description' => 'Описание задания',
	            'value' => $task ? $task->description : $postData['description'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'complexity',
                'description' => 'Сложность задания',
                'type' => 'number',
                'value' => $task ? $task->complexity : $postData['complexity'] ?? '',
            ])

            @include('admin.components.forms.input', [
                'name' => 'vip',
                'description' => 'VIP',
                'type' => 'number',
                'value' => $task ? $task->vip : $postData['vip'] ?? 0,
            ])

            @include('admin.components.forms.select', [
				'name' => 'category_id',
				'description' => 'Категория',
				'selected' => $task ? $task->category_id : $postData['category_id'] ?? '',
				'mainOption' => 'Выберите категорию',
				'options' => $categories,
            ])

            @include('admin.components.forms.select', [
			    'name' => 'type',
			    'description' => 'Тип задания',
			    'selected' => $task ? $task->type : $postData['type'] ?? '',
			    'mainOption' => 'Выберите тип задания',
			    'options' => [
					['value' => 0, 'name' => 'Тип 1'],
					['value' => 1, 'name' => 'Тип 2'],
					['value' => 2, 'name' => 'Тип 3'],
					['value' => 3, 'name' => 'Тип 4'],
                ],
            ])

            <button type="submit" class="btn btn-primary">@if($task)
                    Обновить
                @else
                    Создать
                @endif</button>
        </form>
    </div>

@endsection
