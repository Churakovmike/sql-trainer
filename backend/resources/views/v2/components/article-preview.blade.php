@if(isset($randomArticle) && !is_null($randomArticle))
<div class="widget">
    <div class="widget-title"><h3>Случайная статья</h3></div>
    <div class="widget-content-delimiter"></div>
    <div class="widget-content">
        <div class="widget-content-item">
            {{ mb_strimwidth($randomArticle->description, 0, 200, '...') }}
        </div>
    </div>
    {{--            <div class="widget-content-delimiter"></div>--}}
    <div class="widget-footer">
        <a class="widget-link" href="{{ \App\Shared\Urls\UrlGenerator::generateUrlToArticle($randomArticle->chpu) }}">Читать дальше</a>
    </div>
</div>
@endif
