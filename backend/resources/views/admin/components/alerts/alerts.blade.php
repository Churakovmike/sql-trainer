@php
    $errorMessage = \Illuminate\Support\Facades\Session::pull(\App\Shared\Session\SessionKeys::ERROR_MESSAGE->value) ?? 'test';
    $successMessage = \Illuminate\Support\Facades\Session::pull(\App\Shared\Session\SessionKeys::SUCCESS_MESSAGE->value) ?? 'test';
@endphp
<div class="row">
    @if ($errorMessage)
        <div class="alert alert-danger" role="alert">
            {{ $errorMessage }}
        </div>
    @endif
    @if ($successMessage)
        <div class="alert alert-success" role="alert">
            {{ $successMessage }}
        </div>
    @endif
</div>
