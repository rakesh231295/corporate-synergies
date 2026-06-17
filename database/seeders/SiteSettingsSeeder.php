<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Contact
            ['key' => 'phone',          'value' => '+91 98765 43210',              'group' => 'contact', 'label' => 'Phone Number',     'type' => 'text'],
            ['key' => 'email',          'value' => 'info@corporatesynergies.in',   'group' => 'contact', 'label' => 'Email Address',     'type' => 'text'],
            ['key' => 'address',        'value' => 'Raipur, Chhattisgarh, India', 'group' => 'contact', 'label' => 'Office Address',    'type' => 'text'],
            ['key' => 'working_hours',  'value' => 'Mon – Sat: 10:00 AM – 7:00 PM', 'group' => 'contact', 'label' => 'Working Hours', 'type' => 'text'],
            ['key' => 'facebook_url',   'value' => 'https://www.facebook.com/',   'group' => 'contact', 'label' => 'Facebook URL',      'type' => 'text'],
            ['key' => 'linkedin_url',   'value' => 'https://www.linkedin.com/',   'group' => 'contact', 'label' => 'LinkedIn URL',      'type' => 'text'],
            ['key' => 'instagram_url',  'value' => 'https://www.instagram.com/', 'group' => 'contact', 'label' => 'Instagram URL',     'type' => 'text'],
            ['key' => 'twitter_url',    'value' => 'https://twitter.com/',       'group' => 'contact', 'label' => 'Twitter/X URL',     'type' => 'text'],

            // Hero
            ['key' => 'hero_tag',       'value' => 'Trusted Advisory Partner',   'group' => 'hero', 'label' => 'Hero Tag',             'type' => 'text'],
            ['key' => 'hero_title_1',   'value' => 'Empowering Businesses with Trusted', 'group' => 'hero', 'label' => 'Hero Title Line 1', 'type' => 'text'],
            ['key' => 'hero_title_2',   'value' => 'Advisory Solutions',         'group' => 'hero', 'label' => 'Hero Title Line 2',   'type' => 'text'],
            ['key' => 'hero_subtitle',  'value' => 'End-to-end chartered accountancy and corporate advisory services designed to help businesses grow, stay compliant, and make strategic decisions that drive long-term growth.', 'group' => 'hero', 'label' => 'Hero Subtitle', 'type' => 'textarea'],

            // Stats Bar
            ['key' => 'stat1_number',   'value' => '15+ Years',     'group' => 'stats', 'label' => 'Stat 1 Number', 'type' => 'text'],
            ['key' => 'stat1_label',    'value' => 'Subject Matter Expert', 'group' => 'stats', 'label' => 'Stat 1 Label', 'type' => 'text'],
            ['key' => 'stat2_number',   'value' => 'Multi State',   'group' => 'stats', 'label' => 'Stat 2 Number', 'type' => 'text'],
            ['key' => 'stat2_label',    'value' => 'Presence in India', 'group' => 'stats', 'label' => 'Stat 2 Label', 'type' => 'text'],
            ['key' => 'stat3_number',   'value' => 'Multi Country', 'group' => 'stats', 'label' => 'Stat 3 Number', 'type' => 'text'],
            ['key' => 'stat3_label',    'value' => 'Exposure across Globe', 'group' => 'stats', 'label' => 'Stat 3 Label', 'type' => 'text'],
            ['key' => 'stat4_number',   'value' => '50+ Clients',   'group' => 'stats', 'label' => 'Stat 4 Number', 'type' => 'text'],
            ['key' => 'stat4_label',    'value' => 'Serving Over',  'group' => 'stats', 'label' => 'Stat 4 Label', 'type' => 'text'],

            // About
            ['key' => 'about_title',    'value' => 'Who We Are',    'group' => 'about', 'label' => 'About Section Title', 'type' => 'text'],
            ['key' => 'about_content',  'value' => 'Corporate Synergies is led by experienced professionals with strong backgrounds in finance, taxation, audit, and corporate advisory. The leadership team brings together expertise from reputed firms like Ernst & Young and KPMG, ensuring clients receive insights that are both strategic and practical. With extensive industry exposure across Iron & Steel, IT, Cement, Gas, Retail, FMCG, and Startups, the team understands sector-specific challenges and delivers tailored solutions that drive sustainable growth and compliance.', 'group' => 'about', 'label' => 'About Content', 'type' => 'textarea'],
            ['key' => 'about_badge',    'value' => 'Trusted Since 2014', 'group' => 'about', 'label' => 'About Badge Text', 'type' => 'text'],
            ['key' => 'about_badge_sub','value' => 'Practical advisory, compliance clarity, and long-term business support.', 'group' => 'about', 'label' => 'About Badge Subtitle', 'type' => 'text'],

            // General
            ['key' => 'site_name',      'value' => 'Corporate Synergies', 'group' => 'general', 'label' => 'Site Name', 'type' => 'text'],
            ['key' => 'footer_tagline', 'value' => 'Trusted chartered accountancy and corporate advisory services, helping growth-focused businesses navigate taxation, compliance, and strategic planning since 2014.', 'group' => 'general', 'label' => 'Footer Tagline', 'type' => 'textarea'],
            ['key' => 'copyright_text', 'value' => '© 2024 Corporate Synergies. All Rights Reserved.', 'group' => 'general', 'label' => 'Copyright Text', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(['key' => $setting['key']], $setting);
        }
    }
}
