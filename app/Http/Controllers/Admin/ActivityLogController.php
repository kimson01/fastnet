<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    public function index()
    {
        $adminActions = ActivityLog::whereNotNull('user_id')->count();
        $systemEvents = ActivityLog::whereNull('user_id')->count();

        $logs = ActivityLog::with('user')

            ->latest()

            ->paginate(20);

        return view(

            'admin.logs.index',

            compact(
                'logs',
                'adminActions',
                'systemEvents'
            )
        );
    }
}
