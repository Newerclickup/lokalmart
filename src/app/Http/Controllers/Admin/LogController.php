<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'action' => ['nullable', 'string', 'in:stock_updated,status_changed'],
        ]);

        $logs = ActivityLog::query()
            ->with(['subject', 'user'])
            ->when($validated['action'] ?? null, fn ($q, $action) => $q->where('action', $action))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.logs.index', [
            'logs' => $logs,
            'actionFilter' => $validated['action'] ?? null,
        ]);
    }
}
