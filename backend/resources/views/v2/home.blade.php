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
        <div class="header-links-item active"><a href="#" class="menu-link">Задания</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Тесты</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Справочник</a></div>
        <div class="header-links-item"><a href="#" class="menu-link">Ссылка</a></div>
    </div>
    <div class="header-auth">
        <div class="auth-required"><a href="#" class="menu-link">Регистрация</a></div>
    </div>
</div>
<div class="content">
    <div class="side-bar">
        left-side bar
    </div>
    <div class="main-container">
        <div class="breadcrumbs">
            <a class="breadcrumb-link" href="#">Главная</a> /
            <a class="breadcrumb-link" href="#">Список заданий</a> /
            <a class="breadcrumb-link" href="#">Задание №1</a>
        </div>
        <div class="main-container-header"><h1>Список заданий</h1></div>
        <div class="task-list">
            @for($i = 1; $i <= 11; $i++)
            <a href="#" class="task-card">
                <div class="task-card-title-container">
                    <div class="task-card-title">#{{ $i }} Вывести имена всех людей, которые есть в базе данных магазина</div>
                    <div class="task-card-marks"><img src="/image/success-icon.svg"></div>
                </div>

                <div class="task-card-content-delimiter"></div>
                <div class="task-card-footer">
                    <div class="task-card-rating">
                        <img src="/image/star-yellow.svg" alt="">
                        <img src="/image/star-yellow.svg" alt="">
                        <img src="/image/star-grey.svg" alt="">
                        <img src="/image/star-grey.svg" alt="">
                        <img src="/image/star-grey.svg" alt="">
                    </div>
                    <div class="task-card-category">Задачи с собеседований</div>
                    <div class="task-card-stats">Пользователей решило: 10</div>
                </div>
            </a>
            @endfor
        </div>
    </div>
    <div class="side-bar">
        right-side bar
    </div>
</div>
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
