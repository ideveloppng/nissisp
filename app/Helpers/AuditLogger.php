<?php

namespace App\Helpers;

use App\Models\AuditLog; // <--- THIS LINE IS CRITICAL

class AuditLogger
{
    public static function log($action, $details = null)
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'details' => $details,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }
}
