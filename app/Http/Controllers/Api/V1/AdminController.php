<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Helpers\ApiResponse;

class AdminController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    public function dashboard(Request $request)
    {
        $tenant = $this->getTenant();
        $tid    = $tenant->id;

        $stats = [
            'total_articles'   => DB::table('articles')->where('tenant_id', $tid)->count(),
            'published'        => DB::table('articles')->where('tenant_id', $tid)->where('status', 'published')->count(),
            'draft'            => DB::table('articles')->where('tenant_id', $tid)->where('status', 'draft')->count(),
            'total_views'      => (int) DB::table('articles')->where('tenant_id', $tid)->sum('view_count'),
            'total_users'      => DB::table('users')->where('tenant_id', $tid)->count(),
            'pending_comments' => DB::table('comments')
                ->join('articles', 'comments.article_id', '=', 'articles.id')
                ->where('articles.tenant_id', $tid)
                ->where('comments.status', 'pending')
                ->count(),
            'total_subscribers' => DB::table('newsletters')->where('tenant_id', $tid)->where('status', 'active')->count(),
        ];

        $topArticles = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tid)
            ->where('articles.status', 'published')
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.view_count', 'articles.published_at', 'users.name as author_name', 'categories.name as category_name')
            ->orderBy('articles.view_count', 'desc')
            ->limit(5)
            ->get();

        $recentArticles = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tid)
            ->select('articles.id', 'articles.title', 'articles.slug', 'articles.status', 'articles.view_count', 'articles.created_at', 'users.name as author_name', 'categories.name as category_name')
            ->orderBy('articles.created_at', 'desc')
            ->limit(10)
            ->get();

        $recentComments = DB::table('comments')
            ->join('articles', 'comments.article_id', '=', 'articles.id')
            ->leftJoin('users', 'comments.user_id', '=', 'users.id')
            ->where('articles.tenant_id', $tid)
            ->select('comments.id', 'comments.body', 'comments.status', 'comments.created_at', 'articles.title as article_title', 'articles.slug as article_slug', DB::raw('COALESCE(users.name, comments.guest_name) as user_name'))
            ->orderBy('comments.created_at', 'desc')
            ->limit(5)
            ->get();

        return ApiResponse::success([
            'stats'           => $stats,
            'top_articles'    => $topArticles,
            'recent_articles' => $recentArticles,
            'recent_comments' => $recentComments,
        ]);
    }

    public function analytics(Request $request)
    {
        $tenant = $this->getTenant();
        $tid    = $tenant->id;

        // Views per day last 30 days
        $viewsPerDay = DB::table('articles')
            ->where('tenant_id', $tid)
            ->where('published_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(published_at) as date, SUM(view_count) as views')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top categories by article count
        $topCategories = DB::table('categories')
            ->join('articles', 'categories.id', '=', 'articles.category_id')
            ->where('categories.tenant_id', $tid)
            ->where('articles.status', 'published')
            ->selectRaw('categories.name, categories.slug, COUNT(articles.id) as article_count, SUM(articles.view_count) as total_views')
            ->groupBy('categories.id', 'categories.name', 'categories.slug')
            ->orderBy('total_views', 'desc')
            ->limit(5)
            ->get();

        // Top authors
        $topAuthors = DB::table('users')
            ->join('articles', 'users.id', '=', 'articles.author_id')
            ->where('articles.tenant_id', $tid)
            ->where('articles.status', 'published')
            ->selectRaw('users.id, users.name, users.avatar, COUNT(articles.id) as article_count, SUM(articles.view_count) as total_views')
            ->groupBy('users.id', 'users.name', 'users.avatar')
            ->orderBy('total_views', 'desc')
            ->limit(5)
            ->get();

        return ApiResponse::success([
            'views_per_day'  => $viewsPerDay,
            'top_categories' => $topCategories,
            'top_authors'    => $topAuthors,
        ]);
    }

    public function auditLogs(Request $request)
    {
        $tenant = $this->getTenant();
        
        $logs = DB::table('audit_logs')
            ->leftJoin('users', 'audit_logs.user_id', '=', 'users.id')
            ->where('audit_logs.tenant_id', $tenant->id)
            ->select('audit_logs.*', 'users.name as user_name', 'users.email as user_email')
            ->orderBy('audit_logs.created_at', 'desc')
            ->paginate(50);

        return ApiResponse::success($logs);
    }
}
