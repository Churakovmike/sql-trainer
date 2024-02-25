@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="main-container-header"><h1>О проекте</h1></div>
            <div class="pretty-container">
                <div class="page-about">
                    <p>Привет! Спасибо что зашли на наш проект!</p>
                    <p>
                        Мы команда энтузиастов, которые создают обучающие и социальные проекты в свое свободное время.
                    </p>
                    <h2>1. Что такое sql-trainer.com</h2>
                    <p>sql-trainer.com - это образовательная платформа для изучения SQL. На проекте можно решать задачи при помощи sql-тренажера, проходить тесты, изучать технические статьи.</p>
                    <h2>2. Обработка персональных данных</h2>
                    <p>Для регистрации на платформе нужен только <strong>email.</strong> Платформа не имеет и не планирует иметь партнеров чтобы передавать имеющиеся email адреса.</p>
                    <h2>3. Собираемые куки (cookies)</h2>
                    <h3>3.1.Куки необходимые для работы платформы</h3>
                    <p>Для работы платформы требуются следующие куки:</p>
                    <ol>
                        <li><strong>sql_trainer_session</strong> - для того чтобы пускать пользователей в личный кабинет.</li>
                        <li><strong>XSRF-TOKEN</strong> - для проверки подлинности http запросов.</li>
                    </ol>
                    <h3>3.2.Куки поисковых систем</h3>
                    <p>Мы используем следующие счетчики на платформе:</p>
                    <ol>
                        <li>Yandex</li>
                        <li>Google</li>
                    </ol>
                    <h4>4. Контакты</h4>
                    <p>
                        Поддержка проекта <a href="mailto:mail@mail.com">mail@mail.com</a>
                    </p>
                    <h3>5. Постскриптум</h3>
                    <p>
                        Спасибо, что выбираете нас!
                    </p>
                </div>
            </div>

        </div>


        <div class="side-bar right-sidebar">
            @for($i = 0; $i <= 2; $i++)
                <div class="widget">
                    <div class="widget-title"><h3>Новости проекта</h3></div>
                    <div class="widget-content-delimiter"></div>
                    <div class="widget-content">
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                        <div class="widget-content-item">
                            <a class="widget-link" href="/home/v2">Добавлены новые задания в раздел</a>
                        </div>
                    </div>
                    {{--            <div class="widget-content-delimiter"></div>--}}
                    <div class="widget-footer">
                        <a class="widget-link" href="#">К списку новостей</a>
                    </div>
                </div>
            @endfor
        </div>
    </div>
@endsection
