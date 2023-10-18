<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Админ панель sql</title>
    <link rel="icon" href="/favicon.png" type="image/x-icon">
    <link href="/css/bootstrap.css" rel="stylesheet">
    <script src="/js/bootstrap.js"></script>
</head>

<body>
<main>
    <div class="container-fluid">
        <div class="row flex-nowrap">
            @include('admin.components.sidebars.sidebar')

            @yield('content')
        </div>
    </div>


</main>
</body>
</html>
