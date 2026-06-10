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

        $pagesData = [
            [
                'title' => 'About Us',
                'slug' => 'about',
                'body' => '<p class="lead text-lg font-medium text-slate-600 dark:text-slate-300 mb-8">Welcome to <strong>DG The Voice</strong>, your premier independent digital news platform. We are dedicated to delivering fast, accurate, and deeply-reported stories covering politics, culture, technology, and national affairs.</p><div class="my-10 border-l-4 border-primary pl-6 italic text-xl text-slate-700 dark:text-slate-200 font-serif">"To give voice to the voiceless, query the powerful, and chronicle our times with integrity and fearlessness."</div><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">Our Story</h2><p>Founded in 2026, DG The Voice was born out of a desire for clean, distraction-free journalism in a world overcrowded with sensationalism. We believe that a well-informed public is the cornerstone of a healthy society. Our independent newsroom works around the clock to bring you the truth behind the headlines, providing deep analysis and real-time updates without political bias.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">Our Core Pillars</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-8"><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">🔍 Accuracy First</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">We fact-check thoroughly. Being right is far more important to us than being first.</p></div><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">✊ Independence</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">We are not bound by corporate interests or political factions. Our loyalty lies solely with our readers.</p></div><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">🎙️ Diverse Voices</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">We provide a platform for diverse viewpoints, fostering open debate and constructive discourse.</p></div></div><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">Our Team</h2><p>Our team comprises veteran journalists, data scientists, field reporters, and creative storytellers. Led by Editor-in-Chief <strong>Arun Kumar</strong>, we push boundaries to tell stories that matter to everyday people, making complex national policy understandable and relatable.</p>'
            ],
            [
                'title' => 'Contact',
                'slug' => 'contact',
                'body' => '<p class="lead text-lg font-medium text-slate-650 dark:text-slate-300 mb-8">Have a tip, feedback, or a general query? We would love to hear from you. Get in touch with the team at <strong>DG The Voice</strong> using the direct contact details below.</p><div class="grid grid-cols-1 md:grid-cols-2 gap-8 my-10"><div class="p-8 bg-slate-50 dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700"><h3 class="text-xl font-bold text-primary dark:text-accent mb-4">📰 Editorial Department</h3><p class="text-sm text-slate-600 dark:text-slate-300 mb-4">For press releases, story pitches, corrections, and editorial feedback:</p><a href="mailto:editor@dgthevoice.com" class="text-accent font-bold hover:underline block text-lg">editor@dgthevoice.com</a></div><div class="p-8 bg-slate-50 dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700"><h3 class="text-xl font-bold text-primary dark:text-accent mb-4">💼 Business & Ads</h3><p class="text-sm text-slate-600 dark:text-slate-300 mb-4">For advertising, brand partnerships, sponsored posts, and commerce:</p><a href="mailto:ads@dgthevoice.com" class="text-accent font-bold hover:underline block text-lg">ads@dgthevoice.com</a></div></div><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">Our Main Office</h2><p>DG The Voice Media Private Limited<br>12th Floor, Express Towers, Nariman Point,<br>Mumbai, Maharashtra - 400021, India</p><p class="text-sm text-slate-500 dark:text-slate-400 mt-2"><em>Note: Visiting by appointment only. Please contact us via email first.</em></p>'
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'body' => '<p class="lead text-lg font-medium text-slate-650 dark:text-slate-300 mb-8">At DG The Voice, we respect your privacy and are committed to protecting your personal data. This privacy policy explains how we collect, use, and safeguard your information when you visit our website.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">1. Information We Collect</h2><p>We collect information to provide better services to all our users. This includes:</p><ul class="list-disc pl-6 my-4 space-y-2"><li><strong>Newsletter Subscription:</strong> Your email address when you subscribe to our daily news briefs.</li><li><strong>Cookies & Analytics:</strong> Anonymous usage data collected via Google Analytics (pages visited, time spent, device types) to optimize user experience.</li><li><strong>Ad Networks:</strong> We work with third-party advertisers (like Google AdSense) who may collect non-identifiable demographic information to display relevant ads.</li></ul><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">2. How We Use Information</h2><p>We process your data for the following legitimate business purposes:</p><ul class="list-disc pl-6 my-4 space-y-2"><li>To deliver newsletters and breaking news alerts you requested.</li><li>To analyze traffic patterns and improve our platform\'s performance and design.</li><li>To prevent fraudulent activities and protect the security of our website.</li></ul><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">3. Your Data Rights</h2><p>You have the right to request access to, correction of, or deletion of your personal information. If you receive our emails, you can unsubscribe at any time using the "Unsubscribe" link in the footer of any email.</p>'
            ],
            [
                'title' => 'Terms of Use',
                'slug' => 'terms',
                'body' => '<p class="lead text-lg font-medium text-slate-650 dark:text-slate-300 mb-8">By accessing and using DG The Voice, you accept and agree to be bound by the terms and provision of this agreement.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">1. Content Ownership & Copyright</h2><p>All content on this site, including text, custom graphics, logos, layouts, and code, is the property of DG The Voice and is protected by international copyright laws. Reproduction, redistribution, or modification of any material without express written permission is strictly prohibited.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">2. Permissible Use</h2><p>You are granted a limited, non-exclusive license to access and read our articles for personal, non-commercial use. You agree not to use automated scripts, bots, or web scrapers to download or mirror our articles without prior written authorization.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">3. User Comments & Engagement</h2><p>We expect our community to engage in polite and constructive discussion. We reserve the right to delete comments that are offensive, promote hate speech, contain spam, or violate any third-party rights.</p>'
            ],
            [
                'title' => 'Advertise',
                'slug' => 'advertise',
                'body' => '<p class="lead text-lg font-medium text-slate-650 dark:text-slate-300 mb-8">DG The Voice connects brands with millions of highly engaged readers across the country. We offer premium, clean, high-impact advertisement opportunities tailored to your brand\'s requirements.</p><h2 class="text-2xl font-bold font-heading mt-10 mb-4 text-slate-900 dark:text-white">Our Ad Solutions</h2><div class="grid grid-cols-1 md:grid-cols-3 gap-6 my-8"><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">🎯 Direct Display Ads</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">Responsive header banners, sidebar widgets, and native in-content display slots built for maximum visibility.</p></div><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">✍️ Sponsored Content</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">In-depth sponsored articles and stories written by our editorial team to naturally highlight your business value.</p></div><div class="p-6 bg-slate-50 dark:bg-slate-800 rounded-2xl border border-slate-100 dark:border-slate-700"><h3 class="text-lg font-bold text-primary dark:text-accent mb-2">✉️ Newsletter Placement</h3><p class="text-sm text-slate-500 dark:text-slate-400 m-0">Feature banner or text slots in our daily news briefs delivered directly to thousands of active subscribers.</p></div></div><div class="mt-10 p-8 bg-slate-50 dark:bg-slate-800 rounded-3xl border border-slate-100 dark:border-slate-700 text-center"><h3 class="text-xl font-bold text-slate-900 dark:text-white mb-2">Get Our Media Kit</h3><p class="text-sm text-slate-600 dark:text-slate-450 mb-6">Drop us a line to receive our traffic metrics, readership demographics, and custom rate cards.</p><a href="mailto:ads@dgthevoice.com" class="inline-flex items-center justify-center px-8 py-3 bg-primary text-white font-semibold rounded-full hover:bg-primary/90 transition-colors shadow-lg">ads@dgthevoice.com</a></div>'
            ],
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
