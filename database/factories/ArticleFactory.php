<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tenantId = DB::table('tenants')->inRandomOrder()->value('id') ?? 1;
        
        // Grab a random author and category, or default to 1
        $authorId = DB::table('users')->where('tenant_id', $tenantId)->inRandomOrder()->value('id') ?? 1;
        $categoryId = DB::table('categories')->where('tenant_id', $tenantId)->inRandomOrder()->value('id') ?? 1;

        $articlesPool = [
            [
                'title' => 'ISRO Launches New Navigation Satellite to Boost Regional GPS System',
                'excerpt' => 'The Indian Space Research Organisation (ISRO) successfully placed the NVS-01 navigation satellite into orbit, enhancing the country\'s NavIC capabilities.',
                'body' => '<p>The Indian Space Research Organisation (ISRO) on Monday successfully launched the NVS-01 navigation satellite using a GSLV rocket from the Satish Dhawan Space Centre in Sriharikota.</p><p>NVS-01 is the first of the second-generation satellites envisaged for India\'s Navigation with Indian Constellation (NavIC) services. The satellite will provide real-time positioning and timing services over India and a region extending approximately 1,500 km around the mainland.</p><p>ISRO Chairman S. Somanath congratulated the mission team, stating that the launch represents a significant leap forward in self-reliance for spatial navigation services.</p>',
                'image' => 'https://images.unsplash.com/photo-1541185933-ef5d8ed016c2?w=1200&q=80',
            ],
            [
                'title' => 'IPL Final: Thrilling Last-Over Finish Crowns Champions at Narendra Modi Stadium',
                'excerpt' => 'A spectacular last-ball boundary sealed the championship title in front of a capacity crowd of over 100,000 cricket fans in Ahmedabad.',
                'body' => '<p>In one of the most dramatic finishes in IPL history, the final match kept fans on the edge of their seats until the very last delivery. Chasing a formidable target under lights, the batting side required 10 runs off the final two balls.</p><p>With nerves of steel, the veteran all-rounder smashed a six over long-on, followed by a flick to the fine-leg boundary for four, sparking wild celebrations in the dugout and across the packed Narendra Modi Stadium.</p><p>Cricket legends worldwide have hailed the match as a testament to the league\'s unmatched competitiveness and quality of cricket.</p>',
                'image' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=1200&q=80',
            ],
            [
                'title' => 'UPI Transactions Hit All-Time High of 12 Billion in India',
                'excerpt' => 'Digital payment system UPI registered a historic milestone, recording over 12 billion transactions in a single calendar month, reflecting high digital adoption.',
                'body' => '<p>India\'s Unified Payments Interface (UPI) has set a new record by crossing the 12 billion transaction threshold in a single month. This milestone underscores the massive shift towards digital payments in both urban and rural parts of the country.</p><p>Data released by the National Payments Corporation of India (NPCI) shows a steady month-on-month growth of 7% in transaction volume. Small businesses, tea stalls, and large retail outlets alike have embraced the QR-code-based instant payment system.</p><p>Experts attribute this growth to user-friendly interfaces, zero transaction fees for merchants, and high smartphone penetration across India.</p>',
                'image' => 'https://images.unsplash.com/photo-1599341952204-68cd341209b7?w=1200&q=80',
            ],
            [
                'title' => 'অসমৰ কাজিৰঙা ৰাষ্ট্ৰীয় উদ্যানত পৰ্যটকৰ ভিৰ: এশিঙীয়া গঁড় চাবলৈ উৎসুক দেশী-বিদেশী আলহী',
                'excerpt' => 'কাজিৰঙা ৰাষ্ট্ৰীয় উদ্যানত এশিঙীয়া গঁড় আৰু প্ৰাকৃতিক সৌন্দৰ্য উপভোগ কৰিবলৈ দেশ-বিদেশৰ পৰ্যটকৰ আগমন বৃদ্ধি পাইছে।',
                'body' => '<p>অসমৰ গৌৰৱ কাজিৰঙা ৰাষ্ট্ৰীয় উদ্যান আৰু ব্যাঘ্ৰ প্ৰকল্পত চলিত বৰ্ষত পৰ্যটকৰ অভূতপূৰ্ব ভিৰ দেখা গৈছে। শীতৰ আগমনৰ লগে লগে এশিঙীয়া গঁড় চাবলৈ দৈনিক সহস্ৰাধিক পৰ্যটকৰ আগমন ঘটিছে।</p><p>বন বিভাগৰ সূত্ৰই জনোৱা মতে, এইবাৰ বিদেশী পৰ্যটকৰ সংখ্যাও যোৱা কেইবছৰৰ তুলনাত উল্লেখযোগ্যভাৱে বৃদ্ধি পাইছে। বিশেষকৈ জীপ চাফাৰী আৰু হাতী চাফাৰীৰ বাবে কঁহৰা আৰু বাগৰি বনাঞ্চলত বুকিং সম্পূৰ্ণ হৈ পৰিছে।</p><p>উদ্যান কৰ্তৃপক্ষই পৰ্যটকসকলৰ সুৰক্ষা আৰু যাতায়াত সুচল কৰাৰ বাবে বিশেষ ব্যৱস্থা গ্ৰহণ কৰিছে। এই পৰ্যটন খণ্ডই স্থানীয় লোকসকলক স্বনিয়োজনৰ এক ডাঙৰ সুযোগ প্ৰদান কৰিছে।</p>',
                'image' => 'https://images.unsplash.com/photo-1581888227599-779811939961?w=1200&q=80',
            ],
            [
                'title' => 'Bollywood Superstar’s Action Sequel Shatters First-Day Box Office Records',
                'excerpt' => 'The highly anticipated action movie registered the biggest opening in Indian cinema history, collecting over 75 crores on its first day.',
                'body' => '<p>The box office has been set on fire as the superstar\'s latest action-thriller sequel opened to packed theatres across India. The film has shattered all previous first-day collection records, netting an estimated 75 crores on day one alone.</p><p>Fans started queuing outside theatres as early as 4 AM, celebrating the release with drums, posters, and milk abhishekams. Film critics have praised the high-octane action sequences, calling it a global-standard action film.</p><p>Industry analysts predict the movie will cross the coveted 500-crore mark within the first week, giving a massive boost to the Indian theatrical distribution business.</p>',
                'image' => 'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?w=1200&q=80',
            ],
            [
                'title' => 'Monsoon Season Arrives in Kerala: Heavy Showers Bring Relief from Summer Heat',
                'excerpt' => 'The Indian Meteorological Department (IMD) confirmed the arrival of the south-west monsoon in Kerala, bringing widespread rainfall and lush green landscapes.',
                'body' => '<p>The south-west monsoon officially hit the coast of Kerala on Thursday, bringing heavy showers and welcoming relief from the scorching summer heat. The IMD declared the onset after monitoring rainfall patterns across critical monitoring stations.</p><p>Lush green hill stations like Wayanad and Munnar have begun receiving steady, picturesque showers, attracting travellers who want to witness the monsoon beauty. Local farmers have welcomed the rains, which mark the start of the crucial Kharif sowing season.</p><p>While the monsoon brings joy, local administrations have issued safety guidelines for coastal areas and landslide-prone zones to prevent mishaps during heavy downpours.</p>',
                'image' => 'https://images.unsplash.com/photo-1561489422-45e390d50f15?w=1200&q=80',
            ],
            [
                'title' => 'ৰঙালী বিহুৰ প্ৰস্তুতিত উখল-মাখল অসম: ঢোল-পেঁপাৰ মাতেৰে মুখৰিত ৰাজ্য',
                'excerpt' => 'অসমৰ জাতীয় উৎসৱ ব’হাগ বিহুৰ বাবে ৰাজ্যজুৰি উখল-মাখল পৰিৱেশ। গাঁৱে-ভূঞে, চহৰে-নগৰে চলিছে বিহু নাচ আৰু ঢোল বাদনৰ আখৰা।',
                'body' => '<p>ব’হাগ অহাৰ লগে লগে অসমীয়াৰ হেঁপাহৰ ৰঙালী বিহুক আদৰিবলৈ সৰ্বত্ৰে প্ৰস্তুতি তীব্ৰতৰ হৈ উঠিছে। ঢোল, পেঁপা, গগনা আৰু বাঁহীৰ সুৰত মুখৰিত হৈ পৰিছে ৰাজ্যৰ আকাশ-বতাহ।</p><p>পৰম্পৰা অনুসৰি নতুন কাপোৰ ক্ৰয় কৰা, পিঠা-পনা প্ৰস্তুত কৰা আৰু বিহুতলি সজোৱাৰ কামত ব্যস্ত হৈ পৰিছে সকলো। বিশেষকৈ ডেকা-গাভৰুসকলে বিভিন্ন বিহু কৰ্মশালাত অংশগ্ৰহণ কৰি বিহু নাচ আৰু ঢোল বাদনৰ বিশেষ প্ৰশিক্ষণ গ্ৰহণ কৰিছে।</p><p>সমগ্ৰ অসমতে অনুষ্ঠিত হ’লগীয়া বিহু সন্মিলনসমূহে দৰ্শকক আকৰ্ষণ কৰিবলৈ সাজু হৈছে। এই উৎসৱে সমাজত শান্তি আৰু একতাৰ বাৰ্তা কঢ়িয়াই আনিব বুলি আশা কৰা হৈছে।</p>',
                'image' => 'https://images.unsplash.com/photo-1599341952204-68cd341209b7?w=1200&q=80',
            ],
            [
                'title' => 'Taj Mahal Witnesses Record Footfall Over the Diwali Long Weekend',
                'excerpt' => 'Over 150,000 tourists visited the iconic monument of love, making it the busiest tourist weekend of the year in Agra.',
                'body' => '<p>Agra\'s historic monument, the Taj Mahal, witnessed an unprecedented surge in visitors over the Diwali long weekend. According to officials from the Archaeological Survey of India (ASI), over 150,000 domestic and international tourists entered the gates.</p><p>Lakhs of visitors waited in long queues to catch a glimpse of the ivory-white marble mausoleum bathed in soft autumn sunlight. Hotels, tour guides, and local handicraft shops reported 100% occupancy and record sales.</p><p>Local authorities deployed extra security forces and simplified online ticket scanning to manage the heavy crowds and maintain order around the heritage site.</p>',
                'image' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200&q=80',
            ],
            [
                'title' => 'RBI Keeps Repo Rate Unchanged at 6.5% to Balance Growth and Inflation',
                'excerpt' => 'The Reserve Bank of India (RBI) Monetary Policy Committee decided to keep the policy repo rate unchanged, prioritizing macroeconomic stability.',
                'body' => '<p>The Reserve Bank of India (RBI) on Friday announced its decision to keep the benchmark repo rate unchanged at 6.5% for the sixth consecutive time. RBI Governor Shaktikanta Das stated that the committee remains focused on aligning inflation with the 4% target while supporting economic growth.</p><p>The decision was in line with expectations of most market economists who cited robust domestic economic activity and stabilizing global commodity prices.</p><p>Financial institutions predict that lending rates for home and auto loans will remain stable in the near term as a result of this policy announcement.</p>',
                'image' => 'https://images.unsplash.com/photo-1601597111158-2fceff270190?w=1200&q=80',
            ],
            [
                'title' => 'Air India Finalizes Massive Deal for 470 New Aircraft from Airbus and Boeing',
                'excerpt' => 'Under its new ownership, Air India has sealed one of the largest commercial aviation orders in history to modernize its fleet.',
                'body' => '<p>Air India has finalized orders for 470 narrowbody and widebody aircraft from major manufacturers Airbus and Boeing, marking a historic turning point for the carrier. The mega-order includes a mix of fuel-efficient planes aimed at scaling long-haul international flights.</p><p>The fleet renewal is part of the airline\'s "Vihaan.AI" transformation program, focused on improving passenger services, expanding routes, and gaining domestic market share.</p><p>Aviation analysts suggest this deal will establish India as one of the fastest-growing aviation markets in the world over the next decade.</p>',
                'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1200&q=80',
            ],
            [
                'title' => 'India\'s First Under-River Metro Commences Operations in Kolkata',
                'excerpt' => 'Commuters in Kolkata celebrated the launch of the country\'s first underwater metro line running beneath the Hooghly River.',
                'body' => '<p>A historic milestone was reached in Kolkata as passenger services officially commenced on the underwater metro link. The engineering marvel forms a key part of the East-West Metro corridor, connecting Kolkata with Howrah.</p><p>Trains travel through twin tunnels built 32 meters below the riverbed, cutting commute times between the two crowded cities down to a mere six minutes.</p><p>Thousands of excited commuters took joyrides on the opening day, taking selfies and praising the state-of-the-art tunnel lighting mimicking river flows.</p>',
                'image' => 'https://images.unsplash.com/photo-1542385172-8877bc9eb2c5?w=1200&q=80',
            ],
            [
                'title' => 'Bengaluru Startup Unicorn Announces Major Expansion into Southeast Asian Markets',
                'excerpt' => 'The home-grown logistics tech unicorn plans to deploy $50 million to set up localized delivery networks in Vietnam and Indonesia.',
                'body' => '<p>Bengaluru-headquartered logistics startup has announced plans to expand its operational footprint into Southeast Asia, targeting Vietnam and Indonesia. The expansion will be funded via a dedicated $50 million investment allocation from their recent Series E round.</p><p>The company plans to build local sorting centers and partner with domestic delivery fleets to provide high-speed, tech-enabled last-mile delivery services.</p><p>CEO stated that Southeast Asia shares similar demographic densities and infrastructure challenges to India, making it a perfect fit for their logistics software.</p>',
                'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&q=80',
            ],
            [
                'title' => 'Assam Tea Production Sees 15% Rise Due to Favorable Weather Conditions',
                'excerpt' => 'Favorable pre-monsoon showers and moderate temperatures have resulted in a significant boost for tea estates across Upper Assam.',
                'body' => '<p>Tea growers in Assam are celebrating a highly successful harvesting cycle, with production figures indicating a 15% increase compared to last year. Moderate temperatures coupled with timely pre-monsoon rain created optimal soil conditions.</p><p>The high yield has brought relief to local tea estate workers and owners who faced production setbacks last season due to early droughts.</p><p>Export inquiries from European and Middle Eastern markets have also surged, promising a strong financial year for the region\'s tea industry.</p>',
                'image' => 'https://images.unsplash.com/photo-1554830072-52d7e5788c18?w=1200&q=80',
            ],
            [
                'title' => 'National Highway Authority of India (NHAI) Sets New Expressway Construction Record',
                'excerpt' => 'NHAI completed the construction of a 100-kilometer stretch of the new national expressway in record-breaking time.',
                'body' => '<p>The National Highway Authority of India (NHAI) entered the record books by completing a 100-kilometer, multi-lane concrete expressway segment within a short span of 100 hours. The rapid construction was managed using automated machinery and round-the-clock shifts.</p><p>The segment connects key commercial centers, facilitating faster transit times for freight and passenger vehicles while bypassing congested urban zones.</p><p>The Ministry of Road Transport and Highways commended the engineers and workers, highlighting it as a milestone in national infrastructure building.</p>',
                'image' => 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=1200&q=80',
            ],
            [
                'title' => 'অসমৰ মাজুলীত সত্ৰীয়া সংস্কৃতিৰ উখল-মাখল পৰিৱেশ: ৰাস মহোৎসৱলৈ অগনন ভক্ত',
                'excerpt' => 'বিশ্বৰ বৃহত্তম নদী দ্বীপ মাজুলীত শ্ৰীকৃষ্ণৰ ৰাস মহোৎসৱ উদযাপন। ভক্তিৰসেৰে বুৰ গৈছে ঐতিহাসিক বৈষ্ণৱ সত্ৰসমূহ।',
                'body' => '<p>অসমৰ আধ্যাত্মিক আৰু সাংস্কৃতিক প্ৰাণকেন্দ্ৰ মাজুলীত অত্যন্ত ভক্তিভাৱেৰে শ্ৰীকৃষ্ণৰ শৰৎকালীন ৰাস মহোৎসৱ আৰম্ভ হৈছে। বিভিন্ন সত্ৰ আৰু ৰাস কমিটীসমূহে নিশাৰ ভাগত অনুষ্ঠিত কৰা নাট্য প্ৰদৰ্শন চাবলৈ হাজাৰ হাজাৰ ভক্তৰ সমাগম ঘটিছে।</p><p>মাজুলীৰ মুখা শিল্প আৰু সত্ৰীয়া নৃত্যৰ অপূৰ্ব সংমিশ্ৰণে এই ৰাস মহোৎসৱক এক অনন্য মাত্ৰা প্ৰদান কৰিছে। দেশী-বিদেশী পৰ্যটকসকলে মাজুলীৰ আতিথ্য আৰু আধ্যাত্মিক পৰিৱেশত আপ্লুত হৈ পৰিছে।</p><p>সত্ৰাধিকাৰসকলে জানিবলৈ দিয়া মতে, শতিকা পুৰণি ঐতিহ্য ৰক্ষা কৰি এইবাৰো ৰাসলীলাৰ জৰিয়তে সমাজত ভ্ৰাতৃত্ববোধ বৃদ্ধিৰ বাৰ্তা দিয়া হৈছে।</p>',
                'image' => 'https://images.unsplash.com/photo-1599341952204-68cd341209b7?w=1200&q=80',
            ],
            [
                'title' => 'Virat Kohli Smashes Historic 50th ODI Century, Surpasses Sachin Tendulkar',
                'excerpt' => 'The premier Indian batsman reached a monumental milestone, scoring his 50th One Day International century in front of a cheering home crowd.',
                'body' => '<p>Virat Kohli entered the record books in spectacular fashion by scoring his 50th One Day International (ODI) century, overtaking the legendary Sachin Tendulkar\'s record of 49 hundreds. The milestone came during a high-stakes World Cup semi-final match.</p><p>Kohli raised his bat and bowed to the stands where Tendulkar was present, leading to a standing ovation that echoed throughout the packed stadium.</p><p>Sporting icons from around the world flooded social media with praises, calling Kohli one of the greatest cricketers of all time.</p>',
                'image' => 'https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=1200&q=80',
            ],
            [
                'title' => 'Government Launches Digital India Common Service Centers in Over 2 Lakh Villages',
                'excerpt' => 'New centers will provide rural citizens with direct digital access to government certificates, banking services, and educational resources.',
                'body' => '<p>The Government of India has launched the next phase of its digital inclusion drive by establishing upgraded Common Service Centers (CSCs) across 2,00,000 rural panchayats. The initiative aims to bridge the digital divide between cities and villages.</p><p>Each center is equipped with high-speed internet, computers, and biometric scanners. Rural citizens can now easily apply for land records, pensions, and verify identity certificates without traveling to city centers.</p><p>The centers are managed by local youth entrepreneurs, fostering self-employment and technology training in rural pockets.</p>',
                'image' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=1200&q=80',
            ],
            [
                'title' => 'Major Tech Summit Commences in Hyderabad with Over 5,000 Global Delegates',
                'excerpt' => 'The international tech conference will showcase cutting-edge developments in artificial intelligence, cloud computing, and green technology.',
                'body' => '<p>Hyderabad\'s international convention center is hosting the annual Global Tech Summit, drawing over 5,000 delegates, tech founders, and policy makers from around the world. The event focuses on deploying AI for social good and sustainability.</p><p>Several Indian tech firms and international giants have unveiled collaborative research laboratories focusing on medical robotics and localized language models.</p><p>The state technology minister welcomed the delegates, highlighting the city\'s growing reputation as a global engineering and innovation hub.</p>',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=1200&q=80',
            ],
            [
                'title' => 'Classic Indian Street Food Voted Among Top 10 Best Street Foods Globally',
                'excerpt' => 'A famous global food guide ranked India\'s beloved street snack among the elite culinary experiences in the world.',
                'body' => '<p>India\'s street food culture has received global recognition once again as a prominent culinary ranking guide placed the country\'s beloved spicy potato snack in the top ten street foods globally. The ranking analyzed feedback from thousands of international travellers and food critics.</p><p>Known for its crispy textures, spicy chutneys, and aromatic spices, the snack is celebrated for offering a burst of flavors at an affordable price.</p><p>Street food vendor associations in Mumbai and Delhi expressed pride, stating that the honor highlights the hygiene and rich culinary heritage of local food stalls.</p>',
                'image' => 'https://images.unsplash.com/photo-1601050690597-df056fb4ce78?w=1200&q=80',
            ],
            [
                'title' => 'Renowned Indian Classical Musician Awarded Prestigious National Honor',
                'excerpt' => 'The veteran classical vocalist was conferred with the nation\'s highest cultural award in recognition of five decades of dedication to music.',
                'body' => '<p>A legendary classical vocalist was honored with the Padma Vibhushan at a special ceremony held in the Rashtrapati Bhavan. The award recognizes their immense contributions to classical music and training young vocalists.</p><p>The musician dedicated the award to their mentors, expressing hope that classical Indian music continues to inspire younger generations in a fast-paced digital era.</p><p>A special concert series will be organized across major cities to celebrate the milestone and showcase classical ragas to students.</p>',
                'image' => 'https://images.unsplash.com/photo-1514306191717-452ec28c7814?w=1200&q=80',
            ],
            [
                'title' => 'অসমত স্থাপন হ’ব উত্তৰ-পূৰ্বাঞ্চলৰ প্ৰথমটো বিশাল ছেমিকণ্ডাক্টৰ উদ্যোগ',
                'excerpt' => 'অসমৰ জাগীৰোডত টাটা গ্ৰুপৰ নেতৃত্বত স্থাপন হ’বলগীয়া হৈছে দেশৰ এক গুৰুত্বপূৰ্ণ ছেমিকণ্ডাক্টৰ প্লেণ্ট।',
                'body' => '<p>অসমৰ ঔদ্যোগিক ইতিহাসত এক নতুন যুগৰ সূচনা কৰি জাগীৰোডত উত্তৰ-পূৰ্বাঞ্চলৰ প্ৰথমটো ছেমিকণ্ডাক্টৰ প্ৰকল্পৰ আধাৰশিলা স্থাপন কৰা হৈছে। টাটা সেমিকণ্ডাক্টৰ এচেম্বলী এণ্ড টেষ্ট (TSAT) ৰ উদ্যোগত এই প্ৰকল্পটো নিৰ্মাণ কৰা হ’ব।</p><p>এই বৃহৎ প্ৰকল্পত প্ৰায় ২৭,০০০ কোটি টকা বিনিয়োগ কৰা হ’ব আৰু ইয়াৰ ফলত প্ৰত্যক্ষ আৰু পৰোক্ষভাৱে প্ৰায় ১৫,০০০ লোকৰ সংস্থাপনৰ সৃষ্টি হ’ব বুলি ধাৰণা কৰা হৈছে। এই উদ্যোগে অসমক দেশৰ প্ৰযুক্তি আৰু উৎপাদন খণ্ডৰ এক গুৰুত্বপূৰ্ণ কেন্দ্ৰ হিচাপে গঢ়ি তুলিব।</p><p>মুখ্যমন্ত্ৰীয়ে এই ঐতিহাসিক পদক্ষেপৰ বাবে টাটা গ্ৰুপ আৰু কেন্দ্ৰীয় চৰকাৰক ধন্যবাদ জনাই কয় যে ই অসমৰ যুৱক-যুৱতীসকলক বিশ্বমানৰ কাৰিকৰী দক্ষতা অৰ্জন কৰাত সহায় কৰিব।</p>',
                'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=1200&q=80',
            ],
            [
                'title' => 'New Wildlife Sanctuary Declared in Western Ghats to Protect Endangered Species',
                'excerpt' => 'State government officially notifies a new forest reserve to preserve the natural habitat of the endangered Lion-tailed Macaque.',
                'body' => '<p>A new wildlife sanctuary has been officially established in the Western Ghats biodiversity hotspot to protect fragile forest systems. The sanctuary spans over 20,000 hectares of evergreen rainforests.</p><p>Environmentalists have welcomed the decision, noting that it will halt illegal logging and coordinate conservation efforts for rare hornbills, endemic amphibians, and primates.</p><p>Eco-tourism in the buffer zone will be strictly regulated, involving local forest communities in monitoring and guiding visitors to ensure low ecological impacts.</p>',
                'image' => 'https://images.unsplash.com/photo-1602491453979-02a7a40f8b8e?w=1200&q=80',
            ],
            [
                'title' => 'Stock Market Hits Historic Peak: Nifty Crosses 22,000 Mark for the First Time',
                'excerpt' => 'Indian stock markets surged to unprecedented levels, driven by strong quarterly corporate earnings and massive foreign institutional investments.',
                'body' => '<p>Indian stock markets marked another record-breaking session as the benchmark index Nifty crossed the psychological 22,000 mark. The Sensex also climbed steadily, closing at an all-time high amid broad-based buying across IT, banking, and auto stocks.</p><p>Market analysts attribute the bull run to strong quarterly earnings reports, low inflation projections, and consistent interest from retail and foreign mutual funds.</p><p>While investors celebrate, financial advisors warn against excessive leverage and suggest focusing on quality stocks with stable long-term fundamentals.</p>',
                'image' => 'https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=1200&q=80',
            ],
            [
                'title' => 'Young Indian Grandmaster Defeats World Champion in Thrilling Chess Tournament',
                'excerpt' => 'The 17-year-old Indian chess prodigy stunned the grandmaster community with a brilliant endgame strategy in a global tournament.',
                'body' => '<p>In a thrilling display of tactical depth, a teenage Indian chess grandmaster defeated the reigning world champion at the elite international tournament. The victory marks a breakthrough moment in the young prodigy\'s professional career.</p><p>Using a rare opening variation, the teenager gradually built pressure on the champion\'s king, culminating in a brilliant endgame sacrifice that forced a resignation after 42 moves.</p><p>National chess coaches have praised the player\'s composure under time pressure, predicting a rapid rise into the world\'s top-ranked players list.</p>',
                'image' => 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?w=1200&q=80',
            ],
            [
                'title' => 'Guwahati Smart City Project Completes Construction of New Brahmaputra Riverfront',
                'excerpt' => 'The newly built riverfront park features modern walking tracks, cycle lanes, and recreational hubs for local citizens.',
                'body' => '<p>Guwahati residents have welcomed the opening of the first phase of the Brahmaputra Riverfront Development project. The smart city initiative has transformed a previously neglected shoreline into a premium public recreation zone.</p><p>The park includes open-air theatres, beautifully landscaped gardens, modern children\'s play areas, and safe walking tracks with panoramic views of the river.</p><p>The municipal corporation plans to launch solar-powered ferry services and organize cultural events to establish the riverfront as a major tourism hub in the city.</p>',
                'image' => 'https://images.unsplash.com/photo-1581888227599-779811939961?w=1200&q=80',
            ],
            [
                'title' => 'Indian Health Startup Launches Affordable Remote Diagnostics Kit for Rural Clinics',
                'excerpt' => 'A medical tech startup has developed a portable device that can perform key blood tests and transmit results to doctors remotely.',
                'body' => '<p>A medical technology startup based in Bengaluru has introduced a portable health diagnostics kit designed specifically for low-resource rural health centers. The device can perform 20 essential blood tests and deliver results within minutes.</p><p>The kit integrates with a cloud platform, allowing rural health workers to instantly share diagnostic reports with specialist doctors in metropolitan hospitals for digital consultations.</p><p>Initial field trials across remote clinics have shown a 40% improvement in early diagnosis rates for cardiac and kidney ailments, saving critical patient transit times.</p>',
                'image' => 'https://images.unsplash.com/photo-1527613426441-4da17471b66d?w=1200&q=80',
            ],
            [
                'title' => 'Government Announces Special Subsidies for Electric Vehicle Manufacturing in India',
                'excerpt' => 'The new policy provides cash incentives and tax rebates for companies setting up lithium-ion battery production plants in the country.',
                'body' => '<p>In a major push towards clean transportation, the Indian government has announced an expanded subsidy program for companies manufacturing electric vehicles and components. The package focuses on setting up domestic battery cell manufacturing hubs.</p><p>The scheme aims to reduce India\'s dependence on imported cells and lower the purchase costs of electric two-wheelers and passenger cars for domestic buyers.</p><p>Major automobile makers have welcomed the policy, with several announcing plans to set up integrated EV gigafactories within the country over the next two years.</p>',
                'image' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=1200&q=80',
            ],
            [
                'title' => 'Famous Indian Film Director Selected as Jury Member for Cannes Film Festival',
                'excerpt' => 'The award-winning independent filmmaker will represent Indian cinema on the global stage at the upcoming prestigious film festival.',
                'body' => '<p>A prominent independent film director has been named as a member of the main competition jury for the upcoming Cannes Film Festival. The appointment highlights the growing global appreciation for realistic and storytelling-driven Indian cinema.</p><p>The director, known for making hard-hitting social dramas, stated they are honored to represent the diverse cinematic voices of the subcontinent on such an esteemed global platform.</p><p>Special screenings of classic and restored Indian regional language films will also be organized at the festival to showcase the historical breadth of the industry.</p>',
                'image' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1200&q=80',
            ],
            [
                'title' => 'Historic Fort in Rajasthan Recognized as Top Heritage Site by UNESCO Panel',
                'excerpt' => 'The massive hilltop fort in Jaisalmer was praised for its ancient architectural preservation and sustainable heritage tourism management.',
                'body' => '<p>One of Rajasthan\'s iconic hilltop forts has received special recognition from a UNESCO advisory panel for excellent preservation standards. The fort is celebrated for its intricate golden sandstone carvings and complex defensive structures.</p><p>The panel highlighted the successful implementation of rainwater harvesting systems and local community-led heritage walks that educate visitors while providing income to residents.</p><p>State tourism departments plan to upgrade amenities around the site, including solar lighting and multilingual audio guides to enhance the visitor experience.</p>',
                'image' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=1200&q=80',
            ],
            [
                'title' => 'অসমীয়া চলচ্চিত্ৰ ‘বীৰ চিলাৰায়’ ৰাষ্ট্ৰীয় চলচ্চিত্ৰ মহোৎসৱত প্ৰদৰ্শিত',
                'excerpt' => 'নতুনকৈ নিৰ্মিত অসমীয়া ছবিখনে সুন্দৰ কাহিনী আৰু নিৰ্মাণশৈলীৰ বাবে চলচ্চিত্ৰ মহোৎসৱত ব্যাপক প্ৰশংসা লাভ কৰিছে।',
                'body' => '<p>অসমৰ এদল প্ৰতিভাৱান চলচ্চিত্ৰ নিৰ্মাতাই প্ৰস্তুত কৰা নতুন অসমীয়া কথাছবিখনে নতুন দিল্লীত অনুষ্ঠিত ৰাষ্ট্ৰীয় চলচ্চিত্ৰ মহোৎসৱত প্ৰদৰ্শিত হৈ ভূয়সী প্ৰশংসা বুটলিবলৈ সক্ষম হৈছে। ছবিখনত উত্তৰ-পূৰ্বাঞ্চলৰ চহকী ঐতিহ্য আৰু মানৱীয় সম্পৰ্ক সুন্দৰভাৱে তুলি ধৰা হৈছে।</p><p>মহোৎসৱত উপস্থিত থকা দৰ্শক আৰু চলচ্চিত্ৰ সমালোচকসকলে ছবিখনৰ দৃশ্যগ্ৰহণ আৰু কলা-কুশলীৰ অভিনয়ৰ শলাগ লয়। ছবিখনে আঞ্চলিক চলচ্চিত্ৰৰ ক্ষেত্ৰত এক নতুন মাত্ৰা যোগ কৰিছে বুলি বিবেচিত হৈছে।</p><p>পৰিচালকে সংবাদ মাধ্যমক কয় যে সীমিত বাজেট আৰু প্ৰত্যাহ্বানৰ মাজতো অসমীয়া চিনেমাক বিশ্বদৰবাৰলৈ লৈ যোৱাৰ এই প্ৰয়াস অব্যাহত থাকিব।</p>',
                'image' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1200&q=80',
            ],
        ];

        $selected = $this->faker->randomElement($articlesPool);
        
        $title = $selected['title'];
        $slug = Str::slug($title);
        if (empty($slug)) {
            $slug = 'assamese-article-' . Str::random(8);
        } else {
            $slug .= '-' . Str::random(5);
        }

        return [
            'tenant_id'        => $tenantId,
            'author_id'        => $authorId,
            'category_id'      => $categoryId,
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => $selected['excerpt'],
            'body'             => $selected['body'],
            'featured_image'   => $selected['image'],
            'status'           => $this->faker->randomElement(['published', 'published', 'draft']),
            'is_featured'      => $this->faker->boolean(20),
            'is_breaking'      => $this->faker->boolean(10),
            'view_count'       => $this->faker->numberBetween(100, 50000),
            'read_time'        => $this->faker->numberBetween(2, 10),
            'published_at'     => $this->faker->dateTimeBetween('-1 month', 'now'),
            'meta_title'       => $title . ' | DG The Voice',
            'meta_description' => $selected['excerpt'],
            'created_at'       => $this->faker->dateTimeBetween('-2 months', '-1 month'),
            'updated_at'       => now(),
        ];
    }
}
