<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $description ?? '' }}</label>
    <input
        type="{{ $type ?? 'text' }}"
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}" name="{{ $name }}"
        placeholder="{{ $description ?? '' }}"
        value="{{ $value ?? '' }}"
    >
    @error($name)
    <div id="{{ $name }}" class="invalid-feedback">{{ $message }}
    </div>
    @enderror
</div>
