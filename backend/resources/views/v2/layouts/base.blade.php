<!DOCTYPE html>
<html lang="ru">
<head>
    <title>SQL trainer</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="yandex-verification" content="292938b4d4c205c1" />
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="manifest" href="/site.webmanifest" />
    <link rel="canonical" href="https://sql-trainer.com">
    @yield('seo-meta')
    @yield('opengraph')
    @vite('resources/css/app.css')
    @yield('css')
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KGLFTBLP"
                  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<div class="header">
    <div class="header-logo">
        <div class="header-logo-container">
            <a href="/" class="logo-link menu-link"><img class="logo" src="/image/svg.svg" alt="sql-trainer logo" height="20px" width="150px"></a>
        </div>
    </div>
    <div class="header-links">
        @foreach(\App\Shared\View\Links\HeaderLinks::getHeaderLinks() as $linkItem)
            <div class="header-links-item @if($linkItem['isActive']) active @endif"><a
                    href="{{ route($linkItem['route']) }}" class="menu-link">{{ $linkItem['label'] }}</a></div>
        @endforeach
    </div>
    <div class="header-auth">
        @auth()
            <div class="header-links-item"><a href="/profile" class="menu-link auth-link">Профиль</a></div>
            <div class="header-links-item"><a href="{{ route('logout') }}" class="menu-link auth-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Выход</a>
            </div>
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
            <div class="footer-link-container"><a class="footer-links" href="/pages/about">О проекте</a></div>
        </div>
        <div class="footer-column">
            <div class="footer-link-container"><a class="footer-links" href="#"></a></div>
        </div>
        <div class="footer-column">
            <div class="footer-link-container"><a class="footer-links" href="/pages/terms">Пользовательское соглашение</a></div>
        </div>
    </div>
    <div class="footer-row site-footer">
        <span class="footer-text">SQL-TRAINER 2024</span>
    </div>
</div>
@csrf
@vite('resources/js/app.js')

<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(96696760, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true
    });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/96696760" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-KGLFTBLP');</script>
<!-- End Google Tag Manager -->

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-24YWD45E5H"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-24YWD45E5H');
</script>

</body>
</html>
