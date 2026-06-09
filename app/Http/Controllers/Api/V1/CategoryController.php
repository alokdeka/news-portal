<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\ApiResponse;

class CategoryController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function adminIndex(Request $request)
    {
        $tenant = $this->getTenant();
        
        $categories = DB::table('categories')
            ->leftJoin('articles', 'categories.id', '=', 'articles.category_id')
            ->where('categories.tenant_id', $tenant->id)
            ->select('categories.*', DB::raw('count(articles.id) as articles_count'))
            ->groupBy('categories.id', 'categories.tenant_id', 'categories.parent_id', 'categories.name', 'categories.slug', 'categories.description', 'categories.image', 'categories.meta_title', 'categories.meta_description', 'categories.order', 'categories.status', 'categories.created_at', 'categories.updated_at')
            ->orderBy('categories.order')
            ->orderBy('categories.name')
            ->get();

        return ApiResponse::success($categories);
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $categories = DB::table('categories')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        return ApiResponse::success($categories);
    }

    public function show($slug)
    {
        $tenant = $this->getTenant();
        $category = DB::table('categories')
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->first();

        if (!$category) {
            return ApiResponse::error('Category not found', 404);
        }

        return ApiResponse::success($category);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'slug'   => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);

        $tenant = $this->getTenant();
        $slug = $request->slug ?? Str::slug($request->name);

        $exists = DB::table('categories')
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->exists();

        if ($exists) {
            return ApiResponse::error('Category slug already exists', 422);
        }

        $id = DB::table('categories')->insertGetId([
            'tenant_id'        => $tenant->id,
            'parent_id'        => $request->parent_id,
            'name'             => $request->name,
            'slug'             => $slug,
            'description'      => $request->description,
            'image'            => $request->image,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'order'            => $request->order ?? 0,
            'status'           => $request->status ?? 'active',
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return ApiResponse::success(DB::table('categories')->find($id), 'Category created', 201);
    }

    public function update(Request $request, $id)
    {
        $tenant = $this->getTenant();
        $category = DB::table('categories')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$category) {
            return ApiResponse::error('Category not found', 404);
        }

        DB::table('categories')->where('id', $id)->update([
            'name'             => $request->name ?? $category->name,
            'slug'             => $request->slug ?? $category->slug,
            'description'      => $request->description ?? $category->description,
            'image'            => $request->image ?? $category->image,
            'meta_title'       => $request->meta_title ?? $category->meta_title,
            'meta_description' => $request->meta_description ?? $category->meta_description,
            'order'            => $request->order ?? $category->order,
            'status'           => $request->status ?? $category->status,
            'updated_at'       => now(),
        ]);

        return ApiResponse::success(DB::table('categories')->find($id), 'Category updated');
    }

    public function destroy($id)
    {
        $tenant = $this->getTenant();
        $deleted = DB::table('categories')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('Category not found', 404);
        }

        return ApiResponse::success(null, 'Category deleted');
    }
}
