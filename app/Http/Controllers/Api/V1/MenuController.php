<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class MenuController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index()
    {
        $tenant = $this->getTenant();
        $menus  = DB::table('menus')->where('tenant_id', $tenant->id)->get();
        return ApiResponse::success($menus);
    }

    public function show($location)
    {
        $tenant = $this->getTenant();
        $menu   = DB::table('menus')
            ->where('tenant_id', $tenant->id)
            ->where('location', $location)
            ->first();

        if (!$menu) {
            return ApiResponse::success(['location' => $location, 'items' => []]);
        }

        $menu->items = json_decode($menu->items ?? '[]');
        return ApiResponse::success($menu);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'location' => 'required|in:header,footer,sidebar',
            'items'    => 'nullable|array',
        ]);

        $tenant = $this->getTenant();

        $id = DB::table('menus')->insertGetId([
            'tenant_id' => $tenant->id,
            'name'      => $request->name,
            'location'  => $request->location,
            'items'     => json_encode($request->items ?? []),
        ]);

        return ApiResponse::success(DB::table('menus')->find($id), 'Menu created', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $menu   = DB::table('menus')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$menu) {
            return ApiResponse::error('Menu not found', 404);
        }

        DB::table('menus')->where('id', $id)->update([
            'name'  => $request->name ?? $menu->name,
            'items' => $request->has('items') ? json_encode($request->items) : $menu->items,
        ]);

        return ApiResponse::success(DB::table('menus')->find($id), 'Menu updated');
    }

    public function destroy($id)
    {
        $tenant  = $this->getTenant();
        $deleted = DB::table('menus')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('Menu not found', 404);
        }

        return ApiResponse::success(null, 'Menu deleted');
    }
}
