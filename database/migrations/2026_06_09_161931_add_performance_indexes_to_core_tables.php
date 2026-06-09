<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add performance indexes to high-traffic query columns.
     * These are used on every public page load and admin list view.
     */
    public function up(): void
    {
        // articles — most queried table
        Schema::table('articles', function (Blueprint $table) {
            // Public listing: tenant + status + published date (ORDER BY published_at)
            $table->index(['tenant_id', 'status', 'published_at'], 'articles_tenant_status_published');

            // Article detail page lookup by slug
            $table->index(['tenant_id', 'slug'], 'articles_tenant_slug');

            // Featured / breaking news filtering
            $table->index(['tenant_id', 'is_featured'], 'articles_tenant_featured');
            $table->index(['tenant_id', 'is_breaking'], 'articles_tenant_breaking');

            // Author archive page
            $table->index(['tenant_id', 'author_id', 'status'], 'articles_tenant_author_status');

            // Category page
            $table->index(['tenant_id', 'category_id', 'status'], 'articles_tenant_category_status');

            // Trending: sort by view_count
            $table->index(['tenant_id', 'status', 'view_count'], 'articles_tenant_status_views');
        });

        // categories
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['tenant_id', 'status'], 'categories_tenant_status');
        });

        // tags
        Schema::table('tags', function (Blueprint $table) {
            $table->index('tenant_id', 'tags_tenant');
        });

        // comments
        Schema::table('comments', function (Blueprint $table) {
            // Loading approved comments for an article (public)
            $table->index(['article_id', 'status', 'parent_id'], 'comments_article_status_parent');

            // Admin comment moderation list
            $table->index('status', 'comments_status');
        });

        // notifications — admin bell icon polls frequently
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'read_at'], 'notifications_user_read');
        });

        // audit_logs — admin audit page
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['tenant_id', 'created_at'], 'audit_logs_tenant_created');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex('articles_tenant_status_published');
            $table->dropIndex('articles_tenant_slug');
            $table->dropIndex('articles_tenant_featured');
            $table->dropIndex('articles_tenant_breaking');
            $table->dropIndex('articles_tenant_author_status');
            $table->dropIndex('articles_tenant_category_status');
            $table->dropIndex('articles_tenant_status_views');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_tenant_status');
        });

        Schema::table('tags', function (Blueprint $table) {
            $table->dropIndex('tags_tenant');
        });

        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex('comments_article_status_parent');
            $table->dropIndex('comments_status');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_user_read');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_logs_tenant_created');
        });
    }
};
