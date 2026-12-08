<div class="px-3 pt-3 lg:px-4 lg:pt-4" style="position:sticky;top:0;z-index:20;">
    <div class="glass flex items-center gap-3 px-3 lg:px-5" style="height:64px;">
        <button type="button" aria-label="Toggle navigation" @click="window.innerWidth >= 1024 ? sidebarExpanded = ! sidebarExpanded : mobileNav = ! mobileNav" style="width:36px;height:36px;border-radius:999px;border:1px solid #D3DCE6;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;background:#FFFFFF;">
            <div style="width:14px;height:2px;background:#334155;box-shadow:0 -4px 0 #334155, 0 4px 0 #334155;"></div>
        </button>
        <div class="hidden xl:block whitespace-nowrap" style="font-size:14px;font-weight:700;">Welcome, {{ Str::before(auth()->user()->name, ' ') }} <span style="font-size:12px;font-weight:500;color:#526071;margin-left:8px;">{{ now()->format('D, j M Y') }}</span></div>

        @if(auth()->user()->hasPermission('properties.view'))
            <form method="GET" action="{{ route('admin.properties.index') }}" role="search" class="hidden md:block mx-auto" style="flex:1;max-width:360px;">
                <x-form.input type="search" name="q" id="global-search" :value="request('q')" placeholder="Search properties by title or REF…" aria-label="Search properties" />
            </form>
        @endif
        <div style="flex:1;"></div>

        @if(auth()->user()->hasPermission('inquiries.manage'))
            <a href="{{ route('admin.inquiries.index', ['status' => 'unattended']) }}" class="circle-btn relative" aria-label="{{ $unattendedCount }} unattended inquiries">
                <x-icon name="bell" />
                @if($unattendedCount)
                    <span style="position:absolute;top:7px;right:8px;width:7px;height:7px;border-radius:999px;background:#E11D48;"></span>
                @endif
            </a>
        @endif

        <div x-data="{ open: false }" style="position:relative;">
            <button type="button" @click="open = !open" style="height:36px;border-radius:999px;background:#111827;color:#FFFFFF;font-size:13px;font-weight:600;padding:0 16px;cursor:pointer;border:none;white-space:nowrap;">+ New</button>
            <div x-show="open" x-cloak @click.outside="open = false" style="position:absolute;right:0;top:42px;background:#FFFFFF;border:1px solid #D3DCE6;border-radius:16px;box-shadow:0 8px 24px rgba(17,24,39,0.12);min-width:180px;padding:6px;">
                <a href="{{ route('admin.properties.create') }}" style="display:block;padding:8px 10px;font-size:13px;">New Property</a>
                <a href="{{ route('admin.bookings.create') }}" style="display:block;padding:8px 10px;font-size:13px;">New Booking</a>
                <a href="{{ route('admin.customers.create') }}" style="display:block;padding:8px 10px;font-size:13px;">New Customer</a>
            </div>
        </div>

        <div x-data="{ open: false }" style="position:relative;">
            <button type="button" @click="open = !open" style="width:36px;height:36px;border-radius:999px;background:#111827;color:#BEF264;font-size:12px;font-weight:700;cursor:pointer;border:none;">{{ auth()->user()->initials() }}</button>
            <div x-show="open" x-cloak @click.outside="open = false" style="position:absolute;right:0;top:42px;background:#FFFFFF;border:1px solid #D3DCE6;border-radius:16px;box-shadow:0 8px 24px rgba(17,24,39,0.12);min-width:170px;padding:6px;">
                <a href="{{ route('admin.staff.show', auth()->user()) }}" style="display:block;padding:8px 10px;font-size:13px;">My staff profile</a>
                <a href="{{ route('profile.edit') }}" style="display:block;padding:8px 10px;font-size:13px;">Profile</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="width:100%;text-align:left;padding:8px 10px;font-size:13px;color:#B42318;background:none;border:none;cursor:pointer;">Log out</button>
                </form>
            </div>
        </div>
    </div>
</div>
