<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Tenant ─────────────────────────────────────────────────
        $tenantId = DB::table('tenants')->insertGetId([
            'name'       => 'India News Today',
            'slug'       => 'demo',
            'plan'       => 'enterprise',
            'status'     => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── 2. Settings ────────────────────────────────────────────────
        $settings = [
            ['key' => 'site_name',           'value' => 'India News Today',      'type' => 'text'],
            ['key' => 'tagline',             'value' => 'Truth, Fast and First', 'type' => 'text'],
            ['key' => 'logo',                'value' => null,                    'type' => 'image'],
            ['key' => 'favicon',             'value' => null,                    'type' => 'image'],
            ['key' => 'primary_color',       'value' => '#f97316',               'type' => 'color'], // Orange (saffron-ish)
            ['key' => 'secondary_color',     'value' => '#1e3a8a',               'type' => 'color'], // Blue
            ['key' => 'accent_color',        'value' => '#16a34a',               'type' => 'color'], // Green
            ['key' => 'font_heading',        'value' => 'Playfair Display',      'type' => 'text'],
            ['key' => 'font_body',           'value' => 'Inter',                 'type' => 'text'],
            ['key' => 'header_layout',       'value' => 'layout-1',              'type' => 'text'],
            ['key' => 'footer_layout',       'value' => 'layout-1',              'type' => 'text'],
            ['key' => 'homepage_layout',     'value' => 'default',               'type' => 'text'],
            ['key' => 'articles_per_page',   'value' => '12',                    'type' => 'text'],
            ['key' => 'enable_comments',     'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'enable_newsletter',   'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'enable_dark_mode',    'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'social_facebook',     'value' => 'https://facebook.com/indianewstoday',  'type' => 'text'],
            ['key' => 'social_twitter',      'value' => 'https://twitter.com/indianewstoday',   'type' => 'text'],
            ['key' => 'social_instagram',    'value' => 'https://instagram.com/indianewstoday', 'type' => 'text'],
            ['key' => 'social_youtube',      'value' => 'https://youtube.com/indianewstoday',   'type' => 'text'],
            ['key' => 'social_linkedin',     'value' => 'https://linkedin.com/company/indianewstoday',  'type' => 'text'],
            ['key' => 'google_analytics_id', 'value' => null,                    'type' => 'text'],
            ['key' => 'google_adsense_id',   'value' => null,                    'type' => 'text'],
            ['key' => 'custom_css',          'value' => '',                      'type' => 'text'],
            ['key' => 'custom_js',           'value' => '',                      'type' => 'text'],
            ['key' => 'smtp_host',           'value' => 'smtp.mailtrap.io',      'type' => 'text'],
            ['key' => 'smtp_port',           'value' => '2525',                  'type' => 'text'],
            ['key' => 'smtp_user',           'value' => '',                      'type' => 'text'],
            ['key' => 'smtp_pass',           'value' => '',                      'type' => 'text'],
            ['key' => 'from_email',          'value' => 'editor@indianewstoday.com', 'type' => 'text'],
            ['key' => 'from_name',           'value' => 'India News Today',       'type' => 'text'],
        ];

        foreach ($settings as $s) {
            DB::table('settings')->insert(array_merge($s, [
                'tenant_id'  => $tenantId,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ── 3. Users ───────────────────────────────────────────────────
        $superadminId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenantId,
            'name'          => 'Arun Kumar',
            'email'         => 'admin@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'superadmin',
            'bio'           => 'Editor-in-chief and founder of India News Today. Veteran journalist covering national affairs.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(6),
            'updated_at'    => now(),
        ]);

        $editorId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenantId,
            'name'          => 'Neha Sharma',
            'email'         => 'editor@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'editor',
            'bio'           => 'Senior editor overseeing politics and business stories across India.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(4),
            'updated_at'    => now(),
        ]);

        $authorId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenantId,
            'name'          => 'Rahul Desai',
            'email'         => 'author@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'author',
            'bio'           => 'Reporter covering sports, entertainment, and breaking news.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(2),
            'updated_at'    => now(),
        ]);

        // ── 4. Categories ─────────────────────────────────────────────
        $categoryData = [
            ['name' => 'National',    'slug' => 'national',    'description' => 'Top news and stories from across India.'],
            ['name' => 'Politics',    'slug' => 'politics',    'description' => 'Elections, government policies, and political debates.'],
            ['name' => 'Business',    'slug' => 'business',    'description' => 'Sensex, startups, economy, and corporate news.'],
            ['name' => 'Sports',      'slug' => 'sports',      'description' => 'Cricket, Olympics, ISL, and more.'],
            ['name' => 'Bollywood',   'slug' => 'bollywood',   'description' => 'Movies, celebrities, and entertainment gossip.'],
        ];

        $categoryIds = [];
        foreach ($categoryData as $i => $cat) {
            $categoryIds[] = DB::table('categories')->insertGetId([
                'tenant_id'   => $tenantId,
                'name'        => $cat['name'],
                'slug'        => $cat['slug'],
                'description' => $cat['description'],
                'order'       => $i,
                'status'      => 'active',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // ── 5. Tags ───────────────────────────────────────────────────
        $tagData = ['Lok Sabha', 'Sensex', 'Virat Kohli', 'Mumbai', 'Delhi', 'Startups', 'Monsoon', 'Supreme Court', 'ISRO', 'G20'];
        $tagIds  = [];
        foreach ($tagData as $tag) {
            $tagIds[] = DB::table('tags')->insertGetId([
                'tenant_id' => $tenantId,
                'name'      => $tag,
                'slug'      => Str::slug($tag),
            ]);
        }



        // ── 7. Menus ──────────────────────────────────────────────────
        DB::table('menus')->insert([
            'tenant_id' => $tenantId,
            'name'      => 'Main Navigation',
            'location'  => 'header',
            'items'     => json_encode([
                ['label' => 'National',  'url' => '/category/national'],
                ['label' => 'Politics',  'url' => '/category/politics'],
                ['label' => 'Business',  'url' => '/category/business'],
                ['label' => 'Sports',    'url' => '/category/sports'],
                ['label' => 'Bollywood', 'url' => '/category/bollywood'],
            ]),
        ]);

        DB::table('menus')->insert([
            'tenant_id' => $tenantId,
            'name'      => 'Footer Links',
            'location'  => 'footer',
            'items'     => json_encode([
                ['label' => 'About Us',      'url' => '/page/about'],
                ['label' => 'Contact',       'url' => '/page/contact'],
                ['label' => 'Privacy Policy','url' => '/page/privacy-policy'],
                ['label' => 'Terms of Use',  'url' => '/page/terms'],
                ['label' => 'Advertise',     'url' => '/page/advertise'],
            ]),
        ]);

        // ── 8. Pages ─────────────────────────────────────────────────
        $pagesData = [
            ['title' => 'About Us',       'slug' => 'about',          'body' => '<p>India News Today is an independent digital news platform committed to bringing you the fastest, most accurate news from across the nation.</p>'],
            ['title' => 'Contact',        'slug' => 'contact',        'body' => '<p>Reach our editorial desk at <a href="mailto:editor@indianewstoday.com">editor@indianewstoday.com</a>. For press and advertising, email ads@indianewstoday.com.</p>'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'body' => '<p>Your privacy is important to us. This policy details how your data is handled on India News Today.</p>'],
            ['title' => 'Terms of Use',   'slug' => 'terms',          'body' => '<p>By reading India News Today, you agree to our terms. Content reproduction without prior consent is prohibited.</p>'],
        ];

        foreach ($pagesData as $page) {
            DB::table('pages')->insert(array_merge($page, [
                'tenant_id'  => $tenantId,
                'status'     => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }



        // ── 10. Sample Newsletter Subscribers ─────────────────────────
        $subscribers = ['reader1@example.in', 'subscriber@example.in', 'news_fan@example.in'];
        foreach ($subscribers as $email) {
            DB::table('newsletters')->insert([
                'tenant_id'     => $tenantId,
                'email'         => $email,
                'status'        => 'active',
                'subscribed_at' => now()->subDays(rand(1, 90)),
            ]);
        }
    }
}
