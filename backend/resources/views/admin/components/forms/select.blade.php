<div class="mb-3">
    <select class="form-select" required aria-label="select example" name="{{ $name }}">
        @if ($mainOption)
            <option value="">{{ $mainOption }}</option>
        @endif
        @foreach($options as $option)
            <option
                value="{{ $option['value'] }}"
                @if ($selected == $option['value']) selected="selected" @endif
            >{{ $option['name'] }}</option>
        @endforeach
    </select>
    @error($name)
    <div id="{{ $name }}" class="invalid-feedback">{{ $message }}
    </div>
    @enderror
</div>
