@props(['name', 'rows' => 4])
<textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows }}"
    {{ $attributes->merge(['style' => 'width:100%;border-radius:16px;border:1px solid #D3DCE6;padding:10px 12px;font-size:13px;color:#111827;background:#FFFFFF;font-family:inherit;']) }}>{{ old($name, $slot) }}</textarea>
@error($name)
    <div style="color:#B42318;font-size:12px;margin-top:4px;">{{ $message }}</div>
@enderror
