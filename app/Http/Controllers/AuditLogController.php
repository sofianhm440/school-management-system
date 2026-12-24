<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', AuditLog::class);

        $auditLogs = AuditLog::with('user')
            ->latest()
            ->paginate(20);

        return response()->json($auditLogs);
    }
}