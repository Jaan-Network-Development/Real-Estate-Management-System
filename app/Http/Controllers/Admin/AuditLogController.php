<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Support\Tenancy;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(): View
    {
        return view('admin.audit.index', [
            'entries' => AuditLog::with('user')->where('agency_id', Tenancy::id())->latest('id')->paginate(50),
        ]);
    }
}
