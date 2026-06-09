<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class SettingController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index()
    {
        $tenant   = $this->getTenant();
        $settings = DB::table('settings')->where('tenant_id', $tenant->id)->get();

        $formatted = [];
        foreach ($settings as $setting) {
            $formatted[$setting->key] = $setting->value;
        }

        return ApiResponse::success($formatted);
    }

    public function show($key)
    {
        $tenant  = $this->getTenant();
        $setting = DB::table('settings')
            ->where('tenant_id', $tenant->id)
            ->where('key', $key)
            ->first();

        if (!$setting) {
            return ApiResponse::error('Setting not found', 404);
        }

        return ApiResponse::success($setting);
    }

    public function update(Request $request)
    {
        $tenant   = $this->getTenant();
        $settings = $request->all(); // key => value pairs

        foreach ($settings as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['tenant_id' => $tenant->id, 'key' => $key],
                ['value' => $value, 'updated_at' => now()]
            );
        }

        \App\Helpers\AuditLogger::log($request, 'updated', 'Setting', null, ['keys' => array_keys($settings)]);

        return ApiResponse::success(null, 'Settings updated');
    }
}
