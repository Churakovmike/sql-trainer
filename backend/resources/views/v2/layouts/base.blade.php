<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQL trainer</title>
    @vite('resources/css/app.css')
</head>

<body class="">

<div class="header">
    <div class="header-logo">
        <div class="header-logo-container">
            <a href="#" class="logo-link menu-link"><img class="logo" src="/image/svg.svg"></a>
        </div>
    </div>
    <div class="header-links">
        <div class="header-links-item active"><a href="{{ route('tasks.index') }}" class="menu-link">Задания</a></div>
        <div class="header-links-item"><a href="{{ route('articles.index') }}" class="menu-link">Статьи</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Новости</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Тесты</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Справочник</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">О проекте</a></div>
    </div>
    <div class="header-auth">
        @auth()
            <div class="header-links-item"><a href="/profile" class="menu-link auth-link">Профиль</a></div>
            <div class="header-links-item"><a href="{{ route('logout') }}" class="menu-link auth-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выход</a></div>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        @endauth
        @guest()
            <div class="header-links-item"><a href="/login" class="menu-link auth-link">Вход</a></div>
            <div class="header-links-item"><a href="/register" class="menu-link auth-link">Регистрация</a></div>
        @endguest

    </div>
</div>

@yield('content')

<div class="footer">
    <div class="footer-row">
        <div class="footer-column">
            <div class="footer-link-container"><a class="footer-links" href="#">Пользовательское соглашение</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Собираемые куки</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Инструкция по использованию</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Контактная информация</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">О проекте</a></div>
        </div>
        <div class="footer-column">
            <div class="footer-link-container"><a class="footer-links" href="#">Пользовательское соглашение</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Собираемые куки</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Инструкция по использованию</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Контактная информация</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">О проекте</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">О проекте</a></div>
        </div>
        <div class="footer-column">
            <div class="footer-link-container"><a class="footer-links" href="#">Пользовательское соглашение</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Собираемые куки</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">Контактная информация</a></div>
            <div class="footer-link-container"><a class="footer-links" href="#">О проекте</a></div>
        </div>
    </div>
    <div class="footer-row"></div>
    <div class="footer-row site-footer">
        <span class="footer-text">SQL-TRAINER 2024</span>
    </div>
</div>

@vite('resources/js/app.js')
</body>
</html>
