<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    private function getTenant()
    {
        return DB::table('tenants')->where('slug', env('APP_TENANT_SLUG', 'demo'))->first();
    }

    private function getSettings($tenantId): array
    {
        $rows = DB::table('settings')->where('tenant_id', $tenantId)->get();
        $s = [];
        foreach ($rows as $row) {
            $s[$row->key] = $row->value;
        }
        return $s;
    }

    public function sitemap()
    {
        $tenant   = $this->getTenant();
        $settings = $this->getSettings($tenant->id);
        $baseUrl  = env('APP_FRONTEND_URL', 'http://localhost:5173');

        $articles = DB::table('articles')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->select('slug', 'updated_at')
            ->orderBy('updated_at', 'desc')
            ->get();

        $categories = DB::table('categories')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'active')
            ->select('slug', 'updated_at')
            ->get();

        $pages = DB::table('pages')
            ->where('tenant_id', $tenant->id)
            ->where('status', 'published')
            ->select('slug', 'updated_at')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // Homepage
        $xml .= $this->urlEntry($baseUrl . '/', now()->toAtomString(), 'daily', '1.0');

        // Articles
        foreach ($articles as $a) {
            $xml .= $this->urlEntry(
                $baseUrl . '/article/' . $a->slug,
                $a->updated_at ? date(DATE_ATOM, strtotime($a->updated_at)) : now()->toAtomString(),
                'weekly',
                '0.8'
            );
        }

        // Categories
        foreach ($categories as $c) {
            $xml .= $this->urlEntry($baseUrl . '/category/' . $c->slug, now()->toAtomString(), 'daily', '0.7');
        }

        // Pages
        foreach ($pages as $p) {
            $xml .= $this->urlEntry($baseUrl . '/page/' . $p->slug, now()->toAtomString(), 'monthly', '0.5');
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml');
    }

    public function rss()
    {
        $tenant   = $this->getTenant();
        $settings = $this->getSettings($tenant->id);
        $baseUrl  = env('APP_FRONTEND_URL', 'http://localhost:5173');
        $siteName = $settings['site_name'] ?? 'News Portal';
        $tagline  = $settings['tagline'] ?? '';

        $articles = DB::table('articles')
            ->join('users', 'articles.author_id', '=', 'users.id')
            ->join('categories', 'articles.category_id', '=', 'categories.id')
            ->where('articles.tenant_id', $tenant->id)
            ->where('articles.status', 'published')
            ->select('articles.title', 'articles.slug', 'articles.excerpt', 'articles.published_at', 'articles.featured_image', 'users.name as author_name', 'categories.name as category_name')
            ->orderBy('articles.published_at', 'desc')
            ->limit(50)
            ->get();

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . PHP_EOL;
        $xml .= '<channel>' . PHP_EOL;
        $xml .= '<title>' . htmlspecialchars($siteName) . '</title>' . PHP_EOL;
        $xml .= '<link>' . $baseUrl . '</link>' . PHP_EOL;
        $xml .= '<description>' . htmlspecialchars($tagline) . '</description>' . PHP_EOL;
        $xml .= '<language>en-us</language>' . PHP_EOL;
        $xml .= '<lastBuildDate>' . now()->toRfc2822String() . '</lastBuildDate>' . PHP_EOL;
        $xml .= '<atom:link href="' . url('/rss.xml') . '" rel="self" type="application/rss+xml"/>' . PHP_EOL;

        foreach ($articles as $a) {
            $xml .= '<item>' . PHP_EOL;
            $xml .= '<title>' . htmlspecialchars($a->title) . '</title>' . PHP_EOL;
            $xml .= '<link>' . $baseUrl . '/article/' . $a->slug . '</link>' . PHP_EOL;
            $xml .= '<guid>' . $baseUrl . '/article/' . $a->slug . '</guid>' . PHP_EOL;
            $xml .= '<description>' . htmlspecialchars($a->excerpt ?? '') . '</description>' . PHP_EOL;
            $xml .= '<author>' . htmlspecialchars($a->author_name) . '</author>' . PHP_EOL;
            $xml .= '<category>' . htmlspecialchars($a->category_name) . '</category>' . PHP_EOL;
            if ($a->published_at) {
                $xml .= '<pubDate>' . date(DATE_RFC2822, strtotime($a->published_at)) . '</pubDate>' . PHP_EOL;
            }
            $xml .= '</item>' . PHP_EOL;
        }

        $xml .= '</channel>' . PHP_EOL;
        $xml .= '</rss>';

        return response($xml, 200)->header('Content-Type', 'application/rss+xml');
    }

    public function robots()
    {
        $tenant   = $this->getTenant();
        $settings = $this->getSettings($tenant->id);
        $baseUrl  = url('/');

        $content  = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /api/\n";
        $content .= "\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";

        return response($content, 200)->header('Content-Type', 'text/plain');
    }

    private function urlEntry(string $loc, string $lastmod, string $changefreq, string $priority): string
    {
        return sprintf(
            "<url>\n  <loc>%s</loc>\n  <lastmod>%s</lastmod>\n  <changefreq>%s</changefreq>\n  <priority>%s</priority>\n</url>\n",
            htmlspecialchars($loc), $lastmod, $changefreq, $priority
        );
    }
}
