<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Helpers\ApiResponse;

class TagController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();
        $tags = DB::table('tags')
            ->where('tenant_id', $tenant->id)
            ->orderBy('name')
            ->get();

        return ApiResponse::success($tags);
    }

    public function show($slug)
    {
        $tenant = $this->getTenant();
        $tag = DB::table('tags')
            ->where('tenant_id', $tenant->id)
            ->where('slug', $slug)
            ->first();

        if (!$tag) {
            return ApiResponse::error('Tag not found', 404);
        }

        // Get articles for this tag
        $articles = DB::table('articles')
            ->join('article_tags', 'articles.id', '=', 'article_tags.article_id')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('article_tags.tag_id', $tag->id)
            ->where('articles.status', 'published')
            ->select('articles.*', 'users.name as author_name', 'categories.name as category_name', 'categories.slug as category_slug')
            ->orderBy('articles.published_at', 'desc')
            ->paginate(10);

        return ApiResponse::success([
            'tag'      => $tag,
            'articles' => $articles->items(),
        ], 'Success', 200, [
            'current_page' => $articles->currentPage(),
            'last_page'    => $articles->lastPage(),
            'total'        => $articles->total(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $tenant = $this->getTenant();
        $slug = Str::slug($request->name);

        $exists = DB::table('tags')->where('tenant_id', $tenant->id)->where('slug', $slug)->exists();
        if ($exists) {
            return ApiResponse::error('Tag already exists', 422);
        }

        $id = DB::table('tags')->insertGetId([
            'tenant_id' => $tenant->id,
            'name'      => $request->name,
            'slug'      => $slug,
        ]);

        return ApiResponse::success(DB::table('tags')->find($id), 'Tag created', 201);
    }

    public function destroy($id)
    {
        $tenant = $this->getTenant();
        $deleted = DB::table('tags')->where('id', $id)->where('tenant_id', $tenant->id)->delete();

        if (!$deleted) {
            return ApiResponse::error('Tag not found', 404);
        }

        return ApiResponse::success(null, 'Tag deleted');
    }
}
