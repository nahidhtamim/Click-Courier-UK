<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Company Info
            ['group' => 'company', 'key' => 'name', 'value' => 'Click Courier UK', 'type' => 'text'],
            ['group' => 'company', 'key' => 'email', 'value' => 'info@clickcourier.co.uk', 'type' => 'email'],
            ['group' => 'company', 'key' => 'phone', 'value' => '', 'type' => 'text'],
            ['group' => 'company', 'key' => 'address', 'value' => 'United Kingdom', 'type' => 'text'],
            ['group' => 'company', 'key' => 'office_hours', 'value' => '24/7 Available', 'type' => 'text'],
            ['group' => 'company', 'key' => 'copyright', 'value' => 'Click Courier UK LTD', 'type' => 'text'],

            // Social Media
            ['group' => 'social', 'key' => 'facebook_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'twitter_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'instagram_url', 'value' => '', 'type' => 'url'],
            ['group' => 'social', 'key' => 'linkedin_url', 'value' => '', 'type' => 'url'],

            // Home Page
            ['group' => 'home', 'key' => 'hero_badge', 'value' => 'Now accepting new drivers across the UK', 'type' => 'text'],
            ['group' => 'home', 'key' => 'hero_title', 'value' => 'Instant Pay on Every Parcel.', 'type' => 'text'],
            ['group' => 'home', 'key' => 'hero_subtitle', 'value' => 'With 24/7 access to jobs, same-day cashouts, and thousands of parcels daily — your hustle meets your reward in real-time.', 'type' => 'textarea'],
            ['group' => 'home', 'key' => 'hero_cta_text', 'value' => "Let's Go", 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_1_value', 'value' => '9,000+', 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_1_label', 'value' => 'Daily Parcels', 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_2_value', 'value' => '24/7', 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_2_label', 'value' => 'Job Access', 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_3_value', 'value' => 'Same-Day', 'type' => 'text'],
            ['group' => 'home', 'key' => 'stat_3_label', 'value' => 'Cashouts', 'type' => 'text'],
            ['group' => 'home', 'key' => 'mission_text', 'value' => 'To empower self-employed courier drivers across the UK by providing instant access to delivery opportunities, real-time payments, and cutting-edge logistics tools.', 'type' => 'textarea'],
            ['group' => 'home', 'key' => 'vision_text', 'value' => "To become the UK's most trusted and dynamic courier network, where drivers, businesses, and technology redefine how parcels move and people earn 24/7.", 'type' => 'textarea'],
            ['group' => 'home', 'key' => 'cta_title', 'value' => 'Want exclusive access to our complete and premium features?', 'type' => 'text'],
            ['group' => 'home', 'key' => 'cta_subtitle', 'value' => 'Join thousands of drivers already earning on their own terms. Sign up today and deliver your first parcel tomorrow.', 'type' => 'textarea'],

            // About Page
            ['group' => 'about', 'key' => 'hero_subtitle', 'value' => 'Driving the future of UK courier services with transparency, technology, and trust.', 'type' => 'textarea'],
            ['group' => 'about', 'key' => 'story_paragraph_1', 'value' => "ClickCourier.co.uk is more than just a courier network — we're a driver-powered logistics revolution. Born from the need to modernize and humanize the courier industry, we provide self-employed van and car drivers with instant access to parcel delivery jobs, daily payouts, and tools built around their freedom and growth.", 'type' => 'textarea'],
            ['group' => 'about', 'key' => 'story_paragraph_2', 'value' => 'Our mission is simple: give couriers control. Through real-time job notifications, instant payment systems, self-invoicing features, and flexible subscription plans, drivers can finally work on their terms while enjoying stability and scale.', 'type' => 'textarea'],
            ['group' => 'about', 'key' => 'mission_text', 'value' => 'To empower self-employed courier drivers across the UK by providing instant access to delivery opportunities, real-time payments, and cutting-edge logistics tools — so they can grow on their own terms, with full support and transparency.', 'type' => 'textarea'],
            ['group' => 'about', 'key' => 'vision_text', 'value' => "To become the UK's most trusted and dynamic courier network — where drivers, businesses, and technology come together to redefine how parcels move, people earn, and logistics thrive 24/7.", 'type' => 'textarea'],
            ['group' => 'about', 'key' => 'vision_paragraph_2', 'value' => "We're launching a dedicated mobile app to streamline the entire experience, from onboarding to cashout, while maintaining our commitment to fairness, transparency, and innovation. At ClickCourier, we're not just moving parcels — we deliver independence, opportunity, and a better way forward for the UK courier community.", 'type' => 'textarea'],

            // Contact Page
            ['group' => 'contact', 'key' => 'hero_subtitle', 'value' => "Have a question or want to learn more? We'd love to hear from you.", 'type' => 'textarea'],

            // Footer
            ['group' => 'footer', 'key' => 'description', 'value' => 'Empowering self-employed courier drivers across the UK with instant job access, same-day payouts, and freedom to work on your own terms.', 'type' => 'textarea'],

            // Legal Pages
            ['group' => 'legal', 'key' => 'terms_content', 'value' => '', 'type' => 'richtext'],
            ['group' => 'legal', 'key' => 'privacy_content', 'value' => '', 'type' => 'richtext'],

            // Integrations
            ['group' => 'integrations', 'key' => 'tawkto_script', 'value' => '', 'type' => 'code'],

            // Company Logo
            ['group' => 'company', 'key' => 'logo', 'value' => '', 'type' => 'file'],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['group' => $setting['group'], 'key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type']]
            );
        }
    }
}
