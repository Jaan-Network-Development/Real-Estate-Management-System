@props(['title', 'crumbs' => [], 'subtitle' => null])
<div class="glass flex flex-wrap items-center justify-between gap-3 px-5 py-4" style="margin-bottom:16px;">
    <div style="min-width:0;">
        @if($crumbs)
            <x-breadcrumb :items="$crumbs" />
        @endif
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:22px;font-weight:700;letter-spacing:-0.01em;margin:0;">{{ $title }}</h1>
        @if($subtitle)
            <div style="font-size:13px;color:#526071;margin-top:4px;">{{ $subtitle }}</div>
        @endif
    </div>
    @if($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
