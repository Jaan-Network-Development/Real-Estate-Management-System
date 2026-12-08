@props(['name', 'options' => [], 'value' => null, 'placeholder' => null])
@php $selected = old($name, $value); @endphp
<select name="{{ $name }}" id="{{ $name }}"
    {{ $attributes->merge(['style' => 'width:100%;height:36px;border-radius:999px;border:1px solid #D3DCE6;padding:0 32px 0 14px;font-size:13px;color:#111827;background:#FFFFFF;']) }}>
    @if($placeholder)
        <option value="">{{ $placeholder }}</option>
    @endif
    @foreach($options as $optValue => $optLabel)
        <option value="{{ $optValue }}" @selected((string) $selected === (string) $optValue)>{{ $optLabel }}</option>
    @endforeach
</select>
@error($name)
    <div style="color:#B42318;font-size:12px;margin-top:4px;">{{ $message }}</div>
@enderror
