<?php /** @var \App\Models\Category $category */ ?>
@php
$category = (isset($category) && !is_null($category)) ? $category : null;
$url = $category
 ? \App\Shared\Urls\UrlGenerator::generateAdminUrl("categories/$category->id")
 : \App\Shared\Urls\UrlGenerator::generateAdminUrl("categories/create");
@endphp

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Категории / @if($category) {{ $category->name }} @endif</h3>

        <form method="POST" action="{{ $url }}">
        <div class="mb-3">
            <label for="categoryName" class="form-label">Имя категории</label>
            <input type="text" class="form-control @error('categoryName') is-invalid @enderror" id="categoryName" name="categoryName" placeholder="Имя категории" value="@if($category) {{$category->name}} @endif">
            @error('categoryName')
            <div id="categoryName" class="invalid-feedback">{{ $message }}
            </div>
            @enderror
        </div>

        @include('admin.components.forms.input', [
            'name' => 'uniqId',
            'description' => 'Уникальный идентификатор для обновления через консоль',
            'type' => 'text',
            'value' => $category ? $category->uniqId : $postData['uniqId'] ?? '',
        ])

        @csrf


            <button type="submit" class="btn btn-primary">@if($category) Обновить @else Создать @endif</button>
        </form>
    </div>

@endsection
