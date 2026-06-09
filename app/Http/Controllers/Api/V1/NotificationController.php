<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class NotificationController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $user = $request->attributes->get('user');

        $notifications = DB::table('notifications')
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get();

        // Decode JSON data
        $notifications->transform(function ($item) {
            $item->data = $item->data ? json_decode($item->data) : null;
            return $item;
        });

        return ApiResponse::success($notifications);
    }

    public function markAsRead(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $user = $request->attributes->get('user');

        $updated = DB::table('notifications')
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->where('id', $id)
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        if (!$updated) {
            return ApiResponse::error('Notification not found', 404);
        }

        return ApiResponse::success(null, 'Notification marked as read');
    }

    public function markAllAsRead(Request $request)
    {
        $tenant = $this->getTenant();
        $user = $request->attributes->get('user');

        DB::table('notifications')
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
                'updated_at' => now(),
            ]);

        return ApiResponse::success(null, 'All notifications marked as read');
    }
}
