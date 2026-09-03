@props(['for' => null])
<label @if($for) for="{{ $for }}" @endif style="display:block;font-size:13px;font-weight:600;color:#0E1512;margin-bottom:6px;">{{ $slot }}</label>
