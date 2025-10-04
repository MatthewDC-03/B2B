<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Display audit logs with filters
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 25;

        $query = AdminAuditLog::with(['admin', 'user'])->orderByDesc('created_at');

        // Filter by actor type
        if ($actorType = $request->query('actor_type')) {
            $query->where('actor_type', $actorType);
        }

        // Filter by action
        if ($action = $request->query('action')) {
            $query->where('action', $action);
        }

        // Filter by entity type
        if ($entityType = $request->query('entity_type')) {
            $query->where('entity_type', $entityType);
        }

        // Date range filter
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        // Search by IP, action, admin email, user email, or description
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('admin', function ($qa) use ($search) {
                        $qa->where('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($qu) use ($search) {
                        $qu->where('email', 'like', "%{$search}%")
                            ->orWhere('companyname', 'like', "%{$search}%");
                    });
            });
        }

        $logs = $query->paginate($perPage)->appends($request->query());

        // Get unique actions for filter dropdown
        $actions = AdminAuditLog::select('action')
            ->distinct()
            ->whereNotNull('action')
            ->orderBy('action')
            ->pluck('action');

        // Get unique entity types for filter dropdown
        $entityTypes = AdminAuditLog::select('entity_type')
            ->distinct()
            ->whereNotNull('entity_type')
            ->orderBy('entity_type')
            ->pluck('entity_type');

        // Get actor types
        $actorTypes = ['admin', 'user', 'system'];

        return view('dashboard.admin.audit-logs.index', compact('logs', 'actions', 'entityTypes', 'actorTypes', 'perPage'));
    }

    /**
     * Show audit log details
     */
    public function show($id)
    {
        $log = AdminAuditLog::with(['admin', 'user'])->findOrFail($id);

        return view('dashboard.admin.audit-logs.show', compact('log'));
    }
}

