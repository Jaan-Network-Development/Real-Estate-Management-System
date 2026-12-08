@props(['name', 'type' => 'text', 'value' => null])
@php $val = old($name, $value); @endphp
<input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $val }}"
    {{ $attributes->merge(['style' => 'width:100%;height:36px;border-radius:999px;border:1px solid #D3DCE6;padding:0 12px;font-size:13px;color:#111827;background:#FFFFFF;']) }}>
@error($name)
    <div style="color:#B42318;font-size:12px;margin-top:4px;">{{ $message }}</div>
@enderror
