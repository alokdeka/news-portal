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
            'name'       => 'The Daily Brief',
            'slug'       => 'demo',
            'plan'       => 'enterprise',
            'status'     => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── 2. Settings ────────────────────────────────────────────────
        $settings = [
            ['key' => 'site_name',           'value' => 'The Daily Brief',        'type' => 'text'],
            ['key' => 'tagline',             'value' => 'Insight. Perspective. Truth.', 'type' => 'text'],
            ['key' => 'logo',                'value' => null,                     'type' => 'image'],
            ['key' => 'favicon',             'value' => null,                     'type' => 'image'],
            ['key' => 'primary_color',       'value' => '#0f172a',                'type' => 'color'],
            ['key' => 'secondary_color',     'value' => '#1e40af',                'type' => 'color'],
            ['key' => 'accent_color',        'value' => '#e11d48',                'type' => 'color'],
            ['key' => 'font_heading',        'value' => 'Playfair Display',       'type' => 'text'],
            ['key' => 'font_body',           'value' => 'Inter',                  'type' => 'text'],
            ['key' => 'header_layout',       'value' => 'layout-1',              'type' => 'text'],
            ['key' => 'footer_layout',       'value' => 'layout-1',              'type' => 'text'],
            ['key' => 'homepage_layout',     'value' => 'default',               'type' => 'text'],
            ['key' => 'articles_per_page',   'value' => '12',                    'type' => 'text'],
            ['key' => 'enable_comments',     'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'enable_newsletter',   'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'enable_dark_mode',    'value' => 'true',                  'type' => 'boolean'],
            ['key' => 'social_facebook',     'value' => 'https://facebook.com',  'type' => 'text'],
            ['key' => 'social_twitter',      'value' => 'https://twitter.com',   'type' => 'text'],
            ['key' => 'social_instagram',    'value' => 'https://instagram.com', 'type' => 'text'],
            ['key' => 'social_youtube',      'value' => 'https://youtube.com',   'type' => 'text'],
            ['key' => 'social_linkedin',     'value' => 'https://linkedin.com',  'type' => 'text'],
            ['key' => 'google_analytics_id', 'value' => null,                    'type' => 'text'],
            ['key' => 'google_adsense_id',   'value' => null,                    'type' => 'text'],
            ['key' => 'custom_css',          'value' => '',                      'type' => 'text'],
            ['key' => 'custom_js',           'value' => '',                      'type' => 'text'],
            ['key' => 'smtp_host',           'value' => 'smtp.mailtrap.io',      'type' => 'text'],
            ['key' => 'smtp_port',           'value' => '2525',                  'type' => 'text'],
            ['key' => 'smtp_user',           'value' => '',                      'type' => 'text'],
            ['key' => 'smtp_pass',           'value' => '',                      'type' => 'text'],
            ['key' => 'from_email',          'value' => 'editor@thedailybrief.com', 'type' => 'text'],
            ['key' => 'from_name',           'value' => 'The Daily Brief',       'type' => 'text'],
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
            'name'          => 'Alexandra Chen',
            'email'         => 'admin@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'superadmin',
            'bio'           => 'Editor-in-chief and founder of The Daily Brief. Former Reuters correspondent with 15 years of international reporting experience.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(6),
            'updated_at'    => now(),
        ]);

        $editorId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenantId,
            'name'          => 'Marcus Rivera',
            'email'         => 'editor@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'editor',
            'bio'           => 'Senior political editor covering Washington D.C. and global affairs.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(4),
            'updated_at'    => now(),
        ]);

        $authorId = DB::table('users')->insertGetId([
            'tenant_id'     => $tenantId,
            'name'          => 'Priya Nair',
            'email'         => 'author@demo.com',
            'password_hash' => Hash::make('password'),
            'role'          => 'author',
            'bio'           => 'Tech journalist and AI researcher covering Silicon Valley and emerging technologies.',
            'status'        => 'active',
            'created_at'    => now()->subMonths(2),
            'updated_at'    => now(),
        ]);

        // ── 4. Categories ─────────────────────────────────────────────
        $categoryData = [
            ['name' => 'Politics',       'slug' => 'politics',       'description' => 'Government, elections, and global diplomacy.'],
            ['name' => 'Technology',     'slug' => 'technology',     'description' => 'Silicon Valley, AI, startups, and the digital world.'],
            ['name' => 'Sports',         'slug' => 'sports',         'description' => 'Football, basketball, tennis, and more.'],
            ['name' => 'Business',       'slug' => 'business',       'description' => 'Markets, finance, economy, and entrepreneurship.'],
            ['name' => 'Entertainment', 'slug' => 'entertainment',   'description' => 'Movies, music, pop culture, and celebrity news.'],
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
        $tagData = ['Breaking News', 'Exclusive', 'Analysis', 'Opinion', 'World', 'US Elections', 'AI & Machine Learning', 'Stock Market', 'Climate Change', 'Healthcare'];
        $tagIds  = [];
        foreach ($tagData as $tag) {
            $tagIds[] = DB::table('tags')->insertGetId([
                'tenant_id' => $tenantId,
                'name'      => $tag,
                'slug'      => Str::slug($tag),
            ]);
        }

        // ── 6. Articles ────────────────────────────────────────────────
        $articles = [
            // Politics
            ['title' => 'Senate Passes Landmark Climate Bill After Weeks of Tense Negotiations', 'category' => 0, 'author' => $editorId, 'featured' => true, 'breaking' => true, 'views' => 84200],
            ['title' => 'G7 Leaders Agree on New Framework for Global AI Governance', 'category' => 0, 'author' => $superadminId, 'featured' => true, 'breaking' => false, 'views' => 61300],
            ['title' => 'Supreme Court Ruling on Voter ID Laws Sets Stage for 2026 Midterms', 'category' => 0, 'author' => $editorId, 'featured' => false, 'breaking' => false, 'views' => 47800],
            ['title' => 'European Parliament Votes to Fast-Track Ukraine Membership Talks', 'category' => 0, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 35400],
            // Technology
            ['title' => 'OpenAI Unveils GPT-5 with Native Multimodal Reasoning Capabilities', 'category' => 1, 'author' => $authorId, 'featured' => true, 'breaking' => false, 'views' => 112000],
            ['title' => 'Apple Intelligence Arrives on Older iPhones — What to Expect', 'category' => 1, 'author' => $authorId, 'featured' => false, 'breaking' => false, 'views' => 78500],
            ['title' => 'The Rise of Agentic AI: How Autonomous Systems Are Reshaping Work', 'category' => 1, 'author' => $authorId, 'featured' => false, 'breaking' => false, 'views' => 55600],
            ['title' => 'Nvidia Surpasses $3 Trillion Market Cap on Record Data Center Revenue', 'category' => 1, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 44100],
            // Sports
            ['title' => 'Real Madrid Win Record-Extending 16th Champions League Title in Dramatic Final', 'category' => 2, 'author' => $editorId, 'featured' => true, 'breaking' => false, 'views' => 98300],
            ['title' => 'LeBron James Announces Retirement After 22 Seasons in the NBA', 'category' => 2, 'author' => $editorId, 'featured' => false, 'breaking' => true, 'views' => 143000],
            ['title' => 'Wimbledon 2026: Swiatek and Sinner Dominate to Claim Singles Titles', 'category' => 2, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 32100],
            ['title' => 'Formula 1 Announces Three New Circuits for the 2027 Calendar', 'category' => 2, 'author' => $editorId, 'featured' => false, 'breaking' => false, 'views' => 28700],
            // Business
            ['title' => 'Fed Signals Rate Cuts Are Coming as Inflation Falls to 2.1%', 'category' => 3, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 51200],
            ['title' => 'Amazon Acquires Slack in $26 Billion Deal to Reshape Enterprise Communication', 'category' => 3, 'author' => $editorId, 'featured' => false, 'breaking' => false, 'views' => 67400],
            ['title' => 'The Global Chip Shortage Is Over — And Here\'s Who Won', 'category' => 3, 'author' => $authorId, 'featured' => false, 'breaking' => false, 'views' => 38900],
            ['title' => 'Startup Valuations Surge as VC Funding Returns to Pre-2022 Highs', 'category' => 3, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 22500],
            // Entertainment
            ['title' => 'Dune: Messiah Greenlit by Warner Bros. With Denis Villeneuve Returning', 'category' => 4, 'author' => $authorId, 'featured' => false, 'breaking' => false, 'views' => 74800],
            ['title' => 'Taylor Swift\'s Eras Tour Film Crosses $1 Billion at the Global Box Office', 'category' => 4, 'author' => $superadminId, 'featured' => false, 'breaking' => false, 'views' => 89200],
            ['title' => 'Netflix Cancels and Renews: The Full List of What\'s Coming and Going', 'category' => 4, 'author' => $authorId, 'featured' => false, 'breaking' => false, 'views' => 41300],
            ['title' => 'Beyoncé\'s "Renaissance Act III" Breaks Spotify Records on First Day', 'category' => 4, 'author' => $editorId, 'featured' => false, 'breaking' => false, 'views' => 96100],
        ];

        $excerpts = [
            'The Senate passed the most comprehensive climate legislation in a decade late Thursday, with a final vote of 54–46 along mostly party lines. The bill allocates $480 billion over ten years toward clean energy infrastructure.',
            'World leaders meeting in Rome reached a consensus on a framework designed to prevent the most dangerous uses of artificial intelligence while allowing innovation to continue.',
            'A deeply divided Supreme Court issued a ruling that will have far-reaching consequences for voting rights across the country ahead of next year\'s midterm elections.',
            'In a historic vote, the European Parliament backed fast-tracking Ukraine\'s bid for EU membership, setting an ambitious timeline of 2030 for accession.',
            'The San Francisco company unveiled its most powerful language model yet, claiming it achieves human-expert-level performance across science, math, coding, and nuanced reasoning tasks.',
            'Apple has confirmed that its on-device AI suite will be made available to older iPhone models in a phased rollout, expanding access to features previously reserved for the iPhone 15 Pro lineup.',
            'Enterprises are racing to deploy AI systems that don\'t just answer questions but take actions—booking meetings, writing code, and managing supply chains—triggering a new wave of workforce disruption.',
            'The chipmaker reported quarterly earnings that blew past Wall Street expectations, driven by insatiable demand from hyperscalers building out AI infrastructure at unprecedented scale.',
            'In an unforgettable night at Wembley Stadium, Real Madrid came from two goals down in the final twenty minutes to beat Bayern Munich and claim their 16th European crown.',
            'In an emotional press conference, the 39-year-old four-time MVP confirmed he would not return for another season, ending one of the most decorated careers in professional basketball history.',
            'Iga Swiatek claimed her sixth Grand Slam title at the All England Club, while Jannik Sinner beat Carlos Alcaraz in a five-set thriller to win the men\'s crown.',
            'Formula 1 chief Stefano Domenicali confirmed that South Africa, Thailand, and South Korea will join the calendar as permanent venues from the 2027 season onward.',
            'Federal Reserve minutes released Wednesday signaled that policymakers are increasingly confident inflation is under control, opening the door to the first rate reduction since 2020.',
            'The deal, which values Slack at a significant premium, gives Amazon a dominant position in workplace productivity software and puts it in direct competition with Microsoft Teams.',
            'After years of production bottlenecks, semiconductor supply has finally normalized. We examine which countries and companies emerged stronger from one of the most disruptive crises in tech history.',
            'Global venture capital investment surged to $92 billion in Q1, reversing a two-year downturn and fueling a new generation of AI, biotech, and climate startups.',
            'The Oscar-winning director confirmed he will direct the second installment in his Dune saga, with principal photography set to begin in Jordan and Abu Dhabi next spring.',
            'The highest-grossing concert film of all time continues its record-breaking run, becoming the first music documentary to cross the $1 billion threshold at worldwide box offices.',
            'From beloved dramas to reality staples, Netflix\'s latest programming decisions reveal a shifting strategy toward event television and fewer ongoing series commitments.',
            'The pop icon\'s third studio act shattered Spotify\'s single-day streaming record within hours of release, confirming her continued dominance of the global music landscape.',
        ];

        $body = '<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam in dui mauris. Vivamus hendrerit arcu sed erat molestie vehicula. Sed auctor neque eu tellus rhoncus ut eleifend nibh porttitor. Ut in nulla enim.</p><h2>The Core Findings</h2><p>Phasellus molestie magna non est bibendum non venenatis nisl tempor. Suspendisse dictum feugiat nisl ut dapibus. Mauris iaculis porttitor posuere. Praesent id metus massa, ut blandit odio. Proin quis tortor orci. Etiam at risus et justo dignissim congue.</p><h2>What Experts Are Saying</h2><p>Donec congue lacinia dui, a porttitor lectus condimentum laoreet. Nunc eu ullamcorper orci. Quisque eget odio ac lectus vestibulum faucibus eget en iam lorem. Donec quam felis, ultricies nec, pellentesque eu, pretium quis, sem. Nulla consequat massa quis enim.</p><h3>The Road Ahead</h3><p>Fusce ac turpis quis ligula lacinia aliquet. Mauris ipsum. Nulla metus metus, ullamcorper vel, tincidunt sed, euismod in, nibh. Quisque volutpat condimentum velit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos hymenaeos.</p><p>Nam nec ante. Sed lacinia, urna non tincidunt mattis, tortor neque adipiscing diam, a cursus ipsum ante quis turpis. Nulla facilisi. Ut fringilla. Suspendisse potenti. Nunc feugiat mi a tellus consequat imperdiet. Vestibulum sapien. Proin quam.</p>';

        $images = [
            // Politics (0-3)
            'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?w=1200&q=80',
            'https://images.unsplash.com/photo-1464692805480-a69dfaafdb0d?w=1200&q=80',
            'https://images.unsplash.com/photo-1555848962-6e79363ec58f?w=1200&q=80',
            'https://images.unsplash.com/photo-1585776245991-cf89dd7fc73a?w=1200&q=80',
            // Technology (4-7)
            'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=1200&q=80',
            'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?w=1200&q=80',
            'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=1200&q=80',
            'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?w=1200&q=80',
            // Sports (8-11)
            'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=1200&q=80',
            'https://images.unsplash.com/photo-1546519638-68e109498ffc?w=1200&q=80',
            'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=1200&q=80',
            'https://images.unsplash.com/photo-1615071034954-6ae89a2f80e3?w=1200&q=80',
            // Business (12-15)
            'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=1200&q=80',
            'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1200&q=80',
            'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200&q=80',
            'https://images.unsplash.com/photo-1559526324-593bc073d938?w=1200&q=80',
            // Entertainment (16-19)
            'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=1200&q=80',
            'https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=1200&q=80',
            'https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?w=1200&q=80',
            'https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=1200&q=80',
        ];

        $articleIds = [];
        foreach ($articles as $i => $a) {
            $title = $a['title'];
            $articleIds[] = DB::table('articles')->insertGetId([
                'tenant_id'        => $tenantId,
                'author_id'        => $a['author'],
                'category_id'      => $categoryIds[$a['category']],
                'title'            => $title,
                'slug'             => Str::slug($title),
                'excerpt'          => $excerpts[$i],
                'body'             => $body,
                'featured_image'   => $images[$i],
                'status'           => 'published',
                'is_featured'      => $a['featured'],
                'is_breaking'      => $a['breaking'],
                'view_count'       => $a['views'],
                'read_time'        => rand(4, 12),
                'published_at'     => now()->subHours(rand(1, 240)),
                'meta_title'       => $title . ' | The Daily Brief',
                'meta_description' => $excerpts[$i],
                'created_at'       => now()->subHours(rand(1, 300)),
                'updated_at'       => now(),
            ]);
        }

        // Assign tags to articles
        foreach ($articleIds as $i => $articleId) {
            $count = rand(2, 4);
            $assigned = [];
            for ($j = 0; $j < $count; $j++) {
                $tagIdx = array_rand($tagIds);
                if (!in_array($tagIdx, $assigned)) {
                    $assigned[] = $tagIdx;
                    DB::table('article_tags')->insert([
                        'article_id' => $articleId,
                        'tag_id'     => $tagIds[$tagIdx],
                    ]);
                }
            }
        }

        // ── 7. Menus ──────────────────────────────────────────────────
        DB::table('menus')->insert([
            'tenant_id' => $tenantId,
            'name'      => 'Main Navigation',
            'location'  => 'header',
            'items'     => json_encode([
                ['label' => 'Politics',      'url' => '/category/politics'],
                ['label' => 'Technology',    'url' => '/category/technology'],
                ['label' => 'Sports',        'url' => '/category/sports'],
                ['label' => 'Business',      'url' => '/category/business'],
                ['label' => 'Entertainment', 'url' => '/category/entertainment'],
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
            ['title' => 'About Us',       'slug' => 'about',          'body' => '<p>The Daily Brief is an independent news publication committed to accurate, in-depth journalism. Founded in 2020, we cover politics, technology, business, sports, and culture.</p>'],
            ['title' => 'Contact',        'slug' => 'contact',        'body' => '<p>Reach our editorial team at <a href="mailto:editor@thedailybrief.com">editor@thedailybrief.com</a>. For press inquiries, email press@thedailybrief.com.</p>'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'body' => '<p>Your privacy matters to us. This policy explains what data we collect, how we use it, and your rights regarding your personal information.</p>'],
            ['title' => 'Terms of Use',   'slug' => 'terms',          'body' => '<p>By using The Daily Brief, you agree to these terms. Our content is for informational purposes and may not be reproduced without permission.</p>'],
        ];

        foreach ($pagesData as $page) {
            DB::table('pages')->insert(array_merge($page, [
                'tenant_id'  => $tenantId,
                'status'     => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // ── 9. Sample Comments ────────────────────────────────────────
        $commentBody = [
            'This is exactly the kind of in-depth reporting we need more of. Well done.',
            'I disagree with the framing here, but appreciate the effort to include multiple perspectives.',
            'First to comment! Great piece, sharing it widely.',
            'The quote from the minister is particularly telling. Thanks for the exclusive.',
        ];
        foreach (array_slice($articleIds, 0, 4) as $i => $articleId) {
            DB::table('comments')->insert([
                'article_id' => $articleId,
                'user_id'    => null,
                'parent_id'  => null,
                'body'       => $commentBody[$i],
                'status'     => 'approved',
                'created_at' => now()->subHours(rand(1, 48)),
                'updated_at' => now(),
            ]);
        }

        // ── 10. Sample Newsletter Subscribers ─────────────────────────
        $subscribers = ['reader1@example.com', 'subscriber@example.com', 'news_fan@example.com'];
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
