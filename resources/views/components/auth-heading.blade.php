@props(['title', 'icon' => null])
@if($icon)
    <span class="mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-[#ECFCCB] text-[#3F6212]"><x-icon :name="$icon" width="22" height="22" /></span>
@endif
<h1 class="font-heading text-[28px] font-bold leading-tight tracking-tight">{{ $title }}</h1>
<p class="mb-6 mt-2 text-sm text-slate-500">{{ $slot }}</p>
