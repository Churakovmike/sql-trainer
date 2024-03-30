@extends('v2.layouts.base')

@section('content')
    <div class="content">
        <div class="side-bar left-sidebar"></div>

        <div class="main-container">
            <div class="main-container-header"><h1>Обратная связь</h1></div>
            <div class="pretty-container">
                <div class="feedback-page">
                    @if(isset($message))
                        <div class="success">{{ $message }}</div>
                        <br>
                        <div><a class="feedback-link" href="/feedback">Отправить еще</a></div>
                    @else
                    <form action="/feedback" method="POST">
                        <div class="form-input">
                            <label for="feedback_title">Краткое описание</label>
                            <input type="feedback_title" name="feedback_title" id="feedback_title" class="input fullsize-form-elem" required maxlength="255"/>
                        </div>
                        <div class="form-input">
                            <label for="feedback">Опишите в форме ниже свое предложение или проблему</label>
                            <textarea name="feedback" id="feedback" class="textarea fullsize-form-elem" rows="20" cols="40" required maxlength="2048"></textarea>
                        </div>
                        <div class="form-input">
                            <label for="email">Email для ответа (можно не заполнять если ответ не нужен)</label>
                            <input type="email" name="email" id="email" class="input fullsize-form-elem"/>
                        </div>
                        <div class="form-input">
                            @csrf
                        </div>
                        <div class="form-input">
                            <button type="submit" class="button btn-normal input fullsize-form-elem">Отправить</button>
                        </div>

                    </form>
                    @endif
                </div>
            </div>

        </div>

        <div class="side-bar right-sidebar">

        </div>
    </div>
@endsection
