<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\ApiResponse;

class PageController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index()
    {
        $tenant = $this->getTenant();
        $pages = DB::table('pages')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->orderBy('title')
            ->get();

        return ApiResponse::success($pages);
    }

    public function show($slug)
    {
        $tenant = $this->getTenant();
        $page = DB::table('pages')
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->first();

        if (!$page) {
            return ApiResponse::error('Page not found', 404);
        }

        return ApiResponse::success($page);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body'  => 'nullable|string',
        ]);

        $tenant = $this->getTenant();
        $slug   = $request->slug ?? Str::slug($request->title);

        $id = DB::table('pages')->insertGetId([
            'tenant_id'        => $tenant->id,
            'title'            => $request->title,
            'slug'             => $slug,
            'body'             => $request->body,
            'status'           => $request->status ?? 'published',
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return ApiResponse::success(DB::table('pages')->find($id), 'Page created', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $page   = DB::table('pages')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$page) {
            return ApiResponse::error('Page not found', 404);
        }

        DB::table('pages')->where('id', $id)->update([
            'title'            => $request->title ?? $page->title,
            'slug'             => $request->slug ?? $page->slug,
            'body'             => $request->body ?? $page->body,
            'status'           => $request->status ?? $page->status,
            'meta_title'       => $request->meta_title ?? $page->meta_title,
            'meta_description' => $request->meta_description ?? $page->meta_description,
            'updated_at'       => now(),
        ]);

        return ApiResponse::success(DB::table('pages')->find($id), 'Page updated');
    }

    public function destroy($id)
    {
        $tenant  = $this->getTenant();
        $deleted = DB::table('pages')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('Page not found', 404);
        }

        return ApiResponse::success(null, 'Page deleted');
    }
}
