<div class="mb-3">
    <label for="{{ $name }}" class="form-label">{{ $description }}</label>
    <textarea
        class="form-control {{-- is-invalid --}} {{ $class ?? '' }}"
        id="{{ $name }}"
        placeholder="Required example textarea"
        name="{{ $name }}"
        {{ $attributes ?? 'required' }}
    >{{ $value ?? '' }}</textarea>
    @error($name)
    <div id="{{ $name }}" class="invalid-feedback">{{ $message }}
    </div>
    @enderror
</div>
