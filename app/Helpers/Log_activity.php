<?php

use App\Models\ActivityLog;

if (!function_exists('logActivity'))
{
    function logActivity(

        $action,

        $description = null

    )
    {
        try {
            ActivityLog::create([

                'user_id' =>
                    auth()->id(),

                'action' =>
                    $action,

                'description' =>
                    $description,

                'ip_address' =>
                    request()->ip(),
            ]);
        } catch (\Throwable $e) {
            // Log failure but don't break business operations
            if (config('app.debug')) {
                logger()->error('Activity logging failed: ' . $e->getMessage(), [
                    'action' => $action,
                    'description' => $description,
                ]);
            }
        }
    }
}