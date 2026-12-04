<div style="height:64px;flex-shrink:0;background:#FFFFFF;border-bottom:1px solid #E3E7E4;display:flex;align-items:center;padding:0 24px;gap:16px;position:sticky;top:0;z-index:10;">
    <button type="button" @click="sidebarExpanded = !sidebarExpanded" style="width:32px;height:32px;border-radius:8px;border:1px solid #E3E7E4;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;background:none;">
        <div style="width:14px;height:2px;background:#4A5450;box-shadow:0 -4px 0 #4A5450, 0 4px 0 #4A5450;"></div>
    </button>
    <div style="width:1px;height:24px;background:#E3E7E4;"></div>

    <div style="flex:1;max-width:360px;height:36px;border-radius:8px;background:#F0F2F1;border:1px solid #E3E7E4;display:flex;align-items:center;padding:0 12px;gap:8px;color:#808B86;font-size:13px;">
        <span>Search properties, customers, bookings…</span>
        <span style="margin-left:auto;font-size:11px;border:1px solid #CBD2CD;border-radius:4px;padding:1px 5px;color:#808B86;">⌘K</span>
    </div>
    <div style="flex:1;"></div>

    <div x-data="{ open: false }" style="position:relative;">
        <button type="button" @click="open = !open" style="height:36px;border-radius:8px;background:#0B6B4F;color:#FFFFFF;font-size:13px;font-weight:600;display:flex;align-items:center;padding:0 14px;gap:6px;cursor:pointer;border:none;">
            <span>+ New</span>
        </button>
        <div x-show="open" x-cloak @click.outside="open = false" style="position:absolute;right:0;top:42px;background:#FFFFFF;border:1px solid #E3E7E4;border-radius:8px;box-shadow:0 4px 12px rgba(14,21,18,0.08);min-width:180px;padding:6px;z-index:20;">
            <a href="{{ route('admin.properties.create') }}" style="display:block;padding:8px 10px;border-radius:6px;font-size:13px;color:#0E1512;text-decoration:none;">New Property</a>
            <a href="{{ route('admin.bookings.create') }}" style="display:block;padding:8px 10px;border-radius:6px;font-size:13px;color:#0E1512;text-decoration:none;">New Booking</a>
            <a href="{{ route('admin.customers.create') }}" style="display:block;padding:8px 10px;border-radius:6px;font-size:13px;color:#0E1512;text-decoration:none;">New Customer</a>
        </div>
    </div>

    <div style="width:36px;height:36px;border-radius:8px;border:1px solid #E3E7E4;display:flex;align-items:center;justify-content:center;position:relative;cursor:pointer;">
        <div style="width:16px;height:16px;border-radius:999px;border:1.5px solid #4A5450;"></div>
        <div style="position:absolute;top:6px;right:6px;width:7px;height:7px;border-radius:999px;background:#B42318;border:1.5px solid #FFFFFF;"></div>
    </div>

    <div x-data="{ open: false }" style="position:relative;">
        <button type="button" @click="open = !open" style="width:32px;height:32px;border-radius:999px;background:#E8F2EE;color:#0B6B4F;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;cursor:pointer;border:none;">{{ auth()->user()->initials() }}</button>
        <div x-show="open" x-cloak @click.outside="open = false" style="position:absolute;right:0;top:42px;background:#FFFFFF;border:1px solid #E3E7E4;border-radius:8px;box-shadow:0 4px 12px rgba(14,21,18,0.08);min-width:160px;padding:6px;z-index:20;">
            <a href="{{ route('admin.staff.show', auth()->user()) }}" style="display:block;padding:8px 10px;border-radius:6px;font-size:13px;color:#0E1512;text-decoration:none;">My staff profile</a>
            <a href="{{ route('profile.edit') }}" style="display:block;padding:8px 10px;border-radius:6px;font-size:13px;color:#0E1512;text-decoration:none;">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="width:100%;text-align:left;padding:8px 10px;border-radius:6px;font-size:13px;color:#B42318;background:none;border:none;cursor:pointer;">Log out</button>
            </form>
        </div>
    </div>
</div>
