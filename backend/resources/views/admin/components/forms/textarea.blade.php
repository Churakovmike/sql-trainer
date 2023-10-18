<div class="mb-3">
    <label for="validationTextarea" class="form-label">{{ $description }}</label>
    <textarea
        class="form-control {{-- is-invalid --}}"
        id="validationTextarea"
        placeholder="Required example textarea"
        name="{{ $name }}"
        required
    >{{ $value ?? '' }}</textarea>
    @error($name)
    <div id="{{ $name }}" class="invalid-feedback">{{ $message }}
    </div>
    @enderror
</div>
