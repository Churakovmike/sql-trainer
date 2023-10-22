@if (\Illuminate\Support\Facades\Auth::check())
<section class="header">
    <div class="logo"><a href="/"><img src="/image/logo.png" alt="logo"></a></div>
    <div class="navigation">
        <div class="navigation__content">
            <ul class="nav navigation__list" style="display: none;">
                <li class="nav-item">Главная</li>
            </ul>
            <ul class="nav navigation__list">
                <li class=""><a href="/tasks" class="nav-item">Задания</a></li>
            </ul>
            <ul class="nav navigation__list" style="display: none;">
                <li class="nav-item">Аккаунт</li>
                <li class="nav-item">Выход</li>
            </ul>
            <ul class="nav navigation__list navigation__profile">
                <li class=""><a class="nav-item" href="/profile">Аккаунт</a></li>
                <li class=""><a class="nav-item" href="{{ route('logout') }}"  onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выход</a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </ul>
        </div>
    </div>
    <button class="icon" type="button" ismenuopen="false">
        <div class="icon__wrapper">
            <div class="icon__menu"></div>
        </div>
    </button>
</section>

@else
    <section class="header">
        <div class="logo"><a href="/"><img src="/image/logo.png" alt="logo"></a></div>
        <div class="navigation">
            <div class="navigation__content">
                <ul class="nav navigation__list" style="display: none;">
                    <li class="nav-item">Главная</li>
                </ul>
                <ul class="nav navigation__list">
                    <li class=""><a href="/tasks" class="nav-item">Задания</a></li>
                </ul>
                <ul class="nav navigation__list" style="display: none;">
                    <li class="nav-item">Аккаунт</li>
                    <li class="nav-item">Выход</li>
                </ul>
                <ul class="nav navigation__list navigation__profile">
                    <li class=""><a class="nav-item" href="/login">Вход</a></li>
                    <li class=""><a class="nav-item" href="/register">Регистрация</a></li>
                </ul>
            </div>
        </div>
        <button class="icon" type="button" ismenuopen="false">
            <div class="icon__wrapper">
                <div class="icon__menu"></div>
            </div>
        </button>
    </section>
@endif
