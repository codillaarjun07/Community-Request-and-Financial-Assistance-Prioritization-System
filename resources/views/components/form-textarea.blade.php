@props(['label', 'name', 'value' => null, 'required' => false])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="4" @required($required)>{{ old($name, $value) }}</textarea>
</div>
