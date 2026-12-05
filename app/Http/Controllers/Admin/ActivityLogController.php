<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

// Controller audit trail (log aktivitas) khusus Admin untuk memantau siapa melakukan aksi apa dan kapan
class ActivityLogController extends Controller
{
    // Tampilkan ringkasan statistik log dan dropdown filter aksi/user
    public function index(Request $request): View
    {
        $stats = [
            'total'    => ActivityLog::count(),
            'today'    => ActivityLog::whereDate('created_at', today())->count(),
            'users'    => ActivityLog::distinct('user_id')->count('user_id'),
        ];

        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.activity.index', [
            'stats'   => $stats,
            'actions' => $actions,
            'users'   => User::whereIn('role', ['admin', 'guru', 'pengurus'])->orderBy('name')->get(['id', 'name']),
        ]);
    }

    // Endpoint JSON DataTables untuk daftar log aktivitas dengan filter aksi, user, dan rentang tanggal
    public function data(Request $request): JsonResponse
    {
        $query = ActivityLog::with('user')
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->input('action')))
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->integer('user_id')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('to')));

        return DataTables::eloquent($query)
            ->filter(function ($q) use ($request) {
                $s = trim((string) $request->input('search.value'));
                if ($s !== '') {
                    $q->where(fn ($w) => $w->where('action', 'like', "%{$s}%")
                        ->orWhere('ip', 'like', "%{$s}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")));
                }
            })
            ->editColumn('created_at', fn (ActivityLog $a) => $a->created_at->translatedFormat('d M Y H:i:s'))
            ->addColumn('user_nama', function (ActivityLog $a) {
                if (!$a->user) {
                    return '<span class="text-xs text-slate-400">Sistem / Anonim</span>';
                }
                return '<div>
                    <span class="font-semibold text-slate-900 dark:text-white">' . e($a->user->name) . '</span>
                    <span class="block text-xs text-slate-400">' . e($a->user->role?->label() ?? $a->user->role) . '</span>
                </div>';
            })
            ->editColumn('action', function (ActivityLog $a) {
                return '<span class="font-mono text-xs font-semibold text-teal-700 bg-teal-50 px-2.5 py-1 rounded-md dark:bg-teal-950 dark:text-teal-300">' . e($a->action) . '</span>';
            })
            ->addColumn('detail', function (ActivityLog $a) {
                if (empty($a->properties)) {
                    return '—';
                }
                return '<span class="font-mono text-xs text-slate-600 dark:text-slate-400">' . e(json_encode($a->properties, JSON_UNESCAPED_UNICODE)) . '</span>';
            })
            ->editColumn('ip', fn (ActivityLog $a) => '<span class="font-mono text-xs text-slate-400">' . e($a->ip ?? '—') . '</span>')
            ->rawColumns(['user_nama', 'action', 'detail', 'ip'])
            ->toJson();
    }
}

