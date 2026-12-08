@php
    [$emoji, $tint] = [
        'house' => ['🏡', '#FEF3C7'], 'villa' => ['🏡', '#FEF3C7'], 'land' => ['🌿', '#DCFCE7'],
        'apartment' => ['🏢', '#DBEAFE'], 'condominium' => ['🏙️', '#E0F2FE'], 'commercial' => ['🏬', '#F3E8FF'],
    ][$property->type] ?? ['🏠', '#F1F5F9'];
@endphp
<span aria-hidden="true" style="width:40px;height:40px;border-radius:14px;background:{{ $tint }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ $emoji }}</span>
