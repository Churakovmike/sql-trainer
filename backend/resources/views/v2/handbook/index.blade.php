@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="main-container-header"><h1>Справочник</h1></div>
            <div class="pretty-container">
                <div class="page-about">
                    <p>Раздел уже в разработке! Попробуйте зайти попозже!</p>
                </div>
            </div>

        </div>

        <div class="side-bar right-sidebar">
            @include('v2.components.article-preview')
        </div>
    </div>
@endsection
