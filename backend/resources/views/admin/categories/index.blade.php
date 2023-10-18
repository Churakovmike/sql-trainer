<?php /** @var \Illuminate\Pagination\LengthAwarePaginator|\App\Models\Category[] $categories */ ?>

@extends('admin.layout')

@section('content')
    <div class="row p-5 gap-3">
        <h3>Категории</h3>
        <table class="table table-hover">
            <thead>
            <th scope="col">#</th>
            <th scope="col">Название</th>
            <th scope="col">Дата создания</th>
            <th scope="col">Дата обновления</th>
            <th scope="col">Управление</th>
            </thead>
            <tbody>
            @foreach($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->created_at }}</td>
                    <td>{{ $category->updated_at }}</td>
                    <td><a href="{{ \App\Shared\Urls\UrlGenerator::generateAdminUrl("categories/$category->id") }}">Перейти</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="row">
            <div class="row justify-content-md-center">
                <div class="col-md-auto">
                    {{ $categories->links() }}
                </div>

            </div>
        </div>
    </div>

@endsection
