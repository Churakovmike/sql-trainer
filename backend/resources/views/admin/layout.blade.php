<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Админ панель sql</title>
    <link rel="icon" href="/favicon.png" type="image/x-icon">
    <link href="/css/bootstrap.css" rel="stylesheet">
    <script src="/js/bootstrap.js"></script>
    <script src="/superpower/index.js"></script>
    @yield('header-extensions')
</head>

<body>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            @include('admin.components.sidebars.sidebar')

            <div class="col py-3">
                @include('admin.components.alerts.alerts')

                @yield('content')
            </div>

        </div>
    </div>
</main>
</body>
</html>
