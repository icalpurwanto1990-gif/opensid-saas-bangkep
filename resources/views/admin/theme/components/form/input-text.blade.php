<input
    type="text"
    class="form-control input-sm {{ $value['class'] ?? '' }}"
    id="input{{ $value['key'] }}"
    name="opsi[{{ $value['key'] }}]"
    placeholder="{{ $value['placeholder'] ?? '' }}"
    value="{{ $value['default'] ?? '' }}"
    {{ $value['readonly'] ?? '' }}
    {!! is_string($value['attributes'] ?? '') ? $value['attributes'] : '' !!}
>
