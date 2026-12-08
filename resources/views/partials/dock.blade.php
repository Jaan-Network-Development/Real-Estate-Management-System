@php
    $items = collect([
        ['dashboard.view', 'admin.dashboard', 'admin.dashboard', 'home', 'Dashboard'],
        ['properties.view', 'admin.properties.index', 'admin.properties.index', 'grid', 'Properties'],
        ['properties.manage', 'admin.properties.create', 'admin.properties.create', 'plus', 'Add property'],
        ['reports.view', 'admin.reports.index', 'admin.reports.*', 'chart', 'Reports'],
    ])->filter(fn (array $item) => auth()->user()->hasPermission($item[0]));
@endphp
<nav class="glass fixed inset-x-4 bottom-3 z-20 flex items-center justify-around lg:hidden" style="height:64px;border-radius:999px;" aria-label="Quick navigation">
    @foreach($items as [$permission, $route, $pattern, $icon, $label])
        <a href="{{ route($route) }}" aria-label="{{ $label }}" @class(['flex h-11 w-11 items-center justify-center rounded-full', 'bg-[#111827] text-white' => request()->routeIs($pattern), 'text-[#334155]' => ! request()->routeIs($pattern)])>
            <x-icon :name="$icon" />
        </a>
    @endforeach
    <button type="button" @click="mobileNav = true" aria-label="Open menu" class="flex h-11 w-11 items-center justify-center rounded-full text-[#334155]">
        <x-icon name="menu" />
    </button>
</nav>
