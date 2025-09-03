@props(['name', 'value'])
<textarea class="form-control @error($namae) is-invalid @enderror"
name="{{ $name }}"><?= old($name, isset($value) ? $value : '') ?></textarea>
@error($name)
<div class="invalid-feedback">
    {{ $message }}
</div>
@enderror