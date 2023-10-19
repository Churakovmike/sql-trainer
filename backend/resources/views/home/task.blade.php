<?php /** @var \App\Models\Task $task */ ?>
@extends('layouts.base')

@section('css')
    <link rel="stylesheet" href="/css/codemirror.css">
    <link rel="stylesheet" href="/css/show-hint.css">
@endsection

@section('content')
    <div class="task-page__wrapper content">
        <div class="bread-crumbs"> Главная/Задания/Список заданий/Создание таблиц/Задание</div>
        <div class="task-page__content">
            <div class="task-page__task">
                <div class="do-task task-page__do-task"><h2 class="do-task__title">{{ $task->name }}</h2>
                    <p class="do-task__text">{{ $task->description }}</p>
                    <div class="invalid-solution">Введите запрос</div>
                    <textarea class="textarea border" name="code" id="code">-- SQL Mode for CodeMirror
SELECT SQL_NO_CACHE DISTINCT
		@var1 AS `val1`, @'val2', @global.'sql_mode',
		1.1 AS `float_val`, .14 AS `another_float`, 0.09e3 AS `int_with_esp`,
		0xFA5 AS `hex`, x'fa5' AS `hex2`, 0b101 AS `bin`, b'101' AS `bin2`,
		DATE '1994-01-01' AS `sql_date`, { T "1994-01-01" } AS `odbc_date`,
		'my string', _utf8'your string', N'her string',
        TRUE, FALSE, UNKNOWN
	FROM DUAL
	-- space needed after '--'
	# 1 line comment
	/* multiline
	comment! */
	LIMIT 1 OFFSET 0;</textarea>
                    <input type="hidden" name="task_id" value="{{ $task->id }}">
                </div>
                <button class="button checkSolution"> Проверить</button>
            </div>
            <div class="task-page__info"><h3 class="task-page__info-title">Материалы</h3>
                <div class="task-page__info-text">
                    {{ $task->description }}
                </div>
                <button class="button task-page__download"> Скачать SQL-код</button>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="/js/codemirror.js"></script>
    <script src="/js/matchbrackets.js"></script>
    <script src="/js/sql.js"></script>
    <script src="/js/show-hint.js"></script>
    <script src="/js/sql-hint.js"></script>
@endsection
