@props(['label', 'name', 'type' => 'text', 'value' => null, 'required' => false])
<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @required($required)>
</div>
