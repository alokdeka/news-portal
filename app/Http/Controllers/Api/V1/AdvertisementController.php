<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class AdvertisementController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $query  = DB::table('advertisements')->where('tenant_id', $tenant->id)->where('status', 'active');

        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }

        $now = now()->toDateString();
        $query->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date', '<=', $now))
              ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date', '>=', $now));

        return ApiResponse::success($query->get());
    }

    public function adminIndex(Request $request)
    {
        $tenant = $this->getTenant();
        $ads    = DB::table('advertisements')->where('tenant_id', $tenant->id)->orderBy('id', 'desc')->get();

        return ApiResponse::success($ads);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string',
            'position' => 'required|string',
            'type'     => 'required|in:image,code',
        ]);

        $tenant = $this->getTenant();

        $id = DB::table('advertisements')->insertGetId([
            'tenant_id'  => $tenant->id,
            'name'       => $request->name,
            'position'   => $request->position,
            'type'       => $request->type,
            'content'    => $request->input('content'),
            'url'        => $request->url,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
            'status'     => $request->status ?? 'active',
        ]);

        return ApiResponse::success(DB::table('advertisements')->find($id), 'Advertisement created', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $ad     = DB::table('advertisements')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$ad) {
            return ApiResponse::error('Advertisement not found', 404);
        }

        DB::table('advertisements')->where('id', $id)->update([
            'name'       => $request->name ?? $ad->name,
            'position'   => $request->position ?? $ad->position,
            'type'       => $request->type ?? $ad->type,
            'content'    => $request->input('content') ?? $ad->content,
            'url'        => $request->url ?? $ad->url,
            'start_date' => $request->start_date ?? $ad->start_date,
            'end_date'   => $request->end_date ?? $ad->end_date,
            'status'     => $request->status ?? $ad->status,
        ]);

        return ApiResponse::success(DB::table('advertisements')->find($id), 'Advertisement updated');
    }

    public function destroy($id)
    {
        $tenant  = $this->getTenant();
        $deleted = DB::table('advertisements')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('Advertisement not found', 404);
        }

        return ApiResponse::success(null, 'Advertisement deleted');
    }
}
