<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuditController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = [
            'action' => $request->string('action')->toString(),
            'user' => $request->string('user')->toString(),
        ];

        $logs = ActivityLog::query()
            ->with('user:id,name,username')
            ->when($filters['action'] !== '', fn ($query) => $query->where('action', 'like', $filters['action'].'%'))
            ->when($filters['user'] !== '', fn ($query) => $query->whereHas(
                'user',
                fn ($relation) => $relation->where('username', 'like', '%'.$filters['user'].'%'),
            ))
            ->latest('id')
            ->paginate(50)
            ->withQueryString()
            ->through(fn (ActivityLog $log): array => [
                'id' => $log->id,
                'action' => $log->action,
                'user' => $log->user?->name ?? 'system',
                'subject' => class_basename((string) $log->subject_type).' #'.$log->subject_id,
                'meta' => $log->meta,
                'ip' => $log->ip_address,
                'at' => $log->created_at?->format('d/m/Y H:i:s'),
            ]);

        return Inertia::render('Audit/Index', [
            'logs' => $logs,
            'filters' => $filters,
            'actions' => ActivityLog::query()->distinct()->orderBy('action')->pluck('action'),
        ]);
    }
}
