<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AuditLogger
{
    public static function log(Request $request, string $action, string $entityType, ?int $entityId = null, ?array $details = null)
    {
        $tenant = DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
        if (!$tenant) return;

        $user = $request->attributes->get('user');

        DB::table('audit_logs')->insert([
            'tenant_id'   => $tenant->id,
            'user_id'     => $user ? $user->id : null,
            'action'      => $action,
            'entity_type' => $entityType,
            'entity_id'   => $entityId,
            'details'     => $details ? json_encode($details) : null,
            'ip_address'  => $request->ip(),
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}
