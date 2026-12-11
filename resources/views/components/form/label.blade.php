@props(['for' => null, 'required' => false])
<label @if($for) for="{{ $for }}" @endif style="display:block;font-size:13px;font-weight:600;color:#111827;margin-bottom:6px;">{{ $slot }}@if($required)<span aria-hidden="true" style="color:#B42318;margin-left:3px;">*</span>@endif</label>
