<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;

class AdminAuditLogController extends Controller
{
    public function index()
    {
        $logs = AdminAuditLog::with('actor')->latest()->paginate(50);

        return view('dashboard.audit-logs', compact('logs'));
    }
}
