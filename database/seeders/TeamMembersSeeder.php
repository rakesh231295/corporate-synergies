<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMembersSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Mohit Jhunjhunwala', 'role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'leadership', 'bio' => 'A Chartered Accountant, Company Secretary, and Cost Accountant with extensive experience in corporate law, finance, and taxation. He has previously worked with Ernst & Young and is also an IBBI Registered Valuer.', 'photo' => 'img/mohit.png', 'sort_order' => 1],
            ['name' => 'Ashish Agarwal',     'role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'leadership', 'bio' => 'A Chartered Accountant with over 16 years of experience in corporate and international taxation, M&A advisory, and investment banking. Former Director at Ernst & Young.', 'photo' => 'img/ashish.png', 'sort_order' => 2],
            ['name' => 'Vijay Binani',       'role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'leadership', 'bio' => 'A Chartered Accountant with 15+ years of experience in audit, accounting, and financial consulting. He has worked with KPMG, EY, and global organizations across multiple industries, and has led audit projects in more than 15 countries across the globe.', 'photo' => 'img/vijay.png', 'sort_order' => 3],
            ['name' => 'Vinay Binani',       'role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'founding',  'bio' => '', 'photo' => 'img/mohit.png', 'sort_order' => 4],
            ['name' => 'Anand Kumar Agarwal','role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'founding',  'bio' => '', 'photo' => 'img/mohit.png', 'sort_order' => 5],
            ['name' => 'Kshitij Maheswari', 'role' => 'Founding Partner', 'role_badge' => 'Founding Partner', 'type' => 'founding',  'bio' => '', 'photo' => 'img/mohit.png', 'sort_order' => 6],
        ];

        foreach ($members as $member) {
            TeamMember::updateOrCreate(['name' => $member['name']], array_merge($member, ['is_active' => true]));
        }
    }
}
