<?php

namespace App\Support;

class Permissions
{
    /**
     * Permissions an agency admin may grant to agents, with their defaults.
     * User, role, settings and audit management are admin-only and not grantable.
     *
     * @var array<string, bool>
     */
    public const AGENT_DEFAULTS = [
        'dashboard.view' => true,
        'properties.view' => true,
        'properties.manage' => true,
        'bookings.view' => true,
        'bookings.manage' => true,
        'calendar.view' => true,
        'facebook.manage' => true,
        'reports.view' => true,
        'customers.manage' => true,
        'inquiries.manage' => true,
        'categories.manage' => false,
        'locations.manage' => false,
        // Owner contact details for properties the agent is not assigned to.
        'owners.view' => false,
    ];
}
