<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Helpers\ApiResponse;

class ArticleController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function adminIndex(Request $request)
    {
        $tenant = $this->getTenant();
        $user   = $request->attributes->get('user');

        $query = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->select(
                'articles.id', 'articles.title', 'articles.slug', 'articles.excerpt',
                'articles.featured_image', 'articles.is_featured', 'articles.is_breaking',
                'articles.view_count', 'articles.read_time', 'articles.published_at',
                'articles.category_id', 'articles.status',
                'users.id as author_id', 'users.name as author_name', 'users.avatar as author_avatar',
                'categories.name as category_name', 'categories.slug as category_slug'
            );

        if ($user->role === 'author') {
            $query->where('articles.author_id', $user->id);
        }

        if ($request->filled('category')) {
            $query->where('categories.slug', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('articles.status', $request->status);
        }
        if ($request->filled('is_featured')) {
            $query->where('articles.is_featured', $request->is_featured);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('articles.title', 'like', "%$q%")->orWhere('articles.excerpt', 'like', "%$q%"));
        }

        $perPage = min((int) $request->get('per_page', 10), 50);
        $articles = $query->orderBy('articles.created_at', 'desc')->paginate($perPage);

        return ApiResponse::success($articles->items(), 'Success', 200, [
            'current_page' => $articles->currentPage(),
            'last_page'    => $articles->lastPage(),
            'per_page'     => $articles->perPage(),
            'total'        => $articles->total(),
        ]);
    }

    public function bulkDestroy(Request $request)
    {
        $tenant = $this->getTenant();
        $user   = $request->attributes->get('user');
        $ids = $request->input('ids', []);

        if (empty($ids) || !is_array($ids)) {
            return ApiResponse::error('No articles selected', 400);
        }

        $query = DB::table('articles')->whereIn('id', $ids)->where('tenant_id', $tenant->id);
        if ($user->role === 'author') {
            $query->where('author_id', $user->id);
        }
        
        $validIds = $query->pluck('id')->toArray();
        if (!empty($validIds)) {
            DB::table('article_tags')->whereIn('article_id', $validIds)->delete();
            DB::table('articles')->whereIn('id', $validIds)->delete();
            \App\Helpers\AuditLogger::log($request, 'deleted_bulk', 'Article', null, ['ids' => $validIds]);
        }

        return ApiResponse::success(null, 'Articles deleted');
    }

    public function bulkUpdateStatus(Request $request)
    {
        $tenant = $this->getTenant();
        $user   = $request->attributes->get('user');
        
        $request->validate([
            'ids'    => 'required|array',
            'status' => 'required|in:published,draft,scheduled,archived'
        ]);

        $ids = $request->ids;

        $query = DB::table('articles')->whereIn('id', $ids)->where('tenant_id', $tenant->id);
        if ($user->role === 'author') {
            $query->where('author_id', $user->id);
        }

        $validIds = $query->pluck('id')->toArray();
        if (!empty($validIds)) {
            $updateData = ['status' => $request->status, 'updated_at' => now()];
            if ($request->status === 'published') {
                // Set published_at for ones that don't have it
                DB::table('articles')->whereIn('id', $validIds)->whereNull('published_at')->update(['published_at' => now()]);
            }
            DB::table('articles')->whereIn('id', $validIds)->update($updateData);
            \App\Helpers\AuditLogger::log($request, 'updated_bulk_status', 'Article', null, ['ids' => $validIds, 'status' => $request->status]);
        }

        return ApiResponse::success(null, "Articles status updated to {$request->status}");
    }

    public function index(Request $request)
    {
        $tenant = $this->getTenant();

        $query = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.status', 'published')
            ->select(
                'articles.id', 'articles.title', 'articles.slug', 'articles.excerpt',
                'articles.featured_image', 'articles.is_featured', 'articles.is_breaking',
                'articles.view_count', 'articles.read_time', 'articles.published_at',
                'articles.category_id', 'articles.status',
                'users.id as author_id', 'users.name as author_name', 'users.avatar as author_avatar',
                'categories.name as category_name', 'categories.slug as category_slug'
            );

        if ($request->filled('category')) {
            $query->where('categories.slug', $request->category);
        }
        if ($request->filled('author')) {
            $query->where('users.id', $request->author);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('articles.title', 'like', "%$q%")->orWhere('articles.excerpt', 'like', "%$q%"));
        }
        if ($request->filled('is_featured')) {
            $query->where('articles.is_featured', $request->boolean('is_featured') ? 1 : 0);
        }
        if ($request->filled('is_breaking')) {
            $query->where('articles.is_breaking', $request->boolean('is_breaking') ? 1 : 0);
        }
        if ($request->filled('tag')) {
            $tag = DB::table('tags')->where('slug', $request->tag)->where('tenant_id', $tenant->id)->first();
            if ($tag) {
                $query->join('article_tags', 'articles.id', '=', 'article_tags.article_id')
                      ->where('article_tags.tag_id', $tag->id);
            }
        }

        $perPage = min((int) $request->get('per_page', 10), 50);
        $articles = $query->orderBy('articles.published_at', 'desc')->paginate($perPage);

        return ApiResponse::success($articles->items(), 'Success', 200, [
            'current_page' => $articles->currentPage(),
            'last_page'    => $articles->lastPage(),
            'per_page'     => $articles->perPage(),
            'total'        => $articles->total(),
        ]);
    }

    public function show(Request $request, $slug)
    {
        $tenant = $this->getTenant();

        $article = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.slug', $slug)
            ->where('articles.status', 'published')
            ->select(
                'articles.*',
                'users.name as author_name', 'users.avatar as author_avatar',
                'users.bio as author_bio', 'users.social_links as author_social',
                'categories.name as category_name', 'categories.slug as category_slug'
            )
            ->first();

        if (!$article) {
            return ApiResponse::error('Article not found', 404);
        }

        // Tags
        $tags = DB::table('tags')
            ->join('article_tags', 'tags.id', '=', 'article_tags.tag_id')
            ->where('article_tags.article_id', $article->id)
            ->select('tags.id', 'tags.name', 'tags.slug')
            ->get();

        $ip = $request->ip();
        $cacheKey = "article_view_{$article->id}_{$ip}";

        if (!Cache::has($cacheKey)) {
            DB::table('articles')->where('id', $article->id)->increment('view_count');
            Cache::put($cacheKey, true, now()->addHours(2));
            $article->view_count++;
        }

        $result = (array) $article;
        $result['tags'] = $tags;

        // Fetch Prev and Next articles based on published_at
        $prev = DB::table('articles')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->where('published_at', '<', $article->published_at)
            ->orderBy('published_at', 'desc')
            ->select('title', 'slug')
            ->first();

        $next = DB::table('articles')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->where('published_at', '>', $article->published_at)
            ->orderBy('published_at', 'asc')
            ->select('title', 'slug')
            ->first();

        $result['prev_article'] = $prev;
        $result['next_article'] = $next;

        return ApiResponse::success($result);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:500',
            'body'     => 'required|string',
            'category_id' => 'required|integer',
        ]);

        $tenant = $this->getTenant();
        $user   = $request->attributes->get('user');
        $slug   = Str::slug($request->title) . '-' . Str::random(6);

        $id = DB::table('articles')->insertGetId([
            'tenant_id'        => $tenant->id,
            'author_id'        => $user->id,
            'category_id'      => $request->category_id,
            'title'            => $request->title,
            'slug'             => $request->slug ?? $slug,
            'excerpt'          => $request->excerpt,
            'body'             => $request->body,
            'featured_image'   => $request->featured_image,
            'gallery'          => $request->gallery ? json_encode($request->gallery) : null,
            'status'           => $request->status ?? 'draft',
            'is_featured'      => $request->boolean('is_featured'),
            'is_breaking'      => $request->boolean('is_breaking'),
            'view_count'       => 0,
            'read_time'        => $this->estimateReadTime($request->body),
            'published_at'     => $request->status === 'published' ? now() : $request->published_at,
            'scheduled_at'     => $request->scheduled_at,
            'meta_title'       => $request->meta_title,
            'meta_description' => $request->meta_description,
            'og_image'         => $request->og_image,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // Sync tags
        if ($request->filled('tags')) {
            $this->syncTags($id, $request->tags, $tenant->id);
        }

        \App\Helpers\AuditLogger::log($request, 'created', 'Article', $id, ['title' => $request->title]);

        return ApiResponse::success(DB::table('articles')->find($id), 'Article created', 201);
    }

    public function edit(Request $request, $id)
    {
        $tenant  = $this->getTenant();
        $user    = $request->attributes->get('user');
        
        $article = DB::table('articles')->where('id', $id)->where('tenant_id', $tenant->id)->first();
        if (!$article) {
            return ApiResponse::error('Article not found', 404);
        }

        if ($user->role === 'author' && $article->author_id !== $user->id) {
            return ApiResponse::error('Forbidden', 403);
        }

        $tags = DB::table('tags')
            ->join('article_tags', 'tags.id', '=', 'article_tags.tag_id')
            ->where('article_tags.article_id', $article->id)
            ->pluck('tags.id')
            ->toArray();

        $article->tags = $tags;

        return ApiResponse::success($article);
    }

    public function update(Request $request, $id)
    {
        $tenant  = $this->getTenant();
        $user    = $request->attributes->get('user');
        $article = DB::table('articles')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$article) {
            return ApiResponse::error('Article not found', 404);
        }

        // Only owner, editor, superadmin can edit
        if ($user->role === 'author' && $article->author_id !== $user->id) {
            return ApiResponse::error('Forbidden', 403);
        }

        $updateData = [
            'title'            => $request->title ?? $article->title,
            'slug'             => $request->slug ?? $article->slug,
            'excerpt'          => $request->excerpt ?? $article->excerpt,
            'body'             => $request->body ?? $article->body,
            'category_id'      => $request->category_id ?? $article->category_id,
            'featured_image'   => $request->featured_image ?? $article->featured_image,
            'status'           => $request->status ?? $article->status,
            'is_featured'      => $request->has('is_featured') ? $request->boolean('is_featured') : $article->is_featured,
            'is_breaking'      => $request->has('is_breaking') ? $request->boolean('is_breaking') : $article->is_breaking,
            'meta_title'       => $request->meta_title ?? $article->meta_title,
            'meta_description' => $request->meta_description ?? $article->meta_description,
            'og_image'         => $request->og_image ?? $article->og_image,
            'updated_at'       => now(),
        ];

        if ($request->filled('body')) {
            $updateData['read_time'] = $this->estimateReadTime($request->body);
        }
        if ($request->status === 'published' && !$article->published_at) {
            $updateData['published_at'] = now();
        }

        DB::table('articles')->where('id', $id)->update($updateData);

        if ($request->filled('tags')) {
            DB::table('article_tags')->where('article_id', $id)->delete();
            $this->syncTags($id, $request->tags, $tenant->id);
        }

        \App\Helpers\AuditLogger::log($request, 'updated', 'Article', $id, ['title' => $updateData['title']]);

        return ApiResponse::success(DB::table('articles')->find($id), 'Article updated');
    }

    public function destroy(Request $request, $id)
    {
        $tenant  = $this->getTenant();
        $user    = $request->attributes->get('user');
        $article = DB::table('articles')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$article) {
            return ApiResponse::error('Article not found', 404);
        }

        if ($user->role === 'author' && $article->author_id !== $user->id) {
            return ApiResponse::error('Forbidden', 403);
        }

        DB::table('article_tags')->where('article_id', $id)->delete();
        DB::table('articles')->where('id', $id)->delete();

        \App\Helpers\AuditLogger::log($request, 'deleted', 'Article', $id, ['title' => $article->title]);

        return ApiResponse::success(null, 'Article deleted');
    }

    public function trending(Request $request)
    {
        $tenant = $this->getTenant();
        $since  = now()->subDays(7);

        $articles = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.status', 'published')
            ->where('articles.published_at', '>=', $since)
            ->select(
                'articles.id', 'articles.title', 'articles.slug', 'articles.featured_image',
                'articles.view_count', 'articles.read_time', 'articles.published_at',
                'users.name as author_name', 'categories.name as category_name', 'categories.slug as category_slug'
            )
            ->orderBy('articles.view_count', 'desc')
            ->limit(10)
            ->get();

        return ApiResponse::success($articles);
    }

    public function related($id)
    {
        $tenant  = $this->getTenant();
        $article = DB::table('articles')->where('id', $id)->where('tenant_id', $tenant->id)->first();

        if (!$article) {
            return ApiResponse::error('Article not found', 404);
        }

        $related = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.status', 'published')
            ->where('articles.category_id', $article->category_id)
            ->where('articles.id', '!=', $id)
            ->select(
                'articles.id', 'articles.title', 'articles.slug', 'articles.excerpt',
                'articles.featured_image', 'articles.view_count', 'articles.read_time', 'articles.published_at',
                'users.name as author_name', 'categories.name as category_name', 'categories.slug as category_slug'
            )
            ->orderBy('articles.published_at', 'desc')
            ->limit(3)
            ->get();

        return ApiResponse::success($related);
    }

    public function search(Request $request)
    {
        $tenant = $this->getTenant();
        $q = $request->get('q', '');

        if (strlen(trim($q)) < 2) {
            return ApiResponse::error('Search query too short', 422);
        }

        $articles = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.status', 'published')
            ->where(function ($query) use ($q) {
                $query->where('articles.title', 'like', "%$q%")
                      ->orWhere('articles.body', 'like', "%$q%")
                      ->orWhere('articles.excerpt', 'like', "%$q%");
            })
            ->select(
                'articles.id', 'articles.title', 'articles.slug', 'articles.excerpt',
                'articles.featured_image', 'articles.view_count', 'articles.read_time', 'articles.published_at',
                'users.name as author_name', 'categories.name as category_name', 'categories.slug as category_slug'
            )
            ->orderBy('articles.published_at', 'desc')
            ->paginate(10);

        return ApiResponse::success($articles->items(), 'Success', 200, [
            'current_page' => $articles->currentPage(),
            'last_page'    => $articles->lastPage(),
            'total'        => $articles->total(),
            'query'        => $q,
        ]);
    }

    private function syncTags(int $articleId, array $tagIds, int $tenantId): void
    {
        foreach ($tagIds as $tagId) {
            $tag = DB::table('tags')->where('id', $tagId)->where('tenant_id', $tenantId)->first();
            if ($tag) {
                $exists = DB::table('article_tags')
                    ->where('article_id', $articleId)
                    ->where('tag_id', $tagId)
                    ->exists();
                if (!$exists) {
                    DB::table('article_tags')->insert(['article_id' => $articleId, 'tag_id' => $tagId]);
                }
            }
        }
    }

    private function estimateReadTime(string $body): int
    {
        $wordCount = str_word_count(strip_tags($body));
        return max(1, (int) ceil($wordCount / 200));
    }
}
