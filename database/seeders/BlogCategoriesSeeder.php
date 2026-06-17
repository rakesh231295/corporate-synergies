<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use Illuminate\Database\Seeder;

class BlogCategoriesSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Tax & Compliance',    'description' => 'Updates on direct tax, indirect tax, filings, and compliance planning.',       'sort_order' => 1],
            ['name' => 'Corporate Advisory',  'description' => 'Insights on governance, ROC compliance, due diligence, and advisory practices.', 'sort_order' => 2],
            ['name' => 'Business Strategy',   'description' => 'Perspectives on planning, internal controls, risk management, and growth.',      'sort_order' => 3],
            ['name' => 'GST Updates',         'description' => 'Latest GST circulars, notifications, and compliance guidance.',                  'sort_order' => 4],
            ['name' => 'Income Tax',          'description' => 'Income tax advisory, planning, and assessment updates.',                         'sort_order' => 5],
            ['name' => 'FEMA & RBI',          'description' => 'Foreign exchange, FEMA, and RBI regulatory updates.',                            'sort_order' => 6],
            ['name' => 'Startup & MSME',      'description' => 'Guidance for startups, MSME registration, and early-stage compliance.',          'sort_order' => 7],
            ['name' => 'Audit & Assurance',   'description' => 'Statutory audit, internal audit, and assurance-related updates.',                'sort_order' => 8],
        ];

        foreach ($categories as $data) {
            BlogCategory::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}
