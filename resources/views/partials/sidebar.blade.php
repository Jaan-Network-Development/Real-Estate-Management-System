<div class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col -translate-x-full invisible transition-all duration-200 ease-out lg:sticky lg:top-4 lg:z-10 lg:m-4 lg:mr-0 lg:h-[calc(100vh-2rem)] lg:visible lg:translate-x-0 lg:rounded-3xl bg-white lg:bg-white/80 lg:backdrop-blur-xl shadow-sm overflow-hidden"
     :class="{ 'lg:w-[72px]': ! sidebarExpanded, '!visible !translate-x-0': mobileNav }">
    <div style="height:64px;flex-shrink:0;display:flex;align-items:center;gap:10px;padding:0 20px;">
        <div style="width:32px;height:32px;border-radius:12px;background:linear-gradient(135deg,#0369A1,#84CC16);flex-shrink:0;"></div>
        <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-family:'Plus Jakarta Sans',sans-serif;font-weight:700;font-size:15px;letter-spacing:-0.01em;">{{ $brandName }}</div>
    </div>

    <div style="flex:1;overflow-y:auto;padding:16px 12px;display:flex;flex-direction:column;gap:20px;">
        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Overview</div>
            @if(auth()->user()->hasPermission('dashboard.view'))
            <x-sidebar-link route="admin.dashboard">
                <div style="width:16px;height:16px;display:grid;grid-template-columns:1fr 1fr;grid-template-rows:1fr 1fr;gap:2px;flex-shrink:0;">
                    <div style="background:currentColor;border-radius:1.5px;"></div><div style="background:currentColor;border-radius:1.5px;opacity:0.55;"></div>
                    <div style="background:currentColor;border-radius:1.5px;opacity:0.55;"></div><div style="background:currentColor;border-radius:1.5px;"></div>
                </div>
                <span x-show="sidebarExpanded || mobileNav" x-cloak>Dashboard</span>
            </x-sidebar-link>
            @endif
        </div>

        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Inventory</div>
            <div style="display:flex;flex-direction:column;gap:2px;">
                @if(auth()->user()->hasPermission('properties.view'))
                <x-sidebar-link route="admin.properties.index" :active="request()->routeIs('admin.properties.index', 'admin.properties.create', 'admin.properties.edit', 'admin.properties.show')">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:2px;top:0;width:0;height:0;border-left:6px solid transparent;border-right:6px solid transparent;border-bottom:6px solid currentColor;"></div>
                        <div style="position:absolute;left:2px;top:6px;width:12px;height:8px;border:1.5px solid currentColor;border-top:none;border-radius:0 0 2px 2px;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Properties</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('properties.manage'))
                <x-sidebar-link route="admin.properties.create">
                    <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:3px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:50%;top:3px;bottom:3px;width:1.5px;background:currentColor;transform:translateX(-50%);"></div>
                        <div style="position:absolute;top:50%;left:3px;right:3px;height:1.5px;background:currentColor;transform:translateY(-50%);"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Add Property</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('properties.manage'))
                <x-sidebar-link route="admin.properties.import">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:50%;top:0;width:1.5px;height:9px;background:currentColor;transform:translateX(-50%);"></div>
                        <div style="position:absolute;left:50%;top:8px;width:0;height:0;border-left:4px solid transparent;border-right:4px solid transparent;border-top:5px solid currentColor;transform:translateX(-50%);"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>CSV Import</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('categories.manage'))
                <x-sidebar-link route="admin.categories-amenities.index">
                    <div style="width:16px;height:16px;display:flex;flex-direction:column;gap:3px;justify-content:center;flex-shrink:0;">
                        <div style="width:100%;height:2px;background:currentColor;border-radius:1px;"></div>
                        <div style="width:70%;height:2px;background:currentColor;border-radius:1px;opacity:0.6;"></div>
                        <div style="width:85%;height:2px;background:currentColor;border-radius:1px;opacity:0.6;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Categories &amp; Amenities</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('locations.manage'))
                <x-sidebar-link route="admin.locations.index">
                    <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:50%;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:50%;top:50%;width:5px;height:5px;background:currentColor;border-radius:50%;transform:translate(-50%,-50%);"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Locations</span>
                </x-sidebar-link>
                @endif
            </div>
        </div>

        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Sales</div>
            <div style="display:flex;flex-direction:column;gap:2px;">
                @if(auth()->user()->hasPermission('bookings.view'))
                <x-sidebar-link route="admin.bookings.index">
                    <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:3px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:0;right:0;top:0;height:4px;background:currentColor;border-radius:3px 3px 0 0;opacity:0.85;"></div>
                        <div style="position:absolute;left:4px;bottom:3px;width:4px;height:4px;border-radius:50%;background:currentColor;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Bookings</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('calendar.view'))
                <x-sidebar-link route="admin.calendar.index">
                    <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:3px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:0;right:0;top:0;height:4px;background:currentColor;border-radius:3px 3px 0 0;opacity:0.85;"></div>
                        <div style="position:absolute;left:3px;top:8px;width:2px;height:2px;background:currentColor;"></div>
                        <div style="position:absolute;left:7px;top:8px;width:2px;height:2px;background:currentColor;"></div>
                        <div style="position:absolute;left:11px;top:8px;width:2px;height:2px;background:currentColor;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Calendar</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('customers.manage'))
                <x-sidebar-link route="admin.customers.index">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:50%;top:0;width:6px;height:6px;border-radius:50%;background:currentColor;transform:translateX(-50%);"></div>
                        <div style="position:absolute;left:50%;bottom:0;width:12px;height:7px;border-radius:6px 6px 0 0;background:currentColor;opacity:0.8;transform:translateX(-50%);"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Customers</span>
                </x-sidebar-link>
                @endif
                <x-sidebar-link route="admin.tasks.index">
                    <div style="width:16px;height:16px;border:2px solid currentColor;border-radius:4px;flex-shrink:0;"></div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Tasks &amp; Reminders</span>
                </x-sidebar-link>
                @if(auth()->user()->hasPermission('inquiries.manage'))
                <x-sidebar-link route="admin.inquiries.index">
                    <div style="width:16px;height:16px;display:flex;align-items:flex-end;gap:2px;flex-shrink:0;">
                        <div style="width:3px;height:6px;background:currentColor;opacity:0.55;"></div>
                        <div style="width:3px;height:11px;background:currentColor;"></div>
                        <div style="width:3px;height:8px;background:currentColor;opacity:0.8;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Inquiries Pipeline</span>
                </x-sidebar-link>
                @endif
            </div>
        </div>

        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Marketing</div>
            <div style="display:flex;flex-direction:column;gap:2px;">
                @if(auth()->user()->hasPermission('facebook.manage'))
                <x-sidebar-link route="admin.facebook.index">
                    <div style="width:16px;height:16px;border-radius:50%;background:currentColor;opacity:0.85;flex-shrink:0;"></div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Facebook Publishing</span>
                </x-sidebar-link>
                @endif
            </div>
        </div>

        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Insights</div>
            <div style="display:flex;flex-direction:column;gap:2px;">
                @if(auth()->user()->hasPermission('reports.view'))
                <x-sidebar-link route="admin.reports.index" :active="request()->routeIs('admin.reports.index') && request('type', 'property-status') !== 'agent-performance'">
                    <div style="width:16px;height:16px;display:flex;align-items:flex-end;gap:2px;flex-shrink:0;">
                        <div style="width:3px;height:5px;background:currentColor;opacity:0.5;"></div>
                        <div style="width:3px;height:9px;background:currentColor;opacity:0.75;"></div>
                        <div style="width:3px;height:13px;background:currentColor;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Reports</span>
                </x-sidebar-link>
                @endif
                @if(auth()->user()->hasPermission('reports.view'))
                <x-sidebar-link route="admin.reports.index" :params="['type' => 'agent-performance']" :active="request()->routeIs('admin.reports.index') && request('type') === 'agent-performance'">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;bottom:0;left:0;width:3px;height:6px;background:currentColor;opacity:0.5;"></div>
                        <div style="position:absolute;bottom:0;left:6px;width:3px;height:10px;background:currentColor;opacity:0.75;"></div>
                        <div style="position:absolute;bottom:0;left:12px;width:3px;height:14px;background:currentColor;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Agent Performance</span>
                </x-sidebar-link>
                @endif
            </div>
        </div>

        @if(auth()->user()->isAdmin())
        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Finance</div>
            <x-sidebar-link route="admin.finance.index">
                <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:50%;flex-shrink:0;"></div>
                <span x-show="sidebarExpanded || mobileNav" x-cloak>Commissions &amp; Expenses</span>
            </x-sidebar-link>
        </div>
        @endif

        <div>
            <div x-show="sidebarExpanded || mobileNav" x-cloak style="font-size:11px;font-weight:600;letter-spacing:0.06em;color:#526071;text-transform:uppercase;padding:0 8px 6px;">Manage</div>
            <div style="display:flex;flex-direction:column;gap:2px;">
                @if(auth()->user()->isAdmin())
                <x-sidebar-link route="admin.users.index">
                    <div style="width:18px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:0;top:2px;width:10px;height:10px;border-radius:50%;border:1.5px solid currentColor;opacity:0.7;"></div>
                        <div style="position:absolute;left:6px;top:2px;width:10px;height:10px;border-radius:50%;border:1.5px solid currentColor;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Agents &amp; Users</span>
                </x-sidebar-link>
                <x-sidebar-link route="admin.roles.index">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:3px;top:0;width:10px;height:6px;border:1.5px solid currentColor;border-bottom:none;border-radius:6px 6px 0 0;"></div>
                        <div style="position:absolute;left:1px;top:6px;width:14px;height:9px;background:currentColor;border-radius:2px;opacity:0.85;"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Roles &amp; Permissions</span>
                </x-sidebar-link>
                <x-sidebar-link route="admin.settings.index">
                    <div style="width:16px;height:16px;position:relative;flex-shrink:0;">
                        <div style="position:absolute;left:3px;top:3px;width:10px;height:10px;border-radius:50%;border:1.5px solid currentColor;"></div>
                        <div style="position:absolute;left:50%;top:0;width:1.5px;height:3px;background:currentColor;transform:translateX(-50%);"></div>
                        <div style="position:absolute;left:50%;bottom:0;width:1.5px;height:3px;background:currentColor;transform:translateX(-50%);"></div>
                        <div style="position:absolute;top:50%;left:0;width:3px;height:1.5px;background:currentColor;transform:translateY(-50%);"></div>
                        <div style="position:absolute;top:50%;right:0;width:3px;height:1.5px;background:currentColor;transform:translateY(-50%);"></div>
                    </div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Settings</span>
                </x-sidebar-link>
                <x-sidebar-link route="admin.audit.index">
                    <div style="width:16px;height:16px;border:1.5px solid currentColor;border-radius:3px;flex-shrink:0;"></div>
                    <span x-show="sidebarExpanded || mobileNav" x-cloak>Audit Log</span>
                </x-sidebar-link>
                @endif
            </div>
        </div>
    </div>

    @if($portfolioValue !== null)
        <div x-show="sidebarExpanded || mobileNav" x-cloak style="margin:0 12px 12px;padding:12px 14px;border-radius:16px;background:linear-gradient(135deg,#F0F9FF,#F7FEE7);border:1px solid #D3DCE6;">
            <div style="font-size:11px;font-weight:600;color:#334155;">Portfolio value (unsold)</div>
            <div class="num" style="font-size:15px;font-weight:700;">LKR {{ $portfolioValue >= 1_000_000_000 ? number_format($portfolioValue / 1_000_000_000, 1).'B' : number_format($portfolioValue / 1_000_000, 1).'M' }}</div>
        </div>
    @endif

    <a href="{{ route('profile.edit') }}" style="border-top:1px solid #D3DCE6;padding:12px;display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;">
        <div style="width:32px;height:32px;border-radius:999px;background:#E0F2FE;color:#0369A1;font-size:13px;font-weight:600;display:flex;align-items:center;justify-content:center;flex-shrink:0;">{{ auth()->user()->initials() }}</div>
        <div x-show="sidebarExpanded || mobileNav" x-cloak style="min-width:0;">
            <div style="font-size:13px;font-weight:600;color:#111827;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name }}</div>
            <div style="font-size:11px;color:#526071;">{{ ucfirst(auth()->user()->role) }}</div>
        </div>
    </a>
</div>
