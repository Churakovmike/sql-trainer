<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <link rel="stylesheet" href="/css/style.css">
    @yield('css')
</head>
<body>
<div id="app" data-v-app="">
    <div class="app">
        <div class="main-page page-column">
            @include('components.header')

            @yield('content')

            @include('components.footer')
        </div>
    </div>
</div>
@yield('js')
<script src="/js/app.js"></script>
</body>
</html>
