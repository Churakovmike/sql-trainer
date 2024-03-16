@extends('v2.layouts.base')
@section('seo-meta')
    <meta name="description" content="Бесплатный SQL-тренажер">
@endsection
@section('opengraph')
    <meta property="og:title" content="SQL-TRAINER - Бесплатный SQL тренажер"/>
    <meta property="og:description" content="Бесплатный SQL тренажер. Обучайся, готовься к собеседованиям, изучай возможности SQL!" />
    <meta property="og:image" content="https://sql-trainer.com/image/sql-trainer.jpg" />
    <meta property="og:url" content="https://sql-trainer.com/" />
    <meta property="og:site_name" content="SQL-TRAINER - Бесплатный SQL тренажер" />
    <meta property="og:type" content="website" />
    <meta property="og:image:alt" content="SQL-TRAINER - Бесплатный SQL тренажер"/>
    <meta property="og:image:width" content="186"/>
    <meta property="og:image:height" content="270"/>
    <meta name="twitter:title" content="SQL-TRAINER - Бесплатный SQL тренажер" />
    <meta name="twitter:description" content="Бесплатный SQL тренажер. Обучайся, готовься к собеседованиям, изучай возможности SQL!" />
    <meta name="twitter:image" content="https://sql-trainer.com/image/sql-trainer.jpg" />
    <meta name="twitter:card" content="summary_large_image" />
@endsection
@section('content')
    <div class="content">
        <div class="landing-container">
            <div class="landing-block">
                <div class="landing-block-main pretty-container">
                    <div class="landing-main-block-title">
                        <h1>Бесплатный SQL тренажер</h1>
                    </div>
                    <div class="landing-block-main-content">
                        <div class="landing-block__main landing-block-to-register-left">
                            <div class="landing-what-learn-q">
                                <p class="landing-inner-title">&#8250; Кому подойдет:</p>
                                <p>Программистам, аналитикам, QA-специалистам любого уровня, а также тем кто может быть не знаком с SQL.</p>
                            </div>
                            <div class="landing-what-learn-q">
                                <p class="landing-inner-title">&#8250; Чему научим:</p>
                                <p>Составлять запросы разного уровня сложности.</p>
                            </div>
                        </div>
                        <div class="landing-block__main landing-block-to-register">
                            <div class="" style="">
                                <p class="landing-inner-title">После регистрации вас ждет:</p>
                                <p>&#8250; Большое количество заданий</p>
                                <p>&#8250; Редактор с подсказками</p>
                                <p>&#8250; Отслеживание прогресса</p>
                            </div>
                            <div class="" style="">
                                @guest()
                                <a href="/register" class="button btn-normal">Регистрация</a>
                                @endguest
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="landing-block block-grey">
                <div class="landing-block-text ">
                    <div class="landing-block-title middle-h2">
                        <h2>Чему вы научитесь</h2>
                    </div>
                    <div class="landing-block-content">
                        <div class="landing-block__task-descriptions">
                            <div class="landing-what-learn">
                                <p class="landing-inner-title">&#10003; Написание основных SQL запросов</p>
                                <p>Познакомитесь с возможностями языка. Тренажер поможет применить знания на практике.</p>
                            </div>
                            <div class="landing-what-learn">
                                <p class="landing-inner-title">&#10003; Агрегирующие функции</p>
                                <p>Научитесь функции AVG, MIN, MAX и другие.</p>
                            </div>
                        </div>
                        <div class="landing-block__task-descriptions">
                            <div class="landing-what-learn">
                                <p class="landing-inner-title">&#10003; Тренировка объединения таблиц</p>
                                <p>При помощи различных JOIN научитесь склеивать результаты данные по таблицам, результатам запросов.</p>
                            </div>
                            <div class="landing-what-learn">
                                <p class="landing-inner-title">&#10003; Закрепление знаний</p>
                                <p>Одни и те же задания можно выполнять неограниченное количество раз.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="landing-block">
                <div class="landing-block-text pretty-container">
                    <div class="landing-block-title middle-h2-in-pretty">
                        <h2>Освойте написание SQL запросов с нуля или подготовьтесь к собеседованию</h2>
                    </div>
                    <div class="landing-block-content">
                        <div class="landing-block__task-descriptions">
                            <div><p class="landing-inner-text">&#8594;	Онлайн редактор с подсказками</p></div>
                            <div><p class="landing-inner-text">&#8594;	Возможность выгрузки структуры таблиц</p></div>
                            <div><p class="landing-inner-text">&#8594;	Задачи разделенные по сложности</p></div>
                        </div>
                        <div class="landing-block__task-descriptions">
                            <div><p class="landing-inner-text">&#8594;	Сохранение прогресса решения задач</p></div>
                            <div><p class="landing-inner-text">&#8594;	Реальные задачи с собеседований</p></div>
                            <div><p class="landing-inner-text">&#8594;	Постоянное обновление предлагаемых задач</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
