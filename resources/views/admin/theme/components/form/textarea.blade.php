<textarea
    class="form-control input-sm {{ $value['class'] ?? '' }}"
    id="input{{ $value['key'] }}"
    name="opsi[{{ $value['key'] }}]"
    rows="3"
    placeholder="{{ $value['placeholder'] ?? '' }}"
    {{ $value['readonly'] ?? '' }}
    {!! is_string($value['attributes'] ?? '') ? $value['attributes'] : '' !!}
>{{ $value['default'] ?? ($default ?? '') }}</textarea>
